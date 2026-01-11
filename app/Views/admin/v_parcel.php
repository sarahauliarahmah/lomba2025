<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Form Input Sales -->
            <div class="col-md-8">
                <div class="card">
                    <div class="header">
                        <h4 class="title">Input Data Parcel</h4>
                    </div>
                    <div class="content">

                    <?php if (session()->getFlashdata('pesan')): ?>
                    <?= session()->getFlashdata('pesan') ?>
                    <?php endif; ?>

                        <form method="post" enctype="multipart/form-data" action="<?= base_url('admin/simpanparcel') ?>">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                <i class="fas fa-lock"></i>     Kode Parcel</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="parcel_id" placeholder="Kode Parcel" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-box"></i>     Nama Parcel</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="nama_parcel" placeholder="Nama Parcel" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-boxes-stacked"></i>     Stock</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="stock" placeholder="Stock" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-tag"></i>     Harga</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="harga" placeholder="Harga" required>
                                </div>
                            </div>


                            <div class="form-group row">
                            <label class="col-sm-2 col-form-label">
                                <i class="fas fa-file"></i>     Foto</label>
                            <div class="col-sm-10">
                                <input type="file" name="foto" class="form-control" required>
                            </div>
                        </div>

                            <button type="submit" class="btn btn-info btn-fill pull-left">
                                <i class="fas fa-floppy-disk"></i>   Simpan Parcel</button>
                            <a href="<?= base_url('admin/dataparcel') ?>" class="btn btn-secondary btn-fill pull-right">Batal</a>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
            </div>

            

        </div> <!-- end row -->
    </div> <!-- end container -->
</div> <!-- end content -->

<?= $this->endSection() ?>
