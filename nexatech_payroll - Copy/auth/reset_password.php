<?php
/**
 * Secure State Realignment Target System Module Validation and Credential Override Implementation
 */
declare(strict_types=1);
require_once '../config/database.php';

$token = filter_input(INPUT_GET, 'token', FILTER_DEFAULT) ?? filter_input(INPUT_POST, 'token', FILTER_DEFAULT);
$message = null;
$error = false;
$validToken = false;
$emailTarget = '';

if (!$token) {
    die("Invalid or missing token.");
}

try {
    $pdo = DatabaseConnection::connect();
    $stmt = $pdo->prepare("SELECT `email` FROM `password_resets` WHERE `token` = :token AND `expires_at` > NOW() ORDER BY `created_at` DESC LIMIT 1");
    $stmt->execute([':token' => $token]);
    $resetRequest = $stmt->fetch();

    if ($resetRequest) {
        $validToken = true;
        $emailTarget = $resetRequest['email'];
    } else {
        $error = true;
        $message = "Invalid or expired token.";
    }
} catch (PDOException $e) {
    $error = true;
    $message = "Database error.";
}

if ($validToken && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($password) >= 8 && $password === $confirm_password) {
        try {
            $pdo->beginTransaction();
            
            // 1. Update Target Profile Database Authentication Parameters
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
            $updateStmt = $pdo->prepare("UPDATE `admins` SET `password` = :password WHERE `email` = :email");
            $updateStmt->execute([':password' => $hashedPassword, ':email' => $emailTarget]);

            // 2. Consume security parameters systematically from context registers
            $deleteStmt = $pdo->prepare("DELETE FROM `password_resets` WHERE `email` = :email");
            $deleteStmt->execute([':email' => $emailTarget]);

            $pdo->commit();
            $validToken = false; // Force view termination state
            $message = "Password updated. You can now log in.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = true;
            $message = "Failed to update password.";
        }
    } else {
        $error = true;
        $message = "Passwords must match and be at least 8 characters.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full flex items-center justify-center px-4 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900">
    <div class="max-w-md w-full space-y-6 bg-slate-800 p-8 rounded-xl border border-slate-700 shadow-2xl">
        <div class="text-center">
            <h2 class="text-xl font-bold tracking-tight text-white uppercase">Reset Password</h2>
        </div>

        <?php if ($message): ?>
            <div class="p-4 rounded text-xs font-semibold <?= $error ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'; ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($validToken): ?>
            <form class="space-y-4" action="reset_password.php" method="POST">
                <input type="hidden" name="token" value="<?= htmlspecialchars((string)$token); ?>">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase text-slate-400 mb-1">New Execution Password</label>
                    <input id="password" name="password" type="password" required class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded text-sm text-white focus:outline-none" placeholder="At least 8 characters">
                </div>
                <div>
                    <label for="confirm_password" class="block text-xs font-semibold uppercase text-slate-400 mb-1">Confirm Password</label>
                    <input id="confirm_password" name="confirm_password" type="password" required class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded text-sm text-white focus:outline-none">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-900 bg-teal-400 hover:bg-teal-300 rounded transition-colors">
                    Update Password
                </button>
            </form>
        <?php endif; ?>
        <div class="text-center">
            <a href="login.php" class="text-xs text-teal-400 hover:text-teal-300 transition-colors">Return to Access Dashboard</a>
        </div>
    </div>
</body>
</html>