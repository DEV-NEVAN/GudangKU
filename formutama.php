<?php   
include_once("koneksi.php");
$no=1;
$querystok = "SELECT SUM(stok) AS total_stok FROM tb_produk";
$querymerk = "SELECT COUNT(DISTINCT merk) AS total_merk FROM tb_produk";

$hasilstok = mysqli_query($koneksi,$querystok);
$hasilmerk = mysqli_query($koneksi,$querymerk);

$datastok = mysqli_fetch_assoc($hasilstok);
$datamerk = mysqli_fetch_assoc($hasilmerk);

$total_stok = $datastok['total_stok'];
$total_merk = $datamerk['total_merk'];


 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Sidebar with Name and Toggle</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="style-responsive1.css">
    
    <!-- Link to Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link to Bootstrap Icons (for hamburger menu icon) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Styling for the sidebar */
        .sidebar {
            height: 100vh; /* Full height */
            background-color: #1282b2; /* Sidebar background color */
            padding-top: 20px;
        }
        .sidebar a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
        }
        .sidebar a:hover {
            border-radius: 10px 10px 10px 10px;
            background-color: #9fc5e8;
            color: white;
        }
        .content {
            padding: 20px;
        }
        /* Style for the button (transparent or white) */
        .btn-toggle {
            background-color: transparent; /* Make button transparent */
            border: none; /* Remove border */
        }
        .btn-toggle-white {
            background-color: white; /* Make button white */
            border: none; /* Remove border */
        }
        /* Responsive for small screens */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Toggle button with name (Visible only on small screens) -->
        <div class="d-flex align-items-center justify-content-between w-100 px-3 d-md-none">
            <h5 class="mb-0" style="font-weight: bold;">Gudang<span class="text-success">Ku</span></h5>
            <button class="btn btn-toggle" type="button" data-toggle="collapse" data-target=".sidebar" aria-expanded="false" aria-controls="sidebar">
                <i class="bi bi-list" style="font-size: 1.5rem;"></i> <!-- Hamburger menu icon -->
            </button>
        </div>

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky">
                <a href="formutama.php" style="text-decoration: none;"><i class="fa fa-home mr-4"></i>Home</a>
                <a href="datamaster.php" style="text-decoration: none;"><i class="fa fa-server mr-4"></i>Data Master</a>
                <a href="cetakbarang.php" style="text-decoration: none;"><i class="fa fa-print mr-4"></i>Cetak Laporan</a>
                <a href="formlogin.php" style="text-decoration: none;"><i class="fa fa-sign-out mr-4"></i>Logout</a>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ml-sm-auto col-lg-10 px-md-4 content">
            
            <img src="IMG/b4.png" class="img-fluid mb-3" alt="..." width="100%" style="border-radius: 10px 10px 10px 10px;">
            
        <!--card statistik barang  -->
        <div class="container-fluid">
            <div class="row">
            <div class="col">
                <div class="card mb-3 border-primary" style="max-width: 540px;">
                  <div class="row g-0">
                    <div class="col-md-4">
                      <img src="IMG/boxes.png" class="img-fluid mt-4 ml-4 mb-3" alt="icon-gambar" width="75" height="75">
                    </div>
                    <div class="col-md-8">
                      <div class="card-body bg-primary ">
                        <h5 class="card-title">JUMLAH BARANG</h5>
                        <h1>
                            <?php echo $total_stok; ?>
                        </h1>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-3 border-success" style="max-width: 540px;">
                  <div class="row g-0">
                    <div class="col-md-4">
                      <!-- <img src="..." class="img-fluid rounded-start" alt="..."> -->
                      <img src="IMG/scale.png" class="img-fluid mt-4 ml-4 mb-3" alt="icon-gambar" width="75" height="75">
                    </div>
                    <div class="col-md-8">
                      <div class="card-body bg-success ">
                        <h5 class="card-title">BARANG MASUK</h5>
                        <h1> <?php echo $total_merk; ?></h1>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="col">
                <div class="card mb-3 border-warning" style="max-width: 540px;">
                  <div class="row g-0">
                    <div class="col-md-4">
                      <!-- <img src="..." class="img-fluid rounded-start" alt="..."> -->
                      <img src="IMG/delivery-man.png" class="img-fluid mt-4 ml-4 mb-3" alt="icon-gambar" width="75" height="75">
                    </div>
                    <div class="col-md-8">
                      <div class="card-body bg-warning ">
                        <h5 class="card-title">BARANG KELUAR</h5>
                        <h1>50</h1>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
        </div>
        
            
        <!-- tutup card-->
            <h2 class="mt-3">Selamat datang diwebsite GudangKu</h2>
            <p>Website GudangKu merupakan tempat menyimpan barang dan tempat untuk mengirim barang anda sesuai dengan keinginan anda</p>
           
        </main>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
