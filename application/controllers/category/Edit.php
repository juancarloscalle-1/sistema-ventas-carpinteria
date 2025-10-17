<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Edit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Category_model");
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
    }

    public function index($id) {   
        $data = $this->Category_model->getCategory($id); 
        
        if ($data) {
            $this->load->view('layout/head');
            $this->load->view('layout/sidenav');
            $this->load->view('layout/topnav');
            $this->load->view('category/edit', $data);
            $this->load->view('layout/footer');
            $this->load->view('layout/js/category');
        } else {
            show_404(); 
        }
    }
    
    public function update($id) {
        date_default_timezone_set('America/La_Paz'); 

        $name = $this->input->post("name");
        $tipoMueble = $this->input->post("tipoMueble");
        $description = $this->input->post("description");

       
        $currentCategory = $this->Category_model->getCategory($id); 

    
        $this->form_validation->set_rules("name", "Nombre", "required|regex_match[/^[a-zA-Z0-9\s]+$/]" . ($name != $currentCategory->nombre ? "|is_unique[categoria.nombre]" : ""));
        $this->form_validation->set_rules("tipoMueble", "Tipo de Mueble", "required|regex_match[/^[a-zA-Z0-9\s]+$/]");
        $this->form_validation->set_rules("description", "Descripción", "required|regex_match[/^[a-zA-Z0-9\s]+$/]");
        
        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nombre' => $name, 
                'tipoMueble' => $tipoMueble,
                'descripcion' => $description,
                'fechaModificacion' => date("Y-m-d H:i:s"), 
                'idUsuario' => $this->session->userdata('idUsuario') 
            );

            if ($this->Category_model->update($data, $id)) {
                $this->session->set_flashdata("success", "Se modificó correctamente!");
            } else {
                $this->session->set_flashdata("error", "No se pudo modificar la categoría.");
            }
            
            redirect(base_url() . "categorias");
        } else {
            $this->index($id);
        }
    }
}
?>
