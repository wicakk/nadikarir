#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
(cd analisis && cargo build)
(cd analisis && exec ./target/debug/analisis) & R=$!
trap 'kill $R 2>/dev/null || true' EXIT
php artisan serve
