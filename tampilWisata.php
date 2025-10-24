<?php

function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    if(curl_errno($ch)) {
        echo "cURL Error: " . curl_error($ch);
    }
    curl_close($ch);
    return $output;
}


$url = "http://localhost/json/praktek2/getWisata.php";
$send = curl($url);
$data = json_decode($send, TRUE);

// Jika gagal decode JSON
if ($data === null) {
    echo "<pre>$send</pre>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tempat Wisata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .blok {
            width: 60%;
            margin: 10px auto;
            border: 1px solid #444;
            padding: 10px;
            line-height: 1.6;
        }
        .blok strong {
            display: inline-block;
            width: 100%;
        }
        .blok hr {
            border: none;
            border-top: 1px solid #ccc;
            margin: 10px 0;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 30px auto;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #444;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        caption {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>


<?php $no = 1; foreach($data as $row): ?>
<div class="blok">
    <strong><?php echo $no++; ?></strong><br>
    <?php echo htmlspecialchars($row['kota']); ?><br>
    <?php echo htmlspecialchars($row['landmark']); ?><br>
    <?php echo htmlspecialchars($row['tarif']); ?><br>
</div>
<?php endforeach; ?>


<table>
    <caption>DAFTAR TEMPAT WISATA</caption>
    <tr>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
    </tr>

    <?php foreach ($data as $row): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['kota']); ?></td>
        <td><?php echo htmlspecialchars($row['landmark']); ?></td>
        <td><?php echo htmlspecialchars($row['tarif']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
