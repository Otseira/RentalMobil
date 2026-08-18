<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // ==================== AUTH RULES ====================
    public array $login = [
        'login' => [
            'label' => 'Username/Email',
            'rules' => 'required|min_length[3]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'min_length' => '{field} minimal {param} karakter.',
            ],
        ],
        'password' => [
            'label' => 'Password',
            'rules' => 'required|min_length[6]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'min_length' => '{field} minimal {param} karakter.',
            ],
        ],
    ];

    public array $register = [
        'username' => [
            'label' => 'Username',
            'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'min_length' => '{field} minimal {param} karakter.',
                'max_length' => '{field} maksimal {param} karakter.',
                'is_unique'  => '{field} sudah terdaftar.',
            ],
        ],
        'email' => [
            'label' => 'Email',
            'rules' => 'required|valid_email|is_unique[users.email]',
            'errors' => [
                'required'    => '{field} harus diisi.',
                'valid_email' => '{field} tidak valid.',
                'is_unique'   => '{field} sudah terdaftar.',
            ],
        ],
        'password' => [
            'label' => 'Password',
            'rules' => 'required|min_length[6]|max_length[255]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'min_length' => '{field} minimal {param} karakter.',
            ],
        ],
        'password_confirm' => [
            'label' => 'Konfirmasi Password',
            'rules' => 'required|matches[password]',
            'errors' => [
                'required' => '{field} harus diisi.',
                'matches'  => '{field} tidak sama dengan password.',
            ],
        ],
        'nama_lengkap' => [
            'label' => 'Nama Lengkap',
            'rules' => 'required|min_length[3]|max_length[100]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'min_length' => '{field} minimal {param} karakter.',
            ],
        ],
    ];

    // ==================== PEMESANAN RULES ====================
    public array $pemesanan = [
        'id_pelanggan' => [
            'label' => 'Pelanggan',
            'rules' => 'required|integer|is_not_unique[pelanggan.id_pelanggan]',
            'errors' => [
                'required'      => '{field} harus dipilih.',
                'is_not_unique' => '{field} tidak ditemukan.',
            ],
        ],
        'id_mobil' => [
            'label' => 'Mobil',
            'rules' => 'required|integer|is_not_unique[mobil.id_mobil]',
            'errors' => [
                'required'      => '{field} harus dipilih.',
                'is_not_unique' => '{field} tidak ditemukan.',
            ],
        ],
        'tanggal_mulai' => [
            'label' => 'Tanggal Mulai',
            'rules' => 'required|valid_date[Y-m-d]',
            'errors' => [
                'required'   => '{field} harus diisi.',
                'valid_date' => '{field} tidak valid.',
            ],
        ],
        'tanggal_selesai' => [
            'label' => 'Tanggal Selesai',
            'rules' => 'required|valid_date[Y-m-d]',   // ✅ tanpa greater_than_equal_to
            'errors' => [
                'required'   => '{field} harus diisi.',
                'valid_date' => '{field} tidak valid.',
            ],
        ],
    ];

    // ==================== MOBIL RULES ====================
    public array $mobil = [
        'nama_mobil' => [
            'label' => 'Nama Mobil',
            'rules' => 'required|min_length[2]|max_length[100]',
        ],
        'plat_nomor' => [
            'label' => 'Plat Nomor',
            'rules' => 'required|max_length[20]|is_unique[mobil.plat_nomor]',
        ],
        'id_jenis' => [
            'label' => 'Jenis Mobil',
            'rules' => 'required|integer|is_not_unique[jenis_mobil.id_jenis]',
        ],
        'tarif_harian' => [
            'label' => 'Tarif Harian',
            'rules' => 'required|integer|greater_than[0]',
        ],
    ];
}
