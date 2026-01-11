<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Koye Parcel</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css'); ?>">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
        }
        .register-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .btn-primary {
            background-color: #F28123;
            border-color: #F28123;
            padding: 12px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #d66d1a;
            border-color: #d66d1a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(242, 129, 35, 0.3);
        }
        .auth-link {
            color: #F28123;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .auth-link:hover {
            color: #d66d1a;
            text-decoration: underline;
        }
        .form-control:focus {
            border-color: #F28123;
            box-shadow: 0 0 0 0.25rem rgba(242, 129, 35, 0.25);
        }
        .alert {
            border: none;
            border-left: 5px solid #dc3545;
            border-radius: 8px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="text-center mb-4">
        <a href="<?= base_url('/'); ?>">
            <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Koye Parcel Logo" style="max-width: 160px;">
        </a>
    </div>
    
    <div class="card">
        <div class="card-body p-4 p-md-5">
            <h4 class="text-center mb-2 fw-bold">Daftar Akun</h4>
            <p class="text-center text-muted small mb-4">Lengkapi data untuk mulai berbelanja hampers</p>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

                    <form action="<?= base_url('cekregister_user'); ?>" method="POST">
            <?= csrf_field(); ?> <div class="mb-3">
                <label for="nama" class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" id="nama" 
                    value="<?= old('nama') ?>" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" id="email" 
                    value="<?= old('email') ?>" required placeholder="nama@email.com">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" id="password" 
                    required placeholder="Buat password minimal 8 karakter">
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold">Daftar Sekarang</button>
        </form>

        <div class="text-center mt-4">
            <p class="small mb-0 text-muted">Sudah punya akun? 
                <a href="<?= base_url('login_user'); ?>" class="auth-link">Login di sini</a>
            </p>
        </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <p class="text-muted" style="font-size: 0.8rem;">&copy; 2025 Koye Parcel Medan</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if (session()->getFlashdata('error')) : ?>
        Swal.fire({
            icon: 'error',
            title: 'Registrasi Gagal',
            text: '<?= session()->getFlashdata('error'); ?>',
            confirmButtonColor: '#F28123'
        });
    <?php endif; ?>
</script>

</body>
</html>