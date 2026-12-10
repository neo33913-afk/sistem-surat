<?php require '../config/database.php'; require '../config/ui.php'; need('siswa'); $uid=$_SESSION['u']['id'];
$s=row(q("SELECT * FROM siswa WHERE id=?",'i',$_SESSION['u']['siswa_id']))?:['nama'=>$_SESSION['u']['nama'],'nis'=>'-','kelas'=>'-'];
$id=(int)($_GET['id']??0); $p=null;
if($id){$p=row(q("SELECT * FROM pengajuan_surat WHERE id=? AND user_id=? AND status='Perlu Perbaikan'",'ii',$id,$uid));if(!$p)exit('Pengajuan ini tidak bisa diedit.');}
$SYARAT=['Surat Keterangan Kelakuan Baik'=>'Surat pengantar dari wali kelas','Surat Izin Kegiatan'=>'Surat permohonan kegiatan','Surat Pengantar Magang/PKL'=>'Dokumen pendukung PKL','Surat Keterangan Aktif Siswa'=>'Dokumen identitas siswa, misalnya kartu pelajar','Lainnya'=>'Dokumen pendukung yang berkaitan dengan surat ini'];
$opsi=array_values(array_diff($JENIS,['Lainnya'])); // daftar baku dari database.php, "Lainnya" ditambahkan di bawah
$err=''; $jenis=$_POST['jenis_surat']??($p['jenis_surat']??''); $lain=trim($_POST['jenis_lain']??''); $kep=trim($_POST['keperluan']??($p['keperluan']??''));
// saat memperbaiki pengajuan "Lainnya", nama buatan siswa diisi kembali ke kolomnya
if($p&&!isset($_POST['jenis_surat'])&&$jenis!==''&&!in_array($jenis,$opsi,true)){$lain=$jenis;$jenis='Lainnya';}
if($_SERVER['REQUEST_METHOD']=='POST'){
 $lamp=$p['lampiran']??null; $simpan=$jenis;
 if($jenis==='Lainnya'){
  $lain=trim((string)preg_replace('/\s+/u',' ',$lain));
  if($lain==='')$err='Tulis nama surat yang Anda butuhkan.';
  elseif(mb_strlen($lain)<3||mb_strlen($lain)>100)$err='Nama surat harus 3 sampai 100 karakter.';
  elseif(mb_strtolower($lain)==='lainnya'||in_array(mb_strtolower($lain),array_map('mb_strtolower',$opsi),true))$err='Nama surat itu sudah ada di daftar. Pilih dari daftar jenis surat.';
  else $simpan=$lain;
 }elseif(!in_array($jenis,$opsi,true))$err='Pilih jenis surat terlebih dahulu.';
 if(!$err&&$kep==='')$err='Isi keperluan surat agar TU tahu tujuannya.';
 if(!$err&&!empty($_FILES['lampiran']['name'])){$f=$_FILES['lampiran'];
  $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  $ok=['pdf'=>'application/pdf','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png'];
  if($f['error']!==0)$err='Berkas gagal diunggah. Pilih ulang berkasnya lalu coba lagi.';
  elseif($f['size']>2*1024*1024)$err='Ukuran berkas melebihi 2 MB. Kecilkan ukurannya lalu unggah lagi.';
  elseif(!isset($ok[$ext])||finfo_file(finfo_open(FILEINFO_MIME_TYPE),$f['tmp_name'])!==$ok[$ext])$err='Berkas harus PDF, JPG, atau PNG yang isinya sesuai ekstensinya.';
  else{$lamp=bin2hex(random_bytes(16)).'.'.$ext;move_uploaded_file($f['tmp_name'],__DIR__.'/../uploads/'.$lamp);}}
 if(!$err){
  if($p){q("UPDATE pengajuan_surat SET jenis_surat=?,keperluan=?,lampiran=?,status='Menunggu Verifikasi' WHERE id=?",'sssi',$simpan,$kep,$lamp,$id);logr($id,'Perlu Perbaikan','Menunggu Verifikasi','Siswa memperbaiki pengajuan');}
  else{q("INSERT INTO pengajuan_surat(user_id,jenis_surat,keperluan,lampiran,status,tanggal_pengajuan) VALUES(?,?,?,?,'Menunggu Verifikasi',NOW())",'isss',$uid,$simpan,$kep,$lamp);
   $nid=$db->insert_id;q("UPDATE pengajuan_surat SET kode_registrasi=? WHERE id=?",'si',sprintf('REG-%s-%04d',date('Y'),$nid),$nid);logr($nid,'-','Menunggu Verifikasi','Pengajuan dibuat');}
  header('Location: riwayat.php');exit;}}
