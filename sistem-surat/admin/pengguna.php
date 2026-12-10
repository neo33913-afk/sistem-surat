<?php require '../config/database.php'; require '../config/ui.php'; need('admin'); $b=BASE; $me=(int)$_SESSION['u']['id'];
$R=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah','admin'=>'Administrator'];
$err=''; $buka='';
if($_SERVER['REQUEST_METHOD']=='POST'){
 if(!csrf_ok())$err='Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
 else{$a=$_POST['aksi']??''; $uid=(int)($_POST['id']??0);
  if($a=='simpan'){
   $nama=trim($_POST['nama']??''); $un=trim($_POST['username']??''); $rl=$_POST['role']??''; $sid=(int)($_POST['siswa_id']??0); $pw=(string)($_POST['password']??'');
   $old=$uid?row(q("SELECT id,role FROM users WHERE id=?",'i',$uid)):null;
   if($uid&&!$old)$err='Pengguna tidak ditemukan.';
   elseif($nama===''||mb_strlen($nama)>100)$err='Nama wajib diisi, maksimal 100 karakter.';
   elseif(!preg_match('/^[A-Za-z0-9._-]{3,50}$/',$un))$err='Username 3 sampai 50 karakter, hanya huruf, angka, titik, garis bawah, atau strip.';
   elseif(!isset($R[$rl]))$err='Pilih peran pengguna.';
   elseif(cnt("SELECT COUNT(*) FROM users WHERE username=? AND id<>?",'si',$un,$uid))$err='Username sudah dipakai pengguna lain.';
   elseif(!$uid&&strlen($pw)<8)$err='Kata sandi minimal 8 karakter.';
   elseif($uid&&$pw!==''&&strlen($pw)<8)$err='Kata sandi baru minimal 8 karakter. Kosongkan kolomnya kalau tidak ingin mengubah.';
   elseif($rl=='siswa'&&(!$sid||!row(q("SELECT id FROM siswa WHERE id=?",'i',$sid))))$err='Pilih data siswa untuk akun ini.';
   elseif($rl=='siswa'&&cnt("SELECT COUNT(*) FROM users WHERE siswa_id=? AND id<>?",'ii',$sid,$uid))$err='Data siswa itu sudah punya akun.';
   elseif($uid==$me&&$rl!='admin')$err='Anda tidak bisa mengubah peran akun Anda sendiri.';
   elseif($uid&&$old['role']=='admin'&&$rl!='admin'&&cnt("SELECT COUNT(*) FROM users WHERE role='admin'")<2)$err='Minimal harus ada satu administrator.';
   else{$sidv=$rl=='siswa'?$sid:null;
    if($uid){
      if($pw!=='')q("UPDATE users SET nama=?,username=?,role=?,siswa_id=?,password=? WHERE id=?",'sssisi',$nama,$un,$rl,$sidv,password_hash($pw,PASSWORD_DEFAULT),$uid);
      else q("UPDATE users SET nama=?,username=?,role=?,siswa_id=? WHERE id=?",'sssii',$nama,$un,$rl,$sidv,$uid);
      aflash('ok','Data '.$nama.' diperbarui.');
    }else{
      q("INSERT INTO users(nama,username,password,role,siswa_id) VALUES(?,?,?,?,?)",'ssssi',$nama,$un,password_hash($pw,PASSWORD_DEFAULT),$rl,$sidv);
      aflash('ok','Pengguna '.$nama.' ditambahkan.');
    }
    header('Location: pengguna.php');exit;}
   if($err)$buka=json_encode(['id'=>$uid,'nama'=>$nama,'username'=>$un,'role'=>$rl,'siswa_id'=>$sid],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE);
  }
  elseif($a=='reset'){
   $t=row(q("SELECT id,nama,username FROM users WHERE id=?",'i',$uid));
   if(!$t)$err='Pengguna tidak ditemukan.';
   else{$pw=pw_acak(); q("UPDATE users SET password=? WHERE id=?",'si',password_hash($pw,PASSWORD_DEFAULT),$uid);
     aflash('ok','Kata sandi baru untuk '.$t['nama'].' (username '.$t['username'].'): '.$pw.'. Catat sekarang, tidak akan ditampilkan lagi.');
     header('Location: pengguna.php');exit;}
  }
  elseif($a=='hapus'){
   $t=row(q("SELECT id,nama FROM users WHERE id=?",'i',$uid));
   if(!$t)$err='Pengguna tidak ditemukan.';
   elseif($uid==$me)$err='Anda tidak bisa menghapus akun Anda sendiri.';
   elseif(cnt("SELECT COUNT(*) FROM pengajuan_surat WHERE user_id=?",'i',$uid)||cnt("SELECT COUNT(*) FROM riwayat_pengajuan WHERE user_id=?",'i',$uid))
     $err='Pengguna ini punya riwayat pengajuan atau keputusan, jadi tidak bisa dihapus. Untuk menutup aksesnya, ganti kata sandi dan lepas kartunya.';
   else{q("DELETE FROM users WHERE id=?",'i',$uid);aflash('ok','Pengguna '.$t['nama'].' dihapus.');header('Location: pengguna.php');exit;}
  }
 }
}
$flt=[]; foreach(['q','role'] as $k)if(trim($_GET[$k]??'')!=='')$flt[$k]=trim($_GET[$k]);
$w=['1=1'];$t='';$a=[];
if(isset($flt['q'])){$w[]="(u.nama LIKE ? OR u.username LIKE ?)";$t.='ss';array_push($a,"%{$flt['q']}%","%{$flt['q']}%");}
if(isset($flt['role'])&&isset($R[$flt['role']])){$w[]="u.role=?";$t.='s';$a[]=$flt['role'];}
$from="FROM users u LEFT JOIN siswa s ON s.id=u.siswa_id WHERE ".implode(' AND ',$w);
$total=$t===''?cnt("SELECT COUNT(*) $from"):cnt("SELECT COUNT(*) $from",$t,...$a);
$per=15; $maks=max(1,(int)ceil($total/$per)); $hal=max(1,min((int)($_GET['h']??1),$maks));
$data=rows(q("SELECT u.id,u.nama,u.username,u.role,u.siswa_id,(u.rfid_uid IS NOT NULL) kartu,s.kelas $from ORDER BY FIELD(u.role,'admin','pejabat','tu','siswa'),u.nama LIMIT ? OFFSET ?",$t.'ii',...$a,...[$per,($hal-1)*$per]));
$sw=rows(q("SELECT s.id,s.nama,s.nis,s.kelas,(SELECT u.id FROM users u WHERE u.siswa_id=s.id LIMIT 1) uid FROM siswa s ORDER BY s.kelas,s.nama"));
function hal_url($flt,$h){return '?'.http_build_query($h>1?$flt+['h'=>$h]:$flt);}
ui_head('Pengguna','pengguna');?>
<div class="top">
  <div><h1>Pengguna</h1><p class="sub"><?=$total?> akun. Kelola siapa yang bisa masuk dan perannya.</p></div>
  <button class="btn btn-y" type="button" id="tambah"><?=ico('plus')?>Tambah pengguna</button>
