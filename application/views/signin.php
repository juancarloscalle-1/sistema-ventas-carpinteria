<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Sistema de Gestión - Carpintería Quiruchi">
  <meta name="author" content="Proyecto de Grado">
  <title>Carpintería Quiruchi - Login</title>

  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <!-- Sweet Alert 2 CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/sweetalert2/sweetalert2.min.css" type="text/css">
  <!-- Argon CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/argon.css?v=1.2.0" type="text/css">
  <!-- Custom CSS (si tienes uno para login) -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/login.css" type="text/css">
</head>

<body class="signinn" style="
    background-image: url('<?php echo base_url(); ?>assets/img/fondolog.jpeg');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed;
">

<div class="d-flex justify-content-center align-items-center min-vh-100">
  <div class="col-lg-4 col-md-6 col-sm-8"> <!-- <-- aquí ajustamos -->
    <div class="card bg-gradient-warning border-0 mb-0 shadow-lg">
      <div class="card-body px-lg-5 py-lg-5">
        <div class="text-center text-dark mb-4">
          <h2><strong>Bienvenido a Carpintería Quiruchi</strong></h2>
        </div>
        <div class="text-center">
          <img src="<?php echo base_url(); ?>assets/img/imgct.png" alt="Logo Carpintería" style="width: 120px; margin-bottom: 20px;">
        </div>
        <form role="form" action="<?php echo base_url(); ?>Signin/signIn" method="post" class="pt-2">
          <div class="form-group mb-3">
            <div class="input-group input-group-merge input-group-alternative">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="ni ni-email-83"></i></span>
              </div>
              <input class="form-control" name="email" placeholder="Correo electrónico" type="email" required>
            </div>
          </div>
          <div class="form-group">
            <div class="input-group input-group-merge input-group-alternative">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
              </div>
              <input class="form-control" name="password" placeholder="Contraseña" type="password" required>
            </div>
          </div>
          
          <div class="text-center">
            <button type="submit" class="btn btn-success mt-3">Iniciar Sesión</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


  <!-- Scripts -->
  <script src="<?php echo base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery-scroll-lock/jquery.scrollLock.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/sweetalert2/sweetalert2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/argon.js?v=1.2.0"></script>

</body>

</html>
