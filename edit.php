<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['userID'])){
	header('Location: login.php');
}

$query = mysqli_query($connect, "SELECT * from pemesanan where pesanID = '{$_GET['id']}'" );
$data = mysqli_fetch_assoc($query);

if(isset($_GET['aksi']) && $_GET['aksi']== 'simpan'){
	$queryHarga=mysqli_query($connect,"SELECT harga from films where filmID='{$_POST['filmID']}'");
	$film=mysqli_fetch_assoc($queryHarga);
	$jumlah=$_POST['jumlah'];
	$total=$film['harga'] * $jumlah;
	mysqli_query($connect, "UPDATE pemesanan SET nama='{$_POST['nama']}', email='{$_POST['email']}',filmID='{$_POST['filmID']}',jumlah='{$_POST['jumlah']}',kursi='{$_POST['kursi']}', total='$total' where pesanID = '{$_GET['id']}'" );

	header('Location: invoice.php');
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
        	<form action="edit.php?aksi=simpan&id=<?=$data['pesanID']?>" method="POST">
				<table>
					<tr>
						<td>Nama</td>
						<td>   :   </td>
						<td>
							<input type="text" name="nama" value="<?=$data['nama']?>">
						</td>
					</tr>
					<tr>
						<td>Email</td>
						<td>   :   </td>
						<td>
							<input type="text" name="email" value="<?=$data['email']?>">
						</td>
					</tr>
					<tr>
						<td>Film</td>
						<td>   :   </td>
						<td>
							<input type="text" name="filmID" value="<?=$data['filmID']?>">
						</td>
					</tr>
					<tr>
						<td>Jumlah</td>
						<td>   :   </td>
						<td>
							<input type="number" name="jumlah" value="<?=$data['jumlah']?>">
						</td>
					</tr>
						<td>Kursi</td>
						<td>   :   </td>
						<td>
							<input type="text" name="kursi" value="<?=$data['kursi']?>">
						</td>
					</tr>

				</table>
			<button type="submit" class="btn-submit">Simpan</button>
        	</form>
		
    </div>
</body>
</html>