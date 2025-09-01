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
            <?php /** @var \App\Entities\Dataset[] $data */ ?>
            <div class="d-flex">
              <div class="ml-auto">
                <?= view('shared/button', [
                  'actions' => ['add'],
                  'target' => '',
                  'size' => 'btn-lg',
                  'base' => 'dataset/manage'
                ]); ?>
              </div>
            </div>
            <?= view('shared/table', [
              'data' => $data,
              'columns' => [
                'ID' => function (\App\Entities\Dataset $x) {
                  return $x->id;
                },
                'Dataset Name' => function (\App\Entities\Dataset $x) {
                  return $x->file_name;
                },
                'Created at' => function (\App\Entities\Dataset $x) {
                  return $x->created_at;
               },
                'Edit' => function (\App\Entities\Dataset $x) {
                  return view('shared/button', [
                    'actions' => ['edit'],
                    'target' => $x->id,
                    'size' => 'btn-sm',
                    'base' => 'dataset/manage'
                  ]);
                }
              ]
            ]) ?>
            <?= view('shared/pagination') ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>