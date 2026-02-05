<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';


$goods = $connection->query("SELECT good_id, good_name FROM Goods ORDER BY good_name");
$branches = $connection->query("SELECT branch_id, branch_name FROM Branches ORDER BY branch_name");
$places = $connection->query("SELECT import_place_id, place_name FROM ImportPlaces ORDER BY place_name");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $good_id = $_POST['good_id'] ?? null;
    $branch_id = $_POST['branch_id'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    $import_cost = $_POST['import_cost'] ?? null;
    $import_place = $_POST['import_place'] ?? null;

    if (!$good_id || !$branch_id || !$quantity || !$import_cost || !$import_place) {
        $error = "يرجى ملء جميع الحقول.";
    } else {
        $stmt = $connection->prepare("INSERT INTO Imports (good_id, branch_id, quantity, import_cost, import_place) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiidi", $good_id, $branch_id, $quantity, $import_cost, $import_place);

        if ($stmt->execute()) {
            
            $check = $connection->prepare("SELECT quantity FROM BranchStock WHERE good_id=? AND branch_id=?");
            $check->bind_param("ii", $good_id, $branch_id);
            $check->execute();
            $check->store_result();
            $check->bind_result($current_quantity);

            if ($check->num_rows > 0) {
                $check->fetch();
                $new_quantity = $current_quantity + $quantity;
                $update = $connection->prepare("UPDATE BranchStock SET quantity=? WHERE good_id=? AND branch_id=?");
                $update->bind_param("iii", $new_quantity, $good_id, $branch_id);
                $update->execute();
            } else {
                $insert_stock = $connection->prepare("INSERT INTO BranchStock (good_id, branch_id, quantity) VALUES (?, ?, ?)");
                $insert_stock->bind_param("iii", $good_id, $branch_id, $quantity);
                $insert_stock->execute();
            }

            $success = "تمت إضافة عملية الإستيراد بنجاح!";
        } else {
            $error = "حدث خطأ: " . $stmt->error;
        }

        $stmt->close();
    }
}

$activePage = 'import';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة عملية إستيراد</title>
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

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <a href="import.php" class="btn-back">⬅ العودة للإستيرادات</a>

        <h3 class="page-title">إضافة عملية إستيراد</h3>

        <?php if($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" class="form-container">

            <div class="mb-3">
                <label>الصنف</label>
                <select name="good_id" required>
                    <option value="">-- اختر الصنف --</option>
                    <?php while($row = $goods->fetch_assoc()): ?>
                        <option value="<?= $row['good_id'] ?>"><?= $row['good_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>الفرع</label>
                <select name="branch_id" required>
                    <option value="">-- اختر الفرع --</option>
                    <?php while($row = $branches->fetch_assoc()): ?>
                        <option value="<?= $row['branch_id'] ?>"><?= $row['branch_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>الكمية</label>
                <input type="number" name="quantity" required>
            </div>

            <div class="mb-3">
                <label>التكلفة</label>
                <input type="number" step="0.01" name="import_cost" required>
            </div>

            <div class="mb-3">
                <label>مكان الإستيراد</label>
                <select name="import_place" required>
                    <option value="">-- اختر المكان --</option>
                    <?php while($row = $places->fetch_assoc()): ?>
                        <option value="<?= $row['import_place_id'] ?>"><?= $row['place_name'] ?></option>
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