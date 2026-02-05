<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'products';

/* =====SORT===== */
$allowedSort = ["good_id", "good_name", "cost_per_unit", "total_quantity", "status"];
$sort = $_GET['sort'] ?? "good_name";
$order = $_GET['order'] ?? "asc";

if (!in_array($sort, $allowedSort)) $sort = "good_name";
$order = strtolower($order);
if ($order !== "asc" && $order !== "desc") $order = "asc";

function toggleOrder($currentSort, $clickedSort, $currentOrder) {
    return ($currentSort === $clickedSort) ? ($currentOrder === "asc" ? "desc" : "asc") : "asc";
}

/* =====SEARCH===== */
$search = trim($_GET['search'] ?? '');

if ($sort === "status") {
    $orderBy = "CASE 
                    WHEN IFNULL(SUM(bs.quantity),0) = 0 THEN 1
                    WHEN IFNULL(SUM(bs.quantity),0) <= 50 THEN 2
                    ELSE 3
                END $order";
} else {
    $orderBy = "$sort $order";
}

/* =====PRODUCTS LIST===== */
$query = "
    SELECT 
        g.good_id,
        g.good_name,
        g.cost_per_unit,
        IFNULL(SUM(bs.quantity),0) AS total_quantity,
        CASE 
            WHEN IFNULL(SUM(bs.quantity),0) = 0 THEN 'غير_متوفر'
            WHEN IFNULL(SUM(bs.quantity),0) <= 50 THEN 'قليل'
            ELSE 'متوفر'
        END AS status
    FROM Goods g
    LEFT JOIN BranchStock bs ON g.good_id = bs.good_id
";

if (!empty($search)) {
    $safeSearch = "%" . $connection->real_escape_string($search) . "%";
    $query .= " WHERE g.good_id LIKE '$safeSearch' OR g.good_name LIKE '$safeSearch'";
}

$query .= " GROUP BY g.good_id, g.good_name, g.cost_per_unit
            ORDER BY $orderBy";

$products = $connection->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الأصناف الموجودة</title>
<link rel="stylesheet" href="style.css">
<style>
/* Status badges */
.badge-status {
    padding: 4px 10px;
    border-radius: 6px;
    color: white;
    font-size: 0.9em;
}
.متوفر { background: #2ecc71; }
.قليل { background: #f39c12; }
.غير_متوفر { background: #e74c3c; }
</style>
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

        <h3 class="page-title">الأصناف الموجودة</h3>

        <!--SEARCH FORM-->
        <form method="GET" class="search-form" style="margin:20px 0; display:flex; gap:10px; flex-wrap:wrap;">
            <input 
                type="text" 
                name="search" 
                placeholder="ابحث برقم الصنف أو اسمه..."
                value="<?= htmlspecialchars($search) ?>"
                style="flex:1; padding: 10px; border-radius: 8px; border:1px solid #ccc;"
            >
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
            <button type="submit" class="btn-add" style="padding:10px 18px;">بحث</button>
            <a href="products.php" class="btn-back" style="padding:10px 18px;">إعادة ضبط</a>
        </form>

        <!--ADD / DELETE BUTTONS-->
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; align-items:center;">
            <a href="add_product.php" class="btn-add btn-success">إضافة صنف جديد</a>
            <button id="btn-delete-product" class="btn-add btn-danger" 
                style="background-color:#e74c3c; border:none; color:white; cursor:pointer;">
                حذف صنف
            </button>
        </div>

        <!--DELETE-->
        <div id="delete-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
            <div style="background:white; padding:20px; border-radius:10px; max-width:400px; width:90%;">
                <h4 style="margin-top:0;">حذف صنف</h4>
                <p>أدخل رقم الصنف المراد حذفه (يجب أن تكون كميته 0)</p>
                <form method="POST" action="delete_product.php" onsubmit="return confirm('هل أنت متأكد من حذف الصنف؟ هذا لا يمكن التراجع عنه!');">
                    <input type="number" name="good_id" placeholder="رقم الصنف" required 
                        style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ccc;">
                    <div style="display:flex; justify-content:space-between; gap:10px;">
                        <button type="submit" class="btn-add btn-danger" style="flex:1; padding:10px;">حذف</button>
                        <button type="button" id="close-modal" class="btn-add btn-secondary" style="flex:1; padding:10px;">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>

        <!--JS -->
        <script>
        const modal = document.getElementById('delete-modal');
        document.getElementById('btn-delete-product').addEventListener('click', () => modal.style.display = 'flex');
        document.getElementById('close-modal').addEventListener('click', () => modal.style.display = 'none');
        modal.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });
        </script>

        <!--SUCCESS / ERROR MESSAGES-->
        <?php if(isset($_SESSION['success'])): ?>
            <div style="background:#2ecc71; color:white; padding:15px; border-radius:8px; margin-bottom:20px;">
                <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php elseif(isset($_SESSION['error'])): ?>
            <div style="background:#e74c3c; color:white; padding:15px; border-radius:8px; margin-bottom:20px;">
                <?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- PRODUCTS TABLE/LIST -->
        <table class="table-list">
            <thead>
                <tr>
                    <th><a href="?sort=good_id&order=<?= toggleOrder($sort,'good_id',$order) ?>&search=<?= urlencode($search) ?>">#</a></th>
                    <th><a href="?sort=good_name&order=<?= toggleOrder($sort,'good_name',$order) ?>&search=<?= urlencode($search) ?>">اسم الصنف</a></th>
                    <th><a href="?sort=cost_per_unit&order=<?= toggleOrder($sort,'cost_per_unit',$order) ?>&search=<?= urlencode($search) ?>">سعر الوحدة</a></th>
                    <th><a href="?sort=total_quantity&order=<?= toggleOrder($sort,'total_quantity',$order) ?>&search=<?= urlencode($search) ?>">الكمية الإجمالية بكل الفروع</a></th>
                    <th><a href="?sort=status&order=<?= toggleOrder($sort,'status',$order) ?>&search=<?= urlencode($search) ?>">الحالة</a></th>
                </tr>
            </thead>
            <tbody>
            <?php if ($products && $products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): ?>
                    <tr class="clickable-row">
                        <td><?= $row['good_id'] ?></td>
                        <td><?= $row['good_name'] ?></td>
                        <td><?= number_format($row['cost_per_unit'],2) ?> JD</td>
                        <td><?= $row['total_quantity'] ?></td>
                        <td><span class="badge-status <?= $row['status'] ?>"><?= str_replace('_',' ',$row['status']) ?></span></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:20px;">لا توجد نتائج مطابقة</td>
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