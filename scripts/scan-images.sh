#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
out=${1:?Specify a directory for JSON reports outside the repository}
mkdir -p "$out"
temp=$(mktemp -d "$out/.trivy.XXXXXXXX")
trap 'rm -rf "$temp"' EXIT
scanner=aquasec/trivy:0.77.0
images=("${BACKEND_IMAGE:-mulaidulu-backend:uts}" "${FRONTEND_IMAGE:-mulaidulu-frontend:uts}" "${STATS_IMAGE:-mulaidulu-docker-stats:1}")

docker run --rm "$scanner" --version
names=(mulaidulu-backend mulaidulu-frontend mulaidulu-docker-stats)
for index in 0 1 2; do
  image=${images[$index]}
  name=${names[$index]}
  docker image inspect --format '{{.Id}} {{.Architecture}}' "$image" > "$out/$name.id"
  echo "$image $(cat "$out/$name.id")"
  # Feed Trivy an exported image. The scanner does not need the Docker socket.
  docker image save "$image" > "$temp/image.tar"
  docker run --rm -v "$temp:/input:ro" -v mulaidulu-trivy-cache:/root/.cache/trivy \
    "$scanner" image --input /input/image.tar --scanners vuln \
    --severity HIGH,CRITICAL --ignore-unfixed --format json \
    --no-progress --timeout 15m --exit-code 0 > "$temp/report.json"
  mv "$temp/report.json" "$out/$name.json"
  rm "$temp/image.tar"
done
python3 scripts/trivy-summary.py "$out"
