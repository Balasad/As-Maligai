"""
Run: python make_products_excel.py
Output: AS_Maligai_Products.xlsx
"""
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter
from collections import defaultdict

wb = Workbook()

# ── Colours ───────────────────────────────────────────────────
G_DARK   = "00694C"; G_MID  = "1D9E75"; G_LIGHT = "E1F5EE"
AMBER_BG = "FEF3C7"; AMBER_FG = "92400E"
RED_BG   = "FEE2E2"; RED_FG   = "991B1B"
FRESH_FG = "065F46"; WHITE = "FFFFFF"
GRAY     = "F3F4F6"; PURPLE = "7C3AED"

cat_colors = {
    "Paal/Thavir": "DBEAFE", "Pulses":      "D1FAE5",
    "Masala":      "FFEDD5", "Oil":         "FFF7ED",
    "Biscuits":    "FEF9C3", "Rusk":        "FEF3C7",
    "Sweets":      "FCE7F3", "Soap":        "F3E8FF",
    "Daily Needs": "F0FDF4",
}

thin = Side(style="thin", color="D1D5DB")
bdr  = Border(left=thin, right=thin, top=thin, bottom=thin)

def s(cell, bold=False, fg="1F2937", bg=None, align="left", size=10, wrap=False, italic=False):
    cell.font      = Font(name="Arial", bold=bold, italic=italic, color=fg, size=size)
    cell.alignment = Alignment(horizontal=align, vertical="center", wrap_text=wrap)
    cell.border    = bdr
    if bg:
        cell.fill = PatternFill("solid", fgColor=bg)

