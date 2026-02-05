<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'export';

/* =====SORT===== */
$allowedSort = ["exports_id", "good_name", "branch_name", "quantity", "expected_profit", "export_date"];

$sort = $_GET['sort'] ?? "export_date";
$order = $_GET['order'] ?? "desc";

if (!in_array($sort, $allowedSort)) {
    $sort = "export_date";
}

$order = strtolower($order);
if ($order !== "asc" && $order !== "desc") {
    $order = "desc";
}

function toggleOrder($currentSort, $clickedSort, $currentOrder) {
    if ($currentSort === $clickedSort) {
        return $currentOrder === "asc" ? "desc" : "asc";
    }
    return "asc";
}

/* =====SEARCH===== */
$search = trim($_GET['search'] ?? '');
$date = trim($_GET['date'] ?? '');

/* =====STATISTICS===== */
$statsQuery = $connection->query("
    SELECT 
        IFNULL(SUM(quantity), 0) AS total_quantity,
        IFNULL(SUM(expected_profit), 0) AS total_profit,
        COUNT(*) AS total_operations
    FROM Exports
");
$stats = $statsQuery->fetch_assoc();

/* =====EXPORT LIST QUERY===== */
$sql = "
    SELECT 
        e.exports_id,
        g.good_name,
        b.branch_name,
        e.quantity,
        e.expected_profit,
        e.export_date
    FROM Exports e
    JOIN Goods g ON e.good_id = g.good_id
    JOIN Branches b ON e.branch_id = b.branch_id
";

$where = [];

if (!empty($search)) {
    $safeSearch = "%" . $connection->real_escape_string($search) . "%";
    $where[] = "(e.exports_id LIKE '$safeSearch'
                OR g.good_name LIKE '$safeSearch'
                OR b.branch_name LIKE '$safeSearch')";
}

if (!empty($date)) {
    $safeDate = $connection->real_escape_string($date);
    $where[] = "DATE(e.export_date) = '$safeDate'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY $sort $order";

$exports = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>التصدير</title>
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

        <h3 class="page-title">إدارة التصدير</h3>

        
        <div class="stats-cards">
            <div class="stat-card">
                <h6>إجمالي الكميات</h6>
                <p class="stat-value"><?= $stats['total_quantity'] ?></p>
            </div>
            <div class="stat-card">
                <h6>إجمالي الربح المتوقع</h6>
                <p class="stat-value"><?= number_format($stats['total_profit'], 2) ?> JD</p>
            </div>
            <div class="stat-card">
                <h6>عدد العمليات</h6>
                <p class="stat-value"><?= $stats['total_operations'] ?></p>
            </div>
        </div>

        <!--SEARCH-->
        <form method="GET" class="search-form" style="margin:20px 0; display:flex; gap:10px; flex-wrap:wrap;">

            <input 
                type="text" 
                name="search" 
                placeholder="ابحث بالرقم أو اسم الصنف أو الفرع..."
                value="<?= htmlspecialchars($search) ?>"
                style="flex:1; padding: 10px; border-radius: 8px; border:1px solid #ccc;"
            >

            <input 
                type="date" 
                name="date"
                value="<?= htmlspecialchars($date) ?>"
                style="padding: 10px; border-radius: 8px; border:1px solid #ccc;"
            >

            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">

            <button type="submit" class="btn-add" style="padding:10px 18px;">بحث</button>
            <a href="export.php" class="btn-back" style="padding:10px 18px;">إعادة ضبط</a>

        </form>

        <!--ADD BUTTON-->
        <a href="add_export.php" class="btn-add">إضافة عملية تصدير</a>

        <!--EXPORT LIST/TABLE-->
        <table class="table-list">
            <thead>
                <tr>
                    <th><a href="?sort=exports_id&order=<?= toggleOrder($sort,'exports_id',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">#</a></th>
                    <th><a href="?sort=good_name&order=<?= toggleOrder($sort,'good_name',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الصنف</a></th>
                    <th><a href="?sort=branch_name&order=<?= toggleOrder($sort,'branch_name',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الفرع</a></th>
                    <th><a href="?sort=quantity&order=<?= toggleOrder($sort,'quantity',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الكمية</a></th>
                    <th><a href="?sort=expected_profit&order=<?= toggleOrder($sort,'expected_profit',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الربح المتوقع</a></th>
                    <th><a href="?sort=export_date&order=<?= toggleOrder($sort,'export_date',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">التاريخ</a></th>
                </tr>
            </thead>
            <tbody>
            <?php if ($exports && $exports->num_rows > 0): ?>
                <?php while ($row = $exports->fetch_assoc()): ?>
                    <tr class="clickable-row" onclick="window.location='export_details.php?id=<?= $row['exports_id'] ?>'">
                        <td><?= $row['exports_id'] ?></td>
                        <td><?= $row['good_name'] ?></td>
                        <td><?= $row['branch_name'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= number_format($row['expected_profit'], 2) ?> JD</td>
                        <td><?= $row['export_date'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px;">
                        لا توجد نتائج مطابقة
                    </td>
                </tr>
            <?php endif; ?>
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

