<h2>Add Employee</h2>

<form method="post" action="/employees/store">
    <?= csrf_field() ?>

    <label>Name :</label><br>
    <label>
        <input type="text" name="name" value="<?= old('name') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('name') ?>
    </small><br><br>

    <label>E-mail :<br>
        <input type="email" name="email" value="<?= old('email') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('email') ?>
    </small><br><br>

    <label>Position :<br>
        <input type="text" name="position" value="<?= old('position') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('position') ?>
    </small><br><br>

    <button type="submit">Save</button>
    <a href="/employees">Cancel</a>
</form>

<?= $this->include('layout/footer') ?>