<?php
/**
 * Dynamic Administration Analytical Metrics Command Overview Control Dashboard
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

try {
    $pdo = DatabaseConnection::connect();

    // Metric 1 Calculation Engine: Total Active System Employees Registration Vectors
    $countEmp = $pdo->query("SELECT COUNT(*) FROM `employees` WHERE `status` = 'Active'")->fetchColumn();

    // Attendance State Calculators Pipeline Target Framework Processing Initialization Block
    // Target metrics evaluated using global current historical context data mapping arrays.
    $targetDate = '2026-05-29'; // Aligned explicitly with structural schema simulation matrix coordinates

    $stmtOnTime = $pdo->prepare("SELECT COUNT(*) FROM `attendance` WHERE `date` = :dt AND `status` = 'On-Time'");
    $stmtOnTime->execute([':dt' => $targetDate]);
    $countOnTime = (int)$stmtOnTime->fetchColumn();

    $stmtLate = $pdo->prepare("SELECT COUNT(*) FROM `attendance` WHERE `date` = :dt AND `status` = 'Late'");
    $stmtLate->execute([':dt' => $targetDate]);
    $countLate = (int)$stmtLate->fetchColumn();

    $stmtAbsent = $pdo->prepare("SELECT COUNT(*) FROM `attendance` WHERE `date` = :dt AND `status` = 'Absent'");
    $stmtAbsent->execute([':dt' => $targetDate]);
    $countAbsent = (int)$stmtAbsent->fetchColumn();

    $totalAttendanceRecords = $countOnTime + $countLate + $countAbsent;
    $percentageOnTime = $totalAttendanceRecords > 0 ? round(($countOnTime / $totalAttendanceRecords) * 100, 1) : 0.0;

    // Metric 4: Absolute verification validation index capturing unique internal payout distributions targeting active system configurations
    $currentMonth = (int)date('m');
    $currentYear = (int)date('Y');
    $stmtPaidThisMonth = $pdo->prepare("SELECT COUNT(DISTINCT `employee_internal_id`) FROM `payroll` WHERE `pay_period_month` = :m AND `pay_period_year` = :y");
    $stmtPaidThisMonth->execute([':m' => $currentMonth, ':y' => $currentYear]);
    $countPaidThisMonth = $stmtPaidThisMonth->fetchColumn();

} catch (PDOException $e) {
    die("Critical runtime tracking analytics matrix processing system component compilation exception.");
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Dashboard</h2>
            <p class="text-xs text-slate-500 font-medium">Quick overview of system metrics.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Employees</span>
                <span class="text-3xl font-extrabold text-slate-900 mt-2"><?= $countEmp; ?></span>
                <span class="text-[10px] font-medium text-teal-600 mt-1">Active Profiles Verified</span>
            </div>
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">On-Time %</span>
                <span class="text-3xl font-extrabold text-slate-900 mt-2"><?= $percentageOnTime; ?>%</span>
                <span class="text-[10px] font-medium text-slate-500 mt-1">Target Base Date Shift Metrics</span>
            </div>
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Late</span>
                <span class="text-3xl font-extrabold text-rose-600 mt-2"><?= $countLate; ?></span>
                <span class="text-[10px] font-medium text-rose-500 mt-1">Action Profiler Log Sync Flagged</span>
            </div>
            <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-sm flex flex-col justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Paid This Month</span>
                <span class="text-3xl font-extrabold text-emerald-600 mt-2"><?= $countPaidThisMonth; ?></span>
                <span class="text-[10px] font-medium text-emerald-600 mt-1">Current Calendar Processing Span</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Attendance Overview</h3>
            <div class="relative w-full h-64 sm:h-80 flex items-center justify-center">
                <canvas id="nexaTechAttendanceChart"></canvas>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const contextCanvas = document.getElementById('nexaTechAttendanceChart').getContext('2d');
    new Chart(contextCanvas, {
        type: 'bar',
        data: {
            labels: ['On-Time', 'Late', 'Absent'],
            datasets: [{
                label: 'Attendance',
                data: [<?= $countOnTime; ?>, <?= $countLate; ?>, <?= $countAbsent; ?>],
                backgroundColor: [
                    'rgba(20, 184, 166, 0.85)', // Teal
                    'rgba(225, 29, 72, 0.85)',  // Rose
                    'rgba(100, 116, 139, 0.85)' // Slate
                ],
                borderColor: [
                    'rgb(13, 148, 136)',
                    'rgb(190, 18, 60)',
                    'rgb(71, 85, 105)'
                ],
                borderWidth: 1.5,
                barThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: '#64748b', font: { family: 'ui-sans-serif, system-ui' } },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: { color: '#475569', font: { family: 'ui-sans-serif, system-ui', weight: '500', size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>