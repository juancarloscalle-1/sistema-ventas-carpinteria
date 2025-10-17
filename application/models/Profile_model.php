<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model {

    public function getUser($id) {
        $this->db->where("id", $id);
        $resultado = $this->db->get("usuario"); // Cambiado de 'user' a 'usuario'
        return $resultado->row();
    }

    public function save($data, $id, $new_password = NULL) {
        // Verificar si se proporcionó una nueva contraseña
        if ($new_password) {
            // Hashear la nueva contraseña antes de guardarla
            $data['contrasena'] = md5($new_password); // Usamos MD5 para la contraseña
        }

        // Actualizar el registro en la tabla 'usuario' donde el id coincida
        $this->db->where("id", $id);
        return $this->db->update("usuario", $data); // Cambiado de 'user' a 'usuario'
    }
}
?>
