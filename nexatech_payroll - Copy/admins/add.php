<?php
/**
 * Add Admin Administrative User Management Framework Interface Mapping Profile Vector Node Data Registry Configuration Settings Form Screen Module
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$message = null;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!empty($fullName) && $email && !empty($password)) {
        if ($password === $confirmPassword) {
            if (strlen($password) >= 8) {
                try {
                    $pdo = DatabaseConnection::connect();
                    $pdo->beginTransaction();

                    // Check if administrative profile uniqueness matches routing criteria targets parameter fields array
                    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM `admins` WHERE `email` = :email");
                    $checkStmt->execute([':email' => $email]);
                    
                    if ((int)$checkStmt->fetchColumn() === 0) {
                        // HIGH SECURITY BCRYPT ENCRYPTION ALIGNMENT STRUC COMPONENT SPECIFICATION:
                        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

                        $insAdminSql = "INSERT INTO `admins` (`full_name`, `email`, `password`) VALUES (:name, :email, :pass)";
                        $stmtInsAdmin = $pdo->prepare($insAdminSql);
                        $stmtInsAdmin->execute([
                            ':name'  => $fullName,
                            ':email' => $email,
                            ':pass'  => $hashedPassword
                        ]);

                        $logMsg = "Added Admin structural credentials parameters context index verification profile mapping coordinate node targeted at identity user resource name value variable configuration map pointer lookup element: " . $fullName . " (" . $email . ")";
                        $stmtLog = $pdo->prepare("INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)");
                        $stmtLog->execute([
                            ':aid' => $_SESSION['admin_id'],
                            ':msg' => $logMsg
                        ]);

                        $pdo->commit();
                        $message = "Admin added.";
                    } else {
                        $pdo->rollBack();
                        $error = true;
                        $message = "Email already in use.";
                    }
                } catch (Exception $e) {
                    if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
                    $error = true;
                    $message = "Database error: " . $e->getMessage();
                }
            } else {
                $error = true;
                $message = "Password must be at least 8 characters.";
            }
        } else {
            $error = true;
            $message = "Passwords do not match.";
        }
    } else {
        $error = true;
        $message = "Please fill all fields.";
    }
}

// Fetch all registered admins to satisfy dashboard requirement
try {
    $pdo = DatabaseConnection::connect();
    $adminsList = $pdo->query("SELECT `admin_id`, `full_name`, `email`, `created_at` FROM `admins` ORDER BY `admin_id` ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error retrieving administrative system registry arrays configuration maps parameters traces nodes entries elements.");
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-6 lg:col-span-1">
            <div>
                <h2 class="text-md font-bold uppercase tracking-tight text-slate-900">Add Admin</h2>
                <p class="text-xs text-slate-500 font-medium">Create a new admin account.</p>
            </div>

            <?php if ($message): ?>
                <div class="p-3 rounded text-xs font-semibold <?= $error ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'; ?>">
                    <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form action="add.php" method="POST" class="space-y-4 text-xs">
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="full_name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500" placeholder="Minimum 8 characters">
                </div>
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Confirm Password</label>
                    <input type="password" name="confirm_password" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-teal-400 hover:bg-teal-300 text-slate-900 font-bold uppercase tracking-wider rounded shadow transition-colors">
                    Add Admin
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden lg:col-span-2">
            <div class="p-4 bg-slate-900 border-b border-slate-800">
                <h3 class="text-xs font-bold uppercase tracking-wider text-teal-400">Admin accounts</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="p-3 w-16">Admin ID</th>
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Created At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700 bg-white">
                        <?php foreach ($adminsList as $admItem): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-3 font-mono font-bold text-slate-400">#ADM-<?= sprintf("%03d", $admItem['admin_id']); ?></td>
                                <td class="p-3 font-semibold text-slate-900"><?= htmlspecialchars($admItem['full_name']); ?></td>
                                <td class="p-3 font-mono text-slate-600"><?= htmlspecialchars($admItem['email']); ?></td>
                                <td class="p-3 text-slate-500 font-mono"><?= date('Y-m-d H:i', strtotime($admItem['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php require_once '../includes/footer.php'; ?>