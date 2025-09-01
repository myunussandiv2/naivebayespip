<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Hasil Prediksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="text-center mb-4">
            <h1 class="h3">Hasil Prediksi Penerimaan PIP</h1>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Informasi Siswa</h5>
                <hr>
                <div class="row">
                    <div class="col-sm-4">Nama Siswa</div>
                    <div class="col-sm-8">: <?= esc($item->nama_siswa) ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4">NISN</div>
                    <div class="col-sm-8">: <?= esc($item->nisn) ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Penghasilan Orang Tua</div>
                    <div class="col-sm-8">: <?= esc($item->penghasilan_ortu) ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Kategori Penghasilan</div>
                    <div class="col-sm-8">: <?= esc($item->kategori_penghasilan) ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Penerima KKS</div>
                    <div class="col-sm-8">: <?= esc($item->penerima_kks) ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4">Yatim Piatu</div>
                    <div class="col-sm-8">: <?= esc($item->yatim_piatu) ?></div>
                </div>
            </div>
        </div>
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Hasil Prediksi</h5>
                <hr>
                <h1 class="display-4 text-<?= $item->getStatusColor() ?>">
                    <?= esc($item->layak_pip) === 'Ya' ? 'Layak Menerima PIP' : 'Tidak Layak Menerima PIP' ?>
                </h1>
            </div>
        </div>
        <div class="text-center mt-4 no-print">
            <a href="<?= base_url('prediksi/manage') ?>" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary" onclick="window.print()">Cetak Halaman</button>
        </div>
    </div>
</body>
</html>
