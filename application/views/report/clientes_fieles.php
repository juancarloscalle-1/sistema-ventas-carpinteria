<!-- Header -->
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0"></h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a></li>
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>report">Reportes</a></li>
              <li class="breadcrumb-item active">Clientes Fieles</li>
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
<!-- Load the report JavaScript -->
<?php $this->load->view('layout/js/report'); ?>

<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12 col-auto">
      <div class="card margen-llamativo">
        <div class="card-body position-relative">
          <h5 class="h3" style="font-size: 1.5rem; color: white;">Reporte de Clientes Fieles</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table id="loyalCustomersTable" class="table align-items-center table-flush" style="width: 100%;">
              <thead class="thead-light">
                <tr>
                  <th scope="col" class="sort">N°</th>
                  <th scope="col" class="sort">Nombre del Cliente</th>
                  <th scope="col" class="sort">Total Comprado</th>
                  <th scope="col" class="sort">Número de Compras</th>
                  <th scope="col" class="sort">Categoría</th> <!-- Nueva columna para la categoría -->
                </tr>
              </thead>
              <tbody class="list">
                <?php if (!empty($clientes)): ?>
                  <?php $number = 1; foreach ($clientes as $cliente): ?>
                    <tr>
                      <td><?php echo $number++; ?></td>
                      <td><?php echo $cliente->nombre_cliente; ?></td>
                      <td><?php echo number_format($cliente->total_comprado, 2); ?></td>
                      <td><?php echo $cliente->numero_compras; ?></td>
                      <td><?php echo $cliente->categoria; ?></td> <!-- Mostrar la categoría -->
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5">No hay datos disponibles.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
                      <!-- Additional container for charts within the card -->
          <div class="container-fluid mt-4">
            <div class="row">
              <div class="col-lg-6">
                <!-- Bar Chart for Total Purchases -->
                <h5 class="h3" style="font-size: 1.5rem; color: white;">Grafico total comprado</h5>
                <canvas id="totalPurchasesChart" height="150" width="300"style="height: 500px; background-color: white;"></canvas>
              </div>
              <div class="col-lg-6">
                <!-- Pie Chart for Number of Purchases -->
                <h5 class="h3" style="font-size: 1.5rem; color: white;">Grafico numero de compras</h5>
                <canvas id="numPurchasesChart" height="150" width="300"style="height: 500px; background-color: white;"></canvas>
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
<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
Chart.register(ChartDataLabels);
</script>

<!-- Existing Page content goes here -->

<script>
// Initialize data for charts
const clientes = <?php echo json_encode($clientes); ?>;

// Prepare data for total purchases by client
const clientNames = clientes.map(cliente => cliente.nombre_cliente);
const totalComprado = clientes.map(cliente => cliente.total_comprado);
const numCompras = clientes.map(cliente => cliente.numero_compras);

// Bar Chart for Total Purchases
const ctx1 = document.getElementById('totalPurchasesChart').getContext('2d');
new Chart(ctx1, {
  type: 'bar',
  data: {
    labels: clientNames,
    datasets: [{
      label: 'Total Comprado',
      data: totalComprado,
      backgroundColor: 'rgba(75, 192, 192, 0.6)',
      borderColor: 'rgba(75, 192, 192, 1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    },
    scales: {
      y: {
        beginAtZero: true,
        title: { display: true, text: 'Total Comprado (Bs)' }
      },
      x: { title: { display: true, text: 'Nombre del Cliente' } }
    }
  }
});

// Pie Chart for Number of Purchases
const ctx2 = document.getElementById('numPurchasesChart').getContext('2d');
new Chart(ctx2, {
  type: 'pie',
  data: {
    labels: clientNames,
    datasets: [{
      data: numCompras,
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
      legend: { display: true, position: 'top'  },
      
      title: {
        display: true,
        text: 'Distribución del Número de Compras por Cliente',
        color: 'black'
      },
      datalabels: {
        color: 'black',
        formatter: (value, context) => {
          // 🔧 Convierte todos los valores a número antes de sumar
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
  plugins: [ChartDataLabels] // ✅ Activa el plugin de etiquetas
});
</script>
</script>

<style>
#numPurchasesChart {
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
