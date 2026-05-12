<?php

namespace App\Models;

use CodeIgniter\Model;

class TstatusModel extends Model
{
  protected $table = 'status_pegawai';
  protected $primaryKey = "nip";
  protected $useAutoIncrement = false;
  protected $allowedFields = ['nip', 'status_asn', 'status_pegawai', 'instansi', 'tgl_cpns', 'tgl_pns', 'sk_golongan', 'gapok'];
  public function getstatus($nip = false)
  {
    if ($nip == false) {
      return $this->findAll();
    }
    return $this->where(['nip' =>
    $nip])->first();
  }
  public function lstatus()
  {
    $query = $this->db->table('status_pegawai')
      ->join('biodata', 'status_pegawai.nip=biodata.nip')
      ->get();

    return $query;
  }
}
