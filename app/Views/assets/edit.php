<h2>Edit Asset: <?= esc($asset['name']) ?></h2>

<form method="post" action="/assets/update/<?= $asset['id'] ?>">
    <?= csrf_field() ?>

    <label>Name :
        <input type="text" name="name" value="<?= old('name') ?? esc($asset['name']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('name') ?>
    </small><br><br>

    <label>Asset Code :
        <input type="text" name="asset_code" value="<?= old('asset_code') ?? esc($asset['asset_code']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('asset_code') ?>
    </small><br><br>

    <label>Description :
        <input type="text" name="description" value="<?= old('description') ?? esc($asset['description']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('description') ?>
    </small><br><br>

    <label>Status :
        <input type="text" name="status" value="<?= old('status') ?? esc($asset['status']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('status') ?>
    </small><br><br>

    <button type="submit">Update</button>
    <a href="/assets">Cancel</a>

</form>

<?= $this->include('layout/footer') ?>