import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls

def create_srs_document():
    doc = docx.Document()

    # Page setup - Standard Academic / Thesis Margins
    # Top 3 cm (1.18 in), Bottom 3 cm (1.18 in), Left 4 cm (1.57 in), Right 3 cm (1.18 in)
    for section in doc.sections:
        section.top_margin = Inches(1.18)
        section.bottom_margin = Inches(1.18)
        section.left_margin = Inches(1.57)
        section.right_margin = Inches(1.18)
        section.page_width = Inches(8.27)   # A4
        section.page_height = Inches(11.69) # A4

    # Colors
    COLOR_PRIMARY = RGBColor(13, 122, 95)    # Muhammadiyah Emerald (#0D7A5F)
    COLOR_SECONDARY = RGBColor(30, 41, 59)   # Dark Slate (#1E293B)
    COLOR_TEXT = RGBColor(51, 65, 85)        # Body text (#334155)
    HEX_PRIMARY = "0D7A5F"
    HEX_HEADER = "1E293B"
    HEX_LIGHT_BG = "F8FAFC"
    HEX_ZEBRA = "F1F5F9"
    HEX_BORDER = "CBD5E1"
    HEX_CALLOUT_BG = "ECFDF5"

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
        r_t.font.size = Pt(10.5)
        r_t.font.bold = True
        r_t.font.color.rgb = COLOR_PRIMARY
        
        r_b = p.add_run(text)
        r_b.font.name = 'Times New Roman'
        r_b.font.size = Pt(10)
        r_b.font.italic = True
        r_b.font.color.rgb = RGBColor(30, 41, 59)
        
        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(4)

    def add_h1(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(18)
        p.paragraph_format.space_after = Pt(8)
        p.paragraph_format.keep_with_next = True
        r = p.add_run(text)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(13.5)
        r.font.bold = True
        r.font.color.rgb = COLOR_PRIMARY
        return p

    def add_h2(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(12)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.keep_with_next = True
        r = p.add_run(text)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(12)
        r.font.bold = True
        r.font.color.rgb = COLOR_SECONDARY
        return p

    def add_h3(text):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(8)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.keep_with_next = True
        r = p.add_run(text)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(11.5)
        r.font.bold = True
        r.font.italic = True
        r.font.color.rgb = COLOR_SECONDARY
        return p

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

    # ----------------------------------------------------
    # COVER / HEADER
    # ----------------------------------------------------
    p_cov = doc.add_paragraph()
    p_cov.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_cov.paragraph_format.space_before = Pt(10)
    p_cov.paragraph_format.space_after = Pt(4)
    r_cov1 = p_cov.add_run("DOKUMEN SPESIFIKASI KEBUTUHAN PERANGKAT LUNAK\nSOFTWARE REQUIREMENTS SPECIFICATION (SRS)")
    r_cov1.font.name = 'Times New Roman'
    r_cov1.font.size = Pt(15)
    r_cov1.font.bold = True
    r_cov1.font.color.rgb = COLOR_PRIMARY

    p_cov2 = doc.add_paragraph()
    p_cov2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_cov2.paragraph_format.space_before = Pt(2)
    p_cov2.paragraph_format.space_after = Pt(12)
    r_cov2 = p_cov2.add_run("Sistem Informasi Pengajuan dan Inventaris Logistik\n(Logistik_RSMM)\nRS Muhammadiyah Mardhatillah Randudongkal")
    r_cov2.font.name = 'Times New Roman'
    r_cov2.font.size = Pt(12)
    r_cov2.font.italic = True
    r_cov2.font.color.rgb = COLOR_SECONDARY

    # Metadata Table
    meta_table = doc.add_table(rows=5, cols=2)
    meta_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    meta_table.autofit = False
    
    meta_items = [
        ("Nama Dokumen", "Software Requirements Specification (SRS) — Logistik_RSMM"),
        ("Nomor Dokumen & Versi", "SRS-RSMM-LOG-2026 / Versi 1.0 (Oktober 2026)"),
        ("Standar Penulisan", "IEEE Std 830-1998 / ISO/IEC/IEEE 29148:2018"),
        ("Pemilik Produk / Mitra", "Kepala Urusan Logistik & Tim IT RS Muhammadiyah Mardhatillah"),
        ("Status Dokumen", "Dokumen Resmi Pengesahan Spesifikasi & Basis Pengujian UAT")
    ]
    
    for idx, (lbl, val) in enumerate(meta_items):
        row = meta_table.rows[idx]
        c0, c1 = row.cells[0], row.cells[1]
        c0.width = Inches(2.2)
        c1.width = Inches(3.32)
        set_cell_background(c0, HEX_LIGHT_BG)
        set_cell_background(c1, "FFFFFF")
        set_cell_margins(c0, top=60, bottom=60, left=100, right=100)
        set_cell_margins(c1, top=60, bottom=60, left=100, right=100)
        set_cell_borders(c0, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
        set_cell_borders(c1, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
        
        p0 = c0.paragraphs[0]
        p0.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p0.paragraph_format.space_before = Pt(0)
        p0.paragraph_format.space_after = Pt(0)
        r0 = p0.add_run(lbl)
        r0.font.name = 'Times New Roman'
        r0.font.size = Pt(9.5)
        r0.font.bold = True
        r0.font.color.rgb = COLOR_SECONDARY
        
        p1 = c1.paragraphs[0]
        p1.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p1.paragraph_format.space_before = Pt(0)
        p1.paragraph_format.space_after = Pt(0)
        r1 = p1.add_run(val)
        r1.font.name = 'Times New Roman'
        r1.font.size = Pt(9.5)
        r1.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(10)

    # ----------------------------------------------------
    # BAB I: PENDAHULUAN
    # ----------------------------------------------------
    add_h1("BAB I: PENDAHULUAN")
    
    add_h2("1.1 Tujuan Dokumen (Purpose)")
    add_p(
        "Dokumen Software Requirements Specification (SRS) ini disusun untuk mendefinisikan secara menyeluruh, formal, "
        "dan terperinci spesifikasi kebutuhan sistem perangkat lunak 'Logistik_RSMM' (Sistem Informasi Pengajuan dan "
        "Inventaris Logistik RS Muhammadiyah Mardhatillah Randudongkal). Dokumen ini berfungsi sebagai acuan baku rekayasa "
        "perangkat lunak bagi pengembang, basis verifikasi dan validasi bagi Dosen Pembimbing Tugas Akhir, serta dokumen "
        "kesepakatan operasional serah terima bagi mitra rumah sakit (Kepala Urusan Logistik dan Tim IT RSMM)."
    )

    add_h2("1.2 Ruang Lingkup Sistem (Scope)")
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

    add_h2("1.3 Definisi, Akronim, dan Singkatan")
    
    # Table of Acronyms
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
    
    # Header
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
    p0.runs[0].font.name = 'Times New Roman'
    p0.runs[0].font.color.rgb = RGBColor(255, 255, 255)
    p0.runs[0].font.size = Pt(9.5)
    
    p1 = h_acr[1].paragraphs[0]
    p1.add_run("Definisi dan Keterangan Operasional").font.bold = True
    p1.runs[0].font.name = 'Times New Roman'
    p1.runs[0].font.color.rgb = RGBColor(255, 255, 255)
    p1.runs[0].font.size = Pt(9.5)
    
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
        
        pr0 = c0.paragraphs[0]
        pr0.paragraph_format.space_before = Pt(0)
        pr0.paragraph_format.space_after = Pt(0)
        r0 = pr0.add_run(term)
        r0.font.name = 'Times New Roman'
        r0.font.size = Pt(9)
        r0.font.bold = True
        r0.font.color.rgb = COLOR_SECONDARY
        
        pr1 = c1.paragraphs[0]
        pr1.paragraph_format.space_before = Pt(0)
        pr1.paragraph_format.space_after = Pt(0)
        pr1.paragraph_format.line_spacing = 1.15
        r1 = pr1.add_run(defn)
        r1.font.name = 'Times New Roman'
        r1.font.size = Pt(9)
        r1.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    add_h2("1.4 Referensi Standar dan Regulasi")
    add_bullet("IEEE Std 830-1998:", "IEEE Recommended Practice for Software Requirements Specifications.")
    add_bullet("ISO/IEC/IEEE 29148:2018:", "Systems and software engineering — Life cycle processes — Requirements engineering.")
    add_bullet("Permenkes No. 31 Tahun 2018:", "Aplikasi Sarana, Prasarana, dan Alat Kesehatan (ASPAK) Fasilitas Pelayanan Kesehatan.")
    add_bullet("PRD Logistik_RSMM Versi 1.0 (Oktober 2026):", "Dokumen Persyaratan Produk Logistik RS Muhammadiyah Mardhatillah.")

    # ----------------------------------------------------
    # BAB II: DESKRIPSI KESELURUHAN
    # ----------------------------------------------------
    add_h1("BAB II: DESKRIPSI KESELURUHAN (OVERALL DESCRIPTION)")
    
    add_h2("2.1 Perspektif Produk (Product Perspective)")
    add_p(
        "Logistik_RSMM diposisikan sebagai sistem mandiri (self-contained web application) berbasis intranet dan jaringan lokal "
        "rumah sakit. Sistem menggantikan buku ekspedisi fisik manual dan spreadsheet terpisah yang rentan selisih data, hilang arsip, "
        "dan memperlambat pelayanan gudang. Sistem berinteraksi dengan pengguna melalui perangkat bergerak (smartphone staf perawat "
        "di ruangan) dan PC desktop di loket gudang serta ruang IT."
    )

    add_h2("2.2 Fungsi Utama Produk (Product Functions)")
    add_bullet("F-01 Registrasi & Kunci Unit QR:", "Mengidentifikasi unit ruangan pengaju secara instan dari token acak QR tanpa input manual.")
    add_bullet("F-02 Enforcement Aturan Bisnis:", "Mengunci form pengajuan secara otomatis di luar Senin & Kamis, serta membatasi kuota tisu (1 pcs/Senin).")
    add_bullet("F-03 Penanganan Darurat CITO:", "Memfasilitasi bypass jadwal dan kuota dengan mencatat alasan darurat medis dan nama Karu penyetuju.")
    add_bullet("F-04 Manajemen Antrean Livewire:", "Menampilkan tiket masuk real-time di PC gudang tanpa perlu refresh manual.")
    add_bullet("F-05 Pengawasan SLA 10 Menit:", "Memberikan peringatan visual countdown timer SLA penyiapan barang (Hijau -> Oranye -> Merah).")
    add_bullet("F-06 Serah Terima Digital & WhatsApp:", "Memicu pesan WhatsApp saat barang siap diambil dan memotong stok otomatis saat serah terima.")
    add_bullet("F-07 Pengeluaran Kilat Walk-In:", "Form darurat 3 isian bagi perawat yang datang langsung ke gudang pada kondisi insidental.")
    add_bullet("F-08 Inventaris Standar ASPAK:", "Pencatatan aset medis terstruktur sesuai 9 parameter wajib standar Kemenkes RI.")
    add_bullet("F-09 Rekonsiliasi & Ekspor Laporan:", "Menghasilkan laporan mutasi harian dan bulanan terperinci dalam format Excel (.xlsx).")

    add_h2("2.3 Karakteristik Pengguna (User Classes and Characteristics)")
    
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
        r.font.name = 'Times New Roman'
        r.font.size = Pt(9)
        r.font.bold = True
        r.font.color.rgb = RGBColor(255, 255, 255)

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
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            r = p.add_run(val)
            r.font.name = 'Times New Roman'
            r.font.size = Pt(8.5)
            if c_idx == 0:
                r.font.bold = True
                r.font.color.rgb = COLOR_PRIMARY
            else:
                r.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    add_h2("2.4 Lingkungan Operasional (Operating Environment)")
    add_bullet("Sisi Klien Ruangan:", "Peramban mobile modern (Google Chrome, Apple Safari) pada Android 10+ atau iOS 14+ dengan resolusi minimum 390x844 px.")
    add_bullet("Sisi Gudang & Administrasi:", "Peramban desktop (Google Chrome, Microsoft Edge) pada PC berbasis Windows 10/11 dengan resolusi minimal 1366x768 px (optimal 1920x1080 px).")
    add_bullet("Sisi Server Perangkat Lunak:", "Web Server Apache/Nginx, PHP 8.2+, MySQL 8.0, di lingkungan lokal intranet RSMM atau Laragon Web Stack.")

    add_h2("2.5 Batasan Desain dan Implementasi (Design & Implementation Constraints)")
    add_bullet("Batasan Zero-Login:", "Ruangan tidak diberikan akun login username/password untuk mencegah perawat lupa sandi. Keamanan akses murni bertumpu pada keunikan string `qr_token` yang dapat diregenerasi sewaktu-waktu.")
    add_bullet("Dependensi WhatsApp Gateway:", "Notifikasi bergantung pada stabilitas koneksi internet server menuju API Fonnte/Wablas. Gangguan gateway tidak boleh menggagalkan status sistem (wajib asinkron via Laravel Queue Job).")
    add_bullet("Integritas Mutasi Ledger:", "Semua perubahan stok (masuk/keluar) harus bersifat append-only (tidak boleh di-hard delete) untuk menjamin akuntabilitas audit.")

    add_h2("2.6 Asumsi dan Ketergantungan (Assumptions & Dependencies)")
    add_bullet("Infrastruktur Jaringan:", "Jaringan Wi-Fi/Intranet RSMM menjangkau seluruh 31 meja unit kerja dengan stabilitas memadai.")
    add_bullet("Pemasangan Stiker QR:", "Stiker QR fisik telah terverifikasi, dicetak dengan laminasi anti-air, dan tertempel di meja kerja sebelum pengajuan dibuka.")
    add_bullet("Katalog dan Stok Awal:", "Daftar master barang dan stok opname awal telah diinputkan oleh Bagian Logistik.")

    # ----------------------------------------------------
    # BAB III: KEBUTUHAN ANTARMUKA EKSTERNAL
    # ----------------------------------------------------
    add_h1("BAB III: KEBUTUHAN ANTARMUKA EKSTERNAL")
    
    add_h2("3.1 Antarmuka Pengguna (User Interfaces)")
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

    add_h2("3.2 Antarmuka Perangkat Keras (Hardware Interfaces)")
    add_bullet("Kamera Perangkat Bergerak:", "Kamera smartphone bawaan staf untuk membaca QR Code meja beresolusi minimal 2 MP.")
    add_bullet("PC Terminal Gudang:", "PC Desktop di loket gudang dengan layar minimal 19 inch, keyboard, mouse, dan kartu jaringan LAN/Wi-Fi.")
    add_bullet("Printer Stiker / Dokumen:", "Printer laser/thermal untuk mencetak lembar QR Code meja berformat PDF/PNG siap tempel.")

    add_h2("3.3 Antarmuka Perangkat Lunak (Software Interfaces)")
    add_bullet("Database Management System (DBMS):", "MySQL 8.0 melalui konektor PDO PHP dengan transaksi ACID untuk pemotongan stok konsisten.")
    add_bullet("Framework Backend:", "Laravel 11 berbasis PHP 8.2+ dengan Eloquent ORM.")
    add_bullet("WhatsApp Gateway REST API:", "Endpoint Fonnte/Wablas melalui HTTP POST (JSON Payload: target phone, message template, API token).")
    add_bullet("Library Excel Engine:", "Maatwebsite/Laravel-Excel untuk konversi data transaksi menjadi berkas biner `.xlsx`.")

    add_h2("3.4 Antarmuka Komunikasi (Communication Interfaces)")
    add_bullet("Protokol Transfer Data:", "Protokol HTTP/HTTPS port 80/443 dengan enkripsi TLS untuk komunikasi klien-server.")
    add_bullet("Protokol Webhook & Asinkron:", "Komunikasi asinkron menggunakan Laravel Database Queue Worker untuk mencegah latency pengiriman pesan WhatsApp.")

    # ----------------------------------------------------
    # BAB IV: SPESIFIKASI KEBUTUHAN FUNGSIONAL
    # ----------------------------------------------------
    add_h1("BAB IV: SPESIFIKASI KEBUTUHAN FUNGSIONAL")
    add_p(
        "Kebutuhan fungsional dikelompokkan ke dalam tiga domain utama: Modul Pemohon Ruangan, Modul Layanan Gudang, "
        "dan Modul Inventaris & Administrasi. Setiap butir kebutuhan dilengkapi dengan kode unik, deskripsi, masukan (input), "
        "logika proses, luaran (output), dan derajat kepentingan."
    )

    add_h2("4.1 Modul Pemohon Ruangan (Portal Ruangan)")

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
        
        p = r0[0].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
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

    add_h2("4.2 Modul Layanan Gudang (Dashboard Logistik)")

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
        
        p = r0[0].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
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

    add_h2("4.3 Modul Inventaris & Mutasi (Sisi Admin)")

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
        
        p = r0[0].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
        r = p.add_run(f"Kode: {fr[0]}")
        r.font.name = 'Times New Roman'; r.font.size = Pt(9.5); r.font.bold = True; r.font.color.rgb = RGBColor(255, 255, 255)
        
        p = r0[1].paragraphs[0]
        p.paragraph_format.space_before = Pt(0); p.paragraph_format.space_after = Pt(0)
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
    add_h1("BAB V: KEBUTUHAN NON-FUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS)")
    add_p(
        "Kebutuhan non-fungsional menetapkan kriteria kualitas teknis, batasan operasional, performa, dan keandalan "
        "yang wajib dipenuhi oleh sistem Logistik_RSMM."
    )

    nfr_items = [
        ("NFR-PRF-001", "Performa Waktu Muat (Response Time)", "Waktu muat halaman pengajuan form mobile via scan QR harus berada di bawah 2.0 detik pada jaringan Wi-Fi lokal rumah sakit dengan beban normal."),
        ("NFR-PRF-002", "Penyegaran Antrean Otomatis", "Papan antrean Live Queue Board gudang harus memperbarui data pesanan baru masuk dalam interval maksimal 5 detik tanpa perlu tindakan refresh oleh operator."),
        ("NFR-PRF-003", "Kepatuhan Target SLA Gudang", "Sistem dirancang untuk mendukung pencapaian target penyiapan barang pesanan di gudang dengan SLA <= 10 menit untuk minimal 90% pesanan rutin."),
        ("NFR-REL-001", "Ketersediaan Sistem (Availability)", "Sistem harus memiliki tingkat ketersediaan (uptime) minimal 99.5% selama jam kerja operasional logistik rumah sakit (07.00 - 21.00 WIB)."),
        ("NFR-REL-002", "Keandalan Notifikasi WhatsApp", "Pengiriman pesan WhatsApp harus memanfaatkan sistem antrean (Queue) berulang (retry mechanism hingga 3 kali) agar kegagalan sesaat koneksi internet tidak menyebabkan pesan gagal permanen."),
        ("NFR-REL-003", "Cadangan Basis Data (Backup)", "Sistem basis data harus mendukung mekanisme pencadangan otomatis (automated daily backup) setiap akhir jam kerja untuk mencegah kehilangan data transaksi."),
        ("NFR-SEC-001", "Integritas Akses QR Token", "Parameter `qr_token` pada URL harus menggunakan algoritma kriptografi acak (hash/UUID minimal 32 karakter) yang tidak dapat ditebak secara sekuensial."),
        ("NFR-SEC-002", "Keamanan Autentikasi Admin", "Kata sandi akun petugas gudang dan super admin harus disimpan menggunakan algoritma hashing standar industri yang kuat (bcrypt dengan work factor memadai)."),
        ("NFR-SEC-003", "Perlindungan Sesi & CSRF", "Semua pengiriman formulir wajib dilindungi token Cross-Site Request Forgery (CSRF) dan proteksi injeksi SQL via prepared statement Eloquent ORM."),
        ("NFR-USE-001", "Kemudahan Alur Zero-Login", "Staf ruangan harus dapat menyelesaikan pengajuan barang dari pemindaian QR hingga submit berhasil dalam waktu kurang dari 60 detik (efisiensi usability)."),
        ("NFR-USE-002", "Aksesibilitas Visual Medis", "Antarmuka harus menggunakan kontras warna ramah mata sesuai palet Muhammadiyah Medis (#0D7A5F dan Slate netral #F8FAFC) dengan ukuran font minimal 14 px di layar smartphone.")
    ]

    t_nfr = doc.add_table(rows=len(nfr_items) + 1, cols=3)
    t_nfr.alignment = WD_TABLE_ALIGNMENT.CENTER
    t_nfr.autofit = False
    nfr_w = [Inches(1.2), Inches(1.5), Inches(2.82)]
    nfr_hdrs = ["Kode NFR", "Parameter Mutu", "Spesifikasi Kebutuhan"]

    h_nfr = t_nfr.rows[0].cells
    for i, title in enumerate(nfr_hdrs):
        h_nfr[i].width = nfr_w[i]
        set_cell_background(h_nfr[i], HEX_HEADER)
        set_cell_margins(h_nfr[i], top=80, bottom=80, left=80, right=80)
        set_cell_borders(h_nfr[i], sz="6")
        p = h_nfr[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        r = p.add_run(title)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(9)
        r.font.bold = True
        r.font.color.rgb = RGBColor(255, 255, 255)

    for idx, (code, param, spec) in enumerate(nfr_items):
        row = t_nfr.rows[idx + 1]
        bg = HEX_ZEBRA if idx % 2 == 1 else "FFFFFF"
        for c_idx, val in enumerate([code, param, spec]):
            cell = row.cells[c_idx]
            cell.width = nfr_w[c_idx]
            set_cell_background(cell, bg)
            set_cell_margins(cell, top=60, bottom=60, left=80, right=80)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if c_idx == 0 else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            r = p.add_run(val)
            r.font.name = 'Times New Roman'
            r.font.size = Pt(8.5)
            if c_idx == 0:
                r.font.bold = True
                r.font.color.rgb = COLOR_PRIMARY
            elif c_idx == 1:
                r.font.bold = True
                r.font.color.rgb = COLOR_SECONDARY
            else:
                r.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(12)

    # ----------------------------------------------------
    # BAB VI: LEMBAR PENGESAHAN & PERSETUJUAN
    # ----------------------------------------------------
    doc.add_page_break()
    
    add_h1("BAB VI: LEMBAR PENGESAHAN & PERSETUJUAN (SIGN-OFF & APPROVAL)")
    
    add_p(
        "Dokumen Spesifikasi Kebutuhan Perangkat Lunak (Software Requirements Specification - SRS) untuk sistem informasi "
        "Logistik_RSMM ini telah ditinjau, dibahas, dan disetujui secara bersama oleh Tim Pengembang, Dosen Pembimbing Tugas Akhir, "
        "serta Manajemen Rumah Sakit Muhammadiyah Mardhatillah Randudongkal. Seluruh butir kebutuhan fungsional dan non-fungsional "
        "yang tertuang di dalam dokumen ini menjadi acuan mutlak pelaksanaan implementasi dan tolak ukur pengujian penerimaan pengguna (UAT)."
    )

    add_callout(
        "Persetujuan dokumen ini mengikat ruang lingkup versi 1.0. Penambahan kebutuhan di luar dokumen ini akan diproses melalui prosedur "
        "Change Request (CR) formal setelah fase rilis awal terlaksana.",
        "STATUS PERSETUJUAN FORMAL"
    )

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    # Formal 3-column Signature Table
    sig_table = doc.add_table(rows=7, cols=3)
    sig_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    sig_table.autofit = False

    sig_w = [Inches(1.84), Inches(1.84), Inches(1.84)]
    sig_roles = ["PIHAK PENGEMBANG\n(Lead Developer / Mahasiswa)", 
                 "PIHAK AKADEMIK\n(Dosen Pembimbing Tugas Akhir)", 
                 "PIHAK MITRA RUMAH SAKIT\n(Kepala Urusan Logistik & IT RSMM)"]

    # Header Row
    for i, role in enumerate(sig_roles):
        c = sig_table.rows[0].cells[i]
        c.width = sig_w[i]
        set_cell_background(c, HEX_HEADER)
        set_cell_margins(c, top=80, bottom=80, left=60, right=60)
        set_cell_borders(c, sz="6")
        p = c.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        r = p.add_run(role)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(8.5)
        r.font.bold = True
        r.font.color.rgb = RGBColor(255, 255, 255)

    sig_data_rows = [
        ("Nama Lengkap", "....................................................", "....................................................", "...................................................."),
        ("NIM / NIDN / NBM", "NIM: ...........................................", "NIDN: .........................................", "NBM: .........................................."),
        ("Jabatan / Unit", "Pengembang Sistem Logistik_RSMM", "Dosen Pembimbing / Reviewer", "Kepala Urusan Logistik & IT RSMM"),
        ("Tanggal Persetujuan", "Tanggal: ..... / ................. / 2026", "Tanggal: ..... / ................. / 2026", "Tanggal: ..... / ................. / 2026"),
        ("Ruang Tanda Tangan Fisik / Digital", "\n\n\n( .................................................. )\nTanda Tangan & Cap", 
                                                 "\n\n\n( .................................................. )\nTanda Tangan & Cap", 
                                                 "\n\n\n( .................................................. )\nTanda Tangan & Cap Resmi RSMM"),
        ("Catatan Tambahan", "Disetujui untuk diimplementasikan", "Disetujui sebagai syarat Tugas Akhir", "Disetujui untuk diterapkan di RSMM")
    ]

    for r_idx, rvals in enumerate(sig_data_rows):
        row = sig_table.rows[r_idx + 1]
        for c_idx in range(3):
            cell = row.cells[c_idx]
            cell.width = sig_w[c_idx]
            bg = HEX_ZEBRA if r_idx % 2 == 1 else "FFFFFF"
            if r_idx == 4: # Signature space
                bg = "FFFFFF"
            set_cell_background(cell, bg)
            set_cell_margins(cell, top=60, bottom=60, left=70, right=70)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if (r_idx in [3, 4, 5]) else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            
            val_text = rvals[c_idx + 1]
            r = p.add_run(val_text)
            r.font.name = 'Times New Roman'
            r.font.size = Pt(8.5)
            if r_idx in [0, 2]:
                r.font.bold = True
                r.font.color.rgb = COLOR_SECONDARY
            else:
                r.font.color.rgb = COLOR_TEXT

    # Output file
    output_srs_path = r"c:\laragon\www\Logistik_RSMM\SRS_Logistik_RSMM.docx"
    doc.save(output_srs_path)
    print(f"SRS Document successfully created at: {output_srs_path}")

if __name__ == "__main__":
    create_srs_document()

