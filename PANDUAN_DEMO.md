# 🚀 Panduan Demonstrasi Aplikasi KerjaKu

Selamat datang di Panduan Demo KerjaKu! Dokumen ini dirancang untuk memandu Anda atau penguji dalam mendemokan seluruh fitur unggulan yang ada di aplikasi manajemen karyawan KerjaKu.

---

## 🔑 Kredensial Uji Coba (Demo Accounts)

Semua akun menggunakan kata sandi default: **`password`**

| Nama Pengguna | Peran (Role) | Alamat Email | Kegunaan Utama |
| :--- | :--- | :--- | :--- |
| **Ahmad HRD (Admin)** | `admin_hrd` | `admin@kerjaku.com` | Kelola master data, generate gaji, ekspor data, settings. |
| **Budi Manager IT** | `manager` | `manager@kerjaku.com` | Menyetujui/menolak cuti & lembur anggota tim IT, lihat kinerja. |
| **Candra Developer** | `karyawan` | `karyawan@kerjaku.com` | Absensi GPS/QR, ajukan cuti & lembur, lihat slip gaji, edit profil. |
| **Dharmawan Direktur** | `direktur` | `direktur@kerjaku.com` | Melihat statistik dasbor eksekutif, memantau log aktivitas. |

---

## 🎬 Skenario Alur Demo (Step-by-Step Demo Guide)

### Skenario 1: Portal Karyawan (Candra Developer - `karyawan`)
Tujuan: Menunjukkan pengalaman absensi harian, pengajuan izin, lembur, perubahan avatar profil, serta melihat histori gaji.

1. **Masuk Log (Login)**:
   - Masuk ke aplikasi menggunakan email `karyawan@kerjaku.com` dan password `password`.
   - *Catatan Uji Coba Alert*: Anda bisa menguji dengan memasukkan kata sandi yang salah (misal: `salah-password`). Sistem akan menampilkan **Card Alert Merah (Gagal Masuk)** di atas form login dalam bahasa Indonesia.
2. **Absensi Mandiri (GPS, Geofence & Selfie)**:
   - Di dasbor utama, perhatikan **peta interaktif** dan tombol **Check In**.
   - Sistem mendeteksi lokasi geografis secara real-time. Jika Anda berada di luar radius geofence (default 100 meter dari koordinat kantor), sistem akan menolak check-in.
   - Jika verifikasi lokasi sukses, **kamera webcam browser** akan aktif secara otomatis.
   - Posisikan wajah Anda di depan kamera (preview video cermin akan ditampilkan secara natural).
   - Klik **Ambil Foto & Check In** (atau **Check Out**) untuk memproses absensi beserta foto selfie Anda ke server.
3. **Kalender Kehadiran Bulanan (Visual Calendar Widget)**:
   - Di bagian bawah halaman dasbor, lihat **Kalender Kehadiran Bulanan**.
   - Setiap sel tanggal memiliki warna status instan: Hijau (Hadir), Kuning (Terlambat), Biru (Izin/Cuti), Merah (Mangkir/Alpha). Arahkan kursor (*hover*) untuk melihat detail tooltip.
4. **Manajemen Profil & Ganti Avatar**:
   - Klik menu **Profil** di sidebar/navigasi kanan atas.
   - Perhatikan layout grid premium: kartu identitas kepegawaian (hero card) di atas, form ubah data di kiri, dan data read-only kepegawaian di kanan.
   - Cobalah unggah foto profil (avatar) baru. Gunakan area unggah yang interaktif dengan drag/drop & live preview berbasis Alpine.js. Klik **Simpan** untuk menerapkan foto di sidebar, header, dan kartu profil.
5. **Pengajuan Lembur (Overtime Request)**:
   - Buka menu **Permohonan Lembur** -> Klik **+ Ajukan Lembur**.
   - Masukkan Tanggal: Hari Ini, Durasi: `3` Jam, Alasan: `"Perbaikan bug kritikal production"`. Klik **Simpan**.
