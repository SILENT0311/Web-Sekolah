<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('pesan'); ?>
            </div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('hapus')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('hapus'); ?>
            </div>
          <?php endif; ?>
          <h1 class="text-light"> Daftar Status Pegawai</h1>
          <table class="table table-striped table-hover">
            <thead>
              <tr class="table-info">
                <th scope="col">No</th>
                <th scope="col">Status ASN</th>
                <th scope="col">Status Pegawai</th>
                <th scope="col">Instansi</th>
                <th scope="col">NIP</th>
                <th scope="col">Tanggal CPNS</th>
                <th scope="col">Tanggal PNS</th>
                <th scope="col">SK Golongan</th>
                <th scope="col">Gaji Pokok</th>
                <th scope="col">Detail</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($status as $r) : ?>
                <tr class="table-info">
                  <th scope="row"><?= $no++; ?></th>
                  <td><?= $r->status_asn; ?></td>
                  <td><?= $r->status_pegawai; ?></td>
                  <td><?= $r->instansi; ?></td>
                  <td><?= $r->nip; ?></td>
                  <td><?= $r->tgl_cpns; ?></td>
                  <td><?= $r->tgl_pns; ?></td>
                  <td><?= $r->sk_golongan; ?></td>
                  <td><?= $r->gapok; ?></td>
                  <th scope="col"><a href="detailstatus/<?= $r->nip; ?>" class="btn btn-primary">Detail</></button></th>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a href="/Pegawai/tambahdatastatus" class="btn btn-primary">Tambah Status Pegawai</a>
        </div>
      </div>
    </div>
  </div>
</header>