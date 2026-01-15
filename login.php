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
    <title>Login</title>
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
            <h1 style="color: white;">Login</h1>
            <form method="post" style="display: flex; flex-direction: column; gap: 16px;">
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
                <button type="submit" name="login"
                    style="margin-top: 16px; padding: 8px 12px; font-weight: 600; cursor: pointer; font-size: 16px; background-color: #f7e600ff; color: black; stroke: none; outline: none;">Submit</button>
            </form>
            <p style="color: white;"><a style="color: white;" href="./register.php">Belum punya akun?</a></p>
        </div>
    </div>

    <?php
    include("./db_connection.php");

    if (isset($_POST["login"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $result = mysqli_query($koneksi, "SELECT * FROM user WHERE email = '$email'");

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row["password"])) {

                setcookie("user", $row["id"], time() + (86400 * 30), "/");

                echo "<script>
                        alert('Login Berhasil! Selamat datang.');
                        window.location.href = 'index.php';
                      </script>";
                exit;
            }
        }

        echo "<script>
                alert('Username atau Password salah!');
              </script>";
    }
    ?>
</body>

</html>