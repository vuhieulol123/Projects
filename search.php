<?php
require_once 'config.php';

// Hàm tạo breadcrumb
function generateBreadcrumb($pages = []) {
    $output = '<div class="breadcrumb">';
    $lastIndex = count($pages) - 1;
    foreach ($pages as $index => $page) {
        if ($index === $lastIndex) {
            // Phần tử cuối cùng là <span>
            $output .= '<span>' . htmlspecialchars($page['title']) . '</span>';
        } else {
            // Các phần tử trước đó là <a>
            $output .= '<a href="' . htmlspecialchars($page['url']) . '">' . htmlspecialchars($page['title']) . '</a>';
            // Thêm dấu phân cách sau <a>, trừ phần tử cuối
            if ($index < $lastIndex - 1) {
                $output .= '<span class="breadcrumb-separator"> > </span>';
            }
        }
    }
    $output .= '</div>';
    return $output;
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$conn = getConnection();
$search_results = [];
$isLoggedIn = isset($_SESSION['username']); // Kiểm tra đăng nhập giống index

// Hàm trích xuất phần trăm giảm giá từ nội dung khuyến mãi
function extractDiscountPercent($noi_dung) {
    if (preg_match('/Giảm\s*[:\s]*(\d+)%/', $noi_dung, $matches)) {
        return (int)$matches[1];
    }
    return 0;
}

// Xử lý tìm kiếm và lọc
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
$filter_genre = isset($_GET['genre']) ? $_GET['genre'] : '';

try {
    // Truy vấn để lấy sách dựa trên tìm kiếm và lọc
    $query = "
        SELECT 
            s.ma_sach, s.ten_sach, s.gia, s.link_sach, s.ma_dms, s.ma_tls,
            km.ten_km, km.noi_dung, km.tu_ngay, km.den_ngay, km.loai_km
        FROM sach s
        LEFT JOIN chi_tiet_khuyen_mai ctkm ON 
            (s.ma_sach = ctkm.ma_sach OR s.ma_dms = ctkm.ma_dms OR s.ma_tls = ctkm.ma_tls)
        LEFT JOIN khuyen_mai km ON ctkm.ma_km = km.ma_km
        WHERE (km.den_ngay >= CURDATE() OR km.den_ngay IS NULL OR km.ma_km IS NULL)
    ";

    // Thêm điều kiện tìm kiếm và lọc
    $conditions = [];
    if ($search_query) {
        $conditions[] = "s.ten_sach LIKE '%" . $conn->real_escape_string($search_query) . "%'";
    }
    if ($filter_category) {
        $conditions[] = "s.ma_dms = " . $conn->real_escape_string($filter_category);
    }
    if ($filter_genre) {
        $conditions[] = "s.ma_tls = " . $conn->real_escape_string($filter_genre);
    }
    if (!empty($conditions)) {
        $query .= " AND (" . implode(" OR ", $conditions) . ")";
    }

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();

    // Xử lý kết quả để chọn khuyến mãi tốt nhất cho mỗi sách
    $book_map = [];
    while ($row = $result->fetch_assoc()) {
        $ma_sach = $row['ma_sach'];
        if (!isset($book_map[$ma_sach])) {
            $book_map[$ma_sach] = [
                'ma_sach' => $row['ma_sach'],
                'ten_sach' => $row['ten_sach'],
                'gia' => $row['gia'],
                'link_sach' => $row['link_sach'],
                'original_price' => $row['gia'],
                'discount_percent' => 0,
                'ma_dms' => $row['ma_dms'],
                'ma_tls' => $row['ma_tls']
            ];
        }

        // Nếu có khuyến mãi, tính phần trăm giảm giá và chọn mức cao nhất
        if ($row['noi_dung']) {
            $discount = extractDiscountPercent($row['noi_dung']);
            if ($discount > $book_map[$ma_sach]['discount_percent']) {
                $book_map[$ma_sach]['discount_percent'] = $discount;
                $book_map[$ma_sach]['gia'] = round($row['gia'] * (1 - $discount / 100));
            }
        }
    }
    $search_results = array_values($book_map);

    // Debug: Hiển thị số lượng kết quả
    echo "<!-- Số lượng sách: " . count($search_results) . " -->";

} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    if (isset($stmt)) $stmt->close();
}

