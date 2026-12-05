#!/usr/bin/env bash
# Checks the plugin with Plugin Check, refreshes translations and builds the
# zip uploaded to wordpress.org (first submission) or copied to SVN trunk.
set -euo pipefail
cd "$(dirname "$0")/.."
w() { docker compose run --rm -T cli "$@"; }
P=wp-content/plugins/unlimitedmessaging-app

w plugin check unlimitedmessaging-app
w i18n make-pot $P $P/languages/unlimitedmessaging-app.pot --exclude=languages

mkdir -p dist
rm -f dist/unlimitedmessaging-app.zip
zip -rq dist/unlimitedmessaging-app.zip unlimitedmessaging-app -x '*.DS_Store'
echo "dist/unlimitedmessaging-app.zip"
