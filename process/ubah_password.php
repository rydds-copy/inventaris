<?php
session_start();
include('../config/conn.php');
include('../config/function.php');

if (isset($_GET['act']) && decrypt($_GET['act']) === 'ganti_pass') {
    if (isset($_POST['ubah_pass'])) {

        // Ambil ID user dari session, bukan dari input form biar lebih aman
        $id_user = $_SESSION['id'];
        $password_baru = trim($_POST['password']);

        // Validasi password tidak kosong
        if (empty($password_baru)) {
            $_SESSION['error'] = "Password tidak boleh kosong.";
            header("Location: /sarpras");
            exit;
        }

        // Update password langsung
        $query = "UPDATE tb_user SET password = '$password_baru' WHERE id_user = '$id_user'";
        if (mysqli_query($con, $query)) {
            $_SESSION['success'] = "Password berhasil diubah.";
        } else {
            $_SESSION['error'] = "Gagal mengubah password.";
        }

        header("Location: /sarpras");
        exit;
    }
} else {
    header("HTTP/1.1 403 Forbidden");
    exit;
}
