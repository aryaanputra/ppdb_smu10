<?php
include "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id_user DESC");
while($row = mysqli_fetch_assoc($query)){
?>
<tr>
    <td><?= $row['nama_user']; ?></td>
    <td><?= ucfirst($row['role']); ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['password']; ?></td>
    <td><?= $row['created_at']; ?></td>
    <td class="text-end">
        <a href="edit_pengguna.php?id=<?= $row['id_user']; ?>" class="btn btn-warning btn-sm"> Edit </a>
        <button class="btn btn-danger btn-sm btnHapus" data-id="<?= $row['id_user']; ?>"> Hapus </button>
    </td>
</tr>
<?php
}
?>