6. **Pengajuan Cuti / Izin (Leave Request)**:
   - Buka menu **Permohonan Cuti & Izin** -> Klik **+ Ajukan Cuti / Izin**.
   - Pilih Jenis: `Cuti Tahunan` atau `Sakit`. Masukkan tanggal mulai & selesai, serta alasan. Klik **Simpan**.
7. **Riwayat Slip Gaji**:
   - Buka menu **Kelola Gaji / Payroll**. Slip gaji berstatus **Draft** tidak akan terlihat oleh karyawan.
   - Karyawan hanya bisa melihat slip gaji yang telah dikonfirmasi bayar (**Paid**). Klik **Cetak Slip Gaji** untuk memuat cetakan slip gaji premium ramah print.

---

### Skenario 2: Dasbor Manager (Budi Manager IT - `manager`)
Tujuan: Menyetujui/menolak pengajuan dari anggota departemen IT dan memantau penilaian kinerja staf.

1. **Masuk Log (Login)**:
   - Keluar dari akun karyawan, masuk sebagai `manager@kerjaku.com`.
2. **Pusat Kendali Persetujuan (Pending Approvals Hub)**:
   - Di halaman dasbor utama Manager, gulir ke bagian **Persetujuan Pending Anggota Tim**.
   - Anda akan melihat daftar pengajuan cuti dan lembur yang diajukan oleh *Candra Developer* (karena Candra adalah staf IT).
   - Pengajuan lembur milik Candra: klik tombol **Setujui** (Ikon Centang Emerald). Status langsung berubah.
   - Pengajuan cuti milik Candra: klik tombol **Tolak** (Ikon Silang Merah). Sistem akan menampilkan **Modal Penolakan Dinamis (Alpine.js)**. Masukkan alasan penolakan (misal: `"Kebutuhan rilis sistem mendesak"`), lalu kirimkan.
3. **Penilaian Kinerja (KPI Staf)**:
   - Buka menu **Penilaian Kinerja (KPI)**.
   - Manager dapat menilai kinerja anggota tim IT dengan mengklik **+ Beri Penilaian KPI**. Masukkan nilai dan evaluasi tertulis.
4. **Kirim Pengumuman Divisi**:
   - Klik menu **Kirim Pengumuman** di sidebar.
   - Ketik Judul: `"Pengingat Standup Meeting IT"`, Kategori: `"Info Utama (Info)"`, Target: `"Departemen Saya"` (otomatis terkunci pada departemen IT Anda).
   - Masukkan Isi Pesan: `"Halo rekan-rekan IT, diingatkan kembali untuk menghadiri standup meeting besok pagi pukul 09.00 WIB."` -> Klik **Kirim & Siarkan**.

---

### Skenario 3: Administrator Utama (Ahmad HRD - `admin_hrd`)
Tujuan: Mengelola master data, memproduksi payroll bulanan, memantau absensi QR, mengunduh rekap spreadsheet CSV, dan mengonfigurasi geofence sistem.

1. **Masuk Log (Login)**:
   - Masuk menggunakan email `admin@kerjaku.com`.
2. **Kelola Master Data (HR Operations)**:
   - Kunjungi menu **Departemen**, **Jabatan**, **Shift Kerja**, atau **Karyawan**.
   - Perhatikan bahwa tombol tambah data kini diletakkan secara rapi sejajar dengan pagination link di bagian bawah tabel demi estetika.
   - Tombol edit (kuning pastel + ikon pensil) dan hapus (merah pastel + ikon trash) diselaraskan secara konsisten.
3. **QR Code Attendance Generator**:
   - Buka menu **QR Code Absensi** di bawah menu navigasi admin.
   - Sistem akan memproduksi kode QR dinamis dengan token yang disegarkan secara otomatis setiap 30 detik untuk mencegah manipulasi lokasi check-in oleh karyawan nakal.
