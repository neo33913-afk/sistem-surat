<?php require '../config/database.php'; require '../config/ui.php'; need_any('tu'); $b=BASE;
$id=(int)($_GET['id']??0);
$p=row(q("SELECT p.*,u.nama AS nama_user,s.nama AS nama_siswa,s.nis,s.kelas,s.jurusan
  FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id WHERE p.id=?",'i',$id));
if(!$p){http_response_code(404);ui_head('Tidak ditemukan','dashboard');
  echo "<div class='empty'><p>Pengajuan tidak ditemukan.</p><a class='btn btn-t' href='$b/tu/dashboard.php'>Kembali ke beranda</a></div>";ui_foot();exit;}
$err=''; $cat=trim($_POST['catatan']??'');
if($_SERVER['REQUEST_METHOD']=='POST'&&$p['status']=='Menunggu Verifikasi'){
  $map=['verifikasi'=>'Menunggu Persetujuan','perbaikan'=>'Perlu Perbaikan','tolak'=>'Ditolak']; $act=$_POST['aksi']??'';
  if(!isset($map[$act]))$err='Pilih salah satu keputusan.';
  elseif($act!='verifikasi'&&$cat==='')$err='Catatan wajib diisi supaya siswa tahu alasannya.';
  else{q("UPDATE pengajuan_surat SET status=?,catatan_tu=? WHERE id=? AND status='Menunggu Verifikasi'",'ssi',$map[$act],$cat,$id);
    logr($id,$p['status'],$map[$act],$cat); header("Location: dashboard.php?ok=$act"); exit;}
}
$rw=rows(q("SELECT r.*,u.nama,u.role FROM riwayat_pengajuan r JOIN users u ON u.id=r.user_id WHERE r.pengajuan_id=? ORDER BY r.waktu DESC,r.id DESC",'i',$id));
$role=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah'];
$nama=$p['nama_siswa']?:$p['nama_user']; $ext=$p['lampiran']?strtolower(pathinfo($p['lampiran'],PATHINFO_EXTENSION)):'';
$furl=$b.'/file.php?id='.$p['id']; $proses=$p['status']=='Menunggu Verifikasi';
ui_head('Verifikasi pengajuan','dashboard');?>
<a class="back" href="<?=$b?>/tu/dashboard.php"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg>Beranda</a>
<div class="top">
  <div><h1><?=e($p['jenis_surat'])?></h1><p class="sub"><?=e($p['kode_registrasi'])?> | Diajukan <?=tgl_id($p['tanggal_pengajuan'])?></p></div>
  <?=pill($p['status'])?>
</div>

<dl class="ident"><div><dt>Nama</dt><dd><?=e($nama)?></dd></div><div><dt>NIS</dt><dd><?=e($p['nis']?:'-')?></dd></div><div><dt>Kelas</dt><dd><?=e($p['kelas']?:'-')?></dd></div><div><dt>Jurusan</dt><dd><?=e($p['jurusan']?:'-')?></dd></div></dl>

<div class="card" style="margin-top:14px"><h3>Keperluan</h3><p style="margin:0"><?=nl2br(e($p['keperluan']))?></p></div>

<div class="card" style="padding:0;overflow:hidden">
  <div class="pv-h"><div><b>Lampiran</b><small><?=$p['lampiran']?strtoupper($ext):'Siswa tidak melampirkan berkas'?></small></div>
    <?php if($p['lampiran'])echo "<a class='btn btn-o btn-s' href='".e($furl)."' target='_blank' rel='noopener'>Buka di tab baru</a>";?></div>
  <?php if($p['lampiran']):?><div class="pv-b"><?=$ext=='pdf'?"<iframe src='".e($furl)."' title='Pratinjau PDF'></iframe>":"<img src='".e($furl)."' alt='Pratinjau lampiran'>"?></div><?php endif;?>
</div>

<?php if($p['status']=='Perlu Perbaikan'&&$p['catatan_tu'])echo "<div class='alert warn' style='margin-top:20px'><b>Catatan TU sebelumnya</b>".nl2br(e($p['catatan_tu']))."</div>";?>

<?php if($proses):?>
<form method="post" class="card" id="kf">
  <h3>Keputusan</h3>
  <?php if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>
  <label class="lab" for="cat">Catatan <span class="mut" style="font-weight:400">(wajib untuk perbaikan atau tolak)</span></label>
  <textarea class="t" id="cat" name="catatan" placeholder="Contoh: lampiran kurang jelas, mohon unggah ulang dengan foto yang lebih terang"><?=e($cat)?></textarea>
  <p class="ferr" id="ce" role="alert" hidden></p>
  <div class="dec">
    <button class="btn btn-t" name="aksi" value="verifikasi">Verifikasi dan teruskan</button>
    <button class="btn btn-w" name="aksi" value="perbaikan">Perlu perbaikan</button>
    <button class="btn btn-r" name="aksi" value="tolak">Tolak</button>
  </div>
</form>
<?php else:?>
<div class="card issued" style="background:var(--mist);border-color:var(--line);box-shadow:none"><div><h3>Pengajuan ini sudah diproses</h3><p>Status saat ini: <?=e($p['status'])?>. Keputusan hanya bisa diambil saat status "Menunggu Verifikasi".</p></div></div>
<?php endif;?>

<div class="card"><h3>Riwayat perubahan</h3>
  <?php if(!$rw):?>
  <p class="mut" style="margin:0">Belum ada riwayat.</p>
  <?php else:?>
  <ol class="tl"><?php foreach($rw as $r):?>
    <li><?=pill($r['status_baru'])?>
      <p class="who"><?=e($r['nama'])?> (<?=e($role[$r['role']]??$r['role'])?>) | <?=tgl_id($r['waktu'])?>, <?=date('H:i',strtotime($r['waktu']))?></p>
      <?php if($r['catatan'])echo "<p class='note'>".nl2br(e($r['catatan']))."</p>";?></li>
  <?php endforeach;?></ol><?php endif;?>
</div>
<?php if($proses):?>
<script>
const f=document.getElementById('kf'),c=document.getElementById('cat'),er=document.getElementById('ce');
f.addEventListener('submit',e=>{const a=e.submitter&&e.submitter.value;er.hidden=true;
 if(a&&a!=='verifikasi'&&c.value.trim()===''){e.preventDefault();er.textContent='Tulis catatan supaya siswa tahu alasannya.';er.hidden=false;c.focus();return}
 if(a==='tolak'&&!confirm('Tolak pengajuan ini? Siswa harus mengajukan ulang dari awal.')){e.preventDefault();return}
 setTimeout(()=>f.querySelectorAll('button').forEach(x=>x.disabled=true),0)});
</script>
<?php endif;?>
<?php ui_foot();