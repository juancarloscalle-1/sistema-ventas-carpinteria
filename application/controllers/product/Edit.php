<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Edit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Product_model");
        $this->load->model("Category_model");

        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }

        if ($this->session->userdata("rol") == 2) { 
            $this->session->set_flashdata("error", "No tiene permisos para editar productos");
            redirect(base_url()."productos");
        }
    }

    public function index($id) {   
        $product = $this->Product_model->getProduct($id);
        
        if (!$product) {
            $this->session->set_flashdata("error", "Producto no encontrado");
            redirect(base_url()."productos");
        }

        $this->session->set_userdata('idProduct', $id);

$data = [
    'product' => $product,
    'categories' => $this->Category_model->getCategorys(),
    'selectedCategoryId' => $product->idCategoria,
    'selectedBrandId' => $product->idMarca, 
];


        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('product/edit', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/product');
    }
    
    public function update($id) {
    date_default_timezone_set('America/La_Paz');

    $barcode = $this->input->post("barcode");
    $name = $this->input->post("name");
    $description = $this->input->post("description");
    $price = $this->input->post("price");
    $stock = $this->input->post("stock");
    $categoryId = $this->input->post("categoryId");
    $brandId = $this->input->post("brandId");

    $existingProduct = $this->Product_model->getProduct($id); 
    if (!$existingProduct) {
        $this->session->set_flashdata("error", "Producto no encontrado");
        redirect(base_url()."productos");
    }

    $this->form_validation->set_rules("name", "Nombre", "required");
    $this->form_validation->set_rules("description", "Descripción", "required");
    $this->form_validation->set_rules("price", "Precio", "required|numeric"); 
    $this->form_validation->set_rules("stock", "Stock", "required|numeric");
    $this->form_validation->set_rules("categoryId", "Categoría", "required");

    if ($this->form_validation->run() === TRUE) {

        $imagen = $existingProduct->imagen;
        if (!empty($_FILES['picture']['name'])) {
            $config['upload_path']   = './assets/img/product/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = time() . "_" . $_FILES['picture']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('picture')) {
                $uploadData = $this->upload->data();
                $imagen = $uploadData['file_name'];

                if ($existingProduct->imagen && $existingProduct->imagen != 'img.png') {
                    $oldPath = './assets/img/product/'.$existingProduct->imagen;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
            } else {
                $this->session->set_flashdata("error", $this->upload->display_errors());
                redirect(base_url()."producto/edit/".$id);
            }
        }

        $data = [
            'nombre'          => $name,
            'descripcion'     => $description,
            'precio'          => $price,
            'stock'           => $stock,
            'idCategoria'     => $categoryId,
            'imagen'          => $imagen,   
            'fechaModificacion' => date("Y-m-d H:i:s"),
            'idUsuario'       => $this->session->userdata('idUsuario')
        ];

        $this->Product_model->update($data, $id);
        $this->session->set_flashdata("success", "Se modificó correctamente!");
        redirect(base_url()."productos");
    } else {
        $this->index($id);
    }
}
}
?>