</div>
<?=aflash_show()?><?php if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>

<form class="flt f3" method="get">
  <input class="t" name="q" aria-label="Cari" placeholder="Cari nama atau username" value="<?=e($flt['q']??'')?>">
  <select class="t" name="role" aria-label="Peran"><option value="">Semua peran</option>
    <?php foreach($R as $k=>$v)echo "<option value='$k'".(($flt['role']??'')===$k?' selected':'').">".e($v)."</option>";?></select>
  <div class="row-a"><button class="btn btn-y">Cari</button><?php if($flt)echo "<a class='btn btn-o' href='pengguna.php'>Reset</a>";?></div>
</form>

<div style="height:16px"></div>
<?php if(!$data):?>
  <div class="empty"><p>Tidak ada pengguna yang cocok.</p></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Pengguna</th><th>Peran</th><th>Kartu</th><th></th></tr></thead><tbody>
    <?php foreach($data as $r):?>
    <tr>
      <td class="cell"><b><?=e($r['nama'])?><?=$r['id']==$me?' <span class="mut" style="font-weight:400">(Anda)</span>':''?></b><small><?=e($r['username'])?><?=$r['kelas']?' | '.e($r['kelas']):''?></small></td>
      <td><?=e($R[$r['role']]??$r['role'])?></td>
      <td><?=$r['kartu']?'<span class="pill p-ok">Terdaftar</span>':'<span class="pill p-nn">Belum ada</span>'?></td>
      <td><div class="row-a">
        <button type="button" class="btn btn-o btn-s" data-u="<?=htmlspecialchars(json_encode(['id'=>(int)$r['id'],'nama'=>$r['nama'],'username'=>$r['username'],'role'=>$r['role'],'siswa_id'=>(int)$r['siswa_id']],JSON_UNESCAPED_UNICODE),ENT_QUOTES)?>">Ubah</button>
        <form method="post" onsubmit="return confirm('Buat kata sandi baru untuk <?=e(addslashes($r['nama']))?>? Kata sandi lama tidak berlaku lagi.')"><?=csrf_f()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-o btn-s" name="aksi" value="reset">Reset sandi</button></form>
        <?php if($r['id']!=$me):?><form method="post" onsubmit="return confirm('Hapus pengguna <?=e(addslashes($r['nama']))?>?')"><?=csrf_f()?><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-o btn-s" name="aksi" value="hapus">Hapus</button></form><?php endif;?>
      </div></td>
    </tr>
    <?php endforeach;?>
    </tbody></table></div>
  <?php if($maks>1):?>
  <div class="pg"><span>Halaman <?=$hal?> dari <?=$maks?></span><div>
    <?php if($hal>1)echo "<a href='".e(hal_url($flt,$hal-1))."' aria-label='Sebelumnya'>&lsaquo;</a>";
    for($i=1;$i<=$maks;$i++)echo $i==$hal?"<span class='cur' aria-current='page'>$i</span>":"<a href='".e(hal_url($flt,$i))."'>$i</a>";
    if($hal<$maks)echo "<a href='".e(hal_url($flt,$hal+1))."' aria-label='Berikutnya'>&rsaquo;</a>";?>
  </div></div>
  <?php endif;?>
