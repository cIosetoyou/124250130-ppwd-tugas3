<?php
include 'koneksi.php';
$query = mysqli_query($connect, "SELECT * FROM pemesanan ORDER BY pesanID DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

if(isset($_GET['aksi'])&& $_GET['aksi']=='hapus'){
	mysqli_query($connect,"DELETE FROM pemesanan where pesanID = '{$_GET['id']}'");
	header('Location: berhasil.php?aksi=hapus');
}


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>invoice</title>

	<link rel="stylesheet" type="text/css" href="style.css">

	<style>
		body{
			display: flex;  
	  		justify-content: center;  
	  		align-items: center;
            background-color: var(--secondary-color);
		}
	</style>
</head>
<body>
    <div class="form-container">
        <div class="title">
            <h1>Invoice Pemesanan Tiket</h1>
        </div>
			<table>
				<tr>
					<td>Nama</td>
					<td>   :   </td>
					<td><?=$data['nama']?></td>
				</tr>
				<tr>
					<td>Email</td>
					<td>   :   </td>
					<td><?=$data['email']?></td>
				</tr>
				<tr>
					<td>Film</td>
					<td>   :   </td>
					<td><?=$data['filmID']?></td>
				</tr>
				<tr>
					<td>Jumlah</td>
					<td>   :   </td>
					<td><?=$data['jumlah']?></td>
				</tr>
					<td>Kursi</td>
					<td>   :   </td>
					<td><?=$data['kursi']?></td>
				</tr>
				<tr>
					<td>Pembayaran</td>
					<td>   :   </td>
					<td><?=$data['pembayaran']?></td>
				</tr>
				<tr>
					<td>Total Bayar</td>
					<td>   :   </td>
					<td><?=$data['total']?></td>
				</tr>
			</table>
		<a href="edit.php?id=<?=$data['pesanID']?>">
			<button class="btn-submit">Edit</button>
			</a>
		<a href="invoice.php?aksi=hapus">
			<button class="btn-submit">Hapus</button>
			</a>
		<a href="form_pesan.php">
			<button class="btn-submit">Pesan Lagi</button>
			</a>
    </div>
</body>
</html>