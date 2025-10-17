<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Sale_model");
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
        setlocale(LC_ALL, "es_ES@euro", "es_ES", "esp"); 
    }

    public function index() {       
        $data = array("data" => $this->Sale_model->getSales()); 

        // Load views
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('sale/main', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/sale'); 
    }
    
    public function getData() {
        $nombre = $this->input->post("name", true); 
        $resp = $this->Sale_model->getProducts($nombre); 
        echo json_encode($resp); 
    }

    public function voucherData() {
        $nombre = $this->input->post("name", true); 
        $resp = $this->Sale_model->getVoucher($nombre); 
        echo json_encode($resp);
    }

    public function ver() {
        $idSale = $this->Sale_model->getUltimo();
        echo json_encode($idSale);
    }
    public function delete($id) {
        if ($this->session->userdata('rol') !== 'Administrador') {
            $this->session->set_flashdata('error', 'No tienes permiso para anular ventas.');
            redirect(base_url() . "ventas"); 
            return;
        }
    
        $resp = $this->Sale_model->delete($id);
        $this->session->set_flashdata($resp[0], $resp[1]);
        redirect(base_url() . "ventas");
    }
    
}
