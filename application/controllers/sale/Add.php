<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("Sale_model");
        $this->load->model("Product_model");
        $this->load->model("Client_model"); 
        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }
    }

    public function index()
    {   
        $data = array(
            "clients" => $this->Sale_model->getClients()
        ); 

        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('sale/add', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/client');
        $this->load->view('layout/js/sale');
    }

    public function save(){
        $subtotal = $this->input->post("subtotal");
        $discount = $this->input->post("discount");
        $total = $this->input->post("total");
        $userId = $this->session->userdata("id");
        $clientId = $this->input->post("clientId");

        $ids = $this->input->post("ids");
        $prices = $this->input->post("prices");
        $cants = $this->input->post("cants");

        if ($total <= 0) {
            $resp = array('type' => "error", 'message' => "Para realizar la venta por favor verifique que todo esté en orden");
            echo json_encode($resp);
        } else if ($clientId == null) {
            $resp = array('type' => "error", 'message' => "Antes de finalizar la venta seleccione un cliente");
            echo json_encode($resp);
        } else {
            $data = array(
                'subtotal' => $subtotal,
                'descuento' => $discount,
                'total' => $total,
                'idCliente' => $clientId,
                'estado' => 1,
                'idUsuario' => $userId 
            );

            $this->Sale_model->save($data);
            $idSale = $this->Sale_model->getId();
            $this->detail($idSale, $ids, $cants, $prices, $discount);
        }
    }

    private function detail($idSale, $ids, $cants, $prices, $discount){
        for ($i = 0; $i < count($ids); $i++) { 
            $data = array(
                'idVenta' => $idSale,
                'idProducto' => $ids[$i],
                'cantidad' => $cants[$i],
                'precio' => $prices[$i],
                'descuento' => $discount[$i]
            );

            $this->Sale_model->saveDetail($data);
            $this->updateStock($ids[$i], $cants[$i]);
        }
    }

    private function updateStock($id, $cant){
        $product = $this->Product_model->getProduct($id);
        if ($product) {
            $data = array(
                'stock' => $product->stock - $cant
            );
            $this->Product_model->update($data, $id);
        }
        $this->session->set_flashdata("success", "Venta exitosa!");
    }

    public function saveClient(){
        $this->form_validation->set_rules("name", "Nombre", "required|callback_alpha_space_only");
        $this->form_validation->set_rules("typeClient", "Tipo de cliente", "required");
        $this->form_validation->set_rules("typeDocument", "Tipo de documento", "required");
        $this->form_validation->set_rules("numDocument", "Número de documento", "required|numeric|is_unique[cliente.num_documento]");
        $this->form_validation->set_rules("phoneNumber", "Número de teléfono", "required|numeric");
        $this->form_validation->set_rules("address", "Dirección", "required");
        $this->form_validation->set_rules("email", "Email", "required|valid_email");

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nombre' => $this->input->post("name"),
                'tipo_cliente' => $this->input->post("typeClient"),
                'tipo_documento' => $this->input->post("typeDocument"),
                'num_documento' => $this->input->post("numDocument"),
                'direccion' => $this->input->post("address"),
                'telefono' => $this->input->post("phoneNumber"),
                'email' => $this->input->post("email"),
                'idUsuario' => $this->session->userdata('id')
            );

            $this->Client_model->save($data);

            $resp = array('type' => "success", 'message' => "Cliente guardado correctamente");
            echo json_encode($resp);
        } else {
            $resp = array('type' => "error", 'message' => validation_errors());
            echo json_encode($resp);
        }
    }
}
