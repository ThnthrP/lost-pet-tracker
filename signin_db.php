<?php

    session_start();
    require_once "config/db.php";

    if (isset($_POST["signin"])) {
        $user_email = $_POST["user_email"];
        $password = $_POST["password"];
        
        if (empty($user_email)) {
            $_SESSION["error"] = "กรุณากรอกอีเมล";
            header("location: signin.php");
        } else if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
            header("location: signin.php");
        } else if (empty($password)) {
            $_SESSION["error"] = "กรุณากรอกรหัสผ่าน";
            header("location: signin.php");
        } else if (strlen($_POST["password"]) > 20 || strlen($_POST["password"]) < 5 ) {
            $_SESSION["error"] = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
            header("location: signin.php");
        } else {
            try {

                $check_data = $conn->prepare("SELECT * FROM user_group1 WHERE user_email = :user_email");
                $check_data->bindParam(":user_email", $user_email);
                $check_data->execute();
                $row = $check_data->fetch(PDO::FETCH_ASSOC);

                if ($check_data->rowCount() > 0) {

                    if ($user_email == $row["user_email"]) {
                        if (password_verify($password, $row["password"])) {
                            if ($row["user_role"] == "admin") {
                                $_SESSION["admin_login"] = $row["user_id"];
                                header("location: admin.php");
                            } else {
                                $_SESSION["user_login"] = $row["user_id"];
                                header("location: user.php");
                            }
                        } else {
                            $_SESSION["error"] = "รหัสผ่านผิด";
                            header("location: signin.php");
                        }
                    } else {
                        $_SESSION["error"] = "อีเมลผิด";
                        header("location: signin.php");
                    }
                } else {
                    $_SESSION["error"] = "ไม่มีข้อมูลในระบบ";
                    header("location: signin.php");
                }

            } catch(PDOException $e) {
                echo $e->getMessage();
            }
        }
        
    }

?>