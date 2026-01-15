<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <title>Register</title>
</head>

<style>
    * {
        font-family: "Barlow", sans-serif;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }
</style>

<body>
    <div style="width: 100%; min-height: 100vh; display: flex; justify-content: center; align-items: center;">
        <div
            style="border-radius: 10px; background-color: #1d232a; display: flex; flex-direction: column; gap: 32px; padding: 64px 32px; width: 100%; max-width: 500px;">
            <h1 style="color: white;">Register</h1>
            <form method="post" style="display: flex; flex-direction: column; gap: 16px;">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label for="name" style="color: white;">Nama Lengkap</label>
                    <input type="text" name="name" id="name" placeholder="Masukkan nama lengkap Anda"
                        style="padding: 8px 12px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label for="email" style="color: white;">Email</label>
                    <input type="email" name="email" id="email" placeholder="Masukkan email Anda"
                        style="padding: 8px 12px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label for="password" style="color: white;">Password</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password Anda"
                        style="padding: 8px 12px;">
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label for="password2" style="color: white;">Konfirmasi Password</label>
                    <input type="password" name="password2" id="password2"
                        placeholder="Masukkan konfirmasi password Anda" style="padding: 8px 12px;">
                </div>
                <button type="submit" name="register"
                    style="margin-top: 16px; padding: 8px 12px; font-weight: 600; cursor: pointer; font-size: 16px; background-color: #f7e600ff; color: black; stroke: none; outline: none;">Submit</button>
            </form>
        </div>
    </div>

    <?php
    include("./db_connection.php");

    if (isset($_POST["register"])) {
        $nama_lengkap = htmlspecialchars($_POST["name"]);
        $email = htmlspecialchars($_POST["email"]);
        $password = $_POST["password"];
        $passwordConfirm = $_POST["password2"];

        if (empty($nama_lengkap) || empty($email) || empty($password) || empty($passwordConfirm)) {
            echo "<script>alert('Semua kolom wajib diisi!');</script>";
        } else if ($password !== $passwordConfirm) {
            echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        } else {
            $checkQuery = "SELECT * FROM user WHERE nama_lengkap = '$nama_lengkap'";
            $result = mysqli_query($koneksi, $checkQuery);

            if (mysqli_num_rows($result) > 0) {
                echo "<script>alert('Username sudah terdaftar, gunakan yang lain!');</script>";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO user (nama_lengkap, email, password) VALUES ('$nama_lengkap', '$email', '$hashedPassword')";

                if (mysqli_query($koneksi, $sql)) {
                    echo "<script>
                            alert('Registrasi Berhasil!');
                            window.location.href = 'login.php';
                          </script>";
                } else {
                    echo "<script>alert('Registrasi Gagal: " . mysqli_error($koneksi) . "');</script>";
                }
            }
        }
    }
    ?>
</body>

</html>