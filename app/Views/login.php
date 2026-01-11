<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Koye Parcel</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
    
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #F28123;
            border-color: #F28123;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #d66d1a;
            border-color: #d66d1a;
            transform: translateY(-2px);
        }
        .auth-link {
            color: #F28123;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="text-center mb-4">
        <a href="<?= base_url('login_user'); ?>">
            <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Koye Parcel Logo" style="max-width: 180px;">
        </a>
    </div>
    
    <div class="card">
        <div class="card-body p-4">
            <h4 class="text-center mb-4 fw-bold">Login</h4>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <small><?= session()->getFlashdata('error'); ?></small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('ceklogin_user'); ?>" method="POST">
                <?= csrf_field(); ?> <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" required placeholder="Masukkan email" value="<?= old('email') ?>">
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" required placeholder="Masukkan password">
                    <div class="text-end mt-1">
                        <a href="#" class="auth-link small text-muted">Lupa password?</a>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold">Masuk Sekarang</button>
            </form>
            
            <div class="text-center mt-4">
                <p class="small mb-0">Belum punya akun? 
                    <a href="<?= base_url('/register_user'); ?>" class="auth-link">Daftar di sini</a>
                </p>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // SweetAlert untuk Error
    <?php if (session()->getFlashdata('error')) : ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Login',
            text: '<?= session()->getFlashdata('error'); ?>',
            confirmButtonColor: '#F28123'
        });
    <?php endif; ?>

    // SweetAlert untuk Success (Misal setelah register)
    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success'); ?>',
            confirmButtonColor: '#F28123'
        });
    <?php endif; ?>
</script>

</body>
</html>