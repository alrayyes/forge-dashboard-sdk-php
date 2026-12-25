#!/usr/bin/env bash
# Pulls forge-dashboard's SDK-only spec (api/openapi.sdk.yaml) from the exact
# commit pinned in openapi/SPEC_COMMIT and saves it as openapi/openapi.yaml.
# Never hand-edit the spec copy itself -- bump the pin and re-run this
# instead (rules/sdk-generation.md's "one spec, many SDKs").
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."
sha=$(cat openapi/SPEC_COMMIT)
url="https://raw.githubusercontent.com/alrayyes/forge-dashboard/${sha}"
curl -fsSL --retry 6 --retry-max-time 120 --retry-all-errors "$url/api/openapi.sdk.yaml" \
  -o openapi/openapi.yaml