$lama=$p&&$p['lampiran']?['url'=>BASE.'/file.php?id='.$p['id'],'ext'=>strtolower(pathinfo($p['lampiran'],PATHINFO_EXTENSION))]:null;
ui_head($p?'Perbaiki pengajuan':'Ajukan surat','ajukan');?>
<div class="form">
<div class="top"><div><h1><?=$p?'Perbaiki pengajuan':'Ajukan surat'?></h1>
<p class="sub"><?=$p?'Sesuaikan data atau unggah ulang berkas sesuai catatan TU.':'Pilih jenis surat, jelaskan keperluannya, lalu unggah berkas bila diminta.'?></p></div></div>

<?php if($p)echo "<div class='alert warn'><b>Catatan TU:</b> ".e($p['catatan_tu'])."</div>"; if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>

<dl class="ident"><div><dt>Nama</dt><dd><?=e($s['nama'])?></dd></div><div><dt>NIS</dt><dd><?=e($s['nis'])?></dd></div><div><dt>Kelas</dt><dd><?=e($s['kelas'])?></dd></div><div><dt>Tanggal pengajuan</dt><dd><?=tgl_id(date('Y-m-d'))?></dd></div></dl>
<p class="ident-n">Data diambil dari data sekolah dan tidak bisa diubah di sini.</p>

<form method="post" enctype="multipart/form-data" id="f">
 <div class="fld"><span class="lab">Jenis surat</span>
  <div class="opts" role="radiogroup"><?php
   foreach($opsi as $j)echo "<label class='opt'><input type='radio' name='jenis_surat' value='".e($j)."' required".($jenis===$j?' checked':'')."><span class='rd'></span><span><b>".e($j)."</b><small>Berkas: ".e($SYARAT[$j]??'-')."</small></span></label>";
   echo "<label class='opt'><input type='radio' name='jenis_surat' value='Lainnya' required".($jenis==='Lainnya'?' checked':'')."><span class='rd'></span><span><b>Lainnya</b><small>Surat yang tidak ada di daftar. Nama suratnya Anda isi sendiri.</small></span></label>";?></div>
  <div id="lainbox" class="lain" <?=$jenis==='Lainnya'?'':'hidden'?>>
   <label for="jl" class="lab">Nama surat yang dibutuhkan</label>
   <input class="t" id="jl" name="jenis_lain" maxlength="100" autocomplete="off" value="<?=e($lain)?>" placeholder="Contoh: Surat Keterangan Pindah Sekolah">
   <p class="need">Tulis singkat dan jelas, maksimal 100 karakter. Rincian tujuannya isi di kolom keperluan.</p>
  </div></div>

 <div class="fld"><label for="kep">Keperluan</label>
  <textarea class="t" id="kep" name="keperluan" required placeholder="Contoh: melengkapi syarat beasiswa, kegiatan lomba tingkat kabupaten"><?=e($kep)?></textarea></div>

 <div class="fld"><span class="lab">Lampiran <span class="mut" style="font-weight:400">(PDF, JPG, atau PNG, maksimal 2 MB)</span></span>
  <label class="drop" id="drop"><input type="file" name="lampiran" id="file" accept=".pdf,.jpg,.jpeg,.png">
   <strong id="dt">Tarik berkas ke sini atau klik untuk memilih</strong><span id="ds"><?=$p&&$p['lampiran']?'Berkas sebelumnya tetap dipakai kalau Anda tidak memilih yang baru.':'Boleh dikosongkan kalau jenis surat ini tidak butuh berkas.'?></span></label>
  <p class="need" id="need"></p>
  <div class="pv" id="pv" hidden>
   <div class="pv-h"><div><b id="pn"></b><small id="pm"></small></div>
    <div class="row-a"><a class="btn btn-o btn-s" id="po" target="_blank" rel="noopener">Buka</a><button type="button" class="btn btn-o btn-s" id="px">Hapus pilihan</button></div></div>
   <div class="pv-b" id="pb"></div>
  </div></div>

 <div class="acts"><button class="btn btn-t" id="go"><?=$p?'Kirim perbaikan':'Kirim pengajuan'?></button><a class="btn btn-o" href="dashboard.php">Batal</a></div>
