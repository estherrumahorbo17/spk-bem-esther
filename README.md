# SPK Pemilihan BEM — UHNP (Universitas HKBP Nommensen Pematangsiantar)

Sistem Pendukung Keputusan (SPK) untuk pemilihan pengurus **Badan Eksekutif Mahasiswa (BEM)** menggunakan metode **SAW (Simple Additive Weighting)**.

## Fitur

- Manajemen periode pemilihan
- Data kriteria (benefit/cost) dengan bobot
- Data alternatif calon ketua BEM
- Input matriks penilaian
- Perhitungan SAW otomatis (normalisasi, pembobotan, ranking)
- Dashboard ringkasan hasil

## Persyaratan

- PHP 8.3+
- Composer
- MySQL / MariaDB (XAMPP, Laragon, atau WAMP) + phpMyAdmin

## Instalasi

```bash
composer install
cp .env.example .env   # jika belum ada
php artisan key:generate
```

### Database MySQL (phpMyAdmin)

1. Nyalakan **Apache** dan **MySQL** di XAMPP/Laragon.
2. Buka **phpMyAdmin** → http://localhost/phpmyadmin
3. Buat database baru:
   - Nama: **`spk_bem_esther`**
   - Collation: `utf8mb4_unicode_ci`
4. Pastikan `.env` sudah seperti ini:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_bem_esther
DB_USERNAME=root
DB_PASSWORD=
```

> Jika MySQL pakai password, isi `DB_PASSWORD=` di `.env`.

Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Jalankan server:

```bash
php artisan serve
```

Buka: http://127.0.0.1:8000

## Login Demo

| Email | Password |
|-------|----------|
| admin@uhnp.ac.id | password |

## Metode SAW

1. **Matriks keputusan** — skor alternatif per kriteria
2. **Normalisasi** — benefit: `rij = xij / max(xj)`, cost: `rij = min(xj) / xij`
3. **Terbobot** — `vij = wj × rij`
4. **Preferensi** — `Vi = Σ vij` (nilai tertinggi = peringkat terbaik)

## Struktur Menu

- Dashboard
- Periode
- Kriteria
- Alternatif Calon
- Penilaian
- Perhitungan SAW

## Universitas

**Universitas HKBP Nommensen Pematangsiantar (UHNP)** — Pematangsiantar, Sumatera Utara
