<?php require '../config/database.php'; require '../config/ui.php'; need('admin'); $b=BASE;
if(isset($_GET['template'])){
  header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="template-siswa.csv"');
  echo "\xEF\xBB\xBF"."nis;nisn;nama;jenis_kelamin;tempat_lahir;tanggal_lahir;kelas;jurusan;alamat;no_hp\r\n1003;0012345603;Contoh Siswa;L;Ponorogo;2008-05-17;XII RPL 2;Rekayasa Perangkat Lunak;Jl. Contoh No. 1;081234567890\r\n"; exit;
}
function nz($v){$v=trim((string)$v);return $v===''?null:$v;}
function tgl_sql($s){$s=trim($s);
  if(preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/',$s,$m)){[$y,$mo,$d]=[(int)$m[1],(int)$m[2],(int)$m[3]];}
  elseif(preg_match('/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})$/',$s,$m)){[$d,$mo,$y]=[(int)$m[1],(int)$m[2],(int)$m[3]];}
  else return null;
  return checkdate($mo,$d,$y)?sprintf('%04d-%02d-%02d',$y,$mo,$d):null;}
$ST=['aktif','lulus','pindah']; $KOL=['nis','nisn','nama','jenis_kelamin','tempat_lahir','tanggal_lahir','kelas','jurusan','alamat','no_hp','status'];
$SQL_SIMPAN="nis=?,nisn=?,nama=?,jenis_kelamin=?,tempat_lahir=?,tanggal_lahir=?,kelas=?,jurusan=?,alamat=?,no_hp=?,status=?";
$err=''; $buka='';
if($_SERVER['REQUEST_METHOD']=='POST'){
 if(!csrf_ok())$err='Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
 else{$a=$_POST['aksi']??''; $sid=(int)($_POST['id']??0);
  if($a=='simpan'){
   $d=[]; foreach($KOL as $k)$d[$k]=trim($_POST[$k]??'');
   $tg=$d['tanggal_lahir']===''?null:tgl_sql($d['tanggal_lahir']);
   if($d['nis']===''||strlen($d['nis'])>30)$err='NIS wajib diisi, maksimal 30 karakter.';
   elseif($d['nama']===''||mb_strlen($d['nama'])>100)$err='Nama wajib diisi, maksimal 100 karakter.';
   elseif($d['jenis_kelamin']!==''&&!in_array($d['jenis_kelamin'],['L','P'],true))$err='Jenis kelamin harus L atau P.';
   elseif($d['tanggal_lahir']!==''&&!$tg)$err='Tanggal lahir tidak valid.';
   elseif(!in_array($d['status'],$ST,true))$err='Pilih status siswa.';
   elseif(strlen($d['nisn'])>20||strlen($d['kelas'])>30||mb_strlen($d['jurusan'])>100||mb_strlen($d['tempat_lahir'])>100||strlen($d['no_hp'])>20)$err='Ada isian yang terlalu panjang. Periksa NISN, kelas, jurusan, tempat lahir, dan nomor HP.';
   elseif(cnt("SELECT COUNT(*) FROM siswa WHERE nis=? AND id<>?",'si',$d['nis'],$sid))$err='NIS sudah terdaftar pada siswa lain.';
   elseif($sid&&!cnt("SELECT COUNT(*) FROM siswa WHERE id=?",'i',$sid))$err='Data siswa tidak ditemukan.';
   else{
    $v=[$d['nis'],nz($d['nisn']),$d['nama'],nz($d['jenis_kelamin']),nz($d['tempat_lahir']),$tg,nz($d['kelas']),nz($d['jurusan']),nz($d['alamat']),nz($d['no_hp']),$d['status']];
    if($sid){q("UPDATE siswa SET $SQL_SIMPAN WHERE id=?",'sssssssssssi',...$v,...[$sid]);aflash('ok','Data '.$d['nama'].' diperbarui.');}
    else{q("INSERT INTO siswa(nis,nisn,nama,jenis_kelamin,tempat_lahir,tanggal_lahir,kelas,jurusan,alamat,no_hp,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)",'sssssssssss',...$v);aflash('ok','Siswa '.$d['nama'].' ditambahkan.');}
    header('Location: siswa.php');exit;}
   if($err)$buka=json_encode($d+['id'=>$sid],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE);
  }
  elseif($a=='hapus'){
   $t=row(q("SELECT id,nama FROM siswa WHERE id=?",'i',$sid));
   if(!$t)$err='Data siswa tidak ditemukan.';
   elseif(cnt("SELECT COUNT(*) FROM users WHERE siswa_id=?",'i',$sid))$err='Siswa ini sudah punya akun. Hapus akunnya di halaman Pengguna dulu. Kalau akun itu punya riwayat pengajuan, ubah status siswa menjadi lulus atau pindah saja.';
   else{q("DELETE FROM siswa WHERE id=?",'i',$sid);aflash('ok','Data '.$t['nama'].' dihapus.');header('Location: siswa.php');exit;}
  }
  elseif($a=='akun'){
   $t=row(q("SELECT id,nama,nis FROM siswa WHERE id=?",'i',$sid));
   if(!$t)$err='Data siswa tidak ditemukan.';
   elseif(cnt("SELECT COUNT(*) FROM users WHERE siswa_id=?",'i',$sid))$err='Siswa ini sudah punya akun.';
   elseif(cnt("SELECT COUNT(*) FROM users WHERE username=?",'s',$t['nis']))$err='Username '.$t['nis'].' sudah dipakai pengguna lain. Buat akunnya manual di halaman Pengguna dengan username berbeda.';
   else{$pw=pw_acak();
     q("INSERT INTO users(nama,username,password,role,siswa_id) VALUES(?,?,?,'siswa',?)",'sssi',$t['nama'],$t['nis'],password_hash($pw,PASSWORD_DEFAULT),$sid);
     aflash('ok','Akun untuk '.$t['nama'].' dibuat. Username: '.$t['nis'].', kata sandi: '.$pw.'. Catat sekarang, tidak akan ditampilkan lagi.');
     header('Location: siswa.php');exit;}
  }
  elseif($a=='impor'){
   $f=$_FILES['berkas']??null;
   if(!$f||$f['error']!==0||!is_uploaded_file($f['tmp_name']))$err='Berkas gagal diunggah. Pilih file CSV lalu coba lagi.';
   elseif($f['size']>1024*1024)$err='Ukuran berkas melebihi 1 MB.';
   elseif(strtolower(pathinfo($f['name'],PATHINFO_EXTENSION))!=='csv')$err='Berkas harus berformat CSV. Di Excel, pilih Save As lalu CSV (Comma delimited atau CSV UTF-8).';
   else{
    $fh=fopen($f['tmp_name'],'r'); $baris1=(string)fgets($fh); rewind($fh);
    $dl=substr_count($baris1,';')>substr_count($baris1,',')?';':',';
    $fix=function($x){$x=preg_replace('/^\xEF\xBB\xBF/','',(string)$x);return mb_check_encoding($x,'UTF-8')?$x:mb_convert_encoding($x,'UTF-8','Windows-1252');};
    $hdr=array_map(fn($h)=>strtolower(trim($fix($h))),fgetcsv($fh,0,$dl)?:[]);
    if(!in_array('nis',$hdr,true)||!in_array('nama',$hdr,true))$err='Baris pertama harus berisi judul kolom, minimal nis dan nama. Unduh template untuk contohnya.';
    else{
     $baru=$ubah=$lewat=0;$cth=[];$no=1;
     try{
      $db->begin_transaction();
      while(($r=fgetcsv($fh,0,$dl))!==false){$no++;
       if($no>2001){$cth[]='dihentikan di baris 2001 (batas 2000 data)';break;}
       if(count(array_filter($r,fn($x)=>trim((string)$x)!==''))===0)continue;
       $row=[];foreach($hdr as $i=>$h)$row[$h]=trim($fix($r[$i]??''));
       $nis=$row['nis']??'';$nm=$row['nama']??'';
       if($nis===''||$nm===''||strlen($nis)>30||mb_strlen($nm)>100){$lewat++;if(count($cth)<3)$cth[]="baris $no (NIS atau nama kosong atau terlalu panjang)";continue;}
       $jk=strtoupper($row['jenis_kelamin']??'');$jk=in_array($jk,['L','P'],true)?$jk:null;
       $tgl=nz($row['tanggal_lahir']??'')!==null?tgl_sql($row['tanggal_lahir']):null;
       $stv=strtolower($row['status']??'');$stv=in_array($stv,$ST,true)?$stv:null;
       $ada=cnt("SELECT COUNT(*) FROM siswa WHERE nis=?",'s',$nis);
       $v=[$nis,nz(substr($row['nisn']??'',0,20)),$nm,$jk,nz($row['tempat_lahir']??''),$tgl,nz(substr($row['kelas']??'',0,30)),nz($row['jurusan']??''),nz($row['alamat']??''),nz(substr($row['no_hp']??'',0,20)),$ada?$stv:($stv??'aktif')];
       q("INSERT INTO siswa(nis,nisn,nama,jenis_kelamin,tempat_lahir,tanggal_lahir,kelas,jurusan,alamat,no_hp,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)
          ON DUPLICATE KEY UPDATE nisn=COALESCE(VALUES(nisn),nisn),nama=VALUES(nama),jenis_kelamin=COALESCE(VALUES(jenis_kelamin),jenis_kelamin),tempat_lahir=COALESCE(VALUES(tempat_lahir),tempat_lahir),tanggal_lahir=COALESCE(VALUES(tanggal_lahir),tanggal_lahir),kelas=COALESCE(VALUES(kelas),kelas),jurusan=COALESCE(VALUES(jurusan),jurusan),alamat=COALESCE(VALUES(alamat),alamat),no_hp=COALESCE(VALUES(no_hp),no_hp),status=COALESCE(VALUES(status),status)",
          'sssssssssss',...$v);
       $ada?$ubah++:$baru++;
      }
      $db->commit();
      aflash('ok',"Impor selesai: $baru siswa baru, $ubah diperbarui, $lewat dilewati.".($cth?' Contoh yang dilewati: '.implode('; ',$cth).'.':''));
      header('Location: siswa.php');exit;
     }catch(Throwable $x){$db->rollback();$err='Impor dibatalkan dan tidak ada data yang berubah. Penyebab: '.$x->getMessage();}
    }
    fclose($fh);
   }
  }
 }
}
$flt=[]; foreach(['q','kelas','akun'] as $k)if(trim($_GET[$k]??'')!=='')$flt[$k]=trim($_GET[$k]);
$w=['1=1'];$t='';$a=[];
if(isset($flt['q'])){$w[]="(s.nama LIKE ? OR s.nis LIKE ? OR s.nisn LIKE ?)";$t.='sss';array_push($a,"%{$flt['q']}%","%{$flt['q']}%","%{$flt['q']}%");}
if(isset($flt['kelas'])){$w[]="s.kelas=?";$t.='s';$a[]=$flt['kelas'];}
if(($flt['akun']??'')==='belum')$w[]="NOT EXISTS(SELECT 1 FROM users u WHERE u.siswa_id=s.id)";
if(($flt['akun']??'')==='ada')$w[]="EXISTS(SELECT 1 FROM users u WHERE u.siswa_id=s.id)";
$from="FROM siswa s WHERE ".implode(' AND ',$w);
$total=$t===''?cnt("SELECT COUNT(*) $from"):cnt("SELECT COUNT(*) $from",$t,...$a);
$per=20; $maks=max(1,(int)ceil($total/$per)); $hal=max(1,min((int)($_GET['h']??1),$maks));
$data=rows(q("SELECT s.*,(SELECT COUNT(*) FROM users u WHERE u.siswa_id=s.id) akun $from ORDER BY s.kelas,s.nama LIMIT ? OFFSET ?",$t.'ii',...$a,...[$per,($hal-1)*$per]));
$kelas=array_column(rows(q("SELECT DISTINCT kelas FROM siswa WHERE kelas IS NOT NULL AND kelas<>'' ORDER BY kelas")),'kelas');
function hal_url($flt,$h){return '?'.http_build_query($h>1?$flt+['h'=>$h]:$flt);}
$stc=['aktif'=>'p-ok','lulus'=>'p-mp','pindah'=>'p-nn'];
ui_head('Data siswa','siswa');?>
<div class="top">
  <div><h1>Data siswa</h1><p class="sub"><?=$total?> siswa<?=$flt?' sesuai filter':' terdata'?>. Data ini dipakai sebagai identitas otomatis di form pengajuan.</p></div>
  <div class="row-a"><button class="btn btn-o" type="button" id="impor"><?=ico('file')?>Impor CSV</button><button class="btn btn-y" type="button" id="tambah"><?=ico('plus')?>Tambah siswa</button></div>
</div>
<?=aflash_show()?><?php if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>

<form class="flt f4" method="get">
  <input class="t" name="q" aria-label="Cari" placeholder="Cari nama, NIS, atau NISN" value="<?=e($flt['q']??'')?>">
  <select class="t" name="kelas" aria-label="Kelas"><option value="">Semua kelas</option>
    <?php foreach($kelas as $k)echo "<option value='".e($k)."'".(($flt['kelas']??'')===$k?' selected':'').">".e($k)."</option>";?></select>
  <select class="t" name="akun" aria-label="Akun"><option value="">Semua akun</option>
    <option value="belum"<?=($flt['akun']??'')==='belum'?' selected':''?>>Belum punya akun</option>
    <option value="ada"<?=($flt['akun']??'')==='ada'?' selected':''?>>Sudah punya akun</option></select>
  <div class="row-a"><button class="btn btn-y">Cari</button><?php if($flt)echo "<a class='btn btn-o' href='siswa.php'>Reset</a>";?></div>
</form>
<div style="height:16px"></div>

<?php if(!$data):?>
  <div class="empty"><p><?=$flt?'Tidak ada siswa yang cocok dengan filter ini.':'Belum ada data siswa. Tambahkan satu per satu atau impor dari CSV.'?></p></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Siswa</th><th>Kelas</th><th>Status</th><th>Akun</th><th></th></tr></thead><tbody>
    <?php foreach($data as $r):?>
    <tr>
      <td class="cell"><b><?=e($r['nama'])?></b><small>NIS <?=e($r['nis'])?><?=$r['nisn']?' | NISN '.e($r['nisn']):''?></small></td>
      <td class="cell"><b><?=e($r['kelas']?:'-')?></b><small><?=e($r['jurusan']?:'')?></small></td>
      <td><span class="pill <?=$stc[$r['status']]??'p-nn'?>"><?=e($r['status'])?></span></td>
      <td><?=$r['akun']?'<span class="pill p-ok">Ada</span>':'<span class="pill p-mv">Belum</span>'?></td>
      <td><div class="row-a">
        <button type="button" class="btn btn-o btn-s" data-s="<?=htmlspecialchars(json_encode(array_intersect_key($r,array_flip(array_merge($KOL,['id']))),JSON_UNESCAPED_UNICODE),ENT_QUOTES)?>">Ubah</button>
        <?php if(!$r['akun']):?><form method="post" onsubmit="return confirm('Buat akun untuk <?=e(addslashes($r['nama']))?>? Username-nya NIS dan kata sandi dibuat otomatis.')"><?=csrf_f()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-o btn-s" name="aksi" value="akun">Buat akun</button></form>
        <form method="post" onsubmit="return confirm('Hapus data <?=e(addslashes($r['nama']))?>?')"><?=csrf_f()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-o btn-s" name="aksi" value="hapus">Hapus</button></form><?php endif;?>
      </div></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php if($maks>1):?>
  <div class="pg"><span>Halaman <?=$hal?> dari <?=$maks?></span><div>
    <?php if($hal>1)echo "<a href='".e(hal_url($flt,$hal-1))."' aria-label='Sebelumnya'>&lsaquo;</a>";
    for($i=max(1,$hal-3);$i<=min($maks,$hal+3);$i++)echo $i==$hal?"<span class='cur' aria-current='page'>$i</span>":"<a href='".e(hal_url($flt,$i))."'>$i</a>";
    if($hal<$maks)echo "<a href='".e(hal_url($flt,$hal+1))."' aria-label='Berikutnya'>&rsaquo;</a>";?>
  </div></div>
  <?php endif;?>
<?php endif;?>

<dialog class="md" id="md" aria-labelledby="mt">
  <form method="dialog"><button class="md-x" aria-label="Tutup"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form>
  <div class="md-b">
    <h2 id="mt">Tambah siswa</h2>
    <form method="post" id="sf" autocomplete="off"><?=csrf_f()?><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="0">
      <div class="g2">
        <div class="fld"><label for="s-nis">NIS</label><input class="t" id="s-nis" name="nis" required maxlength="30"></div>
        <div class="fld"><label for="s-nisn">NISN</label><input class="t" id="s-nisn" name="nisn" maxlength="20"></div>
        <div class="fld full"><label for="s-nama">Nama lengkap</label><input class="t" id="s-nama" name="nama" required maxlength="100"></div>
        <div class="fld"><label for="s-jk">Jenis kelamin</label><select class="t" id="s-jk" name="jenis_kelamin"><option value="">-</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
        <div class="fld"><label for="s-st">Status</label><select class="t" id="s-st" name="status"><option value="aktif">Aktif</option><option value="lulus">Lulus</option><option value="pindah">Pindah</option></select></div>
        <div class="fld"><label for="s-tl">Tempat lahir</label><input class="t" id="s-tl" name="tempat_lahir" maxlength="100"></div>
        <div class="fld"><label for="s-tg">Tanggal lahir</label><input class="t" id="s-tg" name="tanggal_lahir" type="date"></div>
        <div class="fld"><label for="s-kl">Kelas</label><input class="t" id="s-kl" name="kelas" maxlength="30" placeholder="XII RPL 2"></div>
        <div class="fld"><label for="s-hp">No. HP</label><input class="t" id="s-hp" name="no_hp" maxlength="20"></div>
        <div class="fld full"><label for="s-jr">Jurusan</label><input class="t" id="s-jr" name="jurusan" maxlength="100"></div>
        <div class="fld full"><label for="s-al">Alamat</label><textarea class="t" id="s-al" name="alamat" style="min-height:76px"></textarea></div>
      </div>
      <div class="acts" style="margin-top:4px"><button class="btn btn-t" id="go">Simpan</button></div>
    </form>
  </div>
</dialog>

<dialog class="md" id="mi" aria-labelledby="mti">
  <form method="dialog"><button class="md-x" aria-label="Tutup"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form>
  <div class="md-b">
    <h2 id="mti">Impor data siswa dari CSV</h2>
    <p class="mut" style="margin:0 0 16px">Siapkan data di Excel, lalu simpan sebagai CSV. Kolom wajib: <b>nis</b> dan <b>nama</b>. Kolom lain: nisn, jenis_kelamin (L/P), tempat_lahir, tanggal_lahir, kelas, jurusan, alamat, no_hp, status.</p>
    <ul class="mut" style="margin:0 0 18px;padding-left:20px;font-size:14.5px">
      <li>NIS yang sudah ada akan diperbarui, bukan digandakan. Kolom yang dikosongkan tidak menghapus data lama.</li>
      <li>Tanggal ditulis 2008-05-17 atau 17/05/2008.</li>
      <li>Semua data diproses sekaligus. Kalau gagal di tengah, tidak ada yang berubah.</li>
    </ul>
    <form method="post" enctype="multipart/form-data" id="if"><?=csrf_f()?><input type="hidden" name="aksi" value="impor">
      <div class="fld"><label for="i-f">Berkas CSV (maksimal 1 MB)</label><input class="t" id="i-f" type="file" name="berkas" accept=".csv" required></div>
      <div class="acts" style="margin-top:4px"><button class="btn btn-t" id="goi">Impor sekarang</button><a class="btn btn-o" href="siswa.php?template=1">Unduh template</a></div>
    </form>
  </div>
</dialog>
<script>
const M=document.getElementById('md'),MI=document.getElementById('mi'),F=document.getElementById('sf'),K=<?=json_encode($KOL)?>;
function buka(d){F.reset();const baru=!d||!d.id;
 document.getElementById('mt').textContent=baru?'Tambah siswa':'Ubah data siswa';
 F.elements.id.value=baru?0:d.id;K.forEach(k=>{F.elements[k].value=(d&&d[k]!=null)?d[k]:''});
 if(!F.elements.status.value)F.elements.status.value='aktif';
 M.showModal();F.elements.nis.focus()}
document.getElementById('tambah').addEventListener('click',()=>buka(null));
document.getElementById('impor').addEventListener('click',()=>MI.showModal());
document.querySelectorAll('[data-s]').forEach(x=>x.addEventListener('click',()=>buka(JSON.parse(x.dataset.s))));
[M,MI].forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.close()}));
F.addEventListener('submit',()=>setTimeout(()=>{const g=document.getElementById('go');g.disabled=true;g.textContent='Menyimpan...'},0));
document.getElementById('if').addEventListener('submit',()=>setTimeout(()=>{const g=document.getElementById('goi');g.disabled=true;g.textContent='Mengimpor...'},0));
<?php if($buka)echo "buka($buka);";?>
</script>
<?php ui_foot();