<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Update Data Mobil</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a>
            </li>
            <li class="breadcrumb-item active">Update Mobil</li>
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
            <i class="fas fa-car"></i>
            Form Update Data Mobil
          </h3>
        </div>
        <form action="<?= base_url('Mobil_C/UpdateMobil') ?>" method="post"
            enctype="multipart/form-data">

          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="no_plat">No. Plat</label>
                  <input type="text" class="form-control" id="no_plat" name="no_plat" placeholder="Contoh: BN 1234 XY" value="<?= $mobil['no_plat'] ?>" readonly required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="nm_mobil">Nama Mobil</label>
                  <input type="text" class="form-control" id="nm_mobil" name="nm_mobil" placeholder="Contoh: Toyota Avanza" value="<?= $mobil['nm_mobil'] ?>" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="nkursi">Jumlah Kursi</label>
                  <input type="number" class="form-control" id="nkursi" name="nkursi" min="1" placeholder="Contoh: 7" value="<?= $mobil['nkursi'] ?>" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="nbagasi">Jumlah Bagasi</label>
                  <input type="number" class="form-control" id="nbagasi" name="nbagasi" min="0" placeholder="Contoh: 2" value="<?= $mobil['nbagasi'] ?>" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="thn_buat">Tahun Pembuatan</label>
                  <input type="number" class="form-control" id="thn_buat" name="thn_buat" min="1990" max="2099" placeholder="Contoh: 2024" value="<?= $mobil['thn_buat'] ?>" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="jns_mobil">Jenis Mobil</label>
                  <select class="form-control" id="jns_mobil" name="jns_mobil" required>
                    <option value="">-- Pilih Jenis Mobil --</option>
                    <option value="MPV" <?= $mobil['jns_mobil'] == 'MPV' ? 'selected' : '' ?>>MPV</option>
                    <option value="SUV" <?= $mobil['jns_mobil'] == 'SUV' ? 'selected' : '' ?>>SUV</option>
                    <option value="City Car" <?= $mobil['jns_mobil'] == 'City Car' ? 'selected' : '' ?>>City Car</option>
                    <option value="Minibus" <?= $mobil['jns_mobil'] == 'Minibus' ? 'selected' : '' ?>>Minibus</option>
                    <option value="Sedan" <?= $mobil['jns_mobil'] == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
                    <option value="Hatchback" <?= $mobil['jns_mobil'] == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
                    <option value="Pickup" <?= $mobil['jns_mobil'] == 'Pickup' ? 'selected' : '' ?>>Pickup</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="transmisi">Transmisi</label>
                  <select class="form-control" id="transmisi" name="transmisi" required>
                    <option value="">-- Pilih Transmisi --</option>
                    <option value="Manual" <?= $mobil['transmisi'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option value="Automatic" <?= $mobil['transmisi'] == 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="hrg_hari">Biaya Perhari (Rp)</label>
                  <input type="number" class="form-control" id="hrg_hari" name="hrg_hari" min="0" step="1000" placeholder="Contoh: 350000" value="<?= $mobil['hrg_hari'] ?>" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="status_unit">Status Unit</label>
                  <select class="form-control" id="status_unit" name="status_unit" required>
                    <option value="Tersedia" <?= $mobil['status_unit'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Disewa" <?= $mobil['status_unit'] == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                    <option value="Perawatan" <?= $mobil['status_unit'] == 'Perawatan' ? 'selected' : '' ?>>Perawatan</option>
                    <option value="Tidak Aktif" <?= $mobil['status_unit'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_depan">Foto Depan</label>
                  <?php if (!empty($mobil['ft_depan'])): ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . $mobil['ft_depan']) ?>" alt="Foto Depan" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_depan" name="ft_depan" accept="image/*">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="text" name="ft_depan_asli" value="<?= $mobil['ft_depan'] ?>" hidden>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_blkg">Foto Belakang</label>
                  <?php if (!empty($mobil['ft_blkg'])): ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . $mobil['ft_blkg']) ?>" alt="Foto Belakang" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_blkg" name="ft_blkg" accept="image/*">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="text" name="ft_blkg_asli" value="<?= $mobil['ft_blkg'] ?>" hidden>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="ft_interior">Foto Interior</label>
                  <?php if (!empty($mobil['ft_interior'])): ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . $mobil['ft_interior']) ?>" alt="Foto Interior" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_interior" name="ft_interior" accept="image/*">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="text" name="ft_interior_asli" value="<?= $mobil['ft_interior'] ?>" hidden>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="cttn_unit">Catatan Unit</label>
              <textarea class="form-control" id="cttn_unit" name="cttn_unit" rows="3" placeholder="Catatan kondisi unit, kelengkapan, dsb."><?= $mobil['cttn_unit'] ?></textarea>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-warning">
              <i class="fas fa-save"></i> Update Data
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