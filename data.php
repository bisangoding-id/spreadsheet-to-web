<?php

$apiKey  = "****"; //sesuaikan dari google consloe
$sheetId = "*****"; //sesuaikan dari ID URL spreadsheet
$range   = "Sheet1";

$url  = "https://sheets.googleapis.com/v4/spreadsheets/"
      . $sheetId
      . "/values/"
      . $range
      . "?key="
      . $apiKey;

$json   = file_get_contents($url);
$tampil = json_decode($json, true);

?>

<table border="1" style="border-collapse:collapse" width="100%">
  <tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Harga</th>
  </tr>

<?php
$no    = 1;
$count = 0;

foreach ($tampil['values'] as $baris => $data) {
    if ($baris == 0) continue;    
    if ($count == 50) break;  
?>
  <tr>
    <td align="center"><?php echo $no++; ?></td>
    <td><?php echo $data[1] ?? ''; ?></td>
    <td align="right"><?php echo $data[4] ?? ''; ?></td>
  </tr>
<?php
    $count++;
}
?>

</table>
