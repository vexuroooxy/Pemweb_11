<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = htmlspecialchars($_POST['name']);
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $query = "INSERT INTO diaz_tbtugas11 (name, username, password) VALUES ('$name', '$username', '$password')";

    if (mysqli_query($koneksi, $query)){
        echo "<script>
            alert('Data user berhasil ditambahkan.');
            window.location = 'index.php';
            </script>";
    }else{
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
</head>
<body>
    <h2>Tambah</h2>
    <form action="tambah-user.php" method="post">
        <label>Nama:</label>
        <input type="text" name="name" required><br><br>
        <label>Username:</label>
        <input type="text" name="username" required><br><br>
        <label>Password:</label>
        <input type="password" name="password" required><br><br>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>