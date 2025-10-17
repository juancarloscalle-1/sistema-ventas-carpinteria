<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("User_model");
        $this->load->library('form_validation');
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "login");
        }
    }

    public function index() {
        $id = $this->User_model->getId();
        $this->session->set_userdata('idUser', $id);

        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('user/add');
        $this->load->view('layout/footer');
        $this->load->view('layout/js/user');
    }

    public function save() {
        $this->form_validation->set_rules("name", "Nombre", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[3]");
        $this->form_validation->set_rules("firstSurname", "Primer Apellido", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[2]");
        $this->form_validation->set_rules("secondSurname", "Segundo Apellido", "required|regex_match[/^[a-zA-Z\s]+$/]|min_length[2]");
        $this->form_validation->set_rules("email", "Email", "required|valid_email|is_unique[usuario.email]");
        $this->form_validation->set_rules("phoneNumber", "Número de celular", "required|numeric");
        $this->form_validation->set_rules("rolId", "Rol", "required"); // Mantener solo la regla de que es requerido.

        if ($this->form_validation->run() == TRUE) {
            if (!empty($_FILES['picture']['name'])) {
                $upload_result = $this->upload();

                if ($upload_result['type'] == 'error') {
                    $this->session->set_flashdata('error', $upload_result['message']);
                    redirect(base_url() . "nuevo-usuario");
                }
            }

            $name = $this->input->post("name");
            $firstSurname = $this->input->post("firstSurname");
            $secondSurname = $this->input->post("secondSurname");
            $email = $this->input->post("email");
            $phoneNumber = $this->input->post("phoneNumber");
            $rol = $this->input->post("rolId");

            $username = strtolower($name) . 'CQ'; 
            $plain_password = $this->generate_password($name, $firstSurname);
            $hashed_password = md5($plain_password); 
            $picture = "img" . $this->session->userdata("idUser") . ".png";

            $data = array(
                'nombre' => $name,
                'primerApellido' => $firstSurname,
                'segundoApellido' => $secondSurname,
                'email' => $email,
                'telefono' => $phoneNumber,
                'contrasena' => $hashed_password, 
                'imagen' => $picture,
                'rol' => $rol 
            );

           
            if ($this->User_model->save($data)) {
                
                if ($this->send_password_email($email, $username, $plain_password)) {
                    $this->session->set_flashdata("success", "Se guardó correctamente y se envió el correo.");
                } else {
                    $this->session->set_flashdata("error", "Se guardó el usuario, pero no se pudo enviar el correo.");
                }
                redirect(base_url() . "usuarios");
            } else {
                $this->session->set_flashdata("error", "No se pudo guardar el usuario.");
                redirect(base_url() . "nuevo-usuario");
            }
        } else {
           
            $this->load->view('layout/head');
            $this->load->view('layout/sidenav');
            $this->load->view('layout/topnav');
            $this->load->view('user/add');
            $this->load->view('layout/footer');
            $this->load->view('layout/js/user');
        }
    }

    public function upload() {
        $id = $this->session->userdata("idUser");
        $picture = "img" . $id . ".png";

        $config['upload_path'] = './assets/img/user/';
        $config['allowed_types'] = 'jpg|png';
        $config['overwrite'] = true;
        $config['file_name'] = $picture;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('picture')) {
            return array('type' => "error", 'message' => $this->upload->display_errors());
        } else {
            return array('type' => "success", 'message' => "La imagen se subió correctamente");
        }
    }

    private function generate_password($name, $firstSurname) {
        $name_clean = str_replace(' ', '', $name); 
        $last_name_clean = str_replace(' ', '', $firstSurname); 
    
        $name_part = strtolower(substr($name_clean, 0, 3));  
        $last_name_part = strtolower($last_name_clean); 
        $random_number = rand(1000, 9999);
        
        return $name_part . $last_name_part . $random_number;
    }
    
    private function send_password_email($email, $username, $password) {
        $this->load->library('email');
    
        $this->email->from('juancarloscalle744@gmail.com', 'Carpinteria QUIRUCHI');
        $this->email->to($email);
        $this->email->subject('Bienvenido a Carpinteria QUIRUCHI');
        
        $message = "
            <h1>¡Bienvenido a Carpinteria QUIRUCHI!</h1>
            <p>Hola,</p>
            <p>Te damos la bienvenida a nuestro sistema de gestión. Aquí están los detalles de tu cuenta:</p>
            <p><strong>Nombre de usuario:</strong> $username</p>
            <p><strong>Contraseña:</strong> $password</p>
            <p>Gracias por unirte a nosotros.</p>
            <p>Saludos,<br>El equipo de Carpinteria QUIRUCHI</p>
        ";
        
        // Asignar el mensaje al correo
        $this->email->message($message);
    
        if ($this->email->send()) {
            log_message('info', 'Correo de bienvenida enviado correctamente a: ' . $email);
            return true;
        } else {
            log_message('error', 'No se pudo enviar el correo de bienvenida a: ' . $email);
            log_message('error', $this->email->print_debugger());
            return false;
        }
    }
    
}
