<?php

session_start();
require_once "config/db.php";
if (!isset($_SESSION["admin_login"])) {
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
    <title>Admin Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        .home-content {
            position: relative;
        }

        .home-content .overview-boxes {
            display: flex;
            width: 100%;
            justify-content: space-between;
            padding: 0 20px;
        }

        .home-content .overview-boxes .box {
            width: calc(100% / 3 - 15px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px 14px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .home-content .overview-boxes .box_topic {
            font-size: 20px;
            font-weight: 500;

        }

        .home-content .overview-boxes .number {
            font-size: 35px;
            font-weight: 500;
            margin-top: -5px;
            display: inline-block;
        }

        .overview-boxes .indicator {
            display: flex;
            align-items: center;
        }

        .overview-boxes .indicator i {
            height: 20px;
            width: 20px;
            background: #8FDACB;
            color: #fff;
            border-radius: 50%;
            font-size: 20px;
            margin-right: 5px;
            text-align: center;
        }

        .overview-boxes .indicator .text {
            font-size: 12px;
        }

        .overview-boxes .box .cat {
            font-size: 32px;
            font-weight: 500;
            height: 50px;
            width: 50px;
            background: #cce5ff;
            color: #66b0ff;
            line-height: 50px;
            text-align: center;
            border-radius: 12px;
        }

        .overview-boxes .box .cat.found {
            background: #2BD47D;
            color: #C0F2D8;
        }

        .overview-boxes .box .cat.notfound {
            background: #ffc233;
            color: #ffe8b3;
        }

        .home-section {
            position: relative;
            top: 100px;
            width: calc(100% - 260px);
            left: 260px;
            min-height: calc(100vh - 60px);
            background: #f5f5f5;
        }

        .home-section .cats-boxes {
            display: flex;
            justify-content: space-between;
            padding: 20px;
        }

        .home-section .cats-boxes .recent-cat {
            width: 65%;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .home-section .cats-boxes .cats-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* .home-section .cats-boxes .box {
            display: flex;
            justify-content: space-between;
            align-items: center;
        } */

        .home-section .cats-boxes .box .title {
            font-size: 24px;
            font-weight: 500;
        }

        .home-section .cats-boxes .box .topic {
            font-size: 20px;
            font-weight: 500;
        }

        .home-section .cats-boxes .box li {
            list-style: none;
            margin: 8px 0;
        }

        .cats-boxes .box li a {
            color: #333;
            font-size: 18px;
            font-weight: 400px;
            text-decoration: none;
        }

        .cats-boxes .button {
            width: 100%;
            /* background: red; */
            display: flex;
            justify-content: flex-end;
        }

        .cats-boxes .button a {
            font-size: 15px;
            font-weight: 400;
            color: #fff;
            background: #0A2558;
            padding: 4px 12px;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cats-boxes .button a:hover {
            background: #0d3073;
        }

        /* right side */

        .cats-boxes .top-side .top li {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cats-boxes .top-side .top li a {
            display: flex;
            align-items: center;
        }

        .home-section .cats-boxes .top-side {
            width: 35%;
            align-content: center;
            padding: 0 20px;
        }

        .top-side .top {
            margin-bottom: 20px;
            background: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 12px;
            /* align-content: center; */
        }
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

            <!-- <div class="main">
                <div class="cards">
                    <div class="card">
                        <div class="card-content">
                            <div class="number">1217</div>
                            <div class="card-name">Students</div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="home-section">
                <div class="homeheader">
                    <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                    <h2>Now I C U</h2>
                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <!-- <div class="container"> -->


                <?php

                if (isset($_SESSION["admin_login"])) {
                    $admin_id = $_SESSION["admin_login"];
                    $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $admin_id");
                    $stmt->execute();
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                }

                $stmt = $conn->query("SELECT COUNT(cat_id) FROM cat");
                $stmt->execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                $stmt2 = $conn->query("SELECT COUNT(cat_id), cat_stat FROM cat WHERE cat_stat = 'พบแล้ว'");
                $stmt2->execute();

                $row2 = $stmt2->fetch(PDO::FETCH_ASSOC);

                $stmt3 = $conn->query("SELECT COUNT(cat_id), cat_stat FROM cat WHERE cat_stat = 'สูญหาย'");
                $stmt3->execute();

                $row3 = $stmt3->fetch(PDO::FETCH_ASSOC);

                ?>
                <!-- <h3 class="mt-4">Welcome Admin, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->
                <!-- <br> -->
                <!-- <a href="update_status.php" style="color: blue">จัดการสถานะการดำเนินการ</a>
                    <br>
                    <a href="institute.php" style="color: blue">จัดการข้อมูลหน่วยงาน</a>
                    <br>
                    <a href="report.php" style="color: blue">ออกรายงาน</a> -->

                <div class="home-content">
                    <div class="overview-boxes">
                        <div class="box">
                            <div class="left-side">
                                <div class="box_topic">Cat List (รายการแมว)</div>
                                <div class="number"><?= $row["COUNT(cat_id)"]; ?></div>
                                <div class="indicator">
                                    <i class="bx bx-up-arrow-alt"></i>
                                    <span class="text">Up from now</span>
                                </div>
                            </div>
                            <i class='bx bxs-cat cat'></i>
                        </div>
                        <div class="box">
                            <div class="left-side">
                                <div class="box_topic">Total Found (ยอดรวมพบแล้ว)</div>
                                <div class="number"><?= $row2["COUNT(cat_id)"]; ?></div>
                                <div class="indicator">
                                    <i class="bx bx-up-arrow-alt"></i>
                                    <span class="text">Up from now</span>
                                </div>
                            </div>
                            <i class='bx bxs-user-check cat found'></i>
                        </div>
                        <div class="box">
                            <div class="left-side">
                                <div class="box_topic">Total Not found yet (ยอดรวมยังไม่พบ)</div>
                                <div class="number"><?= $row3["COUNT(cat_id)"]; ?></div>
                                <div class="indicator">
                                    <i class="bx bx-up-arrow-alt"></i>
                                    <span class="text">Up from now</span>
                                </div>
                            </div>
                            <i class='bx bxs-hourglass cat notfound'></i>
                        </div>

                    </div>

                    <!-- cats-content -->
                    <div class="cats-boxes">
                        <div class="recent-cat box">
                            <div class="title">รายการบันทึกล่าสุด</div>
                            <div class="cats-details">
                                <?php
                                $stmt4 = $conn->query("SELECT cat.cat_lostdate, user_group1.fname, cat.cat_breeds, cat.cat_stat FROM cat INNER JOIN user_group1 ON cat.user_id=user_group1.user_id ORDER BY cat.user_id DESC LIMIT 10");
                                $stmt4->execute();
                                ?>
                                <ul class="details">
                                    <li class="topic">วันที่สูญหาย</li>
                                    <?php while ($row4 = $stmt4->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li><a href="#"><?= $row4['cat_lostdate']; ?></a></li>
                                    <?php } ?>
                                </ul>
                                <?php
                                $stmt4 = $conn->query("SELECT cat.cat_lostdate, user_group1.fname, cat.cat_breeds, cat.cat_stat FROM cat INNER JOIN user_group1 ON cat.user_id=user_group1.user_id ORDER BY cat.user_id DESC LIMIT 10");
                                $stmt4->execute();
                                ?>
                                <ul class="details">
                                    <li class="topic">ผู้ใช้</li>
                                    <?php while ($row4 = $stmt4->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li><a href="#"><?= $row4['fname']; ?></a></li>
                                    <?php } ?>
                                </ul>
                                <?php
                                $stmt4 = $conn->query("SELECT cat.cat_lostdate, user_group1.fname, cat.cat_breeds, cat.cat_stat FROM cat INNER JOIN user_group1 ON cat.user_id=user_group1.user_id ORDER BY cat.user_id DESC LIMIT 10");
                                $stmt4->execute();
                                ?>
                                <ul class="details">
                                    <li class="topic">พันธุ์</li>
                                    <?php while ($row4 = $stmt4->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li><a href="#"><?= $row4['cat_breeds']; ?></a></li>
                                    <?php } ?>
                                </ul>
                                <?php
                                $stmt4 = $conn->query("SELECT cat.cat_lostdate, user_group1.fname, cat.cat_breeds, cat.cat_stat FROM cat INNER JOIN user_group1 ON cat.user_id=user_group1.user_id ORDER BY cat.user_id DESC LIMIT 10");
                                $stmt4->execute();
                                ?>
                                <ul class="details">
                                    <li class="topic">สถานะ</li>
                                    <?php while ($row4 = $stmt4->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li><a href="#"><?= $row4['cat_stat']; ?></a></li>
                                    <?php } ?>
                                </ul>
                            </div>

                            <div class="button">
                                <a href="cat_all.php">ดูทั้งหมด</a>
                                <ul></ul>
                            </div>
                        </div>
                        <!-- right-side -->
                        <div class="top-side">
                            <div class="top box">
                                <div class="title">จังหวัดสูงสุด 5 อันดับแรก</div>
                                <?php
                                $stmt5 = $conn->query("SELECT COUNT(cat_id), cat_province FROM cat GROUP BY cat_province ORDER BY COUNT(cat_id) DESC LIMIT 5");
                                $stmt5->execute();
                                ?>
                                <ul>
                                    <?php while ($row5 = $stmt5->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li>
                                            <a href="#">
                                                <span class="province_name"><?= $row5['cat_province']; ?></span>
                                            </a>
                                            <span class="count"><?= $row5['COUNT(cat_id)']; ?></span>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                            <div class="top box">
                                <div class="title">พันธุ์สูงสุด 3 อันดับแรก</div>
                                <?php
                                $stmt6 = $conn->query("SELECT COUNT(cat_id), cat_breeds FROM cat GROUP BY cat_breeds ORDER BY COUNT(cat_id) DESC LIMIT 3");
                                $stmt6->execute();
                                ?>
                                <ul>
                                    <?php while ($row6 = $stmt6->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <li>
                                            <a href="#">
                                                <span class="breeds_name"><?= $row6['cat_breeds']; ?></span>
                                            </a>
                                            <span class="count"><?= $row6['COUNT(cat_id)']; ?></span>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <!-- </div> -->
        </div>

    </section>

</body>

</html>