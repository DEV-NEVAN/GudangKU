<?php   
include_once("koneksi.php");
$no=1;
$query = "SELECT * FROM tb_produk";

$hasil = mysqli_query($koneksi,$query);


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
                <a href="formutama.php" style="text-decoration: none;"><i class="fa fa-home mr-4"></i>Home</a>
                <a href="datamaster.php" style="text-decoration: none;"><i class="fa fa-server mr-4"></i>Data Master</a>
                <a href="cetakbarang.php" style="text-decoration: none;"><i class="fa fa-print mr-4"></i>Cetak Laporan</a>
                <a href="formlogin.php" style="text-decoration: none;"><i class="fa fa-sign-out mr-4"></i>Logout</a>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ml-sm-auto col-lg-10 px-md-4 content">
            <div class="container-fluid">
                <div class="card w-100 mb-3 bg-primary">
                  <div class="card-body">
                    <h5 class="card-title text-white">Informasi Data Barang</h5>
                  </div>
                </div>

                <!-- Add table -->
                <div class="table-responsive-stack"> <!-- Perbaikan agar tabel responsif -->
                    <ol class="breadcrumb Tambah">
                    <li class="breadcrumb-item active" data-toggle="modal" data-target="#exampleModal" style="color: #32CD32;"><i class="fa fa-plus" style="margin-right: 10px;"></i>Tambah</li>
                    </ol>

                    <table id="example1" class="table table-striped table-responsive-stack" style="background-color: #1282b2; text-align: center; margin-bottom: 20px;">
                        <thead style="border: 2px solid; border-color: #1282b2;">
                            <tr style="color: white;">
                                <th>No Produk</th>
                                <th>Nama Produk</th>
                                <th>Merk Produk</th>
                                <th>Harga Produk</th>
                                <th>Stok Produk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($data = mysqli_fetch_array($hasil)) { ?>
                            <tr>
                                <td scope="row" data-label="No Produk"><?php echo $no++; ?></td>
                                <td data-label="Nama Produk"><?php echo $data['nama_produk']; ?></td>
                                <td data-label="Merk Produk"><?php echo $data['merk']; ?></td>
                                <td data-label="Harga Produk"><?php echo $data['harga']; ?></td>
                                <td data-label="Stok Produk"><?php echo $data['stok']; ?></td>
                                <td data-label="Aksi">
                                    <div class="submit">
                                        <a href="testedit.php?id=<?php echo $data['no_produk'] ?>"><i class="fa fa-pencil-square" style="background-color: orange; width: 30px; height: 30px; text-align: center; color: white;padding: 7px; border-radius: 10px;"></i></a>
                                        |
                                        <a href="proseshapus.php?id=<?php echo $data['no_produk'] ?>" onclick="return confirm('yakin ingin menghapus data ini?')"><i class="fa fa-trash" style="background-color: red; width: 30px; height: 30px; text-align: center; color: white;padding: 7px; border-radius: 10px;"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot style="color: white;">
                            <th>No Produk</th>
                            <th>Nama Produk</th>
                            <th>Merk Produk</th>
                            <th>Harga Produk</th>
                            <th>Stok Produk</th>
                            <th>Aksi</th>
                        </tfoot>
                    </table>                  
                </div>
            </div>
        </main>

<!--bagian modal tambah-->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <i class="fa fa-plus-circle fa-3x" style="margin-right: 20px; color: #00FF7F;"></i>
                <h5 class="modal-title" id="exampleModalLabel" style="margin-top: 7px;">Tambah Barang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
             </button>
            </div>
            <div class="modal-body">
            <form action="prosestbh2.php" method="POST">
                  <fieldset>
                    <legend>  
                        <h5>silahkan isi form dibawah ini </h5>
                    </legend>
                    <div class="form-group">
                      <label for="exampleInputtambah1">Nama Produk :</label>
                      <input type="text" class="form-control" name="naproduk" id="exampleInputtamabah1" aria-describedby="tambahHelp" placeholder="Masukan Nama Produk">
                      <small id="tambahHelp" class="form-text text-muted">nama produk tidak boleh kosong.</small>
                    </div>

                    <div class="form-group">
                      <label for="exampleInputtambah1">Merk Produk :</label>
                      <input type="text" class="form-control" name="meproduk" id="exampleInputtambah1" aria-describedby="tambahHelp" placeholder="Masukan merk Produk">
                      <small id="tambahHelp" class="form-text text-muted">merk produk tidak boleh kosong.</small>
                    </div>
                    

                    <div class="form-group">
                      <label for="exampleInputPassword1">Harga Produk :</label>
                      <input type="text" class="form-control" name="haproduk" id="exampleInputPassword1" placeholder="Masukan Harga Produk">
                      <small id="tambahHelp" class="form-text text-muted">harga produk tidak boleh kosong.</small>
                    </div>
                    <div class="form-group">
                      <label for="exampleSelect1">Stok Produk :</label>
                       <input type="text" class="form-control" name="seproduk" id="exampleInputtambah1" aria-describedby="tambahHelp" placeholder="Masukan Stok Produk">
                    </div>
                    
                  </fieldset>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 10px;">Close</button>
                    <input type="submit" value="Simpan" style="background-color: #1282b2; height: 35px; border-radius:10px; color: white; font-size: 15px;">

                </div>
              </form>
                
            </div>
          </div>
        </div>


        <!--bagian notif berhasil modal-->
        <?php if (isset($_SESSION['modal'])) : ?>
        <div class="modal fade" id="mymodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel" style="margin-left: 30px; ">
                    <strong><?php echo $_SESSION['modal']; ?></strong></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
             </button>
            </div>
            <div class="modal-body">

                
                <center><i class="fa fa-check-circle fa-4x" style="color: green;"></i></center>
            </div>
            
            </div>
          </div>
        </div>
        <?php 
        unset($_SESSION['modal']);
        endif
         ?>
         <!--tutup notif berhasil-->

        <!--bagian notif gagal modal hapus-->
        <?php if (isset($_SESSION['modalg'])) : ?>
        <div class="modal fade" id="mymodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel" style="margin-left: 30px; ">
                    <strong><?php echo $_SESSION['modalg']; ?></strong></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
             </button>
            </div>
            <div class="modal-body">
                <center><i class="fa fa-times-circle fa-4x" style="color: red;"></i></center>
            </div>
            
            </div>
          </div>
        </div>
        <?php 
        unset($_SESSION['modalg']);
        endif
         ?>
        <!-- tutup notif gagal-->   
             
        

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
    $(document).ready(function() {
        $('#example1').DataTable();
    });

    function toggleSidebar() {
        document.getElementById("mySidebar").classList.toggle("show");
    }
</script>

<script>
        $('#mymodal').modal('show')
    </script>


</body>
</html>
