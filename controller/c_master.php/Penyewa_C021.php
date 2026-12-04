<?php
class Penyewa_C021 extends Controller
{
    public function index()
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $cekdata = $this->load->model('m_master/Penyewa_M021');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview021', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview021');
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $this->create_penyewa();
    }
    
    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M021');
        $user_plg021 = $this->load->post('user_plg021');

        // Cek Primary Key (user_plg021)
        if ($penyewa->cekuser($user_plg021)) {
            echo "<script>
                alert('Username penyewa sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }
    
        $nik021     = $this->load->post('nik021');
        $ft_ktp     = 'KTP ' . $user_plg021;
        $ft_sim_a   = 'SIM_A ' . $user_plg021;
        $folder_img = dirname(__DIR__, 2) . '/img/';

        // 1. Upload Foto KTP (ft_ktp)
        if (isset($_FILES['ft_ktp']) && $_FILES['ft_ktp']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_ktp = $ft_ktp . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_ktp']['tmp_name'], $folder_img . $ft_ktp);
            } else {
                echo "<script>alert('Format gambar KTP harus jpg, png, atau jpeg!');</script>";
            }
        }

        // 2. Upload Foto SIM A (ft_sim_a)
        if (isset($_FILES['ft_sim_a']) && $_FILES['ft_sim_a']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_sim_a = $ft_sim_a . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_sim_a']['tmp_name'], $folder_img . $ft_sim_a);
            } else {
                echo "<script>alert('Format gambar SIM A harus jpg, png, atau jpeg!');</script>";
            }
        }

        $data = [
            'user_plg021'   => $user_plg021,
            'sandi021'      => $this->load->post('sandi021'),
            'nik021'        => $nik021,
            'nm_lngkp021'   => $this->load->post('nm_lngkp021'),
            'no_hp021'      => $this->load->post('no_hp021'),
            'almt_lngkp021' => $this->load->post('almt_lngkp021'),
            'ft_ktp'        => $ft_ktp,
            'ft_sim_a'      => $ft_sim_a
        ];

        $simpan = $penyewa->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil disimpan!');
                window.location.href = '" . base_url('Penyewa_C021/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($user_plg021)
    {
        $email = $this->session->userdata('emailuser') ?? 'admin@gmail.com';
        $info['nm_user'] = explode('@', $email)[0];
        
        $penyewa = $this->load->model('m_master/Penyewa_M021');
        $dt['penyewa'] = $penyewa->detailpenyewa($user_plg021);
        
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview021', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        $penyewa     = $this->load->model('m_master/Penyewa_M021');
        $user_plg021 = $this->load->post('user_plg021');
        $folder_img  = dirname(__DIR__, 2) . '/img/';

        // Upload Gambar KTP Baru (ft_ktp)
        $ft_ktp_asli = $this->load->post('ft_ktp_asli');
        if (isset($_FILES['ft_ktp']) && $_FILES['ft_ktp']['error'] !== UPLOAD_ERR_NO_FILE) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_ktp']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_ktp = 'KTP ' . $user_plg021 . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_ktp']['tmp_name'], $folder_img . $ft_ktp);
            } else {
                echo "<script>alert('Gagal simpan gambar KTP, format jpg, png, dan jpeg..!');</script>";
                $ft_ktp = $ft_ktp_asli;
            }
        } else {
            $ft_ktp = $ft_ktp_asli;
        }

        // Upload Gambar SIM A Baru (ft_sim_a)
        $ft_sim_a_asli = $this->load->post('ft_sim_a_asli');
        if (isset($_FILES['ft_sim_a']) && $_FILES['ft_sim_a']['error'] !== UPLOAD_ERR_NO_FILE) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_sim_a']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                $ft_sim_a = 'SIM_A ' . $user_plg021 . '.' . $ekstensi;
                move_uploaded_file($_FILES['ft_sim_a']['tmp_name'], $folder_img . $ft_sim_a);
            } else {
                echo "<script>alert('Gagal simpan gambar SIM A, format jpg, png, dan jpeg..!');</script>";
                $ft_sim_a = $ft_sim_a_asli;
            }
        } else {
            $ft_sim_a = $ft_sim_a_asli;
        }

        $data = [
            'user_plg021'   => $user_plg021,
            'sandi021'      => $this->load->post('sandi021'),
            'nik021'        => $this->load->post('nik021'),
            'nm_lngkp021'   => $this->load->post('nm_lngkp021'),
            'no_hp021'      => $this->load->post('no_hp021'),
            'almt_lngkp021' => $this->load->post('almt_lngkp021'),
            'ft_ktp'        => $ft_ktp,
            'ft_sim_a'      => $ft_sim_a
        ];

        $simpan = $penyewa->UbahDtPenyewa($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil diubah!');
                window.location.href = '" . base_url('Penyewa_C021/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($user_plg021)
    {
        $penyewa = $this->load->model('m_master/Penyewa_M021');
        $dt['Gambar_Penyewa'] = $penyewa->detailpenyewa($user_plg021);
        $ft_ktp   = $dt['Gambar_Penyewa']['ft_ktp'] ?? '';
        $ft_sim_a = $dt['Gambar_Penyewa']['ft_sim_a'] ?? '';
        
        $hapus = $penyewa->HapusDtPenyewa($user_plg021);
        
        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_ktp, $ft_sim_a];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>
                alert('Data penyewa berhasil dihapus!');
                window.location.href = '" . base_url('Penyewa_C021/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal dihapus!');
                window.history.back();
            </script>";
        }
    }
}