<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
            <div class="card-header">
              <h1> Detail Status Pegawai</h1>
            </div>
            <div class="card-body">
              <h5 class="card-title">Status ASN : <?= $status['status_asn']; ?></h5>
              <p class="card-text">Status Pegawai : <?= $status['status_pegawai']; ?></p>
              <p class="card-text">Instansi : <?= $status['instansi']; ?></p>
              <p class="card-text">NIP : <?= $status['nip']; ?></p>
              <p class="card-text">Tanggal CPNS : <?= $status['tgl_cpns']; ?></p>
              <p class="card-text">Tanggal PNS : <?= $status['tgl_pns']; ?></p>
              <p class="card-text">SK Golongan : <?= $status['sk_golongan']; ?></p>
              <p class="card-text">Gaji Pokok : <?= $status['gapok']; ?></p>
              <a href="/Pegawai/editstatus/<?= $status['nip']; ?>" class="btn btn-light">Edit Data</a><br>
              <a href="/Pegawai/deletestatus/<?= $status['nip']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
              <a href="/Pegawai/isidatastatus" class="btn btn-success">Kembali ke Daftar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>