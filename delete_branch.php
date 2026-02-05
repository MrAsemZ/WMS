<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_id = intval($_POST['branch_id']);

    $check = $connection->query("
        SELECT 
            (SELECT COUNT(*) FROM Imports WHERE branch_id = $branch_id) AS imports_count,
            (SELECT COUNT(*) FROM Exports WHERE branch_id = $branch_id) AS exports_count,
            (SELECT COUNT(*) FROM BranchStock WHERE branch_id = $branch_id) AS stock_count
    ");
    $result = $check->fetch_assoc();

    if ($result['imports_count'] > 0 || $result['exports_count'] > 0 || $result['stock_count'] > 0) {
        $_SESSION['error'] = "لا يمكن حذف الفرع! يوجد له عمليات استيراد/تصدير أو مخزون.";
    } else {
        $delete = $connection->query("DELETE FROM Branches WHERE branch_id = $branch_id");
        $_SESSION['success'] = $delete ? "تم حذف الفرع بنجاح ✅" : "حدث خطأ أثناء الحذف!";
    }

    header("Location: branches.php");
    exit;
}

/**********************************************************
**Warehouse Managment System Developed By A'sem Al-Zaghal**
**********مشروع إدارة المخازن برمجة عاصم الزغل*************
**********************************************************/

?>

