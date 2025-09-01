<!DOCTYPE html>
<html lang="en">
<?= view('shared/head') ?>

<body>
    <div class="wrapper">
        <?= view('navbar') ?>
        <div class="content-wrapper p-4">
            <div class="container" style="max-width: 540px;">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="<?= base_url('prediksi/manage/bulk') ?>">
                            <div class="d-flex mb-3">
                                <h1 class="h3 mb-0 mr-auto">Edit Massal Prediksi (<?= count($items) ?> Data)</h1>
                                <a href="<?= base_url('prediksi/manage') ?>" class="btn btn-outline-secondary ml-2">Back</a>
                            </div>

                            <input type="hidden" name="action" value="save_bulk">

                            <?php foreach ($items as $index => $item) : ?>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Data #<?= $index + 1 ?> (ID: <?= esc($item->id) ?>)</h5>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="items[<?= $index ?>][id]" value="<?= esc($item->id) ?>">
                                    <label class="d-block mb-3">
                                        <span>Nama Siswa</span>
                                        <input type="text" class="form-control" name="items[<?= $index ?>][nama_siswa]" value="<?= esc($item->nama_siswa) ?>" required>
                                    </label>
                                    <label class="d-block mb-3">
                                        <span>NISN</span>
                                        <input type="text" class="form-control" name="items[<?= $index ?>][nisn]" value="<?= esc($item->nisn) ?>" required>
                                    </label>
                                    <!-- Pekerjaan Orang Tua -->
                                    <label class="d-block mb-3">
                                        <span>Pekerjaan Orang Tua</span>
                                        <?php
                                        $pekerjaan_options = ['PNS/TNI/Polri', 'Wiraswasta', 'Karyawan'];
                                        ?>
                                        <select name="items[<?= $index ?>][pekerjaan_ortu]" class="form-control" required>
                                            <option value="">-- Pilih Pekerjaan --</option>
                                            <?php foreach ($pekerjaan_options as $option) : ?>
                                                <option value="<?= $option ?>" <?= (isset($item) && $item->pekerjaan_ortu == $option) ? 'selected' : '' ?>>
                                                    <?= $option ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label class="d-block mb-3">
                                        <span>Penghasilan Orang Tua</span>
                                        <?php
                                        $penghasilan_options = [
                                            'Rp500.000', 'Rp750.000', 'Rp1.000.000', 'Rp1.250.000', 'Rp1.500.000', 'Rp2.000.000',
                                            'Rp2.250.000', 'Rp3.000.000', 'Rp3.500.000', 'Rp4.000.000', 'Rp4.250.000', 'Rp5.000.000',
                                            'Rp7.000.000'
                                        ];
                                        ?>
                                        <select name="items[<?= $index ?>][penghasilan_ortu]" class="form-control" required>
                                            <option value="">-- Pilih Penghasilan --</option>
                                            <?php 
                                            $current_penghasilan = isset($item) ? str_replace(['Rp.', '.', ' '], '', $item->penghasilan_ortu) : '';
                                            foreach ($penghasilan_options as $option) : 
                                                $normalized_option = str_replace(['Rp.', '.', ' '], '', $option);
                                            ?>
                                                <option value="<?= $option ?>" <?= ($current_penghasilan == $normalized_option) ? 'selected' : '' ?>>
                                                    <?= $option ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label class="d-block mb-3">
                                        <span>Yatim Piatu</span>
                                        <select name="items[<?= $index ?>][yatim_piatu]" class="form-control" required>
                                            <option value="Tidak" <?= ($item->yatim_piatu == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                            <option value="Ya" <?= ($item->yatim_piatu == 'Ya') ? 'selected' : '' ?>>Ya</option>
                                        </select>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <div class="d-flex mb-3">
                                <input type="submit" value="Simpan Semua" class="btn btn-primary mr-auto">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
