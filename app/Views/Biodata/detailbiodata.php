<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
            <div class="card-header">
              <h1> Detail Biodata</h1>
            </div>
            <div class="card-body">
              <h5 class="card-title">NIP : <?= $objek['nip']; ?></h5>
              <p class="card-text">Id Nama : <?= $objek['id_nama']; ?></p>
              <p class="card-text">Nama: <?= $objek['nama']; ?></p>
              <p class="card-text">Status: <?= $objek['status']; ?></p>
              <p class="card-text">Tanggal Lahir: <?= $objek['tgl_lahir']; ?></p>
              <p class="card-text">Tempat Lahir: <?= $objek['tempat_lahir']; ?></p>
              <p class="card-text">Alamat: <?= $objek['alamat']; ?></p>
              <p class="card-text">No Hp: <?= $objek['no_hp']; ?></p>
              <a href="/Pegawai/editbiodata/<?= $objek['nip']; ?>" class="btn btn-light">Edit Data</a><br>
              <a href="/Pegawai/deletebiodata/<?= $objek['nip']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
              <a href="/Pegawai/isidatabiodata" class="btn btn-success">Kembali ke Daftar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>