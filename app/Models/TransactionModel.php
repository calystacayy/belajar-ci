<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * TransactionModel
 * UAS PWL 4406 - Model untuk tabel transaction
 * Mencakup field-field baru: ppn, biaya_admin, kupon_code, diskon_kupon
 */
class TransactionModel extends Model
{
    protected $table            = 'transaction';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'total_harga',
        'alamat',
        'ongkir',
        'status',
        // Field baru dari UAS
        'ppn',
        'biaya_admin',
        'kupon_code',
        'diskon_kupon',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts        = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = true;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Mendapatkan semua transaksi beserta detailnya
     */
    public function getTransaksiWithDetail()
    {
        return $this->db->table('transaction t')
            ->select('t.*, GROUP_CONCAT(td.nama_produk SEPARATOR ", ") as produk_list')
            ->join('transaction_detail td', 'td.transaction_id = t.id', 'left')
            ->groupBy('t.id')
            ->orderBy('t.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}
