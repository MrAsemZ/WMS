<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'import';

/* =====SORT===== */
$allowedSort = ["import_id", "good_name", "branch_name", "quantity", "import_cost", "import_date"];

$sort = $_GET['sort'] ?? "import_date";
$order = $_GET['order'] ?? "desc";

if (!in_array($sort, $allowedSort)) {
    $sort = "import_date";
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
        IFNULL(SUM(import_cost), 0) AS total_cost,
        COUNT(*) AS total_operations
    FROM Imports
");
$stats = $statsQuery->fetch_assoc();


$sql = "
    SELECT 
        i.import_id,
        g.good_name,
        b.branch_name,
        i.quantity,
        i.import_cost,
        i.import_date
    FROM Imports i
    JOIN Goods g ON i.good_id = g.good_id
    JOIN Branches b ON i.branch_id = b.branch_id
";

$where = [];

if (!empty($search)) {
    $safeSearch = "%" . $connection->real_escape_string($search) . "%";
    $where[] = "(i.import_id LIKE '$safeSearch'
                OR g.good_name LIKE '$safeSearch'
                OR b.branch_name LIKE '$safeSearch')";
}

if (!empty($date)) {
    $safeDate = $connection->real_escape_string($date);
    $where[] = "DATE(i.import_date) = '$safeDate'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY $sort $order";

$imports = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الاستيراد</title>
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

        <h3 class="page-title">إدارة الاستيراد</h3>

        
        <div class="stats-cards">
            <div class="stat-card">
                <h6>إجمالي الكميات</h6>
                <p class="stat-value"><?= $stats['total_quantity'] ?></p>
            </div>

            <div class="stat-card">
                <h6>إجمالي المدفوع</h6>
                <p class="stat-value"><?= number_format($stats['total_cost'], 2) ?> JD</p>
            </div>

            <div class="stat-card">
                <h6>عدد العمليات</h6>
                <p class="stat-value"><?= $stats['total_operations'] ?></p>
            </div>
        </div>

        <!--SEARCH-->
        <form method="GET" class="search-form" style="margin: 20px 0; display:flex; gap:10px; flex-wrap:wrap;">

            <input 
                type="text" 
                name="search" 
                placeholder="ابحث بالرقم أو اسم الصنف أو الفرع..."
                value="<?= htmlspecialchars($search) ?>"
                style="flex:1; padding: 10px; border-radius: 8px; border: 1px solid #ccc;"
            >

            <input 
                type="date" 
                name="date"
                value="<?= htmlspecialchars($date) ?>"
                style="padding: 10px; border-radius: 8px; border: 1px solid #ccc;"
            >

            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">

            <button type="submit" class="btn-add" style="padding: 10px 18px;">
                بحث
            </button>

            <a href="import.php" class="btn-back" style="padding: 10px 18px;">
                إعادة ضبط
            </a>

        </form>

        <!--ADD IMPORT-->
        <a href="add_import.php" class="btn-add">إضافة عملية استيراد</a>

        <!-- IMPORT TABLE/list -->
        <table class="table-list">
            <thead>
                <tr>
                    <th><a href="?sort=import_id&order=<?= toggleOrder($sort,'import_id',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">#</a></th>
                    <th><a href="?sort=good_name&order=<?= toggleOrder($sort,'good_name',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الصنف</a></th>
                    <th><a href="?sort=branch_name&order=<?= toggleOrder($sort,'branch_name',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الفرع</a></th>
                    <th><a href="?sort=quantity&order=<?= toggleOrder($sort,'quantity',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">الكمية</a></th>
                    <th><a href="?sort=import_cost&order=<?= toggleOrder($sort,'import_cost',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">التكلفة</a></th>
                    <th><a href="?sort=import_date&order=<?= toggleOrder($sort,'import_date',$order) ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">التاريخ</a></th>
                </tr>
            </thead>

            <tbody>
            <?php if ($imports && $imports->num_rows > 0): ?>
                <?php while ($row = $imports->fetch_assoc()): ?>
                    <tr class="clickable-row" onclick="window.location='import_details.php?id=<?= $row['import_id'] ?>'">
                        <td><?= $row['import_id'] ?></td>
                        <td><?= $row['good_name'] ?></td>
                        <td><?= $row['branch_name'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= number_format($row['import_cost'], 2) ?> JD</td>
                        <td><?= $row['import_date'] ?></td>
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