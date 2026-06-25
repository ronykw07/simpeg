<h1>Setting Approval Cuti</h1>
<div class="card">
    <p>Super Admin dan Kepala Kepegawaian dapat mengatur approval matrix cuti.</p>
    <table class="table">
        <thead><tr><th class="text-center no-col">NO</th><th>Rule</th><th>Tipe Pegawai</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($rules as $index => $rule): ?>
            <tr>
                <td class="text-center no-col"><?= e($index + 1) ?></td>
                <td><?= e($rule['nama_rule']) ?></td>
                <td><?= e($rule['tipe_pegawai']) ?></td>
                <td><?= e($rule['aktif']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
