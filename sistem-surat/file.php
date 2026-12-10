<?php require 'config/database.php'; // akses berkas upload dengan cek hak akses
$p=get_p((int)($_GET['id']??0)); $f=__DIR__.'/uploads/'.basename((string)$p['lampiran']);
if(!$p['lampiran']||!is_file($f))exit('Berkas tidak ada');
header('Content-Type: '.mime_content_type($f)); header('X-Content-Type-Options: nosniff'); readfile($f);
