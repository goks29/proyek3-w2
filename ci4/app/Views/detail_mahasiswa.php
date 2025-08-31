<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
</head>
<body> 
    <h2>Detail Mahasiswa</h2>

    <?php if (!empty($mahasiswa)): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Umur</th>
            </tr>
            <tr>
                <td><?= $mahasiswa ['nim']; ?></td>
                <td><?= $mahasiswa ['nama']; ?></td>
                <td><?= $mahasiswa ['umur']; ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p>Tidak ada data Mahasiswa</p>
    <?php endif; ?>
</body>
</html>