<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'products';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $good_name = trim($_POST['good_name'] ?? '');
    $cost_per_unit = $_POST['cost_per_unit'] ?? null;

    if (!$good_name || !$cost_per_unit) {
        $error = "يرجى إدخال اسم الصنف و السعر";
    } else {
        $stmt = $connection->prepare("INSERT INTO Goods (good_name, cost_per_unit) VALUES (?, ?)");
        $stmt->bind_param("sd", $good_name, $cost_per_unit);

        if ($stmt->execute()) {
            $success = "تمت إضافة الصنف بنجاح!";
        } else {
            $error = "خطأ في الإضافة: " . $stmt->error;
        }

        $stmt->close();
    }
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة صنف جديد</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

    <!--SIDEBAR-->
    <div class="sidebar">
        <h5 class="sidebar-title">لوحة التحكم</h5>
        <nav class="menu">
            <a href="dashboard.php" class="menu-item <?= $activePage==='dashboard'?'active':'' ?>">ملخص</a>
            <a href="import.php" class="menu-item <?= $activePage==='import'?'active':'' ?>">الاستيراد</a>
            <a href="export.php" class="menu-item <?= $activePage==='export'?'active':'' ?>">التصدير</a>
            <a href="branches.php" class="menu-item <?= $activePage==='branches'?'active':'' ?>">الفروع</a>
            <a href="products.php" class="menu-item <?= $activePage==='products'?'active':'' ?>">الأصناف الموجودة</a>
			<a href="account_settings.php" class="menu-item <?= $activePage === 'account' ? 'active' : '' ?>">إعدادات الحساب</a>
		</nav>
        <a href="logout.php" class="menu-item logout">تسجيل الخروج</a>
    </div>

    <div class="main-content">

        <!--BACK BUTTON-->
        <a href="products.php" class="btn-back">⬅ العودة للأصناف</a>

        <h3 class="page-title">إضافة صنف جديد</h3>

        <?php if($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" class="form-container">
            <div class="form-group">
                <label>اسم الصنف</label>
                <input type="text" name="good_name" class="input-field" required>
            </div>

            <div class="form-group">
                <label>السعر للوحدة (JD)</label>
                <input type="number" step="0.01" name="cost_per_unit" class="input-field" required>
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