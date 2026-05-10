<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Isi Jadwal Mengajar</h1>
          <form action="/Pegawai/savedatajadwal" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="id_nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Id Nama</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('id_nama')) ? 'is-invalid' : ''; ?>" name="id_nama" id="id_nama" autofocus value="<?= old('id_nama'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('id_nama'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="jml_jammengajar" class="col-sm-2 col-form-label fw-bold text-light fs-3">Jam Mengajar</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('jml_jammengajar')) ? 'is-invalid' : ''; ?>" name="jml_jammengajar" id="jml_jammengajar" value="<?= old('jml_jammengajar'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('jml_jammengajar'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="kelas" class="col-sm-2 col-form-label fw-bold text-light fs-3">Kelas</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('kelas')) ? 'is-invalid' : ''; ?>" name="kelas" id="kelas" value="<?= old('kelas'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('kelas'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="mapel" class="col-sm-2 col-form-label fw-bold text-light fs-3">Mata Pelajaran</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('mapel')) ? 'is-invalid' : ''; ?>" name="mapel" id="mapel" value="<?= old('mapel'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('mapel'); ?>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>