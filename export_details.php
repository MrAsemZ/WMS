<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$export_id = $_GET['id'] ?? null;
if (!$export_id) {
    echo "Export not found";
    exit;
}

$stmt = $connection->prepare("
    SELECT 
        e.exports_id,
        g.good_name,
        b.branch_name,
        l.location_name,
        e.quantity,
        e.expected_profit,
        e.export_date
    FROM Exports e
    JOIN Goods g ON e.good_id = g.good_id
    JOIN Branches b ON e.branch_id = b.branch_id
    LEFT JOIN Locations l ON b.location_id = l.location_id
    WHERE e.exports_id = ?
");
$stmt->bind_param("i", $export_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Export not found";
    exit;
}

$export = $result->fetch_assoc();
$stmt->close();

$activePage = 'export';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تفاصيل التصدير</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <!--SIDEBAR-->
    <div class="sidebar">
        <h5 class="sidebar-title">لوحة التحكم</h5>
        <nav class="menu">
            <a href="dashboard.php" class="menu-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">ملخص</a>
			<a href="import.php" class="menu-item <?= $activePage === 'import' ? 'active' : '' ?>">الاستيراد</a>
			<a href="export.php" class="menu-item <?= $activePage === 'export' ? 'active' : '' ?>">التصدير</a>
			<a href="branches.php" class="menu-item <?= $activePage === 'branches' ? 'active' : '' ?>">الفروع</a>
			<a href="products.php" class="menu-item <?= $activePage === 'products' ? 'active' : '' ?>">الأصناف الموجودة</a>
			<a href="account_settings.php" class="menu-item <?= $activePage === 'account' ? 'active' : '' ?>">إعدادات الحساب</a>

		</nav>
        <a href="logout.php" class="menu-item logout">تسجيل الخروج</a>
    </div>

    <div class="main-content">
        <a href="export.php" class="btn-back">⬅ العودة للتصديرات</a>

        <h3 class="page-title">تفاصيل عملية التصدير #<?= $export['exports_id'] ?></h3>

        <table class="table-details">
            <tr><th>الصنف</th><td><?= $export['good_name'] ?></td></tr>
            <tr><th>الفرع</th><td><?= $export['branch_name'] ?></td></tr>
            <tr><th>الموقع</th><td><?= $export['location_name'] ?? '-' ?></td></tr>
            <tr><th>الكمية</th><td><?= $export['quantity'] ?></td></tr>
            <tr><th>الربح المتوقع</th><td><?= $export['expected_profit'] ?> JD</td></tr>
            <tr><th>تاريخ التصدير</th><td><?= $export['export_date'] ?></td></tr>
        </table>

    </div>
</div>

		<?php include "includes/footer.php"; ?>


</body>
</html>

<!---------------------------------------------------------
--Warehouse Managment System Developed By A'sem Al-Zaghal--
----------مشروع إدارة المخازن برمجة عاصم الزغل-------------
---------------------------------------------------------->