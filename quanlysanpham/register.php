<?php 
session_start(); 
$error_msg = '';

// Xử lý khi người dùng submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        $error_msg = "Mật khẩu xác nhận không khớp!";
    } 
    // Chặn không cho đăng ký bằng email của admin
    elseif ($email === 'admin@gmail.com') {
        $error_msg = "Email này thuộc về hệ thống, bạn không thể đăng ký!";
    } 
    else {
        // Lấy danh sách tài khoản hiện có từ Cookie
        $users = isset($_COOKIE['users_db']) ? json_decode($_COOKIE['users_db'], true) : [];
        
        $is_exist = false;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $is_exist = true;
                break;
            }
        }

        if ($is_exist) {
            $error_msg = "Email này đã được đăng ký!";
        } else {
            $users[] = [
                'fullname' => $fullname,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            
            setcookie('users_db', json_encode($users), time() + (86400 * 30), "/");
            
            $_SESSION['flash_success'] = "Đăng ký thành công! Vui lòng đăng nhập.";
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f2f8f7] min-h-screen flex items-center justify-center py-10">
    <div class="bg-white p-10 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center mb-8">Đăng Ký</h2>
        
        <?php if ($error_msg): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Họ và Tên</label>
                <input type="text" name="fullname" required placeholder="Nhập họ tên" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" required placeholder="Nhập email" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Mật khẩu</label>
                <input type="password" name="password" required placeholder="Nhập mật khẩu" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" required placeholder="Xác nhận mật khẩu" class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#5c4cfc]">
            </div>
            <button type="submit" class="w-full bg-[#5c4cfc] text-white py-3 rounded-md font-medium hover:bg-blue-700 transition">Đăng Ký</button>
        </form>
        <div class="text-center mt-6 text-gray-600">
            <p>Đã có tài khoản? <a href="login.php" class="text-[#5c4cfc] hover:underline">Đăng Nhập</a></p>
            <p class="mt-2"><a href="reset-password.php" class="text-[#5c4cfc] hover:underline">Quên mật khẩu?</a></p>
        </div>
    </div>
</body>
</html>