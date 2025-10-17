<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
    }

    public function ventasPorFechas() {
        // Obtenemos las fechas desde la entrada (GET)
        $fechaInicio = $this->input->get('fecha_inicio');
        $fechaFin = $this->input->get('fecha_fin');
        
        // Llamamos al modelo para obtener las ventas dentro del rango de fechas
        $data['ventas'] = $this->Report_model->getVentasPorFechas($fechaInicio, $fechaFin);
        
        // Si no se encuentran ventas, mostramos un mensaje y cargamos todas las ventas
        if (empty($data['ventas'])) {
            $data['mensaje'] = "No se encontraron ventas para el rango de fechas seleccionado.";
        }
        
        // Cargamos las vistas
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('report/ventas_por_fechas', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/report');
    }
    // Vista de productos más vendidos sin filtro de fechas
    public function productosMasVendidos() {
        $fechaInicio = $this->input->get('fecha_inicio');
        $fechaFin = $this->input->get('fecha_fin');

        // Llamada al modelo con los filtros de fecha
        $data['productos'] = $this->Report_model->getProductosMasVendidos($fechaInicio, $fechaFin);
        $data['fechaInicio'] = $fechaInicio;
        $data['fechaFin'] = $fechaFin;

        // Cargar vistas
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('report/productos_mas_vendidos', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/report');
    }


    // Vista de clientes más fieles sin filtro de fechas
    public function clientesFieles() {
        // Llamamos al modelo para obtener los clientes más fieles
        $data['clientes'] = $this->Report_model->getClientesFieles();

        // Cargar vistas
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('report/clientes_fieles', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/report');
    }
    public function productosMasVendidosPorCategoria()
    {
        $fechaInicio = $this->input->get('fecha_inicio');
        $fechaFin = $this->input->get('fecha_fin');

        $data['productos'] = $this->Report_model->getProductosMasVendidosPorCategoria($fechaInicio, $fechaFin);

        if (empty($data['productos'])) {
            $data['mensaje'] = "No se encontraron ventas para el rango de fechas seleccionado.";
        }

        // Cargar vistas
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('report/productos_mas_vendidos_por_categoria', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/report');
    }

}
?>
