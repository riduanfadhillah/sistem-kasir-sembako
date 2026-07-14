<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Sembako');
        
        // Proteksi Halaman Admin
        if (!$this->session->userdata('admin_logged')) {
            $this->session->set_flashdata('error', 'Akses ditolak! Silakan login sebagai administrator terlebih dahulu.');
            redirect('auth/login');
        }

        // Buat folder uploads jika belum ada
        if (!is_dir('./uploads/')) {
            mkdir('./uploads/', 0777, TRUE);
        }
    }

    public function index() {
        $data['title'] = 'Aplikasi Kasir | Toko Sembako';
        $this->load->view('admin/landing', $data);
    }

    // Helper: Ambil data stok menipis untuk ditampilkan di header semua halaman
    private function _get_stok_menipis() {
        return $this->M_Sembako->get_produk_stok_menipis(10);
    }

    public function dashboard() {
        $data['title'] = 'Dashboard Admin | Toko Sembako';
        $data['stats'] = $this->M_Sembako->get_dashboard_statistics();
        $data['orders'] = $this->M_Sembako->get_all_orders(); // Dapatkan order terbaru
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    // ==========================================
    // MODULE: POINT OF SALE (POS)
    // ==========================================
    public function pos() {
        $data['title'] = 'Sistem POS Kasir | Toko Sembako';
        // Ambil semua produk untuk pencarian barcode
        $data['products'] = $this->M_Sembako->get_all_produk();
        // Ambil pelanggan untuk opsi hutang
        $data['pelanggan'] = $this->M_Sembako->get_all_pelanggan();
        
        $data['hide_sidebar'] = true; // Penanda untuk menyembunyikan sidebar
        
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/pos', $data);
        $this->load->view('admin/layout/footer');
    }

    public function process_pos() {
        $cart_data_json = $this->input->post('cart_data');
        $metode_pembayaran = $this->input->post('metode_pembayaran', TRUE);
        $id_pelanggan_input = $this->input->post('id_pelanggan');
        $total_belanja = $this->input->post('total_belanja');
        $uang_bayar = $this->input->post('uang_bayar');

        if (empty($cart_data_json)) {
            $this->session->set_flashdata('error', 'Keranjang belanja kosong!');
            redirect('admin/pos');
        }

        $cart_items = json_decode($cart_data_json, TRUE);
        
        if (empty($cart_items) || !is_array($cart_items)) {
            $this->session->set_flashdata('error', 'Format keranjang tidak valid!');
            redirect('admin/pos');
        }

        // Tentukan ID pelanggan
        // Jika Tunai / QRIS dan tidak memilih pelanggan (0), set ke pelanggan Umum
        if ($id_pelanggan_input == 0 && $metode_pembayaran !== 'Hutang') {
            $id_pelanggan = $this->M_Sembako->get_or_create_pelanggan_umum();
        } else {
            $id_pelanggan = $id_pelanggan_input;
        }

        // Validasi uang bayar jika bukan hutang
        if ($metode_pembayaran !== 'Hutang' && $uang_bayar < $total_belanja) {
            $this->session->set_flashdata('error', 'Uang pembayaran kurang!');
            redirect('admin/pos');
        }

        $id_pesanan = $this->M_Sembako->create_pos_transaction($id_pelanggan, $cart_items, $total_belanja, $uang_bayar, $metode_pembayaran);

        if ($id_pesanan) {
            if ($metode_pembayaran === 'QRIS') {
                $this->config->load('midtrans', TRUE);
                $mid_config = $this->config->item('midtrans');
                $config = array(
                    'server_key'    => $mid_config['server_key'],
                    'is_production' => $mid_config['is_production']
                );
                $this->load->library('Midtrans_lib', $config);
                $transaction_details = array(
                    'order_id' => 'POS-' . $id_pesanan . '-' . time(),
                    'gross_amount' => $total_belanja,
                );

                $midtrans_items = array();
                foreach ($cart_items as $item) {
                    $midtrans_items[] = array(
                        'id' => $item['id'],
                        'price' => $item['harga'],
                        'quantity' => $item['qty'],
                        'name' => substr($item['nama'], 0, 50)
                    );
                }

                $customer_details = array(
                    'first_name' => 'Pelanggan POS',
                    'phone' => '-'
                );

                $snap_token = $this->midtrans_lib->get_snap_token($transaction_details, $midtrans_items, $customer_details);
                
                if ($snap_token) {
                    $this->session->set_flashdata('snap_token', $snap_token);
                    redirect('admin/qris_payment/' . $id_pesanan);
                    return;
                } else {
                    $this->session->set_flashdata('error', 'Gagal membuat QRIS Token. Periksa konfigurasi Midtrans.');
                    redirect('admin/pos');
                    return;
                }
            }

            $kembalian = ($metode_pembayaran === 'Hutang' || $metode_pembayaran === 'QRIS') ? 0 : ($uang_bayar - $total_belanja);
            // Simpan data struk di session flash untuk mencetak
            $this->session->set_flashdata('print_receipt', $id_pesanan);
            $this->session->set_flashdata('uang_bayar', $uang_bayar);
            $this->session->set_flashdata('kembalian', $kembalian);
            
            $msg = 'Transaksi Berhasil disimpan! <br>Total: Rp ' . number_format($total_belanja, 0, ',', '.');
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses transaksi (mungkin error API Midtrans). Silakan coba lagi.');
        }

        redirect('admin/pos');
    }

    public function qris_payment($id_pesanan) {
        $snap_token = $this->session->flashdata('snap_token');
        if (!$snap_token) {
            $this->session->set_flashdata('error', 'Sesi pembayaran QRIS tidak valid.');
            redirect('admin/pos');
        }

        // Simpan lagi supaya tidak hilang jika refresh
        $this->session->set_flashdata('snap_token', $snap_token);

        $data['title']         = 'Pembayaran QRIS | Sembakoo';
        $data['snap_token']    = $snap_token;
        $this->config->load('midtrans', TRUE);
        $mid_config = $this->config->item('midtrans');
        $data['client_key']    = $mid_config['client_key'];
        $data['is_production'] = $mid_config['is_production'];
        $data['id_pesanan']    = $id_pesanan;

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/qris_payment', $data);
        $this->load->view('admin/layout/footer');
    }

    public function qris_success($id_pesanan) {
        // Callback saat popup midtrans sukses
        $order = $this->M_Sembako->get_order_by_id($id_pesanan);
        if($order) {
            // Update pesanan ke lunas
            $this->M_Sembako->update_order_status($id_pesanan, 'Selesai', 'Lunas');
            
            // Catat di laporan keuangan jika belum ada
            $check_laporan = $this->db->get_where('laporan', ['id_pesanan' => $id_pesanan])->num_rows();
            if ($check_laporan == 0) {
                $this->db->insert('laporan', array(
                    'id_pesanan'     => $id_pesanan,
                    'jenis_laporan'  => 'penjualan',
                    'total_nominal'  => $order['total_harga'],
                    'keterangan'     => 'Transaksi POS (QRIS Midtrans) #' . $id_pesanan . ' - A/n: ' . $order['nama_pelanggan']
                ));
            }

            $this->session->set_flashdata('print_receipt', $id_pesanan);
            $this->session->set_flashdata('uang_bayar', $order['total_harga']);
            $this->session->set_flashdata('kembalian', 0);
            
            $this->session->set_flashdata('success', 'Pembayaran QRIS Berhasil!');
        }
        redirect('admin/pos');
    }

    // AJAX endpoint: Proses POS QRIS dan kembalikan snap_token sebagai JSON
    public function process_pos_qris() {
        header('Content-Type: application/json');

        $cart_data_json    = $this->input->post('cart_data');
        $metode_pembayaran = 'QRIS';
        $id_pelanggan_input = $this->input->post('id_pelanggan');
        $total_belanja     = $this->input->post('total_belanja');
        $uang_bayar        = $total_belanja; // QRIS = bayar penuh

        if (empty($cart_data_json)) {
            echo json_encode(['success' => false, 'message' => 'Keranjang kosong!']);
            return;
        }

        $cart_items = json_decode($cart_data_json, TRUE);

        if ($id_pelanggan_input == 0) {
            $id_pelanggan = $this->M_Sembako->get_or_create_pelanggan_umum();
        } else {
            $id_pelanggan = $id_pelanggan_input;
        }

        $id_pesanan = $this->M_Sembako->create_pos_transaction($id_pelanggan, $cart_items, $total_belanja, $uang_bayar, $metode_pembayaran);

        if (!$id_pesanan) {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan transaksi.']);
            return;
        }

        $this->config->load('midtrans', TRUE);
        $mid_config = $this->config->item('midtrans');
        $config = array(
            'server_key'    => $mid_config['server_key'],
            'is_production' => $mid_config['is_production']
        );
        $this->load->library('Midtrans_lib', $config);

        $transaction_details = array(
            'order_id'     => 'POS-' . $id_pesanan . '-' . time(),
            'gross_amount' => (int) $total_belanja,
        );

        $midtrans_items = array();
        foreach ($cart_items as $item) {
            $midtrans_items[] = array(
                'id'       => $item['id'],
                'price'    => (int) $item['harga'],
                'quantity' => (int) $item['qty'],
                'name'     => substr($item['nama'], 0, 50)
            );
        }

        $customer_details = array('first_name' => 'Pelanggan POS', 'phone' => '-');

        $snap_token = $this->midtrans_lib->get_snap_token($transaction_details, $midtrans_items, $customer_details);

        if ($snap_token) {
            echo json_encode(['success' => true, 'snap_token' => $snap_token, 'id_pesanan' => $id_pesanan]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mendapatkan token dari Midtrans.']);
        }
    }

    // Redirect setelah QRIS sukses (dipanggil dari JS di halaman POS)
    public function qris_success_ajax($id_pesanan) {
        $order = $this->M_Sembako->get_order_by_id($id_pesanan);
        if ($order) {
            $this->M_Sembako->update_order_status($id_pesanan, 'Selesai', 'Lunas');

            $check_laporan = $this->db->get_where('laporan', ['id_pesanan' => $id_pesanan])->num_rows();
            if ($check_laporan == 0) {
                $this->db->insert('laporan', array(
                    'id_pesanan'    => $id_pesanan,
                    'jenis_laporan' => 'penjualan',
                    'total_nominal' => $order['total_harga'],
                    'keterangan'    => 'Transaksi POS (QRIS Midtrans) #' . $id_pesanan . ' - A/n: ' . $order['nama_pelanggan']
                ));
            }

            $this->session->set_flashdata('print_receipt', $id_pesanan);
            $this->session->set_flashdata('uang_bayar', $order['total_harga']);
            $this->session->set_flashdata('kembalian', 0);
            $this->session->set_flashdata('success', '✅ Pembayaran QRIS Berhasil!');
        }
        redirect('admin/pos');
    }

    public function cetak_struk($id_pesanan) {
        $data['order'] = $this->M_Sembako->get_order_by_id($id_pesanan);
        if (!$data['order']) {
            show_404();
        }
        $data['details'] = $this->M_Sembako->get_order_details($id_pesanan);
        $data['pembayaran'] = $this->db->get_where('pembayaran', array('id_pesanan' => $id_pesanan))->row_array();
        
        // Cek jika metode hutang
        if ($data['order']['metode_pembayaran'] === 'Hutang') {
            $data['hutang'] = $this->db->get_where('hutang', array('id_pesanan' => $id_pesanan))->row_array();
        }

        $this->load->view('admin/struk_pos', $data);
    }

    public function add_pelanggan_ajax() {
        // Terima data JSON dari frontend
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, TRUE);

        $nama_pelanggan = trim($data['nama_pelanggan'] ?? '');
        $no_hp          = trim($data['no_hp'] ?? '-');
        $alamat         = trim($data['alamat'] ?? '-');

        if (empty($nama_pelanggan)) {
            echo json_encode(array('success' => false, 'message' => 'Nama pelanggan tidak boleh kosong.'));
            return;
        }

        // Buat username unik dari nama + timestamp
        $username = strtolower(preg_replace('/[^a-z0-9]/i', '', $nama_pelanggan)) . '_' . time();

        $insert_data = array(
            'nama_pelanggan' => $nama_pelanggan,
            'username'       => $username,
            'password'       => md5('kasbon123'),
            'email'          => $username . '@pelanggan.local',
            'no_hp'          => $no_hp,
            'alamat'         => $alamat
        );

        // Insert langsung tanpa lewat register_pelanggan (menghindari double-hash)
        if ($this->db->insert('pelanggan', $insert_data)) {
            $new_id = $this->db->insert_id();
            echo json_encode(array('success' => true, 'id' => $new_id, 'nama' => $nama_pelanggan));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Gagal menyimpan ke database.'));
        }
    }

    public function add_kategori_ajax() {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, TRUE);
        $nama_kategori = trim($data['nama_kategori'] ?? '');
        
        if (empty($nama_kategori)) {
            echo json_encode(['success' => false, 'message' => 'Nama kategori tidak boleh kosong.']);
            return;
        }

        if ($this->M_Sembako->insert_kategori(['nama_kategori' => $nama_kategori])) {
            $new_id = $this->db->insert_id();
            echo json_encode(['success' => true, 'id' => $new_id, 'nama' => $nama_kategori]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan kategori.']);
        }
    }

    public function add_agen_ajax() {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, TRUE);
        $nama_agen = trim($data['nama_agen'] ?? '');
        
        if (empty($nama_agen)) {
            echo json_encode(['success' => false, 'message' => 'Nama agen tidak boleh kosong.']);
            return;
        }

        if ($this->db->insert('agen_master', ['nama_agen' => $nama_agen])) {
            $new_id = $this->db->insert_id();
            echo json_encode(['success' => true, 'id' => $new_id, 'nama' => $nama_agen]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan agen.']);
        }
    }

    // ==========================================
    // MODULE: KATEGORI
    // ==========================================
    public function categories() {
        $data['title'] = 'Kelola Kategori | Dashboard Admin';
        $data['categories'] = $this->M_Sembako->get_all_kategori();

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['stok_menipis'] = $this->_get_stok_menipis();
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/categories', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $kat_data = array('nama_kategori' => $this->input->post('nama_kategori', TRUE));
            if ($this->M_Sembako->insert_kategori($kat_data)) {
                $this->session->set_flashdata('success', 'Kategori baru berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan kategori!');
            }
            redirect('admin/categories');
        }
    }

    public function edit_category($id) {
        $data['title'] = 'Edit Kategori | Dashboard Admin';
        $data['cat'] = $this->M_Sembako->get_kategori_by_id($id);
        
        if (!$data['cat']) {
            redirect('admin/categories');
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['stok_menipis'] = $this->_get_stok_menipis();
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/edit_category', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $kat_data = array('nama_kategori' => $this->input->post('nama_kategori', TRUE));
            if ($this->M_Sembako->update_kategori($id, $kat_data)) {
                $this->session->set_flashdata('success', 'Kategori berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui kategori!');
            }
            redirect('admin/categories');
        }
    }

    public function delete_category($id) {
        if ($this->M_Sembako->delete_kategori($id)) {
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus kategori! Kategori ini masih digunakan oleh beberapa produk aktif.');
        }
        redirect('admin/categories');
    }

    // ==========================================
    // MODULE: PRODUK
    // ==========================================
    public function products() {
        $data['title'] = 'Kelola Produk | Dashboard Admin';
        $data['products'] = $this->M_Sembako->get_all_produk();
        $data['categories'] = $this->M_Sembako->get_all_kategori();
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/products', $data);
        $this->load->view('admin/layout/footer');
    }

    public function add_product() {
        $data['title'] = 'Tambah Produk Baru | Dashboard Admin';
        $data['categories'] = $this->M_Sembako->get_all_kategori();
        $data['agens'] = $this->M_Sembako->get_all_agen_master();

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['stok_menipis'] = $this->_get_stok_menipis();
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/add_product', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $prod_data = array(
                'nama_produk' => $this->input->post('nama_produk', TRUE),
                'barcode'     => $this->input->post('barcode', TRUE),
                'id_kategori' => $this->input->post('id_kategori'),
                'id_agen'     => $this->input->post('id_agen'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok'),
                'satuan'      => $this->input->post('satuan', TRUE),
                'deskripsi'   => $this->input->post('deskripsi', TRUE)
            );

            // Upload gambar jika ada
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size']      = 2048; // 2MB
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    $upload_data = $this->upload->data();
                    $prod_data['gambar'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupload gambar: ' . $this->upload->display_errors());
                    redirect('admin/add_product');
                }
            }

            if ($this->M_Sembako->insert_produk($prod_data)) {
                $this->session->set_flashdata('success', 'Produk baru berhasil ditambahkan!');
                redirect('admin/products');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan produk baru!');
                redirect('admin/add_product');
            }
        }
    }

    public function edit_product($id) {
        $data['title'] = 'Edit Produk | Dashboard Admin';
        $data['product'] = $this->M_Sembako->get_produk_by_id($id);
        $data['categories'] = $this->M_Sembako->get_all_kategori();
        $data['agens'] = $this->M_Sembako->get_all_agen_master();

        if (!$data['product']) {
            redirect('admin/products');
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('nama_produk', 'Nama Produk', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['stok_menipis'] = $this->_get_stok_menipis();
            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/edit_product', $data);
            $this->load->view('admin/layout/footer');
        } else {
            $prod_data = array(
                'nama_produk' => $this->input->post('nama_produk', TRUE),
                'barcode'     => $this->input->post('barcode', TRUE),
                'id_kategori' => $this->input->post('id_kategori'),
                'id_agen'     => $this->input->post('id_agen'),
                'harga'       => $this->input->post('harga'),
                'stok'        => $this->input->post('stok'),
                'satuan'      => $this->input->post('satuan', TRUE),
                'deskripsi'   => $this->input->post('deskripsi', TRUE)
            );

            // Upload gambar jika ada
            if (!empty($_FILES['gambar']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar')) {
                    // Hapus gambar lama jika ada
                    if (!empty($data['product']['gambar']) && file_exists('./uploads/' . $data['product']['gambar'])) {
                        unlink('./uploads/' . $data['product']['gambar']);
                    }

                    $upload_data = $this->upload->data();
                    $prod_data['gambar'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupload gambar: ' . $this->upload->display_errors());
                    redirect('admin/edit_product/' . $id);
                }
            }

            if ($this->M_Sembako->update_produk($id, $prod_data)) {
                $this->session->set_flashdata('success', 'Produk berhasil diperbarui!');
                redirect('admin/products');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan pembaruan produk!');
                redirect('admin/edit_product/' . $id);
            }
        }
    }

    public function delete_product($id) {
        $product = $this->M_Sembako->get_produk_by_id($id);
        if ($product) {
            // Hapus berkas gambar jika ada
            if (!empty($product['gambar']) && file_exists('./uploads/' . $product['gambar'])) {
                unlink('./uploads/' . $product['gambar']);
            }
            $this->M_Sembako->delete_produk($id);
            $this->session->set_flashdata('success', 'Produk berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Produk tidak ditemukan!');
        }
        redirect('admin/products');
    }



    // ==========================================
    // MODULE: BUKU HUTANG ADMIN
    // ==========================================
    public function debts() {
        $data['title'] = 'Buku Hutang Pelanggan | Dashboard Admin';
        $data['debts'] = $this->M_Sembako->get_all_debts();
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/debts', $data);
        $this->load->view('admin/layout/footer');
    }

    public function debt_detail($id_hutang) {
        $debt = $this->M_Sembako->get_debt_by_id($id_hutang);
        if (!$debt) {
            redirect('admin/debts');
        }

        $data['title'] = 'Detail Catatan Hutang | Dashboard Admin';
        $data['debt'] = $debt;
        $data['payments'] = $this->M_Sembako->get_debt_payments($id_hutang);
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/debt_detail', $data);
        $this->load->view('admin/layout/footer');
    }

    public function pay_debt($id_hutang) {
        $jumlah_bayar = $this->input->post('jumlah_bayar');
        $keterangan = $this->input->post('keterangan');

        if ($jumlah_bayar <= 0) {
            $this->session->set_flashdata('error', 'Nominal pembayaran tidak valid!');
            redirect('admin/debt_detail/' . $id_hutang);
        }

        if ($this->M_Sembako->pay_debt_cicilan($id_hutang, $jumlah_bayar, $keterangan)) {
            $this->session->set_flashdata('success', 'Pembayaran cicilan berhasil dicatat!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mencatat pembayaran cicilan.');
        }
        redirect('admin/debt_detail/' . $id_hutang);
    }

    // ==========================================
    // MODULE: LAPORAN KEUANGAN
    // ==========================================
    public function reports() {
        $data['title'] = 'Laporan Keuangan Penjualan | Dashboard Admin';
        $data['reports'] = $this->M_Sembako->get_sales_report();
        $data['stats'] = $this->M_Sembako->get_dashboard_statistics();
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/reports', $data);
        $this->load->view('admin/layout/footer');
    }

    // ==========================================
    // MODULE: AGEN BARANG
    // ==========================================
    public function agen_barang() {
        $data['title'] = 'Penerimaan Stok Sales | Dashboard Admin';
        $id_agen = $this->input->get('id_agen');
        
        $data['agens'] = $this->M_Sembako->get_all_agen_master();
        $data['selected_agen'] = $id_agen;
        $data['products'] = $this->M_Sembako->get_produk_by_agen($id_agen);
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/agen_barang', $data);
        $this->load->view('admin/layout/footer');
    }

    public function proses_agen() {
        $id_agen = $this->input->post('id_agen', TRUE);
        $nama_sales = $this->input->post('nama_sales', TRUE);
        $tanggal_kunjungan = $this->input->post('tanggal', TRUE);
        $stok_masuk = $this->input->post('stok_masuk'); // Array
        $total_pembayaran = $this->input->post('total_pembayaran'); // Opsional

        $nama_agen = 'Agen Umum';
        if ($id_agen) {
            $agen = $this->db->get_where('agen_master', ['id_agen'=>$id_agen])->row();
            if($agen) $nama_agen = $agen->nama_agen;
        }
        if (empty($tanggal_kunjungan)) {
            $tanggal_kunjungan = date('Y-m-d H:i:s');
        } else {
            // Append time if only date is selected
            if (strlen($tanggal_kunjungan) == 10) {
                $tanggal_kunjungan .= ' ' . date('H:i:s');
            }
        }

        $nota_gambar = NULL;

        // Upload gambar nota jika ada
        if (!empty($_FILES['nota']['name'])) {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
            $config['max_size']      = 5120; // 5MB
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('nota')) {
                $upload_data = $this->upload->data();
                $nota_gambar = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupload nota: ' . $this->upload->display_errors());
                redirect('admin/agen_barang');
                return;
            }
        }

        $data_detail = array();
        if (!empty($stok_masuk)) {
            foreach ($stok_masuk as $id_produk => $jumlah) {
                if ($jumlah > 0) {
                    $data_detail[] = array(
                        'id_produk' => $id_produk,
                        'jumlah_tambah' => $jumlah
                    );
                }
            }
        }

        if (empty($data_detail)) {
            $this->session->set_flashdata('error', 'Tidak ada stok produk yang ditambahkan.');
            // Jika terlanjur upload nota, hapus
            if ($nota_gambar && file_exists('./uploads/' . $nota_gambar)) {
                unlink('./uploads/' . $nota_gambar);
            }
            redirect('admin/agen_barang');
            return;
        }

        $data_transaksi = [
            'id_agen'     => empty($id_agen) ? null : $id_agen,
            'nama_agen'   => $nama_agen,
            'nama_sales'  => empty($nama_sales) ? '-' : $nama_sales,
            'tanggal'     => $tanggal_kunjungan,
            'nota_gambar' => $nota_gambar
        ];

        if ($this->M_Sembako->simpan_stok_agen($data_transaksi, $data_detail)) {
            // Jika ada pembayaran tunai ke agen, catat sebagai pengeluaran di laporan keuangan
            if (!empty($total_pembayaran) && $total_pembayaran > 0) {
                $this->db->insert('laporan', array(
                    'jenis_laporan' => 'pengeluaran',
                    'total_nominal' => $total_pembayaran,
                    'keterangan'    => 'Pembelian stok dari agen ' . $nama_agen . ' (Sales: ' . $nama_sales . ')',
                    'created_at'    => date('Y-m-d H:i:s')
                ));
            }

            $this->session->set_flashdata('success', 'Stok dari agen berhasil disimpan dan diupdate!');
            redirect('admin/riwayat_agen');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan data agen.');
            redirect('admin/agen_barang');
        }
    }

    public function riwayat_agen() {
        $data['title'] = 'Riwayat Kunjungan Sales | Dashboard Admin';
        $data['riwayat'] = $this->M_Sembako->get_riwayat_agen();
        $data['stok_menipis'] = $this->_get_stok_menipis();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/agen_riwayat', $data);
        $this->load->view('admin/layout/footer');
    }

    public function detail_agen($id) {
        $data['title'] = 'Detail Kunjungan Sales | Dashboard Admin';
        $data['detail'] = $this->M_Sembako->get_riwayat_agen_detail($id);

        // Jika request ajax (misal untuk modal), bisa render partial view atau JSON
        // Tapi kita akan buat sesederhana mungkin dengan halaman baru atau lewat JSON jika dipanggil dari modal.
        // Di sini kita return JSON agar bisa ditampilkan di modal SweetAlert/Bootstrap
        echo json_encode($data['detail']);
    }
}
