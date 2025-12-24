<h2>Edit Employee: <?= esc($employee['name']) ?></h2>

<form method="post" action="/employees/update/<?= $employee['id'] ?>">
    <?= csrf_field() ?>

    <label>Name :
        <input type="text" name="name" value="<?= old('name') ?? esc($employee['name']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('name') ?>
    </small><br><br>

    <label>E-mail :
        <input type="email" name="email" value="<?= old('email') ?? esc($employee['email']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('email') ?>
    </small><br><br>

    <label>Position :
        <input type="text" name="position" value="<?= old('position') ?? esc($employee['position']) ?>">
    </label>
    <small style="color:red">
        <?= session('validation')?->getError('position') ?>
    </small><br><br>

    <button type="submit">Update</button>
    <a href="/employees">Cancel</a>

</form>

<?= $this->include('layout/footer') ?>