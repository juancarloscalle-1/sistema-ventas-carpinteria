 <?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("User_model");

        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
    }

    public function index() {      
        $data = array("data" => $this->User_model->getUsers()); 

        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('user/main', $data);
        $this->load->view('layout/footer');
        $this->load->view('layout/js/user');
    }
    
    public function delete($id) {
        if ($this->session->userdata('rol') !== 'Administrador') {
            $this->session->set_flashdata('error', 'Solo un administrador puede eliminar usuarios.');
            redirect(base_url() . "usuarios");
            return; 
        }

        $resp = $this->User_model->delete($id);
        
        $this->session->set_flashdata($resp[0], $resp[1]);
        
        redirect(base_url() . "usuarios");
    }

    public function getData() {
      
        echo json_encode([]); 
    }

}
