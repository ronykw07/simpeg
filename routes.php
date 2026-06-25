<?php

$router->get('/', [DashboardController::class, 'index']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/users', [UserController::class, 'index']);
$router->post('/users/store', [UserController::class, 'store']);
$router->post('/users/update', [UserController::class, 'update']);
$router->post('/users/delete', [UserController::class, 'delete']);

$router->get('/roles', [RoleController::class, 'index']);
$router->post('/roles/store', [RoleController::class, 'store']);
$router->post('/roles/update', [RoleController::class, 'update']);
$router->post('/roles/delete', [RoleController::class, 'delete']);

$router->get('/permissions', [PermissionController::class, 'index']);
$router->post('/permissions/store', [PermissionController::class, 'store']);
$router->post('/permissions/update', [PermissionController::class, 'update']);
$router->post('/permissions/delete', [PermissionController::class, 'delete']);

$router->get('/pegawai', [PegawaiController::class, 'index']);
$router->post('/pegawai/store', [PegawaiController::class, 'store']);
$router->post('/pegawai/update', [PegawaiController::class, 'update']);
$router->post('/pegawai/delete', [PegawaiController::class, 'delete']);

$router->get('/unit-kerja', [UnitKerjaController::class, 'index']);
$router->post('/unit-kerja/store', [UnitKerjaController::class, 'store']);
$router->post('/unit-kerja/update', [UnitKerjaController::class, 'update']);
$router->post('/unit-kerja/delete', [UnitKerjaController::class, 'delete']);

$router->get('/dosen', [DosenController::class, 'index']);
$router->post('/dosen/store', [DosenController::class, 'store']);
$router->post('/dosen/update', [DosenController::class, 'update']);
$router->post('/dosen/delete', [DosenController::class, 'delete']);

$router->get('/jabatan-struktural', [JabatanStrukturalController::class, 'index']);
$router->post('/jabatan-struktural/store', [JabatanStrukturalController::class, 'store']);
$router->post('/jabatan-struktural/update', [JabatanStrukturalController::class, 'update']);
$router->post('/jabatan-struktural/delete', [JabatanStrukturalController::class, 'delete']);

$router->get('/jabatan-fungsional', [JabatanFungsionalController::class, 'index']);
$router->post('/jabatan-fungsional/store', [JabatanFungsionalController::class, 'store']);
$router->post('/jabatan-fungsional/update', [JabatanFungsionalController::class, 'update']);
$router->post('/jabatan-fungsional/delete', [JabatanFungsionalController::class, 'delete']);

$router->get('/pengajuan-jafung', [PengajuanJafungController::class, 'index']);
$router->get('/jafung-saya', [PengajuanJafungController::class, 'saya']);
$router->post('/pengajuan-jafung/store', [PengajuanJafungController::class, 'store']);
$router->post('/pengajuan-jafung/update', [PengajuanJafungController::class, 'update']);
$router->post('/pengajuan-jafung/delete', [PengajuanJafungController::class, 'delete']);

$router->get('/sertifikasi-dosen', [SertifikasiDosenController::class, 'index']);
$router->post('/sertifikasi-dosen/store', [SertifikasiDosenController::class, 'store']);
$router->post('/sertifikasi-dosen/update', [SertifikasiDosenController::class, 'update']);
$router->post('/sertifikasi-dosen/delete', [SertifikasiDosenController::class, 'delete']);

$router->get('/cuti', [CutiController::class, 'index']);
$router->get('/riwayat-cuti', [RiwayatCutiController::class, 'index']);
$router->post('/cuti/store', [CutiController::class, 'store']);
$router->post('/cuti/update', [CutiController::class, 'update']);
$router->post('/cuti/delete', [CutiController::class, 'delete']);
$router->post('/cuti/approve', [CutiController::class, 'approve']);
$router->post('/cuti/reject', [CutiController::class, 'reject']);

$router->get('/setting-approval-cuti', [ApprovalCutiController::class, 'index']);
$router->get('/setting-notifikasi-jafung', [NotifikasiJafungController::class, 'index']);

$router->get('/komplain', [KomplainController::class, 'index']);
$router->post('/komplain/store', [KomplainController::class, 'store']);
$router->post('/komplain/update', [KomplainController::class, 'update']);
$router->post('/komplain/delete', [KomplainController::class, 'delete']);

$router->get('/kategori-sarpras', [KategoriSarprasController::class, 'index']);
$router->post('/kategori-sarpras/store', [KategoriSarprasController::class, 'store']);
$router->post('/kategori-sarpras/update', [KategoriSarprasController::class, 'update']);
$router->post('/kategori-sarpras/delete', [KategoriSarprasController::class, 'delete']);

$router->get('/proposal', [ProposalController::class, 'index']);
$router->post('/proposal/store', [ProposalController::class, 'store']);
$router->post('/proposal/update', [ProposalController::class, 'update']);
$router->post('/proposal/status', [ProposalController::class, 'status']);
$router->post('/proposal/delete', [ProposalController::class, 'delete']);

$router->get('/tracking-proposal', [TrackingProposalController::class, 'index']);
$router->post('/tracking-proposal/store', [TrackingProposalController::class, 'store']);

$router->get('/unit-mahasiswa', [UnitMahasiswaController::class, 'index']);
$router->post('/unit-mahasiswa/store', [UnitMahasiswaController::class, 'store']);
$router->post('/unit-mahasiswa/update', [UnitMahasiswaController::class, 'update']);
$router->post('/unit-mahasiswa/delete', [UnitMahasiswaController::class, 'delete']);

$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/export', [ReportController::class, 'export']);

$router->get('/settings', [SettingController::class, 'index']);
$router->post('/settings/store', [SettingController::class, 'store']);
$router->post('/settings/update', [SettingController::class, 'update']);
$router->post('/settings/delete', [SettingController::class, 'delete']);

$router->get('/role-permissions', [RolePermissionController::class, 'index']);
$router->post('/role-permissions', [RolePermissionController::class, 'update']);

$router->get('/jabatan-permissions', [JabatanPermissionController::class, 'index']);
$router->post('/jabatan-permissions', [JabatanPermissionController::class, 'update']);

$router->get('/user-additional-roles', [UserAdditionalRoleController::class, 'index']);
$router->post('/user-additional-roles', [UserAdditionalRoleController::class, 'store']);
$router->post('/user-additional-roles/delete', [UserAdditionalRoleController::class, 'delete']);

$router->get('/approval-workflow-builder', [ApprovalWorkflowBuilderController::class, 'index']);
$router->post('/approval-workflow-builder/rule', [ApprovalWorkflowBuilderController::class, 'storeRule']);
$router->post('/approval-workflow-builder/step', [ApprovalWorkflowBuilderController::class, 'storeStep']);
$router->post('/approval-workflow-builder/delete-step', [ApprovalWorkflowBuilderController::class, 'deleteStep']);

// Litabmas Routes
$router->get('/litabmas', [LitabmasController::class, 'index']);
$router->get('/litabmas/create', [LitabmasController::class, 'create']);
$router->post('/litabmas/store', [LitabmasController::class, 'store']);
$router->post('/litabmas/submit', [LitabmasController::class, 'submit']);
$router->post('/litabmas/delete', [LitabmasController::class, 'delete']);

// Litabmas Pelaksanaan
$router->get('/litabmas/pelaksanaan/catatan', [LitabmasPelaksanaanController::class, 'catatan']);
$router->post('/litabmas/pelaksanaan/catatan/store', [LitabmasPelaksanaanController::class, 'storeCatatan']);
$router->get('/litabmas/pelaksanaan/kemajuan', [LitabmasPelaksanaanController::class, 'kemajuan']);
$router->post('/litabmas/pelaksanaan/kemajuan/store', [LitabmasPelaksanaanController::class, 'storeKemajuan']);
$router->get('/litabmas/pelaksanaan/akhir', [LitabmasPelaksanaanController::class, 'akhir']);
$router->post('/litabmas/pelaksanaan/akhir/store', [LitabmasPelaksanaanController::class, 'storeAkhir']);

$router->get('/litabmas/lppm', [LitabmasLppmController::class, 'index']);
$router->post('/litabmas/lppm/approve', [LitabmasLppmController::class, 'approve']);
$router->post('/litabmas/lppm/assign', [LitabmasLppmController::class, 'assignReviewer']);
$router->get('/litabmas/lppm/pengaturan', [LitabmasLppmController::class, 'pengaturan']);
$router->post('/litabmas/lppm/settings', [LitabmasLppmController::class, 'settings']);

$router->get('/litabmas/reviewer', [LitabmasReviewerController::class, 'index']);
$router->post('/litabmas/reviewer/nilai', [LitabmasReviewerController::class, 'nilai']);
