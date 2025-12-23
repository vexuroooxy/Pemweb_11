<?php
include 'koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM diaz_tbtugas11");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
</head>
<body>

<div class="bg-text" style="background-color: #f2f2f2; padding: 50px 0; border-radius: 10px; width: 60%; margin: auto; margin-top: 10rem;">
    <table width="50%" border="1" cellspacing="0" cellpadding="8" align="center" style="font-size:1.2rem;">
        <tr align="center">
            <th>Nama</th>
            <th>Username</th>
            <th>Password</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($diaz_data = mysqli_fetch_array($result)) {
        ?>
        <tr align="center">
            <td><?php echo $diaz_data['name']; ?></td>
            <td><?php echo $diaz_data['username']; ?></td>
            <td><?php echo $diaz_data['password']; ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr align="center">
            <td colspan="3">Belum ada data user</td>
        </tr>
        <?php } ?>
    </table>
</div>
<br>
<div style="text-align: center;">
    <a href="tambah-user.php" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; font-size: 1.2rem;">Tambah User</a>
</div>

</body>
</html>
