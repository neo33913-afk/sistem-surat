<?php require '../config/database.php'; require '../config/ui.php'; need_any('tu'); $b=BASE;
function lama($d){$n=(int)floor((time()-strtotime($d))/86400);return $n<=0?'Hari ini':($n==1?'Kemarin':"$n hari lalu");}
$c=fn($s)=>cnt("SELECT COUNT(*) FROM pengajuan_surat WHERE status=?",'s',$s);
$tot=cnt("SELECT COUNT(*) FROM pengajuan_surat");
$mv=$c('Menunggu Verifikasi'); $pb=$c('Perlu Perbaikan'); $mp=$c('Menunggu Persetujuan'); $ok=$c('Disetujui');
$ant=rows(q("SELECT p.id,p.kode_registrasi,p.jenis_surat,p.tanggal_pengajuan,p.lampiran,u.nama,s.kelas
  FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id
  WHERE p.status='Menunggu Verifikasi' ORDER BY p.tanggal_pengajuan,p.id LIMIT 15"));
$info=['verifikasi'=>'Pengajuan diteruskan ke pejabat untuk persetujuan.','perbaikan'=>'Pengajuan dikembalikan ke siswa untuk diperbaiki.','tolak'=>'Pengajuan ditolak.'][$_GET['ok']??'']??'';
ui_head('Beranda TU','dashboard');?>
<div class="top">
  <div><h1>Beranda</h1><p class="sub">Pengajuan yang masuk dan perlu Anda periksa.</p></div>
  <a class="btn btn-o" href="<?=$b?>/tu/daftar-pengajuan.php"><?=ico('list')?>Riwayat dan laporan</a>
</div>
<?php if($info)echo "<div class='alert ok' role='status'>".e($info)."</div>";?>

<div class="stats">
  <div class="st"><strong><?=$tot?></strong><span>Total masuk</span></div>
  <div class="st" style="--c:#f5c33b"><strong><?=$mv?></strong><span>Menunggu verifikasi</span></div>
  <div class="st" style="--c:#e07a1f"><strong><?=$pb?></strong><span>Perlu perbaikan</span></div>
  <div class="st" style="--c:#1f9d55"><strong><?=$ok?></strong><span>Selesai</span></div>
</div>
<?php if($mp)echo "<p class='mut' style='margin:12px 0 0'>$mp surat sudah Anda verifikasi dan sedang menunggu persetujuan pejabat.</p>";?>

<h2>Antrean verifikasi</h2>
<?php if(!$ant):?>
  <div class="empty"><p>Tidak ada pengajuan yang menunggu. Semua sudah diperiksa.</p>
  <a class="btn btn-o" href="<?=$b?>/tu/daftar-pengajuan.php">Lihat semua pengajuan</a></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Siswa</th><th>Surat</th><th>Masuk</th><th>Lampiran</th><th></th></tr></thead><tbody>
    <?php foreach($ant as $r):?>
    <tr>
      <td class="cell"><b><?=e($r['nama'])?></b><small><?=e($r['kelas']?:'-')?></small></td>
      <td class="cell"><b><?=e($r['jenis_surat'])?></b><small><?=e($r['kode_registrasi'])?></small></td>
      <td class="cell"><b><?=e(lama($r['tanggal_pengajuan']))?></b><small><?=tgl_id($r['tanggal_pengajuan'])?></small></td>
      <td><?=$r['lampiran']?'Ada':'<span class="mut">Tidak ada</span>'?></td>
      <td><div class="row-a"><a class="btn btn-y btn-s" href="<?=$b?>/tu/verifikasi.php?id=<?=$r['id']?>">Periksa</a></div></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php if($mv>15)echo "<p class='mut' style='margin:12px 0 0'>Menampilkan 15 terlama dari $mv. <a href='$b/tu/daftar-pengajuan.php?status=Menunggu+Verifikasi'>Lihat semuanya</a></p>";?>
<?php endif;?>
<?php ui_foot();