<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client_model extends CI_Model {

    public function save($data){
        $data['idUsuario'] = $this->session->userdata('id');
        return $this->db->insert("cliente", $data);
    }

    public function update($data, $id){
        $data['idUsuario'] = $this->session->userdata('id');
        $this->db->where("id", $id);
        return $this->db->update("cliente", $data);
    }

    public function getClient($id){
        $this->db->select("c.*");
        $this->db->from("cliente c");
        $this->db->where("c.id", $id);
        $result = $this->db->get();
        return $result->row();
    }

    public function getClients(){
        $this->db->select("c.*");
        $this->db->from("cliente c");
        $this->db->where("c.estado", 1); // Only get active clients
        $results = $this->db->get();
        return $results->result();
    }

    public function delete($id) {
        // Actualiza el estado a 0 para realizar la eliminación lógica
        $data = array(
            'estado' => 0,
            'idUsuario' => $this->session->userdata('id') // Captura el ID del usuario que elimina
        );

        // Ejecuta la actualización de estado
        $this->db->where("id", $id);
        
        if ($this->db->update("cliente", $data)) {
            return array("success", "Se eliminó correctamente!");
        } else {
            return array("error", "No se pudo eliminar . Inténtelo de nuevo.");
        }
    } 
}
?>