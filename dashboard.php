<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'dashboard';

/*STATISTICS*/
// Total imports
$q1 = $connection->query("SELECT IFNULL(SUM(quantity), 0) AS total_imported FROM Imports");
$totalImported = $q1->fetch_assoc()['total_imported'];

// Total exports
$q2 = $connection->query("SELECT IFNULL(SUM(quantity), 0) AS total_exported FROM Exports");
$totalExported = $q2->fetch_assoc()['total_exported'];

// Total expected profit
$q3 = $connection->query("SELECT IFNULL(SUM(expected_profit), 0) AS total_profit FROM Exports");
$totalProfit = $q3->fetch_assoc()['total_profit'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم | ملخص</title>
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

    <!--MAIN CONTENT-->
    <div class="main-content">

        <h3 class="page-title">ملخص | إحصائيات</h3>

        
        <div class="stats-cards">

            <div class="stat-card">
                <h6>إجمالي البضائع المستوردة</h6>
                <p class="stat-value"><?= $totalImported ?></p>
            </div>

            <div class="stat-card">
                <h6>إجمالي البضائع المصدرة</h6>
                <p class="stat-value"><?= $totalExported ?></p>
            </div>

            <div class="stat-card">
                <h6>صافي الربح المتوقع</h6>
                <p class="stat-value"><?= number_format($totalProfit, 2) ?> JD</p>
            </div>

        </div>

        <hr style="margin: 30px 0; border-color: #dee2e6;">

        <p class="summary-text" style="font-size: 1rem; color: #495057;">
            هذا الملخص يعرض إجمالي عمليات الاستيراد والتصدير وصافي الربح المتوقع
            بناءً على البيانات المدخلة في النظام.
        </p>

    </div>
</div>

		<?php include "includes/footer.php"; ?>


</body>
</html>

<!---------------------------------------------------------
--Warehouse Managment System Developed By A'sem Al-Zaghal--
----------مشروع إدارة المخازن برمجة عاصم الزغل-------------
---------------------------------------------------------->