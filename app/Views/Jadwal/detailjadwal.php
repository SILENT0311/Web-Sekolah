<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
            <div class="card-header">
              <h1> Detail Jadwal Mengajar</h1>
            </div>
            <div class="card-body">
              <h5 class="card-title">Id Nama : <?= $siswa['id_nama']; ?></h5>
              <p class="card-text">Jam Mengajar : <?= $siswa['jml_jammengajar']; ?></p>
              <p class="card-text">Kelas : <?= $siswa['kelas']; ?></p>
              <p class="card-text">Mata Pelajaran : <?= $siswa['mapel']; ?></p>
              <a href="/Pegawai/editjadwal/<?= $siswa['id_nama']; ?>" class="btn btn-light">Edit Data</a><br>
              <a href="/Pegawai/deletejadwal/<?= $siswa['id_nama']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
              <a href="/Pegawai/isidatajadwalpegawai" class="btn btn-success">Kembali ke Daftar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>