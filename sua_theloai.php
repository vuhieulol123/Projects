<?php
require_once 'config.php';
$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_tls = $_POST['ma_tls'];
    $ten_tls = $_POST['ten_tls'];
    $mo_ta = $_POST['mo_ta'] ?: '0'; // Mặc định là '0' nếu không nhập mô tả

    $sql = "UPDATE the_loai_sach SET ten_tls = ?, mo_ta = ? WHERE ma_tls = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $ten_tls, $mo_ta, $ma_tls);

    if ($stmt->execute()) {
        header("Location: theloaisach.php?success=Cập nhật thể loại thành công");
    } else {
        echo "Lỗi: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>