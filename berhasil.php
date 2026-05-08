<?php
session_start();
    if(!isset($_SESSION['userID'])){
    header('Location: login.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thankyou</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body{
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--inner-color);
        }
    </style>
</head>
<body>

<?php if(isset($_GET['aksi'])&&$_GET['aksi']=='hapus'):?>
        <h1>Pesanan berhasil dihapus!</h1>
        <p>Pengembalian biaya tiket selanjutnya akan dikirimkan melalui email <br>Cek email secara berkala!</p>
                <a href="dashboard.php">
            <button class="btn-submit">Dashboard</button>
            </a>
                            <a href="logout.php">
            <button class="btn-submit">logout</button>
            </a>

<?php else:?>
    <div class="info">
        <h1>Pemesanan tiket berhasil!</h1>
        <p>Tiket selanjutnya akan dikirimkan melalui email <br>Cek email secara berkala!</p>
                <a href="invoice.php">
            <button class="btn-submit">Lihat invoice</button>
            </a>
                        </a>
                            <a href="logout.php">
            <button class="btn-submit">logout</button>
            </a>
    </div>

<?php endif; ?>



</body>