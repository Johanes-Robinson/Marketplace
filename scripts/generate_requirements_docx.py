from __future__ import annotations

import argparse
import re
from pathlib import Path

from docx import Document
from docx.enum.section import WD_ORIENT, WD_SECTION
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.opc.constants import RELATIONSHIP_TYPE
from docx.shared import Cm, Mm, Pt, RGBColor


ROOT = Path(__file__).resolve().parents[1]
DEFAULT_SOURCE = ROOT / "docs" / "REQUIREMENT_DASAR.md"

NAVY = RGBColor(0x00, 0x56, 0x91)
ORANGE = RGBColor(0xF6, 0x8B, 0x1E)
DARK = RGBColor(0x1F, 0x29, 0x37)
GRAY = RGBColor(0x66, 0x72, 0x85)
WHITE = RGBColor(0xFF, 0xFF, 0xFF)
TABLE_BORDER = "D7E0EA"
TABLE_ALT = "F7FAFC"
CODE_FILL = "F3F4F6"

INLINE_PATTERN = re.compile(
    r"(\*\*[^*]+\*\*|`[^`]+`|\[[^\]]+\]\([^)]+\))"
)
ORDERED_PATTERN = re.compile(r"^\d+\.\s+")


def set_run_font(run, size: float | None = None, color: RGBColor | None = None):
    run.font.name = "Aptos"
    run._element.get_or_add_rPr().rFonts.set(qn("w:eastAsia"), "Aptos")
    if size is not None:
        run.font.size = Pt(size)
    if color is not None:
        run.font.color.rgb = color


def add_hyperlink(paragraph, text: str, url: str, size: float = 10.5):
    relationship_id = paragraph.part.relate_to(
        url,
        RELATIONSHIP_TYPE.HYPERLINK,
        is_external=True,
    )
    hyperlink = OxmlElement("w:hyperlink")
    hyperlink.set(qn("r:id"), relationship_id)

    run = OxmlElement("w:r")
    properties = OxmlElement("w:rPr")
    fonts = OxmlElement("w:rFonts")
    fonts.set(qn("w:ascii"), "Aptos")
    fonts.set(qn("w:hAnsi"), "Aptos")
    properties.append(fonts)
    color = OxmlElement("w:color")
    color.set(qn("w:val"), "005691")
    properties.append(color)
    underline = OxmlElement("w:u")
    underline.set(qn("w:val"), "single")
    properties.append(underline)
    size_element = OxmlElement("w:sz")
    size_element.set(qn("w:val"), str(round(size * 2)))
    properties.append(size_element)
    run.append(properties)

    text_element = OxmlElement("w:t")
    text_element.text = text
    run.append(text_element)
    hyperlink.append(run)
    paragraph._p.append(hyperlink)


def add_inline(paragraph, text: str, size: float = 10.5):
    for token in INLINE_PATTERN.split(text):
        if not token:
            continue

        if token.startswith("**") and token.endswith("**"):
            run = paragraph.add_run(token[2:-2])
            run.bold = True
            set_run_font(run, size, DARK)
        elif token.startswith("`") and token.endswith("`"):
            run = paragraph.add_run(token[1:-1])
            run.font.name = "Consolas"
            run._element.get_or_add_rPr().rFonts.set(qn("w:eastAsia"), "Consolas")
            run.font.size = Pt(max(size - 1, 8))
            run.font.color.rgb = RGBColor(0x8A, 0x3F, 0x00)
        elif token.startswith("[") and "](" in token and token.endswith(")"):
            label, url = token[1:-1].split("](", 1)
            add_hyperlink(paragraph, label, url, size)
        else:
            run = paragraph.add_run(token)
            set_run_font(run, size, DARK)


def add_field(paragraph, instruction: str, placeholder: str = ""):
    begin_run = paragraph.add_run()
    begin = OxmlElement("w:fldChar")
    begin.set(qn("w:fldCharType"), "begin")
    begin_run._r.append(begin)

    instruction_run = paragraph.add_run()
    instruction_element = OxmlElement("w:instrText")
    instruction_element.set(qn("xml:space"), "preserve")
    instruction_element.text = f" {instruction} "
    instruction_run._r.append(instruction_element)

    separate_run = paragraph.add_run()
    separate = OxmlElement("w:fldChar")
    separate.set(qn("w:fldCharType"), "separate")
    separate_run._r.append(separate)

    if placeholder:
        placeholder_run = paragraph.add_run(placeholder)
        set_run_font(placeholder_run, 9, GRAY)

    end_run = paragraph.add_run()
    end = OxmlElement("w:fldChar")
    end.set(qn("w:fldCharType"), "end")
    end_run._r.append(end)


