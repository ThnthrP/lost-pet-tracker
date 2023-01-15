<?php

session_start();
require_once "config/db.php";

if (isset($_POST["signup"])) {
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $user_address = $_POST["user_address"];
    $user_birth = $_POST["user_birth"];
    $user_tel = $_POST["user_tel"];
    $user_email = $_POST["user_email"];
    $password = $_POST["password"];
    $c_password = $_POST["c_password"];
    $user_role = "user";

    $bday = new DateTime($user_birth);
    $today = new DateTime(date("m.d.y"));
    $diff = $today->diff($bday);
    $user_age = $diff->y;

    // if (empty($fname)) {
    //     $_SESSION["error"] = "กรุณากรอกชื่อ";
    //     header("location: signup.php");
    // } else if (empty($lname)) {
    //     $_SESSION["error"] = "กรุณากรอกนามสกุล";
    //     header("location: signup.php");
    // } else if (empty($user_address)) {
    //     $_SESSION["error"] = "กรุณากรอกที่อยู่";
    //     header("location: signup.php");
    // } else if (empty($user_birth)) {
    //     $_SESSION["error"] = "กรุณากรอกวันเกิด";
    //     header("location: signup.php");
    // } else if (empty($user_tel)) {
    //     $_SESSION["error"] = "กรุณากรอกเบอร์โทรศัพท์";
    //     header("location: signup.php");
    // } else if (empty($user_email)) {
    //     $_SESSION["error"] = "กรุณากรอกอีเมล";
    //     header("location: signup.php");
    // } else if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    //     $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
    //     header("location: signup.php");
    // } else if (empty($password)) {
    //     $_SESSION["error"] = "กรุณากรอกรหัสผ่าน";
    //     header("location: signup.php");
    // } else if (strlen($_POST["password"]) > 20 || strlen($_POST["password"]) < 5) {
    //     $_SESSION["error"] = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
    //     header("location: signup.php");
    // } else if (empty($c_password)) {
    //     $_SESSION["error"] = "กรุณายืนยันรหัสผ่าน";
    //     header("location: signup.php");
    // } else if ($password != $c_password) {
    //     $_SESSION["error"] = "รหัสผ่านไม่ตรงกัน";
    //     header("location: signup.php");
    // } else {
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
        header("location: signup.php");
    } else if (strlen($_POST["password"]) > 20 || strlen($_POST["password"]) < 5) {
        $_SESSION["error"] = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
        header("location: signup.php");
    } else if ($password != $c_password) {
        $_SESSION["error"] = "รหัสผ่านไม่ตรงกัน";
        header("location: signup.php");
    } else {
        try {

            $check_email = $conn->prepare("SELECT user_email FROM user_group1 WHERE user_email = :user_email");
            $check_email->bindParam(":user_email", $user_email);
            $check_email->execute();
            $row = $check_email->fetch(PDO::FETCH_ASSOC);

            if ($row['user_email'] == $user_email) {
                $_SESSION["warning"] = "มีอีเมลนี้อยู่ในระบบแล้ว <a href='signin.php'>คลิกที่นี่</a> เพื่อเข้าสู่ระบบ";
                header("location: signup.php");
            } else if (!isset($_SESSION["error"])) {

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO user_group1(fname, lname, user_address, user_birth, user_age, user_tel, user_email, password, user_role) 
                                            VALUES(:fname, :lname, :user_address, :user_birth, :user_age, :user_tel, :user_email, :password, :user_role)");
                $stmt->bindParam(":fname", $fname);
                $stmt->bindParam(":lname", $lname);
                $stmt->bindParam(":user_address", $user_address);
                $stmt->bindParam(":user_birth", $user_birth);
                $stmt->bindParam(":user_age", $user_age);
                $stmt->bindParam(":user_tel", $user_tel);
                $stmt->bindParam(":user_email", $user_email);
                $stmt->bindParam(":password", $passwordHash);
                $stmt->bindParam(":user_role", $user_role);
                $stmt->execute();
                $_SESSION["success"] = "สมัครสมาชิกเรียบร้อยแล้ว! <a href='signin.php' class='alert-link'>คลิกที่นี่</a> เพื่อเข้าสู่ระบบ";

                header("location: signup.php");
            } else {
                $_SESSION["error"] = "มีบางอย่างผิดพลาด";
                header("location: signup.php");
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    
}

?>
