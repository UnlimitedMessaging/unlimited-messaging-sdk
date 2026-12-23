<?php
/**
 * Builds and sends a notification, in the background when possible.
 *
 * @package UnlimitedMessaging
 */

namespace UnlimitedMessaging;

defined( 'ABSPATH' ) || exit;

/**
 * One entry point, `Sender::queue()`, used by every trigger.
 */
class Sender {

	const HOOK  = 'unlimited_messaging_send';
	const GROUP = 'unlimitedmessaging-app';

	/**
	 * What a message is about. Each has its own hourly count, so a flood of
	 * form submissions never holds back order updates.
	 */
	const KIND_CUSTOMER = 'customer';
	const KIND_SHOP     = 'shop';
	const KIND_FORM     = 'form';

	/** Messages one customer can get per day, all orders together. */
	const DAILY_PER_CUSTOMER = 15;

	/** Hours a message over the hourly limit waits for a free slot. */
	const MAX_WAITS = 24;

	/**
	 * Registers the background job handler.
	 */
	public static function init() {
		add_action( self::HOOK, array( __CLASS__, 'run_job' ), 10, 1 );
	}

	/**
	 * Builds the `POST /message` body for one notification.
	 *
	 * Returns null when no selected channel has a recipient (a customer
	 * without a phone number and only WhatsApp selected, for instance).
	 *
	 * @param string[] $channels Selected channels.
	 * @param string   $phone    E.164 phone, may be empty.
	 * @param string   $email    Email, may be empty.
	 * @param string   $text     Message text.
	 * @param string   $subject  Email subject.
	 * @return array|null
	 */
	public static function build_payload( array $channels, $phone, $email, $text, $subject ) {
		$accounts = Settings::get( 'accounts' );
		$entries  = array();
		$to       = array();

		foreach ( array_intersect( Settings::CHANNELS, $channels ) as $channel ) {
			if ( 'EMAIL' === $channel ) {
				if ( ! is_email( $email ) ) {
					continue;
				}
				$to['email'] = $email;
			} else {
				if ( '' === $phone ) {
					continue;
				}
				$to['phone'] = $phone;
			}

			$entry = array( 'channel' => $channel );
			if ( ! empty( $accounts[ $channel ] ) ) {
				$entry['accountId'] = $accounts[ $channel ];
			}
			if ( 'EMAIL' === $channel ) {
				$entry['subject'] = '' !== trim( $subject ) ? $subject : get_bloginfo( 'name' );
			}
			$entries[] = $entry;
		}

		if ( empty( $entries ) || '' === trim( $text ) ) {
			return null;
		}

		return array(
			'to'       => $to,
			'channels' => $entries,
			'text'     => $text,
			// Order updates and form alerts jump ahead of any bulk send
			// waiting on the same account.
			'priority' => 'transactional',
		);
	}

	/**
	 * Sends a notification in the background (Action Scheduler, bundled with
	 * WooCommerce) so a checkout or a form never waits on the network. Without
	 * Action Scheduler, sends right away.
	 *
	 * @param array  $payload Body built by `build_payload()`.
	 * @param string $source  Human label for the log.
	 * @param string $kind    One of the KIND_* constants.
	 */
	public static function queue( array $payload, $source, $kind = self::KIND_SHOP ) {
		$job = array(
			'payload' => $payload,
			'source'  => $source,
			'kind'    => $kind,
		);
		if ( function_exists( 'as_enqueue_async_action' ) ) {
			as_enqueue_async_action( self::HOOK, array( $job ), self::GROUP );
			return;
		}
		self::run_job( $job );
	}

	/**
	 * Messages still waiting in Action Scheduler, and whether some have waited
	 * long enough to mean the queue is not running (no WP-Cron, loopback
	 * requests blocked by the host).
	 *
	 * @return array{count: int, stuck: bool}
	 */
	public static function pending() {
		if ( ! function_exists( 'as_get_scheduled_actions' ) ) {
			return array(
				'count' => 0,
				'stuck' => false,
			);
		}
		$ids   = as_get_scheduled_actions(
			array(
				'hook'     => self::HOOK,
				'group'    => self::GROUP,
				'status'   => \ActionScheduler_Store::STATUS_PENDING,
				'per_page' => 100,
			),
			'ids'
		);
		$stuck = (bool) as_get_scheduled_actions(
			array(
				'hook'         => self::HOOK,
				'group'        => self::GROUP,
				'status'       => \ActionScheduler_Store::STATUS_PENDING,
				'date'         => gmdate( 'Y-m-d H:i:s', time() - 5 * MINUTE_IN_SECONDS ),
				'date_compare' => '<=',
				'per_page'     => 1,
			),
			'ids'
		);
		return array(
			'count' => count( $ids ),
			'stuck' => $stuck,
		);
	}

