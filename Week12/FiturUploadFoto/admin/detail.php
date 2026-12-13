<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'panitia']);
$id = (int)($_GET['id'] ?? 0);
$p = q("SELECT p.*, j.nama jurusan, g.nama gelombang FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id JOIN gelombang g ON g.id = p.gelombang_id WHERE p.id = ?", [$id])->fetch();
if (!$p) { http_response_code(404); exit('Data tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'verifikasi') {
        [$ok, $why] = bisa_diverifikasi($id);
        if ($ok) { q("UPDATE pendaftar SET status = 'terverifikasi', catatan = NULL WHERE id = ?", [$id]); audit('verifikasi', $p['no_pendaftaran']); flash('ok', 'Pendaftar diverifikasi.'); }
        else flash('err', $why);
    } elseif ($aksi === 'tolak') {
        $cat = trim($_POST['catatan'] ?? '');
        if ($cat === '') flash('err', 'Alasan penolakan wajib diisi.');
        elseif (!in_array($p['status'], ['menunggu_pembayaran', 'terbayar'], true)) flash('err', 'Status saat ini tidak bisa ditolak.');
        else { q("UPDATE pendaftar SET status = 'ditolak', catatan = ? WHERE id = ?", [$cat, $id]); audit('tolak', $p['no_pendaftaran'] . ': ' . $cat); flash('ok', 'Pendaftar ditolak.'); }
    }
    redirect('admin/detail.php?id=' . $id);
}
$docs = q("SELECT * FROM dokumen WHERE pendaftar_id = ?", [$id])->fetchAll();
$pays = q("SELECT * FROM pembayaran WHERE pendaftar_id = ? ORDER BY id DESC", [$id])->fetchAll();
page_header('Detail Pendaftar', true); ?>
<h2><?= e($p['nama']) ?> <?= status_badge($p['status']) ?></h2>
<?php foreach ($docs ?? [] as $d0) if ($d0['jenis'] === 'foto') echo '<img class="foto-detail" alt="Pas foto" src="' . e(url('admin/dokumen.php?id=' . $d0['id'])) . '">'; ?>
<div class="wrap"><table>
<tr><th width="25%">No. Pendaftaran</th><td><?= e($p['no_pendaftaran']) ?></td><th width="20%">Gelombang</th><td><?= e($p['gelombang']) ?></td></tr>
<tr><th>NIK</th><td><?= e($p['nik']) ?></td><th>TTL</th><td><?= e($p['tempat_lahir'] . ', ' . $p['tgl_lahir']) ?> (usia <?= hitung_usia($p['tgl_lahir']) ?>)</td></tr>
<tr><th>JK / Agama</th><td><?= e($p['jenis_kelamin'] . ' / ' . $p['agama']) ?></td><th>Kontak</th><td><?= e($p['no_hp'] . ' · ' . $p['email']) ?></td></tr>
<tr><th>Sekolah Asal</th><td><?= e($p['sekolah_asal']) ?></td><th>Nilai Rata-rata</th><td><?= e($p['nilai_rata']) ?></td></tr>
<tr><th>Jurusan</th><td><?= e($p['jurusan']) ?></td><th>Alamat</th><td><?= e($p['alamat']) ?></td></tr>
</table></div>
<h3>Dokumen</h3>
<ul><?php foreach ($docs as $d): ?><li><?= e(JENIS_DOKUMEN[$d['jenis']]) ?> — <a target="_blank" href="<?= url('admin/dokumen.php?id=' . $d['id']) ?>"><?= e($d['nama_asli']) ?></a> (<?= round($d['ukuran'] / 1024) ?> KB)</li><?php endforeach; ?></ul>
<h3>Pembayaran</h3>
<table><tr><th>Order</th><th>Jumlah</th><th>Status</th><th>Metode</th><th>Dibayar</th></tr>
<?php foreach ($pays as $b): ?><tr><td><?= e($b['order_id']) ?></td><td><?= rupiah($b['jumlah']) ?></td><td><?= e($b['status']) ?></td><td><?= e($b['metode']) ?></td><td><?= e($b['paid_at']) ?></td></tr><?php endforeach; if (!$pays) echo '<tr><td colspan="5">Belum ada tagihan.</td></tr>'; ?></table>
<?php if ($p['catatan']): ?><div class="alert alert-info">Catatan: <?= e($p['catatan']) ?></div><?php endif; ?>
<?php if ($p['status'] === 'terbayar'): ?>
<form method="POST" class="inline" data-confirm="Verifikasi berkas pendaftar ini?"><?= csrf_field() ?><input type="hidden" name="aksi" value="verifikasi"><button class="btn-hijau">✅ Verifikasi</button></form>
<?php endif; if (in_array($p['status'], ['menunggu_pembayaran', 'terbayar'])): ?>
<form method="POST" data-confirm="Tolak pendaftar ini?" style="margin-top:12px"><?= csrf_field() ?><input type="hidden" name="aksi" value="tolak">
<label>Alasan penolakan</label><input type="text" name="catatan"><p><button class="btn-merah">⛔ Tolak</button></p></form>
<?php endif; ?>
<p><a class="btn btn-abu" href="<?= url('admin/pendaftar.php') ?>">← Kembali</a></p>
<?php page_footer();