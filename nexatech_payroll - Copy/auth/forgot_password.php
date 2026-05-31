<?php
/**
 * Password Recovery Initiation Module Engine Entry Point Interface
 */
declare(strict_types=1);
require_once '../config/database.php';

$message = null;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($email) {
        try {
            $pdo = DatabaseConnection::connect();
            $stmt = $pdo->prepare("SELECT `admin_id` FROM `admins` WHERE `email` = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            
            if ($stmt->fetch()) {
                // Generate a highly secure random cryptotoken
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $insStmt = $pdo->prepare("INSERT INTO `password_resets` (`email`, `token`, `expires_at`) VALUES (:email, :token, :expires_at)");
                $insStmt->execute([
                    ':email'      => $email,
                    ':token'      => $token,
                    ':expires_at' => $expiry
                ]);

                // Local simulation output for testing
                $message = "Reset link generated:\n" . "URL: reset_password.php?token=" . $token;
            } else {
                $message = "If the email exists, you'll receive a reset link.";
            }
        } catch (PDOException $e) {
            $error = true;
            $message = "Database error.";
        }
    } else {
        $error = true;
        $message = "Please enter a valid email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full flex items-center justify-center px-4 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900">
    <div class="max-w-md w-full space-y-6 bg-slate-800 p-8 rounded-xl border border-slate-700 shadow-2xl">
        <div class="text-center">
            <h2 class="text-xl font-bold tracking-tight text-white uppercase">Reset Password</h2>
            <p class="text-xs text-slate-400 mt-1">Enter your admin email.</p>
        </div>

        <?php if ($message): ?>
            <div class="p-4 rounded text-xs font-mono break-all <?= $error ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'; ?>">
                <?= nl2br(htmlspecialchars($message)); ?>
            </div>
        <?php endif; ?>

        <form class="space-y-4" action="forgot_password.php" method="POST">
            <div>
                <label for="email" class="block text-xs font-semibold uppercase text-slate-400 mb-1">Target Account Email</label>
                <input id="email" name="email" type="email" required class="w-full px-4 py-2.5 bg-slate-900 border border-slate-700 rounded text-sm text-white focus:outline-none focus:border-teal-500" placeholder="admin@nexatech.ph">
            </div>
            <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-900 bg-teal-400 hover:bg-teal-300 rounded transition-colors">
                Send Reset Link
            </button>
        </form>
        <div class="text-center mt-4">
            <a href="login.php" class="text-xs text-slate-400 hover:text-white transition-colors">Return to Access Interface</a>
        </div>
    </div>
</body>
</html>