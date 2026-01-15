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
    <title>List Mahasiswa</title>
    <style>
        * {
            font-family: "Barlow", sans-serif;
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        table>thead>tr>th {
            padding: 8px 12px;
        }

        table>tbody>tr>td {
            padding: 8px 12px;
        }

        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            text-align: center;
            min-width: 300px;
        }

        .popup-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .popup-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-confirm {
            background-color: #dc3545;
            color: white;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-confirm:hover {
            background-color: #c82333;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>

    <?php
    if (!isset($_COOKIE["user"])) {
        header("Location: login.php");
        exit;
    }
    ?>

    <div
        style="display: flex; flex-direction: column; height: 100vh; align-items: center; justify-content: center; gap: 4rem">
        <div
            style="position: fixed; top: 0; left: 0; width: 100%; padding: 16px; background-color: #242424; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="color: white">TEKNOLOGI INFORMASI</h1>
            <div style="display: flex; gap: 1rem;">
                <a style="color: white; text-decoration: none; font-weight: 600;" href="index.php">Mahasiswa</a>
                <a style="color: white; text-decoration: none; font-weight: 400;" href="prodi.php">Prodi</a>
                <a style="color: white; text-decoration: none; font-weight: 400;" href="profile.php">Profile</a>
                <form method="post">
                    <button
                        style="color: white; text-decoration: none; font-weight: 400; background-color: transparent; stroke: none; outline: none; border: none; font-size: 16px; cursor: pointer;"
                        type="submit" name="logout">Logout</button>
                </form>
            </div>
        </div>

        <div style="display: flex; justify-content: center; flex-direction: column; margin: 6px auto; width: 750px;">
            <h1 style="text-align: center; margin-bottom: 16px;">LIST MAHASISWA</h1>

            <table border="1" cellspacing="0" style="text-align: center;">
                <thead style="background-color: black; color: #fafafa;">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nim</th>
                        <th>Nama Mahasiswa</th>
                        <th>Prodi</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <?php
                include('db_connection.php');

                $tampil = mysqli_query($koneksi, 'SELECT mahasiswa.*, prodi.nama_prodi FROM mahasiswa JOIN prodi ON mahasiswa.prodi_id = prodi.id');
                $no = 1;
                while ($data = mysqli_fetch_array($tampil)) {
                    ?>
                    <tbody>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $data['id']; ?></td>
                            <td><?php echo $data['nim']; ?></td>
                            <td><?php echo $data['nama_mhs']; ?></td>
                            <td><?php echo $data['nama_prodi']; ?></td>
                            <td><?php echo $data['tgl_lahir']; ?></td>
                            <td><?php echo $data['alamat']; ?></td>
                            <td>
                                <div style="display: flex; justify-content: space-between; gap: 10px;">
                                    <button
                                        style="background-color: #00d3bb; padding: 5px 15px; border-radius: 6px; border: none;">
                                        <a href="edit.php?id=<?php echo $data['id'] ?>"
                                            style="text-decoration: none; color:#1d232a;">Edit</a>
                                    </button>
                                    <button class="btn-delete"
                                        onclick="showDeletePopup(<?php echo $data['id']; ?>, '<?php echo addslashes($data['nama_mhs']); ?>')">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <?php
                    $no++;
                }
                ?>
            </table>
        </div>

        <div>
            <a style="text-decoration: none; background-color: #f7e600ff; color: black; padding: 12px 16px; border-radius: 9999px; font-weight: 600;"
                href="create.php">Tambah Mahasiswa</a>
        </div>
    </div>

    <div id="deletePopup" class="popup-overlay">
        <div class="popup-content">
            <h3>Konfirmasi Hapus</h3>
            <p id="popupMessage">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="popup-buttons">
                <button id="confirmDelete" class="popup-btn btn-confirm">Ya,Hapus</button>
                <button id="cancelDelete" class="popup-btn btn-cancel">Batal</button>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['logout'])) {
        setcookie("user", "", time() - 3600, "/");

        echo "<script>
                        alert('Logout Berhasil!');
                        window.location.href = 'login.php';
                      </script>";
        exit;
    }
    ?>

    <script>
        let studentIdToDelete = null;
        let deleteUrl = '';


        function showDeletePopup(id, name) {
            studentIdToDelete = id;

            document.getElementById('popupMessage').textContent =
                `Apakah Anda yakin ingin menghapus data "${name}"?`;

            document.getElementById('deletePopup').style.display = 'flex';

            deleteUrl = `hapus.php?id=${id}`;
        }

        function hideDeletePopup() {
            document.getElementById('deletePopup').style.display = 'none';
            studentIdToDelete = null;
        }

        document.getElementById('confirmDelete').addEventListener('click', function () {
            if (studentIdToDelete !== null) {
                window.location.href = deleteUrl;
            }
        });

        document.getElementById('cancelDelete').addEventListener('click', hideDeletePopup);

        document.getElementById('deletePopup').addEventListener('click', function (e) {
            if (e.target === this) {
                hideDeletePopup();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                hideDeletePopup();
            }
        });
    </script>

</body>

</html>