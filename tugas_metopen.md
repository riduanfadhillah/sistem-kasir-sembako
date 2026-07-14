# JUDUL PENELITIAN: PERANCANGAN SISTEM INFORMASI POINT OF SALE (POS) BERBASIS WEB PADA TOKO SEMBAKO

**Nama:** [ISI NAMA ANDA DISINI]  
**NIM:** [ISI NIM ANDA DISINI]

---

## BAB 1. PENDAHULUAN

### 1.1 Latar Belakang Masalah

Perkembangan teknologi informasi pada era digital saat ini telah membawa perubahan besar dalam berbagai aspek kehidupan manusia, tidak terkecuali dalam dunia usaha dan perdagangan skala UMKM. Salah satu bentuk penerapan teknologi informasi dalam dunia perdagangan adalah penggunaan sistem *Point of Sale* (POS) atau sistem kasir yang terkomputerisasi (Akbar et al., 2022). Sistem pencatatan yang efisien dan akurat menjadi fondasi utama dalam pengambilan keputusan bisnis yang tepat. Tanpa adanya sistem informasi yang memadai, pengelola usaha akan kesulitan dalam memantau perkembangan bisnisnya (Prayogi et al., 2022). Toko sembako memiliki frekuensi transaksi yang sangat tinggi dengan jenis barang yang beragam. Dengan volume transaksi yang besar tersebut, pengelolaan secara manual sudah tidak lagi relevan dan efisien untuk diterapkan di era modern ini (Herdiansyah et al., 2021).

Secara khusus, permasalahan yang ditemukan pada Toko Sembako yang menjadi objek penelitian ini adalah masih digunakannya sistem pencatatan transaksi secara manual menggunakan buku catatan dan kalkulator (Maulana et al., 2025). Hal ini sering menimbulkan masalah seperti hilangnya riwayat penjualan, ketidakakuratan perhitungan rekapitulasi pendapatan harian, serta sulitnya mengetahui sisa stok barang secara cepat. Pemilik toko seringkali kehabisan stok barang tertentu dan menghabiskan banyak waktu di akhir hari kerja hanya untuk mencocokkan uang kas dengan catatan penjualan (Suprianto et al., 2021).

Berdasarkan tinjauan penelitian sebelumnya, banyak pengembangan sistem kasir yang ditujukan untuk skala bisnis menengah ke atas atau memerlukan spesifikasi perangkat keras tertentu yang rumit. Sistem-sistem tersebut seringkali memiliki antarmuka yang terlalu kompleks bagi pengelola toko sembako (Prayogi et al., 2022). Oleh karena itu, diperlukan pendekatan perancangan sistem POS berbasis web yang lebih ringan, *user-friendly*, serta dirancang menggunakan metode pengembangan perangkat lunak yang terstruktur seperti metode *Waterfall*, agar sistem dapat memenuhi kebutuhan operasional toko dengan tepat (Herdiansyah et al., 2021; Maulana et al., 2025).

### 1.2 Rumusan Masalah

Berdasarkan latar belakang masalah di atas, maka dirumuskan permasalahan inti sebagai berikut:

1. Bagaimana merancang dan membangun Sistem Informasi *Point of Sale* (POS) berbasis web yang antarmukanya mudah digunakan oleh kasir pada Toko Sembako?
2. Bagaimana mengimplementasikan sistem manajemen stok barang yang terintegrasi langsung dengan proses transaksi penjualan agar ketersediaan barang terpantau secara *real-time*?
3. Bagaimana menerapkan metode *Waterfall* dalam perancangan perangkat lunak agar sistem dapat memproses transaksi dan laporan keuangan secara cepat dan akurat sesuai dengan kebutuhan operasional toko?

### 1.3 Batasan Masalah

Agar penelitian dan perancangan sistem ini lebih terarah dan tidak meluas, maka ditetapkan beberapa batasan masalah sebagai berikut:

1. **Ruang Lingkup Sistem:** Sistem Informasi *Point of Sale* (POS) yang dibangun merupakan aplikasi perangkat lunak berbasis Web yang dapat diakses melalui peramban (*browser*).
2. **Fungsionalitas Utama:** Lingkup fitur sistem difokuskan pada kegiatan esensial, yaitu pengelolaan master data (tambah/edit barang dan kategori), penanganan transaksi penjualan harian kasir, pemotongan stok secara otomatis (*auto-deduct*), serta pembuatan laporan penjualan sederhana dalam rentang waktu tertentu.
3. **Pengecualian Fitur Lanjutan:** Sistem ini dirancang untuk usaha skala kecil-menengah sehingga tidak mencakup modul akuntansi yang terperinci (seperti buku besar, jurnal umum, neraca keuangan), fitur *e-commerce* untuk pemesanan *online*, dan tidak terintegrasi langsung dengan *payment gateway* pihak ketiga maupun perangkat perbankan keras (mesin EDC) secara otomatis.
4. **Hak Akses Pengguna:** Sistem ditujukan untuk digunakan secara internal oleh pihak toko yang melibatkan hak akses (*Role*) standar seperti Admin Utama (pemilik toko) dan Kasir.
5. **Manajemen Inventaris:** Sistem difokuskan pada manajemen persediaan dasar (stok masuk dan stok keluar) pada satu lokasi toko dan tidak menangani perhitungan depresiasi aset barang atau multi-gudang (*multi-warehouse*).

### 1.4 Maksud dan Tujuan Penelitian

Berdasarkan identifikasi masalah dan kajian literatur di atas, kesimpulan penelitian sementara (hipotesis) yang dapat diambil adalah bahwa perancangan dan penerapan Sistem Informasi *Point of Sale* (POS) berbasis web diperkirakan dapat menjadi solusi yang tepat untuk menggantikan sistem pencatatan manual pada Toko Sembako. Penerapan sistem kasir terkomputerisasi ini diyakini mampu meningkatkan kecepatan layanan transaksi, menjamin tingkat akurasi rekapitulasi pendapatan harian, serta mempermudah pemantauan ketersediaan stok barang secara *real-time*.

Tujuan dari pelaksanaan penelitian ini adalah:

1. Menghasilkan rancang bangun Sistem Informasi *Point of Sale* (POS) berbasis web yang terstruktur dan responsif menggunakan metode *Waterfall*, guna memfasilitasi kelancaran proses bisnis Toko Sembako.
2. Membantu tahapan digitalisasi operasional toko ritel guna menggantikan sistem pencatatan manual (menggunakan kertas) yang dinilai lambat, rawan hilang, dan rentan terhadap kesalahan manusia (*human error*).
3. Menyediakan sistem pelaporan (rekapitulasi data) yang otomatis dan *real-time* untuk memudahkan pemilik usaha memantau arus kas masuk maupun keluar, serta mengetahui pergerakan jumlah stok barang di toko secara akurat.

### 1.5 Manfaat Penelitian

Manfaat yang diharapkan dari hasil penelitian ini dapat ditinjau dari tiga aspek, yaitu:

1. **Bagi Pihak Toko (Objek Penelitian):**
   * **Efisiensi Waktu dan Pelayanan:** Mempercepat proses pelayanan di meja kasir sehingga waktu tunggu pelanggan dapat diminimalkan.
   * **Akurasi Data Transaksi:** Meminimalisir kemungkinan terjadinya kesalahan perhitungan harga dan uang kembalian yang sering terjadi pada saat bertransaksi secara manual.
   * **Kemudahan Manajemen Persediaan:** Pemilik toko dapat dengan mudah mengetahui ketersediaan jumlah barang secara pasti tanpa harus menghitung fisik secara terus-menerus, melacak barang mana yang paling laku, dan mencegah terjadinya kekosongan barang secara mendadak.
   * **Keamanan Data Penjualan:** Data transaksi pendapatan harian akan tersimpan dengan rapi dan aman di dalam basis data (*database*), menghindari risiko kehilangan data akibat kerusakan pada buku pencatatan fisik.
2. **Bagi Peneliti:**
   * Menjadi wadah untuk mengimplementasikan secara langsung ilmu pengetahuan yang didapatkan di bangku perkuliahan—baik di bidang Rekayasa Perangkat Lunak, Desain Basis Data, maupun Antarmuka Pengguna—ke dalam studi kasus nyata di ranah UMKM.
   * Melatih daya pikir analitis dan sistematis untuk merancang solusi berbasis teknologi guna memecahkan sebuah permasalahan konvensional yang dihadapi oleh masyarakat sekitar.
