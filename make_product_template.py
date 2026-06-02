"""
Run: python make_product_template.py
Output: AS_Maligai_Product_Template.xlsx
"""
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.styles.differential import DifferentialStyle
from openpyxl.formatting.rule import Rule, DataBarRule
from openpyxl.utils import get_column_letter
from openpyxl.worksheet.datavalidation import DataValidation

wb = Workbook()

# ── colours ───────────────────────────────────────────────────
G_DARK  = "00694C"
G_MID   = "1D9E75"
G_LIGHT = "E8F5F0"
YELLOW  = "FFF9C4"
GRAY    = "F3F4F6"
WHITE   = "FFFFFF"
RED     = "FEE2E2"

thin  = Side(style="thin", color="D1D5DB")
bdr   = Border(left=thin, right=thin, top=thin, bottom=thin)

def s(cell, bold=False, fg="1F2937", bg=None, align="left", size=10, wrap=False, italic=False):
    cell.font      = Font(name="Arial", bold=bold, italic=italic, color=fg, size=size)
    cell.alignment = Alignment(horizontal=align, vertical="center", wrap_text=wrap)
    cell.border    = bdr
    if bg:
        cell.fill = PatternFill("solid", fgColor=bg)

# ═══════════════════════════════════════════════════════════════
# SHEET 1 — Instructions
# ═══════════════════════════════════════════════════════════════
wi = wb.active
wi.title = "📋 Instructions"
wi.column_dimensions["A"].width = 3
wi.column_dimensions["B"].width = 70

wi.merge_cells("B1:B1")
wi["B1"] = "AS Maligai – Product List Template"
wi["B1"].font      = Font(name="Arial", bold=True, size=18, color=WHITE)
wi["B1"].fill      = PatternFill("solid", fgColor=G_DARK)
wi["B1"].alignment = Alignment(horizontal="left", vertical="center", indent=2)
wi.row_dimensions[1].height = 44

steps = [
    ("", ""),
    ("📌 HOW TO USE THIS FILE", ""),
    ("", ""),
    ("Step 1", 'Go to the "🛒 Product List" sheet (tab at the bottom)'),
    ("Step 2", "Fill in your products — one product per row"),
    ("Step 3", "Every column with a * is required. Others are optional"),
    ("Step 4", "For Category — pick from the dropdown (click the cell)"),
    ("Step 5", "For Status — pick: Bestseller / Fresh Today / Low Stock / (leave blank)"),
    ("Step 6", "Save the file and send it back to me (upload to the chat)"),
    ("", ""),
    ("📦 COLUMNS EXPLAINED", ""),
    ("", ""),
    ("Brand *",       "Who makes it — e.g. Aavin, MDH, Britannia, Namma Kadai"),
    ("Product Name *","Full name — e.g. Full Cream Milk, Sambar Masala"),
    ("Category *",    "Choose from: Paal/Thavir | Masala | Biscuits | Sweets | Soap | Daily Needs | Other"),
    ("Unit / Size *", "How it's sold — e.g. 500ml, 1kg, 100g, 1 piece"),
    ("Price (₹) *",  "Selling price in rupees — numbers only, e.g. 35"),
    ("Status",        "Optional badge: Bestseller / Fresh Today / Low Stock — or leave blank"),
    ("Description",   "Optional — a short note about the product in Tanglish"),
    ("", ""),
    ("💡 TIPS", ""),
    ("", ""),
    ("Tip 1", "You can add as many products as you want — just keep adding rows"),
    ("Tip 2", "Don't change the column headers in row 4 of the Product List sheet"),
    ("Tip 3", "Once I receive this file I'll update the website automatically"),
]

for ri, (label, text) in enumerate(steps, 2):
    wi.row_dimensions[ri].height = 22
    lc = wi.cell(row=ri, column=2)
    if label in ("📌 HOW TO USE THIS FILE", "📦 COLUMNS EXPLAINED", "💡 TIPS"):
        lc.value = label
        lc.font  = Font(name="Arial", bold=True, size=11, color=G_DARK)
        lc.fill  = PatternFill("solid", fgColor=G_LIGHT)
        lc.alignment = Alignment(horizontal="left", vertical="center", indent=1)
    elif label:
        lc.value = f"  {label}  →  {text}"
        lc.font  = Font(name="Arial", size=10, color="1F2937")
        lc.alignment = Alignment(horizontal="left", vertical="center", indent=2, wrap_text=True)
        if label.startswith("Step"):
            lc.font = Font(name="Arial", size=10, color="1F2937")
            wi.cell(row=ri, column=2).fill = PatternFill("solid", fgColor=WHITE)
        elif label in ("Brand *","Product Name *","Category *","Unit / Size *","Price (₹) *"):
            lc.fill = PatternFill("solid", fgColor=YELLOW)
        elif label.startswith("Tip"):
            lc.fill = PatternFill("solid", fgColor=G_LIGHT)

# ═══════════════════════════════════════════════════════════════
# SHEET 2 — Product List (template)
# ═══════════════════════════════════════════════════════════════
ws = wb.create_sheet("🛒 Product List")