4. **Proses Payroll Massal (Bulk Payroll Generator)**:
   - Buka menu **Kelola Gaji / Payroll**.
   - Di kartu **Generate Payroll Bulanan**, pilih bulan berjalan (misal: `2026-06`) -> Klik **Generate Draft Gaji**.
   - Sistem akan mengkalkulasi otomatis:
     - Gaji Pokok + Tunjangan Jabatan Karyawan.
     - Penambahan jam lembur yang disetujui (dikalikan dengan tarif lembur per jam di sistem).
     - Pemotongan otomatis keterlambatan (Rp 50.000 / keterlambatan) & mangkir/alpha (Rp 100.000 / hari) berdasarkan record kehadiran.
   - Data payroll yang dihasilkan berstatus **Draft**.
5. **Konfirmasi Pembayaran Gaji (Pay Gaji)**:
   - Di tabel rekapitulasi gaji, cari baris karyawan yang ingin dibayar, klik tombol **Bayar** (Ikon Centang Emerald).
   - Status berubah menjadi **Paid**, mencatat riwayat ke log aktivitas audit, dan slip gaji kini resmi diterbitkan ke portal karyawan terkait.
6. **Visualisasi Absensi Selfie & Lightbox**:
   - Buka menu **Histori Kehadiran**.
   - Di dalam tabel kehadiran, Anda akan melihat kolom **Foto Selfie** yang menampilkan thumbnail lingkaran foto selfie karyawan (Border Hijau Emerald untuk Check In, Border Merah Rose untuk Check Out).
   - Klik salah satu thumbnail foto selfie untuk membuka pratinjau foto penuh di dalam modal lightbox interaktif.
7. **Ekspor Data ke Excel (CSV Stream Export)**:
   - Di halaman **Kelola Gaji / Payroll**, gunakan filter (misal: filter periode `2026-06` atau status `paid`).
   - Gulir ke bawah dan klik tombol **Ekspor CSV** di samping pagination link. Berkas CSV laporan gaji akan langsung terunduh secara instan dan ramah Microsoft Excel.
   - Hal yang sama juga bisa dilakukan di menu **Histori Kehadiran** (Ekspor Absensi) dan menu **Log Aktivitas** (Audit Trail).
8. **Pengaturan Sistem (System Settings)**:
   - Buka menu **Pengaturan** (Settings).
   - Admin dapat memperbarui **Radius Geofence Kantor** (dalam meter) serta **Tarif Uang Lembur Per Jam** secara dinamis yang akan langsung mempengaruhi mesin kalkulator absensi dan payroll.
9. **Kirim Pengumuman Perusahaan (Broadcast)**:
   - Klik menu **Kirim Pengumuman** di sidebar.
   - Ketik Judul: `"Kebijakan Cuti Bersama Perusahaan"`, Kategori: `"Sangat Penting (Urgent)"`, Target: `"Semua Karyawan Aktif"`.
   - Masukkan Isi Pesan: `"Diberitahukan kepada seluruh karyawan bahwa kantor akan diliburkan pada hari Jumat ini dalam rangka Cuti Bersama."` -> Klik **Kirim & Siarkan**.

---

### Skenario 4: Direktur Eksekutif (Dharmawan Direktur - `direktur`)
Tujuan: Melihat dasbor analisis tingkat tinggi dan memantau audit trail aktivitas sistem.

1. **Masuk Log (Login)**:
   - Masuk menggunakan email `direktur@kerjaku.com`.
2. **Executive Overview Dashboard**:
   - Direktur disajikan dengan visual ringkasan jumlah karyawan aktif, tingkat absensi rata-rata hari ini, dan permohonan yang perlu perhatian.
3. **Audit Trail (Log Aktivitas)**:
   - Buka menu **Log Aktivitas**.
   - Direktur dapat melihat setiap detail tindakan yang dilakukan di sistem (seperti siapa yang men-generate gaji, siapa yang mengekspor data absensi, alamat IP, dan user-agent pengakses).

---

## 🛠️ Langkah Menjalankan Aplikasi & Seeder (Reset Data Demo)

Jika Anda ingin mereset database ke kondisi awal demo agar data bersih kembali, jalankan perintah berikut di terminal Anda:

```bash
# Masuk ke container app dan jalankan migrasi segar + seeder data demo
docker exec -it kerjaku-app php artisan migrate:fresh --seed
```

Selamat Mendemonstrasikan KerjaKu! 🌟
