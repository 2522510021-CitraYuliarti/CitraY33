<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Data Mobil</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('Mobil_C/index') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Mobil</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <<a href="<?= base_url('mobil_c/create_mobil') ?>" class="btn btn-primary mb-3">
                  Tambah Data Mobil
              </a>

              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No. Plat</th>
                      <th>Nama Mobil</th>
                      <th>Kursi</th>
                      <th>Bagasi</th>
                      <th>Jenis / Transmisi</th>
                      <th>Tahun Buat</th>
                      <th>Foto Unit</th>
                      <th>Biaya Perhari</th>
                      <th>Cartatan Unit</th>
                      <th>Status Unit</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($dtmobil)) : ?>
                      <?php foreach ($dtmobil as $m) : ?>
                        <tr>
                          <td><?= $m['no_plat'] ?></td>
                          <td><?= $m['nm_mobil'] ?></td>
                          <td><?= $m['nkursi'] ?></td>
                          <td><?= $m['nbagasi'] ?></td>
                          <td><?= $m['jns_mobil'] . '/<br>' . $m['transmisi'] ?></td>
                          <td><?= $m['thn_buat'] ?></td>
                          <td>
                            <?php if (!empty($m['ft_depan'])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($m['ft_depan'])) ?>" alt="Foto Depan" style="width: 70px; height: auto;" class="img-thumbnail mb-1"><br>
                            <?php endif; ?>

                            <?php if (!empty($m['ft_blkg'])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($m['ft_blkg'])) ?>" alt="Foto Belakang" style="width: 70px; height: auto;" class="img-thumbnail mb-1"><br>
                            <?php endif; ?>

                            <?php if (!empty($m['ft_interior'])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($m['ft_interior'])) ?>" alt="Foto Interior" style="width: 70px; height: auto;" class="img-thumbnail">
                            <?php endif; ?>
                          </td>
                          <td><?= $m['hrg_hari'] ?></td>
                          <td><?= $m['cttn_unit'] ?></td>
                          <td><?= $m['status_unit'] ?></td>
                          <td>
                            <a href="<?= base_url('Mobil_C/edit/' . $m['no_plat']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('Mobil_C/hapus/' . $m['no_plat']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                      <!-- Data mobil -->
                    <?php else : ?>
                      <tr>
                        <td colspan="11" class="text-center">Belum ada data mobil.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- /.col-lg-12 -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
  <div class="p-3">
    <h5>Title</h5>
    <p>Sidebar content</p>
  </div>
</aside>
<!-- /.control-sidebar -->