<?php
	session_start();
	include 'db.php';
	if($_SESSION['status_login'] != true) { 
		echo '<script>window.location="login.php"</script>';
	}
	$kategori = mysqli_query($conn , "SELECT * FROM tb_category1 WHERE category_id = '".$_GET['id']."'");
    if(mysqli_num_rows($kategori) == 0){
        echo '<script>window.location="dkategori.php"</script>';
    }
    $k = mysqli_fetch_object($kategori);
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
            <h3>Edit Data Kategori</h3>
            <div class="box">
               <form action="" method="POST">
                    <input type="text" name="nama" placeholder="Nama Kategori" class="input-control" value="<?php echo $k->category_name?>" required>
                    <input type="submit" name="submit" value="Submit" class="btn">
               </form>

               <?php
                if(isset($_POST['submit'])){
                    $nama= ucwords($_POST['nama']);

                    $update = mysqli_query($conn, "UPDATE tb_category1 SET 
                                            category_name = '".$nama."' 
                                            WHERE category_id = '".$k->category_id."'");
                    if($update){
                        echo '<script>alert("Edit Data Berhasil")</script>';
                        echo '<script>window.location="dkategori.php"</script>';
                    }else{
                        echo 'gagal'.mysqli_error($conn);
                    }
                }
              
                ?>

            </div>
        </div>
    </div>
<!-- AKHIR CONTENT -->

<!-- FOOTER -->
	<footer>
		<div class="container">
			<small>Copyright &copy; 2020 - GameShop | Satria Duta Praja</small>
		</div>
	</footer>
<!-- AKHIR FOOTER -->

</body>
</html>