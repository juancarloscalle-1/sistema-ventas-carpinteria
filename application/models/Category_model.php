<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function save($data) {
        $data['idUsuario'] = $this->session->userdata('id'); 
        return $this->db->insert("categoria", $data);
    }

    public function update($data, $id) {
        $data['idUsuario'] = $this->session->userdata('id'); 
        $this->db->where("id", $id);
        return $this->db->update("categoria", $data);
    }

    public function getCategory($id) {
        $this->db->select("c.*");
        $this->db->from("categoria c");
        $this->db->where("c.id", $id);
        $result = $this->db->get();
        return $result->row();
    }

    public function getCategorys() {
        $this->db->select("c.*");
        $this->db->from("categoria c");
        $this->db->where("c.estado", 1); 
        $results = $this->db->get();
        return $results->result();
    }
    public function delete($id) {
        $data = array(
            'estado' => 0,
            'idUsuario' => $this->session->userdata('id')
        );

        $this->db->where("id", $id);
        
        if ($this->db->update("categoria", $data)) {
            return array("success", "Se eliminó correctamente!");
        } else {
            return array("error", "No se pudo eliminar . Inténtelo de nuevo.");
        }
    } 
}
?>
