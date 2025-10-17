<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_model extends CI_Model {

    public function getSale($id){
        // Selección de los campos necesarios, sin la tabla 'comprobante'
        $this->db->select("s.*, s.id as ids, c.*"); // Eliminar 'v.nombre as voucher' porque ya no hay comprobante
        $this->db->from("venta s");
        $this->db->join("cliente c", "c.id = s.idCliente"); // Mantener la relación con la tabla cliente
        $this->db->where("s.id", $id);
        $results = $this->db->get();
        return $results->row();
    }

    public function getSalesDetail($id){
        // Modificación para incluir la marca en el detalle de la venta
        $this->db->select("s.*, p.nombre as product_name, p.imei, m.nombre as marca"); // Se añade 'm.nombre as marca'
        $this->db->from("detalle_venta s"); // Cambiar de 'sale_detail' a 'detalle_venta'
        $this->db->join("producto p", "p.id = s.idProducto"); // Cambiar de 'product_id' a 'idProducto'
        $this->db->join("marca m", "m.id = p.idMarca"); // Unir la tabla 'marca' para obtener el nombre de la marca
        $this->db->where("s.idVenta", $id); // Cambiar 'sale_id' a 'idVenta'
        $results = $this->db->get();
        return $results->result();
    }
}