# Column config: (header, width, note)
columns = [
    ("Brand *",        18, "e.g. Aavin, MDH, Parle"),
    ("Product Name *", 28, "e.g. Full Cream Milk"),
    ("Category *",     16, "Choose from dropdown ↓"),
    ("Unit / Size *",  13, "e.g. 500ml, 1kg, 100g"),
    ("Price (₹) *",   12, "Numbers only, e.g. 35"),
    ("Status",         16, "Bestseller / Fresh Today / Low Stock"),
    ("Description",    38, "Short note in Tanglish (optional)"),
]

# Title
ws.merge_cells("A1:G1")
ws["A1"] = "AS Maligai — Fill in your products below 👇"
ws["A1"].font      = Font(name="Arial", bold=True, size=14, color=WHITE)
ws["A1"].fill      = PatternFill("solid", fgColor=G_DARK)
ws["A1"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[1].height = 34

# Subtitle / hint row
ws.merge_cells("A2:G2")
ws["A2"] = "⭐ = required field    |    Yellow cells = must fill    |    Add as many rows as you need"
ws["A2"].font      = Font(name="Arial", size=9, color="6B7280", italic=True)
ws["A2"].fill      = PatternFill("solid", fgColor=G_LIGHT)
ws["A2"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[2].height = 16

# Hint row (column notes)
for ci, (_, _, note) in enumerate(columns, 1):
    c = ws.cell(row=3, column=ci, value=note)
    c.font      = Font(name="Arial", size=8, italic=True, color="9CA3AF")
    c.fill      = PatternFill("solid", fgColor=GRAY)
    c.alignment = Alignment(horizontal="center", vertical="center")
    c.border    = bdr
ws.row_dimensions[3].height = 14

# Header row
for ci, (hdr, width, _) in enumerate(columns, 1):
    c = ws.cell(row=4, column=ci, value=hdr)
    s(c, bold=True, fg=WHITE, bg=G_MID, align="center", size=10)
    ws.column_dimensions[get_column_letter(ci)].width = width
ws.row_dimensions[4].height = 24

# Sample rows (2 examples, greyed out)
samples = [
    ("Aavin",      "Full Cream Milk",   "Paal/Thavir", "500ml", 35,  "Fresh Today", "Kalaiyal saapidra paalukku best"),
    ("Britannia",  "Good Day Biscuits", "Biscuits",    "120g",  30,  "Bestseller",  "Tea time favourite!"),
]
for ri, row_data in enumerate(samples, 5):
    for ci, val in enumerate(row_data, 1):
        c = ws.cell(row=ri, column=ci, value=val)
        c.font      = Font(name="Arial", size=10, color="9CA3AF", italic=True)
        c.fill      = PatternFill("solid", fgColor="F9FAFB")
        c.alignment = Alignment(horizontal="left" if ci != 5 else "center", vertical="center")
        c.border    = bdr
    ws.row_dimensions[ri].height = 20

# Label sample rows
ws.merge_cells("A3:A3")  # already handled above

# Empty input rows (rows 7–56, yellow for required cols)
required_cols = {1, 2, 3, 4, 5}  # Brand, Name, Cat, Unit, Price
for ri in range(7, 57):
    for ci in range(1, 8):
        c = ws.cell(row=ri, column=ci, value="")
        bg = YELLOW if ci in required_cols else WHITE
        c.fill      = PatternFill("solid", fgColor=bg)
        c.font      = Font(name="Arial", size=10)
        c.alignment = Alignment(horizontal="left" if ci != 5 else "center", vertical="center")
        c.border    = bdr
    ws.row_dimensions[ri].height = 20

# Separator note above input area
ws.merge_cells("A6:G6")
ws["A6"] = "▼  Delete these sample rows and add YOUR products starting from row 7  ▼"
ws["A6"].font      = Font(name="Arial", bold=True, size=9, color=G_DARK)
ws["A6"].fill      = PatternFill("solid", fgColor=G_LIGHT)
ws["A6"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[6].height = 18

# ── Dropdown: Category ────────────────────────────────────────
dv_cat = DataValidation(
    type="list",
    formula1='"Paal/Thavir,Masala,Biscuits,Sweets,Soap,Daily Needs,Other"',
    allow_blank=True,
    showDropDown=False,
)
dv_cat.error       = "Intha category illai. Dropdown-la irukkathe choose pannunga."
dv_cat.errorTitle  = "Wrong Category"
dv_cat.prompt      = "Category choose pannunga"
dv_cat.promptTitle = "Category"
dv_cat.sqref       = "C7:C56"
ws.add_data_validation(dv_cat)

# ── Dropdown: Status ──────────────────────────────────────────
dv_status = DataValidation(
    type="list",
    formula1='"Bestseller,Fresh Today,Low Stock,"',
    allow_blank=True,
    showDropDown=False,
)
dv_status.prompt      = "Choose a status or leave blank"
dv_status.promptTitle = "Status"
dv_status.sqref       = "F7:F56"
ws.add_data_validation(dv_status)

# ── Freeze & protect hint ─────────────────────────────────────
ws.freeze_panes = "A7"

# ─── Save ────────────────────────────────────────────────────
out = "AS_Maligai_Product_Template.xlsx"
wb.save(out)
print(f"✅  Saved: {out}")
print("    Fill in your products and upload it back to the chat!")
