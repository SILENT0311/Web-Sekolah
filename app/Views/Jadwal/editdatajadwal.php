<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Edit Jadwal Mengajar</h1>
          <form action="/Pegawai/editdatajadwal/<?= $jadwal['id_nama']; ?>" method="POST"> <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="id_nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Id Siswa</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="id_nama" id="id_nama" autofocus value="<?= $jadwal['id_nama']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="jml_jammengajar" class="col-sm-2 col-form-label fw-bold text-light fs-3">Nama Siswa</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="jml_jammengajar" id="jml_jammengajar" value="<?= $jadwal['jml_jammengajar']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="kelas" class="col-sm-2 col-form-label fw-bold text-light fs-3">Kelas</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="kelas" id="kelas" value="<?= $jadwal['kelas']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="mapel" class="col-sm-2 col-form-label fw-bold text-light fs-3">Mata Pelajaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="mapel" id="mapel" value="<?= $jadwal['mapel']; ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Ubah Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>