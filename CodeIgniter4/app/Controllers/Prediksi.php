<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MDataset;
use App\Models\MPrediksi;
use App\Entities\Prediksi as EntitiesPrediksi;
use CodeIgniter\Exceptions\PageNotFoundException;
use Phpml\Dataset\CsvDataset;
use Phpml\Classification\NaiveBayes;
use Exception;

class Prediksi extends BaseController
{
    protected $mDataset;
    protected $mPrediksi;

    public function __construct()
    {
        $this->mDataset = new MDataset();
        $this->mPrediksi = new MPrediksi();
    }

    public function manage($page = 'list', $id = null)
    {
        // Mengelola permintaan POST untuk prediksi, tambah, edit, atau hapus
        if ($this->request->getMethod() === 'POST') {
            if ($page === 'delete' && $this->mPrediksi->delete($id)) {
                return $this->response->redirect(base_url('prediksi/manage'));
            }

            // Menangani impor massal
            if ($page === 'import') {
                return $this->import();
            }

            // Menangani aksi massal
            if ($page === 'bulk') {
                return $this->bulk();
            }

            
            $resultId = $this->mPrediksi->processWeb($this->request->getPost(), $id);
            if ($resultId) {
                
                return $this->response->redirect(base_url('prediksi/manage'));
            }
            // dd($resultId);
        }

        switch ($page) {
            case 'list':
                return view('prediksi/list', [
                    'data' => find_with_filter($this->mPrediksi),
                    'page' => 'prediksi',
                ]);
            case 'add':
                return view('prediksi/form', [
                    'item' => new EntitiesPrediksi(),
                    'datasets' => $this->mDataset->findAll(),
                ]);
            case 'edit':
                if (!($item = $this->mPrediksi->find($id))) {
                    throw new PageNotFoundException();
                }
                return view('prediksi/form', [
                    'item' => $item,
                    'datasets' => $this->mDataset->findAll(),
                ]);
            case 'edit_bulk': // Halaman untuk edit massal
                $selectedIds = $this->request->getPost('selected_ids');
                if (empty($selectedIds)) {
                    return $this->response->redirect(base_url('prediksi/manage'));
                }
                $items = $this->mPrediksi->whereIn('id', $selectedIds)->findAll();
                return view('prediksi/form_bulk', [
                    'items' => $items,
                    'datasets' => $this->mDataset->findAll(),
                ]);
            case 'cetak':
                if (!($item = $this->mPrediksi->find($id))) {
                    throw new PageNotFoundException();
                }
                return view('prediksi/cetak', ['item' => $item]);
            case 'export':
                return $this->export();
        }

        throw new PageNotFoundException();
    }

