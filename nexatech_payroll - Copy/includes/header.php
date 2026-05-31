<?php
/**
 * System Core Header View Shell Engine
 */
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaTech Solutions - Payroll</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="h-full font-sans antialiased text-slate-900 flex flex-col">
    <header class="bg-slate-900 text-white h-16 min-h-[4pt] px-6 flex items-center justify-between shadow-md z-30 shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded bg-teal-500 flex items-center justify-center font-bold text-slate-900 tracking-wider">NT</div>
            <div>
                <h1 class="text-md font-bold tracking-tight">NexaTech Solutions</h1>
                <p class="text-[10px] text-teal-400 font-medium tracking-widest uppercase hidden sm:block">Built for teams</p>
            </div>
        </div>
        <div class="flex items-center space-x-6 text-sm">
            <div class="hidden md:flex flex-col text-right">
                <span class="text-slate-200 font-medium"><?= htmlspecialchars($_SESSION['admin_name']); ?></span>
                <span class="text-[11px] text-slate-400 font-mono"><?= date('F j, Y'); ?></span>
            </div>
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
        </div>
    </header>
    <div class="flex flex-1 overflow-hidden relative">