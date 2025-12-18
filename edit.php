<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Data</title>
</head>

<style>
    * {
        font-family: "Barlow", sans-serif;
    }
</style>

<body>

    <?php
    include('db_connection.php');

    $edit = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id = $_GET[id]");
    $data = mysqli_fetch_array($edit);
    ?>

    <div
        style="display: flex; height: 100vh; justify-content: center; align-items: center; flex-direction: column; gap: 16px;">
        <div style="margin: auto; background-color: #1d232a; width: 500px; padding: 12px 12px; border-radius: 6px; ">
            <form method="post">
                <h1 style="text-align: center; color:white;">Input Data Mahasiswa</h1>
                <div style="display: flex; flex-direction: column; gap: 12px; padding: 16px">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="nim" style="color: white;">Nim</label>
                        <input type="text" name="nim" id="nim" placeholder="Masukkan Nim Anda"
                            value="<?php echo $data["nim"] ?>" style="width: 100%; height: 32px;">
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="nama_mhs" style="color: white;">Nama</label>
                        <input type="text" name="nama_mhs" id="nama_mhs" placeholder="Masukkan Nama Anda"
                            value="<?php echo $data["nama_mhs"] ?>" style="width: 100%; height: 32px;">
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="tgl_lahir" style="color: white;">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir" style="width: 100%; height: 32px;"
                            value="<?php echo $data["tgl_lahir"] ?>">
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="alamat" style="color: white;">Alamat</label>
                        <input type="text" name="alamat" id="alamat" placeholder="Masukkan Alamat Anda"
                            value="<?php echo $data["alamat"] ?>" style="height: 32px; width: 100%;">
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="prodi" style="color: white;">Prodi</label>
                        <select name="prodi" id="prodi" style="height: 32px;">
                            <option value="" selected disabled>Pilih Prodi</option>
                            <?php
                            $res = mysqli_query($koneksi, "SELECT * FROM prodi");

                            while ($data_prodi = mysqli_fetch_array($res)) {
                                ?>
                                <option <?php if ($data_prodi["id"] == $data["prodi_id"]) {
                                    echo "selected";
                                } ?> value="<?php echo $data_prodi["id"] ?>"><?php echo $data_prodi["nama_prodi"] ?>
                                </option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div
                        style="display: flex; flex-direction: row; gap:12px; justify-content: space-between; margin-top: 16px; width: 100%">
                        <button type="submit" name="Submit"
                            style="background-color: #f7e600ff; color: black; font-weight: 600; border-radius: 99999px; cursor: pointer; padding: 8px 16px;">Submit</button>
                        <button type="reset" name="Reset"
                            style="background-color: #f7e600ff; color: black; font-weight: 600; border-radius: 99999px; margin-right: 12px; cursor: pointer; padding: 8px 16px;">Reset</button>
                    </div>
            </form>
        </div>
    </div>

    <?php

    if (isset($_POST['Submit'])) {

        $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nim = '$_POST[nim] ', nama_mhs = '$_POST[nama_mhs]', tgl_lahir = '$_POST[tgl_lahir]', alamat = '$_POST[alamat]', prodi_id = '$_POST[prodi]' WHERE id = $_GET[id]");

        if ($update) {
            echo "Terimakasih telah mengedit data mahasiswa <br>";
            echo "<a href=index.php style='text-align:center;'>Tampilkan list mahasiswa</a>";
        } else {
            echo "Proses edit data mahasiswa gagal";
        }
    }
    ?>
</body>

</html>