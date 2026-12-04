<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
        }
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 3px 8px;
            text-align: left;
        }
        th {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>NO.</th>
                <th>NIM</th>
                <th>NAMA MAHASISWA</th>
                <th>ALAMAT</th>
                <th>NO.TELP</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($datamhs as $mhs) :
            ?>
            <tr>
                <td><?= $i++; ?>.</td>
                <td><?= htmlspecialchars($mhs['nim']); ?></td>
                <td><?= htmlspecialchars($mhs['nama']); ?></td>
                <td><?= htmlspecialchars($mhs['alamat']); ?></td>
                <td><?= htmlspecialchars($mhs['no_telp']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    Admin, <?= htmlspecialchars($nama_user) ?>
</body>
</html>