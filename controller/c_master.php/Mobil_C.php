<?php
class Mobil_c extends Controller
{
    public function index()
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $this->create_mobil();
    }
    
    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        if ($mobil->cekplat($this->load->post('no_plat'))) {
            echo "<script>
                alert('Nomor plat sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }
    
        $no_plat     = $this->load->post('no_plat');
        $ft_depan    = 'Depan ' . $no_plat;
        $ft_blkg     = 'Belakang ' . $no_plat;
        $ft_interior = 'Interior ' . $no_plat;
        $folder_img  = dirname(__DIR__, 2) . '/img/';

        // 1. Upload Foto Depan
        if (isset($_FILES['ft_depan']) && $_FILES['ft_depan']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_depan']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_depan = $ft_depan . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_depan']['tmp_name'], $folder_img . $ft_depan);
            } else {
                echo "<script>alert('Format gambar depan harus jpg, png, atau jpeg!');</script>";
            }
        }

        // 2. Upload Foto Belakang
        if (isset($_FILES['ft_blkg']) && $_FILES['ft_blkg']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_blkg']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_blkg = $ft_blkg . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_blkg']['tmp_name'], $folder_img . $ft_blkg);
            } else {
                echo "<script>alert('Format gambar belakang harus jpg, png, atau jpeg!');</script>";
            }
        }

        // 3. Upload Foto Interior
        if (isset($_FILES['ft_interior']) && $_FILES['ft_interior']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_interior']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_interior = $ft_interior . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_interior']['tmp_name'], $folder_img . $ft_interior);
            } else {
                echo "<script>alert('Format gambar interior harus jpg, png, atau jpeg!');</script>";
            }
        }

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil disimpan!');
                window.location.href = '" . base_url('mobil_c/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($no_plat)
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $mobil->detailmobil($no_plat);
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = $this->load->post('no_plat');
        $folder_img = dirname(__DIR__, 2) . '/img/';

        // Upload Gambar Depan Baru
        $ft_depan_asli = $this->load->post('ft_depan_asli');
        if (isset($_FILES['ft_depan']) && $_FILES['ft_depan']['error'] !== UPLOAD_ERR_NO_FILE) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_depan']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_depan = 'Depan ' . $no_plat . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_depan']['tmp_name'], $folder_img . $ft_depan);
            } else {
                echo "<script>alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');</script>";
                $ft_depan = $ft_depan_asli;
            }
        } else {
            $ft_depan = $ft_depan_asli;
        }

        // Upload Gambar Belakang Baru
        $ft_blkg_asli = $this->load->post('ft_blkg_asli');
        if (isset($_FILES['ft_blkg']) && $_FILES['ft_blkg']['error'] !== UPLOAD_ERR_NO_FILE) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_blkg']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_blkg = 'Belakang ' . $no_plat . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_blkg']['tmp_name'], $folder_img . $ft_blkg);
            } else {
                echo "<script>alert('Gagal simpan gambar belakang, format jpg, png, dan jpeg..!');</script>";
                $ft_blkg = $ft_blkg_asli;
            }
        } else {
            $ft_blkg = $ft_blkg_asli;
        }

        // Upload Gambar Interior Baru
        $ft_interior_asli = $this->load->post('ft_interior_asli');
        if (isset($_FILES['ft_interior']) && $_FILES['ft_interior']['error'] !== UPLOAD_ERR_NO_FILE) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_interior']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_interior = 'Interior ' . $no_plat . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_interior']['tmp_name'], $folder_img . $ft_interior);
            } else {
                echo "<script>alert('Gagal simpan gambar interior, format jpg, png, dan jpeg..!');</script>";
                $ft_interior = $ft_interior_asli;
            }
        } else {
            $ft_interior = $ft_interior_asli;
        }

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->UbahDtMobil($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil diubah!');
                window.location.href = '" . base_url('mobil_c/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($no_plat)
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['Gambar_Mobil'] = $mobil->detailmobil($no_plat);
        $ft_depan    = $dt['Gambar_Mobil']['ft_depan'] ?? '';
        $ft_blkg     = $dt['Gambar_Mobil']['ft_blkg'] ?? '';
        $ft_interior = $dt['Gambar_Mobil']['ft_interior'] ?? '';
        
        $hapus = $mobil->HapusDtMobil($no_plat);
        
        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_depan, $ft_blkg, $ft_interior];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>
                alert('Data mobil berhasil dihapus!');
                window.location.href = '" . base_url('mobil_c/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal dihapus!');
                window.history.back();
            </script>";
        }
    }
}
