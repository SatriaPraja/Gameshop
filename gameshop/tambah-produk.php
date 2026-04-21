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
	<!--content-->
    <div class="section">
        <div class="container">
            <h3>Tambah Data Product</h3>
            <div class="box">
               <form action="" method="POST" enctype="multipart/form-data">
                   <select class="input-control" name="kategori" require>
                       <option value=""> ---PILIH---</option>
                       <?php
                       $kategori = mysqli_query($conn, "SELECT * FROM tb_category1 ORDER BY category_id");
                       while($r = mysqli_fetch_array($kategori)){
                       ?>
                       <option value="<?php echo $r['category_id']?>"><?php echo $r['category_name']?></option>
                       <?php }?>
                   </select>
                    <input type="text" name="nama" class="input-control" placeholder="Nama Product" require>
                    <input type="text" name="harga" class="input-control" placeholder="Harga" require>
                    <input type="file" name="gambar" class="input-control" require>
                    <textarea class="input-control" name="deskripsi" placeholder="Deskripsi"></textarea><br>
                    <select class="input-control" name="status">
                        <option value="">---PILIH---</option>
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                    <input type="submit" name="submit" value="Submit" class="btn">
               </form>
              <?php
                if(isset($_POST['submit'])){
                  //print_r($_FILES['gambar']);
                  //menampung inputan dari form
                  $kategori = $_POST['kategori'];
                  $nama = $_POST['nama'];
                  $harga = $_POST['harga'];
                  $deskripsi = $_POST['deskripsi'];
                  $status = $_POST['status'];


                  //menampung data file yang diupload
                  $filename = $_FILES['gambar']['name'];
                  $tmp_name = $_FILES['gambar']['tmp_name'];

                  $type1 = explode('.', $filename);
                  $type2 = $type1[1];

                  $newname = 'produk'.time().'.'.$type2;
                  //menampung data format file yang diizinkan
                  $tipe_diizinkan = array( 'jpg', 'jpeg', 'png', 'gif');
                  //validasi format file
                  if(!in_array($type2,$tipe_diizinkan)){
                      //jika format file tidak sesuai dengan yang ada di dalam array tipe diizinkan
                      echo '<script>alert("Format file tidak diizinkan")</script>';
                      //echo 'gagal'.mysqli_error($conn);
                  }else{
                      //jika format file sesuai dengan yang ada di dalam array tipe diizinkan

                      //proses upload file sekaligus insert ke database
                      move_uploaded_file($tmp_name,'./produk/'.$newname);

                      $insert = mysqli_query($conn, "INSERT INTO tb_product1 VALUES(
                          null,
                          '".$kategori."',
                          '".$nama."',
                          '".$harga."',
                          '".$deskripsi."',
                          '".$newname."',
                          '".$status."',
                          null
                          
                            )");
                        if($insert){
                           echo '<script>alert("simpan data berhasil")</script>';
                           echo '<script>window.location="dproduk.php"</script>';
                          
                            
                        }else{
                            echo 'gagal'.mysqli_error($conn);
                        }
                  }
                  //proses upload file sekaligus insert ke database
                }
              
              ?>
            </div>

        </div>
    </div>

    <!--Footer-->
    <footer>
		<div class="container">
			<small>Copyright &copy; 2020 - GameShop | Satria Duta Praja</small>
		</div>
	</footer>
    <script>
            CKEDITOR.replace( 'deskripsi' );
    </script>
</body>
</html>