    /**
     * Menghasilkan dan mendownload file CSV dari hasil prediksi.
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    private function export()
    {
        $data = $this->mPrediksi->findAll();

        $filename = 'hasil_prediksi_pip_' . date('Ymd_His') . '.csv';
        $csvOutput = 'No,Nama Siswa,NISN,Pekerjaan Orang Tua,Penghasilan Orang Tua,Kategori Penghasilan,Penerima KKS,Yatim Piatu,Hasil Prediksi' . "\n";

        $no = 1;
        foreach ($data as $item) {
            $csvOutput .= "{$no},{$item->nama_siswa},{$item->nisn},{$item->pekerjaan_ortu},{$item->penghasilan_ortu},{$item->kategori_penghasilan},{$item->penerima_kks},{$item->yatim_piatu},{$item->layak_pip}\n";
            $no++;
        }

        return $this->response
            ->setHeader('Content-Type', 'application/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvOutput);
    }

    /**
     * Memproses file CSV untuk prediksi massal.
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    private function import()
    {
        $file = $this->request->getFile('csv_import');
        // dd($file);
        if (!$file || !$file->isValid()) {
            return $this->response->redirect(base_url('prediksi/manage'));
        }

        try {
            $csvFileUrl = $file->getTempName();
            // dd($file,$csvFileUrl);
            // $dataset = new CsvDataset($csvFileUrl, 3, -1, ',', '"', '\\', true); 

            // Menggunakan dataset training default untuk prediksi
            $trainingDataset = $this->mDataset->find(53); // Ganti dengan ID dataset default Anda
            // dd($dataset);
            if (!$trainingDataset || empty($trainingDataset->file)) {
                 session()->setFlashdata('error', 'Dataset training tidak ditemukan atau tidak valid.');
                 return $this->response->redirect(base_url('prediksi/manage'));
            }
            $trainingFileUrl = WRITEPATH . implode(DIRECTORY_SEPARATOR, ['uploads', 'datasets', $trainingDataset->file]);
            $phpmlTrainingDataset = new CsvDataset($trainingFileUrl, 4, true);
            // dd($phpmlTrainingDataset);

            $classifier = new NaiveBayes();
            $classifier->train($phpmlTrainingDataset->getSamples(), $phpmlTrainingDataset->getTargets());

            // Membaca file CSV yang diimpor secara manual
            if (($handle = fopen($csvFileUrl, 'r')) !== FALSE) {
                // Lewati baris header
                fgetcsv($handle);
                // dd($handle);

                while (($row = fgetcsv($handle)) !== FALSE) {
                    // Asumsi urutan kolom file import: Nama, NISN, Pekerjaan Orang Tua, Kat. Penghasilan, Penerima KKS, Yatim Piatu
                    // Pastikan baris memiliki jumlah kolom yang diharapkan
                    if (count($row) < 6) { // Sekarang ada 6 kolom di file import
                        continue;
                    }

                    $namaSiswa = $row[0];
                    $nisn = $row[1];
                    $pekerjaanOrtuImport = $row[2];
                    $penghasilanOrtuImport = $row[3]; // Ambil nilai Rupiah dari CSV
                    $penerimaKksImport = $row[4];
                    $yatimPiatuImport = $row[5];

                    // Konversi Penghasilan Orangtua (Rupiah) ke Kategori untuk prediksi
                    $penghasilan_rupiah_normalized = str_replace(['Rp', '.', ' '], '', $penghasilanOrtuImport);
                    if ($penghasilan_rupiah_normalized < 2000000) {
                        $kategoriPenghasilanForPrediction = 'Rendah';
                    } else if ($penghasilan_rupiah_normalized < 3500000) {
                        $kategoriPenghasilanForPrediction = 'Sedang';
                    } else {
                        $kategoriPenghasilanForPrediction = 'Tinggi';
                    }


                    // Fitur untuk prediksi: Pekerjaan Orang Tua, Kategori Penghasilan (hasil konversi), Penerima KKS, Yatim Piatu
                    $sampleToPredict = [$pekerjaanOrtuImport, $kategoriPenghasilanForPrediction, $penerimaKksImport, $yatimPiatuImport];

                    $predictedResult = $classifier->predict([$sampleToPredict])[0];

                    // Buat array data untuk disimpan
                    $dataToSave = [
                        'id_dataset' => $trainingDataset->id,
                        'nama_siswa' => $namaSiswa,
                        'nisn' => $nisn,
                        'pekerjaan_ortu' => $pekerjaanOrtuImport,
                        'penghasilan_ortu' => $penghasilanOrtuImport, // Simpan dalam format Rupiah
                        'kategori_penghasilan' => $kategoriPenghasilanForPrediction, // Simpan dalam format kategori
                        'penerima_kks' => $penerimaKksImport,
                        'yatim_piatu' => $yatimPiatuImport,
                        'layak_pip' => $predictedResult,
                    ];

                    $item = new EntitiesPrediksi($dataToSave);
                    // dd($item);
                    $this->mPrediksi->insert($item);
                    if ($this->mPrediksi->errors()) {
                        dd($this->mPrediksi->errors());
                    }
                    // dd($item);
                }
                fclose($handle);
            }

            session()->setFlashdata('success', 'Import dan prediksi massal berhasil!');
        } catch (Exception $e) {
            log_message('error', 'Import massal gagal: ' . $e->getMessage());
            session()->setFlashdata('error', 'Import massal gagal. Periksa format file CSV Anda.');
        }

        return $this->response->redirect(base_url('prediksi/manage'));
    }

    /**
     * Menangani aksi massal (hapus, edit).
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    private function bulk()
    {
        $action = $this->request->getPost('action');
        $selectedIds = $this->request->getPost('selected_ids');

        // dd($action, $selectedIds);

        if (empty($selectedIds) && $action !== 'save_bulk') { // Tambahkan kondisi ini
            session()->setFlashdata('error', 'Tidak ada data yang dipilih.');
            return $this->response->redirect(base_url('prediksi/manage/list'));
        }

        switch ($action) {
        
            case 'delete':
                // dd($action);
                foreach ($selectedIds as $id) {
                    $this->mPrediksi->delete($id);
                }
                session()->setFlashdata('success', 'Data yang dipilih berhasil dihapus.');
                break;
            case 'edit':
                // dd(true);
                // Arahkan ke halaman edit massal
                return view('prediksi/form_bulk', [
                    'items' => $this->mPrediksi->whereIn('id', $selectedIds)->findAll(),
                    'datasets' => $this->mDataset->findAll(),
                ]);
            case 'save_bulk': // Menambahkan aksi untuk menyimpan data edit massal
                // dd(true);
                $itemsToSave = $this->request->getPost('items');
                $success = true;
                foreach ($itemsToSave as $itemData) {
                    $item = $this->mPrediksi->find($itemData['id']);
                    if ($item) {
                        // Konversi Penghasilan Orang Tua (Rupiah) ke Kategori untuk disimpan
                        $penghasilan_rupiah_normalized = str_replace(['Rp', '.', ' '], '', $itemData['penghasilan_ortu']);
                        if ($penghasilan_rupiah_normalized < 2000000) {
                            $kategoriPenghasilanForSave = 'Rendah';
                        } else if ($penghasilan_rupiah_normalized < 3500000) {
                            $kategoriPenghasilanForSave = 'Sedang';
                        } else {
                            $kategoriPenghasilanForSave = 'Tinggi';
                        }
                        $itemData['kategori_penghasilan'] = $kategoriPenghasilanForSave;
    
                        $item->fill($itemData);
                        if ($item->hasChanged()) {
                            if (!$this->mPrediksi->save($item)) {
                                $success = false;
                                log_message('error', 'Gagal menyimpan data bulk edit untuk ID: ' . $itemData['id']);
                            }
                        }
                    }
                }
                if ($success) {
                    session()->setFlashdata('success', 'Data yang dipilih berhasil diupdate.');
                } else {
                    session()->setFlashdata('error', 'Gagal menyimpan beberapa data yang dipilih.');
                }
            break;
            default:
                session()->setFlashdata('error', 'Aksi tidak valid.');
        }

        return $this->response->redirect(base_url('prediksi/manage/list'));
    }
}
