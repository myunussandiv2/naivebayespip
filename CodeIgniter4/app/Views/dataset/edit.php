<!DOCTYPE html>
<html lang="en">
<?= view('shared/head') ?>

<body>
  <div class="wrapper">
    <?= view('navbar') ?>
    <?php /** @var \App\Entities\Dataset|null $data */ ?>
    <div class="content-wrapper p-4">
      <div class="container" style="max-width: 540px;">
        <div class="card">
          <div class="card-body">
            <form enctype="multipart/form-data" method="post">
              <div class="d-flex mb-3">
                <h1 class="h3 mb-0 mr-auto"><?= isset($item) ? 'Edit' : 'Add New' ?> Dataset</h1>
                <a href="<?=base_url('dataset/manage')?>" class="btn btn-outline-secondary ml-2">Back</a>
              </div>
              <label class="d-block mb-3">
                <span>Nama Dokumen</span>
                <input type="text" class="form-control" id="file_name" name="file_name" placeholder="Enter a descriptive name for the dataset" value="<?= esc($item->file_name) ?>" required>
              </label>
              <label class="d-block mb-3">
                <span>Dataset File (only .csv)</span>
                <?= view('shared/file', [
                  'value' => $item->file,
                  'name' => 'csv_file',
                  'path' => 'dataset',
                    'accept' => '.csv',
                  'disabled' => false,
                ]) ?>
                  <?php if (isset($item) && $item->file): ?>
                      <small class="form-text text-muted">
                          Current file: <?= esc($item->file) ?>. Uploading a new file will replace it.
                      </small>
                  <?php endif; ?>
              </label>
              <div class="d-flex mb-3">
                <input type="submit" value="Save" class="btn btn-primary mr-auto">
                <?php if ($item->id) : ?>
                  <label for="delete-form" class="btn btn-danger mb-0"><i class="fa fa-trash"></i></label>
                <?php endif ?>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <form method="POST" action="<?=base_url('dataset/manage/delete/' . $item->id)?>">
    <input type="submit" hidden id="delete-form" onclick="return confirm('Do you want to delete this user permanently?')">
  </form>

    <!-- Script untuk menampilkan nama file pada input file custom Bootstrap -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.querySelector('#csv_file');
            if (fileInput) {
                fileInput.addEventListener('change', function (e) {
                    if (e.target.files.length > 0) {
                        let fileName = e.target.files[0].name;
                        let nextSibling = e.target.nextElementSibling;
                        if(nextSibling) {
                            nextSibling.innerText = fileName;
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>