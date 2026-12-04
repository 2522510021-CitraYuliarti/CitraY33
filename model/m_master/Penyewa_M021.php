<?php
class Penyewa_M021 extends Model
{
    function datapenyewa()
    {
        $dtpenyewa = $this->db->prepare("SELECT user_plg021, sandi021, nik021, nm_lngkp021, no_hp021, almt_lngkp021, ft_ktp, ft_sim_a FROM penyewa");
        $dtpenyewa->execute();
        return $dtpenyewa->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg021)
    {
        $sql = $this->db->prepare("SELECT user_plg021 FROM penyewa WHERE user_plg021 = ?");
        $sql->bind_param("s", $user_plg021);
        $sql->execute();
        $hasil = $sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO penyewa (user_plg021, sandi021, nik021, nm_lngkp021, no_hp021, almt_lngkp021, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $sql->bind_param(
            "ssssssss",
            $data['user_plg021'],
            $data['sandi021'],
            $data['nik021'],
            $data['nm_lngkp021'],
            $data['no_hp021'],
            $data['almt_lngkp021'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );
        return $sql->execute();
    }

    public function detailpenyewa($user_plg021)
    {
        $sql = $this->db->prepare(
            "SELECT user_plg021, sandi021, nik021, nm_lngkp021,
                    no_hp021, almt_lngkp021, ft_ktp, ft_sim_a
             FROM penyewa
             WHERE user_plg021 = ?"
        );

        $sql->bind_param("s", $user_plg021);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    public function UbahDtPenyewa($data)
    {
        $stmt = $this->db->prepare(
            "UPDATE penyewa SET sandi021 = ?, nik021 = ?, nm_lngkp021 = ?,
             no_hp021 = ?, almt_lngkp021 = ?, ft_ktp = ?, ft_sim_a = ?
             WHERE user_plg021 = ?"
        );

        $stmt->bind_param(
            "ssssssss",
            $data['sandi021'],
            $data['nik021'],
            $data['nm_lngkp021'],
            $data['no_hp021'],
            $data['almt_lngkp021'],
            $data['ft_ktp'],
            $data['ft_sim_a'],
            $data['user_plg021']
        );

        $hasil = $stmt->execute();
        $stmt->close();
        return $hasil;
    }

    public function HapusDtPenyewa($user_plg021)
    {
        $dtpenyewa = $this->db->prepare("DELETE FROM penyewa WHERE user_plg021 = ?");
        $dtpenyewa->bind_param("s", $user_plg021);
        $hasil = $dtpenyewa->execute();
        $dtpenyewa->close();
        return $hasil;
    }
}