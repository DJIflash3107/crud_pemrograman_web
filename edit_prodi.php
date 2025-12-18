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

    $edit = mysqli_query($koneksi, "SELECT * FROM prodi WHERE id = $_GET[id]");
    $data = mysqli_fetch_array($edit);
    ?>

    <div style="display: flex; height: 100vh; justify-content: center; align-items: center; flex-direction: column;">
        <div style="margin: auto; background-color: #1d232a; width: 500px; padding: 12px 12px; border-radius: 6px; ">
            <form method="post">
                <h1 style="text-align: center; color:white;">Input Data Prodi</h1>
                <div style="display: flex; flex-direction: column; gap: 12px; padding: 16px">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="nama" style="color: white;">Nama Prodi</label>
                        <input type="text" name="nama" id="nama" placeholder="Masukkan Nama Prodi"
                            style="width: 100%; height: 32px;" value="<?php echo $data["nama_prodi"] ?>">
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="jenjang" style="color: white;">Jenjang</label>
                        <select name="jenjang" id="jenjang" style="height: 32px">
                            <option value="" disabled selected>Pilih Jenjang</option>
                            <option <?php if ($data["jenjang"] == "D2") {
                                echo "selected";
                            } ?> value="D2">D2</option>
                            <option <?php if ($data["jenjang"] == "D3") {
                                echo "selected";
                            } ?> value="D3">D3</option>
                            <option <?php if ($data["jenjang"] == "D4") {
                                echo "selected";
                            } ?> value="D4">D4</option>
                            <option <?php if ($data["jenjang"] == "S2") {
                                echo "selected";
                            } ?> value="S2">S2</option>
                        </select>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label for="keterangan" style="color: white;">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" placeholder="Masukkan keterangan"
                            rows="5"><?php echo $data["keterangan"]; ?></textarea>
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

        $update = mysqli_query($koneksi, "UPDATE prodi SET nama_prodi = '$_POST[nama]', jenjang = '$_POST[jenjang]', keterangan = '$_POST[keterangan]' WHERE id = $_GET[id]");

        if ($update) {
            echo "Terimakasih telah mengedit data prodi <br>";
            echo "<a href=prodi.php style='text-align:center;'>Tampilkan list prodi</a>";
        } else {
            echo "Proses edit data prodi gagal";
        }
    }
    ?>
</body>

</html>