<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("Profile_model");
        if (!$this->session->userdata("login")) {
            redirect(base_url()."login");
        }
    }

    public function index()
    {   
        $this->load->view('layout/head');
        $this->load->view('layout/sidenav');
        $this->load->view('layout/topnav');
        $this->load->view('profile');
        $this->load->view('layout/footer');
        $this->load->view('layout/js/profile');
    }

    public function save(){

        $idUser = $this->session->userdata("id");
        $name = $this->input->post("nombre");
        $email = $this->input->post("email");
        $phoneNumber = $this->input->post("telefono");
        $validate_email = "";

        if($email != $this->session->userdata("email")){
            $validate_email = "|is_unique[usuario.email]";
        }

        $this->form_validation->set_rules("nombre","Nombre","required|min_length[3]");
        $this->form_validation->set_rules("email","Email","required|valid_email".$validate_email);
        $this->form_validation->set_rules("telefono","Número de celular","required");

        $new_password = $this->input->post("new_password");
        $confirm_password = $this->input->post("confirm_password");
        $current_password = $this->input->post("current_password");

        if ($new_password || $confirm_password) {
        $this->form_validation->set_rules("current_password", "Contraseña Actual", "required");
        $this->form_validation->set_rules(
            "new_password",
            "Nueva Contraseña",
            "required|min_length[8]|max_length[20]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.])[A-Za-z\d@$!%*?&.]{8,20}$/]",
            array(
                'regex_match' => 'La contraseña debe tener al menos una mayúscula, una minúscula, un número y un carácter especial.'
            )
        );
        $this->form_validation->set_rules("confirm_password", "Confirmar Nueva Contraseña", "matches[new_password]");
        }


        if ($this->form_validation->run() == TRUE) {
            // Verificar la contraseña actual
            $current_user = $this->Profile_model->getUser($idUser);
            if ($new_password && $current_user) {
                // Verificar si la contraseña actual es correcta
                if (md5($current_password) != $current_user->contrasena) {
                    $this->session->set_flashdata('error', 'La contraseña actual no es correcta.');
                    redirect('profile');
                } else {
                    // Si la contraseña es correcta, actualizar con la nueva contraseña
                    $data = array(
                        'nombre' => $name,
                        'email' => $email,
                        'telefono' => $phoneNumber,
                        'estado' => 1  // Mantén el estado a 1 si el usuario está activo
                    );

                    // Si hay nueva contraseña, la agregamos
                    if ($new_password) {
                        $data['contrasena'] = md5($new_password); // Hasheamos la nueva contraseña
                    }

                    // Guardar los datos del usuario, incluyendo la nueva contraseña si es necesario
                    $this->Profile_model->save($data, $idUser, $new_password);

                    // Redirigir al usuario a actualizar la sesión
                    redirect(base_url()."Signin/UpdateSession");
                }
            }
        } else {
            // Si hay errores, volvemos a cargar la vista con los errores
            $this->load->view('layout/head');
            $this->load->view('layout/sidenav');
            $this->load->view('layout/topnav');
            $this->load->view('profile');
            $this->load->view('layout/footer');
            $this->load->view('layout/js/profile');
        }
    }

    public function upload(){

        $id = $this->session->userdata("id");
        $picture = "img".$id.".png";

        $config['upload_path'] = './assets/img/user/';
        $config['allowed_types'] = 'jpg|png';
        $config['overwrite'] = true;
        $config['file_name'] = $picture;

        $this->load->library('upload', $config);

        if ($_FILES['picture']['error'] != UPLOAD_ERR_OK) {
            $resp = array('type' => "error", 'message' => "Hubo un error al subir la imagen.");
        } elseif (!$this->upload->do_upload('picture')) {
            $resp = array('type' => "error", 'message' => substr($this->upload->display_errors(), 3, -4));
        } else {
            $this->upload->data();
            $data = array(
                'imagen' => $picture,
                // No es necesario especificar 'modificado_en' ya que se actualiza automáticamente
            );
            $this->Profile_model->updateImage($data, $id);
            $resp = array('type' => "success", 'message' => "La imagen se subió correctamente");
        }

        echo json_encode($resp);
    }
}
?>
