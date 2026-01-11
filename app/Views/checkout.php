<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    /* Styling tambahan untuk mempercantik form checkout */
    .checkout-accordion-widget .card {
        border: none;
        box-shadow: 0 0 15px rgba(0,0,0,0.05);
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .card-link {
        background-color: #f8f9fa;
        color: #051922;
        font-weight: 700;
        padding: 20px;
        display: block;
        border-radius: 10px 10px 0 0;
        text-decoration: none !important;
    }
    .form-control {
        border: 1px solid #efefef;
        padding: 15px;
        height: auto;
        border-radius: 5px;
    }
    .form-control:focus {
        border-color: #F28123;
        box-shadow: none;
    }
    .order-details-wrap {
        border: none;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        border-radius: 15px;
        position: sticky;
        top: 100px;
    }
    .order-details-wrap h4 {
        font-weight: 700;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .order-details-wrap h4:after {
        position: absolute;
        content: "";
        left: 0;
        bottom: 0;
        width: 50px;
        height: 2px;
        background-color: #F28123;
    }
    .order-details thead th {
        background: #f8f9fa;
        padding: 15px;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }
    .order-details tbody td {
        padding: 15px;
        border-bottom: 1px solid #efefef;
    }
    .total-row td {
        background: #fff8f2;
        color: #F28123;
        font-size: 18px;
    }
    .payment-method-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #F28123;
    }
</style>

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Konfirmasi Pesanan</p>
                    <h1>Selesaikan Pembayaran</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="checkout-section mt-150 mb-150">
    <div class="container">
        <form action="<?= base_url('user/proses_checkout') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-accordion-widget">
                        <div class="card single-accordion">
                            <a class="card-link" data-toggle="collapse" href="#collapseOne">
                                <i class="fas fa-shipping-fast mr-2 text-warning"></i> Informasi Pengiriman
                            </a>
                            <div id="collapseOne" class="collapse show p-4">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group mb-4">
                                            <label class="font-weight-bold">Nama Penerima</label>
                                            <input type="text" name="nama" value="<?= session()->get('nama') ?>" placeholder="Nama Lengkap" required class="form-control">
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="font-weight-bold">Alamat Pengiriman</label>
                                            <textarea name="alamat" placeholder="Alamat Lengkap (Jalan, No Rumah, Kelurahan/Kecamatan)" required class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label class="font-weight-bold">Nomor WhatsApp</label>
                                            <input type="text" name="whatsapp" placeholder="Contoh: 08123456789" required class="form-control">
                                            <small class="text-muted">Kami akan mengirimkan update pesanan ke nomor ini.</small>
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Link Google Maps</label>
                                            <input type="url" name="gmap_link" placeholder="Buka Gmaps > Klik Lokasi Anda > Bagikan > Salin Link" class="form-control">
                                            <small class="text-info"><i class="fas fa-info-circle"></i> Membantu kurir menemukan titik lokasi spesifik Anda.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-details-wrap card p-4">
                        <h4 class="mb-3">Ringkasan Pesanan</h4>
                        <table class="order-details w-100">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $total = 0; foreach($cart as $c): $total += $c['total_harga']; ?>
                                    <tr>
                                        <td>
                                            <span class="d-block font-weight-bold"><?= $c['nama_parcel'] ?></span>
                                            <small class="text-muted">Jumlah: <?= $c['quantity'] ?></small>
                                        </td>
                                        <td class="text-right">IDR <?= number_format($c['total_harga'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="total-row">
                                    <td><strong>Total Akhir</strong></td>
                                    <td class="text-right"><strong>IDR <?= number_format($total, 0, ',', '.') ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="mt-4">
                            <div class="payment-method-box mb-4">
                                <h6 class="font-weight-bold mb-2">Metode Pembayaran</h6>
                                <p class="mb-1"><i class="fas fa-university mr-2"></i> Transfer Bank BCA</p>
                                <p class="mb-0 text-dark font-weight-bold">12345678 a/n Koye Parcel</p>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Upload Bukti Bayar</label>
                                <div class="custom-file">
                                    <input type="file" name="payment_proof" class="custom-file-input" id="customFile" required>
                                    <label class="custom-file-label" for="customFile">Pilih Gambar...</label>
                                </div>
                                <small class="text-danger">*Wajib mengunggah bukti transfer.</small>
                            </div>
                            
                            <input type="hidden" name="total_harga" value="<?= $total ?>">
                            <button type="submit" class="boxed-btn black w-100 py-3 shadow-sm border-0">
                                <i class="fas fa-check-circle mr-2"></i> Selesaikan Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Menampilkan nama file yang dipilih pada input file custom Bootstrap
    document.querySelector('.custom-file-input').addEventListener('change',function(e){
        var fileName = document.getElementById("customFile").files[0].name;
        var nextSibling = e.target.nextElementSibling
        nextSibling.innerText = fileName
    })
</script>

<?= $this->endSection() ?>