import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.section import WD_SECTION
from docx.oxml import parse_xml, OxmlElement
from docx.oxml.ns import nsdecls, qn

def generate_srs_with_dynamic_toc():
    doc = docx.Document()

    # Configure Document Settings to auto-update fields on open in Word
    settings = doc.settings.element
    update_fields = parse_xml(r'<w:updateFields %s w:val="true"/>' % nsdecls('w'))
    settings.append(update_fields)

    # Color Palette
    COLOR_PRIMARY = RGBColor(13, 122, 95)    # Muhammadiyah Emerald (#0D7A5F)
    COLOR_SECONDARY = RGBColor(30, 41, 59)   # Dark Slate (#1E293B)
    COLOR_TEXT = RGBColor(51, 65, 85)        # Body text (#334155)
    COLOR_MUTED = RGBColor(100, 116, 139)    # Muted (#64748B)
    HEX_PRIMARY = "0D7A5F"
    HEX_HEADER = "1E293B"
    HEX_LIGHT_BG = "F8FAFC"
    HEX_ZEBRA = "F1F5F9"
    HEX_CALLOUT_BG = "ECFDF5"

    # Configure Styles for Heading 1, 2, 3
    styles = doc.styles

    h1_style = styles['Heading 1']
    h1_font = h1_style.font
    h1_font.name = 'Times New Roman'
    h1_font.size = Pt(13.5)
    h1_font.bold = True
    h1_font.color.rgb = COLOR_PRIMARY
    h1_p = h1_style.paragraph_format
    h1_p.space_before = Pt(18)
    h1_p.space_after = Pt(8)
    h1_p.keep_with_next = True

    h2_style = styles['Heading 2']
    h2_font = h2_style.font
    h2_font.name = 'Times New Roman'
    h2_font.size = Pt(12)
    h2_font.bold = True
    h2_font.color.rgb = COLOR_SECONDARY
    h2_p = h2_style.paragraph_format
    h2_p.space_before = Pt(12)
    h2_p.space_after = Pt(6)
    h2_p.keep_with_next = True

    h3_style = styles['Heading 3']
    h3_font = h3_style.font
    h3_font.name = 'Times New Roman'
    h3_font.size = Pt(11)
    h3_font.bold = True
    h3_font.italic = True
    h3_font.color.rgb = COLOR_SECONDARY
    h3_p = h3_style.paragraph_format
    h3_p.space_before = Pt(8)
    h3_p.space_after = Pt(4)
    h3_p.keep_with_next = True

    def set_cell_background(cell, fill_hex):
        tcPr = cell._tc.get_or_add_tcPr()
        shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
        tcPr.append(shd)

    def set_cell_margins(cell, top=100, bottom=100, left=140, right=140):
        tcPr = cell._tc.get_or_add_tcPr()
        tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
        tcPr.append(tcMar)

    def set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4"):
        tcPr = cell._tc.get_or_add_tcPr()
        borders_elm = f'<w:tcBorders {nsdecls("w")}>'
        borders_elm += f'<w:top w:val="single" w:sz="{sz}" w:space="0" w:color="{top}"/>' if top else '<w:top w:val="none"/>'
        borders_elm += f'<w:bottom w:val="single" w:sz="{sz}" w:space="0" w:color="{bottom}"/>' if bottom else '<w:bottom w:val="none"/>'
        borders_elm += f'<w:left w:val="single" w:sz="{sz}" w:space="0" w:color="{left}"/>' if left else '<w:left w:val="none"/>'
        borders_elm += f'<w:right w:val="single" w:sz="{sz}" w:space="0" w:color="{right}"/>' if right else '<w:right w:val="none"/>'
        borders_elm += '</w:tcBorders>'
        tcPr.append(parse_xml(borders_elm))

    def add_callout(text, title="CATATAN SPESIFIKASI"):
        table = doc.add_table(rows=1, cols=1)
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        table.autofit = False
        cell = table.cell(0, 0)
        cell.width = Inches(5.52)
        set_cell_background(cell, HEX_CALLOUT_BG)
        set_cell_margins(cell, top=120, bottom=120, left=160, right=160)
        set_cell_borders(cell, top="A7F3D0", bottom="A7F3D0", left="0D7A5F", right="A7F3D0", sz="20")
        
        p = cell.paragraphs[0]
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(2)
        r_t = p.add_run(f"📌 {title}: ")
        r_t.font.name = 'Times New Roman'
        r_t.font.size = Pt(10)
        r_t.font.bold = True
        r_t.font.color.rgb = COLOR_PRIMARY
        
        r_b = p.add_run(text)
        r_b.font.name = 'Times New Roman'
        r_b.font.size = Pt(9.5)
        r_b.font.italic = True
        r_b.font.color.rgb = RGBColor(30, 41, 59)
        
        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(4)

    def add_p(text, first_indent=0.35, bold_prefix=None):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.line_spacing = 1.3
        if first_indent:
            p.paragraph_format.first_line_indent = Inches(first_indent)
        if bold_prefix:
            rb = p.add_run(bold_prefix)
            rb.font.name = 'Times New Roman'
            rb.font.size = Pt(11)
            rb.font.bold = True
            rb.font.color.rgb = COLOR_SECONDARY
        r = p.add_run(text)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(11)
        r.font.color.rgb = COLOR_TEXT
        return p

    def add_bullet(prefix, text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.left_indent = Inches(0.4)
        p.paragraph_format.first_line_indent = Inches(-0.2)
        
        rb = p.add_run("• ")
        rb.font.name = 'Times New Roman'
        rb.font.size = Pt(11)
        rb.font.bold = True
        rb.font.color.rgb = COLOR_PRIMARY
        
        if prefix:
            rp = p.add_run(prefix + " ")
            rp.font.name = 'Times New Roman'
            rp.font.size = Pt(11)
            rp.font.bold = True
            rp.font.color.rgb = COLOR_SECONDARY
            
        rt = p.add_run(text)
        rt.font.name = 'Times New Roman'
        rt.font.size = Pt(11)
        rt.font.color.rgb = COLOR_TEXT
        return p

    # ====================================================
    # SECTION 1: COVER PAGE (NO PAGE NUMBER)
    # ====================================================
    sec_cover = doc.sections[0]
    sec_cover.top_margin = Inches(1.18)    # 3 cm
    sec_cover.bottom_margin = Inches(1.18) # 3 cm
    sec_cover.left_margin = Inches(1.57)   # 4 cm
    sec_cover.right_margin = Inches(1.18)  # 3 cm
    sec_cover.page_width = Inches(8.27)
    sec_cover.page_height = Inches(11.69)
    sec_cover.different_first_page_header_footer = True

    # Title on Cover
    p_c1 = doc.add_paragraph()
    p_c1.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_c1.paragraph_format.space_before = Pt(40)
    p_c1.paragraph_format.space_after = Pt(8)
    r_c1 = p_c1.add_run("SOFTWARE REQUIREMENTS SPECIFICATION (SRS)")
    r_c1.font.name = 'Times New Roman'
    r_c1.font.size = Pt(16)
    r_c1.font.bold = True
    r_c1.font.color.rgb = COLOR_PRIMARY

    p_c2 = doc.add_paragraph()
    p_c2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_c2.paragraph_format.space_before = Pt(0)
    p_c2.paragraph_format.space_after = Pt(4)
    r_c2 = p_c2.add_run("Sistem Informasi Pengajuan dan Inventaris Logistik\n(Logistik_RSMM)\nRS Muhammadiyah Mardhatillah Randudongkal")
    r_c2.font.name = 'Times New Roman'
    r_c2.font.size = Pt(13)
    r_c2.font.bold = True
    r_c2.font.color.rgb = COLOR_SECONDARY

    p_div = doc.add_paragraph()
    p_div.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_div.paragraph_format.space_before = Pt(10)
    p_div.paragraph_format.space_after = Pt(50)
    r_div = p_div.add_run("____________________________________________________")
    r_div.font.name = 'Times New Roman'
    r_div.font.size = Pt(10)
    r_div.font.color.rgb = COLOR_PRIMARY

    # Author Block
    p_auth1 = doc.add_paragraph()
    p_auth1.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_auth1.paragraph_format.space_before = Pt(0)
    p_auth1.paragraph_format.space_after = Pt(2)
    r_a1 = p_auth1.add_run("Disusun Oleh:")
    r_a1.font.name = 'Times New Roman'
    r_a1.font.size = Pt(11)
    r_a1.font.italic = True
    r_a1.font.color.rgb = COLOR_MUTED

    p_auth2 = doc.add_paragraph()
    p_auth2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_auth2.paragraph_format.space_before = Pt(2)
    p_auth2.paragraph_format.space_after = Pt(2)
    r_a2 = p_auth2.add_run("Akhmad Noval Khusen")
    r_a2.font.name = 'Times New Roman'
    r_a2.font.size = Pt(12)
    r_a2.font.bold = True
    r_a2.font.color.rgb = COLOR_SECONDARY

    p_auth3 = doc.add_paragraph()
    p_auth3.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_auth3.paragraph_format.space_before = Pt(0)
    p_auth3.paragraph_format.space_after = Pt(2)
    r_a3 = p_auth3.add_run("NIM: 240111001")
    r_a3.font.name = 'Times New Roman'
    r_a3.font.size = Pt(11)
    r_a3.font.color.rgb = COLOR_TEXT

    p_auth4 = doc.add_paragraph()
    p_auth4.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_auth4.paragraph_format.space_before = Pt(0)
    p_auth4.paragraph_format.space_after = Pt(30)
    r_a4 = p_auth4.add_run("Program Studi S1 Informatika")
    r_a4.font.name = 'Times New Roman'
    r_a4.font.size = Pt(11)
    r_a4.font.color.rgb = COLOR_TEXT

    # Lecturer Block
    p_lec1 = doc.add_paragraph()
    p_lec1.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_lec1.paragraph_format.space_before = Pt(0)
    p_lec1.paragraph_format.space_after = Pt(2)
    r_l1 = p_lec1.add_run("Dosen Pengampu / Pembimbing:")
    r_l1.font.name = 'Times New Roman'
    r_l1.font.size = Pt(11)
    r_l1.font.italic = True
    r_l1.font.color.rgb = COLOR_MUTED

    p_lec2 = doc.add_paragraph()
    p_lec2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_lec2.paragraph_format.space_before = Pt(2)
    p_lec2.paragraph_format.space_after = Pt(70)
    r_l2 = p_lec2.add_run("Dr. Ir. Purwono, S.Kom., M.Kom.")
    r_l2.font.name = 'Times New Roman'
    r_l2.font.size = Pt(12)
    r_l2.font.bold = True
    r_l2.font.color.rgb = COLOR_SECONDARY

    # Institution Block at Bottom
    p_inst = doc.add_paragraph()
    p_inst.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_inst.paragraph_format.space_before = Pt(20)
    p_inst.paragraph_format.space_after = Pt(0)
    p_inst.paragraph_format.line_spacing = 1.2
    r_inst = p_inst.add_run(
        "PROGRAM STUDI S1 INFORMATIKA\n"
        "FAKULTAS SAINS DAN TEKNOLOGI\n"
        "UNIVERSITAS HARAPAN BANGSA\n"
        "2026"
    )
    r_inst.font.name = 'Times New Roman'
    r_inst.font.size = Pt(11.5)
    r_inst.font.bold = True
    r_inst.font.color.rgb = COLOR_SECONDARY

    # ====================================================
    # SECTION 2: PRELIMINARY (DAFTAR ISI & DAFTAR TABEL)
    # Page numbering: Roman numerals (i, ii...)
    # ====================================================
    sec_toc = doc.add_section(WD_SECTION.NEW_PAGE)
    sec_toc.header.is_linked_to_previous = False
    sec_toc.footer.is_linked_to_previous = False
    
    # Roman numbering
    pgNum_toc = parse_xml(r'<w:pgNumType %s w:fmt="lowerRoman" w:start="1"/>' % nsdecls('w'))
    sec_toc._sectPr.append(pgNum_toc)

    # Footer for TOC section
    f_toc = sec_toc.footer.paragraphs[0]
    f_toc.alignment = WD_ALIGN_PARAGRAPH.CENTER
    f_toc_r = f_toc.add_run()
    f_toc_r.font.name = 'Times New Roman'
    f_toc_r.font.size = Pt(10)
    f_toc_r.font.color.rgb = COLOR_MUTED
    f_toc._p.append(parse_xml(r'<w:fldSimple %s w:instr="PAGE"/>' % nsdecls('w')))

    # DAFTAR ISI Heading
    p_toc_head = doc.add_paragraph()
    p_toc_head.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_toc_head.paragraph_format.space_before = Pt(12)
    p_toc_head.paragraph_format.space_after = Pt(16)
    r_th = p_toc_head.add_run("DAFTAR ISI")
    r_th.font.name = 'Times New Roman'
    r_th.font.size = Pt(14)
    r_th.font.bold = True
    r_th.font.color.rgb = COLOR_PRIMARY

    # Add Word Native Dynamic TOC Field Code
    p_dyn_toc = doc.add_paragraph()
    p_dyn_toc.paragraph_format.space_before = Pt(0)
    p_dyn_toc.paragraph_format.space_after = Pt(2)
    
    fld1 = parse_xml(r'<w:fldChar %s w:fldCharType="begin"/>' % nsdecls('w'))
    instr = parse_xml(r'<w:instrText %s xml:space="preserve"> TOC \o "1-3" \h \z \u </w:instrText>' % nsdecls('w'))
    fld2 = parse_xml(r'<w:fldChar %s w:fldCharType="separate"/>' % nsdecls('w'))
    p_dyn_toc._p.append(fld1)
    p_dyn_toc._p.append(instr)
    p_dyn_toc._p.append(fld2)

    # Pre-rendered TOC entries with Right Tab & Dot Leader (7920 dxa = 5.5 inch)
    toc_items = [
        ("BAB I: PENDAHULUAN", "1", True, 0),
        ("1.1 Tujuan Dokumen (Purpose)", "1", False, 1),
        ("1.2 Ruang Lingkup Sistem (Scope)", "1", False, 1),
        ("1.3 Definisi, Akronim, dan Singkatan", "1", False, 1),
        ("1.4 Referensi Standar dan Regulasi", "2", False, 1),
        ("BAB II: DESKRIPSI KESELURUHAN (OVERALL DESCRIPTION)", "3", True, 0),
        ("2.1 Perspektif Produk (Product Perspective)", "3", False, 1),
        ("2.2 Fungsi Utama Produk (Product Functions)", "3", False, 1),
        ("2.3 Karakteristik Pengguna (User Classes and Characteristics)", "3", False, 1),
        ("2.4 Lingkungan Operasional (Operating Environment)", "4", False, 1),
        ("2.5 Batasan Desain dan Implementasi (Design & Implementation Constraints)", "4", False, 1),
        ("2.6 Asumsi dan Ketergantungan (Assumptions & Dependencies)", "4", False, 1),
        ("BAB III: KEBUTUHAN ANTARMUKA EKSTERNAL", "5", True, 0),
        ("3.1 Antarmuka Pengguna (User Interfaces)", "5", False, 1),
        ("3.2 Antarmuka Perangkat Keras (Hardware Interfaces)", "5", False, 1),
        ("3.3 Antarmuka Perangkat Lunak (Software Interfaces)", "5", False, 1),
        ("3.4 Antarmuka Komunikasi (Communication Interfaces)", "6", False, 1),
        ("BAB IV: SPESIFIKASI KEBUTUHAN FUNGSIONAL", "7", True, 0),
        ("4.1 Modul Pemohon Ruangan (Portal Ruangan)", "7", False, 1),
        ("4.2 Modul Layanan Gudang (Dashboard Logistik)", "9", False, 1),
        ("4.3 Modul Inventaris & Mutasi (Sisi Admin)", "11", False, 1),
        ("BAB V: KEBUTUHAN NON-FUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS)", "13", True, 0),
        ("5.1 Kebutuhan Performa (Performance Requirements)", "13", False, 1),
        ("5.2 Kebutuhan Keandalan & Ketersediaan (Reliability & Availability)", "13", False, 1),
        ("5.3 Kebutuhan Keamanan (Security Requirements)", "13", False, 1),
        ("5.4 Kebutuhan Kemudahan Penggunaan (Usability Requirements)", "14", False, 1),
        ("BAB VI: LEMBAR PENGESAHAN & PERSETUJUAN (SIGN-OFF & APPROVAL)", "15", True, 0),
    ]

    for title, page_str, is_major, level in toc_items:
        p_item = doc.add_paragraph()
        p_item.paragraph_format.space_before = Pt(4 if is_major else 1)
        p_item.paragraph_format.space_after = Pt(2)
        p_item.paragraph_format.line_spacing = 1.15
        if level == 1:
            p_item.paragraph_format.left_indent = Inches(0.25)
        
        # Add tab stop with dot leader at right margin
        pPr = p_item._p.get_or_add_pPr()
        tabs = parse_xml(r'<w:tabs %s><w:tab w:val="right" w:leader="dot" w:pos="7920"/></w:tabs>' % nsdecls('w'))
        pPr.append(tabs)
        
        r_t = p_item.add_run(title)
        r_t.font.name = 'Times New Roman'
        r_t.font.size = Pt(10.5 if is_major else 10)
        r_t.font.bold = is_major
        r_t.font.color.rgb = COLOR_PRIMARY if is_major else COLOR_TEXT
        
        r_p = p_item.add_run(f"\t{page_str}")
        r_p.font.name = 'Times New Roman'
        r_p.font.size = Pt(10.5 if is_major else 10)
        r_p.font.bold = is_major
        r_p.font.color.rgb = COLOR_SECONDARY if is_major else COLOR_TEXT

    fld3 = parse_xml(r'<w:fldChar %s w:fldCharType="end"/>' % nsdecls('w'))
    doc.add_paragraph()._p.append(fld3)

    # Add DAFTAR TABEL
    p_lot_head = doc.add_paragraph()
    p_lot_head.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_lot_head.paragraph_format.space_before = Pt(24)
    p_lot_head.paragraph_format.space_after = Pt(12)
    r_loth = p_lot_head.add_run("DAFTAR TABEL")
    r_loth.font.name = 'Times New Roman'
    r_loth.font.size = Pt(13)
    r_loth.font.bold = True
    r_loth.font.color.rgb = COLOR_PRIMARY

    lot_items = [
        ("Tabel 1.1 Definisi, Akronim, dan Singkatan Istilah Sistem", "2"),
        ("Tabel 2.1 Matriks Karakteristik dan Hak Akses Pengguna", "4"),
        ("Tabel 4.1 Spesifikasi Kebutuhan FR-USR-001 (Validasi Kunci Unit QR)", "7"),
        ("Tabel 4.2 Spesifikasi Kebutuhan FR-USR-002 (Penyimpanan Kontak Pemohon)", "7"),
        ("Tabel 4.3 Spesifikasi Kebutuhan FR-USR-003 (Katalog & Multi-Item)", "8"),
        ("Tabel 4.4 Spesifikasi Kebutuhan FR-USR-004 (Enforcement Jadwal & Kuota Tisu)", "8"),
        ("Tabel 4.5 Spesifikasi Kebutuhan FR-USR-005 (Mekanisme Bypass Darurat CITO)", "8"),
        ("Tabel 4.6 Spesifikasi Kebutuhan FR-USR-006 (Live Tracking Status Tiket)", "9"),
        ("Tabel 4.7 Spesifikasi Kebutuhan FR-GUD-001 (Papan Antrean Real-Time)", "9"),
        ("Tabel 4.8 Spesifikasi Kebutuhan FR-GUD-002 (Pengawasan Batas Waktu SLA 10 Menit)", "9"),
        ("Tabel 4.9 Spesifikasi Kebutuhan FR-GUD-003 (Pemicu Notifikasi WhatsApp Otomatis)", "10"),
        ("Tabel 4.10 Spesifikasi Kebutuhan FR-GUD-004 (Konfirmasi Serah Terima & Stok)", "10"),
        ("Tabel 4.11 Spesifikasi Kebutuhan FR-GUD-005 (Pengeluaran Darurat Walk-In CITO)", "10"),
        ("Tabel 4.12 Spesifikasi Kebutuhan FR-ADM-001 (Pencatatan Barang Masuk Restock)", "11"),
        ("Tabel 4.13 Spesifikasi Kebutuhan FR-ADM-002 (Pendaftaran Inventaris 9 Parameter ASPAK)", "11"),
        ("Tabel 4.14 Spesifikasi Kebutuhan FR-ADM-003 (Ekspor Laporan Mutasi ke Excel)", "12"),
        ("Tabel 4.15 Spesifikasi Kebutuhan FR-ADM-004 (Manajemen Master Unit & Cetak QR)", "12"),
        ("Tabel 5.1 Matriks Kebutuhan Non-Fungsional (Performance, Security, Usability)", "14"),
        ("Tabel 6.1 Lembar Pengesahan dan Persetujuan Tiga Pihak (Sign-Off Matrix)", "15")
    ]

    for title, page_str in lot_items:
        p_lot = doc.add_paragraph()
        p_lot.paragraph_format.space_before = Pt(1)
        p_lot.paragraph_format.space_after = Pt(2)
        p_lot.paragraph_format.line_spacing = 1.15
        
        pPr = p_lot._p.get_or_add_pPr()
        tabs = parse_xml(r'<w:tabs %s><w:tab w:val="right" w:leader="dot" w:pos="7920"/></w:tabs>' % nsdecls('w'))
        pPr.append(tabs)
        
        r_lt = p_lot.add_run(title)
        r_lt.font.name = 'Times New Roman'
        r_lt.font.size = Pt(9.5)
        r_lt.font.color.rgb = COLOR_TEXT
        
        r_lp = p_lot.add_run(f"\t{page_str}")
        r_lp.font.name = 'Times New Roman'
        r_lp.font.size = Pt(9.5)
        r_lp.font.color.rgb = COLOR_SECONDARY

    # ====================================================
    # SECTION 3: BODY (BAB I s/d BAB VI)
    # Page numbering: Arabic numerals (1, 2, 3...) starting at 1
    # ====================================================
    sec_body = doc.add_section(WD_SECTION.NEW_PAGE)
    sec_body.header.is_linked_to_previous = False
    sec_body.footer.is_linked_to_previous = False
    
    # Arabic numbering starting from 1
    pgNum_body = parse_xml(r'<w:pgNumType %s w:fmt="decimal" w:start="1"/>' % nsdecls('w'))
    sec_body._sectPr.append(pgNum_body)

    # Footer for Body section (Bottom Right: "Halaman X dari Y")
    f_body = sec_body.footer.paragraphs[0]
    f_body.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    f_b_r1 = f_body.add_run("Halaman ")
    f_b_r1.font.name = 'Times New Roman'
    f_b_r1.font.size = Pt(9.5)
    f_b_r1.font.color.rgb = COLOR_MUTED
    f_body._p.append(parse_xml(r'<w:fldSimple %s w:instr="PAGE"/>' % nsdecls('w')))

    # Header for Body section (Top Right subtle header)
    h_body = sec_body.header.paragraphs[0]
    h_body.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    h_b_r = h_body.add_run("Software Requirements Specification (SRS) — Logistik_RSMM")
    h_b_r.font.name = 'Times New Roman'
    h_b_r.font.size = Pt(8.5)
    h_b_r.font.italic = True
    h_b_r.font.color.rgb = COLOR_MUTED

    # ----------------------------------------------------
    # BAB I: PENDAHULUAN
    # ----------------------------------------------------
    doc.add_heading("BAB I: PENDAHULUAN", level=1)
    
    doc.add_heading("1.1 Tujuan Dokumen (Purpose)", level=2)
    add_p(
        "Dokumen Software Requirements Specification (SRS) ini disusun untuk mendefinisikan secara menyeluruh, formal, "
        "dan terperinci spesifikasi kebutuhan sistem perangkat lunak 'Logistik_RSMM' (Sistem Informasi Pengajuan dan "
        "Inventaris Logistik RS Muhammadiyah Mardhatillah Randudongkal). Dokumen ini berfungsi sebagai acuan baku rekayasa "
        "perangkat lunak bagi pengembang, basis verifikasi dan validasi bagi Dosen Pembimbing Tugas Akhir, serta dokumen "
        "kesepakatan operasional serah terima bagi mitra rumah sakit (Kepala Urusan Logistik dan Tim IT RSMM)."
    )

    doc.add_heading("1.2 Ruang Lingkup Sistem (Scope)", level=2)
    add_p(
        "Sistem Informasi Logistik_RSMM merupakan aplikasi web mandiri (standalone internal web system) yang mentransformasikan "
        "proses pengajuan permintaan barang habis pakai internal serta pengelolaan inventaris sarana prasarana rumah sakit. "
        "Ruang lingkup sistem mencakup dua pilar utama:"
    )
    add_bullet("Portal Pengajuan Mandiri Berbasis QR Code (Sisi Ruangan):",
        "Akses tanpa proses login (zero-authentication) berbasis pemindaian QR Code meja unik untuk 31 unit ruangan RSMM, "
        "katalog pemilihan barang medis habis pakai (BMHP) dan ATK, validasi jadwal otomatis (Senin & Kamis), pembatasan kuota tisu, "
        "jalur darurat CITO, dan pelacakan tiket secara real-time."
    )
    add_bullet("Dashboard Manajemen Terpadu Gudang & Super Admin (Sisi Loket Logistik):",
        "Papan antrean real-time (Live Queue Board) dengan timer visual SLA 10 menit, konfirmasi serah terima digital, otomatisasi "
        "notifikasi WhatsApp Gateway saat barang siap diambil, modal pengeluaran kilat darurat (walk-in 3 isian), manajemen penerimaan "
        "stok, pencatatan inventaris medis 9 parameter standar ASPAK Kemenkes RI, serta ekspor rekonsiliasi mutasi ke format Microsoft Excel (.xlsx)."
    )
    add_p(
        "Batasan luar ruang lingkup (Out of Scope versi 1.0) meliputi: integrasi langsung dengan modul billing/keuangan SIMRS, "
        "modul e-Procurement/pembelian vendor eksternal, dan pengiriman otomatis via web API langsung ke server Kemenkes ASPAK."
    )

    doc.add_heading("1.3 Definisi, Akronim, dan Singkatan", level=2)
    add_p("Berikut adalah tabel acuan istilah, singkatan, dan definisi teknis yang digunakan di seluruh dokumen SRS ini:")

    # Table 1.1
    t_acr = doc.add_table(rows=10, cols=2)
    t_acr.alignment = WD_TABLE_ALIGNMENT.CENTER
    t_acr.autofit = False
    
    acr_widths = [Inches(1.8), Inches(3.72)]
    acr_data = [
        ("SLA (Service Level Agreement)", "Standar batas waktu penyiapan barang pesanan di gudang sejak diajukan (ditetapkan ±10 menit)."),
        ("CITO (Citissime)", "Istilah medis untuk pengajuan darurat/sangat mendesak yang membutuhkan pemrosesan instan dan bypass aturan rutin."),
        ("ASPAK", "Aplikasi Sarana, Prasarana, dan Alat Kesehatan — sistem standar pendataan inventaris fasilitas kesehatan dari Kemenkes RI."),
        ("BMHP", "Barang Medis Habis Pakai (misal: kassa, spuit, plester, alkohol swab, masker medis, perban)."),
        ("ATK", "Alat Tulis Kantor dan perlengkapan administrasi unit operasional."),
        ("QR Code (Quick Response)", "Kode matriks dua dimensi yang ditempel di meja masing-masing unit kerja untuk otentikasi lokasi instan."),
        ("Zero-Authentication", "Mekanisme pengajuan tanpa username dan password, mengandalkan token terenkripsi yang tertanam pada URL QR Code."),
        ("WA Gateway", "Layanan antarmuka pemrograman aplikasi (API) pihak ketiga (Fonnte/Wablas) untuk pengiriman notifikasi instan ke WhatsApp."),
        ("Karu", "Kepala Ruangan yang memiliki wewenang menyetujui pengajuan barang darurat/CITO di masing-masing unit.")
    ]
    
    h_acr = t_acr.rows[0].cells
    h_acr[0].width, h_acr[1].width = acr_widths[0], acr_widths[1]
    set_cell_background(h_acr[0], HEX_HEADER)
    set_cell_background(h_acr[1], HEX_HEADER)
    set_cell_margins(h_acr[0], top=80, bottom=80, left=90, right=90)
    set_cell_margins(h_acr[1], top=80, bottom=80, left=90, right=90)
    set_cell_borders(h_acr[0], sz="6")
    set_cell_borders(h_acr[1], sz="6")
    
    p0 = h_acr[0].paragraphs[0]
    p0.add_run("Istilah / Singkatan").font.bold = True
    p0.runs[0].font.name = 'Times New Roman'; p0.runs[0].font.color.rgb = RGBColor(255, 255, 255); p0.runs[0].font.size = Pt(9.5)
    
    p1 = h_acr[1].paragraphs[0]
    p1.add_run("Definisi dan Keterangan Operasional").font.bold = True
    p1.runs[0].font.name = 'Times New Roman'; p1.runs[0].font.color.rgb = RGBColor(255, 255, 255); p1.runs[0].font.size = Pt(9.5)
    
    for idx, (term, defn) in enumerate(acr_data):
        row = t_acr.rows[idx + 1]
        c0, c1 = row.cells[0], row.cells[1]
        c0.width, c1.width = acr_widths[0], acr_widths[1]
        bg = HEX_ZEBRA if idx % 2 == 1 else "FFFFFF"
        set_cell_background(c0, bg)
        set_cell_background(c1, bg)
        set_cell_margins(c0, top=60, bottom=60, left=80, right=80)
        set_cell_margins(c1, top=60, bottom=60, left=80, right=80)
        set_cell_borders(c0, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
        set_cell_borders(c1, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
        
        pr0 = c0.paragraphs[0]; pr0.paragraph_format.space_before = Pt(0); pr0.paragraph_format.space_after = Pt(0)
        r0 = pr0.add_run(term); r0.font.name = 'Times New Roman'; r0.font.size = Pt(9); r0.font.bold = True; r0.font.color.rgb = COLOR_SECONDARY
        
        pr1 = c1.paragraphs[0]; pr1.paragraph_format.space_before = Pt(0); pr1.paragraph_format.space_after = Pt(0)
        pr1.paragraph_format.line_spacing = 1.15
        r1 = pr1.add_run(defn); r1.font.name = 'Times New Roman'; r1.font.size = Pt(9); r1.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    doc.add_heading("1.4 Referensi Standar dan Regulasi", level=2)
    add_bullet("IEEE Std 830-1998:", "IEEE Recommended Practice for Software Requirements Specifications.")
    add_bullet("ISO/IEC/IEEE 29148:2018:", "Systems and software engineering — Life cycle processes — Requirements engineering.")
    add_bullet("Permenkes No. 31 Tahun 2018:", "Aplikasi Sarana, Prasarana, dan Alat Kesehatan (ASPAK) Fasilitas Pelayanan Kesehatan.")
    add_bullet("PRD Logistik_RSMM Versi 1.0 (Oktober 2026):", "Dokumen Persyaratan Produk Logistik RS Muhammadiyah Mardhatillah.")

    # ----------------------------------------------------
    # BAB II: DESKRIPSI KESELURUHAN
    # ----------------------------------------------------
    doc.add_heading("BAB II: DESKRIPSI KESELURUHAN (OVERALL DESCRIPTION)", level=1)
    
    doc.add_heading("2.1 Perspektif Produk (Product Perspective)", level=2)
    add_p(
        "Logistik_RSMM diposisikan sebagai sistem mandiri (self-contained web application) berbasis intranet dan jaringan lokal "
        "rumah sakit. Sistem menggantikan buku ekspedisi fisik manual dan spreadsheet terpisah yang rentan selisih data, hilang arsip, "
        "dan memperlambat pelayanan gudang. Sistem berinteraksi dengan pengguna melalui perangkat bergerak (smartphone staf perawat "
        "di ruangan) dan PC desktop di loket gudang serta ruang IT."
    )

    doc.add_heading("2.2 Fungsi Utama Produk (Product Functions)", level=2)
    add_bullet("F-01 Registrasi & Kunci Unit QR:", "Mengidentifikasi unit ruangan pengaju secara instan dari token acak QR tanpa input manual.")
    add_bullet("F-02 Enforcement Aturan Bisnis:", "Mengunci form pengajuan secara otomatis di luar Senin & Kamis, serta membatasi kuota tisu (1 pcs/Senin).")
    add_bullet("F-03 Penanganan Darurat CITO:", "Memfasilitasi bypass jadwal dan kuota dengan mencatat alasan darurat medis dan nama Karu penyetuju.")
    add_bullet("F-04 Manajemen Antrean Livewire:", "Menampilkan tiket masuk real-time di PC gudang tanpa perlu refresh manual.")
    add_bullet("F-05 Pengawasan SLA 10 Menit:", "Memberikan peringatan visual countdown timer SLA penyiapan barang (Hijau -> Oranye -> Merah).")
    add_bullet("F-06 Serah Terima Digital & WhatsApp:", "Memicu pesan WhatsApp saat barang siap diambil dan memotong stok otomatis saat serah terima.")
    add_bullet("F-07 Pengeluaran Kilat Walk-In:", "Form darurat 3 isian bagi perawat yang datang langsung ke gudang pada kondisi insidental.")
    add_bullet("F-08 Inventaris Standar ASPAK:", "Pencatatan aset medis terstruktur sesuai 9 parameter wajib standar Kemenkes RI.")
    add_bullet("F-09 Rekonsiliasi & Ekspor Laporan:", "Menghasilkan laporan mutasi harian dan bulanan terperinci dalam format Excel (.xlsx).")

    doc.add_heading("2.3 Karakteristik Pengguna (User Classes and Characteristics)", level=2)
    
    t_usr = doc.add_table(rows=4, cols=4)
    t_usr.alignment = WD_TABLE_ALIGNMENT.CENTER
    t_usr.autofit = False
    usr_w = [Inches(1.2), Inches(1.5), Inches(1.5), Inches(1.32)]
    usr_headers = ["Kategori Pengguna", "Unit Kerja / Profil", "Metode Hak Akses", "Kewenangan Utama"]
    
    h_usr = t_usr.rows[0].cells
    for i, title in enumerate(usr_headers):
        h_usr[i].width = usr_w[i]
        set_cell_background(h_usr[i], HEX_HEADER)
        set_cell_margins(h_usr[i], top=80, bottom=80, left=80, right=80)
        set_cell_borders(h_usr[i], sz="6")
        p = h_usr[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        r = p.add_run(title)
        r.font.name = 'Times New Roman'; r.font.size = Pt(9); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)

    user_rows = [
        ("Staf Unit Ruangan (31 Unit)", "Perawat, bidan, penunjang medis, kasir, staf adm.", "Scan QR Meja (Zero-Login / Token URL)", "Mengajukan tiket barang, melacak status, simpan kontak di LocalStorage."),
        ("Petugas Gudang (Operator)", "Operator & pelaksana fisik Gudang Logistik RSMM.", "Login Akun Session (Username & Password)", "Memproses antrean, pantau timer SLA, klik siap ambil (WA), serah terima."),
        ("Super Admin (Logistik & IT)", "Kepala Urusan Logistik dan Tim IT RSMM.", "Login Akun Administrator Terenkripsi", "Master 31 unit, cetak QR, barang masuk, aset ASPAK, config WA, ekspor mutasi.")
    ]

    for idx, rdata in enumerate(user_rows):
        row = t_usr.rows[idx + 1]
        bg = HEX_ZEBRA if idx % 2 == 1 else "FFFFFF"
        for c_idx, val in enumerate(rdata):
            cell = row.cells[c_idx]
            cell.width = usr_w[c_idx]
            set_cell_background(cell, bg)
            set_cell_margins(cell, top=60, bottom=60, left=80, right=80)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if c_idx == 0 else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            r = p.add_run(val)
            r.font.name = 'Times New Roman'; r.font.size = Pt(8.5)
            if c_idx == 0:
                r.font.bold = True; r.font.color.rgb = COLOR_PRIMARY
            else:
                r.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    doc.add_heading("2.4 Lingkungan Operasional (Operating Environment)", level=2)
    add_bullet("Sisi Klien Ruangan:", "Peramban mobile modern (Google Chrome, Apple Safari) pada Android 10+ atau iOS 14+ dengan resolusi minimum 390x844 px.")
    add_bullet("Sisi Gudang & Administrasi:", "Peramban desktop (Google Chrome, Microsoft Edge) pada PC berbasis Windows 10/11 dengan resolusi minimal 1366x768 px (optimal 1920x1080 px).")
    add_bullet("Sisi Server Perangkat Lunak:", "Web Server Apache/Nginx, PHP 8.2+, MySQL 8.0, di lingkungan lokal intranet RSMM atau Laragon Web Stack.")

    doc.add_heading("2.5 Batasan Desain dan Implementasi (Design & Implementation Constraints)", level=2)
    add_bullet("Batasan Zero-Login:", "Ruangan tidak diberikan akun login username/password untuk mencegah perawat lupa sandi. Keamanan akses murni bertumpu pada keunikan string `qr_token` yang dapat diregenerasi sewaktu-waktu.")
    add_bullet("Dependensi WhatsApp Gateway:", "Notifikasi bergantung pada stabilitas koneksi internet server menuju API Fonnte/Wablas. Gangguan gateway tidak boleh menggagalkan status sistem (wajib asinkron via Laravel Queue Job).")
    add_bullet("Integritas Mutasi Ledger:", "Semua perubahan stok (masuk/keluar) harus bersifat append-only (tidak boleh di-hard delete) untuk menjamin akuntabilitas audit.")

    doc.add_heading("2.6 Asumsi dan Ketergantungan (Assumptions & Dependencies)", level=2)
    add_bullet("Infrastruktur Jaringan:", "Jaringan Wi-Fi/Intranet RSMM menjangkau seluruh 31 meja unit kerja dengan stabilitas memadai.")
    add_bullet("Pemasangan Stiker QR:", "Stiker QR fisik telah terverifikasi, dicetak dengan laminasi anti-air, dan tertempel di meja kerja sebelum pengajuan dibuka.")
    add_bullet("Katalog dan Stok Awal:", "Daftar master barang dan stok opname awal telah diinputkan oleh Bagian Logistik.")

    # ----------------------------------------------------
    # BAB III: KEBUTUHAN ANTARMUKA EKSTERNAL
    # ----------------------------------------------------
    doc.add_heading("BAB III: KEBUTUHAN ANTARMUKA EKSTERNAL", level=1)
    
    doc.add_heading("3.1 Antarmuka Pengguna (User Interfaces)", level=2)
    add_p(
        "Antarmuka pengguna dirancang adaptif berdasarkan profil perangkat pengguna:"
    )
    add_bullet("Antarmuka Mobile Ruangan (Viewport 390px):",
        "Layout mobile-first dengan tombol sentuh minimal berdimensi 48x48 px. Menggunakan nuansa warna medis Muhammadiyah (#0D7A5F). "
        "Informasi lokasi unit terkunci di header. Keranjang belanja multi-item yang intuitif dengan modal konfirmasi dua langkah sebelum pengiriman."
    )
    add_bullet("Antarmuka Desktop Gudang & Admin (Viewport 1440px):",
        "Dashboard berkerapatan informasi tinggi (high-density data board). Papan antrean berbasis kolom status dengan penanda badge warna "
        "(Hijau = Siap Diambil, Oranye = Luar Jadwal, Merah = Darurat CITO / SLA terlewati). Modal interaktif untuk pengeluaran kilat walk-in."
    )

    doc.add_heading("3.2 Antarmuka Perangkat Keras (Hardware Interfaces)", level=2)
    add_bullet("Kamera Perangkat Bergerak:", "Kamera smartphone bawaan staf untuk membaca QR Code meja beresolusi minimal 2 MP.")
    add_bullet("PC Terminal Gudang:", "PC Desktop di loket gudang dengan layar minimal 19 inch, keyboard, mouse, dan kartu jaringan LAN/Wi-Fi.")
    add_bullet("Printer Stiker / Dokumen:", "Printer laser/thermal untuk mencetak lembar QR Code meja berformat PDF/PNG siap tempel.")

    doc.add_heading("3.3 Antarmuka Perangkat Lunak (Software Interfaces)", level=2)
    add_bullet("Database Management System (DBMS):", "MySQL 8.0 melalui konektor PDO PHP dengan transaksi ACID untuk pemotongan stok konsisten.")
    add_bullet("Framework Backend:", "Laravel 11 berbasis PHP 8.2+ dengan Eloquent ORM.")
    add_bullet("WhatsApp Gateway REST API:", "Endpoint Fonnte/Wablas melalui HTTP POST (JSON Payload: target phone, message template, API token).")
    add_bullet("Library Excel Engine:", "Maatwebsite/Laravel-Excel untuk konversi data transaksi menjadi berkas biner `.xlsx`.")

    doc.add_heading("3.4 Antarmuka Komunikasi (Communication Interfaces)", level=2)
    add_bullet("Protokol Transfer Data:", "Protokol HTTP/HTTPS port 80/443 dengan enkripsi TLS untuk komunikasi klien-server.")
    add_bullet("Protokol Webhook & Asinkron:", "Komunikasi asinkron menggunakan Laravel Database Queue Worker untuk mencegah latency pengiriman pesan WhatsApp.")

    # ----------------------------------------------------
    # BAB IV: SPESIFIKASI KEBUTUHAN FUNGSIONAL
    # ----------------------------------------------------
    doc.add_heading("BAB IV: SPESIFIKASI KEBUTUHAN FUNGSIONAL", level=1)
    add_p(
        "Kebutuhan fungsional dikelompokkan ke dalam tiga domain utama: Modul Pemohon Ruangan, Modul Layanan Gudang, "
        "dan Modul Inventaris & Administrasi. Setiap butir kebutuhan dilengkapi dengan kode unik, deskripsi, masukan (input), "
        "logika proses, luaran (output), dan derajat kepentingan."
    )

    doc.add_heading("4.1 Modul Pemohon Ruangan (Portal Ruangan)", level=2)

    fr_ruangan = [
        ("FR-USR-001", "Validasi Kunci Unit Otomatis (QR Token)", "Must",
         "URL hasil scan QR Code berisi parameter string token unit meja.",
         "Sistem memvalidasi `qr_token` via middleware; mencocokkan ke tabel `units`; jika valid, mengunci identitas nama unit di sesi form.",
         "Form pengajuan terbuka dengan identitas nama unit terkunci secara otomatis tanpa dropdown pilihan."),
        
        ("FR-USR-002", "Penyimpanan Kontak Pemohon Mandiri", "Must",
         "Input Nama Pemohon dan Nomor WhatsApp pada pengajuan pertama.",
         "Sistem menyimpan data pemohon ke LocalStorage peramban perangkat; form otomatis terisi saat scan QR berikutnya.",
         "Data nama dan nomor WA terisi otomatis pada kunjungan berikutnya."),
        
        ("FR-USR-003", "Katalog & Pemilihan Multi-Item", "Must",
         "Pilihan item barang habis pakai (BMHP/ATK) dan kuantitas per item.",
         "Sistem mengecek ketersediaan stok fisik di database; memvalidasi nilai kuantitas > 0; memasukkan ke keranjang tiket.",
         "Daftar item belanjaan tampil dengan rincian nama, jumlah, dan tombol hapus/edit."),

        ("FR-USR-004", "Enforcement Aturan Jadwal & Kuota Tisu", "Must",
         "Hari pengajuan sistem (Senin/Kamis) dan kuantitas item tisu.",
         "Sistem memeriksa hari saat ini. Di luar Senin & Kamis, form terkunci. Item tisu hanya muncul hari Senin max 1 pcs (kecuali Radiologi max 3 pcs/minggu).",
         "Pesan penolakan bila melanggar aturan rutin disertai opsi rekomendasi jalur CITO."),

        ("FR-USR-005", "Mekanisme Bypass Darurat CITO", "Must",
         "Centang 'Darurat CITO', teks alasan mendesak, dan nama Karu penyetuju.",
         "Sistem memvalidasi keberadaan alasan dan nama Karu; membuka blokir form jadwal/kuota; membubuhkan penanda `is_cito = true`.",
         "Tiket darurat berhasil dikirim dengan badge Merah CITO di papan gudang."),

        ("FR-USR-006", "Live Tracking Status Tiket", "Must",
         "Nomor tiket unik yang digenerate setelah submit berhasil.",
         "Sistem menampilkan status terkini (Diajukan -> Diproses -> Siap Diambil -> Selesai) secara reaktif.",
         "Halaman visual status tahapan tiket yang dapat diakses pemohon dari riwayat ponselnya.")
    ]

    for fr in fr_ruangan:
        t = doc.add_table(rows=5, cols=2)
        t.alignment = WD_TABLE_ALIGNMENT.CENTER
        t.autofit = False
        t_w = [Inches(1.5), Inches(4.02)]
        
        r0 = t.rows[0].cells
        r0[0].width, r0[1].width = t_w[0], t_w[1]
        set_cell_background(r0[0], HEX_HEADER)
        set_cell_background(r0[1], HEX_HEADER)
        set_cell_margins(r0[0], top=60, bottom=60, left=80, right=80)
        set_cell_margins(r0[1], top=60, bottom=60, left=80, right=80)
        set_cell_borders(r0[0], sz="6")
        set_cell_borders(r0[1], sz="6")
        
        p = r0[0].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"{fr[1]} [Prioritas: {fr[2]}]")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)

        fields = [("Masukan (Input)", fr[3]), ("Logika Proses", fr[4]), ("Keluaran (Output)", fr[5])]
        for f_idx, (flbl, fval) in enumerate(fields):
            row = t.rows[f_idx + 1].cells
            row[0].width, row[1].width = t_w[0], t_w[1]
            set_cell_background(row[0], HEX_LIGHT_BG)
            set_cell_background(row[1], "FFFFFF")
            set_cell_margins(row[0], top=50, bottom=50, left=80, right=80)
            set_cell_margins(row[1], top=50, bottom=50, left=80, right=80)
            set_cell_borders(row[0], sz="4")
            set_cell_borders(row[1], sz="4")
            
            p0 = row[0].paragraphs[0]; p0.paragraph_format.space_before = Pt(0); p0.paragraph_format.space_after = Pt(0)
            r0 = p0.add_run(flbl)
            r0.font.name = 'Times New Roman'; r0.font.size = Pt(9); r0.font.bold = True; r0.font.color.rgb = COLOR_SECONDARY
            
            p1 = row[1].paragraphs[0]; p1.paragraph_format.space_before = Pt(0); p1.paragraph_format.space_after = Pt(0)
            p1.paragraph_format.line_spacing = 1.15
            r1 = p1.add_run(fval)
            r1.font.name = 'Times New Roman'; r1.font.size = Pt(9); r1.font.color.rgb = COLOR_TEXT

        doc.add_paragraph().paragraph_format.space_after = Pt(4)

    doc.add_heading("4.2 Modul Layanan Gudang (Dashboard Logistik)", level=2)

    fr_gudang = [
        ("FR-GUD-001", "Papan Antrean Real-Time (Live Queue Board)", "Must",
         "Event tiket baru yang disubmit dari 31 unit ruangan.",
         "Sistem menggunakan reaktivitas Livewire polling (interval 5 detik); merender kartu tiket baru tanpa reload halaman browser.",
         "Kartu tiket muncul seketika di kolom antrean gudang disertai bunyi/indikator visual notifikasi."),

        ("FR-GUD-002", "Pengawasan Batas Waktu SLA 10 Menit", "Must",
         "Timestamp pengajuan tiket (`submitted_at`).",
         "Sistem menghitung sisa waktu mundur 10 menit; transisi badge: Hijau (waktu aman), Oranye (mendekati batas), Merah berkedip (SLA terlewati).",
         "Indikator timer hitung mundur visual yang terupdate setiap detik."),

        ("FR-GUD-003", "Pemicu Otomatis Notifikasi WhatsApp", "Must",
         "Klik tombol 'Siap Diambil' oleh petugas gudang pada tiket pesanan.",
         "Sistem mengubah status menjadi 'Siap Diambil', mencatat `ready_at`, dan melempar job pengiriman pesan WhatsApp ke antrean latar belakang.",
         "Pesan WhatsApp masuk ke ponsel pemohon memberitahukan barang siap diambil di loket gudang."),

        ("FR-GUD-004", "Konfirmasi Serah Terima & Pemotongan Stok", "Must",
         "Klik tombol 'Konfirmasi Serah Terima' saat pemohon mengambil barang di gudang.",
         "Sistem menjalankan database transaction: mencatat `handed_over_at`, memotong saldo stok tabel `items`, dan mencatat riwayat ke `stock_movements`.",
         "Status tiket beralih ke 'Selesai', saldo stok berkurang, logbook serah terima digital terarsip permanen."),

        ("FR-GUD-005", "Pengeluaran Darurat Kilat (Walk-In CITO)", "Must",
         "Modal form 3 isian: Unit Ruangan, Pilihan Barang Habis Pakai, Jumlah Pengeluaran.",
         "Sistem memvalidasi stok; memotong stok instan; membuat entri mutasi darurat dengan keterangan walk-in tanpa tiket berbelit.",
         "Stok terpotong langsung di tempat dan tercatat rapi di ledger mutasi.")
    ]

    for fr in fr_gudang:
        t = doc.add_table(rows=5, cols=2)
        t.alignment = WD_TABLE_ALIGNMENT.CENTER
        t.autofit = False
        t_w = [Inches(1.5), Inches(4.02)]
        
        r0 = t.rows[0].cells
        r0[0].width, r0[1].width = t_w[0], t_w[1]
        set_cell_background(r0[0], HEX_HEADER)
        set_cell_background(r0[1], HEX_HEADER)
        set_cell_margins(r0[0], top=60, bottom=60, left=80, right=80)
        set_cell_margins(r0[1], top=60, bottom=60, left=80, right=80)
        set_cell_borders(r0[0], sz="6")
        set_cell_borders(r0[1], sz="6")
        
        p = r0[0].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"{fr[1]} [Prioritas: {fr[2]}]")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)

        fields = [("Masukan (Input)", fr[3]), ("Logika Proses", fr[4]), ("Keluaran (Output)", fr[5])]
        for f_idx, (flbl, fval) in enumerate(fields):
            row = t.rows[f_idx + 1].cells
            row[0].width, row[1].width = t_w[0], t_w[1]
            set_cell_background(row[0], HEX_LIGHT_BG)
            set_cell_background(row[1], "FFFFFF")
            set_cell_margins(row[0], top=50, bottom=50, left=80, right=80)
            set_cell_margins(row[1], top=50, bottom=50, left=80, right=80)
            set_cell_borders(row[0], sz="4")
            set_cell_borders(row[1], sz="4")
            
            p0 = row[0].paragraphs[0]; p0.paragraph_format.space_before = Pt(0); p0.paragraph_format.space_after = Pt(0)
            r0 = p0.add_run(flbl)
            r0.font.name = 'Times New Roman'; r0.font.size = Pt(9); r0.font.bold = True; r0.font.color.rgb = COLOR_SECONDARY
            
            p1 = row[1].paragraphs[0]; p1.paragraph_format.space_before = Pt(0); p1.paragraph_format.space_after = Pt(0)
            p1.paragraph_format.line_spacing = 1.15
            r1 = p1.add_run(fval)
            r1.font.name = 'Times New Roman'; r1.font.size = Pt(9); r1.font.color.rgb = COLOR_TEXT

        doc.add_paragraph().paragraph_format.space_after = Pt(4)

    doc.add_heading("4.3 Modul Inventaris & Mutasi (Sisi Admin)", level=2)

    fr_inv = [
        ("FR-ADM-001", "Pencatatan Barang Masuk (Restock)", "Must",
         "Item BMHP/ATK, jumlah masuk, tanggal penerimaan, distributor/supplier rekanan.",
         "Sistem menambahkan stok di `items`, mencatat data di `stock_receipts`, dan membuat mutasi kredit di `stock_movements`.",
         "Saldo stok bertambah otomatis dan tercatat pada riwayat penerimaan."),

        ("FR-ADM-002", "Pendaftaran Inventaris Medis 9 Parameter ASPAK", "Must",
         "Form 9 parameter: No Urut, Nama Alat, No Inventaris, Serial Number, Merk, Tipe, Tahun Pengadaan, Distributor, Izin Edar AKL/AKD.",
         "Sistem memvalidasi keunikan Nomor Inventaris dan Serial Number fisik; menyimpan entitas ke tabel `assets`.",
         "Aset alat kesehatan terdaftar rapi sesuai format standar akreditasi ASPAK Kemenkes RI."),

        ("FR-ADM-003", "Ekspor Laporan Rekonsiliasi Mutasi ke Excel", "Must",
         "Filter rentang tanggal, filter unit ruangan, dan filter kategori barang.",
         "Sistem mengkueri saldo awal, pergerakan masuk, pengeluaran tiket, pengeluaran walk-in, dan saldo akhir; menyusunnya via Laravel-Excel.",
         "File biner spreadsheet `.xlsx` siap unduh, cetak, dan audit internal rumah sakit."),

        ("FR-ADM-004", "Manajemen Master Unit & Cetak QR Meja", "Must",
         "Nama unit baru, kelompok (Medis/Penunjang/Manajemen), status aktif.",
         "Sistem membuat record di tabel `units`, men-generate string acak unik `qr_token`, dan me-render QR Code dengan nama unit siap cetak.",
         "File dokumen/stiker QR Code dengan branding RSMM siap ditempel di meja unit.")
    ]

    for fr in fr_inv:
        t = doc.add_table(rows=5, cols=2)
        t.alignment = WD_TABLE_ALIGNMENT.CENTER
        t.autofit = False
        t_w = [Inches(1.5), Inches(4.02)]
        
        r0 = t.rows[0].cells
        r0[0].width, r0[1].width = t_w[0], t_w[1]
        set_cell_background(r0[0], HEX_HEADER)
        set_cell_background(r0[1], HEX_HEADER)
        set_cell_margins(r0[0], top=60, bottom=60, left=80, right=80)
        set_cell_margins(r0[1], top=60, bottom=60, left=80, right=80)
        set_cell_borders(r0[0], sz="6")
        set_cell_borders(r0[1], sz="6")
        
        p = r0[0].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]; p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"{fr[1]} [Prioritas: {fr[2]}]")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)

        fields = [("Masukan (Input)", fr[3]), ("Logika Proses", fr[4]), ("Keluaran (Output)", fr[5])]
        for f_idx, (flbl, fval) in enumerate(fields):
            row = t.rows[f_idx + 1].cells
            row[0].width, row[1].width = t_w[0], t_w[1]
            set_cell_background(row[0], HEX_LIGHT_BG)
            set_cell_background(row[1], "FFFFFF")
            set_cell_margins(row[0], top=50, bottom=50, left=80, right=80)
            set_cell_margins(row[1], top=50, bottom=50, left=80, right=80)
            set_cell_borders(row[0], sz="4")
            set_cell_borders(row[1], sz="4")
            
            p0 = row[0].paragraphs[0]; p0.paragraph_format.space_before = Pt(0); p0.paragraph_format.space_after = Pt(0)
            r0 = p0.add_run(flbl)
            r0.font.name = 'Times New Roman'; r0.font.size = Pt(9); r0.font.bold = True; r0.font.color.rgb = COLOR_SECONDARY
            
            p1 = row[1].paragraphs[0]; p1.paragraph_format.space_before = Pt(0); p1.paragraph_format.space_after = Pt(0)
            p1.paragraph_format.line_spacing = 1.15
            r1 = p1.add_run(fval)
            r1.font.name = 'Times New Roman'; r1.font.size = Pt(9); r1.font.color.rgb = COLOR_TEXT

        doc.add_paragraph().paragraph_format.space_after = Pt(4)

    # ----------------------------------------------------
    # BAB V: KEBUTUHAN NON-FUNGSIONAL
    # ----------------------------------------------------
    doc.add_heading("BAB V: KEBUTUHAN NON-FUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS)", level=1)
    add_p(
        "Kebutuhan non-fungsional menetapkan kriteria kualitas teknis, batasan operasional, performa, dan keandalan "
        "yang wajib dipenuhi oleh sistem Logistik_RSMM."
    )

    doc.add_heading("5.1 Kebutuhan Performa (Performance Requirements)", level=2)
    add_bullet("NFR-PRF-001 (Response Time):", "Waktu muat halaman pengajuan form mobile via scan QR harus berada di bawah 2.0 detik pada jaringan Wi-Fi lokal rumah sakit dengan beban normal.")
    add_bullet("NFR-PRF-002 (Real-Time Polling):", "Papan antrean Live Queue Board gudang harus memperbarui data pesanan baru masuk dalam interval maksimal 5 detik tanpa perlu tindakan refresh oleh operator.")
    add_bullet("NFR-PRF-003 (SLA Compliance):", "Sistem dirancang untuk mendukung pencapaian target penyiapan barang pesanan di gudang dengan SLA <= 10 menit untuk minimal 90% pesanan rutin.")

    doc.add_heading("5.2 Kebutuhan Keandalan & Ketersediaan (Reliability & Availability)", level=2)
    add_bullet("NFR-REL-001 (Availability 99.5%):", "Sistem harus memiliki tingkat ketersediaan (uptime) minimal 99.5% selama jam kerja operasional logistik rumah sakit (07.00 - 21.00 WIB).")
    add_bullet("NFR-REL-002 (WhatsApp Queue Retry):", "Pengiriman pesan WhatsApp harus memanfaatkan sistem antrean (Queue) berulang (retry mechanism hingga 3 kali) agar kegagalan sesaat koneksi internet tidak menyebabkan pesan gagal permanen.")
    add_bullet("NFR-REL-003 (Automated Backup):", "Sistem basis data harus mendukung mekanisme pencadangan otomatis (automated daily backup) setiap akhir jam kerja untuk mencegah kehilangan data transaksi.")

    doc.add_heading("5.3 Kebutuhan Keamanan (Security Requirements)", level=2)
    add_bullet("NFR-SEC-001 (Integritas QR Token):", "Parameter `qr_token` pada URL harus menggunakan algoritma kriptografi acak (hash/UUID minimal 32 karakter) yang tidak dapat ditebak secara sekuensial.")
    add_bullet("NFR-SEC-002 (Password Hashing):", "Kata sandi akun petugas gudang dan super admin harus disimpan menggunakan algoritma hashing standar industri yang kuat (bcrypt dengan work factor memadai).")
    add_bullet("NFR-SEC-003 (CSRF & Injection Protection):", "Semua pengiriman formulir wajib dilindungi token Cross-Site Request Forgery (CSRF) dan proteksi injeksi SQL via prepared statement Eloquent ORM.")

    doc.add_heading("5.4 Kebutuhan Kemudahan Penggunaan (Usability Requirements)", level=2)
    add_bullet("NFR-USE-001 (Alur Cepat < 60s):", "Staf ruangan harus dapat menyelesaikan pengajuan barang dari pemindaian QR hingga submit berhasil dalam waktu kurang dari 60 detik (efisiensi usability).")
    add_bullet("NFR-USE-002 (Aksesibilitas Visual Medis):", "Antarmuka harus menggunakan kontras warna ramah mata sesuai palet Muhammadiyah Medis (#0D7A5F dan Slate netral #F8FAFC) dengan ukuran font minimal 14 px di layar smartphone.")

    # ----------------------------------------------------
    # BAB VI: LEMBAR PENGESAHAN & PERSETUJUAN
    # ----------------------------------------------------
    doc.add_page_break()
    
    doc.add_heading("BAB VI: LEMBAR PENGESAHAN & PERSETUJUAN (SIGN-OFF & APPROVAL)", level=1)
    
    add_p(
        "Dokumen Spesifikasi Kebutuhan Perangkat Lunak (Software Requirements Specification - SRS) untuk sistem informasi "
        "Logistik_RSMM ini telah ditinjau, dibahas, dan disetujui secara bersama oleh Pihak Pengembang, Dosen Pembimbing Tugas Akhir, "
        "serta Manajemen Rumah Sakit Muhammadiyah Mardhatillah Randudongkal. Seluruh butir kebutuhan fungsional dan non-fungsional "
        "yang tertuang di dalam dokumen ini menjadi acuan mutlak pelaksanaan implementasi dan tolak ukur pengujian penerimaan pengguna (UAT)."
    )

    add_callout(
        "Persetujuan dokumen ini mengikat ruang lingkup versi 1.0. Penambahan kebutuhan di luar dokumen ini akan diproses melalui prosedur "
        "Change Request (CR) formal setelah fase rilis awal terlaksana.",
        "STATUS PERSETUJUAN FORMAL"
    )

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    # Formal 3-column Signature Table with User's Exact Data
    sig_table = doc.add_table(rows=7, cols=3)
    sig_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    sig_table.autofit = False

    sig_w = [Inches(1.84), Inches(1.84), Inches(1.84)]
    sig_roles = ["PIHAK PENGEMBANG\n(Lead Developer / Mahasiswa)", 
                 "PIHAK AKADEMIK\n(Dosen Pembimbing Tugas Akhir)", 
                 "PIHAK MITRA RUMAH SAKIT\n(Kepala Urusan Logistik & IT RSMM)"]

    for i, role in enumerate(sig_roles):
        c = sig_table.rows[0].cells[i]
        c.width = sig_w[i]
        set_cell_background(c, HEX_HEADER)
        set_cell_margins(c, top=80, bottom=80, left=60, right=60)
        set_cell_borders(c, sz="6")
        p = c.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(role)
        r.font.name = 'Times New Roman'; r.font.size = Pt(8.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)

    sig_data_rows = [
        ("Nama Lengkap", "Akhmad Noval Khusen", "Dr. Ir. Purwono, S.Kom., M.Kom.", "...................................................."),
        ("NIM / NIDN / NBM", "NIM: 240111001", "NIDN: .........................................", "NBM: .........................................."),
        ("Jabatan / Unit", "Mahasiswa S1 Informatika UHB", "Dosen Pembimbing / Reviewer", "Kepala Urusan Logistik & IT RSMM"),
        ("Tanggal Persetujuan", "Tanggal: ..... / ................. / 2026", "Tanggal: ..... / ................. / 2026", "Tanggal: ..... / ................. / 2026"),
        ("Ruang Tanda Tangan Fisik / Digital", "\n\n\n( Akhmad Noval Khusen )\nTanda Tangan Pengembang", 
                                                 "\n\n\n( Dr. Ir. Purwono, S.Kom., M.Kom. )\nTanda Tangan & Cap Akademik", 
                                                 "\n\n\n( .................................................. )\nTanda Tangan & Cap Resmi RSMM"),
        ("Catatan Persetujuan", "Disetujui untuk diimplementasikan", "Disetujui sebagai syarat Tugas Akhir", "Disetujui untuk diterapkan di RSMM")
    ]

    for r_idx, rvals in enumerate(sig_data_rows):
        row = sig_table.rows[r_idx + 1]
        for c_idx in range(3):
            cell = row.cells[c_idx]
            cell.width = sig_w[c_idx]
            bg = HEX_ZEBRA if r_idx % 2 == 1 else "FFFFFF"
            if r_idx == 4:
                bg = "FFFFFF"
            set_cell_background(cell, bg)
            set_cell_margins(cell, top=60, bottom=60, left=70, right=70)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if (r_idx in [3, 4, 5]) else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            
            val_text = rvals[c_idx + 1]
            r = p.add_run(val_text)
            r.font.name = 'Times New Roman'; r.font.size = Pt(8.5)
            if r_idx in [0, 2]:
                r.font.bold = True; r.font.color.rgb = COLOR_SECONDARY
            else:
                r.font.color.rgb = COLOR_TEXT

    output_srs_path = r"c:\laragon\www\Logistik_RSMM\SRS_Logistik_RSMM.docx"
    output_alt_path = r"c:\laragon\www\Logistik_RSMM\SRS_Logistik_RSMM_Dinamis.docx"
    
    try:
        doc.save(output_srs_path)
        print(f"Dynamic SRS Document successfully built at: {output_srs_path}")
    except PermissionError:
        doc.save(output_alt_path)
        print(f"File utama sedang dibuka di Word. Berhasil disimpan di: {output_alt_path}")

if __name__ == "__main__":
    generate_srs_with_dynamic_toc()
