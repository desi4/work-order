<?= $this->include('layout/header') ?>

<!--<h4>Employee List</h4>-->

<div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
    <a href="<?= site_url('/employees/create') ?>"
       style="padding:6px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
       Add Employee
    </a>
</div>

<table>
    <tr>
        <th>No.</th>
        <th>Name</th>
        <th>E-mail</th>
        <th>Position</th>
        <th>Action</th>
    </tr>

    <?php
    $no = $pager->getCurrentPage() > 1
            ? ($pager->getPerPage() * ($pager->getCurrentPage() - 1)) + 1
            : 1;

    foreach ($employees as $emp): ?>
    <tr>
        <td style="text-align: center"><?= $no++ ?></td>
        <td><?= esc($emp['name']) ?></td>
        <td><?= esc($emp['email']) ?></td>
        <td><?= esc($emp['position']) ?></td>
        <td>
            <a href="/employees/edit/<?= $emp['id'] ?>">Edit</a> ||
            <a href="/employees/delete/<?= $emp['id'] ?>"
               onclick="return confirm('Are you sure you want to delete employee <?= $emp['name'] ?>?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach ?>
</table>

<!-- Pagination -->
<!--<div style="margin-top:10px;">
    Showing <?php /*= esc($pager->getFirstItem()) */?> to <?php /*= esc($pager->getLastItem()) */?> of <?php /*= esc($pager->getTotal()) */?> employees
</div>-->

<?= $pager->links() ?>
<!-- End of Pagination -->

<?= $this->include('layout/footer') ?>
