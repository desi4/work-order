<h2>Add Asset</h2>

<form method="post" action="/assets/store">
    <?= csrf_field() ?>

    <label>Name :</label><br>
    <label>
        <input type="text" name="name" value="<?= old('name') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('name') ?>
    </small><br><br>

    <label>Asset Code :<br>
        <input type="text" name="asset_code" value="<?= old('asset_code') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('asset_code') ?>
    </small><br><br>

    <label>Description :<br>
        <input type="text" name="description" value="<?= old('description') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('description') ?>
    </small><br><br>

    <label>Status :<br>
        <input type="text" name="status" value="<?= old('status') ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('status') ?>
    </small><br><br>

    <button type="submit">Save</button>
    <a href="/assets">Cancel</a>
</form>

<?= $this->include('layout/footer') ?>