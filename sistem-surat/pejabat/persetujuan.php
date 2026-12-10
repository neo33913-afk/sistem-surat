<?php require '../config/database.php'; require '../config/ui.php'; need_any('pejabat'); $b=BASE;
$id=(int)($_GET['id']??0);
$p=row(q("SELECT p.*,u.nama AS nama_user,s.nama AS nama_siswa,s.nis,s.kelas,s.jurusan,n.nomor_lengkap
  FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE p.id=?",'i',$id));
if(!$p){http_response_code(404);ui_head('Tidak ditemukan','dashboard');
  echo "<div class='empty'><p>Pengajuan tidak ditemukan.</p><a class='btn btn-t' href='$b/pejabat/dashboard.php'>Kembali ke beranda</a></div>";ui_foot();exit;}
$err=''; $cat=trim($_POST['catatan']??'');
if($_SERVER['REQUEST_METHOD']=='POST'){$act=$_POST['aksi']??'';
 if($act=='tolak'&&$cat==='')$err='Alasan penolakan wajib diisi supaya siswa tahu apa yang harus dilakukan.';
 elseif(in_array($act,['setuju','tolak'])){
  $db->begin_transaction();
  try{
   $cur=row(q("SELECT status FROM pengajuan_surat WHERE id=? FOR UPDATE",'i',$id))['status']; // kunci baris
   if($cur!='Menunggu Persetujuan')throw new Exception('Status sudah berubah');
   if($act=='tolak'){q("UPDATE pengajuan_surat SET status='Ditolak',catatan_pejabat=? WHERE id=?",'si',$cat,$id);logr($id,$cur,'Ditolak',$cat);}
   else{$y=(int)date('Y');
    $n=(int)row(q("SELECT COALESCE(MAX(nomor_urut),0)+1 n FROM nomor_surat WHERE tahun=? FOR UPDATE",'i',$y))['n'];
    $R=['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')];
    $no=sprintf('421.3/%03d/SMK-PGRI2/%s/%d',$n,$R,$y);
    q("INSERT INTO nomor_surat(tahun,nomor_urut,nomor_lengkap,pengajuan_id) VALUES(?,?,?,?)",'iisi',$y,$n,$no,$id);
    q("UPDATE pengajuan_surat SET status='Disetujui',catatan_pejabat=? WHERE id=?",'si',$cat,$id);logr($id,$cur,'Disetujui',"Nomor surat $no");}
   $db->commit();header('Location: dashboard.php?ok='.$act.'&id='.$id);exit;
  }catch(Throwable $x){$db->rollback();
   $err=$x->getMessage()==='Status sudah berubah'?'Status pengajuan ini sudah berubah, mungkin sudah diproses. Muat ulang halaman untuk melihat status terbaru.':'Gagal memproses pengajuan. Coba lagi. ('.$x->getMessage().')';}}}
$rw=rows(q("SELECT r.*,u.nama,u.role FROM riwayat_pengajuan r JOIN users u ON u.id=r.user_id WHERE r.pengajuan_id=? ORDER BY r.waktu DESC,r.id DESC",'i',$id));
$role=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah'];
$nama=$p['nama_siswa']?:$p['nama_user']; $ext=$p['lampiran']?strtolower(pathinfo($p['lampiran'],PATHINFO_EXTENSION)):'';
$furl=$b.'/file.php?id='.$p['id']; $proses=$p['status']=='Menunggu Persetujuan';
ui_head('Persetujuan surat','dashboard');?>
<a class="back" href="<?=$b?>/pejabat/dashboard.php"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg>Beranda</a>
<div class="top">
  <div><h1><?=e($p['jenis_surat'])?></h1><p class="sub"><?=e($p['kode_registrasi'])?> | Diajukan <?=tgl_id($p['tanggal_pengajuan'])?></p></div>
  <?=pill($p['status'])?>
</div>

<dl class="ident"><div><dt>Nama</dt><dd><?=e($nama)?></dd></div><div><dt>NIS</dt><dd><?=e($p['nis']?:'-')?></dd></div><div><dt>Kelas</dt><dd><?=e($p['kelas']?:'-')?></dd></div><div><dt>Jurusan</dt><dd><?=e($p['jurusan']?:'-')?></dd></div></dl>

<div class="card" style="margin-top:14px"><h3>Keperluan</h3><p style="margin:0"><?=nl2br(e($p['keperluan']))?></p></div>
<div class="card"><h3>Catatan TU</h3><p style="margin:0" class="<?=$p['catatan_tu']?'':'mut'?>"><?=$p['catatan_tu']?nl2br(e($p['catatan_tu'])):'TU memverifikasi tanpa catatan tambahan.'?></p></div>

<div class="card" style="padding:0;overflow:hidden">
  <div class="pv-h"><div><b>Lampiran</b><small><?=$p['lampiran']?strtoupper($ext):'Siswa tidak melampirkan berkas'?></small></div>
    <?php if($p['lampiran'])echo "<a class='btn btn-o btn-s' href='".e($furl)."' target='_blank' rel='noopener'>Buka di tab baru</a>";?></div>
  <?php if($p['lampiran']):?><div class="pv-b"><?=$ext=='pdf'?"<iframe src='".e($furl)."' title='Pratinjau PDF'></iframe>":"<img src='".e($furl)."' alt='Pratinjau lampiran'>"?></div><?php endif;?>
</div>

<?php if($proses):?>
<form method="post" class="card" id="kf">
  <h3>Keputusan</h3>
  <?php if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>
  <label class="lab" for="cat">Catatan <span class="mut" style="font-weight:400">(wajib jika menolak)</span></label>
  <textarea class="t" id="cat" name="catatan" placeholder="Boleh dikosongkan kalau disetujui"><?=e($cat)?></textarea>
  <p class="ferr" id="ce" role="alert" hidden></p>
  <p class="need">Saat disetujui, nomor surat dibuat otomatis oleh sistem dan tidak bisa dibatalkan.</p>
  <div class="dec">
    <button class="btn btn-t" name="aksi" value="setuju">Setujui dan terbitkan nomor</button>
    <button class="btn btn-r" name="aksi" value="tolak">Tolak</button>
  </div>
</form>
<?php elseif($p['status']=='Disetujui'):?>
<div class="card issued"><div><h3>Surat sudah terbit</h3><p>Nomor surat: <code><?=e($p['nomor_lengkap'])?></code></p></div>
  <a class="btn btn-t" target="_blank" href="<?=$b?>/surat/cetak.php?id=<?=$p['id']?>"><?=ico('file')?>Buka surat</a></div>
<?php else:?>
<div class="card issued" style="background:var(--mist);border-color:var(--line);box-shadow:none"><div><h3>Pengajuan ini tidak menunggu keputusan</h3><p>Status saat ini: <?=e($p['status'])?>.</p></div></div>
<?php endif;?>

<div class="card"><h3>Riwayat perubahan</h3>
  <?php if(!$rw):?>
  <p class="mut" style="margin:0">Belum ada riwayat.</p>
  <?php else:?>
  <ol class="tl"><?php foreach($rw as $r):?>
    <li><?=pill($r['status_baru'])?>
      <p class="who"><?=e($r['nama'])?> (<?=e($role[$r['role']]??$r['role'])?>) | <?=tgl_id($r['waktu'])?>, <?=date('H:i',strtotime($r['waktu']))?></p>
      <?php if($r['catatan'])echo "<p class='note'>".nl2br(e($r['catatan']))."</p>";?></li>
  <?php endforeach;?></ol>
  <?php endif;?>
</div>
<?php if($proses):?>
<script>
const f=document.getElementById('kf'),c=document.getElementById('cat'),er=document.getElementById('ce');
f.addEventListener('submit',e=>{const a=e.submitter&&e.submitter.value;er.hidden=true;
 if(a==='tolak'&&c.value.trim()===''){e.preventDefault();er.textContent='Tulis alasan penolakan supaya siswa tahu apa yang harus dilakukan.';er.hidden=false;c.focus();return}
 if(!confirm(a==='tolak'?'Tolak pengajuan ini? Siswa harus mengajukan ulang dari awal.':'Setujui dan terbitkan nomor surat? Nomor tidak bisa dibatalkan.')){e.preventDefault();return}
 setTimeout(()=>f.querySelectorAll('button').forEach(x=>x.disabled=true),0)});
</script>
<?php endif;?>
<?php ui_foot();