<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Save a new user in the database
    public function save($data) {
        try {
            $this->db->insert("usuario", $data);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error saving user: ' . $e->getMessage());
            return false;
        }
    }

    // Update existing user data
    public function update($data, $id) {
        try {
            $this->db->where("id", $id);
            return $this->db->update("usuario", $data);
        } catch (Exception $e) {
            log_message('error', 'Error updating user: ' . $e->getMessage());
            return false;
        }
    }

    // Retrieve a specific user by ID
    public function getUser($id) {
        $this->db->select("*");
        $this->db->from("usuario");
        $this->db->where("id", $id);
        $this->db->where("estado", 1); // Only select active users
        $result = $this->db->get();
        return $result->row(); // Return a single row
    }

    // Retrieve all active users
    public function getUsers() {
        $this->db->select("*");
        $this->db->from("usuario");
        $this->db->where("estado", 1); // Only select active users
        $results = $this->db->get();
        return $results->result(); // Return multiple rows
    }

    // Soft-delete a user (logical deletion by setting estado = 0)
    public function delete($id) {
        try {
            $this->db->where("id", $id);
            return $this->db->update("usuario", array('estado' => 0));
        } catch (Exception $e) {
            log_message('error', 'Error deleting user: ' . $e->getMessage());
            return false;
        }
    }

    // Retrieve the next user ID
    public function getId() {
        $this->db->select_max('id');
        $result = $this->db->get('usuario')->row();
        return $result->id + 1; // Increment the max ID by 1
    }
}
?>
