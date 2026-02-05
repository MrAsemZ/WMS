<?php
session_start();
require_once "config/db.php";

function cleanInput($data) {
    return trim(strip_tags(stripslashes($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = cleanInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'الرجاء إدخال اسم المستخدم و كلمة المرور للإستمرار | Please enter username and password';
    } else {
        $statement = $connection->prepare("SELECT user_id, password FROM users WHERE username=?");
        $statement->bind_param("s", $username);
        $statement->execute();
        $result = $statement->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password == $user['password']) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $username;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'كلمة المرور غير صحيحة | Invalid password';
            }
        } else {
            $error = 'اسم المستخدم غير موجود | User not found';
        }
        $statement->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول | Login</title>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="login-container d-flex justify-content-center align-items-center vh-100">
    <div class="login-box p-4 shadow rounded">

        <h3 class="text-center mb-4">تسجيل الدخول | Login</h3>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mb-3">
                <label class="form-label">Username | اسم المستخدم</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password | كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>

        <div class="text-center">
            <a href="#" onclick="document.getElementById('contact-info').classList.toggle('d-none');">
                Forgot Password?
            </a>

            <div id="contact-info" class="mt-2 d-none text-start small">
                To reset your password, please contact us:<br>
                <strong>Phone:</strong> +962 799999999<br>
                <strong>Email:</strong>
                <a href="mailto:support@asem.com">support@asem.com</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<!---------------------------------------------------------
--Warehouse Managment System Developed By A'sem Al-Zaghal--
----------مشروع إدارة المخازن برمجة عاصم الزغل-------------
---------------------------------------------------------->