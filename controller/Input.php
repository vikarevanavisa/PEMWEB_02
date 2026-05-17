<?php
// controller/Input.php
require_once dirname(__DIR__) . '/koneksi.php';
require_once dirname(__DIR__) . '/models/input.php';

class InputController {
    private $model;

    public function __construct() {
        global $koneksi;
        $this->model = new InputModel($koneksi);
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function getById($id) {
        return $this->model->getById((int)$id);
    }

    public function insert($data, $file = null) {
        // Handle file upload
        $foto = null;
        if ($file && !empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $foto = 'school_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/img/' . $foto);
            }
        }
        $data['foto_sekolah'] = $foto;
        return $this->model->insert($data);
    }

    public function update($id, $data, $file = null, $old_foto = null) {
        $foto = $old_foto;
        if ($file && !empty($file['name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                // Delete old
                if ($old_foto && file_exists(dirname(__DIR__) . '/img/' . $old_foto)) {
                    unlink(dirname(__DIR__) . '/img/' . $old_foto);
                }
                $foto = 'school_' . time() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/img/' . $foto);
            }
        }
        $data['foto_sekolah'] = $foto;
        return $this->model->update((int)$id, $data);
    }

    public function delete($id) {
        $row = $this->model->getById((int)$id);
        if ($row && !empty($row['foto_sekolah'])) {
            $path = dirname(__DIR__) . '/img/' . $row['foto_sekolah'];
            if (file_exists($path)) unlink($path);
        }
        return $this->model->delete((int)$id);
    }
}
?>