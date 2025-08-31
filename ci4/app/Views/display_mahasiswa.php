<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body> 
    <h2>Daftar Mahasiswa</h2>
    <a href="/Mahasiswa/create">Tambah Data</a>
    <form method="get" action="/Mahasiswa/search">
        <input type="text" name="keyword" placeholder="Cari nama / NIM">
        <button type="submit">Cari</button>
    </form>
    <br>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Action</th>
        </tr>
        <?php foreach ($mahasiswa as $row): ?>
        <tr>
            <td><?= $row['nim'] ?></a></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['umur'] ?></td>
            <td>
                <a href="/Mahasiswa/edit/<?= $row['nim'] ?>">Edit</a> |
                <a href="/Mahasiswa/delete/<?= $row['nim'] ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
                <a href="/Mahasiswa/detail/<?= $row['nim'] ?>">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>