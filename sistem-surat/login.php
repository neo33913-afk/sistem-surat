<?php require 'config/database.php';
if(isset($_SESSION['u'])){header('Location: '.BASE.'/'.$_SESSION['u']['role'].'/dashboard.php');exit;}
$err='';$page=1;
function masuk($u){
  session_regenerate_id(true);
  $_SESSION['u']=['id'=>$u['id'],'nama'=>$u['nama'],'role'=>$u['role'],'siswa_id'=>$u['siswa_id']];
  header('Location: '.BASE.'/'.$u['role'].'/dashboard.php'); exit;
}
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(isset($_POST['rfid'])){
    $u=row(q("SELECT * FROM users WHERE rfid_uid=?",'s',trim($_POST['rfid'])));
    if($u) masuk($u);
    $err='Kartu belum terdaftar. Minta TU mendaftarkannya, atau masuk dengan username.';$page=1;
  }else{
    $u=row(q("SELECT * FROM users WHERE username=?",'s',trim($_POST['username']??'')));
    if($u&&password_verify($_POST['password']??'',$u['password'])) masuk($u);
    $err='Username atau password tidak cocok. Periksa lagi lalu coba masuk.';$page=2;
  }
}
$logo=is_file(__DIR__.'/assets/img/logo.png')?BASE.'/assets/img/logo.png':'';
?><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Surat Sekolah</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--teal:#0b3b49;--teal-d:#072a35;--mist:#edf2f3;--pencil:#f5c33b;--ink:#12272e;--mut:#566d75;--red:#b3321f;--green:#5be08f;--line:#cfdadd;--r:12px;
--disp:'Bricolage Grotesque','Trebuchet MS',system-ui,sans-serif;--body:'Instrument Sans',system-ui,sans-serif}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:grid;grid-template-columns:minmax(340px,1.05fr) 1fr;font:16px/1.55 var(--body);color:var(--ink);background:#fbfcfc}
/* sisi kiri: kertas kotak-kotak buku tulis + animasi tap kartu */
.side{position:relative;overflow:hidden;background:var(--teal);color:#e4eef0;padding:40px 48px;display:flex;flex-direction:column;
background-image:linear-gradient(rgba(255,255,255,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.055) 1px,transparent 1px);background-size:28px 28px}
.brand{display:flex;align-items:center;gap:12px;font-weight:600}
.brand img{width:44px;height:44px;object-fit:contain}
.side h2{font:700 clamp(30px,3.6vw,46px)/1.08 var(--disp);letter-spacing:-.02em;margin:36px 0 12px;max-width:12ch;color:#fff}
.side p{margin:0;max-width:34ch;color:#b9cfd4}
.stage{position:relative;width:min(380px,86%);aspect-ratio:1;margin:auto}
.reader{position:absolute;left:50%;bottom:8%;width:64%;height:30%;transform:translateX(-50%);background:var(--teal-d);border-radius:22px;box-shadow:inset 0 0 0 2px rgba(255,255,255,.09),0 26px 40px -14px rgba(0,0,0,.55)}
.reader::after{content:"";position:absolute;left:14%;right:14%;bottom:22%;height:3px;border-radius:3px;background:rgba(255,255,255,.12)}
.led{position:absolute;right:18px;top:16px;width:10px;height:10px;border-radius:50%;background:#2a5463;animation:led 4s infinite}
.ring{position:absolute;left:50%;top:62%;width:34%;aspect-ratio:1;border:2px solid var(--pencil);border-radius:50%;transform:translate(-50%,-50%) scale(.3);opacity:0;animation:ring 4s infinite}
.ring.b{animation-delay:.25s}
.card{position:absolute;left:50%;top:6%;width:54%;aspect-ratio:1.6;background:var(--pencil);border-radius:14px;transform:translate(-50%,0) rotate(-6deg);animation:tap 4s ease-in-out infinite;box-shadow:0 14px 26px -10px rgba(0,0,0,.45)}
.card i{position:absolute;left:12%;top:20%;width:17%;aspect-ratio:1.25;border-radius:5px;background:linear-gradient(135deg,#c99a1b,#f7de8d 50%,#c99a1b)}
.card b{position:absolute;left:12%;bottom:16%;width:52%;height:7px;border-radius:4px;background:rgba(11,59,73,.75)}
.card b+b{bottom:28%;width:34%;background:rgba(11,59,73,.35)}
@keyframes tap{0%,12%{transform:translate(-50%,0) rotate(-6deg)}38%,62%{transform:translate(-50%,112%) rotate(0)}88%,100%{transform:translate(-50%,0) rotate(-6deg)}}
@keyframes ring{0%,38%{opacity:0;transform:translate(-50%,-50%) scale(.3)}42%{opacity:.9}78%,100%{opacity:0;transform:translate(-50%,-50%) scale(1.9)}}
@keyframes led{0%,38%,66%,100%{background:#2a5463;box-shadow:none}42%,62%{background:var(--green);box-shadow:0 0 14px var(--green)}}
.stage.reading .card{animation:none;transform:translate(-50%,112%) rotate(0)}
.stage.reading .led{animation:none;background:var(--green);box-shadow:0 0 14px var(--green)}
.stage.reading .ring{animation:ring2 .9s infinite}.stage.reading .ring.b{animation-delay:.3s}
@keyframes ring2{0%{opacity:.9;transform:translate(-50%,-50%) scale(.3)}100%{opacity:0;transform:translate(-50%,-50%) scale(1.9)}}
.note{font-size:14px;color:#a5bfc5}
/* sisi kanan */
.main{display:grid;place-items:center;padding:40px 24px}
.panel{width:min(420px,100%)}
.pager{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:28px}
.seg{position:relative;display:grid;grid-template-columns:1fr 1fr;background:var(--mist);border-radius:var(--r);padding:4px;flex:1}
.seg .thumb{position:absolute;top:4px;bottom:4px;left:4px;width:calc(50% - 4px);background:#fff;border-radius:9px;box-shadow:0 1px 3px rgba(7,42,53,.18);transition:transform .45s cubic-bezier(.7,0,.2,1)}
.seg button{position:relative;z-index:1;border:0;background:none;font:500 14px var(--body);color:var(--mut);padding:9px 8px;cursor:pointer;border-radius:9px;transition:color .3s}
.seg button[aria-selected=true]{color:var(--ink)}
#cnt{font-size:13px;color:var(--mut);white-space:nowrap}
.view{overflow:hidden;margin:-6px;padding:6px}
.track{display:flex;width:200%;transition:transform .55s cubic-bezier(.7,0,.2,1)}
.slide{width:50%;padding:0 6px}
h1{font:700 30px/1.15 var(--disp);letter-spacing:-.015em;margin:0 0 8px}
.lead{margin:0 0 24px;color:var(--mut)}
.msg{border-left:4px solid var(--red);background:#fbeceA;color:#6e1d10;padding:10px 14px;border-radius:0 8px 8px 0;margin:0 0 20px;font-size:14.5px}
.msg.shake{animation:shake .45s}
@keyframes shake{20%,60%{transform:translateX(-6px)}40%,80%{transform:translateX(6px)}}
.wait{display:flex;align-items:center;gap:10px;padding:14px 16px;border:1.5px dashed var(--line);border-radius:var(--r);color:var(--mut);font-size:15px;margin-bottom:22px}
.wait .dot{width:10px;height:10px;border-radius:50%;background:var(--pencil);animation:pulse 1.6s infinite}
.wait.ok{border-style:solid;border-color:var(--green);color:var(--ink)}.wait.ok .dot{background:var(--green);animation:none}
@keyframes pulse{50%{transform:scale(.55);opacity:.5}}
#rfid{position:absolute;opacity:0;pointer-events:none;width:1px;height:1px}
label{display:block;font-size:14px;font-weight:600;margin:0 0 6px}
.fld{position:relative;margin-bottom:18px}
input.t{width:100%;font:inherit;padding:12px 14px;border:1.5px solid var(--line);border-radius:var(--r);background:#fff;color:var(--ink);transition:border-color .2s,box-shadow .2s}
input.t:focus{outline:0;border-color:var(--teal);box-shadow:0 0 0 4px rgba(245,195,59,.45)}
.eye{position:absolute;right:8px;bottom:7px;border:0;background:none;color:var(--teal);font:600 13px var(--body);padding:6px 8px;cursor:pointer;border-radius:8px}
.btn{position:relative;overflow:hidden;width:100%;border:0;border-radius:var(--r);background:var(--teal);color:#fff;font:600 16px var(--body);padding:14px;cursor:pointer;isolation:isolate;transition:color .3s}
.btn::before{content:"";position:absolute;inset:0;background:var(--pencil);transform:translateX(-101%);transition:transform .4s cubic-bezier(.7,0,.2,1);z-index:-1}
.btn:hover,.btn:focus-visible{color:var(--teal-d)}.btn:hover::before,.btn:focus-visible::before{transform:none}
.btn:active{transform:translateY(1px)}
.alt{display:inline-block;margin-top:18px;border:0;background:none;color:var(--teal);font:600 15px var(--body);text-decoration:underline;text-underline-offset:4px;cursor:pointer;padding:4px 0}
:focus-visible{outline:3px solid var(--pencil);outline-offset:2px}
@media(max-width:860px){body{grid-template-columns:1fr}.side{padding:24px}.side h2{margin:20px 0 8px;font-size:28px}.stage{width:210px;margin:20px auto 8px}.note{display:none}.main{padding:28px 18px 40px}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.card{transform:translate(-50%,60%)}}
</style></head><body>
<aside class="side">
  <div class="brand"><?php if($logo)echo "<img src='".e($logo)."' alt=''>";?>SMK PGRI 2 Ponorogo</div>
  <h2>Tempelkan kartu, langsung masuk.</h2>
  <p>Ajukan surat, pantau statusnya, dan unduh hasilnya tanpa antre di ruang Tata Usaha.</p>
  <div class="stage" id="stage" aria-hidden="true"><div class="reader"><span class="led"></span></div><span class="ring"></span><span class="ring b"></span><div class="card"><i></i><b></b><b></b></div></div>
  <div class="note">Kartu hilang atau belum terdaftar? Hubungi Tata Usaha.</div>
</aside>

<main class="main"><div class="panel">
  <div class="pager">
    <div class="seg" role="tablist"><span class="thumb" id="thumb"></span>
      <button type="button" role="tab" data-go="1" aria-selected="true">Kartu RFID</button>
      <button type="button" role="tab" data-go="2" aria-selected="false">Username</button></div>
    <span id="cnt" aria-live="polite">Halaman 1 dari 2</span>
  </div>
  <div class="view"><div class="track" id="track">
    <section class="slide" id="s1">
      <h1>Masuk dengan kartu</h1>
      <p class="lead">Tempelkan kartu RFID pada reader. Halaman ini membacanya otomatis.</p>
      <?php if($err&&$page==1)echo "<div class='msg shake' role='alert'>".e($err)."</div>";?>
      <form method="post" id="f1" autocomplete="off">
        <div class="wait" id="wait"><span class="dot"></span><span id="hint">Menunggu kartu</span></div>
        <input id="rfid" name="rfid" type="text" autocomplete="off" aria-label="Kode kartu RFID" tabindex="-1">
      </form>
      <button type="button" class="alt" data-go="2">Tidak bawa kartu? Masuk dengan username</button>
    </section>
    <section class="slide" id="s2">
      <h1>Masuk dengan akun</h1>
      <p class="lead">Siswa memakai NIS sebagai username.</p>
      <?php if($err&&$page==2)echo "<div class='msg shake' role='alert'>".e($err)."</div>";?>
      <form method="post">
        <div class="fld"><label for="user">NIS atau username</label><input class="t" id="user" name="username" autocomplete="username" required></div>
        <div class="fld"><label for="pass">Password</label><input class="t" id="pass" name="password" type="password" autocomplete="current-password" required><button type="button" class="eye" id="eye">Lihat</button></div>
        <button class="btn">Masuk</button>
      </form>
      <button type="button" class="alt" data-go="1">Pakai kartu RFID saja</button>
    </section>
  </div></div>
</div></main>
<script>
const $=id=>document.getElementById(id),track=$('track'),s=[$('s1'),$('s2')],tabs=[...document.querySelectorAll('.seg button')];
let page=<?=(int)$page?>;
function go(n){
  page=n;track.style.transform='translateX('+(n==1?0:-50)+'%)';$('thumb').style.transform='translateX('+(n==1?0:100)+'%)';
  tabs.forEach((b,i)=>b.setAttribute('aria-selected',i==n-1));$('cnt').textContent='Halaman '+n+' dari 2';
  s[0].inert=n!=1;s[1].inert=n!=2;
  setTimeout(()=>{(n==1?$('rfid'):$('user')).focus({preventScroll:true})},n==1?200:520);
}
document.querySelectorAll('[data-go]').forEach(b=>b.addEventListener('click',()=>go(+b.dataset.go)));
track.style.transition='none';go(page);requestAnimationFrame(()=>requestAnimationFrame(()=>track.style.transition=''));
// reader RFID bertindak seperti keyboard: arahkan semua ketikan ke kolom tersembunyi
document.addEventListener('keydown',e=>{
  if(page==1&&e.target.tagName!='INPUT'&&e.target.tagName!='BUTTON'&&!e.ctrlKey&&!e.metaKey&&e.key.length==1)$('rfid').focus();
  if(e.target.tagName!='INPUT'){if(e.key=='ArrowRight')go(2);if(e.key=='ArrowLeft')go(1);}
});
document.addEventListener('click',e=>{if(page==1&&!e.target.closest('button'))$('rfid').focus()});
window.addEventListener('focus',()=>{if(page==1)$('rfid').focus()});
$('f1').addEventListener('submit',e=>{
  const f=e.target;if(!$('rfid').value.trim()){e.preventDefault();return}
  if(f.dataset.go)return;e.preventDefault();f.dataset.go=1;
  $('stage').classList.add('reading');$('wait').classList.add('ok');$('hint').textContent='Kartu terbaca, memeriksa akun';
  setTimeout(()=>f.submit(),750);
});
$('eye').addEventListener('click',()=>{const p=$('pass'),h=p.type=='password';p.type=h?'text':'password';$('eye').textContent=h?'Sembunyikan':'Lihat'});
</script></body></html>