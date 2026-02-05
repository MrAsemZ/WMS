<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}


$import_id = $_GET['id'] ?? null;
if (!$import_id) {
    echo "معرف الإستيراد غير صالح";
    exit;
}


$stmt = $connection->prepare("
    SELECT 
        i.import_id,
        g.good_name,
        b.branch_name,
        l.location_name,
        p.place_name AS import_place,
        i.quantity,
        i.import_cost,
        i.import_date
    FROM Imports i
    JOIN Goods g ON i.good_id = g.good_id
    JOIN Branches b ON i.branch_id = b.branch_id
    LEFT JOIN Locations l ON b.location_id = l.location_id
    LEFT JOIN ImportPlaces p ON i.import_place = p.import_place_id
    WHERE i.import_id = ?
");
$stmt->bind_param("i", $import_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "عملية الإستيراد غير موجودة";
    exit;
}

$import = $result->fetch_assoc();
$stmt->close();

$activePage = 'import';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تفاصيل الإستيراد</title>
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

        <a href="import.php" class="btn-back">⬅ العودة للإستيرادات</a>

        <h3 class="page-title">تفاصيل عملية الإستيراد #<?= $import['import_id'] ?></h3>

        <table class="table-details">
            <tr>
                <th>الصنف</th>
                <td><?= $import['good_name'] ?></td>
            </tr>
            <tr>
                <th>الفرع</th>
                <td><?= $import['branch_name'] ?></td>
            </tr>
            <tr>
                <th>الموقع</th>
                <td><?= $import['location_name'] ?? '-' ?></td>
            </tr>
            <tr>
                <th>مكان الإستيراد</th>
                <td><?= $import['import_place'] ?? '-' ?></td>
            </tr>
            <tr>
                <th>الكمية</th>
                <td><?= $import['quantity'] ?></td>
            </tr>
            <tr>
                <th>التكلفة</th>
                <td><?= $import['import_cost'] ?> JD</td>
            </tr>
            <tr>
                <th>تاريخ الإستيراد</th>
                <td><?= $import['import_date'] ?></td>
            </tr>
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