// Tạo mảng pages cho breadcrumb
$pages = [
    ['title' => 'Trang Chủ', 'url' => 'index.php']
];
if ($search_query) {
    $pages[] = ['title' => 'Kết Quả Tìm Kiếm: ' . htmlspecialchars($search_query), 'url' => ''];
} else {
    $pages[] = ['title' => 'Tất Cả Sách', 'url' => ''];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tất Cả Sách - Sách Xanh</title>
    <link rel="stylesheet" href="assets/styles/header.css">
    <link rel="stylesheet" href="assets/styles/footer.css">
    <link rel="stylesheet" href="assets/styles/search.css">
    <link rel="stylesheet" href="assets/styles/common.css">
    <link rel="icon" href="assets/images/Lai Xá Bookstore.png">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="search-results-container">
        <?php echo generateBreadcrumb($pages); ?>

        <h2 class="search-title">
            <?php
            if ($search_query) {
                echo "Kết Quả Tìm Kiếm: " . htmlspecialchars($search_query);
            } else {
                echo "Tất Cả Sách";
            }
            ?>
        </h2>

        <!-- Phần lọc -->
        <div class="filter-section">
            <form method="GET" action="">
                <?php if ($search_query): ?>
                    <input type="hidden" name="query" value="<?php echo htmlspecialchars($search_query); ?>">
                <?php endif; ?>
                <label for="category">Lọc theo danh mục:</label>
                <select name="category" id="category">
                    <option value="">Tất cả</option>
                    <?php
                    $category_stmt = $conn->prepare("SELECT ma_dms, ten_dms FROM danhmuc_sach");
                    $category_stmt->execute();
                    $category_result = $category_stmt->get_result();
                    while ($category = $category_result->fetch_assoc()) {
                        $selected = ($filter_category == $category['ma_dms']) ? 'selected' : '';
                        echo "<option value='{$category['ma_dms']}' $selected>{$category['ten_dms']}</option>";
                    }
                    $category_stmt->close();
                    ?>
                </select>

                <label for="genre">Lọc theo thể loại:</label>
                <select name="genre" id="genre">
                    <option value="">Tất cả</option>
                    <?php
                    $genre_stmt = $conn->prepare("SELECT ma_tls, ten_tls FROM the_loai_sach");
                    $genre_stmt->execute();
                    $genre_result = $genre_stmt->get_result();
                    while ($genre = $genre_result->fetch_assoc()) {
                        $selected = ($filter_genre == $genre['ma_tls']) ? 'selected' : '';
                        echo "<option value='{$genre['ma_tls']}' $selected>{$genre['ten_tls']}</option>";
                    }
                    $genre_stmt->close();
                    ?>
                </select>

                <button type="submit">Áp dụng</button>
            </form>
        </div>

        <?php if (!empty($search_results)): ?>
            <div class="search-results">
                <?php foreach ($search_results as $book): ?>
                    <div class="book-item">
                        <?php if ($book['link_sach']): ?>
                            <img src="<?php echo htmlspecialchars($book['link_sach']); ?>" alt="<?php echo htmlspecialchars($book['ten_sach']); ?>">
                        <?php endif; ?>
                        <h3>
                            <a href="detail.php?id=<?php echo $book['ma_sach']; ?>" class="book-name">
                                <?php echo htmlspecialchars($book['ten_sach']); ?>
                            </a>
                        </h3>
                        <div class="price">
                            <?php
                            if ($book['discount_percent'] > 0) {
                                echo '<span class="book-price">' . number_format($book['gia'], 0) . '₫</span>';
                                echo '<span class="book-old-price">' . number_format($book['original_price'], 0) . '₫</span>';
                                echo '<span class="discount-badge">-' . $book['discount_percent'] . '%</span>';
                            } else {
                                echo '<span class="book-price">' . number_format($book['gia'], 0) . '₫</span>';
                            }
                            ?>
                        </div>
                        <?php if ($isLoggedIn): ?>
                            <a href="cart.php?add=<?php echo $book['ma_sach']; ?>" class="buy-button">Mua ngay</a>
                        <?php else: ?>
                            <p class="login-required">Vui lòng <a href="login.php">đăng nhập</a> để mua sách.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-results">Không có sách nào phù hợp để hiển thị.</p>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>