<?php endif;?>

<dialog class="md" id="md" aria-labelledby="mt">
  <form method="dialog"><button class="md-x" aria-label="Tutup"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form>
  <div class="md-b">
    <h2 id="mt">Tambah pengguna</h2>
    <form method="post" id="uf" autocomplete="off"><?=csrf_f()?><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="0">
      <div class="fld"><label for="f-nama">Nama lengkap</label><input class="t" id="f-nama" name="nama" required maxlength="100"></div>
      <div class="g2">
        <div class="fld"><label for="f-un">Username</label><input class="t" id="f-un" name="username" required maxlength="50" autocapitalize="off"></div>
        <div class="fld"><label for="f-role">Peran</label><select class="t" id="f-role" name="role" required><option value="">Pilih peran</option>
          <?php foreach($R as $k=>$v)echo "<option value='$k'>".e($v)."</option>";?></select></div>
      </div>
      <div class="fld" id="sbox" hidden><label for="f-sid">Data siswa</label><select class="t" id="f-sid" name="siswa_id"><option value="0">Pilih siswa</option>
        <?php foreach($sw as $s)echo "<option value='{$s['id']}' data-u='".(int)$s['uid']."' data-n='".e($s['nama'].' ('.$s['nis'].($s['kelas']?', '.$s['kelas']:'').')')."'>".e($s['nama'].' ('.$s['nis'].($s['kelas']?', '.$s['kelas']:'').')')."</option>";?></select>
        <p class="need">Siswa yang sudah punya akun tidak bisa dipilih lagi.</p></div>
      <div class="fld"><label for="f-pw">Kata sandi</label><input class="t" id="f-pw" name="password" type="password" minlength="8" autocomplete="new-password"><p class="need" id="pwn">Minimal 8 karakter.</p></div>
      <div class="acts" style="margin-top:8px"><button class="btn btn-t" id="go">Simpan</button></div>
    </form>
  </div>
</dialog>
<script>
const M=document.getElementById('md'),F=document.getElementById('uf'),el=n=>F.elements[n],so=document.getElementById('f-sid');
function tampil(){const s=el('role').value==='siswa';document.getElementById('sbox').hidden=!s;so.required=s}
function buka(d){F.reset();const baru=!d||!d.id;
 document.getElementById('mt').textContent=baru?'Tambah pengguna':'Ubah pengguna';
 el('id').value=baru?0:d.id;el('nama').value=d?d.nama:'';el('username').value=d?d.username:'';el('role').value=d?d.role:'';
 [...so.options].forEach(o=>{const u=+o.dataset.u||0;const pakai=u&&u!==(+d?.id||0);if(o.value!=='0'){o.disabled=!!pakai;o.textContent=o.dataset.n+(pakai?' - sudah punya akun':'')}});
 so.value=d&&d.siswa_id?String(d.siswa_id):'0';
 el('password').required=baru;document.getElementById('pwn').textContent=baru?'Minimal 8 karakter.':'Kosongkan kalau tidak ingin mengubah. Minimal 8 karakter kalau diisi.';
 tampil();M.showModal();el('nama').focus()}
document.getElementById('tambah').addEventListener('click',()=>buka(null));
document.querySelectorAll('[data-u]').forEach(x=>{if(x.tagName==='BUTTON')x.addEventListener('click',()=>buka(JSON.parse(x.dataset.u)))});
el('role').addEventListener('change',tampil);
M.addEventListener('click',e=>{if(e.target===M)M.close()});
F.addEventListener('submit',()=>setTimeout(()=>{const g=document.getElementById('go');g.disabled=true;g.textContent='Menyimpan...'},0));
<?php if($buka)echo "buka($buka);";?>
</script>
<?php ui_foot();