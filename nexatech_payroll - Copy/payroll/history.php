<?php
/**
 * Payroll history viewer and payment processor
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}
require_once '../includes/header.php';
require_once '../includes/sidebar.php';


$message = null;
$error = false;

// Handle admin actions first (delete/edit transaction)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    try {
        $pdo = DatabaseConnection::connect();
        if ($action === 'delete' && !empty($_POST['payroll_id'])) {
            $pid = (int)$_POST['payroll_id'];
            $pdo->beginTransaction();
            try {
                $stmtDel = $pdo->prepare('DELETE FROM `payroll_transactions` WHERE `payroll_id` = :pid');
                $stmtDel->execute([':pid' => $pid]);
                $stmtLog = $pdo->prepare('INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)');
                $stmtLog->execute([':aid' => $_SESSION['admin_id'], ':msg' => 'Deleted transaction for payroll #' . $pid]);
                $pdo->commit();
                header('Location: history.php?deleted=1');
                exit();
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }
        }

        if ($action === 'edit' && !empty($_POST['payroll_id'])) {
            $pid = (int)$_POST['payroll_id'];
            $amount = (float)($_POST['amount_paid'] ?? 0.00);
            $status = in_array($_POST['status'] ?? '', ['Paid', 'Pending', 'Voided']) ? $_POST['status'] : 'Pending';
            $pdo->beginTransaction();
            try {
                $stmtUpd = $pdo->prepare('UPDATE `payroll_transactions` SET `amount_paid` = :amt, `status` = :st WHERE `payroll_id` = :pid');
                $stmtUpd->execute([':amt' => $amount, ':st' => $status, ':pid' => $pid]);
                $stmtLog = $pdo->prepare('INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)');
                $stmtLog->execute([':aid' => $_SESSION['admin_id'], ':msg' => 'Edited transaction for payroll #' . $pid . ' to ' . number_format($amount,2) . ' (' . $status . ')']);
                $pdo->commit();
                header('Location: history.php?edited=1');
                exit();
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }
        }
    } catch (Exception $e) {
        $error = true;
        $message = 'Action failed: ' . $e->getMessage();
    }
}

// Existing payment processing (if the POST was not an admin action)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    $employeeInternalId = (int)($_POST['employee_internal_id'] ?? 0);
    $bonuses = (float)($_POST['bonuses'] ?? 0.00);
    $incentives = (float)($_POST['incentives'] ?? 0.00);
    $deductions = (float)($_POST['deductions'] ?? 0.00);
    $bonusType = $_POST['bonus_type'] ?? 'none';
    $bonusLabel = trim($_POST['bonus_label'] ?? '');

    if ($employeeInternalId <= 0) {
        $error = true;
        $message = 'Invalid employee selection.';
    } else {
        try {
            $pdo = DatabaseConnection::connect();
            $stmtEmp = $pdo->prepare(
                'SELECT e.`full_name`, p.`base_salary` FROM `employees` e ' .
                'INNER JOIN `positions` p ON e.`position_id` = p.`position_id` ' .
                'WHERE e.`employee_internal_id` = :id LIMIT 1'
            );
            $stmtEmp->execute([':id' => $employeeInternalId]);
            $empData = $stmtEmp->fetch();

            if (!$empData) {
                throw new Exception('Employee not found.');
            }

            $baseSalary = (float)$empData['base_salary'];
            $grossSalary = $baseSalary + $bonuses + $incentives;
            $netSalary = $grossSalary - $deductions;
            $currentMonth = (int)date('m');
            $currentYear = (int)date('Y');

            $bonusDescription = 'None';
            if ($bonusType === 'christmas') {
                $bonusDescription = 'Christmas Bonus';
            } elseif ($bonusType === 'thirteenth') {
                $bonusDescription = '13th Month';
            } elseif ($bonusType === 'other' && $bonusLabel !== '') {
                $bonusDescription = $bonusLabel;
            }

            $pdo->beginTransaction();

            $insPayrollSql = 'INSERT INTO `payroll` (`employee_internal_id`, `admin_id`, `pay_period_month`, `pay_period_year`, `basic_salary`, `gross_salary`, `net_salary`) VALUES (:eid, :aid, :m, :y, :bsal, :gsal, :nsal)';
            $stmtInsPayroll = $pdo->prepare($insPayrollSql);
            $stmtInsPayroll->execute([
                ':eid'  => $employeeInternalId,
                ':aid'  => $_SESSION['admin_id'],
                ':m'    => $currentMonth,
                ':y'    => $currentYear,
                ':bsal' => $baseSalary,
                ':gsal' => $grossSalary,
                ':nsal' => $netSalary,
            ]);

            $payrollInsertedId = (int)$pdo->lastInsertId();

            $insAdjustmentsSql = 'INSERT INTO `payroll_adjustments` (`payroll_id`, `bonuses`, `incentives`, `deductions`) VALUES (:pid, :bon, :inc, :ded)';
            $stmtInsAdj = $pdo->prepare($insAdjustmentsSql);
            $stmtInsAdj->execute([
                ':pid' => $payrollInsertedId,
                ':bon' => $bonuses,
                ':inc' => $incentives,
                ':ded' => $deductions,
            ]);

            if ((isset($_POST['is_late']) && $_POST['is_late'] === '1') || (isset($_POST['is_absent']) && $_POST['is_absent'] === '1')) {
                $attendanceStatus = 'On-Time';
                if (isset($_POST['is_absent']) && $_POST['is_absent'] === '1') {
                    $attendanceStatus = 'Absent';
                } elseif (isset($_POST['is_late']) && $_POST['is_late'] === '1') {
                    $attendanceStatus = 'Late';
                }

                $finalAttendanceDate = !empty($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d');
                $lateHours = (float)($_POST['late_hours'] ?? 0.00);

                $insAttendanceSql = 'INSERT INTO `attendance` (`employee_internal_id`, `date`, `status`, `late_hours`) VALUES (:eid, :dt, :stat, :lh) ON DUPLICATE KEY UPDATE `status` = :stat, `late_hours` = :lh';
                $stmtInsAtt = $pdo->prepare($insAttendanceSql);
                $stmtInsAtt->execute([
                    ':eid'  => $employeeInternalId,
                    ':dt'   => $finalAttendanceDate,
                    ':stat' => $attendanceStatus,
                    ':lh'   => $lateHours,
                ]);
            }

            $insTransactionSql = 'INSERT INTO `payroll_transactions` (`payroll_id`, `amount_paid`, `status`) VALUES (:pid, :amt, "Paid")';
            $stmtInsTx = $pdo->prepare($insTransactionSql);
            $stmtInsTx->execute([
                ':pid' => $payrollInsertedId,
                ':amt' => $netSalary,
            ]);

            $logMsg = 'Paid ' . $empData['full_name'] . ' with net salary ₱' . number_format($netSalary, 2) . '.';
            if ($bonusDescription !== 'None') {
                $logMsg .= ' Bonus: ' . $bonusDescription . ' (₱' . number_format($bonuses, 2) . ').';
            }

            $insLogSql = 'INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)';
            $stmtInsLog = $pdo->prepare($insLogSql);
            $stmtInsLog->execute([
                ':aid' => $_SESSION['admin_id'],
                ':msg' => $logMsg,
            ]);

            $pdo->commit();
            header('Location: history.php?success=1');
            exit();
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = true;
            $message = 'Payment failed: ' . $e->getMessage();
        }
    }
}

$historyRows = [];
try {
    $pdo = DatabaseConnection::connect();
    $stmt = $pdo->query(
        'SELECT pr.`payroll_id`, e.`employee_id`, e.`full_name`, p.`position_name`, ' .
        'pr.`pay_period_month`, pr.`pay_period_year`, pr.`basic_salary`, pr.`gross_salary`, pr.`net_salary`, ' .
        'pa.`bonuses`, pa.`incentives`, pa.`deductions`, pt.`amount_paid`, pt.`status` AS tx_status, adm.`full_name` AS admin_name ' .
        'FROM `payroll` pr ' .
        'INNER JOIN `employees` e ON pr.`employee_internal_id` = e.`employee_internal_id` ' .
        'INNER JOIN `positions` p ON e.`position_id` = p.`position_id` ' .
        'LEFT JOIN `payroll_adjustments` pa ON pr.`payroll_id` = pa.`payroll_id` ' .
        'LEFT JOIN `payroll_transactions` pt ON pr.`payroll_id` = pt.`payroll_id` ' .
        'LEFT JOIN `admins` adm ON pr.`admin_id` = adm.`admin_id` ' .
        'ORDER BY pr.`payroll_id` DESC'
    );
    $historyRows = $stmt->fetchAll();
} catch (Exception $e) {
    die('Database error.');
}

// If admin requested to edit a specific transaction, load it for the edit form
$editRow = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $editId = (int)$_GET['edit'];
        $stmtEdit = $pdo->prepare(
            'SELECT pr.`payroll_id`, pt.`amount_paid`, pt.`status`, e.`full_name`, e.`employee_id` '
            . 'FROM `payroll` pr '
            . 'LEFT JOIN `payroll_transactions` pt ON pr.`payroll_id` = pt.`payroll_id` '
            . 'INNER JOIN `employees` e ON pr.`employee_internal_id` = e.`employee_internal_id` '
            . 'WHERE pr.`payroll_id` = :pid LIMIT 1'
        );
        $stmtEdit->execute([':pid' => $editId]);
        $editRow = $stmtEdit->fetch();
    } catch (Exception $e) {
        // ignore and proceed
    }
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto space-y-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Payroll History</h2>
            <p class="text-xs text-slate-500 font-medium">Review recent payroll transactions.</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="p-3 rounded text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                Payment processed successfully.
            </div>
        <?php elseif (isset($_GET['deleted'])): ?>
            <div class="p-3 rounded text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                Transaction deleted.
            </div>
        <?php elseif (isset($_GET['edited'])): ?>
            <div class="p-3 rounded text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                Transaction updated.
            </div>
        <?php elseif ($message): ?>
            <div class="p-3 rounded text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <?php if (!empty($editRow)): ?>
                <div class="p-4 border-b border-slate-100 bg-slate-50">
                    <form method="POST" class="flex items-end space-x-2 text-xs">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="payroll_id" value="<?= htmlspecialchars($editRow['payroll_id']); ?>">
                        <div class="flex-1">
                            <div class="text-sm font-semibold">Editing: <?= htmlspecialchars($editRow['employee_id'] . ' - ' . $editRow['full_name']); ?></div>
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500">Amount</label>
                            <input name="amount_paid" type="number" step="0.01" value="<?= number_format((float)($editRow['amount_paid'] ?? 0), 2, '.', ''); ?>" class="px-2 py-1 border rounded text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-500">Status</label>
                            <select name="status" class="px-2 py-1 border rounded text-sm">
                                <option value="Paid" <?= (isset($editRow['status']) && $editRow['status'] === 'Paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="Pending" <?= (isset($editRow['status']) && $editRow['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="Voided" <?= (isset($editRow['status']) && $editRow['status'] === 'Voided') ? 'selected' : ''; ?>>Voided</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="px-3 py-1 bg-teal-400 text-white rounded text-sm">Save</button>
                        </div>
                        <div>
                            <a href="history.php" class="px-3 py-1 bg-slate-100 text-slate-700 rounded text-sm">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider border-b border-slate-800">
                            <th class="p-4">Payroll ID</th>
                            <th class="p-4">Employee</th>
                            <th class="p-4">Position</th>
                            <th class="p-4">Period</th>
                            <th class="p-4 text-right">Net Pay</th>
                            <th class="p-4 text-right">Bonus</th>
                            <th class="p-4 text-right">Incentive</th>
                            <th class="p-4 text-right">Deductions</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Admin</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-xs text-slate-700 bg-white">
                        <?php if (empty($historyRows)): ?>
                            <tr>
                                <td colspan="10" class="p-8 text-center text-slate-400 font-medium">
                                    No payroll history found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($historyRows as $row): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-4 font-mono text-slate-400">#<?= htmlspecialchars($row['payroll_id']); ?></td>
                                    <td class="p-4 font-semibold text-slate-900"><?= htmlspecialchars($row['employee_id'] . ' - ' . $row['full_name']); ?></td>
                                    <td class="p-4 text-slate-700"><?= htmlspecialchars($row['position_name']); ?></td>
                                    <td class="p-4 text-slate-700"><?= htmlspecialchars($row['pay_period_month'] . '/' . $row['pay_period_year']); ?></td>
                                    <td class="p-4 text-right font-bold text-slate-900">₱<?= number_format((float)$row['net_salary'], 2); ?></td>
                                    <td class="p-4 text-right text-slate-700">₱<?= number_format((float)$row['bonuses'], 2); ?></td>
                                    <td class="p-4 text-right text-slate-700">₱<?= number_format((float)$row['incentives'], 2); ?></td>
                                    <td class="p-4 text-right text-slate-700">₱<?= number_format((float)$row['deductions'], 2); ?></td>
                                    <td class="p-4 font-bold text-teal-600"><?= htmlspecialchars($row['tx_status'] ?? 'Pending'); ?></td>
                                    <td class="p-4 text-slate-700"><?= htmlspecialchars($row['admin_name']); ?></td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-2">
                                            <a href="history.php?edit=<?= htmlspecialchars($row['payroll_id']); ?>" class="px-3 py-1 text-xs bg-slate-100 text-slate-700 rounded">Edit</a>
                                            <form method="POST" onsubmit="return confirm('Delete this transaction?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="payroll_id" value="<?= htmlspecialchars($row['payroll_id']); ?>">
                                                <button type="submit" class="px-3 py-1 text-xs bg-rose-500 text-white rounded">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php require_once '../includes/footer.php'; ?>
