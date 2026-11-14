# PANDUAN WAWANCARA KEPEMILIKAN KODE & ARSITEKTUR
## CARGOTRACE / MERIDIAN (UAS Web Programming 2)

Dokumen ini disusun untuk mempersiapkan mahasiswa dalam **wawancara kepemilikan kode (code ownership defense)** dan demo langsung di hadapan dosen penguji.

---

## 1. Ringkasan Arsitektur Aplikasi

| Komponen | Penjelasan Teknis |
|---|---|
| **Pola Arsitektur** | Service-Layer Pattern (Controller $\to$ FormRequest $\to$ Policy $\to$ Service $\to$ Model/DB) |
| **Separation of Concerns** | Controller tipis (*thin controller*), hanya menerima input HTTP dan mengembalikan view/JSON. Seluruh validasi state, perhitungan ETA, kalkulasi delay, dan transaksi database berada di **Service Layer**. |
| **Database Transactions** | `DB::transaction(...)` digunakan pada seluruh operasi mutasi berantai (`ShipmentService::create`, `TrackingService::addEvent`, `ExceptionService::create`). Jika ada satu langkah gagal, seluruh perubahan di-rollback otomatis. |
| **Otorisasi Server-Side** | Menggunakan **Laravel Policies** (`ShipmentPolicy`, `CarrierPolicy`, dsb.) dan Middleware `EnsureRole` (`role:admin,operator,customer`). Tombol tidak hanya disembunyikan di Blade, tetapi request dicek ketat di server (403 Forbidden). |
| **Multi-Tenancy Isolation** | Customer hanya dapat mengakses data shipment miliknya sendiri (`customer_id === auth()->id()`). Scope query `forCustomer(...)` diterapkan otomatis pada level service. |

---

## 2. Bedah Layanan Bisnis (Service Layer)

### A. `ShipmentService` (`app/Services/ShipmentService.php`)
- **Tugas:** Menangani siklus hidup shipment, filtering multi-kriteria server-side (status, carrier, asal, tujuan, tanggal, is_delayed, search shipment_number / customer / carrier), sorting dinamis, paginasi, dan agregasi data dashboard/grafik.
- **Atomic Creation:** Membuat nomor shipment unik format `CT-YYYYMMDD-XXXXXX`, status awal otomatis `CREATED`, dan menyimpan relasi item manifest (`ShipmentItem`) dalam satu transaksi.

### B. `TrackingService` (`app/Services/TrackingService.php`)
- **Tugas:** Menangani penambahan milestone pelacakan (*append-only historical log*).
- **Aturan Integritas:**
  1. Data tracking lama **tidak pernah ditimpa / di-overwrite**.
  2. Memeriksa validitas transisi status (`ShipmentStatus::canTransitionTo()`). Jika status melompat tidak sesuai aturan (misal `CREATED` langsung `DELIVERED`), akan melempar `InvalidArgumentException`.
  3. Mengisi koordinat latitude & longitude otomatis dari master lokasi jika tidak diisi manual.
  4. Merekam timestamp `actual_departure` saat status `PICKED_UP`, dan `actual_arrival` saat `DELIVERED`.

### C. `EtaService` (`app/Services/EtaService.php`)
- **Tugas:** Menghitung keterlambatan secara deterministik dan mengklasifikasikan keparahan delay (*delay severity*).
- **Logika:**
  $$\Delta t = \text{estimated\_arrival} - \text{expected\_arrival}$$
  - Jika $\text{estimated\_arrival} \le \text{expected\_arrival}$: `is_delayed = false`, `delay_hours = null`, `delay_severity = null`.
  - Jika $\text{estimated\_arrival} > \text{expected\_arrival}$:
    - Hitung selisih dalam jam.
    - Klasifikasikan severity berdasarkan ambang batas (*threshold*) dari konfigurasi `config('logistics.delay_thresholds')` / cache:
      - $0 < \Delta t \le 6\text{ jam} \implies \text{LOW}$
      - $6 < \Delta t \le 24\text{ jam} \implies \text{MEDIUM}$
      - $\Delta t > 24\text{ jam} \implies \text{HIGH}$
