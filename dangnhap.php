<?php
$servername = "localhost";
$database = "quanlykhachsan";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Không thể kết nối: " . mysqli_connect_error());
}

$tendangnhap = "";
$matkhau = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["tendangnhap"])) {
        $tendangnhap = $_POST["tendangnhap"];
    }

    if (isset($_POST["matkhau"])) {
        $matkhau = $_POST["matkhau"];
    }

    $sql = "SELECT * FROM tai_khoan 
            WHERE TEN_DANG_NHAP = '$tendangnhap' 
            AND MatKhau = '$matkhau'";

    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        header("Location: quanlykhachsan.html");
        exit();
    } else {
        echo "Đăng nhập thất bại!";
    }
}
?>