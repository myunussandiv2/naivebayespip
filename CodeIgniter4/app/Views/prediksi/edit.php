<!DOCTYPE html>
<html lang="en">
<?= view('shared/head') ?>

<body>
  <div class="wrapper">
    <?= view('navbar') ?>
    <?php /** @var \App\Entities\Prediksi|null $item */ ?>
    <?php /** @var \App\Entities\Dataset[]|null $datasets */ ?>
    <div class="content-wrapper p-4">
      <div class="container" style="max-width: 540px;">
        <div class="card">
          <div class="card-body">
            <form method="post">
              <div class="d-flex mb-3">
                <h1 class="h3 mb-0 mr-auto"><?= isset($item) && $item->id ? 'Edit' : 'Tambah' ?> Prediksi</h1>
                <a href="<?= base_url('prediksi/manage') ?>" class="btn btn-outline-secondary ml-2">Back</a>
              </div>

              <!-- Input Dataset -->
              <label class="d-block mb-3">
                <span>Pilih Dataset untuk Prediksi</span>
                <select name="id_dataset" class="form-control" required>
                  <option value="">-- Pilih Dataset --</option>
                  <?php foreach ($datasets as $dataset) : ?>
                    <option value="<?= $dataset->id ?>" <?= (isset($item) && $item->id_dataset == $dataset->id) ? 'selected' : '' ?>>
                      <?= esc($dataset->file_name) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>

              <label class="d-block mb-3">
                <span>Nama Siswa</span>
                <input type="text" class="form-control" name="nama_siswa" placeholder="Masukkan nama siswa" value="<?= esc($item->nama_siswa ?? '') ?>" required>
              </label>

              <label class="d-block mb-3">
                <span>NISN</span>
                <input type="text" class="form-control" name="nisn" placeholder="Masukkan NISN" value="<?= esc($item->nisn ?? '') ?>" required>
              </label>

              <!-- Kategori Penghasilan -->
              <label class="d-block mb-3">
                <span>Penghasilan Orang Tua (Rupiah)</span>
                <?php
                $penghasilan_options = [
                    'Rp500.000', 'Rp750.000', 'Rp1.000.000', 'Rp1.250.000', 'Rp1.500.000', 'Rp2.000.000',
                    'Rp2.250.000', 'Rp3.000.000', 'Rp3.500.000', 'Rp4.000.000', 'Rp4.250.000', 'Rp5.000.000',
                    'Rp7.000.000'
                ];
                ?>
                <select name="penghasilan_ortu" class="form-control" required>
                  <option value="">-- Pilih Penghasilan --</option>
                  <?php foreach ($penghasilan_options as $option) : ?>
                    <option value="<?= $option ?>" <?= (isset($item) && $item->penghasilan_ortu == $option) ? 'selected' : '' ?>>
                      <?= $option ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>

              <!-- Penerima KKS -->
              <label class="d-block mb-3">
                <span>Penerima KKS</span>
                <select name="penerima_kks" class="form-control" required>
                  <option value="Tidak" <?= (isset($item) && $item->penerima_kks == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                  <option value="Ya" <?= (isset($item) && $item->penerima_kks == 'Ya') ? 'selected' : '' ?>>Ya</option>
                </select>
              </label>

              <!-- Yatim Piatu -->
              <label class="d-block mb-3">
                <span>Yatim Piatu</span>
                <select name="yatim_piatu" class="form-control" required>
                  <option value="Tidak" <?= (isset($item) && $item->yatim_piatu == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                  <option value="Ya" <?= (isset($item) && $item->yatim_piatu == 'Ya') ? 'selected' : '' ?>>Ya</option>
                </select>
              </label>

              <div class="d-flex mb-3">
                <input type="submit" value="Simpan" class="btn btn-primary mr-auto">
                <a href="<?= base_url('prediksi/manage') ?>" class="btn btn-outline-secondary ml-2">Batal</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
