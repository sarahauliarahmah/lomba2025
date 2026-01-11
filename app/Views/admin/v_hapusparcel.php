<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="header">
                        <h4 class="title">Hapus Data Parcel</h4>
                    </div>
                    <div class="content">

                        <?php if (session()->getFlashdata('pesan')): ?>
                            <?= session()->getFlashdata('pesan') ?>
                        <?php endif; ?>

                        <form method="post" action="<?= base_url('admin/deleteparcel') ?>">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fa fa-lock"></i> Kode Parcel
                                </label>
                                <div class="col-sm-10">
                                    <input type="hidden" name="parcel_id" value="<?= $p['parcel_id'] ?>">
                                    <input type="text" class="form-control" value="<?= $p['parcel_id'] ?>" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fa fa-gift"></i> Nama Parcel
                                </label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" value="<?= $p['nama_parcel'] ?>" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fa fa-cubes"></i> Stock
                                </label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" value="<?= $p['stock'] ?>" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fa fa-tag"></i> Harga
                                </label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" value="<?= $p['harga'] ?>" disabled>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fa fa-image"></i> Foto
                                </label>
                                <div class="col-sm-10">
                                    <img src="<?= base_url('admin_assets/img/parcel/' . $p['foto']) ?>" 
                                         alt="foto parcel" 
                                         class="img-fluid border-gray" 
                                         style="max-width: 150px; border-radius: 10px;" />
                                    <p class="text-danger mt-2">Data yang sudah dihapus tidak dapat dikembalikan.</p>
                                </div>
                            </div>

                            <hr>
                            <button type="submit" class="btn btn-danger btn-fill pull-left">
                                <i class="fa fa-trash"></i> Konfirmasi Hapus
                            </button>
                            <a href="<?= base_url('admin/dataparcel') ?>" class="btn btn-secondary btn-fill pull-right">Batal</a>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>