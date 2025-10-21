<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master GudangKu</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/jquery.dataTables.min.css">
    
    <!-- Link to Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* Responsive table styling */
        .table-responsive-stack {
            display: block;
        }
        .table-responsive-stack th,
        .table-responsive-stack td {
            display: block;
            text-align: right;
        }
        .table-responsive-stack td::before {
            content: attr(data-label);
            float: left;
            font-weight: bold;
        }
        @media (min-width: 768px) {
            .table-responsive-stack td,
            .table-responsive-stack th {
                display: table-cell;
                text-align: left;
            }
            .table-responsive-stack td::before {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar and content... -->

        <main class="col-md-9 ml-sm-auto col-lg-10 px-md-4 content">
            <div class="container-fluid">
                <div class="card w-100 mb-3 bg-primary">
                  <div class="card-body">
                    <h5 class="card-title text-white">Informasi Data Barang</h5>
                  </div>
                </div>

                <div class="table-responsive">
                    <table id="example1" class="table table-responsive-stack" style="background-color: #1282b2; text-align: center; margin-bottom: 20px;">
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
                                <td data-label="No Produk"><?php echo $no++; ?></td>
                                <td data-label="Nama Produk"><?php echo $data['nama_produk']; ?></td>
                                <td data-label="Merk Produk"><?php echo $data['merk']; ?></td>
                                <td data-label="Harga Produk"><?php echo $data['harga']; ?></td>
                                <td data-label="Stok Produk"><?php echo $data['stok']; ?></td>
                                <td data-label="Aksi">
                                    <a href="formedit.php?id=<?php echo $data['no_produk'] ?>" ><i class="fa fa-pencil-square" style="background-color: orange; width: 30px; height: 30px; text-align: center; color: white;padding: 7px; border-radius: 10px;"></i></a>
                                    |
                                    <a href="proseshapus.php?id=<?php echo $data['no_produk'] ?>" onclick="return confirm('yakin ingin menghapus data ini?')"><i class="fa fa-trash" style="background-color: red; width: 30px; height: 30px; text-align: center; color: white;padding: 7px; border-radius: 10px;"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
