<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Update Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Penyewa_C021/index') ?>">Master Penyewa</a>
            </li>
            <li class="breadcrumb-item active">Update Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-warning">

        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user-edit"></i>
            Form Update Data Penyewa
          </h3>
        </div>
        <form action="<?= base_url('Penyewa_C021/UpdatePenyewa') ?>" method="post"
            enctype="multipart/form-data">

          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_plg021">Username Penyewa</label>
                  <input type="text" class="form-control" id="user_plg021" name="user_plg021" maxlength="50" value="<?= $penyewa['user_plg021'] ?>" readonly required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="sandi021">Password / Sandi</label>
                  <input type="text" class="form-control" id="sandi021" name="sandi021" value="<?= $penyewa['sandi021'] ?>" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="nik021">NIK</label>
                  <input type="text" class="form-control" id="nik021" name="nik021" maxlength="21" value="<?= $penyewa['nik021'] ?>" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="nm_lngkp021">Nama Lengkap</label>
                  <input type="text" class="form-control" id="nm_lngkp021" name="nm_lngkp021" maxlength="100" value="<?= $penyewa['nm_lngkp021'] ?>" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="no_hp021">No. HP / WhatsApp</label>
                  <input type="text" class="form-control" id="no_hp021" name="no_hp021" maxlength="21" value="<?= $penyewa['no_hp021'] ?>" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="almt_lngkp021">Alamat Lengkap</label>
              <textarea class="form-control" id="almt_lngkp021" name="almt_lngkp021" rows="3" required><?= $penyewa['almt_lngkp021'] ?></textarea>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_ktp">Foto KTP</label>
                  <?php if (!empty($penyewa['ft_ktp'])): ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . rawurlencode($penyewa['ft_ktp'])) ?>" alt="Foto KTP" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_ktp" name="ft_ktp" accept="image/png, image/jpeg, image/jpg">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="text" name="ft_ktp_asli" value="<?= $penyewa['ft_ktp'] ?>" hidden>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_sim_a">Foto SIM A</label>
                  <?php if (!empty($penyewa['ft_sim_a'])): ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . rawurlencode($penyewa['ft_sim_a'])) ?>" alt="Foto SIM A" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_sim_a" name="ft_sim_a" accept="image/png, image/jpeg, image/jpg">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="text" name="ft_sim_a_asli" value="<?= $penyewa['ft_sim_a'] ?>" hidden>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-warning">
              <i class="fas fa-save"></i> Update Data
            </button>
            <a href="<?= base_url('Penyewa_C021/index') ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>