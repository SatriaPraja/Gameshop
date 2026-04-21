<?php
    include 'db.php';
    if(isset($_GET['idk'])){
        $delete = mysqli_query($conn, "DELETE FROM tb_category1 WHERE category_id = '".$_GET['idk']."'");
        echo '<script>window.location="dkategori.php"</script>';
    }

    if(isset($_GET['idp'])){
        $produk  = mysqli_query($conn, "SELECT product_image FROM tb_product1 WHERE product_id = '".$_GET['idp']."' ");
        $p = mysqli_fetch_object($produk);

        unlink('./produk/'.$p->product_image);

        $delete = mysqli_query($conn , "DELETE FROM tb_product1 WHERE product_id = '".$_GET['idp']."' ");
        echo '<script>window.location="dproduk.php"</script>';

    }
?>