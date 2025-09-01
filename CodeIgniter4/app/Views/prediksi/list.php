<!DOCTYPE html>
<html lang="en">
<?= view('shared/head') ?>

<body>
    <div class="wrapper">
        <?= view('navbar') ?>
        <div class="content-wrapper p-4">
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <?php /** @var \App\Entities\Prediksi[] $data */ ?>
                        <div class="d-flex mb-3 align-items-center">
                            <div class="mr-auto">
                                <h1 class="h3 mb-0">Hasil Prediksi PIP</h1>
                            </div>
                            <div class="ml-auto d-flex">
                                <!-- Tombol Export -->
                                <a href="<?= base_url('prediksi/manage/export') ?>" class="btn btn-warning mr-2"><i class="fa fa-file-export"></i> Export</a>
                                <!-- Tombol Tambah Prediksi -->
                                <a href="<?= base_url('prediksi/manage/add') ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Prediksi</a>
                            </div>
                        </div>

                        <!-- Fitur Import Massal -->
                        <div class="my-4">
                            <h5>Import Data CSV untuk Prediksi Massal</h5>
                            <form action="<?= base_url('prediksi/manage/import') ?>" method="post" enctype="multipart/form-data">
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="csv_import" name="csv_import" accept=".csv" required>
                                        <label class="custom-file-label" for="csv_import">Pilih file CSV tanpa label...</label>
                                    </div>
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit">Import & Prediksi</button>
                                    </div>
                                </div>
                                <small class="form-text text-muted">File CSV berisi kolom: Nama, NISN, Pekerjaan Orang Tua, Kat. Penghasilan, Penerima KKS, Yatim Piatu (dengan header).</small>
                            </form>
                        </div>

                        <hr>

                        <!-- Form untuk aksi massal -->
                        <form id="bulk-action-form" action="<?= base_url('prediksi/manage/bulk') ?>" method="post">
                            <div class="d-flex align-items-center mb-3">
                                <span class="text-muted mr-2">Aksi Massal:</span>
                                <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm mr-2" onclick="return confirm('Apakah Anda yakin ingin menghapus data yang dipilih?')">Hapus yang Dipilih</button>
                                <!-- Fitur edit massal akan ditambahkan di update selanjutnya -->
                                <button type="submit" name="action" value="edit" class="btn btn-info btn-sm">Edit yang Dipilih</button>
                            </div>

                            <?= view('shared/table', [
                                'data' => $data,
                                'columns' => [
                                    '<input type="checkbox" id="select-all-checkbox" title="Checklist Semua">' => function ($x) {
                                        return '<input type="checkbox" name="selected_ids[]" value="' . esc($x->id) . '">';
                                    },
                                    'No' => function ($x, $idx) {
                                        return $idx;
                                    },
                                    'Nama Siswa' => function ($x) {
                                        return $x->nama_siswa;
                                    },
                                    'NISN' => function ($x) {
                                        return $x->nisn;
                                    },
                                    'Pekerjaan Orang Tua' => function ($x) { // Kolom baru
                                        return $x->pekerjaan_ortu;
                                    },
                                    'Penghasilan Orang Tua' => function ($x) { // Kolom baru
                                        return $x->penghasilan_ortu;
                                    },
                                    'Kategori Penghasilan' => function ($x) {
                                        // Menampilkan kategori mentah
                                        // dd($x);
                                        return $x->kategori_penghasilan;
                                    },
                                    'Penerima KKS' => function ($x) {
                                        return $x->penerima_kks;
                                    },
                                    'Yatim Piatu' => function ($x) {
                                        return $x->yatim_piatu;
                                    },
                                    'Hasil Prediksi' => function ($x) {
                                        return $x->layak_pip;
                                    },
                                    'Aksi' => function ($x) {
                                        return view('shared/button', [
                                            'actions' => ['edit'],
                                            'target' => $x->id,
                                            'size' => 'btn-sm',
                                            'base' => 'prediksi/manage'
                                        ]);
                                    },
                                ]
                            ]) ?>
                        </form>
                        <?= view('shared/pagination') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Skrip untuk tombol "Checklist Semua"
            const selectAllCheckbox = document.getElementById('select-all-checkbox');
            const checkboxes = document.querySelectorAll('input[name="selected_ids[]"]');
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('click', function () {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = selectAllCheckbox.checked;
                    });
                });
            }

            // Skrip untuk menampilkan nama file pada input file
            const fileInput = document.getElementById('csv_import');
            const fileLabel = document.querySelector('label[for="csv_import"]');
            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function (e) {
                    if (e.target.files.length > 0) {
                        fileLabel.innerText = e.target.files[0].name;
                    } else {
                        fileLabel.innerText = 'Pilih file CSV tanpa label...';
                    }
                });
            }
        });
    </script>
</body>
</html>
