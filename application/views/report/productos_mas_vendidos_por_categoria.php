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
<?php $this->load->view('layout/js/report'); ?>

<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12 col-auto">
      <div class="card">
        <div class="card-body">

          <!-- Formulario para buscar por rango de fechas -->
          <form action="<?php echo base_url('report/productosMasVendidosPorCategoria'); ?>" method="GET">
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
            <h3 class="mb-0" style="font-size: 2rem; color: white;">Reporte de productos vendidos por categoría</h3>
          </div>

          <?php if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])): ?>
            <div class="alert alert-info mt-3">
              Resultados desde <strong><?php echo htmlspecialchars($_GET['fecha_inicio']); ?></strong> 
              hasta <strong><?php echo htmlspecialchars($_GET['fecha_fin']); ?></strong>.
            </div>
          <?php endif; ?>

          <!-- Tabla -->
          <div class="table-responsive mt-4">
            <table id="salesTable" class="table align-items-center table-flush">
              <thead class="thead-light">
                <tr>
                  <th>Categoría</th>
                  <th>Producto</th>
                  <th>Cantidad Vendida</th>
                  <th>Total Recaudado (Bs)</th>
                   <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($productos)): ?>
                  <?php foreach ($productos as $p): ?>
                    <tr>
                      <td><?php echo $p->categoria; ?></td>
                      <td><?php echo $p->producto; ?></td>
                      <td><?php echo $p->total_vendido; ?></td>
                      <td><?php echo number_format($p->total_recaudado, 2); ?></td>
                      <td><?php echo isset($p->fecha_venta) ? date('d/m/Y', strtotime($p->fecha_venta)) : '—'; ?></td> <!-- ✅ NUEVO CAMPO -->
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="4">No hay datos disponibles.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>

            <!-- Gráficos -->
            <div class="container-fluid mt-4">
              <div class="row">
                <div class="col-lg-6">
                  <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico Total Recaudado</h5>
                  <canvas id="totalChart" height="150" width="300" style="height: 500px; background-color: white;"></canvas>
                </div>
                <div class="col-lg-6">
                  <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico Cantidad Vendida</h5>
                  <canvas id="cantidadChart" height="150" width="300" style="height: 500px; background-color: white;"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- Marca de agua -->
          <div class="watermark">
            <img src="<?php echo base_url(); ?>/assets/img/icono.png" alt="Marca de Agua">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===========================
     ESTILOS
=========================== -->
<style>
#totalChart {
  max-width: 700px;
  max-height: 350px;
}
#cantidadChart {
  max-width: 500px;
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
  form {
    display: none !important;
  }

  .card-body {
    background-color: white !important;
    color: black !important;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  table, th, td {
    border: 1px solid black;
    padding: 12px;
    text-align: left;
    font-size: 1.2rem;
  }

  h5 {
    font-size: 2rem;
    text-align: center;
  }

  .btn, #print, .breadcrumb {
    display: none;
  }

  .container-fluid {
    width: 100%;
    padding: 0;
    margin: 0;
  }

  body {
    margin: 0;
    padding: 0;
    width: 100%;
  }

  @page {
    margin: 0;
    size: A4;
  }
}
</style>

<!-- ===========================
     SCRIPTS
=========================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
Chart.register(ChartDataLabels);

var categorias = {}; // Para agrupar por categoría

<?php if (!empty($productos)): ?>
  <?php foreach ($productos as $p): ?>
    // Si la categoría aún no existe, la inicializamos
    if (!categorias['<?php echo $p->categoria; ?>']) {
      categorias['<?php echo $p->categoria; ?>'] = {
        total_vendido: 0,
        total_recaudado: 0
      };
    }
    // Sumamos los valores
    categorias['<?php echo $p->categoria; ?>'].total_vendido += <?php echo $p->total_vendido; ?>;
    categorias['<?php echo $p->categoria; ?>'].total_recaudado += <?php echo number_format($p->total_recaudado, 2, '.', ''); ?>;
  <?php endforeach; ?>
<?php endif; ?>

// Extraemos etiquetas y valores
var categoriaLabels = Object.keys(categorias);
var categoriaTotalesVendidos = categoriaLabels.map(cat => categorias[cat].total_vendido);
var categoriaTotalesRecaudados = categoriaLabels.map(cat => categorias[cat].total_recaudado);

// ======== GRÁFICO DE BARRAS AGRUPADO POR CATEGORÍA ========
var ctxTotal = document.getElementById('totalChart').getContext('2d');
new Chart(ctxTotal, {
  type: 'bar',
  data: {
    labels: categoriaLabels,
    datasets: [
      {
        label: 'Total Recaudado (Bs)',
        data: categoriaTotalesRecaudados,
        backgroundColor: 'rgba(255, 99, 132, 0.5)',
        borderColor: 'rgba(255, 99, 132, 1)',
        borderWidth: 1
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: {
          color: 'black' // color del texto de la leyenda
        }
      },
      title: {
        display: true,
        text: 'Total de Ventas por Categoría',
        color: 'black',
        padding: { top: 20, bottom: 10 } // separa el título del gráfico
      },
      datalabels: {
        anchor: 'center',   // coloca el número dentro de la barra
        align: 'center',    // centra el texto
        formatter: (value) => value.toFixed(2), // muestra con dos decimales
        font: { weight: 'bold' }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        title: {
          display: true,
          text: 'Total Vendido (Bs)'
        },
        
      },
      x: {
        title: {
          display: true,
          text: 'Categorías'
        },
        
      }
    }
  },
  plugins: [ChartDataLabels]
});


// ======== GRÁFICO DE PASTEL (Distribución de Cantidad Vendida por Categoría) ========
var ctxCantidad = document.getElementById('cantidadChart').getContext('2d');
new Chart(ctxCantidad, {
  type: 'pie',
  data: {
    labels: categoriaLabels,
    datasets: [{
      label: 'Cantidad Vendida',
      data: categoriaTotalesVendidos,
      backgroundColor: [
        'rgba(255, 99, 132, 0.5)',
        'rgba(54, 162, 235, 0.5)',
        'rgba(255, 206, 86, 0.5)',
        'rgba(75, 192, 192, 0.5)',
        'rgba(153, 102, 255, 0.5)',
        'rgba(255, 159, 64, 0.5)'
      ],
      borderColor: [
        'rgba(255, 99, 132, 1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
      ],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { labels: { color: 'black' } },
      title: { display: true, text: 'Distribución por Categorías', color: 'black' },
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

