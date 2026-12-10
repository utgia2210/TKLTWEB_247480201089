<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $servername = "localhost";
    $database = "quanlykhachsan";
    $username ="root";
    $password= "";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $socmnd = $_POST["socmnd"];
    $hoten = $_POST["hoten"];
    $diachi = $_POST["diachi"];
    $gioitinh = $_POST["gioitinh"];
    $sodienthoai = $_POST["sodienthoai"];

    if ($_POST["action"] == "Thêm") {

        $sql = "INSERT INTO khach_hang
        VALUES ('$socmnd', '$hoten', '$diachi', '$gioitinh', '$sodienthoai')";

        mysqli_query($conn, $sql);

    } 

    if ($_POST["action"] == "Sửa") {

        $sql = "UPDATE khach_hang SET
        HoTen='$hoten',
        DiaChi='$diachi',
        GioiTinh='$gioitinh',
        SDT='$sodienthoai'
        WHERE So_CMND='$socmnd'";

        mysqli_query($conn, $sql);

    }

    if ($_POST["action"] == "Xóa") {

        $sql = "DELETE FROM khach_hang
        WHERE So_CMND='$socmnd'";

        mysqli_query($conn, $sql);

    }
}




?>
</body>
</html>