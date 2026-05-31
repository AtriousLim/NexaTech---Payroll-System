<?php
/**
 * Operational Data Vector Mapping Interface Processing Module Layer
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$message = null;
$error = false;
try {
    $pdo = DatabaseConnection::connect();
    $positions = $pdo->query("SELECT p.`position_id`, p.`position_name`, p.`base_salary`, d.`department_name` FROM `positions` p INNER JOIN `departments` d ON p.`department_id` = d.`department_id` ORDER BY d.`department_name` ASC, p.`base_salary` DESC")->fetchAll();
} catch (PDOException $e) {
    die("Structural processing schema dependencies load disruption state traced.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $positionId = (int)($_POST['position_id'] ?? 0);
    $status = $_POST['status'] ?? 'Active';

    if (!empty($fullName) && $positionId > 0) {
        try {
            $pdo->beginTransaction();

            // Auto-compute an institutional alphanumeric serial token sequence index value parameter mapping
            $uidHex = strtoupper(bin2hex(random_bytes(3)));
            $generatedEmployeeID = "TT-" . date('Y') . "-" . $uidHex;

            $insStmt = $pdo->prepare("INSERT INTO `employees` (`employee_id`, `full_name`, `position_id`, `status`) VALUES (:eid, :fname, :pid, :stat)");
            $insStmt->execute([
                ':eid'   => $generatedEmployeeID,
                ':fname' => $fullName,
                ':pid'   => $positionId,
                ':stat'  => $status
            ]);

            // Track within auditing sequence context
            $logStmt = $pdo->prepare("INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)");
            $logStmt->execute([
                ':aid' => $_SESSION['admin_id'],
                ':msg' => "Added Employee structural metadata context trace profile targeted at entity name: " . $fullName
            ]);

            $pdo->commit();
            $message = "Employee added successfully.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = true;
            $message = "Database operational transaction validation processing error: " . $e->getMessage();
        }
    } else {
        $error = true;
        $message = "Please fill all fields.";
    }
}
?>
<main class="flex-1 overflow-y-auto p-6 bg-slate-50">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-6">
        <div>
            <h2 class="text-lg font-bold uppercase tracking-tight text-slate-900">Add Employee</h2>
            <p class="text-xs text-slate-500 font-medium">Create a new employee record.</p>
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
                <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Position</label>
                <select name="position_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                    <option value="">Select a position</option>
                    <?php foreach ($positions as $pos): ?>
                        <option value="<?= $pos['position_id']; ?>"><?= htmlspecialchars($pos['department_name'] . ' ➔ ' . $pos['position_name'] . ' (₱' . number_format((float)$pos['base_salary'], 2) . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Status</label>
                <select name="status" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="flex items-center justify-end space-x-3 pt-4">
                <a href="index.php" class="px-4 py-2 bg-slate-100 border border-slate-200 text-slate-700 rounded font-bold uppercase tracking-wider">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-teal-400 hover:bg-teal-300 text-slate-900 font-bold uppercase tracking-wider rounded shadow transition-colors">Save Employee</button>
            </div>
        </form>
    </div>
</main>
<?php require_once '../includes/footer.php'; ?>