def add_bottom_border(paragraph, color: str = "F68B1E", size: int = 18):
    paragraph_properties = paragraph._p.get_or_add_pPr()
    borders = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "4")
    bottom.set(qn("w:color"), color)
    borders.append(bottom)
    paragraph_properties.append(borders)


def set_cell_shading(cell, fill: str):
    cell_properties = cell._tc.get_or_add_tcPr()
    shading = OxmlElement("w:shd")
    shading.set(qn("w:fill"), fill)
    cell_properties.append(shading)


def set_cell_margins(cell, top=70, start=70, bottom=70, end=70):
    cell_properties = cell._tc.get_or_add_tcPr()
    margins = OxmlElement("w:tcMar")
    for side, value in (
        ("top", top),
        ("start", start),
        ("bottom", bottom),
        ("end", end),
    ):
        element = OxmlElement(f"w:{side}")
        element.set(qn("w:w"), str(value))
        element.set(qn("w:type"), "dxa")
        margins.append(element)
    cell_properties.append(margins)


def set_table_borders(table, color: str = TABLE_BORDER, size: int = 4):
    table_properties = table._tbl.tblPr
    borders = OxmlElement("w:tblBorders")
    for edge in ("top", "left", "bottom", "right", "insideH", "insideV"):
        element = OxmlElement(f"w:{edge}")
        element.set(qn("w:val"), "single")
        element.set(qn("w:sz"), str(size))
        element.set(qn("w:space"), "0")
        element.set(qn("w:color"), color)
        borders.append(element)
    table_properties.append(borders)


def set_repeat_table_header(row):
    row_properties = row._tr.get_or_add_trPr()
    repeat = OxmlElement("w:tblHeader")
    repeat.set(qn("w:val"), "true")
    row_properties.append(repeat)


def prevent_row_split(row):
    row_properties = row._tr.get_or_add_trPr()
    no_split = OxmlElement("w:cantSplit")
    row_properties.append(no_split)


def apply_column_widths(table, headers: list[str], total_cm: float):
    count = len(headers)
    if headers and headers[0] == "ID":
        if count == 6:
            weights = [0.07, 0.25, 0.12, 0.36, 0.10, 0.10]
        elif count == 5:
            weights = [0.075, 0.31, 0.17, 0.36, 0.085]
        elif count == 4:
            weights = [0.09, 0.27, 0.54, 0.10]
        else:
            weights = [1 / count] * count
    elif headers and headers[0] == "Kapabilitas":
        if count == 7:
            weights = [0.14, 0.15, 0.09, 0.09, 0.09, 0.09, 0.35]
        elif count == 4:
            weights = [0.18, 0.25, 0.22, 0.35]
        else:
            weights = [1 / count] * count
    elif headers and headers[0] == "Pilihan":
        weights = [0.16, 0.30, 0.28, 0.26] if count == 4 else [1 / count] * count
    elif headers and headers[0] == "Area":
        weights = [0.16, 0.32, 0.52] if count == 3 else [1 / count] * count
    else:
        weights = [1 / count] * count

    weight_sum = sum(weights)
    widths = [total_cm * weight / weight_sum for weight in weights]
    table.autofit = False
    table.alignment = WD_TABLE_ALIGNMENT.CENTER

    layout = OxmlElement("w:tblLayout")
    layout.set(qn("w:type"), "fixed")
    table._tbl.tblPr.append(layout)

    table_width = OxmlElement("w:tblW")
    table_width.set(qn("w:w"), str(round(total_cm * 567)))
    table_width.set(qn("w:type"), "dxa")
    table._tbl.tblPr.append(table_width)

    for row in table.rows:
        for index, cell in enumerate(row.cells):
            cell.width = Cm(widths[index])


def configure_section(section, landscape: bool = False):
    if landscape:
        section.orientation = WD_ORIENT.LANDSCAPE
        section.page_width = Mm(297)
        section.page_height = Mm(210)
        section.left_margin = Mm(16)
        section.right_margin = Mm(16)
        section.top_margin = Mm(16)
        section.bottom_margin = Mm(16)
    else:
        section.orientation = WD_ORIENT.PORTRAIT
        section.page_width = Mm(210)
        section.page_height = Mm(297)
        section.left_margin = Mm(18)
        section.right_margin = Mm(18)
        section.top_margin = Mm(18)
        section.bottom_margin = Mm(17)


