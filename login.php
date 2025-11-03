<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'db.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'users_model.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = UserModel::getByUsername($username);
    
    if ($user && md5($password) === $user['password']) {
        if ($user['status'] === 'nonaktif') {
            $error = 'Akun Anda tidak aktif';
        } else {
            session_start();
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['id_rt'] = $user['id_rt'];
            
            // Force change password untuk warga yang belum ganti password
            if ($user['role'] === 'warga' && (!isset($user['password_changed']) || $user['password_changed'] == 0)) {
                header('Location: /pr/warga/change_password.php');
                exit();
            }
            
            // Redirect berdasarkan role
            $routes = [
                'super_admin' => '/pr/super-admin/index.php',
                'ketua_rt' => '/pr/rt/index.php',
                'petugas_iuran' => '/pr/petugas/index.php',
                'warga' => '/pr/warga/index.php',
            ];
            
            header('Location: ' . ($routes[$user['role']] ?? '/pr/index.php'));
            exit();
        }
    } else {
        $error = 'Username atau password salah';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Iuran Perumahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Sistem Iuran Perumahan</h1>
            <p class="text-gray-600">Masuk ke akun Anda</p>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input
                    type="text"
                    name="username"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan username"
                />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan password"
                />
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
            >
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Default: username: <strong>admin</strong>, password: <strong>admin123</strong></p>
        </div>
    </div>
</body>
</html>

