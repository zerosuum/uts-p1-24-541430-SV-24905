"""Count package findings and distinct CVEs separately."""
import json
import os
import sys
from pathlib import Path

out = Path(sys.argv[1])
total = 0
for service in ("backend", "frontend", "docker-stats"):
    report = json.loads((out / f"mulaidulu-{service}.json").read_text())
    if not report.get("Results"):
        raise SystemExit(f"No scan targets for {service}. Check the input image.")
    rows = [v for result in report["Results"] for v in result.get("Vulnerabilities") or []]
    total += len(rows)
    print(f"\n{service} ({len(report['Results'])} targets)")
    for risk in ("CRITICAL", "HIGH"):
        hits = [v for v in rows if v["Severity"] == risk]
        ids = {v["VulnerabilityID"] for v in hits}
        print(f"{risk}: {len(hits)} package findings / {len(ids)} distinct IDs")
        for v in hits[:3]:
            print(" ", v["VulnerabilityID"], v["PkgName"], v["InstalledVersion"], "=>", v.get("FixedVersion", "-"))

# Keep all three summaries visible before failing the CI job.
if total and os.getenv("FAIL_ON_FINDINGS") == "1":
    sys.exit(1)
