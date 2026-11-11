import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls

def create_simple_report():
    doc = docx.Document()
    
    # Page setup - Standard Clean Report Margins (2.54 cm all sides)
    for section in doc.sections:
        section.top_margin = Inches(1.0)
        section.bottom_margin = Inches(1.0)
        section.left_margin = Inches(1.0)
        section.right_margin = Inches(1.0)
        section.page_width = Inches(8.27)   # A4
        section.page_height = Inches(11.69) # A4

    # Palette
    COLOR_PRIMARY = RGBColor(13, 122, 95)    # Emerald (#0D7A5F)
    COLOR_SECONDARY = RGBColor(30, 41, 59)   # Slate (#1E293B)
    COLOR_TEXT = RGBColor(51, 65, 85)        # Body text (#334155)
    HEX_PRIMARY = "0D7A5F"
    HEX_HEADER = "1E293B"
    HEX_LIGHT_BG = "F8FAFC"
    HEX_ZEBRA = "F1F5F9"
    HEX_EMERALD_BG = "ECFDF5"
    HEX_BORDER = "E2E8F0"

    def set_cell_background(cell, fill_hex):
        tcPr = cell._tc.get_or_add_tcPr()
        shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
        tcPr.append(shd)

    def set_cell_margins(cell, top=100, bottom=100, left=140, right=140):
        tcPr = cell._tc.get_or_add_tcPr()
        tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
        tcPr.append(tcMar)

    def set_cell_borders(cell, top="E2E8F0", bottom="E2E8F0", left="E2E8F0", right="E2E8F0", sz="4"):
        tcPr = cell._tc.get_or_add_tcPr()
        borders_elm = f'<w:tcBorders {nsdecls("w")}>'
        borders_elm += f'<w:top w:val="single" w:sz="{sz}" w:space="0" w:color="{top}"/>' if top else '<w:top w:val="none"/>'
        borders_elm += f'<w:bottom w:val="single" w:sz="{sz}" w:space="0" w:color="{bottom}"/>' if bottom else '<w:bottom w:val="none"/>'
        borders_elm += f'<w:left w:val="single" w:sz="{sz}" w:space="0" w:color="{left}"/>' if left else '<w:left w:val="none"/>'
        borders_elm += f'<w:right w:val="single" w:sz="{sz}" w:space="0" w:color="{right}"/>' if right else '<w:right w:val="none"/>'
        borders_elm += '</w:tcBorders>'
        tcPr.append(parse_xml(borders_elm))

    def add_callout_box(text, title="INTI PENJELASAN"):
        table = doc.add_table(rows=1, cols=1)
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        table.autofit = False
        cell = table.cell(0, 0)
        cell.width = Inches(6.27)
        set_cell_background(cell, HEX_EMERALD_BG)
        set_cell_margins(cell, top=120, bottom=120, left=160, right=160)
        set_cell_borders(cell, top="A7F3D0", bottom="A7F3D0", left="0D7A5F", right="A7F3D0", sz="20")
        
        p = cell.paragraphs[0]
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(2)
        r_t = p.add_run(f"📌 {title}: ")
        r_t.font.name = 'Calibri'
        r_t.font.size = Pt(11)
        r_t.font.bold = True
        r_t.font.color.rgb = COLOR_PRIMARY
        
        r_b = p.add_run(text)
        r_b.font.name = 'Calibri'
        r_b.font.size = Pt(10.5)
        r_b.font.color.rgb = COLOR_SECONDARY
        
        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(4)

    def add_h1(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(14)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.keep_with_next = True
        r = p.add_run(text)
        r.font.name = 'Calibri'
        r.font.size = Pt(14)
        r.font.bold = True
        r.font.color.rgb = COLOR_PRIMARY
        return p

    def add_h2(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(10)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.keep_with_next = True
        r = p.add_run(text)
        r.font.name = 'Calibri'
        r.font.size = Pt(12)
        r.font.bold = True
        r.font.color.rgb = COLOR_SECONDARY
        return p

    def add_p(text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.line_spacing = 1.2
        r = p.add_run(text)
        r.font.name = 'Calibri'
        r.font.size = Pt(11)
        r.font.color.rgb = COLOR_TEXT
        return p

    def add_bullet(bold_prefix, text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.left_indent = Inches(0.25)
        p.paragraph_format.first_line_indent = Inches(-0.25)
        
        rb = p.add_run("✔ ")
        rb.font.name = 'Calibri'
        rb.font.size = Pt(11)
        rb.font.bold = True
        rb.font.color.rgb = COLOR_PRIMARY
        
        rp = p.add_run(bold_prefix + " ")
        rp.font.name = 'Calibri'
        rp.font.size = Pt(11)
        rp.font.bold = True
        rp.font.color.rgb = COLOR_SECONDARY
        
        rt = p.add_run(text)
        rt.font.name = 'Calibri'
        rt.font.size = Pt(11)
        rt.font.color.rgb = COLOR_TEXT
        return p

    # HEADER
    p_top = doc.add_paragraph()
    p_top.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_top.paragraph_format.space_before = Pt(0)
    p_top.paragraph_format.space_after = Pt(2)
    r_top = p_top.add_run("LAPORAN RINGKAS MODEL PENGEMBANGAN SISTEM")
    r_top.font.name = 'Calibri'
    r_top.font.size = Pt(16)
    r_top.font.bold = True
    r_top.font.color.rgb = COLOR_PRIMARY

    p_sub = doc.add_paragraph()
    p_sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_sub.paragraph_format.space_before = Pt(0)
    p_sub.paragraph_format.space_after = Pt(12)
    r_sub = p_sub.add_run("Sistem Informasi Logistik RS Muhammadiyah Mardhatillah Randudongkal (Logistik_RSMM)")
    r_sub.font.name = 'Calibri'
    r_sub.font.size = Pt(12)
    r_sub.font.color.rgb = COLOR_SECONDARY

    # Quick Summary Callout
    add_callout_box(
        "Model yang digunakan pada pengembangan Logistik_RSMM adalah SCRUM (Agile). Sistem dikembangkan secara bertahap dalam siklus 2 mingguan (disebut Sprint), di mana fitur penting langsung diuji ke pihak RS tanpa mengganggu jadwal operasional pelayanan pasien.",
        "RINGKASAN UTAMA"
    )

    # 1. MODEL TERPILIH
    add_h1("1. Model yang Digunakan: SCRUM (Metode Agile)")
    add_p(
        "Sistem Logistik_RSMM dikembangkan menggunakan metode Agile dengan model Scrum. "
        "Di dalam Scrum, proses pembuatan software tidak dikerjakan sekaligus dari awal sampai akhir, "
        "melainkan dibagi-bagi menjadi beberapa putaran waktu singkat yang disebut Sprint (masing-masing 1 hingga 2 minggu)."
    )

    # 2. KENAPA PAKAI SCRUM?
    add_h1("2. Kenapa Memilih Scrum? (3 Alasan Simpel)")
    add_bullet(
        "Sesuai dengan Dokumen PRD Proyek:",
        "Pada dokumen PRD (Seksi 8.3), pengerjaan sistem ini sudah jelas dibagi menjadi 5 fase bertahap dengan estimasi waktu 1–2 minggu per fase. Ini persis dengan konsep siklus Sprint di Scrum."
    )
    add_bullet(
        "Staf Rumah Sakit Sangat Sibuk:",
        "Kepala Logistik, perawat, dan staf RS bertugas melayani pasien setiap hari. Mereka tidak bisa ditanya atau dimintai review setiap waktu. Dengan Scrum, tim pengembang cukup meminta waktu demo dan evaluasi setiap 2 minggu sekali di akhir Sprint."
    )
    add_bullet(
        "Fitur Utama Selesai Bertahap:",
        "Fitur yang paling mendesak dibuat dan dites duluan: mulai dari cetak QR meja ruangan, alur pengajuan & tombol darurat CITO, papan antrean gudang & WhatsApp, sampai laporan Excel dan inventaris ASPAK Kemenkes."
    )

    # 3. PEMBAGIAN 5 SPRINT
    add_h1("3. Alur Pengerjaan Sistem (5 Sprint)")
    add_p("Berikut pembagian kerja sistem Logistik_RSMM dari awal sampai siap pakai:")

    # Table of Sprints
    tbl = doc.add_table(rows=6, cols=4)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    tbl.autofit = False

    t_widths = [Inches(1.0), Inches(1.1), Inches(2.2), Inches(1.97)]
    t_headers = ["Tahap", "Waktu", "Fokus Fitur yang Dibuat", "Hasil / Output"]

    hdr_cells = tbl.rows[0].cells
    for i, h in enumerate(t_headers):
        hdr_cells[i].width = t_widths[i]
        set_cell_background(hdr_cells[i], HEX_HEADER)
        set_cell_margins(hdr_cells[i], top=90, bottom=90, left=100, right=100)
        set_cell_borders(hdr_cells[i], top="0F172A", bottom="0F172A", left="0F172A", right="0F172A", sz="6")
        p = hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        r = p.add_run(h)
        r.font.name = 'Calibri'
        r.font.size = Pt(10)
        r.font.bold = True
        r.font.color.rgb = RGBColor(255, 255, 255)

    sprints_data = [
        ("Sprint 1", "2 Minggu", "Fondasi, Login Multi-Role, Master 31 Unit Ruangan, Master Barang (BMHP/ATK).", "Akun siap pakai, data 31 ruangan terdaftar, stiker QR Code meja siap cetak."),
        ("Sprint 2", "2 Minggu", "Portal Ruangan: Scan QR meja (tanpa login), form jadwal Senin/Kamis, kuota tisu, tombol darurat CITO, live tracking tiket.", "Staf ruangan bisa scan QR dan ajukan barang dari HP; sistem otomatis mengunci jika di luar jadwal."),
        ("Sprint 3", "2 Minggu", "Papan Antrean Gudang (Live Queue Board), timer hitung mundur SLA 10 menit, tombol kirim WhatsApp otomatis saat barang siap, tombol serah terima, dan form darurat walk-in.", "Petugas gudang melihat pesanan masuk tanpa refresh browser; pemohon dapat notif WhatsApp otomatis."),
        ("Sprint 4", "2 Minggu", "Form penerimaan barang masuk, pencatatan alat medis sesuai 9 parameter ASPAK Kemenkes, dan download laporan mutasi ke Excel (.xlsx).", "Aset RS terdata sesuai standar Kemenkes; laporan mutasi barang siap diekspor dan dicetak."),
        ("Sprint 5", "1–2 Minggu", "Uji coba bareng petugas gudang & 31 ruangan (UAT), penempelan stiker QR di meja, dan transisi dari buku tulis fisik ke sistem digital.", "Sistem resmi dipakai 100% di RS Muhammadiyah Mardhatillah menggantikan buku ekspedisi manual.")
    ]

    for idx, row_data in enumerate(sprints_data):
        row_cells = tbl.rows[idx + 1].cells
        bg_col = HEX_ZEBRA if idx % 2 == 1 else "FFFFFF"
        for c_idx, val in enumerate(row_data):
            cell = row_cells[c_idx]
            cell.width = t_widths[c_idx]
            set_cell_background(cell, bg_col)
            set_cell_margins(cell, top=70, bottom=70, left=90, right=90)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if c_idx <= 1 else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            r = p.add_run(val)
            r.font.name = 'Calibri'
            r.font.size = Pt(9.5)
            if c_idx == 0:
                r.font.bold = True
                r.font.color.rgb = COLOR_PRIMARY
            else:
                r.font.color.rgb = COLOR_TEXT

    p_sp2 = doc.add_paragraph()
    p_sp2.paragraph_format.space_before = Pt(0)
    p_sp2.paragraph_format.space_after = Pt(6)

    # 4. KENAPA BUKAN MODEL LAIN?
    add_h1("4. Kenapa Tidak Pakai Model Lain?")
    
    add_bullet(
        "Bukan Waterfall (Model Air Terjun):",
        "Di Waterfall, sistem baru bisa dicoba di akhir setelah berbulan-bulan. Jika perawat atau petugas gudang merasa alurnya ribet atau ada aturan RS yang terlewat, sistem harus dirombak ulang dari nol dan buang banyak waktu."
    )
    add_bullet(
        "Bukan Kanban:",
        "Kanban hanya fokus memindahkan kartu kerjaan tanpa batasan waktu mingguan yang tegas. Model ini kurang pas karena proyek ini punya target rilis dan jadwal yang pasti."
    )
    add_bullet(
        "Bukan Extreme Programming (XP):",
        "XP mewajibkan pihak klien (staf RS) duduk berdampingan seharian penuh dengan programmer di depan komputer. Hal ini mustahil karena staf rumah sakit harus melayani pasien."
    )

    # 5. KESIMPULAN
    add_h1("5. Kesimpulan")
    add_p(
        "Pengembangan sistem Logistik_RSMM paling cocok menggunakan model Scrum karena fleksibel, "
        "dikerjakan per 2 minggu, langsung diuji ke pihak rumah sakit per bagian fitur, dan hasilnya "
        "nyata menjawab masalah buku ekspedisi manual tanpa mengganggu ritme pelayanan medis."
    )

    out_file = r"c:\laragon\www\Logistik_RSMM\Laporan_Ringkas_Model_Pengembangan_Logistik_RSMM.docx"
    doc.save(out_file)
    print(f"Simple report created at: {out_file}")

if __name__ == "__main__":
    create_simple_report()

