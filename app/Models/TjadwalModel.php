<?php

namespace App\Models;

use CodeIgniter\Model;

class TjadwalModel extends Model
{
  protected $table = 'jadwal_mengajar';
  protected $primaryKey = "id_nama";
  protected $useAutoIncrement = false;
  protected $allowedFields = ['id_nama', 'nama', 'jml_jammengajar', 'kelas', 'mapel'];
  public function getjadwal($id_nama = false)
  {
    if ($id_nama == false) {
      return $this->findAll();
    }
    return $this->where(['id_nama' =>
    $id_nama])->first();
  }
  public function ljadwal()
  {
    $query = $this->db->table('jadwal_mengajar')
      ->join('biodata', 'jadwal_mengajar.id_nama=biodata.id_nama')
      ->get();

    return $query;
  }
}
