<?php
/**
 * System Core Navigation Panel Matrix
 */
declare(strict_types=1);
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

function isActiveLink(string $dir, string $page, string $current_dir, string $current_page): string {
    if ($current_dir === $dir && $current_page === $page) {
        return 'bg-slate-800 text-teal-400 border-l-4 border-teal-400';
    }
    return 'text-slate-400 hover:bg-slate-800 hover:text-slate-100 border-l-4 border-transparent';
}
?>
<aside class="w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0 z-20 border-t border-slate-800 shadow-xl hidden md:flex">
    <nav class="flex-1 py-6 space-y-1">
        <a href="../dashboard/overview.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('dashboard', 'overview.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Overview</span>
        </a>
        <a href="../employees/index.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('employees', 'index.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Employees</span>
        </a>
        <a href="../payroll/index.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('payroll', 'index.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Pay</span>
        </a>
        <a href="../payroll/history.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('payroll', 'history.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Transaction History</span>
        </a>
        <a href="../activity/index.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('activity', 'index.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Activity Log</span>
        </a>
        <a href="../admins/add.php" class="flex items-center px-6 py-3 transition-all duration-150 <?= isActiveLink('admins', 'add.php', $current_dir, $current_page); ?>">
            <span class="text-xs font-semibold tracking-wider uppercase">Add Admin</span>
        </a>
    </nav>
    <div class="p-4 border-t border-slate-800">
        <a href="../auth/logout.php" class="w-full flex items-center justify-center px-4 py-2 text-xs font-bold uppercase tracking-wider bg-rose-600 hover:bg-rose-700 text-white rounded transition-colors shadow">
            Logout
        </a>
    </div>
</aside>
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-slate-900 border-t border-slate-800 flex justify-around items-center h-14 z-40 text-[10px] uppercase tracking-tighter text-slate-400">
    <a href="../dashboard/overview.php" class="flex flex-col items-center justify-center py-1 flex-1 text-center font-bold">Overview</a>
    <a href="../employees/index.php" class="flex flex-col items-center justify-center py-1 flex-1 text-center font-bold">Employees</a>
    <a href="../payroll/index.php" class="flex flex-col items-center justify-center py-1 flex-1 text-center font-bold">Pay</a>
    <a href="../payroll/history.php" class="flex flex-col items-center justify-center py-1 flex-1 text-center font-bold">History</a>
    <a href="../auth/logout.php" class="flex flex-col items-center justify-center py-1 flex-1 text-center font-bold text-rose-400">Exit</a>
</nav>