def configure_styles(document):
    normal = document.styles["Normal"]
    normal.font.name = "Aptos"
    normal._element.rPr.rFonts.set(qn("w:eastAsia"), "Aptos")
    normal.font.size = Pt(10.5)
    normal.font.color.rgb = DARK
    normal.paragraph_format.space_after = Pt(5)
    normal.paragraph_format.line_spacing = 1.12

    heading_settings = {
        "Title": (29, True, NAVY, 0, 10),
        "Subtitle": (14, False, GRAY, 0, 14),
        "Heading 1": (17, True, NAVY, 16, 8),
        "Heading 2": (13, True, NAVY, 12, 5),
        "Heading 3": (11.5, True, ORANGE, 9, 4),
    }
    for style_name, (size, bold, color, before, after) in heading_settings.items():
        style = document.styles[style_name]
        style.font.name = "Aptos Display"
        style._element.rPr.rFonts.set(qn("w:eastAsia"), "Aptos Display")
        style.font.size = Pt(size)
        style.font.bold = bold
        style.font.color.rgb = color
        style.paragraph_format.space_before = Pt(before)
        style.paragraph_format.space_after = Pt(after)
        style.paragraph_format.keep_with_next = True

    for style_name in ("Heading 1", "Heading 2", "Heading 3"):
        document.styles[style_name].paragraph_format.keep_together = True

    for style_name in ("List Bullet", "List Number"):
        style = document.styles[style_name]
        style.font.name = "Aptos"
        style.font.size = Pt(10.5)
        style.paragraph_format.space_after = Pt(3)


def add_header_footer(section, header_text: str):
    section.different_first_page_header_footer = True

    header = section.header
    header_paragraph = header.paragraphs[0]
    header_paragraph.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    run = header_paragraph.add_run(header_text.upper())
    run.bold = True
    set_run_font(run, 8, GRAY)

    footer = section.footer
    footer_paragraph = footer.paragraphs[0]
    footer_paragraph.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    run = footer_paragraph.add_run("Binusian Market  |  ")
    set_run_font(run, 8, GRAY)
    run = footer_paragraph.add_run("Halaman ")
    set_run_font(run, 8, GRAY)
    add_field(footer_paragraph, "PAGE")


