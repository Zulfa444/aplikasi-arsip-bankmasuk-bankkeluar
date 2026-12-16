<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <!-- memanggil css bootstrap -->
         <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet"/>
         <!-- memanggil css bootstrap icon -->
         <link href="bootstrap/icon/bootstrap-icons.min.css" rel="stylesheet">

         <!-- membuat css custom untuk mengatur supaya di tengah -->
          <style>
            body {
                background-color: #f8f9fa;
            }
            .login-container {
                margin-top: 100px;
            }
            .card {
                border: none;
                border-radius: 15px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }


          </style>

    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center login-container">
                <div class="col-md-5 col-lg-4">
                    <div class="card p-4">
                        <div class="card-body">
                            <h3 class="text-center mb-4 font-weight-bold" style="color: #1d1c1c">
                                <img src="img/logo.png" alt="Logo" style="width:auto; height:auto;" class="me-2"></img>
          <br/>
          <br/>
          Aplikasi Arsip

        </h3>
        <!-- tambahkan method dan action -->
        <form method="POST" action="login.php">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" 
            placeholder="Username" required oninvalid=
            "this.setCustomValidity('Mohon isi username Anda')"
            oninput="this.setCustomValidity('')">
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" name="password" 
              placeholder="Masukan password" required oninvalid=
              "this.setCustomValidity('Mohon isi password Anda')"
              oninput="this.setCustomCValidity('')">
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary btn-lg" style="background-color: #05ad29; border-color: #0ABF31; color: #f8f9fa">
                <i class="bi bi-box-arrow-in-right"></i> Login</button>
            </div>

            <div class="text-danger text-center mt-2">
              <?php
              
              if(isset($_GET['pesan'])) {
                 echo $_GET['pesan'];
                }
              ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>