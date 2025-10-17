<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item">
                <a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a>
              </li>
              <li class="breadcrumb-item active">Productos Más Vendidos</li>
            </ol>
          </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
          <a id="print" class="btn btn-secondary text-default">Imprimir</a>
          <a href="<?php echo base_url(); ?>report" class="btn btn-secondary">Volver</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid mt--6">
  <div class="row">
    <div class="col">
      <div class="card">
        <div class="card-header border-0" style="background-color: transparent;">
          <h3 class="mb-0" style="font-size: 1.5rem; color: white;">Reporte de Productos Más Vendidos</h3>
        </div>

        <div class="card-body">
          <form action="<?php echo base_url('report/productosMasVendidos'); ?>" method="GET" class="mb-4">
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

          <?php if (!empty($fechaInicio) && !empty($fechaFin)): ?>
            <div class="alert alert-info">
              Mostrando los productos más vendidos entre
              <strong><?php echo htmlspecialchars($fechaInicio); ?></strong> y
              <strong><?php echo htmlspecialchars($fechaFin); ?></strong>.
            </div>
          <?php endif; ?>

          <div class="table-responsive mt-4">
            <table id="topProductsTable" class="table align-items-center table-flush">
              <thead class="thead-light">
                <tr>
                  <th scope="col">N°</th>
                  <th scope="col">Nombre del Producto</th>
                  <th scope="col">Cantidad Vendida</th>
                  <th scope="col">Total Vendido (Bs)</th>
                </tr>
              </thead>
              <tbody class="list" style="background-color: white;">
                <?php if (!empty($productos)): ?>
                  <?php $number = 1; foreach ($productos as $producto): ?>
                    <tr>
                      <td><?php echo $number++; ?></td>
                      <td><?php echo htmlspecialchars($producto->producto); ?></td>
                      <td><?php echo htmlspecialchars($producto->total_vendido); ?></td>
                      <td><?php echo number_format($producto->total_bs, 2, ',', '.') . ' Bs'; ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center">No hay datos disponibles.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="container-fluid mt-4">
            <div class="row">
              <div class="col-lg-6">
                <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico total ventas</h5>
                <canvas id="barChart" height="150" width="300" style="height: 500px; background-color: white;"></canvas>
              </div>
              <div class="col-lg-6">
                <h5 class="h3" style="font-size: 1.5rem; color: white;">Gráfico cantidad de productos</h5>
                <canvas id="pieChart" height="150" width="300" style="height: 500px; background-color: white;"></canvas>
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
#barChart {
  max-width: 700px;
  max-height: 350px;
}
#pieChart {
  max-width: 500px;
  max-height: 350px;
}
.margen-llamativo {
  border-radius: 15px;
  padding: 20px;
  margin: 20px auto;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
  background-color: #f8f9fa;
  width: 100%;
}
.watermark {
  position: absolute;
  top: 50%;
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
  .card-body {
    background-color: white !important;
    color: black !important;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
    padding: 0;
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

<?php $this->load->view('layout/js/report'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>Chart.register(ChartDataLabels);</script>

<script>
const productos = <?php echo json_encode($productos); ?>;
const labels = productos.map(p => p.producto);
const dataVendidos = productos.map(p => p.total_vendido);
const dataTotalBs = productos.map(p => p.total_bs);

const ctxBar = document.getElementById('barChart').getContext('2d');
const barChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Vendido (Bs)',
            data: dataTotalBs,
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Total Vendido (Bs)',
                    color: 'black'
                },
                ticks: {
                    maxTicksLimit: 5,
                    color: 'black'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Productos',
                    color: 'black'
                },
                ticks: {
                    color: 'black'
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    color: 'black'
                }
            }
        }
    }
});

const ctxPie = document.getElementById('pieChart').getContext('2d');
const pieChart = new Chart(ctxPie, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            label: 'Cantidad Vendida',
            data: dataVendidos,
            backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 206, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)',
                'rgba(255, 159, 64, 0.5)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { color: 'black' }
            },
            title: {
                display: true,
                text: 'Distribución de Productos por Cantidad Vendida',
                color: 'black'
            },
            datalabels: {
                color: 'black',
                formatter: (value, context) => {
                    const total = context.chart.data.datasets[0].data
                        .map(v => parseFloat(v))
                        .reduce((a, b) => a + b, 0);
                    const porcentaje = ((value / total) * 100).toFixed(1) + '%';
                    return porcentaje;
                },
                font: {
                    weight: 'bold',
                    size: 14
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});
</script>
