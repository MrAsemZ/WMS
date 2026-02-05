<?php
session_start();
require_once "config/db.php";

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['good_id'])) {
    $good_id = (int) $_POST['good_id'];

    // Check total quantity of the product across all branches
    $result = $connection->query("SELECT IFNULL(SUM(quantity),0) AS total_quantity FROM BranchStock WHERE good_id = $good_id");
    $row = $result->fetch_assoc();

    if ($row['total_quantity'] == 0) {
        // Safe to delete
        $delete = $connection->query("DELETE FROM Goods WHERE good_id = $good_id");
        $_SESSION['success'] = $delete ? "تم حذف الصنف بنجاح ✅" : "حدث خطأ أثناء الحذف! ⚠️";
    } else {
        $_SESSION['error'] = "لا يمكن حذف الصنف! كميته أكبر من 0 ⚠️";
    }
} else {
    $_SESSION['error'] = "رقم الصنف غير صالح ⚠️";
}

// Redirect back to products page
header("Location: products.php");
exit;

/**********************************************************
**Warehouse Managment System Developed By A'sem Al-Zaghal**
**********مشروع إدارة المخازن برمجة عاصم الزغل*************
**********************************************************/
