"""
Build the migration workbook (301s, brand-name review, links) from scrape.py's report.json.

Usage:
    python build_report.py data/report.json ../../docs/news-migration/news-migration.xlsx
"""

import json
import sys

from openpyxl import Workbook
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter

NEW_SITE = "https://tldrobotics.com"

FONT = Font(name="Arial", size=10)
HEAD = Font(name="Arial", size=10, bold=True, color="FFFFFF")
HEAD_FILL = PatternFill("solid", fgColor="2F3443")
FLAG_FILL = PatternFill("solid", fgColor="FFF2CC")


def sheet(wb, title, headers, rows, widths, highlight=None):
    ws = wb.create_sheet(title)
    ws.append(headers)
    for r in rows:
        ws.append(r)
    for cell in ws[1]:
        cell.font, cell.fill = HEAD, HEAD_FILL
    for row in ws.iter_rows(min_row=2):
        flag = highlight and highlight(row)
        for cell in row:
            cell.font = FONT
            cell.alignment = Alignment(vertical="top", wrap_text=True)
            if flag:
                cell.fill = FLAG_FILL
    for i, w in enumerate(widths, 1):
        ws.column_dimensions[get_column_letter(i)].width = w
    ws.freeze_panes = "A2"
    ws.auto_filter.ref = ws.dimensions
    return ws


def main(report_path, out_path):
    r = json.load(open(report_path, encoding="utf-8"))
    wb = Workbook()
    wb.remove(wb.active)

    # Logs are keyed by old slug; show the new path so posts are easy to find in WP.
    new_path = {x["old"].rstrip("/").rsplit("/", 1)[-1]: x["new"] for x in r["redirects"] if "/news/" in x["old"]}
    for log in (r["flagged"], r["links"], r["replaced"]):
        for x in log:
            x["post"] = new_path.get(x["post"], x["post"])

    notes = wb.create_sheet("Read Me")
    for line in [
        "TractEasy → TLD Robotics news migration",
        "",
        "Redirects: every old tracteasy.com news URL with its new URL on " + NEW_SITE + ". "
        "Yellow rows are slug changes (these 404 even after a domain-level redirect, so they must be added).",
        "The last row is a regex rule for paginated archives (Redirection plugin: tick 'Regex').",
        "Source / Target are relative paths for a redirect plugin on the new site; New URL is the full "
        "address for a domain-level or server redirect from tracteasy.com.",
        "",
        "Name Review: TractEasy mentions deliberately left as-is (legal entities, acquisition history, "
        "the rebrand post, @tracteasy.com email addresses pending confirmation). Decide on each and edit the post in WP.",
        "Website mentions (\"visit tracteasy.com\") have been changed to tldrobotics.com.",
        "Internal Links: links in post content that pointed at tracteasy.com. 'Needs target' rows "
        "point to pages that don't exist on the new site yet.",
        "Replacements: full log of every automatic TractEasy → TLD Robotics change, for spot-checking.",
        "",
        "Posts without a hero image on the old site (no featured image imported): "
        "how-fully-autonomous-tow-tractors-transform-industrial-manufacturing-flows, "
        "driving-change-in-aviation-the-use-case-for-autonomous-vehicles.",
    ]:
        notes.append([line])
    notes.column_dimensions["A"].width = 120
    for row in notes.iter_rows():
        for c in row:
            c.font = FONT
            c.alignment = Alignment(wrap_text=True, vertical="top")
    notes["A1"].font = Font(name="Arial", size=12, bold=True)

    sheet(
        wb, "Redirects",
        ["Old URL (tracteasy.com)", "Source", "Target", "New URL", "Code", "Slug changed", "Title"],
        [[x["old"], x["old"].replace("https://tracteasy.com", ""), x["new"], NEW_SITE + x["new"], 301,
          "Yes" if x["slug_changed"] else "No", x["title"]] for x in r["redirects"]],
        [80, 60, 60, 80, 8, 12, 60],
        highlight=lambda row: row[5].value == "Yes",
    )

    sheet(
        wb, "Name Review",
        ["Post (new path)", "Field", "Kept text", "Reason", "Context", "Decision / new wording"],
        [[f["post"], f["field"], f["text"], f["reason"], f["context"], ""] for f in r["flagged"]],
        [45, 12, 14, 34, 90, 40],
    )
    sheet(
        wb, "Internal Links",
        ["Post (new path)", "Old link", "Now links to", "Status"],
        [[x["post"], x["old"], x["new"], x["status"]] for x in r["links"]],
        [45, 80, 70, 34],
        highlight=lambda row: not row[3].value.startswith("Rewritten"),
    )
    sheet(
        wb, "Replacements",
        ["Post (new path)", "Field", "Context (replaced text in [[ ]])"],
        [[x["post"], x["field"], x["context"]] for x in r["replaced"]],
        [45, 12, 120],
    )

    wb.save(out_path)
    print(f"wrote {out_path}")


if __name__ == "__main__":
    if len(sys.argv) != 3:
        sys.exit(__doc__)
    main(sys.argv[1], sys.argv[2])
