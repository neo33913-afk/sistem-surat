<?php require '../config/database.php'; require '../config/ui.php'; need_any('pejabat'); $b=BASE;
function lama($d){$n=(int)floor((time()-strtotime($d))/86400);return $n<=0?'Hari ini':($n==1?'Kemarin':"$n hari lalu");}
$c=fn($s)=>cnt("SELECT COUNT(*) FROM pengajuan_surat WHERE status=?",'s',$s);
$mp=$c('Menunggu Persetujuan'); $ok=$c('Disetujui'); $no=$c('Ditolak');
$ant=rows(q("SELECT p.id,p.kode_registrasi,p.jenis_surat,p.tanggal_pengajuan,p.catatan_tu,u.nama,s.kelas
  FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id
  WHERE p.status='Menunggu Persetujuan' ORDER BY p.tanggal_pengajuan,p.id LIMIT 15"));
$akhir=rows(q("SELECT p.id,p.jenis_surat,u.nama,n.nomor_lengkap
  FROM pengajuan_surat p JOIN nomor_surat n ON n.pengajuan_id=p.id JOIN users u ON u.id=p.user_id
  WHERE p.status='Disetujui' ORDER BY n.id DESC LIMIT 5"));
// pesan setelah keputusan
$info=''; $ak=$_GET['ok']??'';
if($ak=='setuju'){$nm=row(q("SELECT nomor_lengkap FROM nomor_surat WHERE pengajuan_id=?",'i',(int)($_GET['id']??0)));
  $info='Pengajuan disetujui.'.($nm?' Nomor surat: '.$nm['nomor_lengkap']:'');}
elseif($ak=='tolak')$info='Pengajuan ditolak dan dikembalikan ke siswa.';
ui_head('Beranda Pejabat','dashboard');?>
<div class="top"><div><h1>Beranda</h1><p class="sub">Pengajuan yang sudah diverifikasi TU dan menunggu keputusan Anda.</p></div></div>
<?php if($info)echo "<div class='alert ok' role='status'>".e($info)."</div>";?>

<div class="stats s3">
  <div class="st" style="--c:#f5c33b"><strong><?=$mp?></strong><span>Menunggu persetujuan</span></div>
  <div class="st" style="--c:#1f9d55"><strong><?=$ok?></strong><span>Sudah disetujui</span></div>
  <div class="st" style="--c:#b3321f"><strong><?=$no?></strong><span>Ditolak</span></div>
</div>

<h2>Menunggu persetujuan</h2>
<?php if(!$ant):?>
  <div class="empty"><p>Tidak ada surat yang menunggu persetujuan saat ini.</p></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Siswa</th><th>Surat</th><th>Catatan TU</th><th>Masuk</th><th></th></tr></thead><tbody>
    <?php foreach($ant as $r):?>
    <tr>
      <td class="cell"><b><?=e($r['nama'])?></b><small><?=e($r['kelas']?:'-')?></small></td>
      <td class="cell"><b><?=e($r['jenis_surat'])?></b><small><?=e($r['kode_registrasi'])?></small></td>
      <td class="mut"><?=$r['catatan_tu']!==null&&$r['catatan_tu']!==''?e(mb_strimwidth($r['catatan_tu'],0,60,'...')):'-'?></td>
      <td class="cell"><b><?=e(lama($r['tanggal_pengajuan']))?></b><small><?=tgl_id($r['tanggal_pengajuan'])?></small></td>
      <td><div class="row-a"><a class="btn btn-y btn-s" href="<?=$b?>/pejabat/persetujuan.php?id=<?=$r['id']?>">Tinjau</a></div></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php if($mp>15)echo "<p class='mut' style='margin:12px 0 0'>Menampilkan 15 terlama dari $mp pengajuan.</p>";?>
<?php endif;?>

<?php if($akhir):?>
<h2>Surat terakhir yang terbit</h2>
<div class="tw"><table>
  <thead><tr><th>Nomor surat</th><th>Siswa</th><th>Jenis</th><th></th></tr></thead><tbody>
  <?php foreach($akhir as $r):?>
  <tr><td><b><?=e($r['nomor_lengkap'])?></b></td><td><?=e($r['nama'])?></td><td><?=e($r['jenis_surat'])?></td>
    <td><div class="row-a"><a class="btn btn-o btn-s" target="_blank" href="<?=$b?>/surat/cetak.php?id=<?=$r['id']?>">Buka surat</a></div></td></tr>
  <?php endforeach;?>
  </tbody></table></div>
<?php endif;?>
<?php ui_foot();