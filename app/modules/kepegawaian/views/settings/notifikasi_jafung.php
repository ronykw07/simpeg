<h1>Setting Notifikasi Jabatan Fungsional</h1>
<div class="card">
    <p>Atur kapan dosen menerima notifikasi pengajuan jabatan fungsional.</p>
    <table class="table">
        <thead><tr><th>Jabatan</th><th>Masa Jabatan Minimal</th><th>AK Minimal</th><th>Reminder</th><th>Aktif</th></tr></thead>
        <tbody>
        <?php foreach ($settings as $s): ?>
            <tr>
                <td><?= e($s['nama_jabatan']) ?></td>
                <td><?= e($s['minimal_masa_jabatan_bulan']) ?> bulan</td>
                <td><?= e($s['minimal_angka_kredit']) ?></td>
                <td><?= e($s['reminder_sebelum_bulan']) ?> bulan sebelum</td>
                <td><?= e($s['aktif']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
