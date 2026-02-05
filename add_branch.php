<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';


$locationsResult = $connection->query("SELECT location_id, location_name FROM Locations ORDER BY location_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_name = $_POST['branch_name'] ?? null;
    $location_id = $_POST['location_id'] ?? null;

    if (!$branch_name) {
        $error = "يرجى إدخال اسم الفرع";
    } else {
        $stmt = $connection->prepare("INSERT INTO Branches (branch_name, location_id) VALUES (?, ?)");
        $stmt->bind_param("si", $branch_name, $location_id);

        if ($stmt->execute()) {
            $success = "تمت إضافة الفرع بنجاح!";
        } else {
            $error = "خطأ في الإضافة: " . $stmt->error;
        }

        $stmt->close();
    }
}

$activePage = 'branches';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة فرع</title>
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

        <h3 class="page-title">إضافة فرع جديد</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="form-container">
            <div class="mb-3">
                <label>اسم الفرع</label>
                <input type="text" name="branch_name" required>
            </div>

            <div class="mb-3">
                <label>الموقع</label>
                <select name="location_id">
                    <option value="">-- اختر موقع --</option>
                    <?php while ($loc = $locationsResult->fetch_assoc()): ?>
                        <option value="<?= $loc['location_id'] ?>"><?= $loc['location_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn-add">إضافة</button>
        </form>

    </div>
</div>

		<?php include "includes/footer.php"; ?>


</body>
</html>

<!---------------------------------------------------------
--Warehouse Managment System Developed By A'sem Al-Zaghal--
----------مشروع إدارة المخازن برمجة عاصم الزغل-------------
---------------------------------------------------------->