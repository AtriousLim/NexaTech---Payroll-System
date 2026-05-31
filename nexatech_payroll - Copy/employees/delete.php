<?php
/**
 * Hard Purge Destruction Sequence Processor Database Operational Structural Component System File Engine Bridge
 */
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $pdo = DatabaseConnection::connect();
        $pdo->beginTransaction();

        // Trace internal descriptor attributes parameters configuration states map to generate granular accurate auditing trace files records metadata arrays properties targets strings before context detachment
        $stmtName = $pdo->prepare("SELECT `full_name` FROM `employees` WHERE `employee_internal_id` = :id LIMIT 1");
        $stmtName->execute([':id' => $id]);
        $empName = $stmtName->fetchColumn();

        if ($empName) {
            $delStmt = $pdo->prepare("DELETE FROM `employees` WHERE `employee_internal_id` = :id");
            $delStmt->execute([':id' => $id]);

            $logStmt = $pdo->prepare("INSERT INTO `activity_logs` (`admin_id`, `action_message`) VALUES (:aid, :msg)");
            $logStmt->execute([
                ':aid' => $_SESSION['admin_id'],
                ':msg' => "Deleted Employee identity reference structural tracking indices parameter dataset permanent drop executed targeting profile node name value: " . $empName
            ]);

            $pdo->commit();
        } else {
            $pdo->rollBack();
        }
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // Graceful isolation interface redirect when database checks fail due to constraints
        die("Transactional exception structural execution warning. Cannot truncate reference dependencies mapping nodes linked securely to active system calculations payroll distributions objects profiles arrays.");
    }
}

header("Location: index.php");
exit();