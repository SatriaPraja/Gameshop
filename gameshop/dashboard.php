<?php
	include 'db.php';
	session_start();
	if($_SESSION['status_login'] != true) { 
		echo '<script>window.location="login.php"</script>';
	}
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="stylesheet" type="img" href="img/bg.png">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<meta charset="utf-8">
	<meta name="viewport" content="widht-device-widht, initial-scale=1">
	<title>GameShop</title>
</head>
<body>

<!-- HEADER -->
	<header>
		<div class="container">
			<h1><a href="dashboard.php">GameShop</a></h1>
			<ul>
				<li><a href="dashboard.php">Dashboard</a></li>
				<li><a href="profil.php">Profil</a></li>
				<li><a href="dkategori.php">Data Kategori</a></li>
				<li><a href="dproduk.php">Data Produk</a></li>
				<li><a href="keluar.php">Keluar</a></li>
			</ul>
		</div>
	</header>
<!-- AKHIR HEADER -->

<!-- CONTENT -->
	<div class="section">
		<div class="container">
			<h1>Dashboard</h1>
			<div class="box">
				<h1>Selamat Datang Satria</h1>
			</div>
		</div>
	</div>
<!-- AKHIR CONTENT -->

<!-- FOOTER -->
	<footer>
		<div class="container">
			<small>Copyright &copy; 2020 - GameShop</small>
		</div>
	</footer>
<!-- AKHIR FOOTER -->

</body>
</html>