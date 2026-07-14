<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Sembako extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->create_tabel_agen();
        $this->auto_seed_if_empty();
    }

    /**
     * Otomatis mengisi data kategori dan produk contoh jika kosong
     */
    private function auto_seed_if_empty() {
        // 1. Cek & Seed Admin jika kosong
        $admin_count = $this->db->count_all('admin');
        if ($admin_count == 0) {
            $this->db->insert('admin', array(
                'nama_admin' => 'Admin Toko',
                'username'   => 'admin',
                'password'   => md5('admin123'),
                'email'      => 'admin@tokosembako.com',
                'no_hp'      => '081234567890'
            ));
        }

        // 2. Cek & Seed Kategori jika kosong
        $kategori_count = $this->db->count_all('kategori');
        if ($kategori_count == 0) {
            $categories = array(
                array('nama_kategori' => 'Bahan Pokok'),
                array('nama_kategori' => 'Minyak & Margarin'),
                array('nama_kategori' => 'Bumbu & Penyedap'),
                array('nama_kategori' => 'Mie & Makanan Instan'),
                array('nama_kategori' => 'Minuman'),
                array('nama_kategori' => 'Sabun & Kebersihan')
            );
            $this->db->insert_batch('kategori', $categories);
        }

        // 3. Cek & Seed Agen Master jika kosong
        $agen_count = $this->db->count_all('agen_master');
        if ($agen_count == 0) {
            $agen_data = array(
                array('nama_agen' => 'Indofood Sukses Makmur'),
                array('nama_agen' => 'Unilever Indonesia'),
                array('nama_agen' => 'Wings Group'),
                array('nama_agen' => 'GarudaFood'),
                array('nama_agen' => 'Mayora Indah'),
                array('nama_agen' => 'Nestle Indonesia'),
                array('nama_agen' => 'Orang Tua Group'),
                array('nama_agen' => 'Tiga Pilar Sejahtera'),
                array('nama_agen' => 'Sinar Mas Agro'),
                array('nama_agen' => 'Kino Indonesia')
            );
            $this->db->insert_batch('agen_master', $agen_data);
        }

        // 4. Cek & Seed Produk jika kosong
        $produk_count = $this->db->count_all('produk');
        if ($produk_count == 0) {
            // Ambil ID Kategori
            $kats = $this->db->get('kategori')->result_array();
            $kat_map = [];
            foreach ($kats as $k) { $kat_map[$k['nama_kategori']] = $k['id_kategori']; }

            // Ambil ID Agen
            $agens = $this->db->get('agen_master')->result_array();
            $agen_map = [];
            foreach ($agens as $a) { $agen_map[$a['nama_agen']] = $a['id_agen']; }

            $products = array();
            
            // Indofood
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Indomie Goreng Spesial', 'harga'=>3200, 'stok'=>200, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Mie instan favorit.'];
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Indomie Ayam Bawang', 'harga'=>3000, 'stok'=>150, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Mie instan kuah sedap.'];
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Indomie Kari Ayam', 'harga'=>3100, 'stok'=>120, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Mie instan rasa kari.'];
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Kecap Manis Indofood 520ml', 'harga'=>18500, 'stok'=>40, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Kecap manis mantap.'];
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Saus Sambal Indofood 340ml', 'harga'=>15000, 'stok'=>60, 'satuan'=>'Botol', 'gambar'=>'', 'deskripsi'=>'Saus sambal pedas.'];
            $products[] = ['id_kategori'=>$kat_map['Bahan Pokok'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Tepung Terigu Segitiga Biru 1kg', 'harga'=>13500, 'stok'=>100, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Tepung terigu serbaguna.'];
            $products[] = ['id_kategori'=>$kat_map['Bahan Pokok'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Tepung Terigu Cakra Kembar 1kg', 'harga'=>14500, 'stok'=>50, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Tepung protein tinggi.'];

            // Unilever
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Kecap Manis Bango 520ml', 'harga'=>22000, 'stok'=>80, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Kecap Bango asli.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Teh Celup Sariwangi 25s', 'harga'=>7000, 'stok'=>120, 'satuan'=>'Kotak', 'gambar'=>'', 'deskripsi'=>'Teh celup asli.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Rinso Anti Noda 800g', 'harga'=>25000, 'stok'=>90, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Deterjen bubuk rinso.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Sunlight Jeruk Nipis 780ml', 'harga'=>16000, 'stok'=>150, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Sabun cuci piring.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Pepsodent Pencegah Gigi Berlubang 190g', 'harga'=>12500, 'stok'=>85, 'satuan'=>'Tube', 'gambar'=>'', 'deskripsi'=>'Pasta gigi pepsodent.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Lifebuoy Sabun Cair Merah 450ml', 'harga'=>28000, 'stok'=>40, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Sabun mandi cair.'];
            $products[] = ['id_kategori'=>$kat_map['Minyak & Margarin'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Blue Band Serbaguna 200g', 'harga'=>10000, 'stok'=>110, 'satuan'=>'Sachet', 'gambar'=>'', 'deskripsi'=>'Margarin serbaguna.'];

            // Wings
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'Daia Bunga Deterjen 850g', 'harga'=>18500, 'stok'=>200, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Deterjen bubuk wangi.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'SoKlin Liquid Sachet Renceng', 'harga'=>10000, 'stok'=>50, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Deterjen cair sachet.'];
            $products[] = ['id_kategori'=>$kat_map['Sabun & Kebersihan'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'Mama Lemon 780ml', 'harga'=>15000, 'stok'=>130, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Sabun cuci piring lemon.'];
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'Mie Sedaap Goreng', 'harga'=>3000, 'stok'=>300, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Mie Sedaap goreng nikmat.'];
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'Mie Sedaap Soto', 'harga'=>2900, 'stok'=>250, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Mie Sedaap rasa soto.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Wings Group'], 'nama_produk'=>'Ale-Ale Jeruk Cup', 'harga'=>1500, 'stok'=>400, 'satuan'=>'Cup', 'gambar'=>'', 'deskripsi'=>'Minuman cup rasa jeruk.'];

            // Mayora
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Mayora Indah'], 'nama_produk'=>'Kopi Torabika Susu Renceng', 'harga'=>13000, 'stok'=>60, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Kopi susu instan.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Mayora Indah'], 'nama_produk'=>'Energen Coklat Renceng', 'harga'=>18000, 'stok'=>80, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Sereal instan coklat.'];
            $products[] = ['id_kategori'=>$kat_map['Mie & Makanan Instan'], 'id_agen'=>$agen_map['Mayora Indah'], 'nama_produk'=>'Super Bubur Ayam', 'harga'=>4500, 'stok'=>70, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Bubur instan sedap.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Mayora Indah'], 'nama_produk'=>'Le Minerale 600ml', 'harga'=>3500, 'stok'=>240, 'satuan'=>'Botol', 'gambar'=>'', 'deskripsi'=>'Air mineral murni.'];

            // Nestle
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Nestle Indonesia'], 'nama_produk'=>'Milo 3in1 Sachet Renceng', 'harga'=>22000, 'stok'=>50, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Susu milo sachet.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Nestle Indonesia'], 'nama_produk'=>'Dancow Fortigro 400g', 'harga'=>45000, 'stok'=>35, 'satuan'=>'Box', 'gambar'=>'', 'deskripsi'=>'Susu bubuk anak.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['Nestle Indonesia'], 'nama_produk'=>'Nescafe Classic 50g', 'harga'=>16000, 'stok'=>45, 'satuan'=>'Botol', 'gambar'=>'', 'deskripsi'=>'Kopi instan murni.'];

            // Sinar Mas (Minyak)
            $products[] = ['id_kategori'=>$kat_map['Minyak & Margarin'], 'id_agen'=>$agen_map['Sinar Mas Agro'], 'nama_produk'=>'Minyak Goreng Filma 2L', 'harga'=>38000, 'stok'=>60, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Minyak goreng premium.'];
            $products[] = ['id_kategori'=>$kat_map['Minyak & Margarin'], 'id_agen'=>$agen_map['Sinar Mas Agro'], 'nama_produk'=>'Minyak Goreng Kunci Mas 2L', 'harga'=>36000, 'stok'=>50, 'satuan'=>'Pouch', 'gambar'=>'', 'deskripsi'=>'Minyak goreng berkualitas.'];

            // GarudaFood
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['GarudaFood'], 'nama_produk'=>'Okky Jelly Drink', 'harga'=>1500, 'stok'=>150, 'satuan'=>'Cup', 'gambar'=>'', 'deskripsi'=>'Minuman jelly segar.'];
            $products[] = ['id_kategori'=>$kat_map['Minuman'], 'id_agen'=>$agen_map['GarudaFood'], 'nama_produk'=>'Kacang Garuda Rosta', 'harga'=>9000, 'stok'=>70, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Kacang oven renyah.'];
            
            // Bahan Pokok Umum (No specific large agent, assign randomly or to Orang Tua / Tiga Pilar)
            $products[] = ['id_kategori'=>$kat_map['Bahan Pokok'], 'id_agen'=>$agen_map['Tiga Pilar Sejahtera'], 'nama_produk'=>'Beras Rojo Lele 5kg', 'harga'=>70000, 'stok'=>40, 'satuan'=>'Karung', 'gambar'=>'', 'deskripsi'=>'Beras pulen keluarga.'];
            $products[] = ['id_kategori'=>$kat_map['Bahan Pokok'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Gula Pasir Gulaku 1kg', 'harga'=>17500, 'stok'=>150, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Gula tebu asli.'];
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Royco Sapi Renceng', 'harga'=>5500, 'stok'=>200, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Penyedap rasa sapi.'];
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Indofood Sukses Makmur'], 'nama_produk'=>'Masako Ayam Renceng', 'harga'=>5000, 'stok'=>250, 'satuan'=>'Renceng', 'gambar'=>'', 'deskripsi'=>'Penyedap rasa ayam.'];
            $products[] = ['id_kategori'=>$kat_map['Bumbu & Penyedap'], 'id_agen'=>$agen_map['Unilever Indonesia'], 'nama_produk'=>'Sasa MSG 250g', 'harga'=>6000, 'stok'=>80, 'satuan'=>'Pcs', 'gambar'=>'', 'deskripsi'=>'Monosodium glutamat.'];
            
            $this->db->insert_batch('produk', $products);
        }
    }

    // ==========================================
    // MODULE: KATEGORI
    // ==========================================
    public function get_all_kategori() {
        return $this->db->get('kategori')->result_array();
    }

    public function get_kategori_by_id($id) {
        return $this->db->get_where('kategori', array('id_kategori' => $id))->row_array();
    }

    public function insert_kategori($data) {
        return $this->db->insert('kategori', $data);
    }

    public function update_kategori($id, $data) {
        $this->db->where('id_kategori', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete_kategori($id) {
        // Pastikan tidak ada produk yang menggunakan kategori ini sebelum didelete
        // atau pindahkan produk ke kategori default. Kita hapus produk terkait / cegah hapus.
        $prod_count = $this->db->get_where('produk', array('id_kategori' => $id))->num_rows();
        if ($prod_count > 0) {
            return FALSE; // Ada produk aktif
        }
        $this->db->where('id_kategori', $id);
        return $this->db->delete('kategori');
    }

    // ==========================================
    // MODULE: PRODUK
    // ==========================================
    public function get_all_produk() {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_produk_by_category($id_kategori) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('produk.id_kategori', $id_kategori);
        $this->db->order_by('produk.id_produk', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_produk_by_id($id) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('produk.id_produk', $id);
        return $this->db->get()->row_array();
    }

    public function search_produk($keyword) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->like('produk.nama_produk', $keyword);
        $this->db->or_like('produk.deskripsi', $keyword);
        $this->db->or_like('kategori.nama_kategori', $keyword);
        return $this->db->get()->result_array();
    }

    public function insert_produk($data) {
        return $this->db->insert('produk', $data);
    }

    public function update_produk($id, $data) {
        $this->db->where('id_produk', $id);
        return $this->db->update('produk', $data);
    }

    public function delete_produk($id) {
        $this->db->where('id_produk', $id);
        return $this->db->delete('produk');
    }

    // ==========================================
    // MODULE: AUTENTIKASI & CUSTOMER
    // ==========================================
    public function login_admin($username, $password) {
        $admin = $this->db->get_where('admin', array('username' => $username))->row_array();
        // Password disimpan dalam bentuk MD5, jadi bandingkan langsung dengan nilai yang sudah di‑hash
        if ($admin && md5($password) === $admin['password']) {
            return $admin;
        }
        return FALSE;
    }

    public function login_pelanggan($username, $password) {
        $pelanggan = $this->db->get_where('pelanggan', array('username' => $username))->row_array();
        // Password disimpan dalam bentuk MD5, jadi bandingkan langsung dengan nilai yang sudah di‑hash
        if ($pelanggan && md5($password) === $pelanggan['password']) {
            return $pelanggan;
        }
        return FALSE;
    }

    public function register_pelanggan($data) {
        if (!isset($data['password']) || strpos($data['password'], md5('')) === FALSE) {
            // Hash jika belum di-hash
            if (strlen($data['password']) !== 32) {
                $data['password'] = md5($data['password']);
            }
        }
        if ($this->db->insert('pelanggan', $data)) {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    public function get_all_pelanggan() {
        return $this->db->get('pelanggan')->result_array();
    }

    public function get_pelanggan_by_id($id) {
        return $this->db->get_where('pelanggan', array('id_pelanggan' => $id))->row_array();
    }

    public function check_username_exists($username) {
        $q = $this->db->get_where('pelanggan', array('username' => $username));
        return $q->num_rows() > 0;
    }

    public function check_email_exists($email) {
        $q = $this->db->get_where('pelanggan', array('email' => $email));
        return $q->num_rows() > 0;
    }

    // ==========================================
    // MODULE: TRANSAKSI & PESANAN (E-COMMERCE)
    // ==========================================
    public function create_order($id_pelanggan, $cart_items, $metode_pembayaran, $alamat) {
        $this->db->trans_start();

        // 1. Hitung total harga
        $total_harga = 0;
        foreach ($cart_items as $item) {
            $total_harga += $item['price'] * $item['qty'];
        }

        // 2. Insert ke pesanan
        $status_pesanan = 'Menunggu';
        $status_pembayaran = ($metode_pembayaran == 'tunai') ? 'Belum Dibayar' : 'Hutang'; 
        // Jika hutang, status pembayaran disesuaikan

        $order_data = array(
            'id_pelanggan'      => $id_pelanggan,
            'total_harga'       => $total_harga,
            'metode_pembayaran' => $metode_pembayaran,
            'status_pesanan'    => $status_pesanan,
            'status_pembayaran' => $status_pembayaran
        );

        $this->db->insert('pesanan', $order_data);
        $id_pesanan = $this->db->insert_id();

        // 3. Insert ke detail_pesanan & kurangi stok produk
        foreach ($cart_items as $item) {
            $detail_data = array(
                'id_pesanan' => $id_pesanan,
                'id_produk'  => $item['id'],
                'jumlah'     => $item['qty'],
                'subtotal'   => $item['price'] * $item['qty']
            );
            $this->db->insert('detail_pesanan', $detail_data);

            // Kurangi stok
            $this->db->set('stok', 'stok - ' . (int)$item['qty'], FALSE);
            $this->db->where('id_produk', $item['id']);
            $this->db->update('produk');
        }

        // 4. Jika Metode Pembayaran HUTANG, masukkan ke tabel hutang
        if ($metode_pembayaran == 'hutang') {
            $debt_data = array(
                'id_pelanggan' => $id_pelanggan,
                'id_pesanan'   => $id_pesanan,
                'jumlah_hutang'=> $total_harga,
                'sisa_hutang'  => $total_harga,
                'status_hutang'=> 'belum lunas'
            );
            $this->db->insert('hutang', $debt_data);
        }

        // Tambah log ke laporan (Jika pembayaran tunai, langsung terhitung pendapatan)
        // Kita juga bisa melakukan insert manual ke tabel laporan.
        // Mari kita insert log laporan:
        $laporan_data = array(
            'id_pesanan'     => $id_pesanan,
            'jenis_laporan'  => 'penjualan',
            'total_nominal'  => $total_harga,
            'keterangan'     => 'Transaksi Pemesanan #' . $id_pesanan . ' (' . strtoupper($metode_pembayaran) . ')'
        );
        $this->db->insert('laporan', $laporan_data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }

        return $id_pesanan;
    }

    public function get_or_create_pelanggan_umum() {
        $pelanggan = $this->db->get_where('pelanggan', array('username' => 'umum'))->row_array();
        if ($pelanggan) {
            return $pelanggan['id_pelanggan'];
        } else {
            // Create default customer
            $this->db->insert('pelanggan', array(
                'nama_pelanggan' => 'Pelanggan Umum',
                'username'       => 'umum',
                'password'       => md5('umum123'),
                'email'          => 'umum@tokosembako.com',
                'no_hp'          => '-',
                'alamat'         => '-'
            ));
            return $this->db->insert_id();
        }
    }

    public function create_pos_transaction($id_pelanggan, $cart_items, $total_harga, $uang_bayar, $metode_pembayaran) {
        $this->db->trans_start();

        // Ambil nama pelanggan untuk log
        $pelanggan = $this->get_pelanggan_by_id($id_pelanggan);
        $nama_display = $pelanggan ? $pelanggan['nama_pelanggan'] : 'Umum (Kasir)';

        // Tentukan status berdasarkan metode pembayaran
        if ($metode_pembayaran === 'Hutang') {
            $status_pesanan = 'Selesai';
            $status_pembayaran = 'Belum Dibayar';
        } else if ($metode_pembayaran === 'QRIS') {
            $status_pesanan = 'Pending';
            $status_pembayaran = 'Pending';
        } else {
            $status_pesanan = 'Selesai';
            $status_pembayaran = 'Lunas';
        }

        // 1. Insert ke tabel pesanan
        $order_data = array(
            'id_pelanggan'      => $id_pelanggan,
            'total_harga'       => $total_harga,
            'metode_pembayaran' => $metode_pembayaran,
            'status_pesanan'    => $status_pesanan,
            'status_pembayaran' => $status_pembayaran
        );
        $this->db->insert('pesanan', $order_data);
        $id_pesanan = $this->db->insert_id();

        // 2. Insert detail_pesanan & potong stok
        foreach ($cart_items as $item) {
            $detail_data = array(
                'id_pesanan' => $id_pesanan,
                'id_produk'  => $item['id'],
                'jumlah'     => $item['qty'],
                'subtotal'   => $item['harga'] * $item['qty']
            );
            $this->db->insert('detail_pesanan', $detail_data);

            // Kurangi stok
            $this->db->set('stok', 'stok - ' . (int)$item['qty'], FALSE);
            $this->db->where('id_produk', $item['id']);
            $this->db->update('produk');
        }

        // 3. Handle Hutang vs Tunai/QRIS
        if ($metode_pembayaran === 'Hutang') {
            $debt_data = array(
                'id_pelanggan' => $id_pelanggan,
                'id_pesanan'   => $id_pesanan,
                'jumlah_hutang'=> $total_harga,
                'sisa_hutang'  => $total_harga,
                'status_hutang'=> 'belum lunas'
            );
            $this->db->insert('hutang', $debt_data);
        } else if ($metode_pembayaran === 'QRIS') {
            // Catat di tabel pembayaran sebagai pending
            $this->db->insert('pembayaran', array(
                'id_pesanan'      => $id_pesanan,
                'jumlah_bayar'    => $uang_bayar,
                'metode_pembayaran'=> $metode_pembayaran . ' (POS)',
                'status_pembayaran'=> 'pending'
            ));
            // Jangan catat ke tabel laporan sampai benar-benar sukses (di qris_success_ajax)
        } else {
            // Catat di tabel pembayaran
            $this->db->insert('pembayaran', array(
                'id_pesanan'      => $id_pesanan,
                'jumlah_bayar'    => $uang_bayar,
                'metode_pembayaran'=> $metode_pembayaran . ' (POS)',
                'status_pembayaran'=> 'sukses'
            ));

            // Catat di laporan keuangan
            $this->db->insert('laporan', array(
                'id_pesanan'     => $id_pesanan,
                'jenis_laporan'  => 'penjualan',
                'total_nominal'  => $total_harga,
                'keterangan'     => 'Transaksi POS (' . $metode_pembayaran . ') #' . $id_pesanan . ' - A/n: ' . $nama_display
            ));
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        }

        return $id_pesanan;
    }

    public function get_orders_by_pelanggan($id_pelanggan) {
        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->order_by('id_pesanan', 'DESC');
        return $this->db->get('pesanan')->result_array();
    }

    public function get_all_orders() {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.no_hp');
        $this->db->from('pesanan');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan', 'left');
        $this->db->order_by('pesanan.id_pesanan', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_order_by_id($id_pesanan) {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.no_hp, pelanggan.alamat');
        $this->db->from('pesanan');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan', 'left');
        $this->db->where('pesanan.id_pesanan', $id_pesanan);
        return $this->db->get()->row_array();
    }

    public function get_order_details($id_pesanan) {
        $this->db->select('detail_pesanan.*, produk.nama_produk, produk.satuan, produk.harga');
        $this->db->from('detail_pesanan');
        $this->db->join('produk', 'produk.id_produk = detail_pesanan.id_produk', 'left');
        $this->db->where('detail_pesanan.id_pesanan', $id_pesanan);
        return $this->db->get()->result_array();
    }

    public function update_order_status($id_pesanan, $status_pesanan, $status_pembayaran = NULL) {
        $data = array('status_pesanan' => $status_pesanan);
        if ($status_pembayaran !== NULL) {
            $data['status_pembayaran'] = $status_pembayaran;

            // Jika status pembayaran diubah jadi Lunas untuk tunai, catat di pembayaran
            if ($status_pembayaran == 'Lunas') {
                // Cek apakah data pembayaran sudah ada
                $check_payment = $this->db->get_where('pembayaran', array('id_pesanan' => $id_pesanan));
                if ($check_payment->num_rows() == 0) {
                    $order = $this->get_order_by_id($id_pesanan);
                    $this->db->insert('pembayaran', array(
                        'id_pesanan'      => $id_pesanan,
                        'jumlah_bayar'    => $order['total_harga'],
                        'metode_pembayaran'=> $order['metode_pembayaran'],
                        'status_pembayaran'=> 'sukses'
                    ));
                } else {
                    // Update status pembayaran jadi sukses jika sebelumnya pending
                    $this->db->where('id_pesanan', $id_pesanan);
                    $this->db->update('pembayaran', array('status_pembayaran' => 'sukses'));
                }
            }
        }
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->update('pesanan', $data);
    }

    // ==========================================
    // MODULE: BUKU HUTANG
    // ==========================================
    public function get_debts_by_pelanggan($id_pelanggan) {
        $this->db->select('hutang.*, pesanan.tanggal_pesanan, pesanan.total_harga');
        $this->db->from('hutang');
        $this->db->join('pesanan', 'pesanan.id_pesanan = hutang.id_pesanan', 'left');
        $this->db->where('hutang.id_pelanggan', $id_pelanggan);
        $this->db->order_by('hutang.id_hutang', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_all_debts() {
        $this->db->select('hutang.*, pelanggan.nama_pelanggan, pelanggan.no_hp, pesanan.tanggal_pesanan');
        $this->db->from('hutang');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = hutang.id_pelanggan', 'left');
        $this->db->join('pesanan', 'pesanan.id_pesanan = hutang.id_pesanan', 'left');
        $this->db->order_by('hutang.sisa_hutang', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_debt_by_id($id_hutang) {
        $this->db->select('hutang.*, pelanggan.nama_pelanggan, pelanggan.no_hp, pesanan.total_harga, pesanan.tanggal_pesanan');
        $this->db->from('hutang');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = hutang.id_pelanggan', 'left');
        $this->db->join('pesanan', 'pesanan.id_pesanan = hutang.id_pesanan', 'left');
        $this->db->where('hutang.id_hutang', $id_hutang);
        return $this->db->get()->row_array();
    }

    public function pay_debt_cicilan($id_hutang, $jumlah_bayar, $keterangan = '') {
        $this->db->trans_start();

        $debt = $this->get_debt_by_id($id_hutang);
        if (!$debt) return FALSE;

        // Hitung sisa hutang baru
        $sisa_baru = $debt['sisa_hutang'] - $jumlah_bayar;
        if ($sisa_baru < 0) $sisa_baru = 0;

        $status_baru = ($sisa_baru <= 0) ? 'lunas' : 'belum lunas';

        // 1. Update tabel hutang
        $this->db->where('id_hutang', $id_hutang);
        $this->db->update('hutang', array(
            'sisa_hutang'   => $sisa_baru,
            'status_hutang' => $status_baru
        ));

        // 2. Insert ke pembayaran_hutang (log cicilan)
        $this->db->insert('pembayaran_hutang', array(
            'id_hutang'    => $id_hutang,
            'jumlah_bayar' => $jumlah_bayar,
            'tanggal_bayar'=> date('Y-m-d H:i:s')
        ));

        // 3. Catat di tabel pembayaran umum jika lunas, atau catat sebagai pembayaran sebagian
        $this->db->insert('pembayaran', array(
            'id_pesanan'       => $debt['id_pesanan'],
            'jumlah_bayar'     => $jumlah_bayar,
            'metode_pembayaran'=> 'cicilan hutang',
            'status_pembayaran'=> 'sukses'
        ));

        // 4. Jika lunas, update status_pembayaran di pesanan jadi Lunas
        if ($status_baru == 'lunas') {
            $this->db->where('id_pesanan', $debt['id_pesanan']);
            $this->db->update('pesanan', array('status_pembayaran' => 'Lunas'));
        } else {
            $this->db->where('id_pesanan', $debt['id_pesanan']);
            $this->db->update('pesanan', array('status_pembayaran' => 'Dibayar Sebagian'));
        }

        // 5. Catat ke tabel laporan keuangan sebagai pendapatan
        $this->db->insert('laporan', array(
            'id_pesanan'     => $debt['id_pesanan'],
            'jenis_laporan'  => 'pendapatan',
            'total_nominal'  => $jumlah_bayar,
            'keterangan'     => 'Cicilan Hutang Pelanggan ' . $debt['nama_pelanggan'] . ' (' . $keterangan . ')'
        ));

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_debt_payments($id_hutang) {
        $this->db->where('id_hutang', $id_hutang);
        $this->db->order_by('id_pembayaran_hutang', 'DESC');
        return $this->db->get('pembayaran_hutang')->result_array();
    }

    // ==========================================
    // MODULE: STATISTIK & LAPORAN
    // ==========================================
    public function get_dashboard_statistics() {
        $stats = array();
        
        // 1. Total Penjualan (Pesanan Selesai / Semua Pesanan)
        $this->db->select_sum('total_harga');
        $this->db->where('status_pembayaran !=', 'Pending');
        $stats['total_omset'] = $this->db->get('pesanan')->row()->total_harga ?? 0;

        // 2. Total Hutang Aktif
        $this->db->select_sum('sisa_hutang');
        $this->db->where('status_hutang', 'belum lunas');
        $stats['total_hutang_aktif'] = $this->db->get('hutang')->row()->sisa_hutang ?? 0;

        // 3. Jumlah Pelanggan
        $stats['jumlah_pelanggan'] = $this->db->count_all('pelanggan');

        // 4. Jumlah Produk
        $stats['jumlah_produk'] = $this->db->count_all('produk');

        // 5. Jumlah Pesanan Menunggu
        $this->db->where('status_pesanan', 'Menunggu');
        $stats['pesanan_menunggu'] = $this->db->get('pesanan')->num_rows();

        // 6. Total Transaksi (Kecuali Pending)
        $this->db->where('status_pembayaran !=', 'Pending');
        $stats['total_transaksi'] = $this->db->count_all_results('pesanan');

        // CHART: Penjualan Perbulan (Tahun Ini)
        $tahun_ini = date('Y');
        $query_bulan = $this->db->query("SELECT MONTH(tanggal_pesanan) as bulan, SUM(total_harga) as total 
            FROM pesanan 
            WHERE YEAR(tanggal_pesanan) = ? AND status_pembayaran = 'Lunas' 
            GROUP BY MONTH(tanggal_pesanan)", [$tahun_ini]);
        $penjualan_bulan = array_fill(1, 12, 0);
        foreach($query_bulan->result() as $row) {
            $penjualan_bulan[$row->bulan] = $row->total;
        }
        $stats['chart_bulan'] = array_values($penjualan_bulan);

        // CHART: Penjualan Pertahun (5 tahun terakhir)
        $query_tahun = $this->db->query("SELECT YEAR(tanggal_pesanan) as tahun, SUM(total_harga) as total 
            FROM pesanan 
            WHERE status_pembayaran = 'Lunas' 
            GROUP BY YEAR(tanggal_pesanan) 
            ORDER BY tahun DESC LIMIT 5");
        $stats['chart_tahun'] = $query_tahun->result_array();

        // TOP 5 Barang Terlaris
        $query_top = $this->db->query("SELECT p.nama_produk, SUM(dp.jumlah) as total_qty, SUM(dp.subtotal) as total_sales, p.harga
            FROM detail_pesanan dp
            JOIN produk p ON p.id_produk = dp.id_produk
            JOIN pesanan ps ON ps.id_pesanan = dp.id_pesanan
            WHERE ps.status_pembayaran = 'Lunas'
            GROUP BY p.id_produk
            ORDER BY total_qty DESC LIMIT 5");
        $stats['top_produk'] = $query_top->result_array();

        // Kategori Terlaris (Pie Chart)
        $query_kategori = $this->db->query("SELECT k.nama_kategori, SUM(dp.subtotal) as total_sales
            FROM detail_pesanan dp
            JOIN produk p ON p.id_produk = dp.id_produk
            JOIN kategori k ON k.id_kategori = p.id_kategori
            JOIN pesanan ps ON ps.id_pesanan = dp.id_pesanan
            WHERE ps.status_pembayaran = 'Lunas'
            GROUP BY k.id_kategori
            ORDER BY total_sales DESC");
        $stats['kategori_terlaris'] = $query_kategori->result_array();

        return $stats;
    }

    public function get_sales_report() {
        $this->db->select('laporan.*, pesanan.tanggal_pesanan');
        $this->db->from('laporan');
        $this->db->join('pesanan', 'pesanan.id_pesanan = laporan.id_pesanan', 'left');
        $this->db->order_by('laporan.id_laporan', 'DESC');
        return $this->db->get()->result_array();
    }

    // ==========================================
    // MODULE: AGEN BARANG
    // ==========================================
    private function create_tabel_agen() {
        // Buat tabel agen_master jika belum ada
        if (!$this->db->table_exists('agen_master')) {
            $this->load->dbforge();
            $fields = array(
                'id_agen' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'nama_agen' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100'
                )
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id_agen', TRUE);
            $this->dbforge->create_table('agen_master');
        }

        // Tambahkan kolom id_agen ke tabel produk jika belum ada
        if (!$this->db->field_exists('id_agen', 'produk')) {
            $this->load->dbforge();
            $fields = array(
                'id_agen' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => TRUE,
                    'after' => 'id_kategori'
                )
            );
            $this->dbforge->add_column('produk', $fields);
        }

        // Buat tabel agen_transaksi jika belum ada
        if (!$this->db->table_exists('agen_transaksi')) {
            $this->load->dbforge();
            $fields = array(
                'id_agen_trx' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'tanggal' => array(
                    'type' => 'DATETIME'
                ),
                'id_agen' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'null' => TRUE
                ),
                'nama_agen' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '100',
                    'null' => TRUE
                ),
                'nota_gambar' => array(
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => TRUE
                )
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id_agen_trx', TRUE);
            $this->dbforge->create_table('agen_transaksi');
        }

        // Buat tabel agen_transaksi_detail jika belum ada
        if (!$this->db->table_exists('agen_transaksi_detail')) {
            $this->load->dbforge();
            $fields = array(
                'id_detail' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'id_agen_trx' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE
                ),
                'id_produk' => array(
                    'type' => 'INT',
                    'constraint' => 11
                ),
                'jumlah_tambah' => array(
                    'type' => 'INT',
                    'constraint' => 11
                )
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id_detail', TRUE);
            $this->dbforge->create_table('agen_transaksi_detail');
        }
    }

    public function simpan_stok_agen($data_transaksi, $data_detail) {
        $this->db->trans_start();

        // 1. Simpan transaksi utama
        $this->db->insert('agen_transaksi', $data_transaksi);
        $id_agen_trx = $this->db->insert_id();

        // 2. Simpan detail dan update stok produk
        foreach ($data_detail as $item) {
            $item['id_agen_trx'] = $id_agen_trx;
            $this->db->insert('agen_transaksi_detail', $item);

            // Update stok
            $this->db->set('stok', 'stok + ' . (int)$item['jumlah_tambah'], FALSE);
            $this->db->where('id_produk', $item['id_produk']);
            $this->db->update('produk');
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_riwayat_agen() {
        $this->db->order_by('id_agen_trx', 'DESC');
        return $this->db->get('agen_transaksi')->result_array();
    }

    public function get_riwayat_agen_detail($id_agen_trx) {
        $this->db->select('agen_transaksi_detail.*, produk.nama_produk');
        $this->db->from('agen_transaksi_detail');
        $this->db->join('produk', 'produk.id_produk = agen_transaksi_detail.id_produk', 'left');
        $this->db->where('agen_transaksi_detail.id_agen_trx', $id_agen_trx);
        return $this->db->get()->result_array();
    }

    public function get_all_agen_master() {
        return $this->db->get('agen_master')->result_array();
    }

    public function get_produk_by_agen($id_agen = null) {
        $this->db->select('produk.*, kategori.nama_kategori, agen_master.nama_agen');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->join('agen_master', 'agen_master.id_agen = produk.id_agen', 'left');
        
        if ($id_agen) {
            $this->db->where('produk.id_agen', $id_agen);
        }
        
        $this->db->order_by('produk.nama_produk', 'ASC');
        return $this->db->get()->result_array();
    }

    // ==========================================
    // MODULE: STOK MENIPIS
    // ==========================================
    public function get_produk_stok_menipis($batas = 10) {
        $this->db->select('produk.id_produk, produk.nama_produk, produk.stok, produk.satuan, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->where('produk.stok <=', $batas);
        $this->db->order_by('produk.stok', 'ASC');
        return $this->db->get()->result_array();
    }
}
