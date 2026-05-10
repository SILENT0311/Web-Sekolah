<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <div class="container">
      <div class="row">
        <div class="col">
          <!-- <a href="/Albumkpop/tlaptrans" class="btn btn-primary">Tampil Data Transaksi</a> -->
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
          <h1 class="text-light"> Daftar Jadwal Mengajar</h1>
          <table class="table table-striped table-hover">
            <thead>
              <tr class="table-info">
                <th scope="col">No</th>
                <th scope="col" hidden>Id Nama</th>
                <th scope="col">Nama</th>
                <th scope="col">Jumlah Jam Mengajar</th>
                <th scope="col">Kelas</th>
                <th scope="col">Mapel</th>
                <th scope="col">Detail</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($jadwal as $r) : ?>
                <tr class="table-info">
                  <th scope="row"><?= $no++; ?></th>
                  <td hidden><?= $r->id_nama; ?></td>
                  <td><?= $r->nama; ?></td>
                  <td><?= $r->jml_jammengajar; ?></td>
                  <td><?= $r->kelas; ?></td>
                  <td><?= $r->mapel; ?></td>
                  <th scope="col"><a href="detailjadwal/<?= $r->id_nama; ?>" class="btn btn-primary">Detail</></button></th>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a href="/Pegawai/tambahdatajadwal" class="btn btn-primary">Tambah Jadwal Mengajar</a>
        </div>
      </div>
    </div>
  </div>
</header>