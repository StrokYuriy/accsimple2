<?php
class Contract {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM contracts ORDER BY name");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->query("SELECT * FROM contracts WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function getUsersByContractId($contractId) {
        $sql = "SELECT u.* FROM users u 
                JOIN user_contracts uc ON u.id = uc.user_id 
                WHERE uc.contract_id = ?";
        $stmt = $this->db->query($sql, [$contractId]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO contracts (name, amount) VALUES (?, ?)";
        $this->db->query($sql, [$data['name'], $data['amount']]);
        return $this->db->getConnection()->lastInsertId();
    }

    public function update($id, $data) {
        $sql = "UPDATE contracts SET name = ?, amount = ? WHERE id = ?";
        $this->db->query($sql, [$data['name'], $data['amount'], $id]);
    }

    public function delete($id) {
        $this->db->query("DELETE FROM user_contracts WHERE contract_id = ?", [$id]);
        $this->db->query("DELETE FROM contracts WHERE id = ?", [$id]);
    }
}
