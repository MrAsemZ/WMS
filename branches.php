<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'branches';

/* =====SORT===== */
$allowedSort = ["branch_id", "branch_name", "location_name"];

$sort = $_GET['sort'] ?? "branch_name";
$order = $_GET['order'] ?? "asc";

if (!in_array($sort, $allowedSort)) {
    $sort = "branch_name";
}

$order = strtolower($order);
if ($order !== "asc" && $order !== "desc") {
    $order = "asc";
}

function toggleOrder($currentSort, $clickedSort, $currentOrder) {
    if ($currentSort === $clickedSort) {
        return $currentOrder === "asc" ? "desc" : "asc";
    }
    return "asc";
}

/* =====SEARCH===== */
$search = trim($_GET['search'] ?? '');

/* =====STATISTICS===== */
$statsQuery = $connection->query("SELECT COUNT(*) AS total_branches FROM Branches");
$stats = $statsQuery->fetch_assoc();

$sql = "
    SELECT b.branch_id, b.branch_name, l.location_name
    FROM Branches b
    LEFT JOIN Locations l ON b.location_id = l.location_id
";

if (!empty($search)) {
    $safeSearch = "%" . $connection->real_escape_string($search) . "%";
    $sql .= " WHERE b.branch_id LIKE '$safeSearch' OR b.branch_name LIKE '$safeSearch' OR l.location_name LIKE '$safeSearch'";
}

$sql .= " ORDER BY $sort $order";
$branches = $connection->query($sql);
?>




<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>الفروع</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <!--Sidebar-->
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

        <h3 class="page-title">إدارة الفروع</h3>

        <div class="stat-card">
            <h6>إجمالي الفروع</h6>
            <p class="stat-value"><?= $stats['total_branches'] ?? 0 ?></p>
        </div>

        <!--SEARCH-->
        <form method="GET" class="search-form" style="margin:20px 0; display:flex; gap:10px; flex-wrap:wrap;">
            <input 
                type="text" 
                name="search" 
                placeholder="ابحث بالرقم، الاسم، أو الموقع..."
                value="<?= htmlspecialchars($search) ?>"
                style="flex:1; padding: 10px; border-radius: 8px; border:1px solid #ccc;"
            >
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
            <button type="submit" class="btn-add" style="padding:10px 18px;">بحث</button>
            <a href="branches.php" class="btn-back" style="padding:10px 18px;">إعادة ضبط</a>
        </form>

<!-- ADD / DELETE BUTTONS -->
<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; align-items:center;">
    <!-- Add Branch Button -->
    <a href="add_branch.php" class="btn-add btn-success">إضافة فرع جديد</a>
    
    <!-- Delete Branch Button -->
    <button id="btn-delete-branch" class="btn-add btn-danger" 
        style="background-color:#e74c3c; border:none; color:white; cursor:pointer;">
        حذف فرع
    </button>
</div>

<!--DELETE BRANCH-->
<div id="delete-branch-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    <div style="background:white; padding:20px; border-radius:10px; max-width:400px; width:90%;">
        <h4 style="margin-top:0;">حذف فرع</h4>
        <p>أدخل رقم الفرع المراد حذفه (تأكد أنه غير مرتبط بعمليات استيراد أو تصدير)</p>
        <form method="POST" action="delete_branch.php" onsubmit="return confirm('هل أنت متأكد من حذف الفرع؟ هذا لا يمكن التراجع عنه!');">
            <input type="number" name="branch_id" placeholder="رقم الفرع" required 
                style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ccc;">
            <div style="display:flex; justify-content:space-between; gap:10px;">
                <button type="submit" class="btn-add btn-danger" 
                    style="flex:1; padding:10px;">حذف</button>
                <button type="button" id="close-branch-modal" class="btn-add btn-secondary" 
                    style="flex:1; padding:10px;">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<!--JS-->
<script>
const branchModal = document.getElementById('delete-branch-modal');
document.getElementById('btn-delete-branch').addEventListener('click', () => branchModal.style.display = 'flex');
document.getElementById('close-branch-modal').addEventListener('click', () => branchModal.style.display = 'none');


branchModal.addEventListener('click', (e) => {
    if(e.target === branchModal) branchModal.style.display = 'none';
});
</script>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success" style="background-color:#2ecc71; color:white; padding:10px 15px; border-radius:8px; margin-bottom:15px;">
        <?= $_SESSION['success'] ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error" style="background-color:#e74c3c; color:white; padding:10px 15px; border-radius:8px; margin-bottom:15px;">
        <?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

        <!--Branch Table-->
        <table class="table-list">
            <thead>
                <tr>
                    <th>
                        <a href="?sort=branch_id&order=<?= toggleOrder($sort, 'branch_id', $order) ?>&search=<?= urlencode($search) ?>">#</a>
                    </th>
                    <th>
                        <a href="?sort=branch_name&order=<?= toggleOrder($sort, 'branch_name', $order) ?>&search=<?= urlencode($search) ?>">اسم الفرع</a>
                    </th>
                    <th>
                        <a href="?sort=location_name&order=<?= toggleOrder($sort, 'location_name', $order) ?>&search=<?= urlencode($search) ?>">الموقع</a>
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if ($branches && $branches->num_rows > 0): ?>
                    <?php while ($row = $branches->fetch_assoc()): ?>
                        <tr onclick="window.location='branch_details.php?id=<?= $row['branch_id'] ?>'" class="clickable-row">
                            <td><?= $row['branch_id'] ?></td>
                            <td><?= $row['branch_name'] ?></td>
                            <td><?= $row['location_name'] ?? '-' ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center; padding:20px;">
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