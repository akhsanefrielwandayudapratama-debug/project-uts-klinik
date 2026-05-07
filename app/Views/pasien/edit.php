<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
</head>
<body>

<h2>Edit Pasien</h2>

<form action="/pasien/update/<?= $pasien['id'] ?>" method="post">

    <p>
        Nama <br>
        <input type="text" name="nama"
        value="<?= $pasien['nama'] ?>">
    </p>

    <p>
        Alamat <br>
        <textarea name="alamat"><?= $pasien['alamat'] ?></textarea>
    </p>

    <p>
        No HP <br>
        <input type="text" name="no_hp"
        value="<?= $pasien['no_hp'] ?>">
    </p>

    <button type="submit">Update</button>

</form>

</body>
</html>