<table class="table my-3 text-sm">
    <thead>
        <tr>
            <?php foreach ($columns as $key => $value) : ?>
                <th><?= $key ?></th>
            <?php endforeach ?>
        </tr>
    </thead>
    <tbody>
        <?php if ($data) : ?>
            <?php foreach ($data as $key => $item) : ?>
                <tr>
                    <?php foreach ($columns as $col_key => $value) : ?>
                        <td><?= $value($item, $key + 1) ?></td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
        <?php else : ?>
            <tr>
                <td colspan="<?= count($columns)?>" class="text-center text-muted">
                    No data yet
                </td>
            </tr>
        <?php endif ?>
    </tbody>
</table>
