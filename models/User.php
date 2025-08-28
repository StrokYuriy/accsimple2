<?php
class User {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY last_name, first_name");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM users WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function getContractsByUserId($userId) {
        $sql = "SELECT c.* FROM contracts c 
                JOIN user_contracts uc ON c.id = uc.contract_id 
                WHERE uc.user_id = ?";
        $stmt = $this->db->query($sql, [$userId]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO users (first_name, last_name) VALUES (?, ?)";
        $this->db->query($sql, [$data['first_name'], $data['last_name']]);
        return $this->db->getConnection()->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE users SET first_name = ?, last_name = ? WHERE id = ?";
        $this->db->query($sql, [$data['first_name'], $data['last_name'], $id]);
    }

    public function delete($id) {
        $this->db->query("DELETE FROM user_contracts WHERE user_id = ?", [$id]);
        $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function linkContract($userId, $contractId) {
        $sql = "INSERT INTO user_contracts (user_id, contract_id) VALUES (?, ?)";
        $this->db->query($sql, [$userId, $contractId]);
    }

    public function unlinkContract($userId, $contractId) {
        $sql = "DELETE FROM user_contracts WHERE user_id = ? AND contract_id = ?";
        $this->db->query($sql, [$userId, $contractId]);
    }
}
