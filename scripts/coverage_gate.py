#!/usr/bin/env python3
"""Coverage ratchet gate for PHPUnit clover reports.

Reads a PHPUnit clover XML file, aggregates line coverage per top-level
directory under app/, prints a table, and exits non-zero when a gated
directory (or the total) falls below its floor.

Floors are a RATCHET: they only ever go up. History (PCOV driver):
- 2026-12-16 baseline (227 tests): TOTAL 50.17, Services 78.26, Http 30.99
  -> floors 49.0 / 77.0 / 30.0.
- 2026-12-16 after gap-closing bundle (257 tests): TOTAL 54.80,
  Services 84.55, Http 30.99 -> floors 53.0 / 83.0 / 30.0.
- 2026-12-18 after strict_types/PHPStan L6/N+1/index work (311 tests):
  TOTAL 57.50, Services 84.42, Http 38.84 -> floors 56.0 / 83.5 / 37.0.
The ~1-1.5pt gap below each baseline absorbs minor driver differences
between local Sail and CI. When a PR raises coverage, raise the matching
floor in the same PR.

Note: PCOV does not emit branch (conditional) metrics in clover, so this
gate checks line coverage only. Branch sensitivity of money-critical code
is covered by mutation testing (Infection), not by this gate.

Usage: python3 scripts/coverage_gate.py [path-to-clover]
"""
import sys
import xml.etree.ElementTree as ET
from collections import defaultdict

# directory under app/ -> minimum line coverage percent
FLOORS = {
    "TOTAL": 56.0,
    "app/Services": 83.5,
    "app/Http": 37.0,
}


def pct(covered: int, total: int) -> float:
    return (100.0 * covered / total) if total else 100.0


def main() -> int:
    path = sys.argv[1] if len(sys.argv) > 1 else "build/coverage.clover"
    try:
        tree = ET.parse(path)
    except (OSError, ET.ParseError) as exc:
        print(f"coverage-gate: cannot read clover report {path}: {exc}")
        return 2

    # key -> [covered statements, total statements]
    agg: dict[str, list[int]] = defaultdict(lambda: [0, 0])
    for f in tree.getroot().iter("file"):
        name = f.get("name", "")
        metrics = f.find("metrics")
        if metrics is None or "/app/" not in name:
            continue
        key = "app/" + name.split("/app/")[1].split("/")[0]
        agg[key][0] += int(metrics.get("coveredstatements", 0))
        agg[key][1] += int(metrics.get("statements", 0))

    total_covered = sum(v[0] for v in agg.values())
    total_all = sum(v[1] for v in agg.values())
    agg["TOTAL"] = [total_covered, total_all]

    failures = []
    print(f"{'directory':<28} {'lines':>14} {'coverage':>9} {'floor':>7}  status")
    for key in sorted(FLOORS):
        covered, total = agg.get(key, [0, 0])
        value = pct(covered, total)
        floor = FLOORS[key]
        status = "OK" if value >= floor else "FAIL"
        if status == "FAIL":
            failures.append(key)
        print(f"{key:<28} {covered:>6}/{total:<7} {value:>8.2f}% {floor:>6.1f}%  {status}")

    print("\n(report-only, no floor yet:")
    for key in sorted(agg):
        if key not in FLOORS:
            covered, total = agg[key]
            print(f"  {key:<26} {pct(covered, total):6.2f}%  ({covered}/{total})")
    print(")")

    if failures:
        print(f"\ncoverage-gate: BELOW FLOOR: {', '.join(failures)}")
        return 1
    print("\ncoverage-gate: all floors met")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