# ─────────────────────────────────────────────────────────────
# ALL PRODUCTS
# (Category, Brand, Product Name, Unit/Size, Price, Status, Notes)
# Price = number OR string like "₹5 / ₹10 / ₹20" for multi-price items
# Price = "" for items with no fixed price (loose/ask)
# ─────────────────────────────────────────────────────────────
products = [

    # ── PAAL / THAVIR ─────────────────────────────────────────
    ("Paal/Thavir", "Arokya",       "Milk",                   "500ml",          36,  "Fresh Today", ""),
    ("Paal/Thavir", "Arokya",       "Full Cream Milk",        "250ml",          20,  "Fresh Today", ""),
    ("Paal/Thavir", "Arokya",       "Milk",                   "200ml",          10,  "Fresh Today", ""),
    ("Paal/Thavir", "Arokya",       "Curd",                   "110g",           10,  "Fresh Today", ""),

    # ── PULSES (Loose — rate per 100g) ────────────────────────
    ("Pulses", "Namma Kadai", "Pottu Kadalai",          "per 100g",       12,  "Bestseller", "Loose item"),
    ("Pulses", "Namma Kadai", "Toor Dal (Thuvram Paruppu)", "per 100g",   16,  "Bestseller", "Loose item"),
    ("Pulses", "Namma Kadai", "Perunsiragam",            "per 100g",       20,  "",           "Loose item"),
    ("Pulses", "Namma Kadai", "Chinna Siragam",          "per 100g",       40,  "",           "Loose item"),
    ("Pulses", "Namma Kadai", "Mallata (Groundnuts)",    "per 100g",       "",  "",           "Price varies – ask"),
    ("Pulses", "Namma Kadai", "Pasi Parupu",             "per 100g",       "",  "",           "Price varies – ask"),
    ("Pulses", "Namma Kadai", "Kadugu",                  "per 100g",       "",  "",           "Price varies – ask"),
    ("Pulses", "Namma Kadai", "Vendayam (Fenugreek)",    "per 100g",       12,  "",           "Loose item"),
    ("Pulses", "Namma Kadai", "Kalla Payiru",            "per 100g",       12,  "Bestseller", "Loose item"),

    # ── MASALA – Sachets ──────────────────────────────────────
    ("Masala", "Various",  "Chicken Masala Sachet",  "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Mutton Masala Sachet",   "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Fish Masala Sachet",     "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Garam Masala Sachet",    "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Kolambu Masala Sachet",  "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Chilly Powder Sachet",   "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Various",  "Pepper Sachet",          "₹5 / ₹10 pkt",  "5 or 10",  "", "5g & 10g pockets"),
    ("Masala", "Aachi",    "Kolambu Masala",         "₹10 / ₹20 pkt", "10 or 20", "", "50g & 100g packs"),

    # ── OIL ───────────────────────────────────────────────────
    ("Oil", "Balaji",      "Cooking Oil",    "500ml",   65,  "", ""),
    ("Oil", "Balaji",      "Cooking Oil",    "1 litre", 130, "", ""),
    ("Oil", "Gold Winner", "Cooking Oil",    "500ml",   80,  "", ""),
    ("Oil", "Gold Winner", "Cooking Oil",    "1 litre", 160, "", ""),
    ("Oil", "Idhayam",     "Nalla Ennai",    "1 pkt",   22,  "", ""),

    # ── BISCUITS ──────────────────────────────────────────────
    ("Biscuits", "Britannia", "Good Day",          "₹5 / ₹10 / ₹20", "5–20", "Bestseller", "Multi-price packs"),
    ("Biscuits", "Britannia", "Milk Bikis",         "₹5 / ₹10 / ₹20", "5–20", "",           "Multi-price packs"),
    ("Biscuits", "Britannia", "Classic Milk Bikis", "₹5 / ₹10 / ₹20", "5–20", "",           "Multi-price packs"),
    ("Biscuits", "Britannia", "Treat",              "₹10 pkt",         10,     "",           ""),
    ("Biscuits", "Britannia", "Jim-Jam",            "₹10 pkt",         10,     "",           ""),
    ("Biscuits", "Britannia", "Nutri-Choice",       "₹10 / ₹20",       "10–20","",           "Multi-price packs"),
    ("Biscuits", "Cadbury",   "Oreo",               "₹10 pkt",         10,     "",           ""),
    ("Biscuits", "Sunfeast",  "Super Milk",         "₹5 / ₹10",        "5–10", "",           "Multi-price packs"),
    ("Biscuits", "Britannia", "Marie Gold",         "₹5 / ₹10 / ₹20", "5–20", "",           "Multi-price packs"),
    ("Biscuits", "Britannia", "50-50",              "₹5 / ₹10 / ₹20", "5–20", "",           "Multi-price packs"),

    # ── RUSK ──────────────────────────────────────────────────
    ("Rusk", "Britannia", "Toast Tea Rusk", "100g / ₹35 box", "10 or 35", "", "Single & box"),

    # ── SWEETS ────────────────────────────────────────────────
    ("Sweets", "Chocolate", "Milky Heart", "1 piece", 1, "Bestseller", ""),

    # ── SOAP ──────────────────────────────────────────────────
    ("Soap", "Pears",     "Transparent Soap", "75g",    65, "",          ""),
    ("Soap", "Lifebuoy",  "Total 10 Soap",    "100g",   45, "Low Stock", ""),
    ("Soap", "Dettol",    "Original Soap",    "75g",    52, "",          ""),
    ("Soap", "Medimix",   "Medimix Soap",     "₹10 / ₹35", "10–35", "", "Multi-price"),
    ("Soap", "Cinthol",   "Cinthol Soap",     "₹10 / ₹35", "10–35", "", "Multi-price"),
    ("Soap", "Hamam",     "Hamam Soap",       "₹10 / ₹35", "10–35", "", "Multi-price"),
    ("Soap", "Rexona",    "Rexona Soap",      "1 piece",   38,       "", ""),
    ("Soap", "Lux",       "Lux Soap",         "₹10 / ₹36", "10–36", "", "Multi-price"),
    ("Soap", "Gokul Santol", "Gokul Santol Soap", "1 piece", 40,    "", ""),

    # ── DAILY NEEDS ───────────────────────────────────────────
    ("Daily Needs", "Gold Winner",  "Rice",                    "1kg",        65,       "Low Stock", ""),
    ("Daily Needs", "Namma Kadai",  "Coconut Oil",             "200ml",      88,       "Fresh Today",""),
    ("Daily Needs", "Sugar",        "Sugar (Sakkarai)",        "250g",       13,       "",          ""),
    ("Daily Needs", "Power",        "Detergent Soap",          "₹10 / ₹20", "10–20",  "",          "Multi-price"),
    ("Daily Needs", "Rin",          "Rin Detergent Soap",      "₹10 / ₹20", "10–20",  "",          "Multi-price"),
    ("Daily Needs", "Chutti",       "Chutti Detergent Soap",   "1 piece",    15,       "",          ""),
    ("Daily Needs", "Vim",          "Vim Bar",                 "₹5 / ₹10",  "5–10",   "",          "Multi-price"),
    ("Daily Needs", "Rin",          "Rin Detergent Powder",    "₹5 / ₹10",  "5–10",   "",          "Multi-price"),
    ("Daily Needs", "Chutti",       "Chutti Detergent Powder", "₹5 / ₹10",  "5–10",   "",          "Multi-price"),
    ("Daily Needs", "Ariel",        "Ariel Detergent Powder",  "₹5 / ₹10",  "5–10",   "",          "Multi-price"),
    ("Daily Needs", "Surf Excel",   "Surf Excel Detergent",    "₹10 / ₹20", "10–20",  "",          "Multi-price"),
]

