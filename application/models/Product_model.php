<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function save($data){
        $data['idUsuario'] = $this->session->userdata('id');
        return $this->db->insert("producto", $data);
    }

    public function update($data, $id){
        $data['idUsuario'] = $this->session->userdata('id');
        $this->db->where("id", $id);
        $result = $this->db->update("producto", $data);
    
        // Verificar el stock después de la actualización
        $this->db->select("stock");
        $this->db->from("producto");
        $this->db->where("id", $id);
        $producto = $this->db->get()->row();
    
        if ($producto && $producto->stock == 0) {
            // Cambiar el estado a 2 si el stock es 0
            $this->db->set("estado", 2);
            $this->db->where("id", $id);
            $this->db->update("producto");
        }
    
        return $result;
    }
    

    public function getProduct($id){
        $this->db->select("p.*, c.nombre as categoria, m.nombre as marca"); // Eliminado g.*
        $this->db->from("producto p");
        $this->db->join("categoria c", "c.id = p.idCategoria");
        $this->db->where("p.id", $id);
        $result = $this->db->get();
        return $result->row();
    }

    public function getProducts(){
        $this->db->select("p.*, c.nombre as categoria, m.nombre as marca"); // Eliminado g.*
        $this->db->from("producto p");
        $this->db->join("categoria c", "c.id = p.idCategoria");
        $this->db->where("p.estado", 1); // Solo productos activos
        $results = $this->db->get();
        return $results->result();
    }

    public function getCategorys(){
        $this->db->select("c.*");
        $this->db->from("categoria c");
        $this->db->where("c.estado", 1); // Solo categorías activas
        $results = $this->db->get();
        return $results->result();
    }
    public function getId(){
        $this->db->select("p.id");
        $this->db->from("producto p");
        $this->db->order_by("p.id", "desc");
        $this->db->limit(1);
        $result = $this->db->get();
        if ($result->row()) {
            return $result->row()->id + 1;
        } else {
            return 0;
        }
    }

    // Método para eliminar un producto lógicamente
    public function delete($id) {
        // Actualiza el estado a 0 para realizar la eliminación lógica
        $data = array(
            'estado' => 0,
            'idUsuario' => $this->session->userdata('id') // Captura el ID del usuario que elimina
        );

        // Ejecuta la actualización de estado
        $this->db->where("id", $id);
        
        if ($this->db->update("producto", $data)) {
            return array("success", "Se eliminó correctamente!");
        } else {
            return array("error", "No se pudo eliminar. Inténtelo de nuevo.");
        }
    }
    

}
?>
