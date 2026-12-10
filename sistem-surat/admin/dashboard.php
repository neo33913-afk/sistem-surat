<?php require '../config/database.php'; require '../config/ui.php'; need('admin'); $b=BASE;
$pg=cnt("SELECT COUNT(*) FROM users"); $sw=cnt("SELECT COUNT(*) FROM siswa"); $tot=cnt("SELECT COUNT(*) FROM pengajuan_surat");
$per=[]; foreach(rows(q("SELECT status,COUNT(*) c FROM pengajuan_surat GROUP BY status")) as $r)$per[$r['status']]=(int)$r['c'];
$tindak=($per['Menunggu Verifikasi']??0)+($per['Menunggu Persetujuan']??0);
$tanpa=cnt("SELECT COUNT(*) FROM siswa s WHERE s.status='aktif' AND NOT EXISTS(SELECT 1 FROM users u WHERE u.siswa_id=s.id)");
$macet=cnt("SELECT COUNT(*) FROM pengajuan_surat WHERE status IN ('Menunggu Verifikasi','Menunggu Persetujuan') AND tanggal_pengajuan < (NOW() - INTERVAL 3 DAY)");
$akt=rows(q("SELECT r.waktu,r.status_baru,r.pengajuan_id,u.nama,u.role,p.kode_registrasi,p.jenis_surat
  FROM riwayat_pengajuan r JOIN users u ON u.id=r.user_id JOIN pengajuan_surat p ON p.id=r.pengajuan_id ORDER BY r.waktu DESC,r.id DESC LIMIT 8"));
$role=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah','admin'=>'Administrator'];
$stat=['Menunggu Verifikasi','Perlu Perbaikan','Menunggu Persetujuan','Disetujui','Ditolak'];
ui_head('Beranda Admin','dashboard');?>
<div class="top">
  <div>
    <h1>Beranda</h1>
    <p class="sub">Ringkasan seluruh sistem. Dari sini Anda bisa mengelola pengguna, data siswa, dan semua tahap pengajuan.</p>
  </div>
  <div>
    <a class="btn btn-o" href="<?=$b?>/admin/kop-surat.php">Edit Kop Surat</a>
  </div>
</div>
<?=aflash_show()?>

<div class="stats">
  <div class="st"><strong><?=$pg?></strong><span>Pengguna</span></div>
  <div class="st"><strong><?=$sw?></strong><span>Siswa terdata</span></div>
  <div class="st"><strong><?=$tot?></strong><span>Total pengajuan</span></div>
  <div class="st" style="--c:#f5c33b"><strong><?=$tindak?></strong><span>Menunggu tindakan</span></div>
</div>

<?php if($tanpa||$macet):?>
<h2>Perlu perhatian</h2>
<div class="tw"><table><tbody>
  <?php if($tanpa)echo "<tr><td><b>$tanpa siswa aktif belum punya akun</b><br><span class='mut'>Mereka belum bisa login sampai akunnya dibuat.</span></td><td style='text-align:right'><a class='btn btn-o btn-s' href='$b/admin/siswa.php?akun=belum'>Lihat siswa</a></td></tr>";
        if($macet)echo "<tr><td><b>$macet pengajuan menunggu lebih dari 3 hari</b><br><span class='mut'>Masih di tahap verifikasi TU atau persetujuan pejabat.</span></td><td style='text-align:right'><a class='btn btn-o btn-s' href='$b/tu/daftar-pengajuan.php'>Buka laporan</a></td></tr>";?>
</tbody></table></div>
<?php endif;?>

<h2>Status pengajuan</h2>
<div class="tw"><table><tbody>
  <?php foreach($stat as $x)echo "<tr><td>".pill($x)."</td><td><b>".($per[$x]??0)."</b></td><td style='text-align:right'><a class='btn btn-o btn-s' href='$b/tu/daftar-pengajuan.php?status=".urlencode($x)."'>Lihat</a></td></tr>";?>
</tbody></table></div>

<h2>Aktivitas terbaru</h2>
<?php if(!$akt):?>
  <div class="empty"><p>Belum ada aktivitas pengajuan.</p></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th><th></th></tr></thead><tbody>
    <?php foreach($akt as $r):?>
    <tr>
      <td class="cell"><b><?=tgl_id($r['waktu'])?></b><small><?=date('H:i',strtotime($r['waktu']))?></small></td>
      <td class="cell"><b><?=e($r['nama'])?></b><small><?=e($role[$r['role']]??$r['role'])?></small></td>
      <td class="cell"><?=pill($r['status_baru'])?><small style="display:block;margin-top:4px"><?=e($r['jenis_surat'])?> | <?=e($r['kode_registrasi'])?></small></td>
      <td><div class="row-a"><a class="btn btn-o btn-s" href="<?=$b?>/tu/verifikasi.php?id=<?=$r['pengajuan_id']?>">Buka</a></div></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
<?php endif;?>
<?php ui_foot();