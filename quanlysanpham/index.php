<?php 
session_start(); 

// Kiểm tra xem người dùng đã đăng nhập chưa
$is_logged_in = isset($_SESSION['user_email']);

// Nếu đã đăng nhập, áp dụng logic timeout 30 phút (1800 giây)
if ($is_logged_in) {
    if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
        session_unset(); 
        session_destroy(); 
        header("Location: login.php"); 
        exit;
    }
    $_SESSION['LAST_ACTIVITY'] = time();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex flex-col font-sans">
    <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Logo</h1>
        <nav class="space-x-6 text-gray-600">
            <a href="index.php" class="text-black font-medium">Trang Chủ</a>
            <?php if ($is_logged_in): ?>
                <a href="products/index.php" class="hover:text-black">Sản phẩm</a>
            <?php endif; ?>
            <a href="contact.php" class="hover:text-black">Liên Hệ</a>
            
            <?php if ($is_logged_in): ?>
                <a href="logout.php" class="text-red-500 hover:text-red-700 font-medium">Đăng Xuất</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($is_logged_in): ?>
        <main class="flex-grow flex flex-col items-center mt-16 px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Tổng Quan</h2>
            <p class="text-gray-600 mb-8">Xin chào, <span class="font-bold text-[#5c4cfc]"><?php echo htmlspecialchars($_SESSION['user_fullname'] ?? 'Bạn'); ?></span>!</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-4xl mb-8">
                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <h3 class="text-gray-600 font-medium mb-2">Số Sản Phẩm</h3>
                    <p class="text-4xl font-bold text-[#5c4cfc]">50</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <h3 class="text-gray-600 font-medium mb-2">Người Dùng</h3>
                    <p class="text-4xl font-bold text-[#5c4cfc]">120</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                    <h3 class="text-gray-600 font-medium mb-2">Đơn Hàng</h3>
                    <p class="text-4xl font-bold text-[#5c4cfc]">30</p>
                </div>
            </div>
            <a href="products/index.php" class="bg-[#5c4cfc] text-white px-8 py-3 rounded-md font-medium hover:bg-blue-700 transition">Quản Lý Sản Phẩm</a>
        </main>
    <?php else: ?>
        <main class="flex-grow flex flex-col items-center justify-center text-center px-4">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Chào Mừng Đến Với Web Quản Lý</h2>
            <p class="text-gray-600 mb-8 max-w-2xl">Đây là hệ thống quản lý sản phẩm nội bộ. Vui lòng đăng nhập hoặc đăng ký để truy cập vào bảng điều khiển.</p>
            <div class="space-x-4">
                <a href="register.php" class="bg-[#5c4cfc] text-white px-8 py-3 rounded-md font-medium hover:bg-blue-700 transition">Đăng Ký</a>
                <a href="login.php" class="bg-[#f0efff] text-[#5c4cfc] px-8 py-3 rounded-md font-medium hover:bg-gray-200 transition">Đăng Nhập</a>
            </div>
        </main>
    <?php endif; ?>

    <footer class="py-4 text-center text-gray-500 text-sm">
        &copy; 2025 - Bản quyền thuộc về (tên của bạn)
    </footer>
</body>
</html>