<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="navbar_styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        /* body {
            width: 1000px;
            margin: 3rem auto;
        } */

        .container {
            max-width: 550px;
        }
    </style>
</head>

<body>

    <nav>
        <input type="checkbox" id="check">
        <label for="check" class="checkbtn">
            <i class="fas fa-bars"></i>
        </label>
        <label class="logo">FindALotsCats</label>
        <ul>
            <li><a class="active" href="admin.php">หน้าแรก</a></li>
            <li><a href="contact-admin.php">ติดต่อเรา</a></li>
            <li><a href="signin-admin.php">เข้าสู่ระบบ</a></li>
            <li><a href="signup-admin.php">ลงทะเบียน</a></li>
            <li><a href="logout.php">ออกจากระบบ</a></li>
        </ul>
    </nav>

    <div class="container">
        <h3 class="mt-4">เข้าสู่ระบบ</h3>
        <hr>
        <form action="signin_db.php" method="post">
            <?php if (isset($_SESSION["error"])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php
                    echo $_SESSION["error"];
                    unset($_SESSION["error"]);
                    ?>
                </div>
            <?php } ?>
            <?php if (isset($_SESSION["success"])) { ?>
                <div class="alert alert-success" role="alert">
                    <?php
                    echo $_SESSION["success"];
                    unset($_SESSION["success"]);
                    ?>
                </div>
            <?php } ?>
            <div class="mb-3">
                <label for="user_email" class="form-label">อีเมล</label>
                <input type="email" class="form-control" name="user_email" aria-describedby="user_email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" name="password">
            </div>
            <div class="modal-footer">
                <button type="submit" name="signin" class="btn btn-primary">เข้าสู่ระบบ</button>
            </div>

        </form>
        <hr>
        <p>ยังไม่เป็นสมาชิกแล้วใช่ไหม คลิกที่นี่เพื่อ <a href="register.php">สมัครสมาชิก</a></p>
    </div>

</body>

</html>