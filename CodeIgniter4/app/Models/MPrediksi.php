<?php

namespace App\Models;

use App\Entities\Prediksi;
use CodeIgniter\Model;
use CodeIgniter\Services;
use Phpml\Classification\NaiveBayes;
use Phpml\Dataset\CsvDataset;
use Phpml\CrossValidation\StratifiedRandomSplit;
use Phpml\Metric\Accuracy;
use Exception;

class MPrediksi extends Model
{
    protected $table = 'prediksi';
    protected $primaryKey = 'id';
    protected $returnType = \App\Entities\Prediksi::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_dataset',
        'nama_siswa',
        'nisn',
        'pekerjaan_ortu', // Menambahkan field baru
        'penghasilan_ortu',
        'kategori_penghasilan',
        'penerima_kks',
        'yatim_piatu',
        'layak_pip'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Melakukan proses prediksi dan menyimpan hasilnya ke database.
     *
     * @param array $inputData Data input dari form.
     * @param int|null $id ID prediksi (untuk edit), null untuk prediksi baru.
     * @return int|bool ID prediksi yang baru/diupdate atau false jika gagal.
     */
    public function processWeb(array $inputData, $id = null)
    {
        // Memastikan ada data yang dikirim dari form
        if (empty($inputData)) {
            log_message('error', 'MPrediksi->processWeb(): Data input kosong.');
            return false;
        }

        try {
            // Mengambil URL dataset dari MDataset
            $mDataset = new MDataset();
            $dataset = $mDataset->find($inputData['id_dataset']);

            if (!$dataset || empty($dataset->file)) {
                log_message('error', 'MPrediksi->processWeb(): Dataset dengan ID ' . ($inputData['id_dataset'] ?? 'null') . ' tidak ditemukan atau file-nya kosong.');
                return false; // Dataset tidak ditemukan atau tidak valid
            }

            $csvFileUrl = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', 'datasets', $dataset->file]);

            // --- DEBUGGING: Memeriksa jalur file ---
            // Kode ini akan menunjukkan jalur file yang sedang dicari
            // Hapus baris dd() ini setelah Anda menemukan masalahnya.
            // dd($csvFileUrl);

            // Memuat dataset dan melatih model Naive Bayes
            // Tambahkan validasi path file sebelum dimuat
            if (!is_file($csvFileUrl)) {
                 log_message('error', 'MPrediksi->processWeb(): File CSV tidak ditemukan di jalur: ' . $csvFileUrl);
                 // DEBUGGING: Tambahkan dd() di sini untuk melihat jalur file yang salah
                 // dd("Error: File CSV tidak ditemukan di jalur: " . $csvFileUrl);
                 return false;
            }

            
            $phpmlDataset = new CsvDataset($csvFileUrl, 4, true);

            // --- DEBUGGING: Konfirmasi bahwa kode melewati inisialisasi CsvDataset ---
            // Hapus baris ini setelah Anda mengonfirmasi bahwa kode berjalan dengan baik
            // dd($phpmlDataset);

            $classifier = new NaiveBayes();
            $classifier->train($phpmlDataset->getSamples(), $phpmlDataset->getTargets());

            // Konversi data input untuk prediksi
            // Aturan konversi penghasilan
            // dd($inputData['penghasilan_ortu']);
            $penghasilan_rupiah = str_replace(['Rp', '.', ' '], '', $inputData['penghasilan_ortu']);
            // dd($penghasilan_rupiah);
            if ($penghasilan_rupiah < 2000000) {
                $kategori_penghasilan = 'Rendah';
            } else if ($penghasilan_rupiah < 3500000) {
                $kategori_penghasilan = 'Sedang';
            } else {
                $kategori_penghasilan = 'Tinggi';
            }

            // Data yang akan diprediksi
            $sampleToPredict = [
                [$inputData['pekerjaan_ortu'], $kategori_penghasilan, $inputData['penerima_kks'], $inputData['yatim_piatu']]
            ];

            // Melakukan prediksi
            $predictedResult = $classifier->predict($sampleToPredict)[0];

            // Menyiapkan data untuk disimpan ke database
            $dataToSave = [
                'id_dataset' => $inputData['id_dataset'],
                'nama_siswa' => $inputData['nama_siswa'],
                'nisn' => $inputData['nisn'],
                'pekerjaan_ortu' => $inputData['pekerjaan_ortu'],
                'penghasilan_ortu' => $inputData['penghasilan_ortu'],
                'kategori_penghasilan' => $kategori_penghasilan,
                'penerima_kks' => $inputData['penerima_kks'],
                'yatim_piatu' => $inputData['yatim_piatu'],
                'layak_pip' => $predictedResult,
            ];

            if ($id === null) {
                // Tambah prediksi baru
                $item = new Prediksi($dataToSave);
                $this->insert($item);
                return $this->getInsertID();
            } else {
                // Edit prediksi
                $item = $this->find($id);
                if ($item) {
                    $item->fill($dataToSave);
                    if ($item->hasChanged()) {
                        $this->save($item);
                    }
                    return $id;
                }
            }
        } catch (Exception $e) {
            // Tangani exception dan catat ke log
            log_message('error', 'MPrediksi->processWeb() Exception: ' . $e->getMessage());
            return false;
        }

        return false;
    }
}
