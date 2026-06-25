<?php

class LitabmasReviewerController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.review');

        $model = new LitabmasModel();
        $reviewerId = Auth::id();

        $stmt = $model->db->prepare("
            SELECT p.*, r.id as review_id, r.nilai, r.komentar, r.status_review, u.name as pengusul 
            FROM litabmas_reviewer r
            JOIN litabmas_proposal p ON p.id = r.proposal_id
            JOIN users u ON u.id = p.user_id
            WHERE r.reviewer_id = ?
            ORDER BY r.id DESC
        ");
        $stmt->execute([$reviewerId]);
        $assignments = $stmt->fetchAll();

        $this->view('litabmas/views/reviewer/index', [
            'title' => 'Tugas Review Litabmas',
            'assignments' => $assignments,
        ]);
    }

    public function nilai(): void
    {
        Auth::requireLogin();
        Auth::requirePermission('litabmas.review');
        verify_csrf();

        $reviewId = (int)$_POST['review_id'];
        $nilai = (float)$_POST['nilai'];
        $komentar = $_POST['komentar'];
        
        $model = new LitabmasModel();
        
        // Verify ownership
        $stmt = $model->db->prepare("SELECT * FROM litabmas_reviewer WHERE id = ? AND reviewer_id = ?");
        $stmt->execute([$reviewId, Auth::id()]);
        $review = $stmt->fetch();
        
        if (!$review) {
            flash('error', 'Data review tidak ditemukan.');
            $this->redirect('/litabmas/reviewer');
        }

        $model->db->prepare("UPDATE litabmas_reviewer SET nilai = ?, komentar = ?, status_review = 'selesai' WHERE id = ?")
                 ->execute([$nilai, $komentar, $reviewId]);
        
        // Update proposal status to selesai once reviewed
        $model->update($review['proposal_id'], ['status' => 'selesai']);

        flash('success', 'Penilaian berhasil disimpan.');
        $this->redirect('/litabmas/reviewer');
    }
}
