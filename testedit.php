<?php   
include_once("koneksi.php");

$id=$_GET['id'];
//get akan menampilkan data/nilai pada URL, kemudian akan ditampung oleh action.
$query="SELECT * FROM tb_produk WHERE no_produk=".$id;

$hasil=mysqli_query($koneksi,$query);


 ?>

 
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master GudangKu</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="style-responsive1.css">
    
    <!-- Link to Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
    

    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Toggle button for small screens -->
        <div class="d-flex align-items-center justify-content-between w-100 px-3 d-md-none">
            <h5 class="mb-0" style="font-weight: bold;">Gudang<span class="text-success">Ku</span></h5>
            <button class="btn btn-toggle" type="button" onclick="toggleSidebar()">
                <i class="fa fa-bars" style="font-size: 1.5rem;"></i> <!-- Hamburger menu icon -->
            </button>
        </div>

        <!-- Sidebar -->
        <nav class="sidebar" id="mySidebar">
            <div class="position-sticky">
                <a href="formutama.php" style="text-decoration: none;">Home</a>
                <a href="datamaster.php" style="text-decoration: none;">Data Master</a>
                <a href="#clients" style="text-decoration: none;">Cetak Laporan</a>
                <a href="formlogin.php" style="text-decoration: none;">Logout</a>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ml-sm-auto col-lg-10 px-md-4 content">
            <div class="container-fluid">
                <div class="card w-100 mb-3 bg-warning">
                  <div class="card-body">
                    <h5 class="card-title ">Ubah Data Barang</h5>
                  </div>
                </div>

            <!-- form ubah data -->
            <div class="card">
              <div class="card-header">
                Silahkan ubah data barang dibawah ini
              </div>
              <div class="card-body">
                <form action="prosesedit.php" method="post">
                <?php   while ($data=mysqli_fetch_array($hasil)) { ?>
                  <fieldset>
                    <div class="form-group">
                      <label for="na-p">Nama Produk :</label>
                      <input type="text" class="form-control" name="naproduk" value="<?php echo $data['nama_produk'] ?>">
                      <small id="editHelp" class="form-text text-muted">nama produk tidak boleh kosong.</small>
                    </div>

                    <div class="form-group">
                      <label for="me-p">Merk Produk :</label>
                      <input type="text" class="form-control" name="meproduk" value="<?php echo $data['merk'] ?>" >
                      <small id="editHelp" class="form-text text-muted">merk produk tidak boleh kosong.</small>
                    </div>
                    

                    <div class="form-group">
                      <label for="ha-p">Harga Produk :</label>
                      <input type="text" class="form-control" name="haproduk" value="<?php echo $data['harga'] ?>">
                      <small id="editHelp" class="form-text text-muted">harga produk tidak boleh kosong.</small>
                    </div>
                    <div class="form-group">
                      <label for="st-p">Stok Barang :</label>
                      <input type="text" class="form-control" name="seproduk" value="<?php echo $data['stok'] ?>">
                    </div>
                </fieldset>
                
                <div class="tombol" style=" text-align: right;">
                    <input type="hidden" name="id" value="<?php echo $data['no_produk'] ?>">
                    <button type="button" class="btn btn-secondary" style="width:100px;"><a href="datatest2.php" style="text-decoration:none; color:white;">Batal</a></button>
                    <button type="submit" class="btn btn-primary " value="Simpan" style="width:100px;">Simpan</button>
                    <!-- <input type="submit" value="Simpan" style="color: white; background-color: #1282b2; width: 200px; height: 40px; border-radius: 20px 20px 20px 20px; font-size: 20px; margin-bottom: 20px; "> -->
                </div>
                 <?php } ?>
                </form>
              </div>
            </div>

                
            </div>
        </main>
             
        

    </div>
</div>

<!-- Bootstrap JS and others -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- DataTables script -->
<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById("mySidebar").classList.toggle("show");
    }
</script>




</body>
</html>
