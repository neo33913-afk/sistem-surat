<?php require '../config/database.php'; require '../config/ui.php'; need_any('tu'); $b=BASE;
$err=''; $ok=$_SESSION['flash']??''; unset($_SESSION['flash']); $pilih=0;
if($_SERVER['REQUEST_METHOD']=='POST'){
  $uid=trim($_POST['rfid']??''); $uid_id=(int)($_POST['user_id']??0); $pilih=$uid_id;
  $target=$uid_id?row(q("SELECT id,nama FROM users WHERE id=?",'i',$uid_id)):null;
  if(!$target)$err='Pilih pengguna terlebih dahulu.';
  elseif(($_POST['aksi']??'')==='hapus'){
    q("UPDATE users SET rfid_uid=NULL WHERE id=?",'i',$uid_id);
    $_SESSION['flash']='Kartu milik '.$target['nama'].' sudah dilepas.'; header('Location: rfid.php'); exit;
  }
  elseif($uid==='')$err='Kolom kartu masih kosong. Klik kolom itu, lalu tempelkan kartu pada reader.';
  elseif(cnt("SELECT COUNT(*) FROM users WHERE rfid_uid=? AND id<>?",'si',$uid,$uid_id))$err='Kartu ini sudah dipakai pengguna lain. Lepas kartu itu dulu atau gunakan kartu lain.';
  else{q("UPDATE users SET rfid_uid=? WHERE id=?",'si',$uid,$uid_id);
    $_SESSION['flash']='Kartu berhasil didaftarkan untuk '.$target['nama'].'.'; header('Location: rfid.php'); exit;}
}
$us=rows(q("SELECT id,nama,username,role,rfid_uid FROM users ORDER BY FIELD(role,'tu','pejabat','siswa'),nama"));
$role=['siswa'=>'Siswa','tu'=>'Tata Usaha','pejabat'=>'Kepala Sekolah'];
$sudah=count(array_filter($us,fn($x)=>$x['rfid_uid']));
ui_head('Kartu RFID','rfid');?>
<div class="top"><div><h1>Kartu RFID</h1><p class="sub"><?=$sudah?> dari <?=count($us)?> pengguna sudah punya kartu.</p></div></div>
<?php if($ok)echo "<div class='alert ok' role='status'>".e($ok)."</div>"; if($err)echo "<div class='alert' role='alert'>".e($err)."</div>";?>

<form method="post" class="card scan" id="sf" style="margin-top:0">
  <div><label class="lab" for="su">Pengguna</label>
    <select class="t" id="su" name="user_id" required><option value="">Pilih pengguna</option>
    <?php foreach($us as $u)echo "<option value='{$u['id']}'".($pilih==$u['id']?' selected':'').">".e($u['nama'])." (".e($role[$u['role']]??$u['role']).")</option>";?></select></div>
  <div><label class="lab" for="sr">Kartu</label>
    <input class="t" id="sr" name="rfid" autocomplete="off" placeholder="Klik di sini, lalu tempelkan kartu"></div>
  <button class="btn btn-y">Simpan kartu</button>
  <p class="need" style="grid-column:1/-1;margin:0">Pilih pengguna, klik kolom kartu, lalu tempelkan kartu. Reader mengirim Enter otomatis, jadi kartu langsung tersimpan.</p>
</form>

<h2>Daftar pengguna</h2>
<div class="tw"><table>
  <thead><tr><th>Pengguna</th><th>Peran</th><th>Kartu</th><th></th></tr></thead><tbody>
  <?php foreach($us as $u):?>
  <tr>
    <td class="cell"><b><?=e($u['nama'])?></b><small><?=e($u['username'])?></small></td>
    <td><?=e($role[$u['role']]??$u['role'])?></td>
    <td><?=$u['rfid_uid']?'<span class="pill p-ok">Terdaftar</span>':'<span class="pill p-nn">Belum ada</span>'?></td>
    <td><div class="row-a">
      <button type="button" class="btn btn-o btn-s" data-pilih="<?=$u['id']?>"><?=$u['rfid_uid']?'Ganti kartu':'Daftarkan'?></button>
      <?php if($u['rfid_uid']):?><form method="post" onsubmit="return confirm('Lepas kartu milik <?=e(addslashes($u['nama']))?>?')"><input type="hidden" name="user_id" value="<?=$u['id']?>"><button class="btn btn-o btn-s" name="aksi" value="hapus">Lepas</button></form><?php endif;?>
    </div></td>
  </tr>
  <?php endforeach;?>
  </tbody></table></div>
<script>
const su=document.getElementById('su'),sr=document.getElementById('sr');
document.querySelectorAll('[data-pilih]').forEach(x=>x.addEventListener('click',()=>{su.value=x.dataset.pilih;window.scrollTo({top:0,behavior:'smooth'});sr.focus({preventScroll:true})}));
su.addEventListener('change',()=>{if(su.value)sr.focus()});
</script>
<?php ui_foot();