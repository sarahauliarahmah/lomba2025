<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="col-md-12">
    <div class="card card-plain">
        <div class="header">
            <div class="row mb-3">
                <div class="col-md-6"><h3>Data User Client</h3></div>
                <div class="col-md-6 text-md-end">
                    <a href="<?= base_url('admin/inputuser') ?>" class="btn btn-info">
                        <i class="fas fa-plus"></i> Tambah User
                    </a>
                </div>
            </div>
        </div>
        <div class="content table-responsive">
            <?php if (session()->getFlashdata('pesan')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('pesan') ?></div>
            <?php endif; ?>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $u['nama'] ?></td>
                        <td><?= $u['email'] ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/edituser_view/' . $u['user_id']) ?>" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('admin/hapususer_view/' . $u['user_id']) ?>" class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>