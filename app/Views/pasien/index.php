<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">Data Pasien</h2>

    <a href="/pasien/tambah" class="btn btn-primary mb-3">
        Tambah Pasien
    </a>

    <table class="table table-striped table-hover">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach($pasien as $p): ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $p['nama'] ?></td>
            <td><?= $p['alamat'] ?></td>
            <td><?= $p['no_hp'] ?></td>
            <td>
    <a href="/pasien/edit/<?= $p['id'] ?>" class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="/pasien/hapus/<?= $p['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus data?')">
        Hapus
    </a>
</td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">
    <?= session()->getFlashdata('success') ?>
</div>

<?php endif; ?>