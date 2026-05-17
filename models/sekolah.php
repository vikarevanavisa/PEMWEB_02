<?php
// models/sekolah.php - Model for tb_sekolah (Level)
class SekolahModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM tb_sekolah ORDER BY id");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tb_sekolah WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($nama) {
        $stmt = $this->db->prepare("INSERT INTO tb_sekolah (nama) VALUES (?)");
        $stmt->bind_param('s', $nama);
        return $stmt->execute();
    }

    public function update($id, $nama) {
        $stmt = $this->db->prepare("UPDATE tb_sekolah SET nama=? WHERE id=?");
        $stmt->bind_param('si', $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tb_sekolah WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function isUsedByInput($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM tb_input WHERE idlevel=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['total'] > 0;
    }
}
?>