</form></div>
<script>
const S=<?=json_encode($SYARAT,JSON_UNESCAPED_UNICODE)?>,OLD=<?=json_encode($lama)?>,$=i=>document.getElementById(i),drop=$('drop'),file=$('file'),D=[$('dt').textContent,$('ds').textContent];
function syarat(foc){const r=document.querySelector('[name=jenis_surat]:checked'),l=!!r&&r.value==='Lainnya';
 $('need').innerHTML=r?'Untuk jenis ini, unggah: <b>'+S[r.value]+'</b>.':'';
 $('lainbox').hidden=!l;$('jl').required=l;if(l&&foc)$('jl').focus()}
document.querySelectorAll('[name=jenis_surat]').forEach(r=>r.addEventListener('change',()=>syarat(true)));syarat(false);
function show(){const f=file.files[0];drop.classList.remove('has','bad');
 if(!f){$('dt').textContent=D[0];$('ds').textContent=D[1];return}
 const ext=f.name.split('.').pop().toLowerCase(),mb=(f.size/1048576).toFixed(2).replace('.',',');
 if(!['pdf','jpg','jpeg','png'].includes(ext)){drop.classList.add('bad');$('dt').textContent='Format tidak didukung';$('ds').textContent='Pilih berkas PDF, JPG, atau PNG.';file.value='';return}
 if(f.size>2097152){drop.classList.add('bad');$('dt').textContent='Berkas terlalu besar ('+mb+' MB)';$('ds').textContent='Kecilkan hingga maksimal 2 MB, lalu pilih lagi.';file.value='';return}
 drop.classList.add('has');$('dt').textContent=f.name;$('ds').textContent=mb+' MB. Klik untuk mengganti.'}
// pratinjau: berkas baru (dibuat di browser) atau berkas lama saat memperbaiki
let cur=null;
function pv(){const f=file.files[0],box=$('pv'),body=$('pb');
 if(cur){URL.revokeObjectURL(cur);cur=null}
 body.textContent='';let src,ext,nm,meta;
 if(f){cur=URL.createObjectURL(f);src=cur;ext=f.name.split('.').pop().toLowerCase();nm=f.name;meta='Berkas baru, '+(f.size/1048576).toFixed(2).replace('.',',')+' MB'}
 else if(OLD){src=OLD.url;ext=OLD.ext;nm='Berkas saat ini';meta='Dipakai kalau Anda tidak memilih berkas baru'}
 else{box.hidden=true;return}
 $('pn').textContent=nm;$('pm').textContent=meta;$('po').href=src;$('px').hidden=!f;
 let el;
 if(ext==='pdf'){el=document.createElement('iframe');el.src=src+'#toolbar=0&navpanes=0';el.title='Pratinjau PDF'}
 else{el=document.createElement('img');el.src=src;el.alt='Pratinjau lampiran'}
 body.appendChild(el);box.hidden=false}
function upd(){show();pv()}
file.addEventListener('change',upd);pv();
$('px').addEventListener('click',()=>{file.value='';upd()});
['dragenter','dragover'].forEach(v=>drop.addEventListener(v,e=>{e.preventDefault();drop.classList.add('over')}));
['dragleave','drop'].forEach(v=>drop.addEventListener(v,e=>{e.preventDefault();drop.classList.remove('over')}));
drop.addEventListener('drop',e=>{if(e.dataTransfer.files.length){file.files=e.dataTransfer.files;upd()}});
$('f').addEventListener('submit',()=>{const b=$('go');setTimeout(()=>{b.disabled=true;b.textContent='Mengirim...'},0)});
</script>
<?php ui_foot();