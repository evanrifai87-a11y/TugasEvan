<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Teman</title>
    <style>
        table { border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<?php
$teman = [
    ['nama' => 'Andi',   'umur' => 20, 'hobi' => 'Sepak Bola'],
    ['nama' => 'Budi',   'umur' => 21, 'hobi' => 'Membaca'],
    ['nama' => 'Citra',  'umur' => 19, 'hobi' => 'Memasak'],
    ['nama' => 'Dewi',   'umur' => 22, 'hobi' => 'Fotografi'],
    ['nama' => 'Eko',    'umur' => 20, 'hobi' => 'Bermain Gitar'],
];
?>

<h2>Daftar Teman</h2>

<table>
    <tr>
        <th>No.</th>
        <th>Nama</th>
        <th>Umur</th>
        <th>Hobi</th>
    </tr>

    <?php foreach ($teman as $index => $t): ?>
    <tr>
        <td><?php echo $index + 1; ?></td>
        <td><?php echo htmlspecialchars($t['nama']); ?></td>
        <td><?php echo htmlspecialchars($t['umur']); ?></td>
        <td><?php echo htmlspecialchars($t['hobi']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
