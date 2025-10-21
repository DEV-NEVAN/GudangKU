<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>form login</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/jquery.dataTables.min.css">
</head>
<style>
	body{
		background-color: #1282b2;
	}
</style>
<body>
	

	<!-- bagian login -->
	<div class="container-fluid">
		<div class="row">
		<div class="col d-flex justify-content-center">
			<img src="IMG/logo-gudang-remove.png" alt="logo-gambar" style="margin-top: -50px;">
		</div>
		<div class="col d-flex justify-content-center">
			<div class="card " style="width: 35rem; height:35rem; margin-top: 100px; border-radius: 10px 10px 10px 10px;">
			  <div class="card-body">
			  	<h3 class="text-primary text-center mt-3" style="font-weight:bold;">Gudang <span class="text-success">Ku</span></h3>
			  	<hr>
			    <p class="card-title mt-4">Silahkan Login</p>
			    <!-- bagian form login -->
				    <form style="text-align: center;" action="proseslogin.php" method="post">
						  <fieldset>
						    
						    <div class="form-group mb-4">
						     <div class="input-group mb-3">
						      <div class="input-group-prepend" >
						        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px;"><i class="fa fa-user"></i></span>
						      
						    </div>
						      <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Username" style="border-radius:0px 25px 25px 0px;" name="user1">
						      </div>
						    </div>
						    <div class="form-group">
						      <div class="input-group mb-3">
						      <div class="input-group-prepend" >
						        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px;"><i class="fa fa-lock"></i></span>
						      </div>
						    
						      <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" style="border-radius: 0px 25px 25px 0px;" name="pass1">
						  		</div>
						    </div>
						</fieldset>
						<!-- bagian alert notification -->
						<?php if (isset($_SESSION['alert'])) : ?>
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
						    <span aria-hidden="true">&times;</span>
						  </button>
						  <strong><?php echo $_SESSION['alert']; ?></strong>
						</div>
						<?php 
							unset($_SESSION['alert']);
						endif
						 ?>
						<!-- tutup alert -->
						<button type="submit" name="submit" class="btn btn-primary mt-3" value="login" style="margin-bottom: 20px; width: 200px; border-radius:  25px">Login</button>
						<br>
						<!-- <input type="submit" name="submit" class="masuk" value="Login"  > -->
						<button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#exampleModal" style="margin-bottom: 20px; width: 200px; border-radius:  25px">Registrasi</button>
						<p>forget <a href="#">username / password ?</a></p>
						</form>
						<!-- tutup form -->


		<!-- modal regis-->
		<div class="modal" tabindex="-1" id="exampleModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-user-plus fa-2x text-success mr-3"></i>Modal title 
		        </h5>
		        
		      </div>
		      <div class="modal-body">
		      	<form action="prosesregis.php" method="post">
				  <fieldset>
				    <div class="form-group">
				    	<div class="input-group mb-3">
					      <div class="input-group-prepend" >
					        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px; width: 40px;"><i class="fa fa-user"></i></span>
					      </div>
				      <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Username" name="userreg" style="border-radius: 0px 25px 25px 0px;">
				      </div>
				    </div>

				    <div class="form-group">
				    <div class="input-group mb-3">
				      <div class="input-group-prepend" >
				        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px; width: 40px;"><i class="fa fa-envelope"></i></span>
				      </div>
				      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Email Address" name="emailreg" style="border-radius: 0px 25px 25px 0px;">
				    </div>
				    </div>

				    <div class="form-group">
				    <div class="input-group mb-3">
				      <div class="input-group-prepend" >
				        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px; width: 40px;"><i class="fa fa-unlock-alt"></i></span>
				      </div>
				      <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="passreg1" style="border-radius: 0px 25px 25px 0px;">
				    </div>
					</div>

				    <div class="form-group" style="margin-bottom: 20px;">
				    <div class="input-group mb-3">
				      <div class="input-group-prepend" >
				        <span class="input-group-text" style="border-radius: 25px 0px 0px 25px; width: 40px;"><i class="fa fa-lock"></i></span>
				      </div>
				      <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Re-Password" name="passreg2" style="border-radius: 0px 25px 25px 0px;">
				    </div>
					</div>

				</fieldset>
				<center>
				<button type="submit" class="btn btn-primary" value="Simpan" style="margin-bottom: 20px; width: 195px; border-radius:  25px">Simpan</button>
				<!-- <input type="submit" class="masuk" value="Simpan"  > -->
				<p>Back to <a href="formlogin.php">Login</a></p>
				</center>
				</form>

		      </div>
		      
		    </div>
		  </div>
		</div>

			  </div>
			</div>
		</div>
	</div>
	</div>
	


	<script src="js/jquery-3.4.1.slim.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/popper.min.js"></script>
	
</body>
</html>