def add_cover(
    document,
    label: str,
    document_title: str,
    subtitle_text: str,
    intro_text: str,
    metadata: list[tuple[str, str]],
):
    paragraph = document.add_paragraph()
    paragraph.paragraph_format.space_before = Pt(42)
    run = paragraph.add_run(label)
    run.bold = True
    set_run_font(run, 10, ORANGE)

    title = document.add_paragraph(style="Title")
    run = title.add_run(document_title)

    subtitle = document.add_paragraph(style="Subtitle")
    subtitle.add_run(subtitle_text)

    accent = document.add_paragraph()
    accent.paragraph_format.space_after = Pt(22)
    add_bottom_border(accent)

    intro = document.add_paragraph()
    intro.paragraph_format.space_after = Pt(20)
    add_inline(
        intro,
        intro_text,
        11,
    )

    table = document.add_table(rows=len(metadata), cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    for index, (label, value) in enumerate(metadata):
        label_cell, value_cell = table.rows[index].cells
        label_cell.width = Cm(4)
        value_cell.width = Cm(12)
        set_cell_shading(label_cell, "EAF2F8")
        set_cell_margins(label_cell, 100, 100, 100, 100)
        set_cell_margins(value_cell, 100, 100, 100, 100)

        label_paragraph = label_cell.paragraphs[0]
        label_run = label_paragraph.add_run(label)
        label_run.bold = True
        set_run_font(label_run, 9, NAVY)

        value_paragraph = value_cell.paragraphs[0]
        value_run = value_paragraph.add_run(value)
        set_run_font(value_run, 9, DARK)

    bottom_note = document.add_paragraph()
    bottom_note.paragraph_format.space_before = Pt(26)
    run = bottom_note.add_run("Disusun untuk validasi kebutuhan sebelum implementasi.")
    run.italic = True
    set_run_font(run, 9, GRAY)

    document.add_page_break()


def add_table_of_contents(document):
    heading = document.add_paragraph("Daftar Isi")
    heading.style = document.styles["Heading 1"]

    paragraph = document.add_paragraph()
    paragraph.paragraph_format.space_before = Pt(4)
    add_field(
        paragraph,
        r'TOC \o "1-3" \h \z \u',
        "Daftar isi akan diperbarui otomatis ketika dokumen dibuka di Microsoft Word.",
    )
    document.add_page_break()


def parse_table(lines: list[str]) -> tuple[list[str], list[list[str]]]:
    raw_rows = []
    for line in lines:
        cells = [cell.strip() for cell in line.strip().strip("|").split("|")]
        if all(re.fullmatch(r":?-{3,}:?", cell or "") for cell in cells):
            continue
        raw_rows.append(cells)
    if not raw_rows:
        return [], []

    count = max(len(row) for row in raw_rows)
    rows = [row + [""] * (count - len(row)) for row in raw_rows]
    return rows[0], rows[1:]


def add_markdown_table(
    document,
    headers: list[str],
    rows: list[list[str]],
    landscape: bool,
) -> bool:
    if not headers:
        return landscape

    table = document.add_table(rows=len(rows) + 1, cols=len(headers))
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(table)
    apply_column_widths(
        table,
        headers,
        total_cm=26.3 if landscape else 17.4,
    )

    body_size = 7.7 if landscape else (8.1 if len(headers) >= 5 else 8.8)
    header_size = body_size + 0.2

    header_row = table.rows[0]
    set_repeat_table_header(header_row)
    prevent_row_split(header_row)
    for index, header in enumerate(headers):
        cell = header_row.cells[index]
        set_cell_shading(cell, "005691")
        set_cell_margins(cell)
        cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        paragraph = cell.paragraphs[0]
        paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
        paragraph.paragraph_format.space_after = Pt(0)
        paragraph.paragraph_format.line_spacing = 1.0
        run = paragraph.add_run(header)
        run.bold = True
        set_run_font(run, header_size, WHITE)

    for row_index, values in enumerate(rows, start=1):
        row = table.rows[row_index]
        prevent_row_split(row)
        for col_index, value in enumerate(values):
            cell = row.cells[col_index]
            set_cell_margins(cell)
            if row_index % 2 == 0:
                set_cell_shading(cell, TABLE_ALT)
            cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.TOP
            paragraph = cell.paragraphs[0]
            paragraph.paragraph_format.space_after = Pt(0)
            paragraph.paragraph_format.line_spacing = 1.0
            add_inline(paragraph, value, body_size)
            if col_index == 0:
                for run in paragraph.runs:
                    run.bold = True

    document.add_paragraph().paragraph_format.space_after = Pt(0)
    return landscape


def add_code_block(document, lines: list[str]):
    paragraph = document.add_paragraph()
    paragraph.paragraph_format.left_indent = Cm(0.5)
    paragraph.paragraph_format.right_indent = Cm(0.5)
    paragraph.paragraph_format.space_before = Pt(4)
    paragraph.paragraph_format.space_after = Pt(8)
    paragraph.paragraph_format.line_spacing = 1.0
    shading = OxmlElement("w:shd")
    shading.set(qn("w:fill"), CODE_FILL)
    paragraph._p.get_or_add_pPr().append(shading)

    for index, line in enumerate(lines):
        run = paragraph.add_run(line)
        run.font.name = "Consolas"
        run._element.get_or_add_rPr().rFonts.set(qn("w:eastAsia"), "Consolas")
        run.font.size = Pt(8.8)
        run.font.color.rgb = RGBColor(0x37, 0x41, 0x51)
        if index < len(lines) - 1:
            run.add_break()


def add_body(document, lines: list[str]):
    index = 0
    landscape = False

    while index < len(lines):
        line = lines[index].rstrip()
        stripped = line.strip()

        if not stripped:
            index += 1
            continue

        if stripped.startswith("```"):
            index += 1
            code_lines = []
            while index < len(lines) and not lines[index].strip().startswith("```"):
                code_lines.append(lines[index])
                index += 1
            add_code_block(document, code_lines)
            index += 1
            continue

        if stripped.startswith("|"):
            table_lines = []
            while index < len(lines) and lines[index].strip().startswith("|"):
                table_lines.append(lines[index].strip())
                index += 1
            headers, rows = parse_table(table_lines)
            is_wide = len(headers) >= 7

            if is_wide and not landscape:
                section = document.add_section(WD_SECTION.NEW_PAGE)
                configure_section(section, landscape=True)
                section.different_first_page_header_footer = False
                landscape = True

            add_markdown_table(document, headers, rows, landscape=is_wide)

            if is_wide and landscape:
                section = document.add_section(WD_SECTION.NEW_PAGE)
                configure_section(section, landscape=False)
                section.different_first_page_header_footer = False
                landscape = False
            continue

        heading_match = re.match(r"^(#{1,3})\s+(.*)$", stripped)
        if heading_match:
            level = len(heading_match.group(1))
            heading = document.add_paragraph(
                heading_match.group(2),
                style=f"Heading {level}",
            )
            heading.paragraph_format.keep_with_next = True
            index += 1
            continue

        if ORDERED_PATTERN.match(stripped):
            paragraph = document.add_paragraph(style="List Number")
            add_inline(paragraph, ORDERED_PATTERN.sub("", stripped, count=1))
            index += 1
            continue

        if stripped.startswith("- "):
            paragraph = document.add_paragraph(style="List Bullet")
            add_inline(paragraph, stripped[2:])
            index += 1
            continue

        if stripped.startswith(">"):
            paragraph = document.add_paragraph()
            paragraph.paragraph_format.left_indent = Cm(0.7)
            paragraph.paragraph_format.right_indent = Cm(0.4)
            paragraph.paragraph_format.space_before = Pt(3)
            paragraph.paragraph_format.space_after = Pt(6)
            add_bottom_border(paragraph, color="005691", size=10)
            add_inline(paragraph, stripped.lstrip("> "))
            index += 1
            continue

        paragraph = document.add_paragraph()
        paragraph.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        paragraph.paragraph_format.widow_control = True
        add_inline(paragraph, stripped)
        index += 1


def source_metadata(source_lines: list[str]) -> dict[str, str]:
    metadata = {}
    for line in source_lines:
        match = re.match(r"^\*\*([^*]+):\*\*\s*(.*?)\s*$", line)
        if match:
            metadata[match.group(1).strip()] = match.group(2).strip()
    return metadata


def build_document(args):
    source = Path(args.source).resolve()
    output = (
        Path(args.output).resolve()
        if args.output
        else source.with_suffix(".docx")
    )

    if not source.exists():
        raise FileNotFoundError(f"Source document not found: {source}")

    source_lines = source.read_text(encoding="utf-8").splitlines()
    meta = source_metadata(source_lines)
    source_title = next(
        (
            line[2:].strip()
            for line in source_lines
            if line.startswith("# ")
        ),
        "Dokumen Requirement",
    )
    document_title = args.title or source_title
    version = meta.get("Versi", "1.0")
    date = meta.get("Tanggal", "17 November 2026")
    status = meta.get("Status", "Draft")
    scope = meta.get("Ruang lingkup", "Binusian Market")

    body_start = next(
        (
            index
            for index, line in enumerate(source_lines)
            if re.match(r"^##\s+1\.", line)
        ),
        None,
    )
    if body_start is None:
        raise ValueError("Section 1 was not found in the source document.")

    document = Document()
    configure_styles(document)
    first_section = document.sections[0]
    configure_section(first_section)
    add_header_footer(
        first_section,
        f"Binusian Market  |  {document_title}",
    )

    properties = document.core_properties
    properties.title = document_title
    properties.subject = args.subject or document_title
    properties.author = "Binusian Market"
    properties.keywords = "requirements, marketplace, UMKM, survey, benchmark"
    properties.comments = f"{document_title} versi {version}"

    add_cover(
        document,
        label=args.label,
        document_title=document_title,
        subtitle_text=args.subtitle,
        intro_text=args.intro,
        metadata=[
            ("Versi", version),
            ("Tanggal", date),
            ("Status", status),
            ("Ruang lingkup", scope),
        ],
    )
    add_table_of_contents(document)
    add_body(document, source_lines[body_start:])

    settings = document.settings.element
    update_fields = OxmlElement("w:updateFields")
    update_fields.set(qn("w:val"), "true")
    settings.append(update_fields)

    output.parent.mkdir(parents=True, exist_ok=True)
    document.save(output)
    print(f"Created: {output}")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(
        description="Convert a Binusian Market Markdown requirement into a formatted Word document."
    )
    parser.add_argument(
        "--source",
        default=str(DEFAULT_SOURCE),
        help="Markdown source path.",
    )
    parser.add_argument("--output", help="Output DOCX path.")
    parser.add_argument("--title", help="Cover and document title.")
    parser.add_argument(
        "--subtitle",
        default="Marketplace UMKM Terkurasi dan Pelatihan Seller",
        help="Cover subtitle.",
    )
    parser.add_argument(
        "--label",
        default="DOKUMEN REQUIREMENT",
        help="Small label above the cover title.",
    )
    parser.add_argument(
        "--intro",
        default=(
            "Dokumen dasar untuk perancangan produk, proses bisnis, basis data, "
            "keamanan, dan modul pelatihan Binusian Market."
        ),
        help="Short introduction shown on the cover.",
    )
    parser.add_argument("--subject", help="DOCX subject metadata.")
    build_document(parser.parse_args())
