<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3 text-light">Formulir Edit Biodata</h1>
          <form action="/Pegawai/editdatabiodata/<?= $objek['nip']; ?>" method="POST"> <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="nip" class="col-sm-2 col-form-label fw-bold text-light fs-3">NIP</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="nip" id="nip" autofocus value="<?= $objek['nip']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="id_nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Id Nama</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name=" id_nama" id="id_nama" value="<?= $objek['id_nama']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama" class="col-sm-2 col-form-label fw-bold text-light fs-3">Nama</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="nama" id="nama" value="<?= $objek['nama']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="status" class="col-sm-2 col-form-label fw-bold text-light fs-3">Status</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="status" id="status" value="<?= $objek['status']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="tgl_lahir" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tanggal Lahir</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="tgl_lahir" id="tgl_lahir" value="<?= $objek['tgl_lahir']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="tempat_lahir" class="col-sm-2 col-form-label fw-bold text-light fs-3">Tempat Lahir</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" value="<?= $objek['tempat_lahir']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="alamat" class="col-sm-2 col-form-label fw-bold text-light fs-3">Alamat </label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="alamat" id="alamat" value="<?= $objek['alamat']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="no_hp" class="col-sm-2 col-form-label fw-bold text-light fs-3">No Hp</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="no_hp" id="no_hp" value="<?= $objek['no_hp']; ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Ubah Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>