	/**
	 * Background job: applies the limits, sends, logs.
	 *
	 * @param array $job `{payload, source, kind, waits}`.
	 */
	public static function run_job( $job ) {
		if ( ! is_array( $job ) || empty( $job['payload'] ) ) {
			return;
		}
		$payload  = $job['payload'];
		$source   = isset( $job['source'] ) ? $job['source'] : '';
		$channels = wp_list_pluck( $payload['channels'], 'channel' );
		$to       = implode( ', ', array_filter( (array) $payload['to'] ) );

		// Jobs queued by an earlier version carry no kind.
		$kind = isset( $job['kind'] ) ? $job['kind'] : self::KIND_SHOP;

		if ( self::KIND_CUSTOMER === $kind && ! self::under_daily_limit( (array) $payload['to'] ) ) {
			Log::add( $source, $channels, $to, false, __( 'Skipped: this customer already got many messages today.', 'unlimitedmessaging-app' ) );
			return;
		}

		if ( ! self::take_hourly_slot( $kind ) ) {
			if ( self::wait_for_slot( $job ) ) {
				return;
			}
			Log::add( $source, $channels, $to, false, __( 'Skipped: hourly limit reached. Raise it in the settings if this is expected.', 'unlimitedmessaging-app' ) );
			return;
		}

		if ( self::KIND_CUSTOMER === $kind ) {
			self::count_for_customer( (array) $payload['to'] );
		}
		self::send_now( $payload, $source );
	}

	/**
	 * Sends synchronously and logs the outcome.
	 *
	 * @param array  $payload Body of `POST /message`.
	 * @param string $source  Human label for the log.
	 * @return true|\WP_Error
	 */
	public static function send_now( array $payload, $source ) {
		$api    = new Api( Settings::get( 'api_key' ) );
		$result = $api->send( $payload );

		// Several accounts on a channel and none chosen yet (a key saved before
		// accounts were picked automatically): pick and remember one, retry once.
		if ( is_wp_error( $result ) && 'ACCOUNT_REQUIRED' === self::error_code( $result ) ) {
			$retry = self::with_accounts( $api, $payload );
			if ( $retry ) {
				$payload = $retry;
				$result  = $api->send( $payload );
			}
		}

		$channels = wp_list_pluck( $payload['channels'], 'channel' );
		$to       = implode( ', ', array_filter( (array) $payload['to'] ) );

		if ( is_wp_error( $result ) ) {
			Log::add( $source, $channels, $to, false, self::error_text( $result ) );
			return $result;
		}

		$detail = isset( $result['dispatchId'] ) ? (string) $result['dispatchId'] : ( isset( $result['id'] ) ? (string) $result['id'] : '' );
		Log::add( $source, $channels, $to, true, $detail );
		return true;
	}

	/**
	 * The API's error code (`context.code`) of a failed call.
	 *
	 * @param \WP_Error $error Error.
	 * @return string
	 */
	private static function error_code( \WP_Error $error ) {
		$data = $error->get_error_data();
		return is_array( $data ) && isset( $data['code'] ) ? (string) $data['code'] : '';
	}

	/**
	 * Fills in `accountId` for channels sent without one, saves the choice,
	 * and returns the new payload (null when nothing could be filled).
	 *
	 * @param Api   $api     Client.
	 * @param array $payload Body of `POST /message`.
	 * @return array|null
	 */
	private static function with_accounts( Api $api, array $payload ) {
		$accounts = $api->accounts();
		if ( is_wp_error( $accounts ) ) {
			return null;
		}
		$settings = Settings::all();
		$changed  = false;
		foreach ( $payload['channels'] as $i => $entry ) {
			if ( ! empty( $entry['accountId'] ) ) {
				continue;
			}
			$id = Admin::account_for( $entry['channel'], '', $accounts );
			if ( '' !== $id ) {
				$payload['channels'][ $i ]['accountId'] = $id;
				$settings['accounts'][ $entry['channel'] ] = $id;
				$changed = true;
			}
		}
		if ( ! $changed ) {
			return null;
		}
		Settings::save( $settings );
		return $payload;
	}

