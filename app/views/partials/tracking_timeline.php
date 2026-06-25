<?php
$timelineTitle = $timelineTitle ?? 'Timeline Tracking';
$timelineSubtitle = $timelineSubtitle ?? 'Riwayat terbaru perubahan status.';
$timelineItems = $timelineItems ?? [];
$statusClass = static function (?string $status): string {
    return match ($status) {
        'disetujui', 'selesai', 'approved' => 'success',
        'ditolak', 'rejected' => 'danger',
        'revisi', 'menunggu' => 'warning',
        'verifikasi_admin', 'diproses' => 'info',
        default => 'primary',
    };
};

// Group items by proposal
$groupedProposals = [];
foreach ($timelineItems as $item) {
    $pid = $item['proposal_id'];
    if (!isset($groupedProposals[$pid])) {
        $groupedProposals[$pid] = [
            'proposal_id' => $pid,
            'judul' => $item['judul'] ?? 'Tanpa Judul',
            'kode_proposal' => $item['kode_proposal'] ?? $item['kode'] ?? '-',
            'nama_unit' => $item['nama_unit'] ?? '-',
            'status' => $item['status'] ?? '-',
            'history' => [],
        ];
    }
    $groupedProposals[$pid]['history'][] = $item;
}
$groupedProposals = array_values($groupedProposals);
?>

<div class="card tracking-timeline-card">
    <div class="card-header">
        <div>
            <h4 class="card-title mb-1"><?= e($timelineTitle) ?></h4>
            <p class="card-category mb-0"><?= e($timelineSubtitle) ?></p>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($groupedProposals)): ?>
            <div class="text-muted text-center py-4">Belum ada riwayat tracking.</div>
        <?php else: ?>
            <div class="accordion accordion-secondary" id="accordionTracking">
                <?php foreach ($groupedProposals as $index => $proposal): ?>
                    <div class="accordion-item proposal-item" id="proposal-item-<?= $proposal['proposal_id'] ?>">
                        <h2 class="accordion-header" id="heading<?= $proposal['proposal_id'] ?>">
                            <button class="accordion-button collapsed d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $proposal['proposal_id'] ?>" aria-expanded="false" aria-controls="collapse<?= $proposal['proposal_id'] ?>">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-secondary"><?= e($proposal['kode_proposal']) ?></span>
                                    <strong class="text-dark"><?= e($proposal['judul']) ?></strong>
                                    <span class="text-muted text-xs ms-1">(<?= e($proposal['nama_unit']) ?>)</span>
                                </div>
                                <span class="badge badge-<?= e($statusClass($proposal['status'])) ?> ms-auto me-3"><?= e($proposal['status']) ?></span>
                            </button>
                        </h2>
                        <div id="collapse<?= $proposal['proposal_id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $proposal['proposal_id'] ?>" data-bs-parent="#accordionTracking">
                            <div class="accordion-body bg-light-gray p-4">
                                <div class="tracking-timeline" id="historyList<?= $proposal['proposal_id'] ?>">
                                    <?php foreach ($proposal['history'] as $historyIndex => $item): ?>
                                        <?php $class = $statusClass($item['status'] ?? null); ?>
                                        <div class="tracking-timeline-item history-item">
                                            <div class="tracking-timeline-marker bg-<?= e($class) ?>"></div>
                                            <div class="tracking-timeline-content">
                                                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                                                    <span class="badge badge-<?= e($class) ?>"><?= e($item['status'] ?? '-') ?></span>
                                                </div>
                                                <?php if (!empty($item['catatan'])): ?>
                                                    <p class="mb-1 mt-2 text-dark"><?= e($item['catatan']) ?></p>
                                                <?php endif; ?>
                                                <div class="tracking-timeline-meta mt-2">
                                                    <strong><?= e($item['updated_by_name'] ?? $item['updated_by'] ?? '-') ?></strong>
                                                    <span>&middot;</span>
                                                    <?= e($item['created_at'] ?? '-') ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <nav class="mt-3">
                                    <ul class="pagination pagination-sm justify-content-end mb-0 history-pagination" data-proposal-id="<?= $proposal['proposal_id'] ?>">
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Main Pagination Container -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center" id="mainPagination">
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Main Pagination Logic (10 items per page)
    const proposalsPerPage = 10;
    const proposalItems = document.querySelectorAll('.proposal-item');
    const mainPagination = document.getElementById('mainPagination');
    let currentMainPage = 1;
    const totalMainPages = Math.max(1, Math.ceil(proposalItems.length / proposalsPerPage));

    function showMainPage(page) {
        currentMainPage = page;
        const start = (page - 1) * proposalsPerPage;
        const end = start + proposalsPerPage;

        proposalItems.forEach((item, index) => {
            if (index >= start && index < end) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        renderMainPagination();
    }

    function renderMainPagination() {
        if (!mainPagination) return;
        mainPagination.innerHTML = '';

        // Previous button
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentMainPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link" href="#" aria-label="Previous">&laquo;</a>`;
        prevLi.addEventListener('click', function(e) {
            e.preventDefault();
            if (currentMainPage > 1) showMainPage(currentMainPage - 1);
        });
        mainPagination.appendChild(prevLi);

        // Page numbers
        for (let i = 1; i <= totalMainPages; i++) {
            const li = document.createElement('li');
            li.className = `page-item ${currentMainPage === i ? 'active' : ''}`;
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.addEventListener('click', function(e) {
                e.preventDefault();
                showMainPage(i);
            });
            mainPagination.appendChild(li);
        }

        // Next button
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentMainPage === totalMainPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link" href="#" aria-label="Next">&raquo;</a>`;
        nextLi.addEventListener('click', function(e) {
            e.preventDefault();
            if (currentMainPage < totalMainPages) showMainPage(currentMainPage + 1);
        });
        mainPagination.appendChild(nextLi);
    }

    if (proposalItems.length > 0) {
        showMainPage(1);
    }

    // 2. Sub-pagination Logic inside Accordion (5 items per page)
    const historyPaginationContainers = document.querySelectorAll('.history-pagination');
    historyPaginationContainers.forEach(container => {
        const proposalId = container.getAttribute('data-proposal-id');
        const historyList = document.getElementById(`historyList${proposalId}`);
        if (!historyList) return;

        const historyItems = historyList.querySelectorAll('.history-item');
        const itemsPerPage = 5;
        const totalSubPages = Math.max(1, Math.ceil(historyItems.length / itemsPerPage));
        let currentSubPage = 1;

        function showSubPage(page) {
            currentSubPage = page;
            const start = (page - 1) * itemsPerPage;
            const end = start + itemsPerPage;

            historyItems.forEach((item, index) => {
                if (index >= start && index < end) {
                    item.style.display = 'grid'; // .tracking-timeline-item uses grid layout
                } else {
                    item.style.display = 'none';
                }
            });

            renderSubPagination();
        }

        function renderSubPagination() {
            container.innerHTML = '';
            
            // Previous button
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentSubPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" aria-label="Previous">&laquo;</a>`;
            prevLi.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentSubPage > 1) showSubPage(currentSubPage - 1);
            });
            container.appendChild(prevLi);

            // Page numbers
            for (let i = 1; i <= totalSubPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${currentSubPage === i ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                li.addEventListener('click', function(e) {
                    e.preventDefault();
                    showSubPage(i);
                });
                container.appendChild(li);
            }

            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentSubPage === totalSubPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" aria-label="Next">&raquo;</a>`;
            nextLi.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentSubPage < totalSubPages) showSubPage(currentSubPage + 1);
            });
            container.appendChild(nextLi);
        }

        showSubPage(1);
    });
});
</script>

