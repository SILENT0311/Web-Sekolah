<?php

namespace App\Controllers;

use App\Models\TbiodataModel;
use App\Models\TjadwalModel;
use App\Models\TstatusModel;


class Pegawai extends BaseController
{
  protected $Objek, $Jadwal, $Status;
  public function __construct()
  {
    $this->Objek = new TbiodataModel();
    $this->Jadwal = new TjadwalModel();
    $this->Status = new TstatusModel();
  }
  public function index()
  {
    echo view('Layout/header');
    echo view('Biodata/index');
    echo view('Layout/footer');
  }

  // Guru
  public function isidatabiodata()
  {
    $Objek = $this->Objek->findAll();
    $data = [
      'title' => 'Data Guru',
      'objek' => $Objek
    ];
    echo view('Layout/header', $data);
    echo view('Biodata/databiodata');
    echo view('Layout/footer');
  }
  public function tambahdatabiodata()
  {
    session(); //boleh di letakan pada BaseController
    $data = [
      'title' => 'Formulir Tambah Biodata',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('Biodata/tambahdatabiodata');
    echo view('Layout/footer');
  }
  public function savedatabiodata()
  {
    if (!$this->validate([
      'nip' => [
        'rules' => 'required|is_unique[biodata.nip]',
        'errors' => [
          'required' => 'Nip Harus diisi',
          'is_unique' => '{field} Nip Sudah Terdaftar'
        ]
      ],
      'id_nama' => [
        'rules' => 'required[biodata.id_nama]',
        'errors' => [
          'required' => 'Id Nama Harus diisi',
        ]
      ],
      'nama' => [
        'rules' => 'required[biodata.nama]',
        'errors' => [
          'required' => 'Nama Harus diisi',
        ]
      ],
      'status' => [
        'rules' => 'required[biodata.status]',
        'errors' => [
          'required' => 'Nama Status Harus diisi',
        ]
      ],
      'tgl_lahir' => [
        'rules' => 'required[biodata.tgl_lahir]',
        'errors' => [
          'required' => 'Tanggal Lahir Harus diisi',
        ]
      ],
      'tempat_lahir' => [
        'rules' => 'required[biodata.tempat_lahir]',
        'errors' => [
          'required' => 'Tempat Lahir Harus diisi',
        ]
      ],
      'alamat' => [
        'rules' => 'required[biodata.alamat]',
        'errors' => [
          'required' => 'Alamat Harus diisi',
        ]
      ],
      'no_hp' => [
        'rules' => 'required[biodata.no_hp]',
        'errors' => [
          'required' => 'Nomor HP Harus diisi',
        ]
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Pegawai/tambahdatabiodata')->withInput()->with('validation', $validation);
    }
    $this->Objek->save([
      'nip' => $this->request->getVar('nip'),
      'id_nama' => $this->request->getVar('id_nama'),
      'nama' => $this->request->getVar('nama'),
      'status' => $this->request->getVar('status'),
      'tgl_lahir' => $this->request->getVar('tgl_lahir'),
      'tempat_lahir' => $this->request->getVar('tempat_lahir'),
      'alamat' => $this->request->getVar('alamat'),
      'no_hp' => $this->request->getVar('no_hp')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
    return redirect()->to('/Pegawai/isidatabiodata');
  }
  public function detailbiodata($nip)
  {
    $Objek = $this->Objek->getobjek($nip);
    $data['title'] = 'Detail Data Biodata ' . $nip;
    $data2['objek'] = $Objek;
    echo view('Layout/header', $data);
    echo view('Biodata/detailbiodata', $data2);
    echo view('Layout/footer');
  }
  public function deletebiodata($nip)
  {
    $this->Objek->delete($nip);
    session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
    return redirect()->to('/Pegawai/isidatabiodata');
  }
  public function editbiodata($nip)
  {
    $Objek = $this->Objek->getobjek($nip);
    $data = [
      'title' => 'Edit Data Biodata ' . $Objek['nip'],
      'objek' => $Objek,
    ];
    echo view('Layout/header', $data);
    echo view('Biodata/editdatabiodata');
    echo view('Layout/footer');
  }
  public function editdatabiodata($nip)
  {
    $this->Objek->save([
      'nip' => $this->request->getVar('nip'),
      'id_nama' => $this->request->getVar('id_nama'),
      'nama' => $this->request->getVar('nama'),
      'status' => $this->request->getVar('status'),
      'tgl_lahir' => $this->request->getVar('tgl_lahir'),
      'tempat_lahir' => $this->request->getVar('tempat_lahir'),
      'alamat' => $this->request->getVar('alamat'),
      'no_hp' => $this->request->getVar('no_hp')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
    return redirect()->to('/Pegawai/isidatabiodata');
  }

  // Siswa
  public function isidatajadwalpegawai()
  {
    $Jadwal = $this->Jadwal->ljadwal()->getResult();
    // $Jadwal = $this->Jadwal->findAll();
    $data = [
      'title' => 'Data Jadwal',
      'jadwal' => $Jadwal
    ];
    echo view('Layout/header', $data);
    echo view('Jadwal/datajadwal');
    echo view('Layout/footer');
  }
  public function tambahdatajadwal()
  {
    session(); //boleh di letakan pada BaseController
    $data = [
      'title' => 'Formulir Tambah Data Jadwal',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('Jadwal/tambahdatajadwal');
    echo view('Layout/footer');
  }
  public function savedatajadwal()
  {
    if (!$this->validate([
      'id_nama' => [
        'rules' => 'required|is_unique[jadwal_mengajar.id_nama]',
        'errors' => [
          'required' => 'Id Nama Harus diisi',
          'is_unique' => '{field} Id Nama Sudah Terdaftar'
        ]
      ],
      'jml_jammengajar' => [
        'rules' => 'required[jadwal_mengajar.jml_jammengajar]',
        'errors' => [
          'required' => 'Jumlah Jam Mengajar Harus diisi',
        ]
      ],
      'kelas' => [
        'rules' => 'required[jadwal_mengajar.kelas]',
        'errors' => [
          'required' => 'Kelas Harus diisi',
        ]
      ],
      'mapel' => [
        'rules' => 'required[jadwal_mengajar.mapel]',
        'errors' => [
          'required' => 'Mata Pelajaran Harus diisi',
        ]
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Pegawai/tambahdatajadwal')->withInput()->with('validation', $validation);
    }
    $this->Jadwal->save([
      'id_nama' => $this->request->getVar('id_nama'),
      'jml_jammengajar' => $this->request->getVar('jml_jammengajar'),
      'kelas' => $this->request->getVar('kelas'),
      'mapel' => $this->request->getVar('mapel')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
    return redirect()->to('/Pegawai/isidatajadwalpegawai');
  }
  public function detailjadwal($id_nama)
  {
    $Jadwal = $this->Jadwal->getjadwal($id_nama);
    $data['title'] = 'Detail Data Jadwal ' . $id_nama;
    $data2['siswa'] = $Jadwal;
    echo view('Layout/header', $data);
    echo view('Jadwal/detailjadwal', $data2);
    echo view('Layout/footer');
  }
  public function deletejadwal($id_nama)
  {
    $this->Jadwal->delete($id_nama);
    session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
    return redirect()->to('/Pegawai/isidatajadwalpegawai');
  }
  public function editjadwal($id_nama)
  {
    $Jadwal = $this->Jadwal->getjadwal($id_nama);
    $data = [
      'title' => 'Edit Data Jadwal ' . $Jadwal['id_nama'],
      'jadwal' => $Jadwal,
    ];
    echo view('Layout/header', $data);
    echo view('Jadwal/editdatajadwal');
    echo view('Layout/footer');
  }
  public function editdatajadwal($id_nama)
  {
    $this->Jadwal->save([
      'id_nama' => $this->request->getVar('id_nama'),
      'jml_jammengajar' => $this->request->getVar('jml_jammengajar'),
      'kelas' => $this->request->getVar('kelas'),
      'mapel' => $this->request->getVar('mapel')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
    return redirect()->to('/Pegawai/isidatajadwalpegawai');
  }

  // Nilai siswa
  public function isidatastatus()
  {
    $Status = $this->Status->lstatus()->getResult();
    // $Status = $this->Status->findAll();
    $data = [
      'title' => 'Data Status',
      'status' => $Status
    ];
    echo view('Layout/header', $data);
    echo view('Status/datastatus');
    echo view('Layout/footer');
  }
  public function tambahdatastatus()
  {
    session(); //boleh di letakan pada BaseController
    $data = [
      'title' => 'Formulir Tambah Nilai Siswa',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('Status/tambahdatastatus');
    echo view('Layout/footer');
  }
  public function savedatastatus()
  {
    if (!$this->validate([
      'nip' => [
        'rules' => 'required|is_unique[status_pegawai.nip]',
        'errors' => [
          'required' => 'Nip Harus diisi',
          'is_unique' => '{field} Nip Sudah Terdaftar'
        ]
      ],
      'status_pegawai' => [
        'rules' => 'required[status_pegawai.status_pegawai]',
        'errors' => [
          'required' => 'Status Pegawai Harus diisi',
        ]
      ],
      'instansi' => [
        'rules' => 'required[status_pegawai.instansi]',
        'errors' => [
          'required' => 'Instansi Harus diisi',
        ]
      ],
      'status_asn' => [
        'rules' => 'required[status_pegawai.status_asn]',
        'errors' => [
          'required' => 'Status ASN Harus diisi',
        ]
      ],
      'tgl_cpns' => [
        'rules' => 'required[status_pegawai.tgl_cpns]',
        'errors' => [
          'required' => 'Tanggal CPNS Harus diisi',
        ]
      ],
      'tgl_pns' => [
        'rules' => 'required[status_pegawai.tgl_pns]',
        'errors' => [
          'required' => 'Tanggal PNS Harus diisi',
        ]
      ],
      'sk_golongan' => [
        'rules' => 'required[status_pegawai.sk_golongan]',
        'errors' => [
          'required' => 'SK Golongan Harus diisi',
        ]
        ],
      'gapok' => [
        'rules' => 'required[status_pegawai.gapok]',
        'errors' => [
          'required' => 'Gaji Pokok Harus diisi',
        ]
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Pegawai/tambahdatastatus')->withInput()->with('validation', $validation);
    }
    $this->Status->save([
      'status_asn' => $this->request->getVar('status_asn'),
      'status_pegawai' => $this->request->getVar('status_pegawai'),
      'instansi' => $this->request->getVar('instansi'),
      'nip' => $this->request->getVar('nip'),
      'tgl_cpns' => $this->request->getVar('tgl_cpns'),
      'tgl_pns' => $this->request->getVar('tgl_pns'),
      'sk_golongan' => $this->request->getVar('sk_golongan'),
      'gapok' => $this->request->getVar('gapok')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Simpan');
    return redirect()->to('/Pegawai/isidatastatus');
  }
  public function detailstatus($nip)
  {
    $Status = $this->Status->getstatus($nip);
    $data['title'] = 'Detail Data Status ' . $nip;
    $data2['status'] = $Status;
    echo view('Layout/header', $data);
    echo view('Status/detailstatus', $data2);
    echo view('Layout/footer');
  }
  public function deletestatus($nip)
  {
    $this->Status->delete($nip);
    session()->setFlashdata('hapus', 'Data Telah Berhasil di Hapus');
    return redirect()->to('/Pegawai/isidatastatus');
  }
  public function editstatus($nip)
  {
    $Status = $this->Status->getstatus($nip);
    $data = [
      'title' => 'Edit Data Status ' . $Status['nip'],
      'status' => $Status,
    ];
    echo view('Layout/header', $data);
    echo view('Status/editdatastatus');
    echo view('Layout/footer');
  }
  public function editdatastatus($nip)
  {
    $this->Status->save([
      'status_asn' => $this->request->getVar('status_asn'),
      'status_pegawai' => $this->request->getVar('status_pegawai'),
      'instansi' => $this->request->getVar('instansi'),
      'nip' => $this->request->getVar('nip'),
      'tgl_cpns' => $this->request->getVar('tgl_cpns'),
      'tgl_pns' => $this->request->getVar('tgl_pns'),
      'sk_golongan' => $this->request->getVar('sk_golongan'),
      'gapok' => $this->request->getVar('gapok')
    ]);
    session()->setFlashdata('pesan', 'Data Telah Berhasil di Perbaiki');
    return redirect()->to('/Pegawai/isidatastatus');
  }
}
// <?php echo base_url();
