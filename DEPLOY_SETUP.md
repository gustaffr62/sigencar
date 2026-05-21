# 🚀 Auto-Deploy Setup Guide

Panduan untuk mengatur auto-deploy dari GitHub **Private Repository** ke cPanel hosting.

## Prasyarat

- Repository GitHub sudah dibuat (Public atau Private)
- Akses Terminal di cPanel
- Git Version Control sudah aktif di cPanel

---

## ⚠️ PENTING: Setup untuk Private Repository

Karena repository Anda **private**, server cPanel memerlukan autentikasi untuk mengakses GitHub. 
Kita akan menggunakan **Personal Access Token (PAT)**.

---

## Langkah 1: Buat Personal Access Token di GitHub

1. Login ke GitHub
2. Klik foto profil → **Settings**
3. Scroll ke bawah, klik **Developer settings**
4. Klik **Personal access tokens** → **Tokens (classic)**
5. Klik **Generate new token** → **Generate new token (classic)**
6. Isi:
   - **Note**: `cPanel Auto Deploy`
   - **Expiration**: Pilih sesuai kebutuhan (90 days / 1 year / No expiration)
   - **Scopes**: Centang `repo` (Full control of private repositories)
7. Klik **Generate token**
8. **PENTING**: Copy token yang muncul! Token hanya ditampilkan sekali.
   - Contoh: `ghp_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx`

---

## Langkah 2: Setup Git di cPanel dengan Token

1. Login ke cPanel
2. Buka **Terminal**
3. Jalankan perintah berikut:

```bash
# Pindah ke folder project
cd ~/public_html

# Jika folder kosong, clone dengan token:
git clone https://TOKEN@github.com/USERNAME/REPOSITORY.git .

# Contoh dengan token asli:
# git clone https://ghp_xxxxxxxxxxxx@github.com/gustaf/sigenba.git .

# ATAU jika folder sudah ada isinya:
git init
git remote add origin https://TOKEN@github.com/USERNAME/REPOSITORY.git
git fetch --all
git reset --hard origin/main
```

**Ganti:**
- `TOKEN` = Personal Access Token Anda
- `USERNAME` = Username GitHub Anda
- `REPOSITORY` = Nama repository

### Simpan Kredensial (Agar tidak perlu input ulang):
```bash
git config --global credential.helper store
```

---

## Langkah 3: Konfigurasi deploy.php

1. Buka file `deploy.php` yang sudah ada di project
2. Ubah konfigurasi berikut:

```php
// Buat secret key yang unik dan aman (contoh: random string 32 karakter)
define('SECRET_KEY', 'abcd1234efgh5678ijkl9012mnop3456');

// Branch yang akan di-deploy (main atau master)
define('BRANCH', 'main');

// Path absolut ke folder project di server
// Cek path dengan menjalankan: pwd di terminal cPanel
define('PROJECT_PATH', '/home/YOUR_CPANEL_USERNAME/public_html');
```

3. Upload/sync file `deploy.php` ke server

---

## Langkah 4: Setup GitHub Webhook

1. Buka repository di GitHub
2. Pergi ke **Settings** > **Webhooks** > **Add webhook**
3. Isi form:
   - **Payload URL**: `https://sigenba.gstf.my.id/deploy.php`
   - **Content type**: `application/json`
   - **Secret**: (sama dengan SECRET_KEY di deploy.php)
   - **Which events?**: Pilih "Just the push event"
   - **Active**: ✅ Centang
4. Klik **Add webhook**

---

## Langkah 5: Testing

### Test Manual
1. Akses `https://sigenba.gstf.my.id/deploy.php` via browser
2. Akan muncul error "Method not allowed" - ini normal, karena perlu POST request

### Test Deployment
1. Lakukan perubahan kecil di project lokal
2. Commit dan push ke GitHub:
```bash
git add .
git commit -m "Test auto-deploy"
git push origin main
```
3. Cek webhook delivery di GitHub: **Settings** > **Webhooks** > klik webhook > **Recent Deliveries**
4. Cek file `deploy-log.txt` di server untuk melihat log deployment

---

## Troubleshooting

### Error 403: Invalid signature
- Pastikan SECRET_KEY di `deploy.php` sama persis dengan Secret di GitHub Webhook

### Git pull gagal
- Pastikan user cPanel memiliki permission untuk folder tersebut
- Coba jalankan manual via Terminal: `cd ~/public_html && git pull origin main`

### Permission denied
- Jalankan di Terminal cPanel:
```bash
chmod 755 ~/public_html/deploy.php
chmod -R 755 ~/public_html/application/cache
chmod -R 755 ~/public_html/application/logs
```

### Webhook tidak terkirim
- Pastikan URL `https://sigenba.gstf.my.id/deploy.php` bisa diakses
- Cek Recent Deliveries di GitHub untuk melihat error

---

## Keamanan

⚠️ **PENTING:**

1. **Jangan gunakan SECRET_KEY default** - Selalu ganti dengan nilai yang unik
2. **Jangan commit file dengan kredensial** - Gunakan environment variables jika perlu
3. **Lindungi deploy.php** - Bisa tambahkan IP whitelist jika diperlukan

### Tambahan Keamanan (Opsional)

Tambahkan di awal `deploy.php` untuk whitelist IP GitHub:

```php
// GitHub Webhook IPs (update jika berubah)
$allowedIPs = [
    '192.30.252.0/22',
    '185.199.108.0/22',
    '140.82.112.0/20',
    '143.55.64.0/20'
];

// Cek IP
$clientIP = $_SERVER['REMOTE_ADDR'];
$allowed = false;
foreach ($allowedIPs as $range) {
    if (cidr_match($clientIP, $range)) {
        $allowed = true;
        break;
    }
}
if (!$allowed) {
    http_response_code(403);
    exit('Forbidden');
}
```

---

## File yang Terlibat

| File | Lokasi | Fungsi |
|------|--------|--------|
| `deploy.php` | Root project | Script auto-deploy |
| `deploy-log.txt` | Root project (auto-created) | Log deployment |
| `.gitignore` | Root project | Mengabaikan log file |

---

## Alur Deployment

```
[Lokal: git push] 
      ↓
[GitHub: menerima push]
      ↓
[GitHub: trigger webhook]
      ↓
[Server: deploy.php menerima request]
      ↓
[Server: validasi signature]
      ↓
[Server: git pull dari GitHub]
      ↓
[Server: update code selesai]
```

---

Selamat! Auto-deploy Anda sudah siap. 🎉
