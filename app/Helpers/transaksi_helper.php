<?php

/**
 * TransaksiHelper.php
 * UAS PWL 4406 - Pengembangan Capstone Project: Checkout & Perhitungan Tambahan
 * 
 * Helper functions untuk perhitungan komponen biaya pada checkout:
 * 1. PPN 12% dari total harga
 * 2. Biaya admin berjenjang berdasarkan total harga
 * 3. Diskon kupon promo
 */

if (!function_exists('hitung_ppn')) {
    /**
     * Menghitung nilai PPN (Pajak Pertambahan Nilai)
     * PPN = 12% dari total harga pembelian (tidak termasuk ongkir)
     *
     * @param float $total_harga Total harga pembelian
     * @return float Nilai PPN
     */
    function hitung_ppn(float $total_harga): float
    {
        return $total_harga * 0.12;
    }
}

if (!function_exists('hitung_biaya_admin')) {
    /**
     * Menghitung biaya admin berdasarkan tarif berjenjang:
     * - ≤ Rp 15.000.000       → 0.5%
     * - Rp 15.000.001 - 35.000.000 → 0.7%
     * - > Rp 35.000.000       → 0.9%
     *
     * @param float $total_harga Total harga pembelian
     * @return float Nilai biaya admin
     */
    function hitung_biaya_admin(float $total_harga): float
    {
        if ($total_harga <= 15000000) {
            $tarif = 0.005; // 0.5%
        } elseif ($total_harga <= 35000000) {
            $tarif = 0.007; // 0.7%
        } else {
            $tarif = 0.009; // 0.9%
        }

        return $total_harga * $tarif;
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    /**
     * Menghitung diskon berdasarkan kode kupon promo
     * Kode kupon yang valid:
     * - HEMAT20  → 20% diskon
     * - HEMAT30  → 30% diskon
     * - MEMBER25 → 25% diskon
     *
     * Jika kode tidak valid → diskon = 0
     * Diskon dihitung dari total harga pembelian (sebelum PPN dan biaya admin)
     *
     * @param float  $total_harga Total harga pembelian
     * @param string $kupon_code  Kode kupon yang dimasukkan pelanggan
     * @return float Nilai diskon kupon
     */
    function hitung_diskon_kupon(float $total_harga, string $kupon_code): float
    {
        // Daftar kode kupon yang valid beserta persentase diskonnya
        $daftar_kupon = [
            'HEMAT20'  => 0.20, // 20%
            'HEMAT30'  => 0.30, // 30%
            'MEMBER25' => 0.25, // 25%
        ];

        // Konversi ke uppercase agar tidak case-sensitive
        $kupon_code = strtoupper(trim($kupon_code));

        // Cek apakah kode kupon valid
        if (array_key_exists($kupon_code, $daftar_kupon)) {
            return $total_harga * $daftar_kupon[$kupon_code];
        }

        // Kode tidak valid → diskon 0
        return 0;
    }
}

if (!function_exists('is_kupon_valid')) {
    /**
     * Mengecek apakah kode kupon valid
     *
     * @param string $kupon_code Kode kupon
     * @return bool True jika valid
     */
    function is_kupon_valid(string $kupon_code): bool
    {
        $daftar_kupon = ['HEMAT20', 'HEMAT30', 'MEMBER25'];
        return in_array(strtoupper(trim($kupon_code)), $daftar_kupon);
    }
}

if (!function_exists('hitung_grand_total')) {
    /**
     * Menghitung Grand Total keseluruhan
     * Grand Total = Total Harga - Diskon Kupon + PPN + Biaya Admin + Ongkir
     *
     * @param float $total_harga  Total harga pembelian
     * @param float $diskon_kupon Nilai diskon kupon
     * @param float $ppn          Nilai PPN
     * @param float $biaya_admin  Nilai biaya admin
     * @param float $ongkir       Ongkos kirim
     * @return float Grand total
     */
    function hitung_grand_total(
        float $total_harga,
        float $diskon_kupon,
        float $ppn,
        float $biaya_admin,
        float $ongkir = 0
    ): float {
        return $total_harga - $diskon_kupon + $ppn + $biaya_admin + $ongkir;
    }
}