	/**
	 * Error message with the one hint that matters for each known case.
	 *
	 * @param \WP_Error $error Error from the API client.
	 * @return string
	 */
	public static function error_text( \WP_Error $error ) {
		$code    = self::error_code( $error );
		$message = $error->get_error_message();

		if ( 'PLAN_REQUIRED' === $code ) {
			$message .= ' ' . __( 'Your plan does not cover this. See the plans: https://app.unlimitedmessaging.app/plans', 'unlimitedmessaging-app' );
		} elseif ( 'NO_ACCOUNT_CONNECTED' === $code ) {
			$message .= ' ' . __( 'Connect a WhatsApp number, a mailbox or an Android phone for this channel in your Unlimited Messaging dashboard.', 'unlimitedmessaging-app' );
		} elseif ( 'ACCOUNT_REQUIRED' === $code ) {
			$message .= ' ' . __( 'You have several accounts on this channel: pick one in the Connection tab.', 'unlimitedmessaging-app' );
		}
		return $message;
	}

	/**
	 * Counts this send against the hourly limit. Returns false when the limit
	 * is reached. A safety net for the shop's own numbers: a bug or a flood
	 * of fake orders cannot turn into thousands of messages.
	 *
	 * @param string $kind One of the KIND_* constants.
	 * @return bool
	 */
	private static function take_hourly_slot( $kind ) {
		$limit = (int) Settings::get( 'hourly_limit' );
		if ( $limit <= 0 ) {
			return true;
		}
		$key   = 'unlimited_messaging_count_' . $kind . '_' . gmdate( 'YmdH' );
		$count = (int) get_transient( $key );
		if ( $count >= $limit ) {
			return false;
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * Puts a message over the hourly limit back in the queue for the next
	 * hour, so a busy hour delays messages rather than losing them. False when
	 * it waited long enough already, or when nothing can run it later.
	 *
	 * @param array $job Job, see run_job().
	 * @return bool
	 */
	private static function wait_for_slot( array $job ) {
		$waits = isset( $job['waits'] ) ? (int) $job['waits'] : 0;
		if ( $waits >= self::MAX_WAITS || ! function_exists( 'as_schedule_single_action' ) ) {
			return false;
		}
		$job['waits'] = $waits + 1;
		$next_hour    = ( (int) floor( time() / HOUR_IN_SECONDS ) + 1 ) * HOUR_IN_SECONDS;
		return 0 !== (int) as_schedule_single_action( $next_hour + wp_rand( 0, 5 * MINUTE_IN_SECONDS ), self::HOOK, array( $job ), self::GROUP );
	}

	/**
	 * Whether this customer can still get a message today. Anyone can place
	 * orders with someone else's phone number: this keeps a shop from being
	 * used to flood it.
	 *
	 * @param array $to `{phone, email}` of the payload.
	 * @return bool
	 */
	private static function under_daily_limit( array $to ) {
		/**
		 * Filters how many messages one customer can get per day. 0: no limit.
		 *
		 * @param int $limit Messages per day.
		 */
		$limit = (int) apply_filters( 'unlimited_messaging_daily_per_customer', self::DAILY_PER_CUSTOMER );
		if ( $limit <= 0 ) {
			return true;
		}
		foreach ( array_filter( $to ) as $recipient ) {
			if ( (int) get_transient( self::customer_key( $recipient ) ) >= $limit ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Counts one message for this customer.
	 *
	 * @param array $to `{phone, email}` of the payload.
	 */
	private static function count_for_customer( array $to ) {
		foreach ( array_filter( $to ) as $recipient ) {
			$key = self::customer_key( $recipient );
			set_transient( $key, (int) get_transient( $key ) + 1, DAY_IN_SECONDS );
		}
	}

	/**
	 * Where a customer's count of the day is kept.
	 *
	 * @param string $recipient Phone or email.
	 * @return string
	 */
	private static function customer_key( $recipient ) {
		return 'unlimited_messaging_day_' . gmdate( 'Ymd' ) . '_' . md5( strtolower( (string) $recipient ) );
	}
}
