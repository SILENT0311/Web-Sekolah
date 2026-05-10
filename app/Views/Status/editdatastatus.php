<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Edit Status Pegawai</h1>
          <form action="/Pegawai/editdatastatus/<?= $status['nip']; ?>" method="POST"> <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="status_asn" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status ASN</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="status_asn" id="status_asn" autofocus value="<?= $status['status_asn']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="status_pegawai" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status Pegawai</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name=" status_pegawai" id="status_pegawai" value="<?= $status['status_pegawai']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="instansi" class="col-sm-2 col-form-label fw-bold text-light fs-3">Instansi</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="instansi" id="instansi" value="<?= $status['instansi']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="nip" class="col-sm-2 col-form-label fw-bold text-light fs-3">NIP</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="nip" id="nip" value="<?= $status['nip']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_cpns" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal CPNS</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="tgl_cpns" id="tgl_cpns" value="<?= $status['tgl_cpns']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_pns" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal PNS</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="tgl_pns" id="tgl_pns" value="<?= $status['tgl_pns']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="sk_golongan" class="col-sm-2 col-form-labe fw-bold text-light fs-3l">SK Golongan</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="sk_golongan" id="sk_golongan" value="<?= $status['sk_golongan']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="gapok" class="col-sm-2 col-form-label fw-bold text-light fs-3">Gaji Pokok</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="gapok" id="gapok" value="<?= $status['gapok']; ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Ubah Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>