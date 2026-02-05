<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$branch_id = $_GET['id'] ?? null;
if (!$branch_id) {
    echo "Invalid branch ID";
    exit;
}

$stmt = $connection->prepare("
    SELECT b.branch_name, l.location_name
    FROM Branches b
    LEFT JOIN Locations l ON b.location_id = l.location_id
    WHERE b.branch_id = ?
");
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Branch not found";
    exit;
}
$branch = $result->fetch_assoc();
$stmt->close();


$stockResult = $connection->prepare("
    SELECT g.good_name, bs.quantity
    FROM BranchStock bs
    JOIN Goods g ON bs.good_id = g.good_id
    WHERE bs.branch_id = ?
");
$stockResult->bind_param("i", $branch_id);
$stockResult->execute();
$stock = $stockResult->get_result();
$stockResult->close();

$activePage = 'branches';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تفاصيل الفرع</title>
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

        <a href="branches.php" class="btn-back">⬅ العودة للفروع</a>

        <h3 class="page-title">تفاصيل الفرع: <?= $branch['branch_name'] ?></h3>
        <p class="branch-location"><strong>الموقع:</strong> <?= $branch['location_name'] ?? '-' ?></p>

        <h4 class="section-title">المخزون الحالي</h4>
        <table>
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>الكمية</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stock->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['good_name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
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