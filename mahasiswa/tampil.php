<?php
$stmt = $con->query("SELECT * FROM mahasiswa ORDER BY NIM ASC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=BBH+Bartle:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
<h3 style="font-family: 'Fjalla One'; font-size: 1.5rem;">Data Mahasiswa</h3>

<table class="table table-bordered table-striped bg-transparent" style="font-family: 'Fjalla One'; font-size: 1rem ">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; foreach($data as $row): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['NIM']; ?></td>
        <td><?= $row['NAMA']; ?></td>
        <td><?= $row['ALAMAT']; ?></td>
        <td><?= $row['NO_HP']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['NIM']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['NIM']; ?>" 
               onclick="return confirm('Yakin hapus?')" 
               class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
