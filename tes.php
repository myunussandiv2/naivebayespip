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
                        <div class="d-flex">
                            <div class="ml-auto">
                                <a href="<?= base_url('prediksi/manage/add') ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Prediksi</a>
                            </div>
                        </div>
                        <hr>
                        <?= view('shared/table', [
                            'data' => $data,
                            'columns' => [
                                'No' => function ($x, $idx) {
                                    return $idx;
                                },
                                'Nama Siswa' => function ($x) {
                                    return $x->nama_siswa;
                                },
                                'NISN' => function ($x) {
                                    return $x->nisn;
                                },
                                'Kategori Penghasilan' => function ($x) {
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
                                    ]) . view('shared/button', [
                                        'actions' => ['delete'],
                                        'target' => $x->id,
                                        'size' => 'btn-sm',
                                        'base' => 'prediksi/manage'
                                    ]);
                                },
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
