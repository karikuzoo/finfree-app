# Menjalankan Arus di server sendiri (VM `svr-swanda`)

Arus berjalan dengan **Docker Compose** di VM102 (`svr-swanda`, 192.168.50.6):
aplikasi, PostgreSQL sendiri, antrean, penjadwal, dan **Cloudflare Tunnel**
yang memberi alamat publik `https://….trycloudflare.com`. Pengunjung cukup
membuka alamat itu — tidak perlu ZeroTier, tidak ada port router yang dibuka.

Syaratnya hanya satu: **VM102 menyala**. Laptop boleh mati.

## Sekali saja: pasang Arus

Semua perintah di bawah dijalankan **di server**, setelah masuk lewat PuTTY
atau `ssh swanda@192.168.50.6` (perlu ZeroTier tersambung di laptop).

### 1. Jadi root dan ambil kodenya

```bash
sudo -i
cd /opt
git clone https://github.com/karikuzoo/finfree-app.git arus
cd arus
```

### 2. Siapkan berkas rahasia `.env`

```bash
cp deploy/server.env.example .env
openssl rand -base64 24
```

Salin hasil `openssl` (kata sandi acak), lalu buka `.env`:

```bash
nano .env
```

Isi `DB_PASSWORD=` dengan kata sandi acak tadi. Simpan dengan **Ctrl+O**,
Enter, lalu keluar dengan **Ctrl+X**.

### 3. Bangun image dan buat APP_KEY

```bash
docker compose build
docker compose run --rm --no-deps app php artisan key:generate --show
```

Build pertama memakan beberapa menit. Perintah kedua mencetak teks berawalan
`base64:` — buka lagi `nano .env` dan tempel di `APP_KEY=`, simpan.

### 4. Nyalakan

```bash
docker compose up -d
docker compose ps
```

Semua layanan (`app`, `queue`, `scheduler`, `db`, `tunnel`) harus berstatus
*running*. Saat pertama menyala, `app` menjalankan migrasi dan membuat akun
demo — tunggu ±30 detik.

### 5. Ambil alamat untuk teman

```bash
docker compose logs tunnel | grep trycloudflare
```

Alamatnya berbentuk `https://kata-kata-acak.trycloudflare.com`. Kirim ke
temanmu, bersama email dan kata sandi akun demo (ada di
`database/seeders/DemoSeeder.php`).

> Alamat ini **berganti setiap kali kontainer `tunnel` atau servernya
> dinyalakan ulang** — jalankan perintah di langkah 5 lagi untuk alamat baru.

Untuk mengecek sendiri dari laptop (lewat ZeroTier) tanpa tunnel:
`http://192.168.50.6:8088`. Pakai alamat tunnel untuk melihat-lihat
sungguhan — beberapa fitur Arus butuh HTTPS.

## Memperbarui setelah ada commit baru

```bash
sudo -i
cd /opt/arus
git pull
docker compose up -d --build
```

Migrasi baru ikut berjalan otomatis. Data (basis data dan foto profil) tetap
ada — disimpan di volume Docker, bukan di dalam image.

## Perintah yang sering dipakai

| Keperluan | Perintah (di `/opt/arus`) |
|---|---|
| Lihat status | `docker compose ps` |
| Lihat log aplikasi | `docker compose logs -f app` (keluar: Ctrl+C) |
| Alamat tunnel | `docker compose logs tunnel \| grep trycloudflare` |
| Hentikan Arus | `docker compose down` (data tetap ada) |
| Nyalakan lagi | `docker compose up -d` |
| Isi ulang data demo dari nol | `docker compose down -v` lalu `docker compose up -d` — **menghapus seluruh data Arus di server** |

Arus juga terlihat di Portainer sebagai stack `arus`.

## Bila ada masalah

- **`Isi DB_PASSWORD di .env`** saat menjalankan compose: langkah 2 belum
  selesai.
- **Halaman 500:** biasanya `APP_KEY` kosong atau salah. Lihat
  `docker compose logs app`. Jangan menyalakan `APP_DEBUG` — alamat tunnel
  bisa dibuka siapa saja.
- **Port 8088 sudah dipakai:** ganti `ARUS_PORT` di `.env`, lalu
  `docker compose up -d`.
- **Alamat tunnel tidak muncul:** `docker compose restart tunnel`, tunggu
  sebentar, ulangi langkah 5.

## Catatan keamanan

Alamat tunnel bisa dibuka **siapa saja** yang mengetahuinya. Yang terbuka
hanya Arus — bukan Proxmox, Portainer, atau Adminer — tetapi:

- jangan bagikan alamatnya di tempat umum;
- matikan tunnel bila tidak sedang dipakai: `docker compose stop tunnel`;
- kata sandi bawaan di server (Proxmox, Portainer, akun server) sebaiknya
  diganti dengan yang kuat, dan dokumen yang memuatnya tidak dibagikan.
