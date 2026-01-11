<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="col-md-12">
    <div class="card card-plain">
        <div class="header">
            <div class="row mb-3">
                <div class="col-md-6">
                    <h3 class="mb-0">Manajemen Pesanan Client</h3>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                </div>
            </div>
        </div>
        
        <div class="content table-responsive table-full-width">
            
            <?php if (session()->getFlashdata('pesan')): ?>
                <?= session()->getFlashdata('pesan') ?>
            <?php endif; ?>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th class="text-center">Kontak & Lokasi</th>
                        <th>Parcel ID</th>
                        <th>Total Bayar</th>
                        <th>Bukti</th>
                        <th width="180">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesanan as $p) : ?>
                        <tr>
                            <td class="small">
                                <?= date('d/m/Y', strtotime($p['tanggal_pesan'])) ?><br>
                                <span class="font-weight-bold text-dark"><?= date('H:i', strtotime($p['tanggal_pesan'])) ?></span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-0"><?= $p['nama'] ?></span>
                                    <small class="text-muted" style="max-width: 150px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= $p['alamat'] ?>
                                    </small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="https://wa.me/<?= $p['whatsapp'] ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fab fa-whatsapp"></i> Chat
                                    </a>
                                    <a href="<?= $p['gmap_link'] ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-map-marker-alt"></i> Maps
                                    </a>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-secondary"><?= $p['parcel_id'] ?></span>
                            </td>
                            <td>
                                <span class="font-weight-bold text-dark">IDR <?= number_format($p['total_harga'], 0, ',', '.') ?></span>
                            </td>
                            <td>
                                <a href="<?= base_url('uploads/pembayaran/' . $p['payment_proof']) ?>" target="_blank" class="btn btn-link btn-sm text-info font-weight-bold px-0">
                                    <u>Lihat Foto</u>
                                </a>
                            </td>
                            <td>
                                <form action="<?= base_url('admin/update_status/' . $p['checkout_id']) ?>" method="post">
                                    <?= csrf_field(); ?>
                                    <select name="status" class="form-control form-control-sm font-weight-bold <?= $p['status'] == 'Parcel Sudah Sampai' ? 'text-success' : 'text-warning' ?>" onchange="this.form.submit()" style="cursor: pointer;">
                                        <option value="Menunggu Pembayaran" <?= ($p['status'] == 'Menunggu Pembayaran' ? 'selected' : '') ?>>⏳ Menunggu</option>
                                        <option value="Parcel Sedang Dibuat" <?= ($p['status'] == 'Parcel Sedang Dibuat' ? 'selected' : '') ?>>🛠️ Dibuat</option>
                                        <option value="Parcel Sedang Diantar" <?= ($p['status'] == 'Parcel Sedang Diantar' ? 'selected' : '') ?>>🚚 Diantar</option>
                                        <option value="Parcel Sudah Sampai" <?= ($p['status'] == 'Parcel Sudah Sampai' ? 'selected' : '') ?>>✅ Sampai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/cetak_tanda_terima/' . $p['checkout_id']) ?>" target="_blank" class="btn btn-dark btn-sm">
                                    <i class="fas fa-print"></i> Cetak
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