<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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

        }

        .signin-form {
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
    <section class="signin-form">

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
    </section>

</body>

</html>