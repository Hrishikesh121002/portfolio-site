#!/usr/bin/env bash
set -euo pipefail
# Deploy locally with Compose, or upload with Railway CLI after linking a Railway project.
cd "$(dirname "$0")"
target="${DEPLOY_TARGET:-compose}"
case "$target" in
  compose)
    if [[ ! -f .env ]]; then echo "Missing .env; copy .env.example and set secrets first." >&2; exit 1; fi
    docker compose build --pull
    docker compose up -d --remove-orphans
    docker compose ps
    ;;
  railway)
    command -v railway >/dev/null 2>&1 || { echo "Install Railway CLI first." >&2; exit 1; }
    railway up
    ;;
  *)
    echo "Use DEPLOY_TARGET=compose or DEPLOY_TARGET=railway." >&2
    exit 2
    ;;
esac
