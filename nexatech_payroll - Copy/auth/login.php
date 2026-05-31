<?php
/**
 * High-Security Structural Access Verification Entry Gate File Engine
 */
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: ../dashboard/overview.php");
    exit();
}

$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($email && !empty($password)) {
        try {
            $pdo = DatabaseConnection::connect();
            $stmt = $pdo->prepare("SELECT * FROM `admins` WHERE `email` = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Regenerate Session Identifiers to block Hijack Vectors
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_email'] = $admin['email'];

                header("Location: ../dashboard/overview.php");
                exit();
            } else {
                $errorMessage = "Invalid administrative login credentials detected.";
            }
        } catch (PDOException $e) {
            $errorMessage = "System fault isolated during identity structural verification processing.";
        }
    } else {
        $errorMessage = "Please enter a valid administrative email address and password configuration.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaTech Solutions - Secure Administration Entry Gateway</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full flex items-center justify-center px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900">
    <div class="max-w-md w-full space-y-8 bg-slate-800/50 backdrop-blur-md p-8 rounded-xl border border-slate-700/50 shadow-2xl">
        <div class="text-center">
            <div class="mx-auto h-12 w-12 rounded-lg bg-teal-500 flex items-center justify-center font-black text-2xl text-slate-900 tracking-wider shadow-lg shadow-teal-500/20">NT</div>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-white">NexaTech Solutions</h2>
            <p class="mt-1 text-xs text-teal-400 uppercase tracking-widest font-semibold">Empowering Innovation Through People</p>
        </div>

        <?php if ($errorMessage): ?>
            <div class="p-3 bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-medium rounded text-center">
                <?= htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <form class="mt-6 space-y-4" action="login.php" method="POST">
            <div>
                <label for="email" class="block text-xs font-semibold uppercase text-slate-400 tracking-wider mb-1">Administrative Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded text-sm text-white focus:outline-none focus:border-teal-500 transition-colors" placeholder="name@nexatech.ph">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold uppercase text-slate-400 tracking-wider mb-1">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded text-sm text-white focus:outline-none focus:border-teal-500 transition-colors" placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs">
                <div class="flex items-center">
                    <input id="remember_me" name="remember_me" type="checkbox" class="h-4 w-4 bg-slate-900 border-slate-700 text-teal-500 rounded focus:ring-0 focus:ring-offset-0">
                    <label for="remember_me" class="ml-2 text-slate-400 select-none">Remember Me</label>
                </div>
                <a href="forgot_password.php" class="font-medium text-teal-400 hover:text-teal-300 transition-colors">Forgot Password?</a>
            </div>

            <button type="submit" class="w-full py-3 px-4 mt-2 text-sm font-bold uppercase tracking-wider text-slate-900 bg-teal-400 hover:bg-teal-300 rounded shadow-lg shadow-teal-500/10 transition-colors focus:outline-none">
                LOGIN
            </button>
        </form>
    </div>
</body>
</html>