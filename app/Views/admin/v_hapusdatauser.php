<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<div class="col-md-6">
    <div class="card">
        <div class="header text-danger"><h3>Konfirmasi Hapus</h3></div>
        <div class="content">
            <p>Anda yakin ingin menghapus user: <b><?= $user['nama'] ?></b>?</p>
            <div class="mt-4">
                <a href="<?= base_url('admin/hapususer/' . $user['user_id']) ?>" class="btn btn-danger">Hapus Sekarang</a>
                <a href="<?= base_url('admin/datauser') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>