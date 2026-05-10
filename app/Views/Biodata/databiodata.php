<header class="masthead d-flex align-items-center">
  <div class="container px-4 px-lg-5 text-center">
    <h1 class="mb-1" style="color: white !important">Daftar Biodata</h1>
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
          <!-- <h1> </h1> -->
          <table class="table table-striped table-hover">
            <thead>
              <tr class="table-info">
                <th scope="col">No</th>
                <th scope="col">Nip</th>
                <th scope="col">Id Nama</th>
                <th scope="col">Nama</th>
                <th scope="col">Status</th>
                <th scope="col">Tanggal Lahir</th>
                <th scope="col">Tempat Lahir</th>
                <th scope="col">Alamat</th>
                <th scope="col">No Hp</th>
                <th scope="col">Detail</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($objek as $r) : ?>
                <tr class="table-info">
                  <th scope="row"><?= $no++; ?></th>
                  <td><?= $r['nip']; ?></td>
                  <td><?= $r['id_nama']; ?></td>
                  <td><?= $r['nama']; ?></td>
                  <td><?= $r['status']; ?></td>
                  <td><?= $r['tgl_lahir']; ?></td>
                  <td><?= $r['tempat_lahir']; ?></td>
                  <td><?= $r['alamat']; ?></td>
                  <td><?= $r['no_hp']; ?></td>
                  <th scope="col"><a href="detailbiodata/<?= $r['nip']; ?>" class="btn btn-primary">Detail</></button></th>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a href="/Pegawai/tambahdatabiodata" class="btn btn-primary">Tambah Biodata</a>
        </div>
      </div>
    </div>
    <!-- <a class="btn btn-primary btn-xl" href="#about">Ayokk masukkk!!!</a> -->
  </div>
</header>