3. **Bagi Pihak Akademik / Peneliti Selanjutnya:**
   * Hasil rancangan sistem ini diharapkan bisa menjadi sumbangsih pemikiran, bahan kajian literatur tambahan, atau dasar perbandingan bagi mahasiswa maupun peneliti selanjutnya yang ingin merancang dan mengembangkan Sistem Informasi ritel sejenis yang jauh lebih kompleks di masa mendatang.

---

## BAB 2. TINJAUAN PUSTAKA DAN LANDASAN TEORI

### 2.1 Tinjauan Pustaka

Beberapa penelitian terdahulu yang relevan meliputi penelitian tentang rancang bangun sistem informasi penjualan dan persediaan barang dagang pada toko atau agen. Penelitian-penelitian tersebut menunjukkan bahwa penggunaan sistem informasi berbasis web dapat meningkatkan akurasi data dan efisiensi operasional dibandingkan sistem manual. Kelemahan sistem terdahulu biasanya pada antarmuka yang terlalu kompleks untuk skala bisnis kecil (Prayogi et al., 2022) dan membutuhkan spesifikasi perangkat keras tertentu yang rumit. Oleh karena itu, penelitian ini berfokus pada pendekatan perancangan sistem POS berbasis web yang lebih ringan, *user-friendly*, serta dirancang menggunakan metode *Waterfall* untuk memenuhi kebutuhan operasional toko sembako dengan tepat (Herdiansyah et al., 2021; Maulana et al., 2025).

### 2.2 Landasan Teori

1. **Sistem Informasi:** Suatu sistem di dalam suatu organisasi yang mempertemukan kebutuhan pengolahan transaksi harian, mendukung operasi, bersifat manajerial dan kegiatan strategi dari suatu organisasi.
2. **Sistem Point of Sale (POS):** Sistem yang digunakan untuk memproses transaksi penjualan retail secara terkomputerisasi, menggantikan peran mesin kasir konvensional.
3. **Manajemen Persediaan:** Kegiatan mengelola stok barang agar selalu tersedia saat dibutuhkan namun tidak berlebihan sehingga menekan biaya penyimpanan.
4. **Metode Waterfall:** Model pengembangan perangkat lunak yang bersifat sekuensial dengan tahapan: analisis kebutuhan, desain sistem, implementasi, pengujian, dan pemeliharaan.
5. **Framework PHP dan MySQL:** Penggunaan bahasa pemrograman web PHP dengan kerangka kerja (seperti CodeIgniter) dan basis data relasional MySQL untuk membangun dan menyimpan data aplikasi secara terstruktur.

---

## BAB 3. METODE PENELITIAN

### 3.1 Alat

Alat yang digunakan dalam penelitian ini terdiri dari perangkat keras dan perangkat lunak. Berikut merupakan perangkat yang digunakan.

1. **Perangkat Keras**
   a. *Personal Computer* berupa laptop/komputer desktop untuk penelitian dan pengembangan sistem. Berikut merupakan spesifikasinya:
   * Sistem Operasi : Windows 10/11 64-bit
   * Processor : Intel Core i3 / AMD Ryzen 3 atau lebih tinggi
   * RAM : 8.00 GB
2. **Perangkat Lunak**
   a. Visual Studio Code digunakan sebagai *text editor* untuk penulisan kode program (PHP, HTML, CSS, JavaScript).
   b. XAMPP (Apache & MySQL) digunakan sebagai *local web server* dan pengelola basis data.
   c. Framework CodeIgniter 3 digunakan sebagai kerangka kerja pengembangan sistem.
   d. Web Browser (Google Chrome/Mozilla Firefox) digunakan untuk menjalankan dan menguji aplikasi.

### 3.2 Bahan

Bahan yang digunakan dalam penelitian ini berupa data primer dan sekunder yang didapatkan dari objek penelitian, yaitu Toko Sembako. Bahan tersebut meliputi:
1. Data master barang sembako (nama barang, kategori, harga beli, harga jual).
2. Data riwayat pencatatan transaksi manual harian.
3. Hasil observasi dan wawancara dengan pemilik toko terkait alur kerja kasir dan kendala persediaan.

### 3.3 Jalannya Penelitian

Penelitian ini menggunakan metode pengembangan perangkat lunak *Waterfall*, yang terdiri atas tahapan identifikasi masalah, studi literatur dan analisis kebutuhan, perancangan sistem, implementasi sistem, dan pengujian sistem. Alur penelitian ini ditunjukkan sebagai berikut:

