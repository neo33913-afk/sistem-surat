<?php
session_start();
define('BASE','/sistem-surat'); // sesuaikan dengan nama folder di htdocs
$db=new mysqli('localhost','root','','db_surat_sekolah'); $db->set_charset('utf8mb4');
$JENIS=['Surat Keterangan Kelakuan Baik','Surat Izin Kegiatan','Surat Pengantar Magang/PKL','Surat Keterangan Aktif Siswa'];
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function need($role){if(empty($_SESSION['u'])||$_SESSION['u']['role']!==$role){http_response_code(403);exit('Akses ditolak. <a href="'.BASE.'/login.php">Login</a>');}}
function q($sql,$t='',...$p){global $db;$st=$db->prepare($sql);if($t)$st->bind_param($t,...$p);$st->execute();return $st;}
function rows($st){return $st->get_result()->fetch_all(MYSQLI_ASSOC);}
function row($st){return $st->get_result()->fetch_assoc();}
function cnt($sql,$t='',...$p){return (int)array_values(row(q($sql,$t,...$p)))[0];}
function logr($id,$from,$to,$note){q("INSERT INTO riwayat_pengajuan(pengajuan_id,user_id,status_sebelumnya,status_baru,catatan,waktu) VALUES(?,?,?,?,?,NOW())",'iisss',$id,$_SESSION['u']['id'],$from,$to,$note);}
function badge($s){$c=['Menunggu Verifikasi'=>'warning','Perlu Perbaikan'=>'info','Ditolak'=>'danger','Menunggu Persetujuan'=>'primary','Disetujui'=>'success'][$s]??'secondary';return "<span class='badge text-bg-$c'>".e($s)."</span>";}
function head($t){$u=$_SESSION['u']??null;$b=BASE;
echo "<!doctype html><html lang=id><head><meta charset=utf-8><meta name=viewport content='width=device-width,initial-scale=1'><title>".e($t)." - Surat Sekolah</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel=stylesheet></head><body class='bg-light'>";
if($u){$m=['siswa'=>"<a class='nav-link' href='$b/siswa/pengajuan.php'>Ajukan Surat</a><a class='nav-link' href='$b/siswa/riwayat.php'>Riwayat</a>",'tu'=>"<a class='nav-link' href='$b/tu/daftar-pengajuan.php'>Riwayat &amp; Laporan</a><a class='nav-link' href='$b/tu/rfid.php'>Kartu RFID</a>",'pejabat'=>''][$u['role']];
echo "<nav class='navbar navbar-expand navbar-dark bg-primary mb-4'><div class=container><a class=navbar-brand href='$b/{$u['role']}/dashboard.php'>📨 Surat Sekolah</a><div class='navbar-nav me-auto'>$m</div><span class=text-white>".e($u['nama'])." <a class='btn btn-sm btn-light ms-2' href='$b/logout.php'>Keluar</a></span></div></nav>";}
echo "<div class=container>";}
function foot(){echo "</div></body></html>";}
function card($l,$n,$c='primary'){echo "<div class='col-6 col-md-3'><div class='card border-0 shadow-sm'><div class='card-body'><div class='text-muted small'>".e($l)."</div><div class='display-6 text-$c'>$n</div></div></div></div>";}
function lst($w='1=1',$t='',$a=[]){return rows(q("SELECT p.*,u.nama,n.nomor_lengkap FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE $w ORDER BY p.id DESC",$t,...$a));}
function tbl($r,$href){echo "<div class='card shadow-sm border-0'><div class='table-responsive'><table class='table table-hover mb-0'><thead><tr><th>Registrasi</th><th>Nama</th><th>Jenis</th><th>Tanggal</th><th>No. Surat</th><th>Status</th><th></th></tr></thead><tbody>";
foreach($r as $x)echo "<tr><td>".e($x['kode_registrasi'])."</td><td>".e($x['nama'])."</td><td>".e($x['jenis_surat'])."</td><td>".e(substr($x['tanggal_pengajuan'],0,10))."</td><td>".e($x['nomor_lengkap']??'-')."</td><td>".badge($x['status'])."</td><td><a class='btn btn-sm btn-outline-primary' href='".e($href.$x['id'])."'>Detail</a></td></tr>";
if(!$r)echo "<tr><td colspan=7 class='text-center text-muted py-4'>Belum ada data</td></tr>";echo "</tbody></table></div></div>";}
// Ambil pengajuan + cek hak akses (siswa hanya miliknya sendiri)
function get_p($id){$p=row(q("SELECT p.*,u.nama,s.nis,s.kelas,s.jurusan,n.nomor_lengkap FROM pengajuan_surat p JOIN users u ON u.id=p.user_id LEFT JOIN siswa s ON s.id=u.siswa_id LEFT JOIN nomor_surat n ON n.pengajuan_id=p.id WHERE p.id=?",'i',$id));
if(!$p||empty($_SESSION['u'])||($_SESSION['u']['role']=='siswa'&&$p['user_id']!=$_SESSION['u']['id'])){http_response_code(403);exit('Akses ditolak');}return $p;}
function show_p($p){echo "<div class='card shadow-sm border-0 mb-3'><div class=card-body><div class='d-flex justify-content-between'><h5>".e($p['kode_registrasi'])."</h5>".badge($p['status'])."</div><dl class='row mb-0'>";
foreach(['Nama'=>$p['nama'],'NIS'=>$p['nis'],'Kelas'=>$p['kelas'],'Jenis Surat'=>$p['jenis_surat'],'Keperluan'=>$p['keperluan'],'Tanggal'=>$p['tanggal_pengajuan'],'Nomor Surat'=>$p['nomor_lengkap']??'-','Catatan TU'=>$p['catatan_tu']??'-','Catatan Pejabat'=>$p['catatan_pejabat']??'-'] as $k=>$v)echo "<dt class='col-sm-3'>$k</dt><dd class='col-sm-9'>".e($v)."</dd>";
echo "<dt class='col-sm-3'>Lampiran</dt><dd class='col-sm-9'>".($p['lampiran']?"<a target=_blank href='".BASE."/file.php?id={$p['id']}'>Lihat berkas</a>":'-')."</dd></dl>";
if($p['status']=='Disetujui')echo "<a class='btn btn-success mt-2' target=_blank href='".BASE."/surat/cetak.php?id={$p['id']}'>Preview / Cetak / PDF Surat</a>";
echo "</div></div><div class='card shadow-sm border-0 mb-3'><div class=card-body><h6>Riwayat Status</h6><table class='table table-sm mb-0'>";
foreach(rows(q("SELECT r.*,u.nama FROM riwayat_pengajuan r JOIN users u ON u.id=r.user_id WHERE pengajuan_id=? ORDER BY r.id",'i',$p['id'])) as $r)echo "<tr><td>".e($r['waktu'])."</td><td>".e($r['nama'])."</td><td>".e($r['status_sebelumnya'])." → ".e($r['status_baru'])."</td><td>".e($r['catatan'])."</td></tr>";
echo "</table></div></div>";}
