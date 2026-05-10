<?php

namespace App\Models;

use CodeIgniter\Model;

class TbiodataModel extends Model
{
  protected $table = 'biodata';
  protected $primaryKey = "nip";
  protected $useAutoIncrement = false;
  protected $allowedFields = ['nip', 'id_nama', 'nama', 'status', 'tgl_lahir', 'tempat_lahir', 'alamat', 'no_hp'];
  public function getobjek($nip = false)
  {
    if ($nip == false) {
      return $this->findAll();
    }
    return $this->where(['nip' =>
    $nip])->first();
  }
  // public function ljadwal()
  // {
  //   $query = $this->db->table('biodata')
  //     ->join('jadwal_mengajar', 'biodata.id_nama=jadwal_mengajar.id_nama')
  //     ->get();

  //   return $query;
  // }
}
