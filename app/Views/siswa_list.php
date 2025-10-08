<h2>Daftar Siswa</h2>
<a href="index.php?action=create">Tambah Siswa</a>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Kelas</th><th>Aksi</th></tr>
    <?php foreach ($data as $row): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['kelas']; ?></td>
            <td>
                <a href="index.php?action=edit&id=<?= $row['id']; ?>">Edit</a> | 
                <a href="index.php?action=delete&id=<?= $row['id']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