- **Perhitungan Progres Transit:** Menghitung persentase perjalanan 0–95% berdasarkan perbandingan waktu berlalu terhadap total estimasi durasi, dan otomatis 100% saat `DELIVERED`.

### D. `ExceptionService` (`app/Services/ExceptionService.php`)
- **Tugas:** Mengelola anomali atau insiden kargo (Customs Hold, Weather Delay, Port Congestion, Damaged, Misrouted, Documentation Issue).
- **Siklus Status Insiden:** `OPEN` $\longrightarrow$ `INVESTIGATING` $\longrightarrow$ `RESOLVED`.
- Saat insiden berstatus `RESOLVED`, kolom `resolved_at` otomatis terisi timestamp sistem saat itu.

### E. `WeatherService` (`app/Services/WeatherService.php`)
- **Tugas:** Integrasi HTTP Client ke Open-Meteo REST API untuk membaca cuaca di koordinat pelabuhan tujuan.
- **Penanganan Error & Resilience:**
  - `Http::timeout(5)`: Timeout 5 detik mencegah web hang jika koneksi lambat.
  - `try/catch` fallback: Jika API eksternal down/offline, mengembalikan `null` dengan log warning tanpa merusak (*crash*) tampilan halaman.
  - `Cache::remember(..., 1800)`: Hasil cuaca disimpan di cache selama 30 menit untuk menghemat kuota jaringan dan mempercepat rendering halaman.
  - **Disclaimer Edukatif:** Cuaca hanya disajikan sebagai konteks operasional, **bukan** sebagai klaim bukti otomatis penyebab keterlambatan.

### F. `AuditService` (`app/Services/AuditService.php`)
- **Tugas:** Merekam buku besar audit yang tidak dapat diubah (*immutable audit ledger*) untuk setiap aksi mutasi penting (created, updated, status_changed, deleted), menyimpan snapshot `old_values` dan `new_values` dalam format JSON, beserta user ID dan IP Address.

---

## 3. Pertanyaan Kunci Wawancara & Kunci Jawaban

### Pertanyaan 1: "Mengapa tidak menaruh query dan logika status langsung di Controller?"
> **Jawaban:** "Agar mematuhi prinsip Single Responsibility Principle (SRP) dan arsitektur Thin Controller. Controller hanya bertugas mengatur request dan response HTTP. Logika validasi transisi status, perhitungan delay, dan persistensi multi-tabel berada di Service Layer (`ShipmentService`, `TrackingService`, `EtaService`). Keuntungannya:
> 1. Logika bisnis dapat digunakan kembali (*reusable*) di Web Controller, REST API Controller, maupun Artisan CLI command tanpa menduplikasi kode.
> 2. Sangat mudah diuji (*unit testing*) tanpa harus melakukan mock HTTP request yang kompleks."

### Pertanyaan 2: "Bagaimana sistem Anda mencegah Customer A melihat shipment milik Customer B?"
> **Jawaban:** "Isolasi data dijamin di dua lapis (Defense in Depth):
> 1. **Lapis Policy (`ShipmentPolicy@view`):** Memeriksa jika user adalah Customer, maka ID user harus sama dengan `shipment.customer_id`. Jika tidak sama, Laravel langsung melempar HTTP 403 Forbidden baik pada request web maupun REST API.
> 2. **Lapis Query Service (`ShipmentService@list`):** Query database secara otomatis menambahkan filter `->where('customer_id', $user->id)` jika requester memiliki role `customer`. Sehingga shipment milik orang lain bahkan tidak muncul di daftar tabel."

