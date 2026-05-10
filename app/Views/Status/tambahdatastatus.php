<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Isi Status Pegawai</h1>
          <form action="/Pegawai/savedatastatus" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="status_asn" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status ASN</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('status_asn')) ? 'is-invalid' : ''; ?>" name="status_asn" id="status_asn" autofocus value="<?= old('status_asn'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('status_asn'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="status_pegawai" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status Pegawai</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('status_pegawai')) ? 'is-invalid' : ''; ?>" name=" status_pegawai" id="status_pegawai" value="<?= old('status_pegawai'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('status_pegawai'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="instansi" class="col-sm-2 col-form-label fw-bold text-light fs-3">Instansi</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('instansi')) ? 'is-invalid' : ''; ?>" name="instansi" id="instansi" value="<?= old('instansi'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('instansi'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="nip" class="col-sm-2 col-form-label fw-bold text-light fs-3">NIP</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nip')) ? 'is-invalid' : ''; ?>" name="nip" id="nip" value="<?= old('nip'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nip'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_cpns" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal CPNS</label>
              <div class="col-sm-10">
                <input type="date" class="form-control <?= ($validation->hasError('tgl_cpns')) ? 'is-invalid' : ''; ?>" name="tgl_cpns" id="tgl_cpns" value="<?= old('tgl_cpns'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('tgl_cpns'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_pns" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal PNS</label>
              <div class="col-sm-10">
                <input type="date" class="form-control <?= ($validation->hasError('tgl_pns')) ? 'is-invalid' : ''; ?>" name="tgl_pns" id="tgl_pns" value="<?= old('tgl_pns'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('tgl_pns'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="sk_golongan" class="col-sm-2 col-form-label fw-bold text-light fs-3">SK Golongan</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('sk_golongan')) ? 'is-invalid' : ''; ?>" name="sk_golongan" id="sk_golongan" value="<?= old('sk_golongan'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('sk_golongan'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="gapok" class="col-sm-2 col-form-label fw-bold text-light fs-3">Gaji Pokok</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('gapok')) ? 'is-invalid' : ''; ?>" name="gapok" id="gapok" value="<?= old('gapok'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('gapok'); ?>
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