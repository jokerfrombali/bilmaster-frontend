#!/bin/bash
# Обёртка WP-CLI: ./wp.sh plugin list
cd "$(dirname "$0")" && docker compose --profile cli run --rm -T wpcli "$@"
