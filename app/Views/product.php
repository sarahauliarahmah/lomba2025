<?= $this->extend('layout/template') ?> 
<?= $this->section('content') ?>

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Rayakan Momen Spesial</p>
                    <h1>Mari Belanja Parcel</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="product-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <?php foreach ($parcel as $p): ?>
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="#">
                                <img src="<?= base_url('admin_assets/img/parcel/' . $p['foto']) ?>" 
                                     alt="<?= $p['nama_parcel'] ?>" 
                                     style="height: 250px; width: 100%; object-fit: cover;">
                            </a>
                        </div>
                        <h3><?= $p['nama_parcel'] ?></h3>
                        <p class="product-price">
                            <span>Stok: <?= $p['stock'] ?></span> 
                            IDR <?= number_format($p['harga'], 0, ',', '.') ?>
                        </p>

                        <form action="<?= base_url('user/add_to_cart') ?>" method="post">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= $p['parcel_id'] ?>">
                            <input type="hidden" name="nama" value="<?= $p['nama_parcel'] ?>">
                            <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
                            <input type="hidden" name="foto" value="<?= $p['foto'] ?>">
                            
                            <button type="submit" class="cart-btn border-0" style="cursor: pointer;">
                                <i class="fas fa-shopping-cart"></i> Masukkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>