<?php
function kop_data() {
    $default = [
        'yayasan'    => "YAYASAN PEMBINA LEMBAGA PENDIDIKAN DASAR DAN MENENGAH\nPGRI PROVINSI JAWA TIMUR",
        'sekolah'    => 'SMK PGRI 2 PONOROGO',
        'akreditasi' => 'STATUS TERAKREDITASI A',
        'npsn'       => '20510106',
        'alamat'     => 'Jl. Soekarno-Hatta, Kertosari, Kec. Babadan, Kab. Ponorogo, Jawa Timur',
        'telp'       => '(0352) 461821',
        'fax'        => '(0352) 462659',
        'email'      => 'smkpgri2ponorogo@yahoo.com',
        'website'    => 'https://smkpgri2ponorogo.sch.id/',
        'kota'       => 'Ponorogo',
        'logo'       => 'LOGO.jpg',
    ];

    $file = __DIR__ . '/kop-data.json';
    if (is_file($file)) {
        $json = json_decode(file_get_contents($file), true);
        if (is_array($json)) {
            return array_merge($default, $json);
        }
    }
    return $default;
}

function kop() {
    $d = kop_data();
    $fileLogo = basename($d['logo'] ?: 'LOGO.jpg');
    $ada = is_file(__DIR__ . '/../assets/img/' . $fileLogo);
    $logo = $ada
        ? "<img src='" . BASE . "/assets/img/" . rawurlencode($fileLogo) . "' style='width:100%;height:100%;object-fit:contain'>"
        : '';
    $cls = $ada ? '' : ' nologo';

    $yayasan = nl2br(e($d['yayasan']));
    $sekolah = e($d['sekolah']);
    $akred   = e($d['akreditasi']);

    $baris1 = [];
    if ($d['npsn'] !== '')   $baris1[] = 'NPSN: ' . e($d['npsn']);
    if ($d['alamat'] !== '') $baris1[] = e($d['alamat']);

    $baris2 = [];
    if ($d['telp'] !== '')    $baris2[] = 'Telp. ' . e($d['telp']);
    if ($d['fax'] !== '')     $baris2[] = 'Fax. ' . e($d['fax']);
    if ($d['email'] !== '')   $baris2[] = 'Email: ' . e($d['email']);
    if ($d['website'] !== '') $baris2[] = 'Website: ' . e($d['website']);

    $detail = implode(' &nbsp;|&nbsp; ', $baris1)
            . ($baris1 && $baris2 ? '<br>' : '')
            . implode(' &nbsp;|&nbsp; ', $baris2);

    return <<<HTML
<table class="kop"><tr>
<td class="lg"><div class="lgbox$cls">$logo</div></td>
<td class="tx">
 <div class="y">$yayasan</div>
 <div class="s">$sekolah</div>
 <div class="a">$akred</div>
 <div class="d">$detail</div>
</td><td class="lg"></td></tr></table><div class="garis"></div>
HTML;
}

function kop_css() {
    return <<<'CSS'
.kop{width:100%;border-collapse:collapse}.kop td{vertical-align:middle;padding:0}
.lg{width:100px}.lgbox{width:90px;height:90px}
.nologo{border:1px dashed #bbb}
.tx{text-align:center;line-height:1.25;font-family:"Times New Roman",serif;color:#000}
.y{font-size:11pt;font-weight:bold}.s{font-size:20pt;font-weight:bold;margin:2px 0}
.a{font-size:10pt;font-weight:bold}.d{font-size:9.5pt}
.garis{border-top:3px solid #000;border-bottom:1px solid #000;height:2px;margin:6px 0 16px}
.bar{background:#eee;padding:10px;text-align:center;font-family:sans-serif;margin-bottom:10px}
@media print{
  body{font-family:"Times New Roman",serif;font-size:12pt;color:#000;margin:0;max-width:none;padding:0}
  .bar{display:none}.nologo{border:0}
  p{margin:8px 0;text-align:justify}
}
CSS;
}