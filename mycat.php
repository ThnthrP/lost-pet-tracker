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
    <title>My Cat Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">

    <style>
        .sidebar {
            position: fixed;
            top: 100px;
            width: 260px;
            height: calc(100% - 100px);
            background: #413f3e;
            overflow-x: hidden;
            z-index: 2;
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
                <div class="homeheader">
                    <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                    <h2>Now I C U</h2>
                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <div class="container">
                    <!-- <h3 class="mt-4">Welcome, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->

                    <h3 class="mt-2">แมวของฉัน</h3>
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
                    <table class="table table-bordered">
                        <thead class="alert-info">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">ชื่อแมว</th>
                                <th scope="col">พันธุ์</th>
                                <th scope="col">เพศ</th>
                                <th scope="col">ลักษณะนิสัย</th>
                                <th scope="col">ที่อยู่</th>
                                <th scope="col">ตำบล</th>
                                <th scope="col">อำเภอ</th>
                                <th scope="col">จังหวัด</th>
                                <th scope="col">วันที่</th>
                                <th scope="col">เดือน</th>
                                <th scope="col">ปี</th>
                                <th scope="col">หมายเลขโทรศัพท์</th>
                                <th scope="col">สถานะ</th>
                                <th scope="col">รูปภาพ</th>
                                <th scope="col">การดำเนินการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = $conn->prepare("SELECT * FROM cat WHERE user_id = $user_id ORDER BY cat_id DESC");
                            $query->execute();
                            while ($cat = $query->fetch()) { ?>
                                <tr>
                                    <th scope="row"><?= $cat['cat_id']; ?></th>
                                    <td><?= $cat['cat_name']; ?></td>
                                    <td><?= $cat['cat_breeds']; ?></td>
                                    <td><?= $cat['cat_gender']; ?></td>
                                    <td><?= $cat['cat_characteristic']; ?></td>
                                    <td><?= $cat['cat_address']; ?></td>
                                    <td><?= $cat['cat_subdistrict']; ?></td>
                                    <td><?= $cat['cat_district']; ?></td>
                                    <td><?= $cat['cat_province']; ?></td>
                                    <td><?= $cat['cat_date']; ?></td>
                                    <td><?= $cat['cat_month']; ?></td>
                                    <td><?= $cat['cat_year']; ?></td>
                                    <td><?= $cat['cat_tel']; ?></td>
                                    <td><?= $cat['cat_stat']; ?></td>
                                    <td width="250px"><img width="100%" src="upload/<?= $cat['cat_img']; ?>" class="rounded" alt=""></td>
                                    <td>
                                        <!-- <a href="edit_cat.php?id=<?= $cat['cat_id']; ?>" class="btn btn-warning">แก้ไข</a> -->
                                        <form action="edit_mycat.php" method="POST">
                                            <input type="hidden" value="<?php echo $cat['cat_id']; ?>" name="val">
                                            <input type="submit" class="btn btn-warning" value="แก้ไข" name="submit">
                                        </form>
                                        <!-- <a href="?delete=<?= $cat['cat_id']; ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบ');">ลบ</a> -->
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>

    </section>

</body>

</html>