import docx
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import parse_xml, OxmlElement
from docx.oxml.ns import nsdecls, qn

def create_document():
    doc = docx.Document()
    
    # Page setup - Standard Indonesian Academic / Skripsi Margins (Left 4cm, Top 3cm, Right 3cm, Bottom 3cm)
    # 1 cm = 0.3937 inches -> 4 cm = 1.57 in, 3 cm = 1.18 in
    sections = doc.sections
    for section in sections:
        section.top_margin = Inches(1.18)
        section.bottom_margin = Inches(1.18)
        section.left_margin = Inches(1.57)
        section.right_margin = Inches(1.18)
        section.page_width = Inches(8.27)   # A4
        section.page_height = Inches(11.69) # A4

    # Color palette
    COLOR_PRIMARY = RGBColor(13, 122, 95)    # Muhammadiyah Medical Emerald (#0D7A5F)
    COLOR_SECONDARY = RGBColor(30, 41, 59)   # Dark Slate (#1E293B)
    COLOR_MUTED = RGBColor(100, 116, 139)    # Muted Slate (#64748B)
    COLOR_TEXT = RGBColor(30, 41, 59)        # Body text (#1E293B)
    HEX_PRIMARY = "0D7A5F"
    HEX_SLATE_HEADER = "1E293B"
    HEX_LIGHT_BG = "F8FAFC"
    HEX_BORDER = "CBD5E1"
    HEX_ZEBRA = "F1F5F9"
    HEX_EMERALD_LIGHT = "ECFDF5"

    def set_cell_background(cell, fill_hex):
        tcPr = cell._tc.get_or_add_tcPr()
        shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
        tcPr.append(shd)

    def set_cell_margins(cell, top=120, bottom=120, left=160, right=160):
        tcPr = cell._tc.get_or_add_tcPr()
        tcMar = parse_xml(f'<w:tcMar {nsdecls("w")}><w:top w:w="{top}" w:type="dxa"/><w:bottom w:w="{bottom}" w:type="dxa"/><w:left w:w="{left}" w:type="dxa"/><w:right w:w="{right}" w:type="dxa"/></w:tcMar>')
        tcPr.append(tcMar)

    def set_cell_borders(cell, top="CCCCCC", bottom="CCCCCC", left=None, right=None, sz="4"):
        tcPr = cell._tc.get_or_add_tcPr()
        borders_elm = f'<w:tcBorders {nsdecls("w")}>'
        borders_elm += f'<w:top w:val="single" w:sz="{sz}" w:space="0" w:color="{top}"/>' if top else '<w:top w:val="none"/>'
        borders_elm += f'<w:bottom w:val="single" w:sz="{sz}" w:space="0" w:color="{bottom}"/>' if bottom else '<w:bottom w:val="none"/>'
        borders_elm += f'<w:left w:val="single" w:sz="{sz}" w:space="0" w:color="{left}"/>' if left else '<w:left w:val="none"/>'
        borders_elm += f'<w:right w:val="single" w:sz="{sz}" w:space="0" w:color="{right}"/>' if right else '<w:right w:val="none"/>'
        borders_elm += '</w:tcBorders>'
        tcPr.append(parse_xml(borders_elm))

    def add_callout(text, title="CATATAN METODOLOGIS"):
        table = doc.add_table(rows=1, cols=1)
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        table.autofit = False
        cell = table.cell(0, 0)
        cell.width = Inches(5.52)
        set_cell_background(cell, HEX_EMERALD_LIGHT)
        set_cell_margins(cell, top=140, bottom=140, left=180, right=180)
        set_cell_borders(cell, top="A7F3D0", bottom="A7F3D0", left="0D7A5F", right="A7F3D0", sz="24")
        
        p = cell.paragraphs[0]
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(4)
        run_t = p.add_run(f"📌 {title}: ")
        run_t.font.name = 'Times New Roman'
        run_t.font.size = Pt(10.5)
        run_t.font.bold = True
        run_t.font.color.rgb = COLOR_PRIMARY
        
        run_b = p.add_run(text)
        run_b.font.name = 'Times New Roman'
        run_b.font.size = Pt(10)
        run_b.font.italic = True
        run_b.font.color.rgb = RGBColor(30, 41, 59)
        
        p_space = doc.add_paragraph()
        p_space.paragraph_format.space_before = Pt(0)
        p_space.paragraph_format.space_after = Pt(4)

    def style_p(p, space_before=0, space_after=6, line_spacing=1.5, align=WD_ALIGN_PARAGRAPH.JUSTIFY, first_indent=0.35):
        p.alignment = align
        p.paragraph_format.space_before = Pt(space_before)
        p.paragraph_format.space_after = Pt(space_after)
        p.paragraph_format.line_spacing = line_spacing
        if first_indent:
            p.paragraph_format.first_line_indent = Inches(first_indent)

    def add_heading_1(text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p.paragraph_format.space_before = Pt(18)
        p.paragraph_format.space_after = Pt(8)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(14)
        run.font.bold = True
        run.font.color.rgb = COLOR_PRIMARY
        return p

    def add_heading_2(text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p.paragraph_format.space_before = Pt(12)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        run.font.bold = True
        run.font.color.rgb = COLOR_SECONDARY
        return p

    def add_heading_3(text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p.paragraph_format.space_before = Pt(8)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.keep_with_next = True
        run = p.add_run(text)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(11.5)
        run.font.bold = True
        run.font.italic = True
        run.font.color.rgb = COLOR_SECONDARY
        return p

    def add_body_paragraph(text, italic=False, bold_prefix=None):
        p = doc.add_paragraph()
        style_p(p, space_before=0, space_after=6, line_spacing=1.5, align=WD_ALIGN_PARAGRAPH.JUSTIFY, first_indent=0.35)
        if bold_prefix:
            run_bp = p.add_run(bold_prefix)
            run_bp.font.name = 'Times New Roman'
            run_bp.font.size = Pt(12)
            run_bp.font.bold = True
            run_bp.font.color.rgb = COLOR_TEXT
        run = p.add_run(text)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
        run.font.italic = italic
        run.font.color.rgb = COLOR_TEXT
        return p

    def add_bullet_item(prefix, text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(4)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.left_indent = Inches(0.4)
        p.paragraph_format.first_line_indent = Inches(-0.2)
        
        run_bullet = p.add_run("• ")
        run_bullet.font.name = 'Times New Roman'
        run_bullet.font.size = Pt(12)
        run_bullet.font.bold = True
        run_bullet.font.color.rgb = COLOR_PRIMARY
        
        if prefix:
            run_pre = p.add_run(prefix + " ")
            run_pre.font.name = 'Times New Roman'
            run_pre.font.size = Pt(12)
            run_pre.font.bold = True
            run_pre.font.color.rgb = COLOR_TEXT
            
        run_t = p.add_run(text)
        run_t.font.name = 'Times New Roman'
        run_t.font.size = Pt(12)
        run_t.font.color.rgb = COLOR_TEXT
        return p

    # ----------------------------------------------------
    # COVER / HEADER TITLE
    # ----------------------------------------------------
    title_p = doc.add_paragraph()
    title_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title_p.paragraph_format.space_before = Pt(0)
    title_p.paragraph_format.space_after = Pt(4)
    run_t1 = title_p.add_run("LAPORAN ANALISIS METODOLOGI PENELITIAN & DRAF BAB III")
    run_t1.font.name = 'Times New Roman'
    run_t1.font.size = Pt(15)
    run_t1.font.bold = True
    run_t1.font.color.rgb = COLOR_PRIMARY

    sub_p = doc.add_paragraph()
    sub_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    sub_p.paragraph_format.space_before = Pt(2)
    sub_p.paragraph_format.space_after = Pt(12)
    run_t2 = sub_p.add_run("Penerapan Model Agile (Scrum Framework) pada Pengembangan Sistem Informasi Logistik RS Muhammadiyah Mardhatillah Randudongkal (Logistik_RSMM)")
    run_t2.font.name = 'Times New Roman'
    run_t2.font.size = Pt(12)
    run_t2.font.italic = True
    run_t2.font.color.rgb = COLOR_SECONDARY

    # Metadata table
    meta_table = doc.add_table(rows=4, cols=2)
    meta_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    meta_table.autofit = False
    
    meta_data = [
        ("Nama Sistem & Objek", "Logistik_RSMM (RS Muhammadiyah Mardhatillah Randudongkal)"),
        ("Stakeholder / Product Owner", "Kepala Bagian Logistik & Tim IT RSMM"),
        ("Kerangka Metodologi Terpilih", "Agile Software Development — Scrum Framework (Siklus 5 Sprint)"),
        ("Tujuan Dokumen", "Analisis Ilmiah & Draf Baku Bab III Metodologi Penelitian Skripsi/Tugas Akhir")
    ]
    
    for idx, (label, val) in enumerate(meta_data):
        row = meta_table.rows[idx]
        cell_lbl, cell_val = row.cells[0], row.cells[1]
        cell_lbl.width = Inches(2.2)
        cell_val.width = Inches(3.32)
        
        set_cell_background(cell_lbl, HEX_LIGHT_BG)
        set_cell_background(cell_val, "FFFFFF")
        set_cell_margins(cell_lbl, top=60, bottom=60, left=100, right=100)
        set_cell_margins(cell_val, top=60, bottom=60, left=100, right=100)
        set_cell_borders(cell_lbl, top="E2E8F0", bottom="E2E8F0", left="E2E8F0", right="E2E8F0", sz="4")
        set_cell_borders(cell_val, top="E2E8F0", bottom="E2E8F0", left="E2E8F0", right="E2E8F0", sz="4")
        
        p_l = cell_lbl.paragraphs[0]
        p_l.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p_l.paragraph_format.space_before = Pt(0)
        p_l.paragraph_format.space_after = Pt(0)
        r_l = p_l.add_run(label)
        r_l.font.name = 'Times New Roman'
        r_l.font.size = Pt(10)
        r_l.font.bold = True
        r_l.font.color.rgb = COLOR_SECONDARY
        
        p_v = cell_val.paragraphs[0]
        p_v.alignment = WD_ALIGN_PARAGRAPH.LEFT
        p_v.paragraph_format.space_before = Pt(0)
        p_v.paragraph_format.space_after = Pt(0)
        r_v = p_v.add_run(val)
        r_v.font.name = 'Times New Roman'
        r_v.font.size = Pt(10)
        r_v.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(12)

    # ----------------------------------------------------
    # BAGIAN 1: REKOMENDASI MODEL AGILE & ALASAN ILMIAH
    # ----------------------------------------------------
    add_heading_1("BAGIAN 1: REKOMENDASI MODEL AGILE TERPILIH DAN ALASAN ILMIAHNYA")
    
    add_body_paragraph(
        "Berdasarkan telaah mendalam terhadap dokumen Product Requirement Document (PRD) Sistem Informasi Logistik "
        "RS Muhammadiyah Mardhatillah Randudongkal (Logistik_RSMM) Versi 1.0, metodologi pengembangan perangkat lunak "
        "yang paling tepat, relevan, dan memiliki justifikasi ilmiah paling kuat adalah Agile Software Development "
        "dengan menerapkan Scrum Framework. Pemilihan Scrum tidak sekadar didasarkan pada popularitas kerangka kerja Agile, "
        "melainkan berakar secara langsung pada karakteristik operasional rumah sakit, struktur kebutuhan fungsional sistem, "
        "serta dinamika kolaborasi antara pengembang dan mitra RSMM."
    )

    add_heading_2("1.1 Bukti dan Fakta Penunjang dari Dokumen PRD")
    
    add_bullet_item("Kesesuaian Alur Iteratif dan Timeboxing (PRD Seksi 8.3):", 
        "Dalam PRD Seksi 8.3 tertera dengan tegas pembagian 'Fase Pengembangan yang Disarankan' yang dibagi menjadi 5 fase "
        "dengan rentang waktu 1 hingga 2 minggu per fase (total durasi 7–10 minggu). Karakteristik interval kerja waktu tetap "
        "(timeboxed iteration) berdurasi 1–2 minggu ini merupakan manifestasi langsung dari prinsip Sprint dalam Scrum, "
        "di mana setiap akhir fase menghasilkan potongan produk perangkat lunak yang berfungsi (working software increment)."
    )

    add_bullet_item("Keterlibatan Klien Rumah Sakit dan Pola Umpan Balik (Feedback Loop):", 
        "PRD secara eksplisit menetapkan Kepala Logistik dan Tim IT RSMM sebagai Pemilik Produk (Product Owner) dan pengambil "
        "kebijakan utama. Mengingat tingginya beban operasional harian personel rumah sakit, pendekatan Scrum memberikan "
        "titik temu kolaboratif yang terukur melalui upacara Sprint Planning dan Sprint Review terjadwal. Umpan balik mitra tidak "
        "harus menyita waktu setiap hari tanpa batas (seperti pada On-Site Customer di Extreme Programming), namun tetap "
        "terstruktur dan berkelanjutan di setiap akhir Sprint untuk memastikan validasi fitur sebelum dilanjutkan ke tahap berikutnya."
    )

    add_bullet_item("Struktur Kebutuhan Berbasis Prioritas MoSCoW (PRD Seksi 4):", 
        "Seluruh kebutuhan fungsional (F-01 hingga F-22) diorganisasi menggunakan skala prioritas baku: Must have (kebutuhan mutlak), "
        "Should have (kebutuhan penting), dan Could have (kebutuhan pelengkap). Pola ini identik dengan penyusunan dan "
        "pengelolaan Product Backlog dalam Scrum, di mana tim pengembang memprioritaskan fitur bervalue tinggi (misalnya kunci lokasi QR, "
        "validasi jadwal Senin/Kamis, mode darurat CITO, dan Live Queue Board gudang) untuk diselesaikan pada Sprint-Sprint awal."
    )

    add_bullet_item("Validasi Bertahap Fitur Krusial Berisiko Tinggi:", 
        "Sistem Logistik_RSMM mengintegrasikan teknologi dan logika bisnis yang sangat sensitif bagi operasional rumah sakit: "
        "(1) Akses tanpa login (zero-authentication) berbasis QR meja ber-token acak, (2) Rule engine jadwal dan kuota barang "
        "(pembatasan tisu 1 pcs per Senin, pengecualian Radiologi 3 pcs), (3) Jalur darurat CITO yang menuntut bypass kuota sah, "
        "(4) Papan antrean Livewire dengan timer hitung mundur SLA 10 menit, serta (5) Pencatatan aset inventaris berbasis 9 parameter "
        "standar ASPAK Kemenkes RI. Kompleksitas ini menuntut validasi inkremental: menguji fungsionalitas inti gudang dan ruangan secara "
        "terpisah namun berkesinambungan sebelum dilepaskan ke 31 unit ruangan secara massal."
    )

    add_callout(
        "Scrum Framework terbukti sebagai metodologi optimal untuk Logistik_RSMM karena mampu menyelaraskan fleksibilitas adaptasi "
        "fitur operasional medis rumah sakit dengan disiplin milestone waktu penelitian Tugas Akhir. Kerangka ini memberikan jaminan "
        "bahwa fitur krusial tervalidasi oleh Kepala Logistik sebelum sistem berstatus Production.",
        "KESIMPULAN REKOMENDASI AGILE"
    )

    # ----------------------------------------------------
    # BAGIAN 2: PEMETAAN TAHAPAN KE SIKLUS SCRUM
    # ----------------------------------------------------
    add_heading_1("BAGIAN 2: PEMETAAN TAHAPAN KERJA LOGISTIK_RSMM KE DALAM SIKLUS SCRUM")

    add_body_paragraph(
        "Siklus pengembangan sistem Logistik_RSMM diorganisasikan ke dalam satu fase inisiasi (Sprint 0) dan empat Sprint "
        "pengembangan terstruktur berdurasi masing-masing 2 minggu, diakhiri dengan fase pengujian penerimaan pengguna "
        "(User Acceptance Testing / UAT) serta transisi rilis (Sprint 5). Pemetaan ini mengadopsi secara utuh arahan fase "
        "pada PRD Seksi 8.3 dengan penjabaran aktivitas teknis dan batasan kriteria selesai (Definition of Done)."
    )

    add_heading_2("2.1 Rincian Siklus Sprint Logistik_RSMM")

    add_bullet_item("Sprint 0: Inisiasi, Analisis Kebutuhan, & Arsitektur Sistem (Durasi: 1 Minggu)",
        "Meliputi: (1) Elisitasi mendalam dari PRD bersama Product Owner (Kepala Logistik & Tim IT RSMM), (2) Pembuatan "
        "dan estimasi Product Backlog Items (PBI) F-01 s/d F-22, (3) Setup lingkungan pengembangan (PHP 8.2+, Laravel 11, "
        "Livewire, Tailwind CSS, Laragon, MySQL), (4) Perancangan skema relasional 13 tabel basis data (users, units, items, "
        "requests, request_items, stock_movements, assets, whatsapp_logs, dsb.), dan (5) Desain arsitektur keamanan token QR."
    )

    add_bullet_item("Sprint 1: Fondasi Sistem, Master Data, & Generator QR Meja (Durasi: 2 Minggu — Mengacu PRD Fase 1)",
        "Fokus pada infrastruktur data dan akses dasar: (1) Implementasi autentikasi session dan role-based access control "
        "(Super Admin & Petugas Gudang), (2) CRUD Master 31 Unit Ruangan yang terbagi dalam 3 kelompok (Medis/Ranap, Penunjang, "
        "Manajemen), (3) Algoritma generator string acak unik qr_token untuk setiap unit meja, (4) Fitur cetak stiker QR meja "
        "siap tempel (format visual dengan nama unit), dan (5) Master barang habis pakai (BMHP & ATK) beserta aturan batas stok minimum."
    )

    add_bullet_item("Sprint 2: Portal Pengajuan Ruangan Zero-Login & Rule Engine (Durasi: 2 Minggu — Mengacu PRD Fase 2)",
        "Fokus pada antarmuka staf ruangan: (1) Middleware validasi qr_token via URL untuk mengunci identitas unit otomatis tanpa login, "
        "(2) Penyimpanan identitas pemohon (Nama & No. WhatsApp) pada LocalStorage peramban perangkat, (3) Katalog pemilihan multi-item "
        "dengan keranjang digital, (4) Rule Engine server-side: penguncian form di luar Senin & Kamis (BR-01), aturan tampil tisu hanya "
        "Senin maksimal 1 pcs (BR-02), kuota khusus Radiologi maksimal 3 pcs per minggu (BR-03), (5) Mode Darurat CITO dengan field alasan "
        "mendesak dan nama Karu penyetuju (BR-04), serta (6) Layar Live Tracking status tiket berbasis nomor tiket unik."
    )

    add_bullet_item("Sprint 3: Live Queue Board Gudang & Otomasi Notifikasi WhatsApp (Durasi: 2 Minggu — Mengacu PRD Fase 3)",
        "Fokus pada antarmuka petugas gudang: (1) Papan antrean pesanan real-time berbasis Laravel Livewire polling tanpa refresh layar, "
        "(2) Indikator visual timer hitung mundur SLA 10 menit dengan transisi warna (Hijau, Oranye, Merah terlewati), (3) Manajemen "
        "status siklus hidup pesanan (Diajukan -> Diproses -> Siap Diambil -> Selesai), (4) Integrasi background queue job WhatsApp "
        "Gateway API (Fonnte/Wablas) yang memicu notifikasi otomatis saat barang siap diambil, (5) Fitur konfirmasi serah terima digital "
        "dengan validasi dua langkah, dan (6) Modal pengeluaran kilat darurat (walk-in 3 isian: Unit, Barang, Jumlah) yang langsung memotong stok."
    )

    add_bullet_item("Sprint 4: Administrasi Barang Masuk, Aset Standar ASPAK, & Pelaporan (Durasi: 2 Minggu — Mengacu PRD Fase 4)",
        "Fokus pada tata kelola logistik dan regulasi: (1) Modul input penerimaan barang masuk BMHP dan ATK dengan auto-increment ledger mutasi, "
        "(2) Modul pencatatan inventaris alat kesehatan sesuai 9 parameter wajib standar ASPAK Kemenkes RI (Nomor Urut, Nama Alat, No. Inventaris, "
        "Serial Number, Merk, Tipe, Tahun Pengadaan, Distributor, Izin Edar AKL/AKD), (3) Modul konfigurasi WhatsApp Gateway dan template pesan, "
        "serta (4) Ekspor laporan mutasi harian dan bulanan ke format spreadsheet Excel (.xlsx) siap cetak dan audit."
    )

    add_bullet_item("Sprint 5: User Acceptance Testing (UAT), Sosialisasi 31 Unit, & Go-Live (Durasi: 1–2 Minggu — Mengacu PRD Fase 5)",
        "Fokus pada penerimaan pengguna dan deployment: (1) Pengujian terintegrasi Black-Box Testing dan User Acceptance Testing (UAT) "
        "bersama staf gudang dan perwakilan 31 unit ruangan, (2) Penempelan stiker QR meja fisik pada seluruh ruangan, (3) Pelaksanaan masa "
        "transisi paralel (sistem digital berdampingan sementara dengan buku ekspedisi fisik), (4) Penyempurnaan bugs/feedback minor, "
        "dan (5) Evaluasi pencapaian 6 indikator keberhasilan (Success Metrics) proyek."
    )

    add_heading_2("2.2 Tabel Matriks Pemetaan Sprint Proyek Logistik_RSMM")

    # Table of sprint mapping
    sprint_table = doc.add_table(rows=6, cols=5)
    sprint_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    sprint_table.autofit = False

    col_widths = [Inches(0.9), Inches(0.8), Inches(1.5), Inches(1.6), Inches(1.6)]
    headers = ["Iterasi / Sprint", "Durasi", "Fitur PRD / User Story", "Deliverable (Increment Produk)", "Definition of Done (DoD)"]

    hdr_cells = sprint_table.rows[0].cells
    for i, title in enumerate(headers):
        hdr_cells[i].width = col_widths[i]
        set_cell_background(hdr_cells[i], HEX_SLATE_HEADER)
        set_cell_margins(hdr_cells[i], top=100, bottom=100, left=100, right=100)
        set_cell_borders(hdr_cells[i], top="0F172A", bottom="0F172A", left="0F172A", right="0F172A", sz="6")
        p = hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        run = p.add_run(title)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(9.5)
        run.font.bold = True
        run.font.color.rgb = RGBColor(255, 255, 255)

    sprint_rows_data = [
        ("Sprint 1", "2 Minggu", 
         "F-17 (Master 31 unit & QR)\nF-20 (Manajemen akun)\nF-21 (Master barang)", 
         "Modul Auth multi-role, Master 31 Unit RSMM, Generator & Cetak QR Meja, Master Katalog BMHP & ATK.",
         "CRUD unit & barang lolos validasi; token QR unik terbentuk; cetak stiker QR teruji via ponsel."),
        
        ("Sprint 2", "2 Minggu", 
         "F-01 (Kunci lokasi otomatis)\nF-02 (Simpan kontak)\nF-03 (Katalog multi-item)\nF-04 (Validasi jadwal/kuota)\nF-05 (Mode CITO)\nF-06 (Live tracking)", 
         "Portal web ruangan mobile-first; middleware kunci token QR; engine validasi Senin/Kamis & kuota tisu; form CITO; pelacakan tiket.",
         "Scan QR meja langsung buka form unit yang terkunci; form terkunci di luar jadwal kecuali centang CITO; kontak tersimpan di LocalStorage."),
        
        ("Sprint 3", "2 Minggu", 
         "F-08 (Antrean real-time)\nF-09 (Indikator SLA 10m)\nF-10 (Update status alur)\nF-11 (Trigger WhatsApp)\nF-12 (Serah terima digital)\nF-13 (Badge penanda)\nF-14 (Modal walk-in CITO)", 
         "Live Queue Board gudang (Livewire); timer hitung mundur SLA visual; integrasi background queue WA Gateway; modal serah terima & walk-in kilat.",
         "Tiket baru muncul di gudang tanpa refresh; timer SLA menghitung mundur 10 menit; klik 'Siap Diambil' mengirim pesan WA ke pemohon; serah terima memotong stok."),
        
        ("Sprint 4", "2 Minggu", 
         "F-15 (Barang masuk BMHP/ATK)\nF-16 (Inventaris ASPAK)\nF-18 (Konfigurasi WA)\nF-19 (Laporan mutasi Excel)\nF-22 (Peringatan stok minimum)", 
         "Modul barang masuk; form aset inventaris 9 parameter ASPAK; pengaturan API WA Fonnte/Wablas; generator laporan mutasi stok .xlsx.",
         "Seluruh parameter ASPAK tersimpan dengan nomor registrasi unik; ekspor file Excel mutasi sesuai format pembukuan RS; peringatan stok menipis muncul di dashboard."),
        
        ("Sprint 5", "1–2 Minggu", 
         "Validasi Seluruh Fitur (F-01 s/d F-22), Transisi Buku Fisik, Penilaian Metrik PRD 2.2.", 
         "Sistem rilis Production di intranet RSMM; stiker QR terpasang di 31 unit meja; dokumen panduan operasional.",
         "UAT disetujui Kepala Logistik & Tim IT; 31 unit aktif mengajukan; tingkat selisih stok fisik vs sistem <= 2%; waktu rekap laporan < 5 menit.")
    ]

    for row_idx, rdata in enumerate(sprint_rows_data):
        row_cells = sprint_table.rows[row_idx + 1].cells
        bg_color = HEX_ZEBRA if row_idx % 2 == 1 else "FFFFFF"
        for col_idx, text in enumerate(rdata):
            cell = row_cells[col_idx]
            cell.width = col_widths[col_idx]
            set_cell_background(cell, bg_color)
            set_cell_margins(cell, top=80, bottom=80, left=90, right=90)
            set_cell_borders(cell, top="E2E8F0", bottom="E2E8F0", left="E2E8F0", right="E2E8F0", sz="4")
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if col_idx <= 1 else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            run = p.add_run(text)
            run.font.name = 'Times New Roman'
            run.font.size = Pt(9)
            if col_idx == 0:
                run.font.bold = True
                run.font.color.rgb = COLOR_PRIMARY
            else:
                run.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(10)

    # ----------------------------------------------------
    # BAGIAN 3: ANALISIS KOMPARATIF METODE LAIN
    # ----------------------------------------------------
    add_heading_1("BAGIAN 3: ANALISIS KOMPARATIF: KELEBIHAN SCRUM DIBANDINGKAN METODE LAIN")

    add_body_paragraph(
        "Untuk mempertegas justifikasi ilmiah pemilihan Scrum pada penelitian Tugas Akhir ini, dilakukan kajian "
        "komparatif terhadap tiga metodologi rekayasa perangkat lunak lain yang umum dipergunakan, yaitu Waterfall "
        "(Sekuensial Linier), Kanban, dan Extreme Programming (XP). Evaluasi dilakukan dengan menakar kesesuaian sifat "
        "metodologi terhadap fakta operasional dan teknis sistem Logistik_RSMM."
    )

    add_heading_2("3.1 Matriks Perbandingan Metodologi Rekayasa Perangkat Lunak")

    # Comparison matrix table
    comp_table = doc.add_table(rows=7, cols=5)
    comp_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    comp_table.autofit = False

    comp_widths = [Inches(1.5), Inches(1.1), Inches(1.1), Inches(1.1), Inches(1.4)]
    comp_headers = ["Kriteria Evaluasi Proyek", "Waterfall", "Kanban", "Extreme Prog. (XP)", "Scrum (Terpilih)"]

    comp_hdr_cells = comp_table.rows[0].cells
    for i, title in enumerate(comp_headers):
        comp_hdr_cells[i].width = comp_widths[i]
        set_cell_background(comp_hdr_cells[i], HEX_SLATE_HEADER)
        set_cell_margins(comp_hdr_cells[i], top=100, bottom=100, left=90, right=90)
        set_cell_borders(comp_hdr_cells[i], top="0F172A", bottom="0F172A", left="0F172A", right="0F172A", sz="6")
        p = comp_hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(0)
        run = p.add_run(title)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(9)
        run.font.bold = True
        run.font.color.rgb = RGBColor(255, 255, 255)

    comp_rows_data = [
        ("Sifat Siklus Kerja", "Sekuensial linier, kaku tanpa iterasi rilis berkala.", "Aliran kontinu (flow-based) tanpa batas waktu iterasi.", "Iterasi sangat singkat (1 minggu), fokus coding ekstrem.", "Iteratif & inkremental berbasis Sprint (1–2 minggu tetap)."),
        ("Keterlibatan Klien Rumah Sakit", "Hanya di awal (spesifikasi) dan di akhir (serah terima).", "Ad-hoc, review dilakukan saat item selesai bergerak di board.", "Wajib ada On-Site Customer mendampingi pengembang setiap hari.", "Terjadwal dan efisien via Sprint Planning & Sprint Review."),
        ("Adaptasi Perubahan Alur RS", "Sangat rendah; perubahan aturan memicu penulisan ulang.", "Tinggi; kartu prioritas dapat diubah sewaktu-waktu.", "Sangat tinggi; fleksibel terhadap perubahan kode instan.", "Tinggi & Terkendali; penyesuaian backlog di setiap Sprint Planning."),
        ("Manajemen Risiko Fitur Krusial", "Tinggi; cacat logika QR/SLA baru ketahuan di fase uji akhir.", "Sedang; bottleneck terpantau melalui batas WIP.", "Rendah; diuji intensif dengan Pair Programming & TDD.", "Sangat Rendah; fitur diverifikasi mitra di tiap demo akhir Sprint."),
        ("Kepastian Target Waktu Skripsi", "Semu; rawan keterlambatan fatal jika terjadi revisi besar.", "Rendah; ketiadaan batas waktu sprint menyulitkan target sidang.", "Sedang; rentan pelebaran cakupan (scope creep).", "Tinggi; timebox sprint menjamin kepatuhan jadwal akademik."),
        ("Tingkat Relevansi untuk Kasus RSMM", "Tidak Disarankan (Kaku terhadap adaptasi 31 unit)", "Kurang Tepat (Kurang struktur milestone kelulusan)", "Kurang Tepat (Membebani staf RS sebagai on-site customer)", "Sangat Direkomendasikan (Paling presisi & aplikatif)")
    ]

    for row_idx, rdata in enumerate(comp_rows_data):
        row_cells = comp_table.rows[row_idx + 1].cells
        bg_color = HEX_EMERALD_LIGHT if row_idx == 5 else (HEX_ZEBRA if row_idx % 2 == 1 else "FFFFFF")
        for col_idx, text in enumerate(rdata):
            cell = row_cells[col_idx]
            cell.width = comp_widths[col_idx]
            set_cell_background(cell, bg_color)
            set_cell_margins(cell, top=70, bottom=70, left=80, right=80)
            set_cell_borders(cell, top="CBD5E1", bottom="CBD5E1", left="CBD5E1", right="CBD5E1", sz="4")
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if (col_idx == 4 and row_idx == 5) else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(0)
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.15
            run = p.add_run(text)
            run.font.name = 'Times New Roman'
            run.font.size = Pt(8.5)
            if col_idx == 4:
                run.font.bold = True
                run.font.color.rgb = COLOR_PRIMARY
            elif col_idx == 0:
                run.font.bold = True
                run.font.color.rgb = COLOR_SECONDARY
            else:
                run.font.color.rgb = COLOR_TEXT

    doc.add_paragraph().paragraph_format.space_after = Pt(8)

    add_heading_2("3.2 Argumentasi Ilmiah Mengapa Alternatif Lain Kurang Sesuai")

    add_bullet_item("Mengapa Bukan Waterfall?",
        "Model Sekuensial Linier (Waterfall) berasumsi bahwa seluruh kebutuhan sistem logistik dapat dibekukan secara sempurna "
        "di awal penelitian. Pada kenyataannya, digitalisasi sistem rumah sakit dari buku ekspedisi fisik menuju format digital "
        "melibatkan 31 unit ruangan dengan tingkat literasi dan resistensi yang beragam (PRD Seksi 7.5). Jika menggunakan Waterfall, "
        "kesalahan atau ketidaksesuaian antarmuka mobile QR ruangan dan alur antrean gudang baru akan terdeteksi di tahap pengujian akhir, "
        "yang akan mengakibatkan penolakan sistem secara masif, biaya revisi arsitektur yang sangat mahal, dan kegagalan target go-live."
    )

    add_bullet_item("Mengapa Bukan Kanban Murni?",
        "Kanban beroperasi berdasarkan prinsip continuous delivery tanpa batasan waktu tetap (timeboxless iteration). Walaupun konsep visual "
        "board sangat cocok diterapkan pada antarmuka Live Queue Board petugas gudang (PRD Seksi 4.3), penerapan Kanban murni sebagai "
        "metodologi manajemen proyek Tugas Akhir memiliki kelemahan mendasar: tidak tersedianya batas waktu tegas per siklus untuk "
        "menghasilkan laporan capaian formal kepada dosen pembimbing dan mitra rumah sakit. Scrum mengadopsi visualisasi papan kerja "
        "tersebut namun membungkusnya dalam disiplin Sprint yang terukur."
    )

    add_bullet_item("Mengapa Bukan Extreme Programming (XP)?",
        "Extreme Programming mewajibkan kehadiran pengguna secara penuh di tempat kerja pengembang (On-Site Customer) dan praktik "
        "rekayasa ekstrem seperti Pair Programming penuh. Dalam konteks RS Muhammadiyah Mardhatillah, Kepala Logistik dan perawat "
        "merupakan praktisi operasional yang bertugas aktif melayani pasien darurat dan tidak memiliki alokasi waktu untuk mendampingi "
        "pengembang setiap hari. Scrum menyediakan jalan tengah ilmiah yang sempurna: peran Product Owner diwakili oleh Kepala Logistik "
        "dengan keterlibatan intensif yang terjadwal rapi pada Sprint Planning dan Sprint Review."
    )

    # ----------------------------------------------------
    # BAGIAN 4: DRAF FORMAL BAB III METODOLOGI PENELITIAN
    # ----------------------------------------------------
    doc.add_page_break()
    
    add_heading_1("BAGIAN 4: DRAF FORMAL BAB III METODOLOGI PENELITIAN (SIAP PAKAI)")
    
    add_callout(
        "Naskah di bawah ini telah diformat sesuai standar penulisan ilmiah Bahasa Indonesia baku untuk Bab III "
        "(Metodologi Penelitian) Tugas Akhir / Skripsi jenjang Sarjana (S-1) Program Studi Informatika / Sistem Informasi. "
        "Teks dapat langsung disalin ke dalam naskah utama skripsi.",
        "PETUNJUK PENGGUNAAN DRAF SKRIPSI"
    )

    p_bab = doc.add_paragraph()
    p_bab.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_bab.paragraph_format.space_before = Pt(12)
    p_bab.paragraph_format.space_after = Pt(2)
    r_bab = p_bab.add_run("BAB III\nMETODOLOGI PENELITIAN")
    r_bab.font.name = 'Times New Roman'
    r_bab.font.size = Pt(14)
    r_bab.font.bold = True
    r_bab.font.color.rgb = COLOR_SECONDARY

    doc.add_paragraph().paragraph_format.space_after = Pt(6)

    add_heading_2("3.1 Pendekatan Penelitian")
    add_body_paragraph(
        "Penelitian ini menggunakan pendekatan Research and Development (R&D) dalam bidang rekayasa perangkat lunak, "
        "yang ditujukan untuk menghasilkan produk sistem informasi terapan guna mengatasi permasalahan operasional riil. "
        "Objek penelitian difokuskan pada digitalisasi alur permintaan barang medis dan non-medis serta penataan inventaris "
        "alat kesehatan pada Rumah Sakit Muhammadiyah Mardhatillah Randudongkal melalui pembangunan sistem informasi Logistik_RSMM. "
        "Pendekatan ini berorientasi pada penyelesaian masalah (problem-solving oriented) dengan mentransformasi proses pencatatan "
        "manual berbasis buku ekspedisi fisik dan spreadsheet terpisah menjadi ekosistem digital terpadu berbasis web."
    )

    add_heading_2("3.2 Metode Pengembangan Sistem: Scrum Framework")
    add_body_paragraph(
        "Pengembangan sistem informasi Logistik_RSMM menerapkan metodologi Agile Software Development dengan menggunakan kerangka "
        "kerja Scrum. Menurut Schwaber dan Sutherland (2020), Scrum merupakan kerangka kerja adaptif, iteratif, dan inkremental "
        "yang dirancang untuk menghasilkan nilai bisnis produk setinggi mungkin melalui siklus kerja waktu tetap yang disebut Sprint. "
        "Pemilihan Scrum didasarkan pada kebutuhan sistem logistik rumah sakit yang dinamis, berisiko operasional tinggi, serta menuntut "
        "validasi bertahap bersama pengguna akhir (staf 31 unit ruangan dan petugas gudang)."
    )

    add_heading_3("3.2.1 Peran dalam Tim Pengembangan (Scrum Roles)")
    add_body_paragraph(
        "Pelaksanaan kerangka kerja Scrum pada penelitian ini melibatkan tiga peran utama yang terdefinisi secara jelas:"
    )
    add_bullet_item("Product Owner (PO):",
        "Diperankan oleh Kepala Bagian Logistik berkolaborasi dengan Tim IT RS Muhammadiyah Mardhatillah Randudongkal. "
        "Product Owner bertanggung jawab mendefinisikan visi sistem, menyusun daftar kebutuhan fungsional dalam Product Backlog, "
        "menentukan prioritas kebutuhan bisnis rumah sakit, dan menerima atau menolak hasil penambahan fitur (Increment) pada setiap Sprint Review."
    )
    add_bullet_item("Scrum Master:",
        "Diperankan oleh peneliti/pengembang utama yang bertindak sebagai fasilitator proses. Scrum Master memastikan seluruh "
        "tahapan kerja Scrum ditaati, memfasilitasi upacara Scrum, mengeliminasi hambatan teknis (impediments), serta menjembatani "
        "komunikasi antara aspek fungsional rumah sakit dan implementasi kode program."
    )
    add_bullet_item("Development Team:",
        "Tim pengembang perangkat lunak yang bertugas mengeksekusi analisis teknis, perancangan antarmuka, penulisan kode sumber "
        "(menggunakan Laravel, Livewire, Tailwind CSS, dan MySQL), integrasi WhatsApp Gateway API, serta pelaksanaan pengujian unit dan fungsional."
    )

    add_heading_3("3.2.2 Artefak Scrum (Scrum Artifacts)")
    add_body_paragraph(
        "Artefak Scrum berfungsi sebagai instrumen transparansi dan akuntabilitas progres pengembangan:"
    )
    add_bullet_item("Product Backlog:",
        "Daftar lengkap kebutuhan fungsional dan teknis sistem yang diturunkan dari dokumen Product Requirement Document (PRD) "
        "Logistik_RSMM (fitur F-01 hingga F-22). Setiap butir kebutuhan diurutkan berdasarkan skala prioritas MoSCoW (Must, Should, Could) "
        "dan dilengkapi dengan kriteria penerimaan (acceptance criteria)."
    )
    add_bullet_item("Sprint Backlog:",
        "Kumpulan butir kebutuhan dari Product Backlog yang dipilih secara spesifik untuk diselesaikan pada satu siklus Sprint "
        "tertentu, disertai uraian tugas-tugas teknis rekayasa kode yang dibutuhkan."
    )
    add_bullet_item("Product Increment:",
        "Hasil luaran perangkat lunak yang berfungsi nyata (working software), teruji, dan memenuhi standar kelayakan "
        "(Definition of Done) pada setiap penutupan Sprint yang siap diperagakan kepada mitra rumah sakit."
    )

    add_heading_3("3.2.3 Upacara Scrum (Scrum Events)")
    add_body_paragraph(
        "Rangkaian upacara kerja Scrum dilaksanakan secara berkesinambungan pada setiap siklus Sprint:"
    )
    add_bullet_item("Sprint Planning:",
        "Rapat perencanaan di awal Sprint berdurasi 1–2 jam antara peneliti dan Product Owner untuk menyepakati sasaran Sprint "
        "(Sprint Goal) dan menetapkan item Product Backlog yang akan dikerjakan ke dalam Sprint Backlog."
    )
    add_bullet_item("Daily Scrum (Koordinasi Harian):",
        "Evaluasi progres harian singkat (10–15 menit) yang dilakukan oleh tim pengembang untuk memantau apa yang telah diselesaikan "
        "kemarin, target hari ini, serta kendala teknis yang dihadapi dalam penulisan arsitektur Laravel/Livewire."
    )
    add_bullet_item("Sprint Review:",
        "Demonstrasi fungsionalitas sistem secara langsung kepada Kepala Bagian Logistik dan Tim IT RSMM di akhir setiap Sprint. "
        "Sesi ini bertujuan memperoleh evaluasi, kritik, dan persetujuan operasional terhadap modul yang baru diselesaikan."
    )
    add_bullet_item("Sprint Retrospective:",
        "Evaluasi internal tim pengembang setelah Sprint Review untuk menganalisis efektivitas kerja, kualitas kode, efisiensi "
        "lingkungan pengembangan Laragon, dan menentukan perbaikan pola kerja pada Sprint berikutnya."
    )

    add_heading_2("3.3 Tahapan Pelaksanaan Penelitian")
    add_body_paragraph(
        "Pengembangan sistem informasi Logistik_RSMM diwujudkan melalui enam tahapan berurutan yang memadukan prinsip "
        "akademis dan siklus Sprint Scrum sebagai berikut:"
    )
    add_bullet_item("Tahap I: Inisiasi Penelitian & Penyusunan Product Backlog (Sprint 0)",
        "Pengumpulan kebutuhan awal melalui observasi buku ekspedisi fisik di RSMM, wawancara mendalam bersama Kepala Logistik, "
        "penyusunan dokumen PRD, pembentukan Product Backlog dengan pembobotan estimasi bobot kerja (story points), penyiapan arsitektur "
        "lingkungan pemrograman (Laravel 11, Livewire, MySQL), dan perancangan skema relasional 13 entitas basis data."
    )
    add_bullet_item("Tahap II: Fondasi Sistem, Manajemen Unit, & Generator QR Meja (Sprint 1)",
        "Implementasi sistem autentikasi multi-peran (Super Admin dan Petugas Gudang), pengelolaan master data 31 unit ruangan "
        "yang terbagi atas 3 klaster (Medis, Penunjang, Manajemen), pembuatan algoritma pembangkit token QR unik meja (qr_token), "
        "fasilitas cetak stiker QR meja, serta perancangan katalog master barang habis pakai (BMHP & ATK)."
    )
    add_bullet_item("Tahap III: Portal Pengajuan Ruangan Zero-Login & Rule Engine (Sprint 2)",
        "Pembangunan antarmuka pengajuan berbasis mobile-first yang diakses melalui pemindaian QR meja tanpa mekanisme login "
        "(zero-authentication), penyimpanan identitas pemohon pada LocalStorage peramban, katalog multi-item, penegakan aturan "
        "bisnis ketat di sisi server (pembatasan jadwal hari Senin dan Kamis, kuota tisu maksimal 1 pcs per hari Senin kecuali unit "
        "Radiologi maksimal 3 pcs per minggu), penyediaan jalur darurat CITO dengan alasan dan persetujuan Kepala Ruangan, serta pelacakan "
        "status pesanan secara langsung (live tracking)."
    )
    add_bullet_item("Tahap IV: Live Queue Board Gudang & Otomasi Notifikasi WhatsApp (Sprint 3)",
        "Pembangunan papan antrean pesanan real-time berbasis Laravel Livewire polling tanpa perlu memuat ulang halaman peramban "
        "(zero page refresh), visualisasi indikator timer hitung mundur Service Level Agreement (SLA) 10 menit dengan transisi "
        "warna status, alur perubahan status tiket (Diajukan, Diproses, Siap Diambil, Selesai), integrasi asynchronous background "
        "queue job WhatsApp Gateway API (Fonnte/Wablas) untuk notifikasi otomatis pemohon, konfirmasi serah terima digital dua langkah, "
        "serta modal kilat pengeluaran barang darurat walk-in 3 isian."
    )
    add_bullet_item("Tahap V: Administrasi Barang Masuk, Inventaris Standar ASPAK, & Pelaporan (Sprint 4)",
        "Implementasi pencatatan penerimaan stok barang masuk dengan pembaruan otomatis buku besar mutasi (stock ledger), "
        "pencatatan aset inventaris alat kesehatan yang memenuhi 9 parameter wajib standar ASPAK Kementerian Kesehatan RI "
        "(Nomor Urut, Nama Alat, Nomor Inventaris, Nomor Seri Fisik, Merk, Tipe, Tahun Pengadaan, Distributor, dan Nomor Izin Edar AKL/AKD), "
        "pengaturan konektivitas gateway WhatsApp, serta fitur ekspor rekonsiliasi mutasi harian dan bulanan ke format Microsoft Excel (.xlsx)."
    )
    add_bullet_item("Tahap VI: Pengujian Sistem, Sosialisasi, & Transisi Rilis (Sprint 5)",
        "Pelaksanaan pengujian menyeluruh menggunakan metode Black-Box Testing dan User Acceptance Testing (UAT) bersama pengguna "
        "gudang dan staf perwakilan 31 unit ruangan, penempelan stiker QR meja pada lokasi riil rumah sakit, sosialisasi tata cara "
        "pengajuan mandiri, masa transisi paralel sistem, serta pengukuran ketercapaian indikator keberhasilan sistem (Success Metrics)."
    )

    add_heading_2("3.4 Metode Pengumpulan Data")
    add_body_paragraph(
        "Untuk menjamin ketepatan analisis dan pemenuhan kebutuhan sistem, pengumpulan data dilakukan melalui tiga teknik utama:"
    )
    add_bullet_item("1. Wawancara Mendalam (In-depth Interview):",
        "Wawancara semi-terstruktur dilakukan bersama Kepala Bagian Logistik, operator gudang, dan perwakilan kepala ruangan (Karu). "
        "Fokus wawancara mencakup alur distribusi barang yang selama ini berjalan, frekuensi keterlambatan penyiapan barang, "
        "penyebab selisih stok fisik versus spreadsheet, serta aturan alokasi barang khusus seperti tisu dan barang medis darurat."
    )
    add_bullet_item("2. Observasi Partisipatif (Field Observation):",
        "Peneliti melakukan pengamatan langsung terhadap aktivitas operasional harian di Gudang Logistik RSMM dan pos pelayanan perawat. "
        "Observasi difokuskan pada interaksi pengisian buku ekspedisi fisik, waktu tempuh perawat bolak-balik memeriksa ketersediaan "
        "pesanan, alur walk-in darurat saat insiden medis mendesak, serta tata letak meja kerja di 31 unit ruangan untuk penempatan stiker QR."
    )
    add_bullet_item("3. Studi Dokumentasi dan Regulasi:",
        "Penelaahan dokumen arsip logistik meliputi format buku ekspedisi manual, kartu stok kertas, laporan mutasi barang bulanan, "
        "serta petunjuk teknis pencatatan aset inventaris fasilitas pelayanan kesehatan sesuai pedoman Aplikasi Sarana, Prasarana, "
        "dan Alat Kesehatan (ASPAK) Kementerian Kesehatan Republik Indonesia."
    )

    add_heading_2("3.5 Metode Pengujian Sistem")
    add_body_paragraph(
        "Pengujian perangkat lunak dilakukan secara komprehensif untuk memastikan mutu teknis dan kepuasan operasional:"
    )
    add_bullet_item("1. Black-Box Testing (Pengujian Kotak Hitam):",
        "Pengujian fungsionalitas logika tanpa melihat struktur internal kode program, berfokus pada kesesuaian input dan output. "
        "Skenario uji mencakup: (a) Pengujian validasi kunci token QR pada URL ruangan, (b) Pengujian penolakan pengajuan di luar jadwal "
        "hari Senin/Kamis, (c) Pengujian batas kuota tisu pada unit umum versus unit Radiologi, (d) Pengujian keabsahan bypass form darurat CITO, "
        "(e) Pengujian ketepatan timer hitung mundur SLA 10 menit pada Live Queue Board, (f) Pengujian konsistensi transaksi basis data saat "
        "pemotongan stok, dan (g) Pengujian pengiriman pesan gateway WhatsApp melalui antrean queue."
    )
    add_bullet_item("2. User Acceptance Testing (UAT):",
        "Pengujian penerimaan pengguna yang melibatkan langsung staf operasional gudang dan perwakilan staf dari 31 unit ruangan RSMM. "
        "UAT dilakukan menggunakan instrumen kuesioner berbasis skala Likert untuk mengukur aspek kemudahan penggunaan (usability), "
        "kecepatan alur pengajuan zero-login, efektivitas notifikasi WhatsApp, serta kejelasan visual antrean antarmuka gudang. "
        "Hasil UAT menjadi landasan formal bagi Product Owner untuk menandatangani berita acara kelayakan sistem sebelum deployment penuh."
    )

    # ----------------------------------------------------
    # DAFTAR PUSTAKA
    # ----------------------------------------------------
    add_heading_1("DAFTAR PUSTAKA ACUAN METODOLOGI")

    references = [
        "Beck, K., Beedle, M., van Bennekum, A., Cockburn, A., Cunningham, W., Fowler, M., ... & Thomas, D. (2001). Manifesto for Agile Software Development. Agile Alliance.",
        "Cohn, M. (2004). User Stories Applied: For Agile Software Development. Addison-Wesley Professional.",
        "Kementerian Kesehatan Republik Indonesia. (2020). Petunjuk Teknis Aplikasi Sarana, Prasarana, dan Alat Kesehatan (ASPAK) Fasilitas Pelayanan Kesehatan. Direktorat Jenderal Pelayanan Kesehatan, Kemenkes RI.",
        "Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner's Approach (9th ed.). McGraw-Hill Education.",
        "Rubin, K. S. (2012). Essential Scrum: A Practical Guide to the Most Popular Agile Process. Addison-Wesley.",
        "Schwaber, K., & Sutherland, J. (2020). The Scrum Guide: The Definitive Guide to Scrum: The Rules of the Game. Scrum.org.",
        "Sommerville, I. (2016). Software Engineering (10th ed.). Pearson Education."
    ]

    for ref in references:
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(2)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.left_indent = Inches(0.4)
        p.paragraph_format.first_line_indent = Inches(-0.4)
        r = p.add_run(ref)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(10)
        r.font.color.rgb = COLOR_TEXT

    output_path = r"c:\laragon\www\Logistik_RSMM\Dokumen_Metodologi_Agile_Logistik_RSMM.docx"
    doc.save(output_path)
    print(f"Document successfully created at: {output_path}")

if __name__ == "__main__":
    create_document()
