<?php
// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = htmlspecialchars($_POST['nama']);
    $id       = htmlspecialchars($_POST['id']);
    $password = htmlspecialchars($_POST['password']);
    $telp     = htmlspecialchars($_POST['telp']);
    $email    = htmlspecialchars($_POST['email']);
    ?>
    
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Data Diri</title>
        <style>
            table {
                border-collapse: collapse;
                width: 50%;
                margin: 20px 0;
            }
            table, th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
        </style>
    </head>
    <body>
        <h2>Data yang Anda Masukkan:</h2>
        <table>
            <tr>
                <th>Nama</th>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <th>ID</th>
                <td><?php echo $id; ?></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><?php echo $password; ?></td>
            </tr>
            <tr>
                <th>No. Telp</th>
                <td><?php echo $telp; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $email; ?></td>
            </tr>
        </table>
        <a href="index.php">Kembali ke Form</a>
    </body>
    </html>

<?php
} else {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Data Diri</title>
</head>
<body>
    <h1>Selamat Datang di XAMPP!</h1>
    <h3>Silakan isi data diri Anda:</h3>
    <form method="post" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>
        
        <label>ID:</label><br>
        <input type="text" name="id" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <label>No. Telp:</label><br>
        <input type="text" name="telp" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <input type="submit" value="Kirim">
    </form>
</body>
</html>
<?php
}
?>
