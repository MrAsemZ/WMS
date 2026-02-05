<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'account';

$userId = $_SESSION['user_id'];
$error = '';
$success = '';


$stmt = $connection->prepare("SELECT username, company_name, company_address, company_email, company_phone, password FROM Users WHERE user_id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = $_POST['company_name'] ?? '';
    $company_address = $_POST['company_address'] ?? '';
    $company_email = $_POST['company_email'] ?? '';
    $company_phone = $_POST['company_phone'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    if (!$company_name || !$company_address || !$company_email) {
        $error = "يرجى تعبئة كل الحقول المطلوبة";
    } else {
        
        if ($new_password) {
            if (!$current_password || !password_verify($current_password, $user['password'])) {
                $error = "كلمة المرور الحالية غير صحيحة";
            } else {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $connection->prepare("
                    UPDATE Users
                    SET company_name=?, company_address=?, company_email=?, company_phone=?, password=?
                    WHERE user_id=?
                ");
                $stmt->bind_param("sssssi", $company_name, $company_address, $company_email, $company_phone, $password_hash, $userId);
            }
        } else {
            
            $stmt = $connection->prepare("
                UPDATE Users
                SET company_name=?, company_address=?, company_email=?, company_phone=?
                WHERE user_id=?
            ");
            $stmt->bind_param("ssssi", $company_name, $company_address, $company_email, $company_phone, $userId);
        }

        if (!$error) {
            if ($stmt->execute()) {
                $success = "تم تحديث بيانات الحساب بنجاح!";
                $user['company_name'] = $company_name;
                $user['company_address'] = $company_address;
                $user['company_email'] = $company_email;
                $user['company_phone'] = $company_phone;
            } else {
                $error = "حدث خطأ أثناء التحديث: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إعدادات الحساب</title>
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
        <h3 class="page-title">إعدادات الحساب</h3>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" class="form-container">

            <div class="form-group">
                <label>اسم الشركة *</label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>عنوان الشركة *</label>
                <input type="text" name="company_address" value="<?= htmlspecialchars($user['company_address'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني *</label>
                <input type="email" name="company_email" value="<?= htmlspecialchars($user['company_email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>هاتف الشركة</label>
                <input type="text" name="company_phone" value="<?= htmlspecialchars($user['company_phone'] ?? '') ?>">
            </div>

            <hr>

            <div class="form-group">
                <label>كلمة المرور الحالية (لتغيير كلمة المرور فقط)</label>
                <input type="password" name="current_password">
            </div>

            <div class="form-group">
                <label>كلمة المرور الجديدة</label>
                <input type="password" name="new_password">
            </div>

            <button type="submit" class="btn-submit">تحديث البيانات</button>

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