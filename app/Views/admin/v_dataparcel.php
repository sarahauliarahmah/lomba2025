<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="col-md-12">
    <div class="card card-plain">
        <div class="header">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h3 class="mb-0">Data Parcel</h3>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <a href="<?= base_url() ?>admin/inputparcel" class="btn btn-info">
                        <i class="fas fa-plus"></i> Tambah
                    </a>
                </div>
            </div>
        </div>
        <div class="content table-responsive table-full-width">
            
            <?php if (session()->getFlashdata('pesan')): ?>
            <?= session()->getFlashdata('pesan') ?>
        <?php endif; ?>


            <table class="table table-hover">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode Parcel</th>
                        <th>Nama Parcel</th>
                        <th>Stock</th>
                        <th>Harga</th>
                        <th>Foto</th> 
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($parcel as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p['parcel_id'] ?></td>
                        <td><?= $p['nama_parcel'] ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= $p['harga'] ?></td>
                        <td><img src="<?= base_url('admin_assets/img/parcel/' . $p['foto']) ?>" width="100"></td>
                        <td class="text-center">
                            <a href="<?= base_url('admin/editparcel/' . $p['parcel_id']) ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                            <a href="<?= base_url('admin/hapusparcel/' . $p['parcel_id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus?')"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
