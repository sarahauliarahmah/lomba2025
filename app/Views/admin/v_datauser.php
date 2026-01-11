<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>
<div class="col-md-8">
    <div class="card">
        <div class="header"><h3>Tambah User Baru</h3></div>
        <div class="content">
            <form action="<?= base_url('admin/simpanuser') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                </div>
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
                </div>
                <div class="form-group mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="<?= base_url('admin/datauser') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>