# Docker Setup (App + Existing DB Container)

Panduan ini untuk skenario:
- aplikasi `qrcode-attendance` dijalankan dalam container sendiri, dan
- database sudah berjalan di container lain (existing).

## 1) Cek nama container DB dan network-nya

Di server Raspberry Pi:

```bash
docker ps
docker inspect mysql-server-main --format '{{json .NetworkSettings.Networks}}'
```

Ganti `mysql-server-main` dengan nama container DB Anda.

Catat:
- nama container DB (contoh: `mysql-server-main`)
- nama network docker tempat DB berada (contoh: `backend-net`)

## 2) Siapkan env untuk Docker

Salin contoh env:

```bash
cp .env.docker.example .env
```

Lalu isi minimal:
- `DOCKER_DB_NETWORK` = network DB container
- `DB_HOST` = nama container DB
- `DB_PORT`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD` sesuai DB Anda
- (opsional) `APP_PORT` default `8080`

## 3) Jalankan aplikasi

```bash
docker compose up -d --build
```

Cek status:

```bash
docker compose ps
docker compose logs -f app
```

Tes lokal dari server:

```bash
curl -I http://127.0.0.1:${APP_PORT:-8080}
```

## 4) Jika app gagal connect ke DB

Pastikan app dan DB berada di network yang sama:

```bash
docker network inspect <DOCKER_DB_NETWORK>
```

Jika DB belum join network tersebut:

```bash
docker network connect <DOCKER_DB_NETWORK> <DB_CONTAINER_NAME>
```

## 5) Integrasi Cloudflare Tunnel

Arahkan ingress tunnel ke aplikasi:
- URL origin: `http://localhost:8080` (atau port dari `APP_PORT`)

Contoh config `cloudflared`:

```yaml
ingress:
  - hostname: absensi.domainanda.com
    service: http://localhost:8080
  - service: http_status:404
```

## 6) Catatan penting

- Jangan commit `.env` ke git.
- `config/database.php` sudah membaca `DB_*` dari environment.
- Folder `img_qrcode` dan `img_kartu` dipersist lewat bind mount supaya file tetap ada saat container di-recreate.
