<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function getVentasPorFechas($fechaInicio = null, $fechaFin = null) {
        // Seleccionamos los campos necesarios
        $this->db->select('v.id, 
                           v.fecha, 
                           c.nombre AS cliente, 
                           p.nombre AS producto, 
                           SUM(dv.cantidad) AS cantidad_productos, 
                           SUM((dv.cantidad * dv.precio) - dv.descuento) AS total_venta'); // Aplicación del descuento en el total
        $this->db->from('venta v');
        $this->db->join('detalle_venta dv', 'dv.idVenta = v.id');
        $this->db->join('cliente c', 'c.id = v.idCliente');
        $this->db->join('producto p', 'p.id = dv.idProducto');
    
        // Si se pasan ambas fechas, se filtra correctamente por el rango
        if ($fechaInicio && $fechaFin) {
            // Aseguramos que las fechas estén bien formateadas en 'Y-m-d'
            $fechaInicio = date('Y-m-d', strtotime($fechaInicio));
            
            // Ajustamos la fecha de fin para que incluya todo el día (hasta las 23:59:59)
            $fechaFin = date('Y-m-d 23:59:59', strtotime($fechaFin));
    
            // Aplicamos el filtro de fechas para que también se incluya la fecha de fin
            $this->db->where('v.fecha >=', $fechaInicio);
            $this->db->where('v.fecha <=', $fechaFin); // Asegura que la fecha de fin esté incluida hasta el final del día
        }
    
        // Filtro para que solo se muestren ventas válidas
        $this->db->where('v.estado', 1); 
    
        // Agrupamos los resultados
        $this->db->group_by('v.id, v.fecha, c.nombre, p.nombre');
        // Ordenamos los resultados por fecha ascendente
        $this->db->order_by('v.fecha', 'ASC');
        
        // Ejecutamos la consulta y obtenemos el resultado
        return $this->db->get()->result();
    }
    
    
    public function getProductosMasVendidos($fechaInicio = null, $fechaFin = null) {
        $this->db->select('
            p.nombre AS producto,
            SUM(dv.cantidad) AS total_vendido,
            SUM(dv.cantidad * dv.precio) - SUM(v.descuento) AS total_bs
        ');
        $this->db->from('detalle_venta dv');
        $this->db->join('producto p', 'p.id = dv.idProducto');
        $this->db->join('venta v', 'v.id = dv.idVenta');

        // Filtro: solo ventas válidas y productos activos
        $this->db->where('v.estado', 1);
        $this->db->where('p.estado', 2);

        // ✅ Filtro adicional por rango de fechas (si se especifica)
        if (!empty($fechaInicio) && !empty($fechaFin)) {
            $fechaInicio = date('Y-m-d', strtotime($fechaInicio));
            $fechaFin = date('Y-m-d 23:59:59', strtotime($fechaFin));

            $this->db->where('v.fecha >=', $fechaInicio);
            $this->db->where('v.fecha <=', $fechaFin);
        }

        // Agrupamos y ordenamos
        $this->db->group_by('p.nombre');
        $this->db->order_by('total_vendido', 'DESC');
        $this->db->limit(10);

        $query = $this->db->get();

        if (!$query) {
            log_message('error', 'Error en getProductosMasVendidos: ' . $this->db->last_query());
            return [];
        }

        return $query->result();
    }

    
    public function getClientesFieles() {
        // Seleccionar el nombre del cliente, el total comprado con descuento y el número de compras
        $this->db->select('c.nombre AS nombre_cliente, 
                           SUM((dv.cantidad * dv.precio) - dv.descuento) AS total_comprado, 
                           COUNT(dv.idVenta) AS numero_compras');
        $this->db->from('venta v');
        $this->db->join('detalle_venta dv', 'dv.idVenta = v.id');
        $this->db->join('cliente c', 'c.id = v.idCliente');
        $this->db->where('v.estado', 1); // Solo ventas válidas
    
        $this->db->group_by('c.id, c.nombre');
        $this->db->order_by('numero_compras', 'DESC'); // Ordenar por número de compras
        $this->db->limit(10);
    
        // Ejecutar consulta
        $query = $this->db->get();
    
        // Comprobar si la consulta se ejecutó correctamente
        if (!$query) {
            log_message('error', 'Error en getClientesFieles: ' . $this->db->last_query());
            return []; // Retornar un array vacío en caso de error
        }
    
        $clientes = $query->result();
    
        // Clasificar a los clientes
        foreach ($clientes as $cliente) {
            // Determinar la categoría del cliente basada en el número de compras
            if ($cliente->numero_compras == 1) {
                $cliente->categoria = 'Poco Frecuente';
            } elseif ($cliente->numero_compras >= 2 && $cliente->numero_compras <= 5) {
                $cliente->categoria = 'Frecuente';
            } else {
                $cliente->categoria = 'Muy Frecuente';
            }
        }
    
        return $clientes; // Devuelve el resultado
    }   
   public function getProductosMasVendidosPorCategoria($fechaInicio = null, $fechaFin = null)
    {
        $this->db->select("
            c.nombre AS categoria,
            p.nombre AS producto,
            v.fecha AS fecha_venta,              
            SUM(dv.cantidad) AS total_vendido,
            SUM(dv.cantidad * dv.precio) AS total_recaudado
        ");
        $this->db->from("detalle_venta dv");
        $this->db->join("producto p", "dv.idProducto = p.id");
        $this->db->join("categoria c", "p.idCategoria = c.id");
        $this->db->join("venta v", "dv.idVenta = v.id");
        $this->db->where("v.estado", 1);

        // ✅ Filtro por rango de fechas (incluyendo todo el día final)
        if (!empty($fechaInicio) && !empty($fechaFin)) {
            $fechaInicio = date('Y-m-d', strtotime($fechaInicio));
            $fechaFin = date('Y-m-d 23:59:59', strtotime($fechaFin));
            $this->db->where('v.fecha >=', $fechaInicio);
            $this->db->where('v.fecha <=', $fechaFin);
        }

        // ✅ Agrupar por categoría, producto y fecha
        $this->db->group_by(["c.id", "p.id", "v.fecha"]);
        $this->db->order_by("v.fecha ASC, c.nombre ASC, total_vendido DESC");

        return $this->db->get()->result();
    }
}
?>
