<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <link rel="icon" type="admin_assets/image/png" href="<?= base_url()?>admin_assets/img/favicon.ico">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <title>Login - Admin Koye Parcel</title>

    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />

    <!-- Bootstrap core CSS -->
    <link href="<?= base_url()?>admin_assets/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Animation library for notifications -->
    <link href="<?= base_url()?>admin_assets/css/animate.min.css" rel="stylesheet"/>

    <!--  Light Bootstrap Table core CSS -->
    <link href="<?= base_url()?>admin_assets/css/light-bootstrap-dashboard.css?v=1.4.0" rel="stylesheet"/>

    <!--  Fonts and icons -->
    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300' rel='stylesheet' type='text/css'>
    <link href="<?= base_url()?>admin_assets/css/pe-icon-7-stroke.css" rel="stylesheet" />
    
    <style>
        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }
        .remember-me {
            display: flex;
            align-items: center;
        }
        .remember-me input {
            margin-right: 5px;
        }
        .forgot-password {
            text-align: right;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container" style="margin-top: 10%;">
    <div class="row justify-content-center">
        <div class="col-md-4 col-md-offset-4">
            <div class="card">
                <div class="header text-center">
                    <h4 class="title">Login Admin</h4>
                </div>
                <div class="content">

                    <?php if((session()->getFlashdata('pesan') !==NULL)){
                    echo session()->getFlashdata('pesan');
                    }?>
                    
                    <form method="POST" action="<?= base_url()?>ceklogin_admin">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="username" name="username" class="form-control" placeholder="Username" 
                                   value="<?= isset($_COOKIE['remember_username']) ? htmlspecialchars($_COOKIE['remember_username']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <div class="password-container">
                                <input type="password" name="password" id="password" class="form-control" placeholder="Password" 
                                       value="<?= isset($_COOKIE['remember_password']) ? htmlspecialchars($_COOKIE['remember_password']) : '' ?>" required>
                                <i class="toggle-password fa fa-eye" onclick="togglePassword()"></i>
                            </div>
                        </div>
                        
                        <div class="login-options">
                            <div class="remember-me">
                                <input type="checkbox" id="remember" name="remember" <?= isset($_COOKIE['remember_username']) ? 'checked' : '' ?>>
                                <label for="remember">Remember me</label>
                            </div>
                            <div class="forgot-password">
                                <a href="<?= base_url()?>forgot-password">Forgot Password?</a>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-info btn-fill btn-block">Login</button>
                        <div class="clearfix"></div>
                    </form>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger mt-2">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success mt-2">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Core JS Files -->
<script src="<?= base_url()?>admin_assets/js/jquery.3.2.1.min.js" type="text/javascript"></script>
<script src="<?= base_url()?>admin_assets/js/bootstrap.min.js" type="text/javascript"></script>
<script>
  // Auto-hide alerts after 1.5 seconds
  window.setTimeout(function(){
    $('.alert').fadeTo(500,0).slideUp(500,function(){
      $(this).remove();
    });
  },1500);

  // Toggle password visibility
  function togglePassword() {
    const passwordField = document.getElementById('password');
    const icon = document.querySelector('.toggle-password');
    
    if (passwordField.type === 'password') {
      passwordField.type = 'text';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      passwordField.type = 'password';
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  }
</script>
</body>
</html>