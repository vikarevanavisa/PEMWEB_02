<?php
// models/input.php - Model for tb_input (Studies)
class InputModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $query = "SELECT p.*, s.nama AS level_nama
                  FROM tb_input p
                  LEFT JOIN tb_sekolah s ON p.idlevel = s.id
                  ORDER BY p.tahun_lulus ASC";
        $result = $this->db->query($query);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, s.nama AS level_nama
                                    FROM tb_input p
                                    LEFT JOIN tb_sekolah s ON p.idlevel = s.id
                                    WHERE p.id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param(
            'sisss',
            $data['nama'],
            $data['idlevel'],
            $data['keterangan'],
            $data['tahun_lulus'],
            $data['foto_sekolah']
        );
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE tb_input SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?"
        );
        $stmt->bind_param(
            'sisssi',
            $data['nama'],
            $data['idlevel'],
            $data['keterangan'],
            $data['tahun_lulus'],
            $data['foto_sekolah'],
            $id
        );
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tb_input WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
?>