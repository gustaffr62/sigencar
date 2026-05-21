# BAHV - Sistem Generate Berita Acara Hasil Verifikasi

Sistem untuk generate dokumen Berita Acara Hasil Verifikasi (BAHV) Non Kapitasi dan dokumen Serah Terima.

## Teknologi
- CodeIgniter 3.1.13
- Bootstrap 5.3
- PHP 7.4+ / 8.x

## Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/gustaffr62/bahvst.git
   ```

2. **Import database**
   - Buat database baru dengan nama `bahv_db`
   - Import file `bahv_db.sql`

3. **Konfigurasi**
   - Edit file `application/config/config.php`, sesuaikan `base_url`
   - Edit file `application/config/database.php`, sesuaikan kredensial database

4. **Upload template**
   - Akses menu Upload Template
   - Upload file template Word (.docx) untuk Berita Acara dan Serah Terima
   - Template harus mengandung placeholder seperti `{hari}`, `{tanggal}`, `{nama_fktp}`, dll.

5. **Aktifkan mod_rewrite** (Apache)
   - Pastikan mod_rewrite sudah aktif
   - File `.htaccess` sudah tersedia di root folder

## Login Default
- **Username:** `lia.0905`
- **Password:** `gustaf62`

## Fitur
- ✅ Login/Logout
- ✅ Dashboard
- ✅ Kelola Data FKTP (CRUD)
- ✅ Generate Berita Acara dari template Word
- ✅ Generate Serah Terima dari template Word
- ✅ Upload gambar via file atau clipboard (paste)
- ✅ Upload template dokumen
- ✅ Download hasil generate dalam format .docx

## Placeholder Template

### Template Berita Acara
| Placeholder | Keterangan |
|-------------|------------|
| `{hari}` | Nama hari |
| `{tanggal}` | Tanggal |
| `{bulan}` | Nama bulan |
| `{tahun}` | Tahun |
| `{bultahpel}` | Bulan pelayanan (contoh: Januari 2026) |
| `{nama_fktp}` | Nama FKTP |
| `{kepala_fktp}` | Nama Kepala FKTP |
| `{gambar}` | Screenshot/gambar |

### Template Serah Terima
| Placeholder | Keterangan |
|-------------|------------|
| `{hari}` | Nama hari |
| `{tanggal}` | Tanggal |
| `{bulan}` | Nama bulan |
| `{tahun}` | Tahun |
| `{nama_fktp}` | Nama FKTP |
| `{kepala_fktp}` | Nama Kepala FKTP |
| `{staf}` | Nama staf |
| `{gambar}` | Screenshot/gambar |

## Struktur Folder
```
bahvst/
├── application/
│   ├── config/          # Konfigurasi
│   ├── controllers/     # Controllers (Auth, Home, Fktp, Beritaacara, Serahterima)
│   ├── core/            # MY_Controller (Auth check)
│   ├── libraries/       # WordTemplateProcessor
│   ├── models/          # Fktp_model
│   └── views/           # View files
├── system/              # CodeIgniter core
├── uploads/             # Folder upload
│   ├── temp/            # File temporary
│   ├── output/          # Hasil generate
│   └── templates/       # Template dokumen
├── bahv_db.sql          # Database SQL
├── .htaccess            # URL rewrite
└── index.php            # Entry point
```

## Lisensi
MIT License
