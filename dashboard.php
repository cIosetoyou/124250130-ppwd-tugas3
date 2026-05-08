<?php
include 'koneksi.php';
$query = mysqli_query($connect, "SELECT * from films" );

session_start();
if(!isset($_SESSION['userID'])){
	header('Location: login.php');
}

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bioskop - Masuk ke Dalam Dunia Film</title>

    <link rel="stylesheet" type="text/css" href="style.css">

<style>
	body{
		background-color: var(--inner-color);
	}
</style>

</head>
<body>
	<div class="container">
		<div class="dash-head">
			<h1>Cinemas</h1>
			<p>Masuk ke dalam skenario yang tak pernah terbayangkan!.</p>
		</div>
    <br>
    <div class="section-title">Now Playing</div>
    	<div class="movie-grid">
    			<?php while($data=mysqli_fetch_assoc($query)): ?>
    		<div class="movie-card">
	    			<img src="<?=$data['gambar']?>" class="movie-poster">
	    			<div class="movie-info">
	    				<h3><?=$data['nama']?></h3>
	    				<p class="genre"><?=$data['genre']?></p>
	    				<p class="details">± <?=$data['durasi']?></p>
	    				<p class="details">Tayang pukul <?=$data['tayang']?> WIB</p>
	    				<p class="description"><?=$data['deskripsi']?></p>
	    				<p class="price">Rp<?=$data['harga']?></p>
	    			</div>
    		</div>
    			<?php endwhile;?>
    	</div>
    	<div class="btn">
    		<a href="form_pesan.php">
    			<button class="btn-pesan">Pesan Sekarang</button>
    		</a>
    		
    	</div>
	</div>
</body>