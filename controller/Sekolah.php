<?php
// controller/Sekolah.php
require_once dirname(__DIR__) . '/koneksi.php';
require_once dirname(__DIR__) . '/models/sekolah.php';

class SekolahController {
    private $model;

    public function __construct() {
        global $koneksi;
        $this->model = new SekolahModel($koneksi);
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function getById($id) {
        return $this->model->getById((int)$id);
    }

    public function insert($nama) {
        $nama = trim($nama);
        if (empty($nama)) return false;
        return $this->model->insert($nama);
    }

    public function update($id, $nama) {
        $nama = trim($nama);
        if (empty($nama)) return false;
        return $this->model->update((int)$id, $nama);
    }

    public function delete($id) {
        return $this->model->delete((int)$id);
    }

    public function isUsed($id) {
        return $this->model->isUsedByInput((int)$id);
    }
}
?>
