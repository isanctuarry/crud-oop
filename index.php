<?php
require_once "config/Database.php";
require_once "classes/Mahasiswa.php";

$db = new Database();
$mhs = new Mahasiswa($db->getConnection());
$data = $mhs->readAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&family=Press+Start+2P&display=swap" rel="stylesheet">
    <title>Data Mahasiswa</title>
</head>
<style>
     body {
            font-family: Poppins;
            background-color: #f8f9fa;
            margin: 0;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #2d0b32ff;
            margin-bottom: 30px;
        }

        a {
            text-decoration: none;
            color: #2d0b32ff;
        }

        a:hover {
            color: #7e268bff;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #28a745;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            transition: 0.2s;
        }

        .add-btn:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 10px;
        }

        th {
            background-color: #772b83ff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e6f0ff;
        }

        .actions a {
            margin: 0 5px;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 14px;
        }

        .actions a.edit {
            background-color: #ffc107;
            color: #000;
        }

        .actions a.delete {
            background-color: #dc3545;
            color: #fff;
        }

        .actions a.edit:hover {
            background-color: #e0a800;
        }

        .actions a.delete:hover {
            background-color: #c82333;
        }
</style>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="tambah.php">Tambah Data</a><br><br>
    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1; 
        while ($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

    </table>
</body>
</html>