# ═══════════════════════════════════════════════════════════════
# SHEET 1 — Full Product List
# ═══════════════════════════════════════════════════════════════
ws = wb.active
ws.title = "Product List"

# Title
ws.merge_cells("A1:H1")
ws["A1"] = "AS Maligai – Complete Product & Price List"
ws["A1"].font      = Font(name="Arial", bold=True, size=15, color=WHITE)
ws["A1"].fill      = PatternFill("solid", fgColor=G_DARK)
ws["A1"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[1].height = 36

ws.merge_cells("A2:H2")
ws["A2"] = "294, East Street, Uthangal, Cuddalore – 607804  |  WhatsApp: +91 99999 99999"
ws["A2"].font      = Font(name="Arial", size=9, italic=True, color="6B7280")
ws["A2"].fill      = PatternFill("solid", fgColor="F9FAFB")
ws["A2"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[2].height = 16
ws.row_dimensions[3].height = 6   # spacer

# Legend row
ws.merge_cells("A3:H3")
ws["A3"] = (
    "🟢 Fresh Today   ⭐ Bestseller   🔴 Low Stock   "
    "Purple price = loose/rate item   Grey price = multi-price packs"
)
ws["A3"].font      = Font(name="Arial", size=8, italic=True, color="4B5563")
ws["A3"].fill      = PatternFill("solid", fgColor="F9FAFB")
ws["A3"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[3].height = 14

# Header row
headers = ["#", "Category", "Brand", "Product Name", "Unit / Size", "Price (₹)", "Status", "Notes"]
widths  = [4,   15,         16,      28,              18,            13,           14,        26]
for ci, (h, w) in enumerate(zip(headers, widths), 1):
    c = ws.cell(row=4, column=ci, value=h)
    s(c, bold=True, fg=WHITE, bg=G_MID, align="center")
    ws.column_dimensions[get_column_letter(ci)].width = w
ws.row_dimensions[4].height = 22

# Data rows with category dividers
prev_cat = None
row_num  = 5
item_num = 1

for (cat, brand, name, unit, price, badge, notes) in products:

    # Category divider
    if cat != prev_cat:
        ws.merge_cells(f"A{row_num}:H{row_num}")
        div = ws.cell(row=row_num, column=1,
                      value=f"  ▸  {cat.upper()}  ({sum(1 for p in products if p[0]==cat)} items)")
        div.font      = Font(name="Arial", bold=True, size=10, color=WHITE)
        div.fill      = PatternFill("solid", fgColor="374151")
        div.alignment = Alignment(horizontal="left", vertical="center", indent=1)
        ws.row_dimensions[row_num].height = 18
        row_num += 1
        prev_cat = cat

    bg     = cat_colors.get(cat, WHITE)
    row_bg = bg if item_num % 2 == 0 else WHITE

    # Determine price display & colour
    price_display = price if price != "" else "– Ask"
    is_loose      = isinstance(unit, str) and "per" in unit.lower()
    is_multi      = isinstance(price, str) and ("or" in str(price) or "–" in str(price))
    is_ask        = price == ""

    vals   = [item_num, cat, brand, name, unit, price_display, badge, notes]
    aligns = ["center","left","left","left","center","center","center","left"]

    for ci, (val, al) in enumerate(zip(vals, aligns), 1):
        c = ws.cell(row=row_num, column=ci, value=val)
        if ci == 2:
            s(c, bg=bg, align=al, size=9)
        elif ci == 5 and is_loose:
            s(c, bold=True, fg=PURPLE, bg=row_bg, align=al, size=9)
        elif ci == 6:
            if is_ask:
                s(c, italic=True, fg="9CA3AF", bg=row_bg, align=al, size=9)
            elif is_multi:
                s(c, bold=True, fg="1D4ED8", bg=row_bg, align=al, size=9)
            elif is_loose:
                s(c, bold=True, fg=PURPLE, bg=row_bg, align=al, size=10)
            else:
                s(c, bold=True, fg=G_DARK, bg=row_bg, align=al, size=11)
        elif ci == 7:
            if badge == "Bestseller":
                s(c, bold=True, fg=AMBER_FG, bg=AMBER_BG, align=al, size=9)
            elif badge == "Low Stock":
                s(c, bold=True, fg=RED_FG,   bg=RED_BG,   align=al, size=9)
            elif badge == "Fresh Today":
                s(c, bold=True, fg=FRESH_FG, bg=G_LIGHT,  align=al, size=9)
            else:
                s(c, bg=row_bg, align=al, size=9)
        else:
            s(c, bg=row_bg, align=al, size=10, wrap=(ci == 8))

    ws.row_dimensions[row_num].height = 20
    row_num  += 1
    item_num += 1

# Summary footer
row_num += 1
fixed_prices = [p[4] for p in products if isinstance(p[4], (int, float)) and p[4] != ""]
ws.merge_cells(f"A{row_num}:D{row_num}")
ws[f"A{row_num}"] = f"Total: {len(products)} products  |  {len(set(p[0] for p in products))} categories"
ws[f"A{row_num}"].font      = Font(name="Arial", bold=True, size=10, color=WHITE)
ws[f"A{row_num}"].fill      = PatternFill("solid", fgColor=G_DARK)
ws[f"A{row_num}"].alignment = Alignment(horizontal="center", vertical="center")

ws.merge_cells(f"E{row_num}:F{row_num}")
ws[f"E{row_num}"] = f"₹{min(fixed_prices)} – ₹{max(fixed_prices)}"
ws[f"E{row_num}"].font      = Font(name="Arial", bold=True, size=10, color=WHITE)
ws[f"E{row_num}"].fill      = PatternFill("solid", fgColor=G_DARK)
ws[f"E{row_num}"].alignment = Alignment(horizontal="center", vertical="center")

ws.merge_cells(f"G{row_num}:H{row_num}")
ws[f"G{row_num}"] = f"Avg (fixed price items): ₹{round(sum(fixed_prices)/len(fixed_prices), 1)}"
ws[f"G{row_num}"].font      = Font(name="Arial", bold=True, size=10, color=WHITE)
ws[f"G{row_num}"].fill      = PatternFill("solid", fgColor=G_DARK)
ws[f"G{row_num}"].alignment = Alignment(horizontal="center", vertical="center")
ws.row_dimensions[row_num].height = 22

ws.freeze_panes = "A5"

# ═══════════════════════════════════════════════════════════════
# SHEET 2 — Category Summary
# ═══════════════════════════════════════════════════════════════
ws2 = wb.create_sheet("Category Summary")

ws2.merge_cells("A1:F1")
ws2["A1"] = "AS Maligai – Price Range by Category"
ws2["A1"].font      = Font(name="Arial", bold=True, size=13, color=WHITE)
ws2["A1"].fill      = PatternFill("solid", fgColor=G_DARK)
ws2["A1"].alignment = Alignment(horizontal="center", vertical="center")
ws2.row_dimensions[1].height = 30

h2 = ["Category", "No. of Items", "Min Price (₹)", "Max Price (₹)", "Avg Price (₹)", "Products"]
w2 = [16, 13, 15, 15, 15, 60]
for ci, (h, w) in enumerate(zip(h2, w2), 1):
    c = ws2.cell(row=2, column=ci, value=h)
    s(c, bold=True, fg=WHITE, bg=G_MID, align="center")
    ws2.column_dimensions[get_column_letter(ci)].width = w
ws2.row_dimensions[2].height = 22

cat_data = defaultdict(list)
for (cat, brand, name, unit, price, badge, notes) in products:
    cat_data[cat].append((name, price, unit))

for ri, (cat, items) in enumerate(sorted(cat_data.items()), 3):
    fp     = [p for _, p, _ in items if isinstance(p, (int, float)) and p != ""]
    names  = " | ".join(f"{n}" for n, _, _ in items)
    bg     = cat_colors.get(cat, WHITE)
    mn     = min(fp) if fp else "–"
    mx     = max(fp) if fp else "–"
    avg    = round(sum(fp)/len(fp), 1) if fp else "–"
    vals   = [cat, len(items), mn, mx, avg, names]
    aligns = ["left","center","center","center","center","left"]
    for ci, (val, al) in enumerate(zip(vals, aligns), 1):
        c = ws2.cell(row=ri, column=ci, value=val)
        s(c, bold=(ci in (3,4)), fg=G_DARK if ci in (3,4) else "1F2937",
          bg=bg, align=al, wrap=(ci==6))
    ws2.row_dimensions[ri].height = 30

ws2.freeze_panes = "A3"

# ─── Save ─────────────────────────────────────────────────────
out = "AS_Maligai_Products.xlsx"
wb.save(out)
print(f"✅  Saved: {out}  ({len(products)} products)")
