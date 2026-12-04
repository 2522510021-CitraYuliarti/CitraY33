<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Entri Data Mobil</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a>
            </li>
            <li class="breadcrumb-item active">Entri Mobil</li>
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
            <i class="fas fa-car"></i>
            Form Entri Data Mobil
          </h3>
        </div>
        <form action="<?= base_url('Mobil_C/simpan') ?>" method="post" 
            enctype="multipart/form-data">
            
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="no_plat">No. Plat</label>
                  <input type="text" class="form-control" id="no_plat" name="no_plat" placeholder="Contoh: BN 1234 XY" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="nm_mobil">Nama Mobil</label>
                  <input type="text" class="form-control" id="nm_mobil" name="nm_mobil" placeholder="Contoh: Toyota Avanza" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="nkursi">Jumlah Kursi</label>
                  <input type="number" class="form-control" id="nkursi" name="nkursi" min="1" placeholder="Contoh: 7" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="nbagasi">Jumlah Bagasi</label>
                  <input type="number" class="form-control" id="nbagasi" name="nbagasi" min="0" placeholder="Contoh: 2" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="thn_buat">Tahun Pembuatan</label>
                  <input type="number" class="form-control" id="thn_buat" name="thn_buat" min="1990" max="2099" placeholder="Contoh: 2024" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="jns_mobil">Jenis Mobil</label>
                  <select class="form-control" id="jns_mobil" name="jns_mobil" required>
                    <option value="">-- Pilih Jenis Mobil --</option>
                    <option value="MPV">MPV</option>
                    <option value="SUV">SUV</option>
                    <option value="City Car">City Car</option>
                    <option value="Minibus">Minibus</option>
                    <option value="Sedan">Sedan</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="transmisi">Transmisi</label>
                  <select class="form-control" id="transmisi" name="transmisi" required>
                    <option value="">-- Pilih Transmisi --</option>
                    <option value="Manual">Manual</option>
                    <option value="Automatic">Automatic</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="hrg_hari">Biaya Perhari (Rp)</label>
                  <input type="number" class="form-control" id="hrg_hari" name="hrg_hari" min="0" step="1000" placeholder="Contoh: 350000" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="status_unit">Status Unit</label>
                  <select class="form-control" id="status_unit" name="status_unit" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Disewa">Disewa</option>
                    <option value="Perawatan">Perawatan</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_depan">Foto Tampak Depan</label>
                  <input type="file" class="form-control-file" id="ft_depan" name="ft_depan" accept="image/*">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_blkg">Foto Tampak Belakang</label>
                  <input type="file" class="form-control-file" id="ft_blkg" name="ft_blkg" accept="image/*">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_interior">Foto Interior</label>
                  <input type="file" class="form-control-file" id="ft_interior" name="ft_interior" accept="image/*">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="cttn_unit">Catatan Unit</label>
              <textarea class="form-control" id="cttn_unit" name="cttn_unit" rows="3" placeholder="Catatan kondisi unit, kelengkapan, dsb."></textarea>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan Data
            </button>
            <a href="<?= base_url('Mobil_C/index') ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>