1. **Analisis Kebutuhan (Identifikasi & Studi Literatur):** Tahap pengumpulan data melalui observasi dan wawancara di Toko Sembako untuk mengidentifikasi masalah pencatatan manual, dilanjutkan dengan menentukan spesifikasi kebutuhan fungsional dan non-fungsional sistem.
2. **Desain Sistem:** Tahap merancang arsitektur sistem, pemodelan proses (seperti *Use Case Diagram*, *Activity Diagram*), perancangan antarmuka (*user interface*), serta perancangan basis data (ERD) berdasarkan kebutuhan yang telah dianalisis.
3. **Implementasi (Pengkodean):** Tahap menerjemahkan desain ke dalam bentuk kode program (*coding*) menggunakan Framework CodeIgniter 3, PHP, dan MySQL untuk membangun sistem informasi POS berbasis web.
4. **Pengujian (Testing):** Tahap pengujian sistem yang telah dibangun (menggunakan *Black Box Testing* dan *User Acceptance Testing*) untuk memastikan seluruh fitur seperti transaksi penjualan, pemotongan stok otomatis, dan cetak laporan berjalan dengan baik tanpa *error* (*bug*).
5. **Evaluasi dan Pemeliharaan:** Tahap penilaian terhadap sistem apakah sudah sesuai dengan kebutuhan operasional toko, serta penarikan kesimpulan akhir penelitian.

---

## BAB 4. JADWAL PENELITIAN

### 4.1 Jadwal Kegiatan

Berikut ini adalah jadwal kegiatan berdasarkan alur yang sudah digambarkan sebelumnya.

**Tabel 1. Jadwal Kegiatan**

| No | Deskripsi Kegiatan | Bulan 1 | Bulan 2 | Bulan 3 | Bulan 4 | Bulan 5 | Bulan 6 |
|----|--------------------|:-------:|:-------:|:-------:|:-------:|:-------:|:-------:|
| 1  | Pengumpulan Data & Studi Literatur | ✔ | | | | | |
| 2  | Analisis Kebutuhan Sistem | ✔ | ✔ | | | | |
| 3  | Perancangan Sistem & Basis Data | | ✔ | ✔ | | | |
| 4  | Implementasi (Pengkodean Sistem) | | | ✔ | ✔ | ✔ | |
| 5  | Pengujian Sistem | | | | | ✔ | ✔ |
| 6  | Analisis Hasil Pengujian | | | | | | ✔ |
| 7  | Penulisan Laporan & Kesimpulan | | | | | | ✔ |

---

## BAB 5. REFERENSI / DAFTAR PUSTAKA

1. Herdiansyah, A. T., Pratama, A. A., Octavia, I., Sidiq, R. A., Saifudin, B. A., & Desyani, T. (2021). Perancangan Sistem Informasi Point of Sale Berbasis Website pada Toko Azam Grosir dengan Metode Waterfall. *Jurnal Informatika Universitas Pamulang*, Vol. 6, No. 2, pp. 388–394.
2. Suprianto, Fadlan, S. M., & Prayogi, D. (2021). Perancangan Aplikasi Point of Sale Berbasis Web pada Toko Project Salfa Tarakan. *Jurnal Sebatik*, Vol. 25, No. 2, pp. 624–631.
3. Prayogi, B. S., Fitri, I., & Nuraini, R. (2022). Aplikasi Point of Sale Berbasis Website pada Toko Sembako Tegar. *Jurnal JTIK (Jurnal Teknologi Informasi dan Komunikasi)*, Vol. 6, No. 2, pp. 192-200.
4. Maulana, R., Supriadi, F., & Junaedi, D. I. (2025). Perancangan Sistem Informasi Point of Sale Berbasis Website pada Toko Abel dengan Metode Waterfall. *Jurnal Informatika, Multimedia dan Teknik (JIMT)*, Vol. 1, No. 2, pp. 10-18.
5. Akbar, M. Z., Nur, M. A., Sabana, M. F., & Tanjung, T. (2022). Perancangan Aplikasi Kasir Berbasis Website Pada Toko Sembako Menggunakan Metode Waterfall. *OKTAL: Jurnal Ilmu Komputer dan Sains*, Vol. 1, No. 08, pp. 1274–1281.

