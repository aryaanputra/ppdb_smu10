<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id_user DESC");

while($row = mysqli_fetch_assoc($query)){
?>

<tr>
    <td><?= $row['nama_user']; ?></td>
    <td><?= $row['role']; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['password']; ?></td>
    <td><?= $row['created_at']; ?></td>

    <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
    </td>
</tr>

<?php
}
?>