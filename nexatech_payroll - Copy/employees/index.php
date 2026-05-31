<?php
/**
 * Real-time Active Employee Directory Registry System Profile Administration Matrix Node
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

try {
    $pdo = DatabaseConnection::connect();
    
    // REQUIREMENT EXPLICIT FOCUS CRITICAL VECTOR ALIGNMENT: 
    // Data extraction array processing framework operations sort explicitly by base salary values descending.
    $sql = "SELECT e.`employee_internal_id`, e.`employee_id`, e.`full_name`, e.`status`, 
                   p.`position_name`, p.`base_salary`, d.`department_name`
            FROM `employees` e
            INNER JOIN `positions` p ON e.`position_id` = p.`position_id`
            INNER JOIN `departments` d ON p.`department_id` = d.`department_id`
            ORDER BY p.`base_salary` DESC";
            
    $employees = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die("Data aggregation processing system engine execution error traced inside organizational architecture profiling components.");
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-950">Employee Directory</h2>
                <p class="text-xs text-slate-500 font-medium">List of employees sorted by salary.</p>
            </div>
            <a href="add.php" class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold tracking-wider text-slate-900 bg-teal-400 hover:bg-teal-300 uppercase rounded shadow transition-colors">
                Add Employee Data Profile
            </a>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider border-b border-slate-800">
                            <th class="p-4">Employee ID</th>
                            <th class="p-4">Full Name</th>
                            <th class="p-4">Department</th>
                            <th class="p-4">Position</th>
                            <th class="p-4 text-right">Salary</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-xs">
                        <?php if (empty($employees)): ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-400 font-medium tracking-wide bg-slate-50/50">
                                    No entity structural mapping profiles allocated within existing processing registry frames.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($employees as $emp): ?>
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="p-4 font-mono font-bold text-slate-600"><?= htmlspecialchars($emp['employee_id']); ?></td>
                                    <td class="p-4 font-semibold text-slate-900"><?= htmlspecialchars($emp['full_name']); ?></td>
                                    <td class="p-4 text-slate-600"><?= htmlspecialchars($emp['department_name']); ?></td>
                                    <td class="p-4 font-medium text-slate-700"><?= htmlspecialchars($emp['position_name']); ?></td>
                                    <td class="p-4 text-right font-mono font-bold text-slate-900">₱<?= number_format((float)$emp['base_salary'], 2); ?></td>
                                    <td class="p-4 text-center">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide <?= $emp['status'] === 'Active' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200'; ?>">
                                            <?= htmlspecialchars($emp['status']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center justify-center space-x-2 text-[10px] font-bold uppercase tracking-wider">
                                            <a href="edit.php?id=<?= $emp['employee_internal_id']; ?>" class="px-2.5 py-1 text-blue-600 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded transition-colors">Modify</a>
                                            <a href="delete.php?id=<?= $emp['employee_internal_id']; ?>" class="px-2.5 py-1 text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded transition-colors" onclick="return confirm('Confirm permanent data exclusion purge sequence from memory registers targeting selected entity?');">Purge</a>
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