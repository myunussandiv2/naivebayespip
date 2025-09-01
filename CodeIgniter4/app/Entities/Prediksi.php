<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Prediksi extends Entity
{
    // Properti-properti yang ada di tabel 'prediksi'
    protected $attributes = [
        'id' => null,
        'id_dataset' => null,
        'nama_siswa' => null,
        'nisn' => null,
        'pekerjaan_ortu' => null, // Menambahkan properti baru
        'penghasilan_ortu' => null,
        'kategori_penghasilan' => null,
        'penerima_kks' => null,
        'yatim_piatu' => null,
        'layak_pip' => null,
        'created_at' => null,
        'updated_at' => null,
    ];

    // Konversi tipe data untuk properti
    protected $casts = [
        'id' => 'integer',
        'id_dataset' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Metode untuk mendapatkan kategori penghasilan dengan format yang diinginkan
    // public function getKategoriPenghasilan()
    // {
    //     // dd($this->attributes['kategori_penghasilan']);
    //     // dd($this->attributes['penghasilan_ortu']);
    //     switch ($this->attributes['kategori_penghasilan']) {
    //         case 'Rendah':
    //             return 'Rendah ( < Rp. 2.000.000 )';
    //         case 'Sedang':
    //             return 'Sedang (Rp. 2.000.000 - Rp. 3.500.000)';
    //         case 'Tinggi':
    //             return 'Tinggi ( > Rp. 3.500.000)';
    //         default:
    //             return 'Tidak Diketahui';
    //     }
    // }

    public function getStatusColor()
    {
        return $this->layak_pip === 'Ya' ? 'primary' : 'danger';
    }
}
