<?php require '../config/database.php'; require '../config/ui.php'; need('siswa');
$b=BASE; $modal=isset($_GET['modal']); $id=(int)($_GET['id']??0); $uid=(int)$_SESSION['u']['id'];

// hanya pemilik pengajuan yang boleh melihat
$p=row(q("SELECT p.*,n.nomor_lengkap FROM pengajuan_surat p LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE p.id=? AND p.user_id=?",'ii',$id,$uid));
if(!$p){
  http_response_code(404); if(!$modal)ui_head('Tidak ditemukan','riwayat');
  echo "<div class='empty'><p>Pengajuan tidak ditemukan atau bukan milik Anda.</p>".($modal?'':"<a class='btn btn-t' href='$b/siswa/riwayat.php'>Kembali ke riwayat</a>")."</div>";
  if(!$modal)ui_foot(); exit;
}
$rw=rows(q("SELECT r.*,u.nama,u.role FROM riwayat_pengajuan r JOIN users u ON u.id=r.user_id WHERE r.pengajuan_id=? ORDER BY r.waktu,r.id",'i',$id));

// posisi tiap langkah pada alur
$s=$p['status']; $k=['done','todo','todo','todo']; $pr=0;
if($s=='Menunggu Verifikasi'){$k[1]='now';$pr=1/3;}
elseif($s=='Perlu Perbaikan'){$k[1]='warn';$pr=1/3;}
elseif($s=='Menunggu Persetujuan'){$k[1]='done';$k[2]='now';$pr=2/3;}
elseif($s=='Disetujui'){$k=['done','done','done','done'];$pr=1;}
elseif($s=='Ditolak'){
  $dari=''; foreach(array_reverse($rw) as $r)if($r['status_baru']=='Ditolak'){$dari=$r['status_sebelumnya'];break;}
  if($dari=='Menunggu Persetujuan'){$k[1]='done';$k[2]='stop';$pr=2/3;}else{$k[1]='stop';$pr=1/3;}
}
$lbl=['done'=>'Selesai','now'=>'Sedang diproses','warn'=>'Perlu perbaikan','stop'=>'Ditolak','todo'=>'Menunggu'];
$nm=['Diajukan','Verifikasi TU','Persetujuan','Surat terbit'];
$cek="<svg viewBox='0 0 24 24'><path d='M5 12l5 5 9-10'/></svg>";

$ext=$p['lampiran']?strtoupper(pathinfo($p['lampiran'],PATHINFO_EXTENSION)):'';
$role=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah'];

if(!$modal)ui_head('Detail pengajuan','riwayat');?>
<div class="dm">
<?php if(!$modal):?><a class="back" href="<?=$b?>/siswa/riwayat.php"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg>Riwayat</a><?php endif;?>
<div class="top">
  <div><h1><?=e($p['jenis_surat'])?></h1>
  <p class="sub"><?=e($p['kode_registrasi'])?> | Diajukan <?=tgl_id($p['tanggal_pengajuan'])?></p></div>
  <?=pill($s)?>
</div>

<?php if($s=='Perlu Perbaikan'):?>
  <div class="alert warn"><b>Pengajuan dikembalikan oleh TU</b><?=nl2br(e($p['catatan_tu']?:'Tidak ada catatan.'))?><br>
  <a class="btn btn-y btn-s" href="<?=$b?>/siswa/pengajuan.php?id=<?=$p['id']?>">Perbaiki pengajuan</a></div>
<?php elseif($s=='Ditolak'):?>
  <div class="alert"><b>Pengajuan ditolak</b><?=nl2br(e($p['catatan_pejabat']?:$p['catatan_tu']?:'Tidak ada catatan.'))?><br>
  <a class="btn btn-o btn-s" href="<?=$b?>/siswa/pengajuan.php">Ajukan ulang</a></div>
<?php endif;?>

<div class="flow" style="margin-top:0">
  <div class="steps"><i style="--p:<?=$pr?>"></i>
  <?php foreach($nm as $i=>$n){
    $kecil=$i==0?tgl_id($p['tanggal_pengajuan']):($i==3&&$k[3]=='done'?'Terbit':$lbl[$k[$i]]);
    echo "<div class='step {$k[$i]}'><div class='dot'>".($k[$i]=='done'?$cek:'')."</div><b>$n</b><small>".e($kecil)."</small></div>";
  }?>
  </div>
</div>

<?php if($s=='Disetujui'):?>
  <div class="card issued">
    <div><h3>Surat sudah terbit</h3><p>Nomor surat: <code><?=e($p['nomor_lengkap'])?></code></p></div>
    <a class="btn btn-t" href="<?=$b?>/surat/cetak.php?id=<?=$p['id']?>" target="_blank"><?=ico('file')?>Buka surat</a>
  </div>
<?php endif;?>

<div class="card">
  <h3>Isi pengajuan</h3>
  <dl class="dl">
    <dt>Jenis surat</dt><dd><?=e($p['jenis_surat'])?></dd>
    <dt>Keperluan</dt><dd><?=nl2br(e($p['keperluan']))?></dd>
    <dt>Lampiran</dt><dd><?=$p['lampiran']?"<a class='btn btn-o btn-s' href='$b/file.php?id={$p['id']}' target='_blank'>".ico('file')."Lihat berkas $ext</a>":'<span class="mut">Tidak ada lampiran</span>'?></dd>
    <?php if($p['catatan_tu']&&$s!='Perlu Perbaikan'&&$s!='Ditolak')echo "<dt>Catatan TU</dt><dd>".nl2br(e($p['catatan_tu']))."</dd>";
          if($p['catatan_pejabat']&&$s!='Ditolak')echo "<dt>Catatan pejabat</dt><dd>".nl2br(e($p['catatan_pejabat']))."</dd>";?>
  </dl>
</div>

<div class="card">
  <h3>Riwayat perubahan</h3>
  <?php if(!$rw):?>
  <p class="mut" style="margin:0">Belum ada riwayat.</p>
  <?php else:?>
  <ol class="tl">
    <?php foreach(array_reverse($rw) as $r):?>
    <li>
      <?=pill($r['status_baru'])?>
      <p class="who"><?=e($r['nama'])?> (<?=e($role[$r['role']]??$r['role'])?>) | <?=tgl_id($r['waktu'])?>, <?=date('H:i',strtotime($r['waktu']))?></p>
      <?php if($r['catatan'])echo "<p class='note'>".nl2br(e($r['catatan']))."</p>";?>
    </li>
    <?php endforeach;?>
  </ol>
  <?php endif;?>
</div>
</div>
<?php if(!$modal)ui_foot();