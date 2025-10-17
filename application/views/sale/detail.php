<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Recibo de Venta</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item">
                <a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a>
              </li>
              <li class="breadcrumb-item">
                <a href="<?php echo base_url(); ?>ventas">Ventas</a>
              </li>
              <li class="breadcrumb-item active">Detalle</li>
            </ol>
          </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
          <a id="print" class="btn btn-secondary text-default">Imprimir</a>
          <a href="<?php echo base_url(); ?>ventas" class="btn btn-secondary text-default">Volver</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12 col-auto">
      <div class="card">
        <div class="card-body position-relative">
          <div class="card margen-llamativo">
            <div class="card-body position-relative">
              <br><br>
              <div class="card-header border-0">
                <h1 class="text-center title-recibo">Recibo</h1>
                <div class="row">
                  <div class="col-lg-7 col-7">
                    <h5 class="h3">Detalles del Recibo</h5>
                    <h5>Dirección: <span class="font-weight-light">Av.</span></h5>
                    <h5>Teléfono: <span class="font-weight-light">74657583</span></h5><br>
                  </div>
                  <div class="col-lg-5 col-5 text-right">
                    <img height="60" src="<?php echo base_url(); ?>/assets/img/logoct.png" alt="Logo" class="rounded-image">
                  </div>
                  <div class="col-lg-6 col-md-6 col-6">
                    <h5 class="h3"></h5>
                    <h5><span class="font-weight-light"></span></h5>
                    <h5><span class="font-weight-light"></span></h5>
                  </div>
                  <div class="col-lg-6 col-md-6 col-6 text-right">
                    <h5>Comprobante: Recibo</h5>
                    <h5>Fecha: <span class="font-weight-light"><?php echo htmlspecialchars(date("Y-m-d", strtotime($sale->fecha ?? 'now'))); ?></span></h5>
                  </div>
                </div>
                <div class="table-responsive mt-4">
                  <table id="saleTable" class="table align-items-center table-flush">
                    <thead class="thead-light">
                      <tr>
                        <th scope="col">N°</th>
                        <th scope="col">Nombre del Producto</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Importe</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($data)): ?>
                        <?php $number = 1; foreach ($data as $value): ?>
                          <tr>
                            <td><?php echo $number++; ?></td>
                            <td>
                              <?php echo htmlspecialchars($value->product_name); ?> 
                              <br><small><strong></strong> <?php echo htmlspecialchars($value->imei ?? ''); ?></small>
                            </td>
                            <td>Bs. <?php echo number_format($value->precio ?? 0, 2); ?></td>
                            <td><?php echo $value->cantidad ?? 0; ?></td>
                            <td>Bs. <?php echo number_format(($value->precio ?? 0) * ($value->cantidad ?? 0), 2); ?></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="5" class="text-center">No hay productos en la venta.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
                <div class="row pt-4">
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group d-flex justify-content-between">
                      <label class="font-weight-bold mr-3">Subtotal:</label>
                      <input type="text" class="form-control bg-white w-25 ml-auto" 
                            value="Bs. <?php echo number_format((float)($sale->subtotal ?? 0), 2); ?>" disabled>
                    </div>
                  </div>
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group d-flex justify-content-between">
                      <label class="font-weight-bold mr-3">Descuento:</label>
                      <input type="text" class="form-control bg-white w-25 ml-auto" 
                            value="Bs. <?php echo number_format((float)($sale->descuento ?? 0), 2); ?>" disabled>
                    </div>
                  </div>
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group d-flex justify-content-between">
                      <label class="font-weight-bold mr-3">Total:</label>
                      <input type="text" class="form-control bg-white w-25 ml-auto" 
                            value="Bs. <?php echo number_format((float)($sale->total ?? 0), 2); ?>" disabled>
                    </div>
                  </div>
                </div>
                <div class="text-center mt-5">
                  <h5 class="font-weight-bold" style="color: #000;">¡Gracias por su compra!</h5>
                  <p style="color: #000;">Esperamos que disfrute de su producto. Si tiene alguna duda o necesita asistencia, no dude en contactarnos.</p>
                  <p style="color: #000;">Teléfono: 74657583 | Email: soporte@tienda.com</p>
                  <p style="color: #000;">¡Que tenga un excelente día!</p>
                </div>
              </div>
            </div>
          </div>
          <div class="watermark">
            <img src="<?php echo base_url(); ?>/assets/img/icono.png" alt="Marca de Agua">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .margen-llamativo {
    border: 4px solid #007bff;
    border-radius: 15px;
    padding: 20px;
    margin: 20px auto;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    max-width: 900px;
    background-color: #f8f9fa;
  }

  .rounded-image {
    border-radius: 25px;
  }

  .watermark {
    position: absolute;
    top: 35%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.1;
    z-index: 1;
    pointer-events: none;
  }

  .watermark img {
    width: 400px;
    height: auto;
  }

  .card {
    border: none;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    position: relative;
    width: 100%;
  }

  .title-recibo {
    font-size: 3rem;
    font-weight: bold;
    color: #4A4A4A;
    margin: 20px 0;
    text-align: center;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
  }

  .table {
    margin-top: 30px;
    border-collapse: collapse;
    width: 100%;
  }

  .table th, .table td {
    text-align: center;
    vertical-align: middle;
    padding: 12px;
    border: 1px solid #dcdde1;
  }

  .thead-light th {
    background-color: #007bff;
    color: #fff;
    font-weight: bold;
    font-size: 1.2rem;
  }

  .form-control {
    background-color: #f0f2f5;
    border: 1px solid #dcdde1;
    color: #2d3436;
    font-size: 1.2rem;
    padding: 10px;
  }

  .form-control.bg-white {
    background-color: #fff;
  }

  .form-group label {
    font-size: 1.1rem;
    font-weight: bold;
    color: #4A4A4A;
    padding: 5px;
    display: inline-block;
  }

  .btn {
    border-radius: 20px;
    padding: 10px 20px;
    font-size: 1rem;
    transition: background-color 0.3s ease;
  }

  .btn-secondary {
    background-color: #fff;
    color: #fff;
  }

  .btn-secondary:hover {
    background-color: #0056b3;
  }

  @media print {
    body {
      margin: 0;
      padding: 0;
      zoom: 1.2;
    }

    .header, .btn {
      display: none;
    }

    .card {
      box-shadow: none;
      margin: 0;
      padding: 10px;
      width: 100%;
    }

    .thead-light th {
      background-color: #ffffffff !important;
      color: #454141ff !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    .table th, .table td {
      white-space: normal !important;
      word-wrap: break-word !important;
      font-size: 1rem !important;
      padding: 8px !important;
    }

    .table-responsive {
      width: 100%;
    }

    .table th, .table td {
      padding: 10px;
      font-size: 1.1rem;
    }
  }
</style>
