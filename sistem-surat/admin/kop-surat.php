<?php
require '../config/database.php';
require '../config/ui.php';
require '../config/kop.php';
need('admin');

$data = kop_data();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baru = [
        'yayasan'    => trim($_POST['yayasan'] ?? ''),
        'sekolah'    => trim($_POST['sekolah'] ?? ''),
        'akreditasi' => trim($_POST['akreditasi'] ?? ''),
        'npsn'       => trim($_POST['npsn'] ?? ''),
        'alamat'     => trim($_POST['alamat'] ?? ''),
        'telp'       => trim($_POST['telp'] ?? ''),
        'fax'        => trim($_POST['fax'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'website'    => trim($_POST['website'] ?? ''),
        'kota'       => trim($_POST['kota'] ?? ''),
        'logo'       => $data['logo'] ?? 'LOGO.jpg',
    ];

    if ($baru['sekolah'] === '' || $baru['alamat'] === '') {
        $err = 'Nama sekolah dan alamat wajib diisi.';
    } else {
        if (!empty($_FILES['logo']['name']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $err = 'Format logo harus JPG, PNG, atau WEBP.';
            } elseif ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
                $err = 'Ukuran logo maksimal 2 MB.';
            } else {
                $namaFile = 'LOGO_' . time() . '.' . $ext;
                $tujuan = __DIR__ . '/../assets/img/' . $namaFile;
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $tujuan)) {
                    if (!empty($baru['logo']) && $baru['logo'] !== 'LOGO.jpg') {
                        @unlink(__DIR__ . '/../assets/img/' . $baru['logo']);
                    }
                    $baru['logo'] = $namaFile;
                } else {
                    $err = 'Gagal mengunggah file logo.';
                }
            }
        }

        if ($err === '') {
            file_put_contents(
                __DIR__ . '/../config/kop-data.json',
                json_encode($baru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );
            if (function_exists('aflash')) {
                aflash('Kop surat berhasil diperbarui.');
            }
            header('Location: ' . BASE . '/admin/kop-surat.php?saved=1');
            exit;
        }
    }
    $data = $baru;
}

ui_head('Pengaturan Kop Surat', 'kop');
?>
<style>
.kop-box{padding:18px;background:#fff}
.kop-preview{border:1px solid #e2e8f0;border-radius:8px;padding:16px;background:#fff;overflow-x:auto}
.kop-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.kop-field{display:flex;flex-direction:column;gap:6px}
.kop-field.full{grid-column:1 / -1}
.kop-field label{font-size:13px;font-weight:600}
.kop-field input,.kop-field textarea{width:100%;box-sizing:border-box;padding:9px 11px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}
.kop-field textarea{min-height:72px;resize:vertical}
.kop-err{padding:10px 14px;border-radius:8px;background:#fee2e2;color:#991b1b;margin-bottom:14px}
.kop-ok{padding:10px 14px;border-radius:8px;background:#dcfce7;color:#166534;margin-bottom:14px}
.kop-act{margin-top:16px;display:flex;gap:10px;align-items:center}
@media(max-width:720px){.kop-grid{grid-template-columns:1fr}}
</style>

<div class="top">
  <div>
    <h1>Pengaturan Kop Surat</h1>
    <p class="sub">Perubahan di sini akan langsung diterapkan pada tampilan cetak semua surat yang disetujui.</p>
  </div>
  <div>
    <a class="btn btn-o" href="<?= BASE ?>/admin/dashboard.php">Kembali ke Beranda</a>
  </div>
</div>

<?php if (function_exists('aflash_show')) echo aflash_show(); ?>
<?php if (isset($_GET['saved']) && !function_exists('aflash')): ?>
  <div class="kop-ok">Kop surat berhasil diperbarui.</div>
<?php endif; ?>
<?php if ($err): ?>
  <div class="kop-err"><?= e($err) ?></div>
<?php endif; ?>

<h2>Pratinjau kop surat</h2>
<div class="tw kop-box">
  <style><?= kop_css() ?></style>
  <div class="kop-preview">
    <?= kop() ?>
  </div>
</div>

<h2>Edit data kop surat</h2>
<div class="tw kop-box">
  <form method="post" enctype="multipart/form-data">
    <div class="kop-grid">
      <div class="kop-field full">
        <label>Nama Yayasan / Instansi Induk (Enter untuk baris baru)</label>
        <textarea name="yayasan"><?= e($data['yayasan']) ?></textarea>
      </div>

      <div class="kop-field">
        <label>Nama Sekolah / Instansi *</label>
        <input type="text" name="sekolah" required value="<?= e($data['sekolah']) ?>">
      </div>

      <div class="kop-field">
        <label>Status Akreditasi</label>
        <input type="text" name="akreditasi" value="<?= e($data['akreditasi']) ?>">
      </div>

      <div class="kop-field">
        <label>NPSN</label>
        <input type="text" name="npsn" value="<?= e($data['npsn']) ?>">
      </div>

      <div class="kop-field">
        <label>Kota (untuk tanggal surat)</label>
        <input type="text" name="kota" value="<?= e($data['kota']) ?>">
      </div>

      <div class="kop-field full">
        <label>Alamat Lengkap *</label>
        <input type="text" name="alamat" required value="<?= e($data['alamat']) ?>">
      </div>

      <div class="kop-field">
        <label>Telepon</label>
        <input type="text" name="telp" value="<?= e($data['telp']) ?>">
      </div>

      <div class="kop-field">
        <label>Fax</label>
        <input type="text" name="fax" value="<?= e($data['fax']) ?>">
      </div>

      <div class="kop-field">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($data['email']) ?>">
      </div>

      <div class="kop-field">
        <label>Website</label>
        <input type="text" name="website" value="<?= e($data['website']) ?>">
      </div>

      <div class="kop-field full">
        <label>Ganti Logo (JPG, PNG, WEBP — maks. 2 MB)</label>
        <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">
        <small class="mut">Biarkan kosong jika tidak ingin mengganti logo saat ini (<?= e($data['logo']) ?>).</small>
      </div>
    </div>

    <div class="kop-act">
      <button type="submit" class="btn btn-p">Simpan Perubahan Kop</button>
    </div>
  </form>
</div>
<?php ui_foot(); ?>