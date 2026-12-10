<?php require '../config/database.php'; require '../config/ui.php'; need_any('tu'); $b=BASE;
$flt=[]; foreach(['q','jenis','tahun','status'] as $k)if(trim($_GET[$k]??'')!=='')$flt[$k]=trim($_GET[$k]);
$w=['1=1'];$t='';$a=[];
if(isset($flt['q'])){$w[]="(u.nama LIKE ? OR p.kode_registrasi LIKE ? OR n.nomor_lengkap LIKE ?)";$t.='sss';$s=$flt['q'];array_push($a,"%$s%","%$s%","%$s%");}
if(isset($flt['jenis'])){
  if($flt['jenis']==='__lain'){$std=array_values(array_diff($JENIS,['Lainnya']));$w[]='p.jenis_surat NOT IN ('.implode(',',array_fill(0,count($std),'?')).')';$t.=str_repeat('s',count($std));array_push($a,...$std);}
  else{$w[]="p.jenis_surat=?";$t.='s';$a[]=$flt['jenis'];}}
if(isset($flt['tahun'])){$w[]="YEAR(p.tanggal_pengajuan)=?";$t.='i';$a[]=(int)$flt['tahun'];}
if(isset($flt['status'])){$w[]="p.status=?";$t.='s';$a[]=$flt['status'];}
$W=implode(' AND ',$w);
$from="FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE $W";
$total=$t===''?cnt("SELECT COUNT(*) $from"):cnt("SELECT COUNT(*) $from",$t,...$a);
$per=15; $maks=max(1,(int)ceil($total/$per)); $hal=max(1,min((int)($_GET['h']??1),$maks));
$data=rows(q("SELECT p.id,p.kode_registrasi,p.jenis_surat,p.status,p.tanggal_pengajuan,u.nama,s.kelas,n.nomor_lengkap $from ORDER BY p.tanggal_pengajuan DESC,p.id DESC LIMIT ? OFFSET ?",$t.'ii',...$a,...[$per,($hal-1)*$per]));
$tahun=array_column(rows(q("SELECT DISTINCT YEAR(tanggal_pengajuan) y FROM pengajuan_surat ORDER BY y DESC")),'y');
$stat=['Menunggu Verifikasi','Perlu Perbaikan','Menunggu Persetujuan','Disetujui','Ditolak'];
function hal_url($flt,$h){return '?'.http_build_query($h>1?$flt+['h'=>$h]:$flt);}
$sel=fn($k,$v)=>(($flt[$k]??'')===(string)$v)?' selected':'';
ui_head('Riwayat dan laporan','laporan');?>
<div class="top">
  <div><h1>Riwayat dan laporan</h1><p class="sub">Cari pengajuan, lalu cetak laporan sesuai filter yang aktif.</p></div>
  <a class="btn btn-t" target="_blank" href="<?=$b?>/tu/laporan-cetak.php?<?=e(http_build_query($flt))?>"><?=ico('file')?>Cetak laporan</a>
</div>

<form class="flt" method="get">
  <input class="t" name="q" aria-label="Cari" placeholder="Nama, no. registrasi, atau no. surat" value="<?=e($flt['q']??'')?>">
  <select class="t" name="jenis" aria-label="Jenis surat"><option value="">Semua jenis</option>
    <?php foreach($JENIS as $j)if($j!=='Lainnya')echo "<option value='".e($j)."'".$sel('jenis',$j).">".e($j)."</option>";?>
    <option value="__lain"<?=$sel('jenis','__lain')?>>Lainnya (nama buatan siswa)</option></select>
  <select class="t" name="tahun" aria-label="Tahun"><option value="">Semua tahun</option>
    <?php foreach($tahun as $y)echo "<option value='$y'".$sel('tahun',$y).">$y</option>";?></select>
  <select class="t" name="status" aria-label="Status"><option value="">Semua status</option>
    <?php foreach($stat as $x)echo "<option value='".e($x)."'".$sel('status',$x).">".e($x)."</option>";?></select>
  <div class="row-a"><button class="btn btn-y">Cari</button><?php if($flt)echo "<a class='btn btn-o' href='daftar-pengajuan.php'>Reset</a>";?></div>
</form>

<p class="mut" style="margin:14px 0"><?=$total?> pengajuan ditemukan</p>
<?php if(!$data):?>
  <div class="empty"><p>Tidak ada pengajuan yang cocok dengan filter ini.</p><a class="btn btn-o" href="daftar-pengajuan.php">Hapus filter</a></div>
<?php else:?>
  <div class="tw"><table>
    <thead><tr><th>Siswa</th><th>Surat</th><th>Diajukan</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach($data as $r):?>
    <tr>
      <td class="cell"><b><?=e($r['nama'])?></b><small><?=e($r['kelas']?:'-')?></small></td>
      <td class="cell"><b><?=e($r['jenis_surat'])?></b><small><?=e($r['kode_registrasi'])?><?=$r['nomor_lengkap']?' | No. '.e($r['nomor_lengkap']):''?></small></td>
      <td><?=tgl_id($r['tanggal_pengajuan'])?></td>
      <td><?=pill($r['status'])?></td>
      <td><div class="row-a"><a class="btn <?=$r['status']=='Menunggu Verifikasi'?'btn-y':'btn-o'?> btn-s" href="<?=$b?>/tu/verifikasi.php?id=<?=$r['id']?>"><?=$r['status']=='Menunggu Verifikasi'?'Periksa':'Lihat'?></a></div></td>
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
<?php ui_foot();