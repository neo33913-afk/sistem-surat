<?php require '../config/database.php'; require '../config/kop.php'; require '../config/ui.php'; need_any('tu');
$w=['1=1'];$t='';$a=[];
if(($s=trim($_GET['q']??''))!==''){$w[]="(u.nama LIKE ? OR p.kode_registrasi LIKE ? OR n.nomor_lengkap LIKE ?)";$t.='sss';array_push($a,"%$s%","%$s%","%$s%");}
if(!empty($_GET['jenis'])){
  if($_GET['jenis']==='__lain'){$std=array_values(array_diff($JENIS,['Lainnya']));$w[]='p.jenis_surat NOT IN ('.implode(',',array_fill(0,count($std),'?')).')';$t.=str_repeat('s',count($std));array_push($a,...$std);}
  else{$w[]="p.jenis_surat=?";$t.='s';$a[]=$_GET['jenis'];}}
if(!empty($_GET['tahun'])){$w[]="YEAR(p.tanggal_pengajuan)=?";$t.='i';$a[]=(int)$_GET['tahun'];}
if(!empty($_GET['status'])){$w[]="p.status=?";$t.='s';$a[]=$_GET['status'];}
$r=lst(implode(' AND ',$w),$t,$a); $r=array_reverse($r);
$bln=['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$per=!empty($_GET['tahun'])?'Tahun '.(int)$_GET['tahun']:'Per '.$bln[(int)date('n')].' '.date('Y');
$ok=count(array_filter($r,fn($x)=>$x['status']=='Disetujui'));
?><!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan Persuratan</title>
<style><?=kop_css()?>
@page{size:A4 landscape;margin:12mm 14mm}body{max-width:1000px}
h3{text-align:center;margin:0}.c{text-align:center;margin:2px 0 12px;font-weight:bold}
table.l{width:100%;border-collapse:collapse;font-size:10.5pt}
.l th{background:#b4a7d6;border:1.5px solid #000;padding:5px}.l td{border:1px solid #000;padding:5px;vertical-align:top}
.ttd{margin:24px 0 0 70%;line-height:1.4;page-break-inside:avoid}</style></head><body>
<div class="bar"><button onclick="print()">🖨 Cetak / Simpan sebagai PDF</button></div>
<?=kop()?>
<h3>LAPORAN PERSURATAN SISWA</h3><div class="c"><?=e($per)?></div>
<table class="l"><tr><th>No</th><th>No. Registrasi</th><th>Nama Siswa</th><th>Jenis Surat</th><th>Keperluan</th><th>Tanggal</th><th>No. Surat</th><th>Status</th></tr>
<?php foreach($r as $i=>$x)echo "<tr><td align=center>".($i+1)."</td><td>".e($x['kode_registrasi'])."</td><td>".e($x['nama'])."</td><td>".e($x['jenis_surat'])."</td><td>".e($x['keperluan'])."</td><td align=center>".e(date('d M Y',strtotime($x['tanggal_pengajuan'])))."</td><td>".e($x['nomor_lengkap']??'-')."</td><td align=center>".e($x['status'])."</td></tr>";
if(!$r)echo "<tr><td colspan=8 align=center>Tidak ada data</td></tr>";?></table>
<p style="font-size:10.5pt">Total pengajuan: <b><?=count($r)?></b> &nbsp;|&nbsp; Disetujui: <b><?=$ok?></b></p>
<div class="ttd">Ponorogo, <?=date('j').' '.$bln[(int)date('n')].' '.date('Y')?><br>Staf Tata Usaha<br><br><br><br><b><u><?=e($_SESSION['u']['nama'])?></u></b></div>
</body></html>