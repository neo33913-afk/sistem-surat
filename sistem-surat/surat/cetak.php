<?php require '../config/database.php'; require '../config/kop.php';
$p=get_p((int)($_GET['id']??0)); if($p['status']!='Disetujui')exit('Surat belum disetujui');
$k=row(q("SELECT nama FROM users WHERE role='pejabat' LIMIT 1"))['nama'];
$bln=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tgl='Ponorogo, '.date('j').' '.$bln[(int)date('n')].' '.date('Y');
$th=(int)date('Y'); $tp=(date('n')>=7)?$th.'/'.($th+1):($th-1).'/'.$th;
$ket=in_array($p['jenis_surat'],['Surat Keterangan Kelakuan Baik','Surat Keterangan Aktif Siswa']);
$perihal=['Surat Izin Kegiatan'=>'Permohonan Izin Kegiatan','Surat Pengantar Magang/PKL'=>'Permohonan Izin Praktik Kerja Lapangan (PKL)'][$p['jenis_surat']]??$p['jenis_surat'];
$data="<table><tr><td>Nama</td><td>: ".e($p['nama'])."</td></tr><tr><td>NIS</td><td>: ".e($p['nis'])."</td></tr><tr><td>Kelas</td><td>: ".e($p['kelas'])."</td></tr><tr><td>Program Keahlian</td><td>: ".e($p['jurusan'])."</td></tr></table>";
$ttd="<div class='ttd'>".($ket?$tgl.'<br>':'')."Kepala SMK PGRI 2 Ponorogo<br><br><br><br><b><u>".e($k)."</u></b></div>";
?><!doctype html><html lang="id"><head><meta charset="utf-8"><title><?=e($p['nomor_lengkap'])?></title>
<style><?=kop_css()?>
@page{size:A4;margin:12mm 18mm}
h3{text-align:center;text-decoration:underline;margin:0}.c{text-align:center;margin-top:0}
td{padding:1px 14px 1px 0;vertical-align:top}.ttd{margin:30px 0 0 58%;line-height:1.4}.r{text-align:right}
.mt td:first-child{width:90px}</style></head><body>
<div class="bar"><button onclick="print()">🖨 Cetak / Simpan sebagai PDF</button></div>
<?=kop()?>
<?php if($ket){?>
<h3><?=strtoupper(e($p['jenis_surat']))?></h3><p class="c">Nomor: <?=e($p['nomor_lengkap'])?></p>
<p>Yang bertanda tangan di bawah ini, Kepala SMK PGRI 2 Ponorogo, menerangkan bahwa:</p><?=$data?>
<p><?=$p['jenis_surat']=='Surat Keterangan Aktif Siswa'?"Adalah benar siswa aktif pada SMK PGRI 2 Ponorogo Tahun Pelajaran $tp.":"Adalah benar siswa pada SMK PGRI 2 Ponorogo yang selama mengikuti pendidikan berkelakuan baik."?></p>
<p>Surat keterangan ini dibuat untuk keperluan <?=e($p['keperluan'])?>.</p>
<p>Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>
<?php }else{?>
<p class="r"><?=$tgl?></p>
<table class="mt"><tr><td>Nomor</td><td>: <?=e($p['nomor_lengkap'])?></td></tr><tr><td>Lampiran</td><td>: -</td></tr><tr><td>Perihal</td><td>: <b><?=e($perihal)?></b></td></tr></table>
<p style="margin-top:16px">Yth. Pimpinan / Pihak Terkait<br>Di -<br>&nbsp;&nbsp;&nbsp;&nbsp;Tempat</p>
<p><i>Assalamu'alaikum warahmatullahi wabarakatuh</i></p>
<p>Dengan hormat, sehubungan dengan keperluan <?=e($p['keperluan'])?>, bersama ini kami mengajukan permohonan <?=strtolower(e($perihal))?> bagi siswa kami:</p><?=$data?>
<p>Demikian permohonan ini kami sampaikan. Atas perhatian dan kerjasama Bapak/Ibu, kami ucapkan terima kasih.</p>
<p><i>Wassalamu'alaikum warahmatullahi wabarakatuh</i></p>
<?php } echo $ttd; if(!$ket)echo "<div style='font-size:10pt;margin-top:24px'>Tembusan Yth:<br>1. Wali Kelas<br>2. Arsip</div>";?>
</body></html>