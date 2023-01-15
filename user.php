<?php

session_start();
require_once "config/db.php";
if (!isset($_SESSION["user_login"])) {
    $_SESSION["error"] = "กรุณาเข้าสู่ระบบ";
    header("location: signin.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">

    <style>
        .user-header {
            min-height: 80vh;
            width: 100%;
            /* background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url(images/falcat-background.png); */
            background-image: url(images/falcat-background.png);
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            /* top: 40px; */
        }

        .user-text-box {
            width: 90%;
            color: #fff;
            /* color: black; */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .user-text-box h1 {
            font-size: 62px;
        }

        .user-text-box p {
            margin: 10px 0 40px;
            font-size: 20px;
            color: #fff;
        }

        .user-hero-btn {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            border: 1px solid #fff;
            padding: 12px 34px;
            font-size: 20px;
            background: transparent;
            position: relative;
            cursor: pointer
        }

        .user-hero-btn:hover {
            border: 1px solid #005959;
            background: #005959;
            transition: 1s;
            color: #fff;
        }
    </style>

</head>

<body>
    <?php

    if (isset($_SESSION["user_login"])) {
        $user_id = $_SESSION["user_login"];
        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    ?>

    <section>
        <div>
            <nav>
                <ul class="menu">
                    <li class="logo"><a href="user.php"><img src="images/falcat-logo-2.png" alt="">FALCAT</a></li>
                    <!-- <div class="topnav-right"> -->
                    <li class="item active"><a href="user.php"><i class="fa fa-home"></i>หน้าแรก</a></li>
                    <li class="item"><a href="contact-user.php"><i class="fa fa-phone"></i>ติดต่อ</a></li>

                    <li class="item"><a href="#"><i class="fa-regular fa-user" style='color: white'></i><?= $row["fname"] ?> <i class="fa fa-angle-down"></i></a>
                        <!-- </div> -->

                        <div class="profile-menu">
                            <ul>
                                <li><a href="user_info.php"><i class="fa-solid fa-address-card" style='color: white'></i>ข้อมูลส่วนตัว</a></li>
                                <li><a href="edit_userinfo.php"><i class="fa-solid fa-pen-to-square"></i>แก้ไขข้อมูล</a></li>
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
                        <a href="mycat.php">
                            <!-- <i class="fa fa-plus-circle" aria-hidden="true"></i> -->
                            <i class="fa-solid fa-cat"></i>
                            <div> แมวของฉัน</div>
                        </a>
                    </li>
                    <li>
                        <a href="cat.php">
                            <i class="fa fa-plus-circle" aria-hidden="true"></i>
                            <!-- <i class="fa-solid fa-circle-plus"></i><i class="fa-solid fa-cat"></i> -->
                            <!-- <i class="fa-solid fa-file-plus-minus"></i> -->
                            <div> บันทึกข้อมูลแมว</div>
                        </a>
                    </li>

                </ul>
            </div>

            <div class="main">
                <section class="user-header">
                    <div class="user-text-box">
                        <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                        <p>แหล่งข้อมูลที่จะช่วยในการค้นหาแมวของคุณ</p>
                        <a href="cat.php" class="user-hero-btn">บันทึกข้อมูลแมว</a>
                    </div>
                    <!-- <div class="homeheader mt-4">
            <h1>ยินดีต้อนรับเข้าสู่</h1>

            <h2>FindALotsCat</h2>
        </div>
        <br> -->
                </section>
            </div>

            <div class="chart-container">
                <canvas id="graphCanvas"></canvas>
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.mjs"></script>
            <script>
                $(document).ready(function() {
                    showGraph();
                });

                function showGraph() {
                    $.post("data.php", function(data) {
                        console.log(data);
                        let province = [];
                        let count = [];

                        for (let i in data) {
                            province.push(data[i].cat_province);
                            count.push()

                        }
                    })

                }
            </script>

    </section>

</body>

</html>