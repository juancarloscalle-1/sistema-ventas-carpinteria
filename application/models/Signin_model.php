<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Verificar si el correo electrónico existe
    public function getUserByEmail($email) {
        $this->db->where("email", $email);
        $query = $this->db->get("usuario");

        if ($query->num_rows() == 1) {
            return $query->row();
        } else {
            return false;
        }
    }

    // Verificar si el correo electrónico, la contraseña y el estado coinciden
    public function signIn($email, $password) {
        $this->db->where("email", $email);
        $this->db->where("contrasena", $password);
        $this->db->where("estado", 1); // Verificar que el estado sea 1 (activo)
        $query = $this->db->get("usuario");

        if ($query->num_rows() == 1) {
            return $query->row();
        } else {
            return false;
        }
    }
}
