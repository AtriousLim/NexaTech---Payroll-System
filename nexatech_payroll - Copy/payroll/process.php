<?php
/**
 * Process Pay Allocation Controller Dashboard Framework Processing UI Shell Module Core Setup Execution Block Setup Control Hub Context Panel
 */
declare(strict_types=1);
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

try {
    $pdo = DatabaseConnection::connect();
    $sql = "SELECT e.`employee_internal_id`, e.`employee_id`, e.`full_name`, p.`position_name`, p.`base_salary`
            FROM `employees` e
            INNER JOIN `positions` p ON e.`position_id` = p.`position_id`
            WHERE e.`status` = 'Active'
            ORDER BY p.`base_salary` DESC";
    $employees = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    die("Database access failure isolated during execution of payroll engine.");
}
?>
<main class="flex-1 overflow-y-auto p-6 pb-20 md:pb-6 bg-slate-50">
    <div class="max-w-7xl mx-auto space-y-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Payroll Disbursement</h2>
            <p class="text-xs text-slate-500 font-medium">Select an employee to set up pay.</p>
        </div>

        <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider border-b border-slate-800">
                            <th class="p-4">Employee ID</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Position</th>
                            <th class="p-4 text-right">Base Salary</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-xs">
                        <?php foreach ($employees as $emp): ?>
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4 font-mono font-bold text-slate-600"><?= htmlspecialchars($emp['employee_id']); ?></td>
                                <td class="p-4 font-semibold text-slate-900"><?= htmlspecialchars($emp['full_name']); ?></td>
                                <td class="p-4 font-medium text-slate-700"><?= htmlspecialchars($emp['position_name']); ?></td>
                                <td class="p-4 text-right font-mono font-bold text-slate-900">₱<?= number_format((float)$emp['base_salary'], 2); ?></td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center">
                                        <button class="px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider bg-teal-400 hover:bg-teal-300 text-slate-900 rounded shadow transition-all transform hover:scale-[1.01]" onclick="instantiatePayrollModal(<?= htmlspecialchars(json_encode($emp)); ?>)">
                                            Pay
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div id="payrollStructuralProcessingModal" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-50 items-center justify-center p-4 hidden flex">
    <div class="bg-white w-full max-w-lg rounded-xl border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150 flex flex-col">
        <div class="bg-slate-900 text-white p-4 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-teal-400">Pay Employee</h3>
                <p id="modalEmployeeHeaderLabelText" class="text-xs text-slate-400 font-mono mt-0.5"></p>
            </div>
            <button class="text-slate-400 hover:text-white font-bold text-lg focus:outline-none" onclick="terminateModalInterfaceDisplayEngineState()">&times;</button>
        </div>
        <form action="history.php" method="POST" class="p-6 space-y-4 text-xs overflow-y-auto">
            <input type="hidden" name="employee_internal_id" id="formFieldInternalID">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Base Salary</label>
                    <input type="text" id="formFieldBaseSalaryDisplay" readonly class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded text-slate-900 font-mono font-bold focus:outline-none">
                </div>
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Bonus Type</label>
                    <select id="bonusTypeSelection" name="bonus_type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500">
                        <option value="none">None</option>
                        <option value="christmas">Christmas Bonus</option>
                        <option value="thirteenth">13th Month</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            <div id="otherBonusNameContainer" class="hidden">
                <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Other Bonus Name</label>
                <input type="text" name="bonus_label" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 focus:outline-none focus:border-teal-500" placeholder="Describe the bonus">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Bonus Amount</label>
                    <input type="number" name="bonuses" step="0.01" value="0.00" min="0.00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 font-mono focus:outline-none focus:border-teal-500">
                </div>
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Incentives</label>
                    <input type="number" name="incentives" step="0.01" value="0.00" min="0.00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 font-mono focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-slate-400 font-bold uppercase tracking-wider mb-1">Deductions</label>
                    <input type="number" name="deductions" step="0.01" value="0.00" min="0.00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-slate-900 font-mono focus:outline-none focus:border-teal-500">
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded border border-slate-200/60 space-y-3">
                <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 border-b border-slate-200 pb-1">Attendance options</span>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center space-x-2 select-none font-medium text-slate-700">
                        <input type="checkbox" name="is_late" value="1" id="chkLateTrigger" class="rounded border-slate-300 text-teal-500 focus:ring-0 focus:ring-offset-0" onchange="toggleAttendanceInputFieldsVisibility()">
                        <span>Late</span>
                    </label>
                    <label class="flex items-center space-x-2 select-none font-medium text-slate-700">
                        <input type="checkbox" id="chkAbsentTrigger" name="is_absent" value="1" class="rounded border-slate-300 text-teal-500 focus:ring-0 focus:ring-offset-0" onchange="toggleAttendanceInputFieldsVisibility()">
                        <span>Absent</span>
                    </label>
                </div>

                <div id="conditionalLateInputContainer" class="grid grid-cols-2 gap-4 pt-2 hidden">
                    <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Attendance Date</label>
                        <input type="date" name="attendance_date" class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded text-slate-900 focus:outline-none font-mono">
                    </div>
                    <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Late Hours</label>
                        <input type="number" name="late_hours" step="0.01" value="0.00" min="0.00" class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded text-slate-900 font-mono focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-4 border-t border-slate-100">
                <button type="button" class="px-4 py-2 bg-slate-100 border border-slate-200 text-slate-700 rounded font-bold uppercase tracking-wider" onclick="terminateModalInterfaceDisplayEngineState()">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-teal-400 hover:bg-teal-300 text-slate-900 font-bold uppercase tracking-wider rounded shadow transition-all">Submit Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
const targetModal = document.getElementById('payrollStructuralProcessingModal');
const headerLabel = document.getElementById('modalEmployeeHeaderLabelText');
const internalIdField = document.getElementById('formFieldInternalID');
const baseSalaryField = document.getElementById('formFieldBaseSalaryDisplay');
const lateInputsBox = document.getElementById('conditionalLateInputContainer');
const bonusTypeSelect = document.getElementById('bonusTypeSelection');
const otherBonusNameContainer = document.getElementById('otherBonusNameContainer');

function instantiatePayrollModal(employeeDataPayloadContext) {
    headerLabel.innerText = `${employeeDataPayloadContext.full_name} [${employeeDataPayloadContext.employee_id}] — ${employeeDataPayloadContext.position_name}`;
    internalIdField.value = employeeDataPayloadContext.employee_internal_id;
    baseSalaryField.value = "₱" + parseFloat(employeeDataPayloadContext.base_salary).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    document.getElementById('chkLateTrigger').checked = false;
    document.getElementById('chkAbsentTrigger').checked = false;
    lateInputsBox.classList.add('hidden');
    bonusTypeSelect.value = 'none';
    otherBonusNameContainer.classList.add('hidden');
    targetModal.classList.remove('hidden');
}

function terminateModalInterfaceDisplayEngineState() {
    targetModal.classList.add('hidden');
}

function toggleAttendanceInputFieldsVisibility() {
    const isLate = document.getElementById('chkLateTrigger').checked;
    const isAbsent = document.getElementById('chkAbsentTrigger').checked;
    if (isLate || isAbsent) {
        lateInputsBox.classList.remove('hidden');
    } else {
        lateInputsBox.classList.add('hidden');
    }
}

bonusTypeSelect.addEventListener('change', function() {
    if (this.value === 'other') {
        otherBonusNameContainer.classList.remove('hidden');
    } else {
        otherBonusNameContainer.classList.add('hidden');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>