<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>Carpinteria Quiruchi</title>

  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <!-- Sweet Alert 2 CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/sweetalert2/sweetalert2.min.css" type="text/css">
  <!-- Argon CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/argon.css?v=1.2.0" type="text/css">
  <!-- App CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/app.css" type="text/css">
  
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/stilos.css" type="text/css">

  <!-- Custom CSS -->
</head>

<body class="signin">
  <!-- Sidenav -->
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scroll-wrapper scrollbar-inner">
      <!-- Brand -->
      <div class="sidenav-header align-items-center">
        <a class="navbar-brand" href="javascript:void(0)">
          <img src="<?php echo base_url(); ?>/assets/img/logoct.png" class="navbar-brand-img" alt="...">
        </a>
      </div>
      <div class="navbar-inner">
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
          <!-- Nav items -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link nav-dashboard" href="<?php echo base_url(); ?>dashboard">
                <i class="ni ni-tv-2 text-default"></i>
                <span class="nav-link-text">Inicio</span>
              </a>
            </li>

            <!-- Productos con Submenú -->
            <li class="nav-item">
              <a class="nav-link nav-product collapsed" href="#navbar-productos" data-toggle="collapse" role="button"
                aria-expanded="false" aria-controls="navbar-productos">
                <i class="ni ni-box-2 text-default"></i>
                <span class="nav-link-text">Productos</span>
              </a>
              <div class="collapse" id="navbar-productos">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>productos" class="nav-link nav-product">
                      <i class="ni ni-box-2 text-default"></i>
                      <span class="nav-link-text">Todos los Productos</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>categorias" class="nav-link nav-category">
                      <i class="ni ni-tag text-default"></i>
                      <span class="nav-link-text">Categorías</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <!-- Other nav items -->
            <li class="nav-item">
              <a class="nav-link nav-client" href="<?php echo base_url(); ?>clientes">
                <i class="ni ni-single-02 text-default"></i>
                <span class="nav-link-text">Clientes</span>
              </a>
            </li>
            <?php if ($this->session->userdata('rol') === 'Administrador'): ?>
            <li class="nav-item">
              <a class="nav-link nav-user" href="<?php echo base_url(); ?>usuarios">
                <i class="ni ni-circle-08 text-default"></i>
                <span class="nav-link-text">Usuarios</span>
              </a>
            </li>
            <?php endif; ?>
           <li class="nav-item">
              <a class="nav-link nav-sale" href="<?php echo base_url(); ?>ventas">
                <i class="ni ni-cart text-default"></i>
                <span class="nav-link-text">Ventas</span>
              </a>
            </li>

             <!-- Reportes with Submenu -->
            <li class="nav-item">
              <a class="nav-link nav-report collapsed" href="#navbar-reportes" data-toggle="collapse" role="button"
                aria-expanded="false" aria-controls="navbar-reportes">
                <i class="ni ni-chart-bar-32 text-default"></i>
                <span class="nav-link-text">Reportes</span>
              </a>
              <div class="collapse" id="navbar-reportes">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>reporte/ventas_por_fechas" class="nav-link nav-report">
                      <i class="ni ni-calendar-grid-58 text-default"></i>
                      <span class="nav-link-text">Ventas por Fechas</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>reporte/productos_mas_vendidos" class="nav-link nav-report">
                      <i class="ni ni-chart-pie-35 text-default"></i>
                      <span class="nav-link-text">Productos Más Vendidos</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>reporte/clientes_fieles" class="nav-link nav-report">
                      <i class="ni ni-single-02 text-default"></i>
                      <span class="nav-link-text">Clientes Más Fieles</span>
                    </a>
                  </li> 
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>reporte/productos_mas_vendidos_por_categoria" class="nav-link nav-report">
                      <i class="ni ni-chart-pie-35 text-default"></i>
                      <span class="nav-link-text">Productos Vendidos por Categoria</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Optional: Add any necessary JavaScript files for functionality -->
</body>

</html>
