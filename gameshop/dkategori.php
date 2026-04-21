<?php
	session_start();
	include 'db.php';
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
			<h3>Data Kategori</h3>
			<div class="box">
				<p><a href="tambah-kategori.php">Tambah Kategori</a></p>
				<table border="1" cellspacing="0" class="table">
					<thead>
						<tr>
							<th width="60px">No</th>
							<th>Kategori</th>
							<th width="150px">Aksi</th>
						</tr>
					</thead>
					<tbody>

						<?php
                            $no = 1;
                            $kategori = mysqli_query($conn , "SELECT * FROM tb_category1 ORDER BY category_id DESC");
                            if(mysqli_num_rows($kategori)>0){

                            
                            while($row = mysqli_fetch_array($kategori)){

                            
                        ?>
                        <tr>
                            <td><?php echo $no++ ?></td>
                            <td><?php echo $row['category_name']?></td>
                            <td>
                                <a href="edit-kategori.php?id=<?php echo $row['category_id']?>">
                                Edit</a> || <a href="proses-hapus.php?idk=<?php echo $row['category_id']?>" onclick="return confirm('Yakin ingin Hapus?')">Hapus</a>
                            </td>
                        </tr>
                            <?php }}else{?>
                                <tr>
                                    <td colspan="3">Data Kosong!</td>
                                </tr>
                        <?php } ?>
					</tbody>
				</table>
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