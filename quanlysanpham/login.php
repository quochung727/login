<?php 
session_start(); 
$error_msg = '';
$success_msg = '';

// Hiển thị thông báo đăng ký thành công nếu có
if (isset($_SESSION['flash_success'])) {
    $success_msg = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}

// Xử lý khi người dùng submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $is_logged_in = false;

    // 1. KIỂM TRA TÀI KHOẢN ADMIN MẶC ĐỊNH TRƯỚC
    if ($email === 'admin@gmail.com' && $password === '11111') {
        $is_logged_in = true;
        // Cấp quyền và thông tin cho admin
        $_SESSION['user_email'] = $email;
        $_SESSION['user_fullname'] = 'Quản Trị Viên';
        $_SESSION['role'] = 'admin'; // Có thể dùng biến này sau này để phân quyền
        $_SESSION['LAST_ACTIVITY'] = time();
    } 
    // 2. NẾU KHÔNG PHẢI ADMIN, KIỂM TRA TRONG COOKIE XEM CÓ TÀI KHOẢN NGƯỜI DÙNG KHÔNG
    else {
        $users = isset($_COOKIE['users_db']) ? json_decode($_COOKIE['users_db'], true) : [];
        foreach ($users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                $is_logged_in = true;
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_fullname'] = $user['fullname'];
                $_SESSION['LAST_ACTIVITY'] = time(); 
                break;
            }
        }
    }

    if ($is_logged_in) {
        // Chuyển hướng về index.php vì Dashboard đã được gộp vào đó
        header("Location: index.php");
        exit;
    } else {
        $error_msg = "Email hoặc mật khẩu không chính xác!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center mb-8">Đăng Nhập</h2>
        
        <?php if ($success_msg): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm text-center">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" required placeholder="Nhập email" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Mật khẩu</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <button type="submit" class="w-full bg-[#5c4cfc] text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">Đăng Nhập</button>
        </form>
        <div class="text-center mt-6 text-gray-600">
            <p>Chưa có tài khoản? <a href="register.php" class="text-[#5c4cfc] hover:underline">Đăng Ký</a></p>
            <p class="mt-2"><a href="reset-password.php" class="text-[#5c4cfc] hover:underline">Quên mật khẩu?</a></p>
        </div>
    </div>
</body>
</html>