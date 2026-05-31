<?php
/**
 * Global Enterprise Administrative Operation Auditing Logging Tracking System Database Ledger Registry Interface View Engine Terminal
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

try {
    $pdo = DatabaseConnection::connect();
    $sql = "SELECT log.`activity_id`, log.`action_message`, log.`created_at`, adm.`full_name` AS `admin_name`
            FROM `activity_logs` log
            INNER JOIN `admins` adm ON log.`admin_id` = adm.`admin_id`
            ORDER BY log.`activity_id` DESC";
    $logs = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die("Database communication exceptions encountered processing core auditing log data tracking elements mapping files vectors sets.");
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto space-y-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Activity Logs</h2>
            <p class="text-xs text-slate-500 font-medium">Audit trail of system actions.</p>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider border-b border-slate-800">
                            <th class="p-4 w-24">Activity ID</th>
                            <th class="p-4 w-48">Admin</th>
                            <th class="p-4">Action</th>
                            <th class="p-4 w-32">Date</th>
                            <th class="p-4 w-32">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-mono text-[11px] text-slate-700 bg-white">
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-400 font-medium tracking-wide bg-slate-50/50">
                                    No activity logs found.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="p-4 font-bold text-slate-400">#LOG-<?= sprintf("%05d", $log['activity_id']); ?></td>
                                    <td class="p-4 font-sans font-bold text-slate-900"><?= htmlspecialchars($log['admin_name']); ?></td>
                                    <td class="p-4 text-xs font-sans text-slate-800 leading-relaxed break-all"><?= htmlspecialchars($log['action_message']); ?></td>
                                    <td class="p-4 text-slate-500"><?= date('Y-m-d', strtotime($log['created_at'])); ?></td>
                                    <td class="p-4 font-bold text-teal-600"><?= date('H:i:s', strtotime($log['created_at'])); ?></td>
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