### Pertanyaan 3: "Bagaimana cara sistem memvalidasi transisi status kargo agar tidak melompat sembarangan?"
> **Jawaban:** "Saya menggunakan PHP 8 Backed Enum `ShipmentStatus` yang memiliki method `canTransitionTo(ShipmentStatus $next)`. Matriks transisi yang diizinkan didefinisikan secara deklaratif di `config/logistics.php`:
> - `CREATED` hanya boleh ke `BOOKED`
> - `BOOKED` hanya boleh ke `PICKED_UP`
> - `PICKED_UP` hanya boleh ke `IN_TRANSIT`
> - `IN_TRANSIT` hanya boleh ke `DELIVERED`
> - `DELIVERED` adalah terminal state (tidak boleh berubah lagi).
> Jika ada request transisi ilegal (misal dari `CREATED` langsung `DELIVERED` atau mundur ke belakang), `TrackingService` dan `ShipmentService` langsung menolak dan melempar `InvalidArgumentException` yang ditangkap sebagai response error validasi (HTTP 422 di API / flash error di Web)."

### Pertanyaan 4: "Bagaimana delay dihitung dan diklasifikasikan?"
> **Jawaban:** "Kalkulasi dilakukan secara deterministik oleh `EtaService::recalculateDelay()`. Sistem membandingkan `estimated_arrival` dengan `expected_arrival`. Jika estimasi tiba lebih lambat dari jadwal awal, selisih jam dihitung. Tingkat keparahan (LOW, MEDIUM, HIGH) diklasifikasikan berdasarkan threshold di `config/logistics.php` (default: 0-6 jam LOW, >6-24 jam MEDIUM, >24 jam HIGH). Administrator juga dapat mengubah ambang batas ini secara dinamis melalui menu Admin *Logistics Rules* tanpa mengubah kode sumber."

### Pertanyaan 5: "Bagaimana penanganan jika Open-Meteo Weather API mati atau timeout?"
> **Jawaban:** "Saya menerapkan strategi fail-safe di `WeatherService.php`:
> 1. Request dibatasi dengan `Http::timeout(5)`.
> 2. Seluruh pemanggilan dibungkus dalam blok `try/catch (\Exception $e)`.
> 3. Jika gagal, error dicatat ke logger (`Log::warning`), dan fungsi mengembalikan `null`.
> 4. Di Blade view `shipments.show`, kartu cuaca memiliki pengecekan `@if($weather)`. Jika null, kartu menampilkan status 'Weather data temporarily unavailable' tanpa mengganggu rendering peta maupun timeline pengiriman."

### Pertanyaan 6: "Bagaimana otentikasi REST API dibangun?"
> **Jawaban:** "REST API dibangun menggunakan **Laravel Sanctum**. Endpoint `/api/login` memvalidasi kredensial dan menerbitkan plain-text bearer token yang disimpan di tabel `personal_access_tokens`. Setiap request berikutnya ke `/api/shipments`, `/api/shipments/{id}/tracking`, dsb. menyertakan header `Authorization: Bearer <token>`. Seluruh Policy authorization tetap berlaku di API, sehingga Customer tetap dibatasi hanya dapat mengakses resource miliknya sendiri."

---

## 4. Akun Demo untuk Skenario Pengujian

1. **Administrator:** `admin@cargotrace.com` (Password: `password`)
   - Dapat melihat seluruh shipment, metrik dashboard global, mengelola carriers & locations, menginspeksi buku besar audit, dan mengubah threshold delay.
2. **Logistics Operator:** `operator@cargotrace.com` (Password: `password`)
   - Dapat membuat shipment baru, menambah tracking milestone, dan mencatat/menyelesaikan insiden exception.
3. **Customer 1 (Acme Global Imports):** `customer@cargotrace.com` (Password: `password`)
   - Memiliki shipment Transpacific & European (On-time, Delayed Weather, Delayed Customs, dan Delivered).
4. **Customer 2 (Nordic Pacific Trading):** `customer2@cargotrace.com` (Password: `password`)
   - Digunakan untuk membuktikan bahwa Customer 1 tidak dapat mengakses shipment Customer 2 (HTTP 403 Forbidden).
