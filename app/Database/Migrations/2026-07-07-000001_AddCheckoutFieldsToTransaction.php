<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: Tambahkan field checkout tambahan ke tabel transaction
 * UAS PWL 4406 - Pengembangan Capstone Project: Checkout & Perhitungan Tambahan
 */
class AddCheckoutFieldsToTransaction extends Migration
{
    public function up()
    {
        // Tambah field ppn
        $this->forge->addColumn('transaction', [
            'ppn' => [
                'type'    => 'DOUBLE',
                'null'    => TRUE,
                'after'   => 'ongkir',
            ],
        ]);

        // Tambah field biaya_admin
        $this->forge->addColumn('transaction', [
            'biaya_admin' => [
                'type'    => 'DOUBLE',
                'null'    => TRUE,
                'after'   => 'ppn',
            ],
        ]);

        // Tambah field kupon_code
        $this->forge->addColumn('transaction', [
            'kupon_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => TRUE,
                'after'      => 'biaya_admin',
            ],
        ]);

        // Tambah field diskon_kupon
        $this->forge->addColumn('transaction', [
            'diskon_kupon' => [
                'type'    => 'DOUBLE',
                'null'    => TRUE,
                'after'   => 'kupon_code',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', 'ppn');
        $this->forge->dropColumn('transaction', 'biaya_admin');
        $this->forge->dropColumn('transaction', 'kupon_code');
        $this->forge->dropColumn('transaction', 'diskon_kupon');
    }
}
