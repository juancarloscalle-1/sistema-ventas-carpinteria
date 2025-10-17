<!-- Header -->
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>report">Reportes</a></li>
            </ol>
          </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
          <a id="print" class="btn btn-secondary text-default">Imprimir</a>
          <a href="<?php echo base_url(); ?>report" class="btn btn-secondary text-default">Volver</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12 col-auto">
      <div class="card">
        <div class="card-body">

          <!-- Formulario para buscar por rango de fechas -->
          <form action="<?php echo base_url('report/ventasPorFechas'); ?>" method="GET">
            <div class="row">
              <div class="col-md-4">
                <label for="fecha_inicio">Fecha de Inicio:</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                       value="<?php echo isset($_GET['fecha_inicio']) ? htmlspecialchars($_GET['fecha_inicio']) : ''; ?>" required>
              </div>
              <div class="col-md-4">
                <label for="fecha_fin">Fecha de Fin:</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" 
                       value="<?php echo isset($_GET['fecha_fin']) ? htmlspecialchars($_GET['fecha_fin']) : ''; ?>" required>
              </div>
              <div class="col-md-4 align-self-end">
                <button type="submit" class="btn btn-primary">Buscar</button>
              </div>
            </div>
          </form>
          
          <div class="card-header border-0" style="background-color: transparent;">
            <h3 class="mb-0" style="font-size: 2rem; color: white;">Reporte de ventas por fechas</h3>
          </div>

          <!-- Mensaje de rango de fechas -->
          <?php if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])): ?>
            <div class="alert alert-info mt-3">
              Estas son las ventas desde <strong><?php echo htmlspecialchars($_GET['fecha_inicio']); ?></strong> hasta <strong><?php echo htmlspecialchars($_GET['fecha_fin']); ?></strong>.
            </div>
          <?php endif; ?>

          <!-- Tabla con los resultados -->
          <div class="table-responsive mt-4">
            <table id="salesTable" class="table align-items-center table-flush">
              <thead class="thead-light">
                <tr>
                  <th>N°</th>
                  <th>Cliente</th>
                  <th>Producto</th>
                  <th>Fecha</th>
                  <th>Cantidad de Productos</th>
                  <th>Total Ventas</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($ventas)): ?>
                  <?php $number = 1; foreach ($ventas as $venta): ?>
                    <tr>
                      <td><?php echo $number++; ?></td>
                      <td><?php echo $venta->cliente; ?></td>
                      <td><?php echo $venta->producto; ?></td>
                      <td><?php echo date("Y-m-d", strtotime($venta->fecha)); ?></td>
                      <td><?php echo $venta->cantidad_productos; ?></td>
                      <td><?php echo number_format($venta->total_venta, 2); ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="6">No hay datos disponibles.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>

            <!-- Gráficos -->
            <div class="container-fluid mt-4">
              <div class="row">
                <div class="col-lg-6">
                  <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico total ventas</h5>
                  <canvas id="salesChart" height="400" style="background-color: white;"></canvas>
                </div>
                <div class="col-lg-6">
                  <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico cantidad de productos</h5>
                  <canvas id="productsChart" height="400" style="background-color: white;"></canvas>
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

<!-- Estilos -->
<style>
#salesChart, #productsChart {
  max-width: 600px;
  max-height: 350px;
}
.watermark {
  position: absolute;
  top: 30%;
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
@media print {
  form, .btn, #print, .breadcrumb { display: none !important; }
  .card-body { background-color: white !important; color: black !important; }
  table, th, td { border: 1px solid black; font-size: 1.2rem; padding: 12px; }
}
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
Chart.register(ChartDataLabels);

// === PREPARAR DATOS AGRUPADOS POR PRODUCTO ===
var productos = {};

<?php if (!empty($ventas)): ?>
  <?php foreach ($ventas as $venta): ?>
    if (!productos['<?php echo $venta->producto; ?>']) {
      productos['<?php echo $venta->producto; ?>'] = { total_venta: 0, cantidad: 0 };
    }
    productos['<?php echo $venta->producto; ?>'].total_venta += <?php echo number_format($venta->total_venta, 2, '.', ''); ?>;
    productos['<?php echo $venta->producto; ?>'].cantidad += <?php echo $venta->cantidad_productos; ?>;
  <?php endforeach; ?>
<?php endif; ?>

// Convertimos el objeto a arrays para los gráficos
var productLabels = Object.keys(productos);
var salesData = productLabels.map(p => productos[p].total_venta);
var quantityData = productLabels.map(p => productos[p].cantidad);

// === GRÁFICO DE BARRAS (Total Ventas por Producto) ===
var ctx1 = document.getElementById('salesChart').getContext('2d');
new Chart(ctx1, {
  type: 'bar',
  data: {
    labels: productLabels,
    datasets: [{
      label: 'Total Ventas (Bs)',
      data: salesData,
      backgroundColor: 'rgba(54, 162, 235, 0.6)',
      borderColor: 'rgba(54, 162, 235, 1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: { color: 'black' }
      },
      title: {
        display: true,
        text: 'Total de Ventas por Producto',
        color: 'black',
        padding: { top: 20, bottom: 10 } // separa el título del gráfico
      },
      datalabels: {
        anchor: 'center',   // coloca los números dentro de las barras
        align: 'center',
        formatter: (value) => value.toFixed(2), // muestra con 2 decimales
        
      }
    },
    scales: {
      x: {
        title: {
          display: true,
          text: 'Productos',
          color: 'black'
        },
        ticks: {
          color: 'black',
          autoSkip: false
        }
      },
      y: {
        title: {
          display: true,
          text: 'Total Ventas (Bs)',
          color: 'black'
        },
        ticks: {
          color: 'black'
        },
        beginAtZero: true
      }
    }
  },
  plugins: [ChartDataLabels]
});


// === GRÁFICO DE PASTEL (Cantidad de Productos Vendidos) ===
var ctx2 = document.getElementById('productsChart').getContext('2d');
new Chart(ctx2, {
  type: 'pie',
  data: {
    labels: productLabels,
    datasets: [{
      label: 'Cantidad Vendida',
      data: quantityData,
      backgroundColor: [
        'rgba(255,99,132,0.5)', 'rgba(54,162,235,0.5)', 'rgba(255,206,86,0.5)',
        'rgba(75,192,192,0.5)', 'rgba(153,102,255,0.5)', 'rgba(255,159,64,0.5)'
      ],
      borderColor: [
        'rgba(255,99,132,1)', 'rgba(54,162,235,1)', 'rgba(255,206,86,1)',
        'rgba(75,192,192,1)', 'rgba(153,102,255,1)', 'rgba(255,159,64,1)'
      ],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { labels: { color: 'black' } },
      title: { display: true, text: 'Cantidad de Productos Vendidos', color: 'black' },
      datalabels: {
        color: 'black',
        formatter: (value, ctx) => {
          const total = ctx.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
          return ((value / total) * 100).toFixed(1) + '%';
        },
        font: { weight: 'bold', size: 14 }
      }
    }
  },
  plugins: [ChartDataLabels]
});
</script>
