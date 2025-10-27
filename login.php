<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stok Barang</title>
    <link
        rel="icon"
        href="assets/img/sbyzoo.ico"
        type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h4>Login Dept. Engineering & Project Development</h4>
                <h4>---- GARDENING ----</h4>
            </div>
            <div class="card-body">
                <?php
                session_start();
                if (isset($_SESSION['user'])) {
                    header("Location: index.php");
                    exit();
                }

                $conn = mysqli_connect("localhost", "u8773176_pd", "bonbin12345", "u8773176_pd");
                //$conn = mysqli_connect("localhost", "root", "", "u8773176_pd");

                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $username = mysqli_real_escape_string($conn, $_POST['username']);
                    $password = mysqli_real_escape_string($conn, $_POST['password']);

                    $query = "SELECT * FROM users WHERE username = '$username' AND password = MD5('$password')";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) == 1) {
                        $user = mysqli_fetch_assoc($result);
                        $_SESSION['user'] = [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'role' => $user['role']
                        ];
                        header("Location: index.php");
                        exit();
                    } else {
                        echo '<div class="alert alert-danger">Username atau password salah!</div>';
                    }
                }
                ?>
                <form method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        <div class="invalid-feedback">Username wajib diisi!</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="invalid-feedback">Password wajib diisi!</div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>

</html>