<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Entri Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Penyewa_C021/index') ?>">Master Penyewa</a>
            </li>
            <li class="breadcrumb-item active">Entri Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-primary">

        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user-plus"></i>
            Form Entri Data Penyewa
          </h3>
        </div>
        <form action="<?= base_url('Penyewa_C021/simpan') ?>" method="post" 
            enctype="multipart/form-data">
            
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_plg021">Username Penyewa</label>
                  <input type="text" class="form-control" id="user_plg021" name="user_plg021" maxlength="50" placeholder="Masukkan username penyewa" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="sandi021">Password / Sandi</label>
                  <input type="password" class="form-control" id="sandi021" name="sandi021" placeholder="Masukkan kata sandi" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="nik021">NIK</label>
                  <input type="text" class="form-control" id="nik021" name="nik021" maxlength="21" placeholder="Contoh: 1971012345670001" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="nm_lngkp021">Nama Lengkap</label>
                  <input type="text" class="form-control" id="nm_lngkp021" name="nm_lngkp021" maxlength="100" placeholder="Masukkan nama lengkap" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="no_hp021">No. HP / WhatsApp</label>
                  <input type="text" class="form-control" id="no_hp021" name="no_hp021" maxlength="21" placeholder="Contoh: 081234567890" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="almt_lngkp021">Alamat Lengkap</label>
              <textarea class="form-control" id="almt_lngkp021" name="almt_lngkp021" rows="3" placeholder="Masukkan alamat lengkap sesuai KTP" required></textarea>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_ktp">Foto KTP</label>
                  <input type="file" class="form-control-file" id="ft_ktp" name="ft_ktp" accept="image/png, image/jpeg, image/jpg">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_sim_a">Foto SIM A</label>
                  <input type="file" class="form-control-file" id="ft_sim_a" name="ft_sim_a" accept="image/png, image/jpeg, image/jpg">
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan Data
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