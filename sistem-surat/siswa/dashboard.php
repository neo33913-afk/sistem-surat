<?php require '../config/database.php'; require '../config/ui.php'; need('siswa');
$id=$_SESSION['u']['id']; $first=explode(' ',trim($_SESSION['u']['nama']))[0];
$all=lst('p.user_id=?','i',[$id]); $last=$all[0]??null;
$n=['proses'=>0,'ok'=>0,'no'=>0];
foreach($all as $x){if($x['status']=='Disetujui')$n['ok']++;elseif($x['status']=='Ditolak')$n['no']++;else $n['proses']++;}
// posisi pengajuan terakhir pada alur: 0 diajukan, 1 verifikasi TU, 2 persetujuan, 3 surat terbit
if($last){$s=$last['status'];
 $cur=['Menunggu Verifikasi'=>1,'Perlu Perbaikan'=>1,'Menunggu Persetujuan'=>2,'Disetujui'=>3][$s]??($last['catatan_pejabat']?2:1);
 $kls=$s=='Perlu Perbaikan'?'warn':($s=='Ditolak'?'stop':'now');
 $info=['Menunggu Verifikasi'=>'Tata Usaha sedang memeriksa kelengkapan berkas Anda.',
  'Perlu Perbaikan'=>'TU meminta perbaikan: '.$last['catatan_tu'],
  'Menunggu Persetujuan'=>'Berkas sudah lengkap. Menunggu persetujuan Kepala Sekolah.',
  'Disetujui'=>'Surat sudah terbit dengan nomor '.$last['nomor_lengkap'].'.',
  'Ditolak'=>'Pengajuan ditolak: '.($last['catatan_pejabat']?:$last['catatan_tu'])][$s];
 $lbl=[['Diajukan','Berkas terkirim'],['Verifikasi TU','Cek kelengkapan'],['Persetujuan','Kepala Sekolah'],['Surat terbit','Siap dicetak']];}
ui_head('Beranda','dashboard');?>
<div class="top"><div><h1>Halo, <?=e($first)?></h1><p class="sub">Pantau semua pengajuan surat Anda di sini.</p></div>
<a class="btn btn-y" href="pengajuan.php"><?=ico('plus')?>Ajukan surat</a></div>

<div class="stats">
 <div class="st" style="--c:var(--ink)"><strong><?=count($all)?></strong><span>Total pengajuan</span></div>
 <div class="st" style="--c:var(--pencil)"><strong><?=$n['proses']?></strong><span>Sedang diproses</span></div>
 <div class="st" style="--c:#1f8a4c"><strong><?=$n['ok']?></strong><span>Disetujui</span></div>
 <div class="st" style="--c:var(--red)"><strong><?=$n['no']?></strong><span>Ditolak</span></div>
</div>

<?php if($last){?>
<h2>Pengajuan terakhir</h2>
<div class="flow">
 <div class="flow-h"><div><h3><?=e($last['jenis_surat'])?></h3><p><?=e($last['kode_registrasi'])?> | diajukan <?=e(tgl_id($last['tanggal_pengajuan']))?></p></div><?=pill($s)?></div>
 <div class="steps" style="--p:<?=$cur/3?>"><i></i>
 <?php foreach($lbl as $k=>$l){
   $c=($k<$cur||($s=='Disetujui'))?'done':($k==$cur?$kls:'todo');
   echo "<div class='step $c'><div class='dot'>".($c=='done'?'<svg viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg>':'')."</div><b>".e($l[0])."</b><small>".e($l[1])."</small></div>";}?>
 </div>
 <div class="flow-f"><p><?=e($info)?></p><div>
  <?php if($s=='Perlu Perbaikan')echo "<a class='btn btn-y btn-s' href='pengajuan.php?id={$last['id']}'>Perbaiki pengajuan</a> ";
        if($s=='Disetujui')echo "<a class='btn btn-y btn-s' target='_blank' href='".BASE."/surat/cetak.php?id={$last['id']}'>".ico('file')."Buka surat</a> ";?>
  <a class="btn btn-o btn-s" href="detail.php?id=<?=$last['id']?>">Lihat detail</a></div></div>
</div>

<h2>Pengajuan terbaru</h2>
<div class="tw"><table><thead><tr><th>Registrasi</th><th>Jenis surat</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach(array_slice($all,0,5) as $x)echo "<tr><td>".e($x['kode_registrasi'])."</td><td>".e($x['jenis_surat'])."</td><td class='mut'>".e(tgl_id($x['tanggal_pengajuan']))."</td><td>".pill($x['status'])."</td><td style='text-align:right'><a class='btn btn-o btn-s' href='detail.php?id={$x['id']}'>Lihat</a></td></tr>";?>
</tbody></table></div>
<?php if(count($all)>5)echo "<p style='margin-top:14px'><a href='riwayat.php'>Lihat semua riwayat</a></p>";
}else{?>
<h2>Pengajuan terakhir</h2>
<div class="empty"><p>Belum ada pengajuan. Surat pertama Anda bisa diajukan dalam beberapa menit.</p><a class="btn btn-t" href="pengajuan.php"><?=ico('plus')?>Ajukan surat pertama</a></div>
<?php } ui_foot();