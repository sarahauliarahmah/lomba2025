<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<div class="col-md-8">
    <div class="card">
        <div class="header"><h3>Edit User Client</h3></div>
        <div class="content">
            <form action="<?= base_url('admin/edituser/' . $user['user_id']) ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $user['nama'] ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label>Password (Isi jika ingin ganti)</label>
                    <input type="text" name="password" class="form-control" value="<?= $user['password'] ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="<?= base_url('admin/datauser') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>