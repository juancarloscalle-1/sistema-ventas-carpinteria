<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale_model extends CI_Model {

    public function save($data) {
        // Obtener el último número de comprobante
        $this->db->select("numComprobante");
        $this->db->from("venta");
        $this->db->order_by("id", "DESC");
        $this->db->limit(1);

        $lastComprobante = $this->db->get()->row();

        // Generar el nuevo número de comprobante
        if ($lastComprobante) {
            $lastNumber = (int) $lastComprobante->numComprobante;
            $newComprobante = str_pad($lastNumber + 1, 5, "0", STR_PAD_LEFT); // Ejemplo: "00001"
        } else {
            $newComprobante = str_pad(1, 8, "0", STR_PAD_LEFT); // Primer comprobante
        }

        // Agregar el número de comprobante a los datos
        $data['numComprobante'] = $newComprobante;

        // Insertar la venta
        return $this->db->insert("venta", $data);
    }

    public function saveDetail($data) {
        return $this->db->insert("detalle_venta", $data);
    }

    public function update($data, $id) {
        $this->db->where("id", $id);
        return $this->db->update("venta", $data);
    }

    public function getSale($id) {
        $this->db->select("v.*");
        $this->db->from("venta v");
        $this->db->where("v.id", $id);
        $result = $this->db->get();
        return $result->row();
    }

    public function getSales() {
        $this->db->select("v.*, c.nombre as client");
        $this->db->from("venta v");
        $this->db->join("cliente c", "c.id = v.idCliente");
        $this->db->where('v.estado', 1);
        $results = $this->db->get();
        return $results->result();
    }

    public function getProducts($searchTerm) {
        $this->db->select("p.id, p.nombre as label, p.precio as price, p.stock, p.imei");
        $this->db->from("producto p");
        $this->db->where("p.estado", 1);
        $this->db->group_start();
        $this->db->like("p.nombre", $searchTerm);
        $this->db->or_like("p.imei", $searchTerm);
        $this->db->group_end();

        $results = $this->db->get();
        return $results->result_array();
    }

    public function getClients() {
        $this->db->select("c.id, c.nombre, c.num_documento");
        $this->db->from("cliente c");
        $results = $this->db->get();
        return $results->result();
    }

    public function getId() {
        return $this->db->insert_id();
    }

    public function delete($id) {
        $this->db->select("idProducto, cantidad");
        $this->db->from("detalle_venta");
        $this->db->where("idVenta", $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $detalleVentas = $query->result();

            foreach ($detalleVentas as $detalle) {
                $idProducto = $detalle->idProducto;
                $cantidadVendida = $detalle->cantidad;

                $this->db->set("stock", "stock + " . ((int)$cantidadVendida), false);
                $this->db->where("id", $idProducto);
                $this->db->update("producto");

                $this->db->select("stock");
                $this->db->from("producto");
                $this->db->where("id", $idProducto);
                $producto = $this->db->get()->row();

                if ($producto->stock > 0) {
                    $this->db->set("estado", 1);
                    $this->db->where("id", $idProducto);
                    $this->db->update("producto");
                }
            }
        }

        $data = array(
            'estado' => 0,
            'idUsuario' => $this->session->userdata('id')
        );

        $this->db->where("id", $id);

        if ($this->db->update("venta", $data)) {
            return array("success", "Venta eliminada correctamente, el producto fue habilitado nuevamente y el stock fue restablecido.");
        } else {
            return array("error", "No se pudo eliminar. Inténtelo de nuevo.");
        }
    }
}
