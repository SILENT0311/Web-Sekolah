<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Isi Biodata</h1>
          <form action="/Pegawai/savedatabiodata" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="nip" class="col-sm-2 col-form-label text-light fs-3">NIP</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nip')) ? 'is-invalid' : ''; ?>" name="nip" id="nip" autofocus value="<?= old('nip'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nip'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="id_nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Id Nama</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('id_nama')) ? 'is-invalid' : ''; ?>" name=" id_nama" id="id_nama" value="<?= old('id_nama'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('id_nama'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Nama</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : ''; ?>" name="nama" id="nama" value="<?= old('nama'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nama'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="status" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('status')) ? 'is-invalid' : ''; ?>" name="status" id="status" value="<?= old('status'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('status'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_lahir" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal Lahir</label>
              <div class="col-sm-10">
                <input type="date" class="form-control <?= ($validation->hasError('tgl_lahir')) ? 'is-invalid' : ''; ?>" name="tgl_lahir" id="tgl_lahir" value="<?= old('tgl_lahir'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('tgl_lahir'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="tempat_lahir" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tempat Lahir</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('tempat_lahir')) ? 'is-invalid' : ''; ?>" name="tempat_lahir" id="tempat_lahir" value="<?= old('tempat_lahir'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('tempat_lahir'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="alamat" class="col-sm-2 col-form-label fw-bold text-light fs-3">Alamat </label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : ''; ?>" name="alamat" id="alamat" value="<?= old('alamat'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('alamat'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="no_hp" class="col-sm-2 col-form-label fw-bold text-light fs-3">No Hp</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('no_hp')) ? 'is-invalid' : ''; ?>" name="no_hp" id="no_hp" value="<?= old('no_hp'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('no_hp'); ?>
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