<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * TransaksiController
 * UAS PWL 4406 - Pengembangan Capstone Project: Checkout & Perhitungan Tambahan
 *
 * Mengelola proses keranjang belanja dan checkout dengan fitur:
 * - PPN 12%
 * - Biaya admin berjenjang
 * - Kupon promo (HEMAT20, HEMAT30, MEMBER25)
 */
class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;

    public function __construct()
    {
        helper(['number', 'form', 'transaksi']);
        $this->cart             = service('cart');
        $this->transactionModel = new TransactionModel();
    }

    /**
     * Halaman keranjang belanja
     */
    public function index()
    {
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
        ];

        return view('v_keranjang', $data);
    }

    /**
     * Tambah produk ke keranjang
     */
    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto')
            ]
        ]);

        return $this->response->setJSON([
            'success'     => true,
            'message'     => $this->request->getPost('nama') . ' berhasil ditambahkan ke keranjang!',
            'total_items' => $this->cart->totalItems(),
            csrf_token()  => csrf_hash(), // token baru untuk request berikutnya
        ]);
    }

    /**
     * Update quantity item di keranjang
     */
    public function cart_edit()
    {
        $i = 1;
        foreach ($this->cart->contents() as $item) {
            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty
            ]);
        }

        session()->setFlashdata(
            'success',
            'Keranjang berhasil diperbarui'
        );

        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Hapus satu item dari keranjang
     */
    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );

        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Kosongkan seluruh keranjang
     */
    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Keranjang berhasil dikosongkan'
        );

        return redirect()->to(base_url('keranjang'));
    }

    /**
     * Halaman Checkout
     * GET: Menampilkan form checkout dengan preview perhitungan
     */
    public function checkout()
    {
        // Cek apakah keranjang kosong
        if ($this->cart->totalItems() == 0) {
            session()->setFlashdata('error', 'Keranjang belanja Anda kosong!');
            return redirect()->to(base_url('keranjang'));
        }

        $total_harga = $this->cart->total();

        // Hitung komponen biaya default (tanpa kupon)
        $ppn         = hitung_ppn($total_harga);
        $biaya_admin = hitung_biaya_admin($total_harga);
        $diskon_kupon = 0;
        $grand_total = hitung_grand_total($total_harga, $diskon_kupon, $ppn, $biaya_admin, 0);

        $data = [
            'title'        => 'Checkout - Toko Online',
            'items'        => $this->cart->contents(),
            'total_harga'  => $total_harga,
            'ppn'          => $ppn,
            'biaya_admin'  => $biaya_admin,
            'diskon_kupon' => $diskon_kupon,
            'grand_total'  => $grand_total,
            'kupon_code'   => '',
            'kupon_pesan'  => '',
        ];

        return view('v_checkout', $data);
    }

    /**
     * Preview perhitungan kupon (AJAX)
     * POST: Menghitung ulang biaya berdasarkan kode kupon yang dimasukkan
     */
    public function hitung_kupon()
    {
        $kupon_code  = $this->request->getPost('kupon_code') ?? '';
        $total_harga = $this->cart->total();

        $diskon_kupon = hitung_diskon_kupon($total_harga, $kupon_code);
        $ppn          = hitung_ppn($total_harga);
        $biaya_admin  = hitung_biaya_admin($total_harga);
        $ongkir       = (float) ($this->request->getPost('ongkir') ?? 0);
        $grand_total  = hitung_grand_total($total_harga, $diskon_kupon, $ppn, $biaya_admin, $ongkir);

        $kupon_valid = is_kupon_valid($kupon_code);

        return $this->response->setJSON([
            'success'      => true,
            'kupon_valid'  => $kupon_valid,
            'kupon_pesan'  => $kupon_valid
                ? 'Kupon berhasil diterapkan!'
                : ($kupon_code !== '' ? 'Kode kupon tidak valid.' : ''),
            'total_harga'  => $total_harga,
            'diskon_kupon' => $diskon_kupon,
            'ppn'          => $ppn,
            'biaya_admin'  => $biaya_admin,
            'ongkir'       => $ongkir,
            'grand_total'  => $grand_total,
        ]);
    }

    /**
     * Proses Checkout
     * POST: Menyimpan transaksi ke database dengan semua komponen perhitungan
     */
    public function process_checkout()
    {
        // Validasi keranjang tidak kosong
        if ($this->cart->totalItems() == 0) {
            session()->setFlashdata('error', 'Keranjang belanja Anda kosong!');
            return redirect()->to(base_url('keranjang'));
        }

        // Ambil data dari form
        $nama_penerima = $this->request->getPost('nama_penerima');
        $alamat        = $this->request->getPost('alamat');
        $kelurahan     = $this->request->getPost('kelurahan');
        $layanan       = $this->request->getPost('layanan');
        $ongkir        = (float) ($this->request->getPost('ongkir') ?? 0);
        $kupon_code    = strtoupper(trim($this->request->getPost('kupon_code') ?? ''));
        $alamat_lengkap = $alamat . ', ' . $kelurahan;

        // Ambil total dari cart
        $total_harga = $this->cart->total();

        // ============================================
        // Hitung semua komponen biaya (UAS PWL 4406)
        // ============================================

        // 1. Hitung PPN (12% dari total harga)
        $ppn = hitung_ppn($total_harga);

        // 2. Hitung Biaya Admin (berjenjang)
        $biaya_admin = hitung_biaya_admin($total_harga);

        // 3. Hitung Diskon Kupon
        $diskon_kupon = hitung_diskon_kupon($total_harga, $kupon_code);

        // 4. Hitung Grand Total
        $grand_total = hitung_grand_total($total_harga, $diskon_kupon, $ppn, $biaya_admin, $ongkir);

        // ============================================
        // Simpan ke database tabel transaction
        // ============================================
        $data_transaksi = [
            'username'     => session()->get('username'),
            'total_harga'  => $total_harga,
            'alamat'       => $alamat_lengkap,
            'ongkir'       => $ongkir,
            'status'       => 0, // 0 = menunggu pembayaran
            // Field baru UAS PWL 4406
            'ppn'          => $ppn,
            'biaya_admin'  => $biaya_admin,
            'kupon_code'   => $kupon_code !== '' ? $kupon_code : null,
            'diskon_kupon' => $diskon_kupon,
        ];

        $this->transactionModel->insert($data_transaksi);
        $transaction_id = $this->transactionModel->getInsertID();

        // ============================================
        // Simpan detail item ke transaction_detail
        // ============================================
        $db = \Config\Database::connect();
        foreach ($this->cart->contents() as $item) {
            $db->table('transaction_detail')->insert([
                'transaction_id' => $transaction_id,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'subtotal_harga' => $item['subtotal'],
                'diskon'         => 0, // opsional, mengikuti field database
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        // Kosongkan keranjang setelah checkout berhasil
        $this->cart->destroy();

        // Simpan data checkout ke session untuk ditampilkan di halaman sukses
        session()->setFlashdata('checkout_success', [
            'transaction_id' => $transaction_id,
            'total_harga'    => $total_harga,
            'ppn'            => $ppn,
            'biaya_admin'    => $biaya_admin,
            'kupon_code'     => $kupon_code,
            'diskon_kupon'   => $diskon_kupon,
            'ongkir'         => $ongkir,
            'grand_total'    => $grand_total,
            'alamat'         => $alamat,
        ]);

        return redirect()->to(base_url('checkout/success'));
    }

    /**
     * Halaman sukses setelah checkout
     */
    public function checkout_success()
    {
        $checkout_data = session()->getFlashdata('checkout_success');

        if (!$checkout_data) {
            return redirect()->to(base_url('/'));
        }

        return view('v_checkout_success', [
            'title'   => 'Pesanan Berhasil! - Toko Online',
            'data'    => $checkout_data,
        ]);
    }
}