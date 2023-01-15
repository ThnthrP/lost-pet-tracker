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
    <title>All Cat Page</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <!-- CSS Only -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <?php
    if (isset($_SESSION["admin_login"])) {
        $user_id = $_SESSION["admin_login"];
        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $sql_provinces = "SELECT * FROM provinces ORDER BY name_th";
    $query_provinces = $conn->prepare($sql_provinces);
    $query_provinces->execute();
    $arr_province = $query_provinces->fetchAll(PDO::FETCH_OBJ);

    $sql_breed = "SELECT * FROM breed ORDER BY breed_name";
    $query_breed = $conn->prepare($sql_breed);
    $query_breed->execute();
    $arr_breed = $query_breed->fetchAll(PDO::FETCH_OBJ);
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
            <div class="main">
                <div class="homeheader">
                    <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                    <h2>Now I C U</h2>
                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <div class="container">
                    <?php

                    if (isset($_SESSION["admin_login"])) {
                        $admin_id = $_SESSION["admin_login"];
                        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $admin_id");
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    }

                    ?>
                    <h3 class="mt-4">ตารางข้อมูลแมวในระบบ</h3>
                    <hr>
                    <table id="catTable" class="table table-striped">
                        <thead>

                            <th>รหัส</th>
                            <th>ชื่อแมว</th>
                            <th>พันธุ์</th>
                            <th>เพศ</th>
                            <th>ที่อยู่</th>
                            <th>ตำบล</th>
                            <th>อำเภอ</th>
                            <th>จังหวัด</th>
                            <th>วันที่สูญหาย</th>
                            <th>หมายเลขโทรศัพท์</th>
                            <th>สถานะ</th>
                            <th>รูป</th>
                        </thead>
                        <tbody>
                            <?php
                            $stmt2 = $conn->query("SELECT * FROM cat");
                            $stmt2->execute();

                            $cats = $stmt2->fetchAll();
                            foreach ($cats as $cat) {
                            ?>
                                <tr>
                                    <td><?php echo $cat['cat_id'] ?></td>
                                    <td><?php echo $cat['cat_name'] ?></td>
                                    <td><?php echo $cat['cat_breeds'] ?></td>
                                    <td><?php echo $cat['cat_gender'] ?></td>
                                    <td><?php echo $cat['cat_address'] ?></td>
                                    <td><?php echo $cat['cat_subdistrict'] ?></td>
                                    <td><?php echo $cat['cat_district'] ?></td>
                                    <td><?php echo $cat['cat_province'] ?></td>
                                    <td><?php echo $cat['cat_lostdate'] ?></td>
                                    <td><?php echo $cat['cat_tel'] ?></td>
                                    <td><?php echo $cat['cat_stat'] ?></td>
                                    <td><?php echo $cat['cat_img'] ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>

                    <!-- <h3 class="mt-4">Welcome Admin, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->

                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#catTable').DataTable();
        });
    </script>

</body>

</html>