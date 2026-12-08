<?php
include ("database.php");

session_start();
$message = "";

//register
if (isset($_POST["register_btn"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone_number"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($name) || empty($email) || empty($phone) || empty($password)) {

        $message = "Please fill in all fields.";
    }elseif ($confirm_password !== $password) {

        $message = "Passwords do not match.";

    }else {
        $check = $conn->prepare("SELECT id FROM profile WHERE email=? OR phone_number=?");
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $message = "This mobile number or email has already been registered.";

        } else {

            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
            $random_user = "User" . rand(1000, 9999);
            $stmt = $conn->prepare("INSERT INTO profile (name,phone_number,email,password,users,role) VALUES(?,?,?,?,?,'user')");
            $stmt->bind_param("sssss", $name, $phone, $email, $hashed_pass, $random_user);
            if ($stmt->execute()) {

                $message = "Your account has been created.";

            } else {

                $message = "There was an error creating your account." . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}

//login
if (isset($_POST["login_btn"])) {
    $login_identifier = trim($_POST["login_identifier"]);
    $login_password = trim($_POST["login_password"]);
    if (empty($login_identifier) || empty($login_password)) {
        $message = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id,name,password,role FROM profile WHERE email = ? OR phone_number = ? ");
        $stmt->bind_param("ss", $login_identifier, $login_identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();
            if (password_verify($login_password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === "admin") {

                    header("Location: admin_dashboard.php");
                    exit;
                } else {
                    header("Location: index.php");
                    exit;
                }
            } else {

                $message = "The password is incorrect.";
            }

        } else {

            $message = "No user found with this email or mobile number.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تست ثبت‌نام و ورود</title>
</head>
<body>

<!-- نمایش پیام‌های موفقیت یا خطا -->
<h2>پیام سیستم:</h2>
<p style="color: red;"><strong><?php echo $message; ?></strong></p>
<hr>

<!-- فرم ثبت نام -->
<h3>فرم ثبت نام</h3>
<form method="POST">
    <label>نام و نام خانوادگی:</label><br>
    <input type="text" name="name" required><br><br>

    <label>شماره موبایل:</label><br>
    <input type="text" name="phone_number" required><br><br>

    <label>ایمیل:</label><br>
    <input type="email" name="email" required><br><br>

    <label>رمز عبور:</label><br>
    <input type="password" name="password" required><br><br>
    <label>تکرار رمز عبور:</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <!-- دکمه ثبت نام -->
    <button type="submit" name="register_btn">ثبت نام</button>
</form>

<hr>

<!-- فرم ورود -->
<h3>فرم ورود</h3>
<form method="POST">
    <label>ایمیل یا شماره موبایل:</label><br>
    <input type="text" name="login_identifier" required><br><br>

    <label>رمز عبور:</label><br>
    <input type="password" name="login_password" required><br><br>

    <!-- دکمه ورود -->
    <button type="submit" name="login_btn">ورود</button>
</form>

</body>
</html>


