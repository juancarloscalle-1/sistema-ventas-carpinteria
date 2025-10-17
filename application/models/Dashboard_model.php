<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function getCants(){
        $product = $this->db->where("estado", 1)->get("producto")->num_rows();
        $sale = $this->db->where("estado", 1)->get("venta")->num_rows(); // Solo ventas activas
        $client = $this->db->where("estado", 1)->get("cliente")->num_rows();
        $user = $this->db->where("estado", 1)->get("usuario")->num_rows();

        return (object) array(
            "cant_producto" => $product,
            "cant_venta" => $sale,
            "cant_cliente" => $client,
            "cant_usuario" => $user,
        );
    }
    
    public function getSalesYear($year){
        $this->db->select("MONTH(v.fecha) as month, SUM(v.total) as data");
        $this->db->from("venta v");
        $this->db->where("v.estado", 1); // Solo ventas activas
        $this->db->where("v.fecha >=", $year . "-01-01");
        $this->db->where("v.fecha <=", $year . "-12-31");
        $this->db->group_by("month");
        $this->db->order_by("month");
        $results = $this->db->get();
        return $results->result();
    }

    public function getYears(){
        $this->db->select("YEAR(v.fecha) as year");
        $this->db->from("venta v");
        $this->db->where("v.estado", 1); // Solo ventas activas
        $this->db->group_by("year");
        $this->db->order_by("year", "desc");
        $results = $this->db->get();
        return $results->result();
    }
    
    public function getSalesWeek() {
        // Consulta para ventas activas (estado = 1)
        $query = $this->db->query("SELECT DAYOFWEEK(v.fecha) AS day, SUM(v.total) AS data 
                                     FROM `venta` AS v 
                                     WHERE YEARWEEK(v.fecha) = YEARWEEK(CURDATE()) 
                                     AND v.estado = 1  -- Solo ventas activas
                                     GROUP BY day 
                                     ORDER BY day");
        return $query->result();
    }

}
