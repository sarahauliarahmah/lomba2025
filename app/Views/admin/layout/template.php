<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="<?= base_url('admin_assets/img/favicon.ico') ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <title>Admin Koye Parcel</title>

    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />

    <link href="<?= base_url('admin_assets/css/bootstrap.min.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('admin_assets/css/animate.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('admin_assets/css/light-bootstrap-dashboard.css?v=1.4.0') ?>" rel="stylesheet"/>
    <link href="<?= base_url('admin_assets/css/demo.css') ?>" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,700,300' rel='stylesheet' type='text/css'>
    <link href="<?= base_url('admin_assets/css/pe-icon-7-stroke.css') ?>" rel="stylesheet" />
</head>
<body>

<div class="wrapper">
    <div class="sidebar" data-color="green" data-image="<?= base_url('admin_assets/img/sidebar-2.jpg') ?>">
        <div class="sidebar-wrapper">
            <div class="logo">
                <a href="<?= base_url('admin') ?>" class="simple-text">
                    Admin Koye Parcel
                </a>
            </div>

            <ul class="nav">
                <li>
                    <a href="<?=  base_url('admin') ?>"> <i class="pe-7s-home"></i>
                        <p>Dashboard</p>
                    </a>
                <li>
                    <a href="<?= base_url('admin/dataparcel') ?>"> <i class="pe-7s-box2"></i>
                        <p>Daftar Parcel</p>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/datapesanan') ?>">
                        <i class="pe-7s-network"></i>
                        <p>Daftar Pesanan</p>
                    </a>
                </li>
                 <li>
                    <a href="<?= base_url('admin/datauser') ?>">
                        <i class="pe-7s-users"></i>
                        <p>Daftar User-Client</p>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('logout_admin') ?>"> <i class="pe-7s-power"></i>
                        <p>Log out</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-panel">
        <nav class="navbar navbar-default navbar-fixed">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navigation-example-2">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="<?=  base_url('admin') ?>">Dashboard</a>
                </div>
                <div class="collapse navbar-collapse">
                    <ul class="nav navbar-nav navbar-right">
                        <li>
                            <a href="<?= base_url('admin/akunadmin') ?>">
                                <p>Account: <?= session()->get('nama') ?></p> </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
        <!-- End Content -->

        <footer class="footer">
            <div class="container-fluid">
                <p class="copyright pull-right">
                    &copy; <script>document.write(new Date().getFullYear())</script> 
                    Sarah Aulia Rahmah & Thoriq Haqqi Adha.
                </p>
            </div>
        </footer>
    </div>
</div>

<script src="<?= base_url('admin_assets/js/jquery.3.2.1.min.js') ?>" type="text/javascript"></script>
<script src="<?= base_url('admin_assets/js/bootstrap.min.js') ?>" type="text/javascript"></script>
<script src="<?= base_url('admin_assets/js/chartist.min.js') ?>"></script>
<script src="<?= base_url('admin_assets/js/bootstrap-notify.js') ?>"></script>
<script src="<?= base_url('admin_assets/js/light-bootstrap-dashboard.js?v=1.4.0') ?>"></script>

<script>
    // Auto-hide alert
    window.setTimeout(function(){
        $('.alert').fadeTo(500,0).slideUp(500,function(){
            $(this).remove();
        });
    }, 1500);
</script>

</body>
</html>