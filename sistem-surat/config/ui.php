<?php
// Tata letak bersama (gaya baru). Dipakai: require 'config/ui.php' setelah config/database.php
function tgl_id($d){static $b=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];$t=strtotime($d);return date('j',$t).' '.$b[(int)date('n',$t)].' '.date('Y',$t);}
function ico($n){$p=[
 'home'=>'<path d="M3 11l9-8 9 8M5 10v10h14V10"/>','plus'=>'<path d="M12 5v14M5 12h14"/>',
 'list'=>'<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>','card'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>',
 'out'=>'<path d="M15 17l5-5-5-5M20 12H9M9 4H5v16h4"/>','file'=>'<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5"/>',
 'users'=>'<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.7a3.5 3.5 0 0 1 0 6.6M18 14.4c2 .7 3.5 2.6 3.5 5.6"/>',
 'book'=>'<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5zM4 19.5V21h16M8 7h8"/>',
 'check'=>'<path d="M5 12l5 5 9-10"/>'];
 return "<svg viewBox='0 0 24 24' aria-hidden='true'>".$p[$n]."</svg>";}
function pill($s){$c=['Menunggu Verifikasi'=>'mv','Perlu Perbaikan'=>'pb','Menunggu Persetujuan'=>'mp','Disetujui'=>'ok','Ditolak'=>'no'][$s]??'mv';return "<span class='pill p-$c'>".e($s)."</span>";}
function ui_head($title,$active=''){
 $u=$_SESSION['u'];$b=BASE;
 // admin membuka halaman TU atau pejabat: tandai menu yang sesuai
 if($u['role']=='admin'&&$active=='dashboard'){$dd=basename(dirname($_SERVER['SCRIPT_NAME']));if(in_array($dd,['tu','pejabat']))$active=$dd;}
 $menu=['siswa'=>['dashboard'=>['Beranda','/siswa/dashboard.php','home'],'ajukan'=>['Ajukan surat','/siswa/pengajuan.php','plus'],'riwayat'=>['Riwayat','/siswa/riwayat.php','list']],
        'tu'=>['dashboard'=>['Beranda','/tu/dashboard.php','home'],'laporan'=>['Riwayat dan laporan','/tu/daftar-pengajuan.php','list'],'rfid'=>['Kartu RFID','/tu/rfid.php','card']],
        'pejabat'=>['dashboard'=>['Beranda','/pejabat/dashboard.php','home']],
        'admin'=>['dashboard'=>['Beranda','/admin/dashboard.php','home'],'pengguna'=>['Pengguna','/admin/pengguna.php','users'],'siswa'=>['Data siswa','/admin/siswa.php','book'],
                  'tu'=>['Antrean TU','/tu/dashboard.php','list'],'pejabat'=>['Persetujuan','/pejabat/dashboard.php','check'],'laporan'=>['Riwayat dan laporan','/tu/daftar-pengajuan.php','file'],'rfid'=>['Kartu RFID','/tu/rfid.php','card']]][$u['role']];
 $sub=['tu'=>'Staf Tata Usaha','pejabat'=>'Kepala Sekolah','admin'=>'Administrator'][$u['role']]??'';
 if($u['role']=='siswa'){$s=row(q("SELECT nis,kelas FROM siswa WHERE id=?",'i',(int)$u['siswa_id']));$sub=$s?'Kelas '.$s['kelas'].' | NIS '.$s['nis']:'Siswa';}
 $logo=is_file(__DIR__.'/../assets/img/logo.png')?"<img src='$b/assets/img/logo.png' alt=''>":'';
 echo "<!doctype html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>".e($title)." - Surat Sekolah</title>
<link rel='preconnect' href='https://fonts.googleapis.com'><link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
<link href='https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Instrument+Sans:wght@400;500;600&display=swap' rel='stylesheet'>
<link rel='stylesheet' href='$b/assets/css/app.css'></head><body>
<aside class='nav'><a class='brand' href='$b/{$u['role']}/dashboard.php'>$logo<span><b>Surat Sekolah</b><small>SMK PGRI 2 Ponorogo</small></span></a>";
 foreach($menu as $k=>$m)echo "<a class='i".($k==$active?' on':'')."' href='$b{$m[1]}'>".ico($m[2])."<span>".e($m[0])."</span></a>";
 echo "<div class='me'><b>".e($u['nama'])."</b><span>".e($sub)."</span><br><a href='$b/logout.php'>".ico('out')."Keluar</a></div></aside><main class='content'>";}
// admin boleh masuk ke halaman peran lain; peran lain tetap lewat need() asli
function need_any($peran){if(($_SESSION['u']['role']??'')==='admin')return;need($peran);}
// ---- pembantu halaman admin ----
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16));return $_SESSION['csrf'];}
function csrf_f(){return "<input type='hidden' name='_t' value='".csrf()."'>";}
function csrf_ok(){return isset($_POST['_t'],$_SESSION['csrf'])&&hash_equals($_SESSION['csrf'],(string)$_POST['_t']);}
function aflash($t,$m){$_SESSION['aflash']=[$t,$m];}
function aflash_show(){if(empty($_SESSION['aflash']))return '';[$t,$m]=$_SESSION['aflash'];unset($_SESSION['aflash']);return "<div class='alert".($t=='ok'?' ok':'')."' role='".($t=='ok'?'status':'alert')."'>".e($m)."</div>";}
function pw_acak($n=8){$c='abcdefghjkmnpqrstuvwxyz23456789';$o='';for($i=0;$i<$n;$i++)$o.=$c[random_int(0,strlen($c)-1)];return $o;}
function ui_foot(){echo "</main></body></html>";}