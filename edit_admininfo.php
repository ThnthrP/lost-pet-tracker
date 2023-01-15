<?php

session_start();
require_once "config/db.php";
if (!isset($_SESSION["admin_login"])) {
    $_SESSION["error"] = "กรุณาเข้าสู่ระบบ";
    header("location: signin.php");
}

if (isset($_POST["updateAdmininfo"])) {

    $user_id = $_POST["user_id"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $user_address = $_POST["user_address"];
    $user_birth = $_POST["user_birth"];
    // $user_age = $_POST["user_age"];
    $user_tel = $_POST["user_tel"];
    $user_email = $_POST["user_email"];
    // $password = $_POST["password"];

    $sql = $conn->prepare("UPDATE user_group1 SET fname = :fname, lname = :lname, user_address = :user_address, user_birth = :user_birth, user_tel = :user_tel, user_email = :user_email WHERE user_id = :user_id");
    $sql->bindParam(":user_id", $user_id);
    $sql->bindParam(":fname", $fname);
    $sql->bindParam(":lname", $lname);
    $sql->bindParam(":user_address", $user_address);
    $sql->bindParam(":user_birth", $user_birth);
    $sql->bindParam(":user_tel", $user_tel);
    $sql->bindParam(":user_email", $user_email);
    // $sql->bindParam(":password", $password);
    $sql->execute();

    if ($sql) {
        $_SESSION["success"] = "อัปเดตข้อมูลเรียบร้อยแล้ว!";
        header("location: admin_info.php");
    } else {
        $_SESSION["error"] = "มีบางอย่างผิดพลาด";
        header("location: admin_info.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin Info Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">

    <style>

    </style>

</head>

<body>
    <?php

    if (isset($_SESSION["admin_login"])) {
        $user_id = $_SESSION["admin_login"];
        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    ?>

    <section>
        <div>
            <nav>
                <ul class="menu">
                    <li class="logo"><a href="admin.php"><img src="images/falcat-logo-2.png" alt="">FALCAT</a></li>
                    <!-- <div class="topnav-right"> -->
                    <li class="item active"><a href="admin.php"><i class="fa fa-home"></i>หน้าแรก</a></li>
                    <li class="item"><a href="contact-admin.php"><i class="fa fa-phone"></i>ติดต่อ</a></li>

                    <li class="item"><a href="#"><i class="fa-regular fa-user" style='color: white'></i><?= $row["fname"] ?> <i class="fa fa-angle-down"></i></a>
                        <!-- </div> -->

                        <div class="profile-menu">
                            <ul>
                                <li><a href="admin_info.php"><i class="fa-solid fa-address-card" style='color: white'></i>ข้อมูลส่วนตัว</a></li>
                                <li><a href="edit_admininfo.php"><i class="fa-solid fa-pen-to-square"></i>แก้ไขข้อมูล</a></li>
                                <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i>ออกจากระบบ</a></li>
                            </ul>

                        </div>
                    </li>
                    <li class="toggle"><a href="#"><i crlass="fas fa-bars"></i></a></li>

                </ul>
                <!-- <i class="fa fa-bars" onclick="showMenu()"></i> -->

            </nav>

            <script>
                function menuToggle() {
                    const toggleMenu = document.querySelector('.profile-menu');
                    toggleMenu.classList.toggle('active')
                }
            </script>

            <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
            <script src="script.js"></script>

            <div class="sidebar">
                <ul>
                    <li>
                        <a href="admin.php">
                            <i class="fa fa-chart-bar"></i>
                            <div> Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <a href="update_status.php">
                            <!-- <i class="fa fa-check-circle"></i> -->
                            <i class="fa fa-check-square"></i>
                            <div>สถานะการดำเนินการ</div>
                        </a>
                    </li>
                    <li>
                        <a href="institute.php">
                            <i class="fa fa-university"></i>
                            <div> ข้อมูลหน่วยงาน</div>
                        </a>
                    </li>
                    <li>
                        <a href="report.php">
                            <i class="fa fa-file-text"></i>
                            <div> รายงาน</div>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="main">
                <div class="homeheader">
                    <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                    <h2>Now I C U</h2>
                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <div class="container">
                    <!-- <h3 class="mt-4">Welcome, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->

                    <!-- <h3 class="mt-2">แมวของฉัน</h3> -->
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
                    <?php if (isset($_SESSION["warning"])) { ?>
                        <div class="alert alert-warning" role="alert">
                            <?php
                            echo $_SESSION["warning"];
                            unset($_SESSION["warning"]);
                            ?>
                        </div>
                    <?php } ?>

                    <form action="edit_admininfo.php" method="post" enctype="multipart/form-data">

                        <!-- <input type="hidden" value="<?php echo $cat_img; ?>" class="form-control" name="cat_img2"> -->
                        <h3>ข้อมูลส่วนตัว</h3>
                        <hr>
                        <div class="row">
                            <div class="col-2">รหัส:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" readonly value="<?php echo $row["user_id"]; ?>" name="user_id">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">ชื่อ:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["fname"]; ?>" name="fname">
                            </div>

                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">นามสกุล:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["lname"]; ?>" name="lname">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">ที่อยู่:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["user_address"]; ?>" name="user_address">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">วันเกิด:</div>
                            <div class="col-10">
                                <input class="form-control" type="date" value="<?php echo $row["user_birth"]; ?>" name="user_birth">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">หมายเลขโทรศัพท์:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["user_tel"]; ?>" name="user_tel">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-2">อีเมล:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["user_email"]; ?>" name="user_email">
                            </div>
                        </div>
                        <hr>
                        <!-- <div class="row">
                            <div class="col-2">รหัสผ่าน:</div>
                            <div class="col-10">
                                <input class="form-control" type="text" value="<?php echo $row["password"]; ?>" name="password">
                            </div>
                        </div> -->
                        <br>
                        <div class="modal-footer">
                            <button type="submit" name="updateAdmininfo" class="btn btn-success">อัปเดต</button>
                        </div>
                    </form>
                </div>
            </div>

    </section>

</body>

</html>