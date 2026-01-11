<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <!-- Form Input Sales -->
            <div class="col-md-8">
                <div class="card">
                    <div class="header">
                        <h4 class="title">Edit Data Parcel</h4>
                    </div>
                    <div class="content">

                    <?php if (session()->getFlashdata('pesan')): ?>
                    <?= session()->getFlashdata('pesan') ?>
                    <?php endif; ?>

                        <form method="post" enctype="multipart/form-data" action="<?= base_url('admin/updateparcel') ?>">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                <i class="fas fa-lock"></i>     Kode Parcel</label>
                                <div class="col-sm-10">
                                    <input type="hidden" name="parcel_id" value="<?= $p['parcel_id'] ?>">
                                    <input type="text" class="form-control" name="parcel_id" value="<?= $p['parcel_id']?>" disabled placeholder="Kode Parcel" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-box"></i>     Nama Parcel</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="nama_parcel" value="<?= $p['nama_parcel'] ?>" placeholder="Nama Parcel" required>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-boxes-stacked"></i>     Stock</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="stock" value="<?= $p['stock'] ?>" placeholder="Stock" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    <i class="fas fa-tag"></i>     Harga</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="harga" value="<?= $p['harga'] ?>" placeholder="Harga" required>
                                </div>
                            </div>


                           <div class="form-group row">
                            <label class="col-sm-2 col-form-label">
                                <i class="fas fa-file"></i>     Foto</label>
                            <div class="col-sm-10">
                                <img 
                                src="<?= base_url('admin_assets/img/parcel/' . $p['foto']) ?>"
                                alt="foto barang" 
                                class="img-fluid border-gray" 
                                style="max-width: 150px; border-radius: 10px;" />
                                <input type="file" name="foto" class="form-control">
                                <input type="hidden" name="old_foto" value="<?= $p['foto'] ?>">
                            </div>

                            
                            
                            <div class="content" style="padding-bottom: 20px;"> 
    
                            <div class="form-group row mt-3"> 
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-warning btn-fill pull-left mr-2">
                                        <i class="fas fa-pen-to-square"></i> Update Parcel
                                    </button>
                                    <a href="<?= base_url('admin/dataparcel') ?>" class="btn btn-secondary btn-fill pull-right">Batal</a>
                                    
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>


                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
            </div>

            

        </div> <!-- end row -->
    </div> <!-- end container -->
</div> <!-- end content -->

<?= $this->endSection() ?>
