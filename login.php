<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST['user'] ?? "");
    $passInput = trim($_POST['pass'] ?? "");

    if ($userInput == "") {
        $error_msg = "Username tidak boleh kosong!";
    } elseif ($passInput == "") {
        $error_msg = "Password tidak boleh kosong!";
    } else {
        $username = $userInput;
        $password = md5($passInput);

        try {
            $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $hasil = $stmt->get_result();
            $row = $hasil->fetch_assoc();
            $stmt->close();

            if (!empty($row)) {
                $_SESSION['username'] = $row['username'];
                header("location:admin.php");
                exit;
            } else {
                $error_msg = "Username atau password salah!";
            }
        } catch (mysqli_sql_exception $e) {
            $error_msg = "Tabel user belum tersedia di database webhammam. Jalankan SQL terlebih dahulu.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Rumah Hammam</title>
    <link rel="icon" href="img/RumahHammam-removebg-preview.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg-success-subtle">

  <div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
            <div class="card border-0 shadow rounded-5">
                <div class="card-body p-4">
                <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4 text-success"></i>
                <p class="fw-semibold mb-1">Rumah Hammam</p>
                <hr />
              </div>

              <?php if ($error_msg != ""): ?>
              <div class="alert alert-danger py-2 text-center small rounded-4" role="alert">
                <?= htmlspecialchars($error_msg) ?>
              </div>
              <?php endif; ?>

              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />

                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />

                <div class="text-center my-3 d-grid">
                  <button type="submit" class="btn btn-danger rounded-4 py-2">Login</button>
                </div>
              </form>
                </div>
            </div>
        </div>
    </div>
  </div>

    <script>
      document.getElementById("loginForm").addEventListener("submit", function(event) {
          const user = document.getElementById("user").value.trim();
          const pass = document.getElementById("pass").value.trim();

          if (user === "") {
              alert("Username tidak boleh kosong!");
              event.preventDefault();
              return;
          }

          if (pass === "") {
              alert("Password tidak boleh kosong!");
              event.preventDefault();
          }
      });
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>