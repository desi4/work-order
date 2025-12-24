<?= $this->include('layout/header') ?>

<!--<h4>Asset List</h4>-->

<div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
    <a href="<?= site_url('/assets/create') ?>"
       style="padding:6px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
        Add Asset
    </a>
</div>

<table>
    <tr>
        <th>No.</th>
        <th>Name</th>
        <th>Asset Code</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php
    $no = $pager->getCurrentPage() > 1
        ? ($pager->getPerPage() * ($pager->getCurrentPage() - 1)) + 1
        : 1;

    foreach ($assets as $asset): ?>
        <tr>
            <td style="text-align: center"><?= $no++ ?></td>
            <td><?= esc($asset['name']) ?></td>
            <td><?= esc($asset['asset_code']) ?></td>
            <td><?= esc($asset['description']) ?></td>
            <td><?= esc($asset['status']) ?></td>
            <td style="text-align: center">
                <a href="/assets/edit/<?= $asset['id'] ?>">Edit</a> ||
                <a href="/assets/delete/<?= $asset['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete asset <?= $asset['name'] ?>?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach ?>
</table>

<!-- Pagination -->
<?= $pager->links() ?>
<!-- End of Pagination -->

<?= $this->include('layout/footer') ?>
