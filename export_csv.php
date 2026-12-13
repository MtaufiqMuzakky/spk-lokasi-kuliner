<?php
require_once __DIR__ . '/config/koneksi.php';
require_role(['admin']);

$rows = $pdo->query("
    SELECT l.*, h.peringkat, h.vektor_s, h.vektor_v, h.label_wp
    FROM lokasi l
    JOIN hasil_wp h ON l.id = h.lokasi_id
    ORDER BY h.peringkat ASC
")->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Hasil_SPK_Lokasi_Kuliner_Sekitar_Kampus.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM agar rapi di Excel & LibreOffice Calc

$header = ['Peringkat', 'Kode', 'Nama Lokasi', 'Area', 'Sumber Data', 'Penginput'];
fputcsv($out, $header);

foreach ($rows as $r) {
    $line = [
        $r['peringkat'],
        $r['kode'],
        $r['nama_lokasi'],
        $r['area'],
        $r['sumber_data'],
        $r['penginput'],
    ];
    fputcsv($out, $line);
}

fclose($out);
exit;