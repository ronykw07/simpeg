<?php

class TrackingProposalModel extends CrudModel
{
    protected string $table = 'tracking_proposal';
    protected array $fillable = ['proposal_id', 'status', 'catatan', 'updated_by'];
    protected array $nullable = ['catatan'];

    public function all(?int $userId = null, bool $showAll = true): array
    {
        $sql = "
            SELECT tp.*, p.kode_proposal, p.judul, um.nama_unit, u.name AS updated_by_name
            FROM tracking_proposal tp
            JOIN proposal p ON p.id = tp.proposal_id
            JOIN unit_mahasiswa um ON um.id = p.unit_mahasiswa_id
            JOIN users u ON u.id = tp.updated_by
        ";

        $params = [];
        if (!$showAll && $userId !== null) {
            $sql .= " WHERE p.user_id = :user_id AND um.user_id = :user_id";
            $params['user_id'] = $userId;
        }

        $sql .= " ORDER BY tp.created_at DESC, tp.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
