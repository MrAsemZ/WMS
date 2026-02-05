<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'export';
$error = '';
$success = '';

$goods = $connection->query("SELECT good_id, good_name FROM Goods ORDER BY good_name");
$branches = $connection->query("SELECT branch_id, branch_name FROM Branches ORDER BY branch_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $good_id = $_POST['good_id'] ?? null;
    $branch_id = $_POST['branch_id'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    $expected_profit = $_POST['expected_profit'] ?? null;

    if (!$good_id || !$branch_id || !$quantity || !$expected_profit) {
        $error = "يرجى تعبئة كل الحقول";
    } else {
        $checkStock = $connection->prepare("SELECT quantity FROM BranchStock WHERE good_id=? AND branch_id=?");
        $checkStock->bind_param("ii", $good_id, $branch_id);
        $checkStock->execute();
        $result = $checkStock->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $current_quantity = $row['quantity'];

            if ($quantity > $current_quantity) {
                $error = "الكمية المطلوبة أكبر من المخزون الحالي ($current_quantity)";
            } else {
                $stmt = $connection->prepare("INSERT INTO Exports (good_id, branch_id, quantity, expected_profit) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $good_id, $branch_id, $quantity, $expected_profit);

                if ($stmt->execute()) {
                    $new_quantity = $current_quantity - $quantity;
                    $updateStock = $connection->prepare("UPDATE BranchStock SET quantity=? WHERE good_id=? AND branch_id=?");
                    $updateStock->bind_param("iii", $new_quantity, $good_id, $branch_id);
                    $updateStock->execute();
                    $updateStock->close();
                    $success = "تمت إضافة التصدير بنجاح!";
                } else {
                    $error = "خطأ في الإضافة: " . $stmt->error;
                }
                $stmt->close();
            }
        } else {
            $error = "لا يوجد مخزون للصنف في هذا الفرع";
        }
        $checkStock->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة تصدير</title>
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

        <a href="export.php" class="btn-back">⬅ العودة للتصديرات</a>

        <h3 class="page-title">إضافة تصدير جديد</h3>

        <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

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
                <label>الربح المتوقع</label>
                <input type="number" step="0.01" name="expected_profit" required>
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