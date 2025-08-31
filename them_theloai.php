<?php
require_once 'config.php';
$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_tls = $_POST['ten_tls'];
    $mo_ta = $_POST['mo_ta'] ?: '0'; // Mặc định là '0' nếu không nhập mô tả

    $sql = "INSERT INTO the_loai_sach (ten_tls, mo_ta) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $ten_tls, $mo_ta);

    if ($stmt->execute()) {
        header("Location: theloaisach.php?success=Thêm thể loại thành công");
    } else {
        echo "Lỗi: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>