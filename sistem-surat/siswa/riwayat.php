<?php require '../config/database.php'; require '../config/ui.php'; need('siswa');
$uid=(int)$_SESSION['u']['id']; $b=BASE;

$F=['semua'=>['Semua',[]],
    'proses'=>['Sedang diproses',['Menunggu Verifikasi','Perlu Perbaikan','Menunggu Persetujuan']],
    'perbaikan'=>['Perlu perbaikan',['Perlu Perbaikan']],
    'ok'=>['Disetujui',['Disetujui']],
    'no'=>['Ditolak',['Ditolak']]];
$f=$_GET['f']??'semua'; if(!isset($F[$f]))$f='semua';

$per=[];
foreach(rows(q("SELECT status,COUNT(*) c FROM pengajuan_surat WHERE user_id=? GROUP BY status",'i',$uid)) as $r)$per[$r['status']]=(int)$r['c'];
function jml($st,$per){return $st?array_sum(array_map(fn($s)=>$per[$s]??0,$st)):array_sum($per);}

$st=$F[$f][1];
$in=$st?' AND p.status IN ('.implode(',',array_fill(0,count($st),'?')).')':'';
$total=jml($st,$per); $n=10; $maks=max(1,(int)ceil($total/$n));
$hal=max(1,min((int)($_GET['h']??1),$maks));
$data=rows(q("SELECT p.id,p.kode_registrasi,p.jenis_surat,p.status,p.tanggal_pengajuan,n.nomor_lengkap
  FROM pengajuan_surat p LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id
  WHERE p.user_id=?$in ORDER BY p.tanggal_pengajuan DESC,p.id DESC LIMIT ? OFFSET ?",
  'i'.str_repeat('s',count($st)).'ii',$uid,...$st,...[$n,($hal-1)*$n]));

function url_r($f,$h){return '?f='.$f.($h>1?'&h='.$h:'');}
ui_head('Riwayat pengajuan','riwayat');?>
<div class="top">
  <div><h1>Riwayat pengajuan</h1><p class="sub">Semua surat yang pernah Anda ajukan, beserta statusnya.</p></div>
  <a class="btn btn-y" href="<?=$b?>/siswa/pengajuan.php"><?=ico('plus')?>Ajukan surat</a>
</div>

<div class="chips">
<?php foreach($F as $k=>$v)echo "<a class='chip".($k==$f?' on':'')."' href='".url_r($k,1)."'>".e($v[0])." <em>".jml($v[1],$per)."</em></a>";?>
</div>

<?php if(!$data):?>
  <div class="empty">
    <p><?=$total==0&&$f=='semua'?'Anda belum pernah mengajukan surat.':'Tidak ada pengajuan dengan status ini.'?></p>
    <a class="btn btn-y" href="<?=$b?>/siswa/pengajuan.php"><?=ico('plus')?>Ajukan surat pertama</a>
  </div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Surat</th><th>Diajukan</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach($data as $r):?>
      <tr>
        <td class="cell"><b><?=e($r['jenis_surat'])?></b><small><?=e($r['kode_registrasi'])?><?=$r['nomor_lengkap']?' | No. '.e($r['nomor_lengkap']):''?></small></td>
        <td><?=tgl_id($r['tanggal_pengajuan'])?></td>
        <td><?=pill($r['status'])?></td>
        <td><div class="row-a">
          <?php if($r['status']=='Perlu Perbaikan')echo "<a class='btn btn-y btn-s' href='$b/siswa/pengajuan.php?id={$r['id']}'>Perbaiki</a>";
                if($r['status']=='Disetujui')echo "<a class='btn btn-t btn-s' href='$b/surat/cetak.php?id={$r['id']}' target='_blank'>Buka surat</a>";?>
          <a class="btn btn-o btn-s" data-d href="<?=$b?>/siswa/detail.php?id=<?=$r['id']?>">Detail</a>
        </div></td>
      </tr>
    <?php endforeach;?>
    </tbody></table></div>

  <?php if($maks>1):?>
  <div class="pg">
    <span>Halaman <?=$hal?> dari <?=$maks?> (<?=$total?> pengajuan)</span>
    <div>
      <?php if($hal>1)echo "<a href='".url_r($f,$hal-1)."' aria-label='Sebelumnya'>&lsaquo;</a>";
      for($i=1;$i<=$maks;$i++)echo $i==$hal?"<span class='cur' aria-current='page'>$i</span>":"<a href='".url_r($f,$i)."'>$i</a>";
      if($hal<$maks)echo "<a href='".url_r($f,$hal+1)."' aria-label='Berikutnya'>&rsaquo;</a>";?>
    </div>
  </div>
  <?php endif;?>
<?php endif;?>
<dialog class="md" id="md" aria-label="Detail pengajuan">
  <form method="dialog"><button class="md-x" aria-label="Tutup"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form>
  <div class="md-b" id="mb"></div>
</dialog>
<script>
(function(){
  var d=document.getElementById('md'),b=document.getElementById('mb');
  if(!d.showModal)return; // browser lama: tautan tetap membuka halaman penuh
  document.addEventListener('click',function(e){
    var a=e.target.closest('a[data-d]');
    if(!a||e.ctrlKey||e.metaKey||e.shiftKey||e.button)return;
    e.preventDefault();
    b.innerHTML='<p class="mut">Memuat detail...</p>';
    d.showModal();
    fetch(a.href+'&modal=1',{credentials:'same-origin'})
      .then(function(r){return r.text()})
      .then(function(t){
        if(/^\s*<!doctype/i.test(t)){location.href=a.href;return;} // sesi habis
        b.innerHTML=t; b.scrollTop=0;
      })
      .catch(function(){b.innerHTML='<div class="alert">Detail gagal dimuat. Periksa koneksi lalu coba lagi, atau <a href="'+a.href+'">buka halaman penuh</a>.</div>'});
  });
  d.addEventListener('click',function(e){if(e.target===d)d.close()}); // klik area gelap menutup
})();
</script>
<?php ui_foot();