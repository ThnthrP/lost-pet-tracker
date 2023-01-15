<?php

session_start();
require_once "config/db.php";

$msg = "";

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

    if (empty($fname)) {
        $msg_error = "กรุณากรอกชื่อ";
        // $_SESSION["error"] = "กรุณากรอกชื่อ";
        // header("location: signup.php");
    } else if (empty($lname)) {
        $msg_error = "กรุณากรอกนามสกุล";
        // $_SESSION["error"] = "กรุณากรอกนามสกุล";
        // header("location: signup.php");
    } else if (empty($user_address)) {
        $msg_error = "กรุณากรอกที่อยู่";
        // $_SESSION["error"] = "กรุณากรอกที่อยู่";
        // header("location: signup.php");
    } else if (empty($user_birth)) {
        $msg_error = "กรุณากรอกวันเกิด";
        // $_SESSION["error"] = "กรุณากรอกวันเกิด";
        // header("location: signup.php");
    } else if (empty($user_tel)) {
        $msg_error = "กรุณากรอกเบอร์โทรศัพท์";
        // $_SESSION["error"] = "กรุณากรอกเบอร์โทรศัพท์";
        // header("location: signup.php");
    } else if (empty($user_email)) {
        $msg_error = "กรุณากรอกอีเมล";
        // $_SESSION["error"] = "กรุณากรอกอีเมล";
        // header("location: signup.php");
    } else if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $msg_error = "รูปแบบอีเมลไม่ถูกต้อง";
        // $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
        // header("location: signup.php");
    } else if (empty($password)) {
        $msg_error = "กรุณากรอกรหัสผ่าน";
        // $_SESSION["error"] = "กรุณากรอกรหัสผ่าน";
        // header("location: signup.php");
    } else if (strlen($_POST["password"]) > 20 || strlen($_POST["password"]) < 5) {
        $msg_error = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
        // $_SESSION["error"] = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
        // header("location: signup.php");
    } else if (empty($c_password)) {
        $msg_error = "กรุณายืนยันรหัสผ่าน";
        // $_SESSION["error"] = "กรุณายืนยันรหัสผ่าน";
        // header("location: signup.php");
    } else if ($password != $c_password) {
        $msg_error = "รหัสผ่านไม่ตรงกัน";
        // $_SESSION["error"] = "รหัสผ่านไม่ตรงกัน";
        // header("location: signup.php");
    } else {
        // if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        //     $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
        //     header("location: signup.php");
        // } else if (strlen($_POST["password"]) > 20 || strlen($_POST["password"]) < 5) {
        //     $_SESSION["error"] = "รหัสผ่านต้องมีความยาวระหว่าง 5 ถึง 20 ตัวอักษร";
        //     header("location: signup.php");
        // } else if ($password != $c_password) {
        //     $_SESSION["error"] = "รหัสผ่านไม่ตรงกัน";
        //     header("location: signup.php");
        // } else {
        try {

            $check_email = $conn->prepare("SELECT user_email FROM user_group1 WHERE user_email = :user_email");
            $check_email->bindParam(":user_email", $user_email);
            $check_email->execute();
            $row = $check_email->fetch(PDO::FETCH_ASSOC);

            if ($user_email == isset($row['user_email']) ? $row['user_email'] : '') {

                $msg_warning = "มีอีเมลนี้อยู่ในระบบแล้ว <a href='signin.php'>คลิกที่นี่</a> เพื่อเข้าสู่ระบบ";
                $fname = "";
                $lname = "";
                $user_address = "";
                $user_birth = "";
                $user_tel = "";
                $user_email = "";
                $password = "";
                $c_password = "";
                // header("location: signup.php");
            } else if (!isset($msg_error)) {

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
                $msg_success = "สมัครสมาชิกเรียบร้อยแล้ว! <a href='signin.php' class='alert-link'>คลิกที่นี่</a> เพื่อเข้าสู่ระบบ";
                $fname = "";
                $lname = "";
                $user_address = "";
                $user_birth = "";
                $user_tel = "";
                $user_email = "";
                $password = "";
                $c_password = "";

                // header("location: signup.php");
            } else {
                $msg_error = "มีบางอย่างผิดพลาด";
                // header("location: signup.php");
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <!-- <link rel="stylesheet" href="navbar_styles.css"> -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="//code.jquery.com/jquery.min.js"></script>
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" class="rel">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* body {
            width: 1000px;
            margin: 3rem auto;
        } */

        .container {
            max-width: 550px;
            /* top: 200px; */
        }

        .register-form {
            /* top: 200px; */
            margin-top: 100px;
        }
    </style>

</head>

<body>
    <section>
        <nav>
            <ul class="menu">
                <li class="logo"><a href="index.php"><img src="images/falcat-logo-2.png" alt="">FALCAT</a></li>

                <li class="item"><a href="index.php"><i class="fa fa-home"></i>หน้าแรก</a></li>
                <li class="item"><a href="contact.php"><i class="fa fa-phone"></i>ติดต่อ</a></li>
                <li class="item button"><a href="signin.php">เข้าสู่ระบบ</a></li>
                <li class="item button secondary"><a href="signup.php">ลงทะเบียน</a></li>
                <li class="toggle"><a href="#"><i class="fas fa-bars"></i></a></li>
            </ul>
             
        </nav>

        <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
        <script src="script.js"></script>
    </section>

    <!-- <div class="signup_menu">
        <a href="signup.php">ลงทะเบียน</a> <a href="signin.php">เข้าสู่ระบบ</a> <a href="logout.php" class="btn btn-danger">ลงชื่อออก</a>
    </div>
    <div class="home_menu">
        <a href="index.php">หน้าแรก</a>
    </div> -->
    <section class="register-form">
        <div class="container">
            <h3 class="mt-4">ลงทะเบียน</h3>
            <hr>
            <form action="" method="post" class="form-horizontal" enctype="multipart/form-data" name="signupForm">
                <?php if (isset($msg_error)) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php
                        echo $msg_error;
                        unset($msg_error);
                        ?>
                    </div>
                <?php } ?>
                <?php if (isset($msg_success)) { ?>
                    <div class="alert alert-success" role="alert">
                        <?php
                        echo $msg_success;
                        unset($msg_success);
                        ?>
                    </div>
                <?php } ?>
                <?php if (isset($msg_warning)) { ?>
                    <div class="alert alert-warning" role="alert">
                        <?php
                        echo $msg_warning;
                        unset($msg_warning);
                        ?>
                    </div>
                <?php } ?>

                <div class="row">
                    <div class="col-md-6">
                        <label for="fname" class="form-label">ชื่อ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fname" name="fname" aria-describedby="fname" value="<?php if (isset($_POST["signup"])) {
                                                                                                                            echo $fname;
                                                                                                                        } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                    <div class="col-md-6">
                        <label for="lname" class="form-label">นามสกุล <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lname" name="lname" aria-describedby="lname" value="<?php if (isset($_POST["signup"])) {
                                                                                                                            echo $lname;
                                                                                                                        } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label for="user_address" class="form-label">ที่อยู่ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="user_address" name="user_address" aria-describedby="user_address" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                                    echo $user_address;
                                                                                                                                                } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-4">
                        <label for="user_birth" class="form-label">วันเกิด <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="user_birth" name="user_birth" aria-describedby="user_birth" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                            echo $user_birth;
                                                                                                                                        } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                    <div class="col-md-8">
                        <label for="user_tel" class="form-label">หมายเลขโทรศัพท์ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="user_tel" name="user_tel" aria-describedby="user_tel" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                        echo $user_tel;
                                                                                                                                    } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label for="user_email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="user_email" name="user_email" aria-describedby="user_email" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                            echo $user_email;
                                                                                                                                        } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-6">
                        <label for="password" class="form-label">รหัสผ่าน <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" aria-describedby="user_email" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                            echo $password;
                                                                                                                                        } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                    <div class="col-md-6">
                        <label for="c_password" class="form-label">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="c_password" name="c_password" aria-describedby="user_email" value="<?php if (isset($_POST["signup"])) {
                                                                                                                                                echo $c_password;
                                                                                                                                            } ?>">
                        <b><span class="formerror"></span></b>
                    </div>
                </div>
                <br>
                <div class="modal-footer">
                    <button type="submit" name="signup" class="btn btn-primary">ลงทะเบียน</button>
                </div>
            </form>
            <hr>
            <p>เป็นสมาชิกแล้วใช่ไหม คลิกที่นี่เพื่อ <a href="signin.php">เข้าสู่ระบบ</a></p>
        </div>
    </section>
</body>
<!-- <script src="signup.js"></script> -->

</html>