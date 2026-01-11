<?= $this->extend('layout/template') ?> 

<?= $this->section('content') ?>

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Koye Parcel Medan</p>
                    <h1>Keranjang Belanja</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cart-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead class="cart-table-head">
                            <tr class="table-head-row">
                                <th class="product-remove"></th>
                                <th class="product-image">Gambar Produk</th>
                                <th class="product-name">Nama</th>
                                <th class="product-price">Harga</th>
                                <th class="product-quantity">Jumlah</th>
                                <th class="product-total">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subtotal = 0;
                            if (!empty($cart)) : 
                                foreach ($cart as $item) : 
                                    $subtotal += $item['total_harga'];
                            ?>
                                <tr class="table-body-row">
                                    <td class="product-remove">
                                        <a href="<?= base_url('user/delete_cart/' . $item['cart_id']) ?>" onclick="return confirm('Hapus item ini?')">
                                            <i class="fas fa-trash-alt" style="color: #F28123;"></i>
                                        </a>
                                    </td>
                                    <td class="product-image">
                                        <img src="<?= base_url('admin_assets/img/parcel/' . $item['foto']) ?>" alt="">
                                    </td>
                                    <td class="product-name"><?= $item['nama_parcel'] ?></td>
                                    <td class="product-price">IDR <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td class="product-quantity">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <a href="<?= base_url('user/update_cart/' . $item['cart_id'] . '/minus') ?>" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-minus"></i>
                                            </a>
                                            
                                            <input type="number" value="<?= $item['quantity'] ?>" readonly style="width: 50px; text-align: center; border: none; background: transparent;">
                                            
                                            <a href="<?= base_url('user/update_cart/' . $item['cart_id'] . '/plus') ?>" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="product-total">IDR <?= number_format($item['total_harga'], 0, ',', '.') ?></td>
                                </tr>
                            <?php 
                                endforeach; 
                            else : 
                            ?>
                                <tr class="table-body-row">
                                    <td colspan="6" class="text-center p-5">
                                        Keranjang Anda masih kosong. <a href="<?= base_url('product') ?>" class="orange-text">Mulai Belanja</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="total-section">
                    <table class="total-table">
                        <thead class="total-table-head">
                            <tr class="table-total-row">
                                <th>Total</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="total-data">
                                <td><strong>Subtotal: </strong></td>
                                <td>IDR <?= number_format($subtotal, 0, ',', '.') ?></td>
                            </tr>
                            <tr class="total-data">
                                <td><strong>Total: </strong></td>
                                <td><strong>IDR <?= number_format($subtotal, 0, ',', '.') ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="cart-buttons">
                        <a href="<?= base_url('product') ?>" class="boxed-btn">Tambah Produk</a>
                        <a href="<?= base_url('user/checkout') ?>" class="boxed-btn black">Check Out</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>