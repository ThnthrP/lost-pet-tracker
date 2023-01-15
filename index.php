<?php

session_start();
require_once "config/db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- <link rel="stylesheet" href="navbar_styles.css"> -->
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" class="rel">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <!-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="//code.jquery.com/jquery.min.js"></script> -->
    <!-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script> -->
    <!-- <script>
        $(document).ready(function() {
            $('#icon').click(function() {
                $('ul').toggleClass('show');
            })
        })
    </script> -->

    <style>
        .header {
            min-height: 80vh;
            width: 100%;
            /* background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url(images/falcat-background.png); */
            background-image: url(images/falcat-background.png);
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            top: 100px;
        }

        .text-box p {
            margin: 10px 0 40px;
            font-size: 20px;
            color: #fff;
        }

        .hero-btn {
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

        .logo {
            display: flex;
            list-style: none;
            /* align-items: center; */
        }

        .logo img {
            width: 40px;
            object-fit: cover;
            border-radius: 50px;
            margin-right: 14px;
        }

        .logo a {
            cursor: pointer;
            color: #edf0f1;
            font-size: 35px;
            line-height: 40px;
            padding-right: 100px;
            padding-left: 30px;
            font-weight: bold;
            /* background-color: #b0581a; */
            text-decoration: none;
        }
    </style>
</head>

<body>
    <!-- <header> -->

    <section>
        <nav>
            <!-- <input type="checkbox" id="check">
            <label for="check" class="checkbtn" id="icon">
                <i class="fas fa-bars"></i>
            </label> -->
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
    <!-- </header> -->
    <!-- <div class="signup_menu">
        <a href="signup.php">ลงทะเบียน</a> <a href="signin.php">เข้าสู่ระบบ</a> <a href="logout.php" class="btn btn-danger">ลงชื่อออก</a>
    </div>
    <div class="home_menu">
        <a href="index.php">หน้าแรก</a>
    </div> -->
    <!-- <br> -->
    <section class="header">
        <div class="text-box">
            <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
            <p>แหล่งข้อมูลที่จะช่วยในการค้นหาแมวของคุณ</p>
            <a href="visit_us.php" class="hero-btn">เยี่ยมชมเราเพื่อรู้เพิ่มเติม</a>
        </div>
        <!-- <div class="homeheader mt-4">
            <h1>ยินดีต้อนรับเข้าสู่</h1>

            <h2>FindALotsCat</h2>
        </div>
        <br> -->
    </section>

    <section class="course">

        <!-- <div class="row">
            <div class="col-md-12">
                <h1 class="text-center">รายการแมวสูญหายทั้งหมด</h1>
            </div>
        </div> -->

        <h1 class="text-center">รายการแมวสูญหายทั้งหมด</h1>
        <div style="float: left; margin-left: 120px;">
            <p style="font-size: 16px;">กรองข้อมูล: คลิก ->
                <a href="filter.php">
                    <button style="border-radius: 5px; padding: 6px; border-color: #e7e7e7;">กรองข้อมูล</button>
                </a>
            </p>
        </div>
        <br><br><br>

        <div class="container py 5">
            <div class="row md-4">
                <?php
                $stmt = $conn->query("SELECT * FROM cat ORDER BY cat_id desc");
                $stmt->execute();
                $cats = $stmt->fetchAll();

                if (!$cats) {
                    echo "<tr><td colspan='13' class='text-center'>No cats found</td></tr>";
                } else {
                    foreach ($cats as $cat) {
                ?>

                        <div class="col-md-3 mt-3">
                            <div class="card">

                                <div class="card-body">
                                    <img src="upload/<?= $cat['cat_img']; ?>" alt="" width="180px" height="250px" alt="Cat images">
                                    <h4 class="card-title"><?= $cat['cat_name']; ?></h4>
                                    <h3 class="card-title"><?= $cat['cat_breeds']; ?></h3>
                                    <!-- <p class="card-text"><?= $cat['cat_address']; ?></p> -->
                                    <p class="card-text">ตำบล: <?= $cat['cat_subdistrict']; ?></p>
                                    <p class="card-text">อำเภอ: <?= $cat['cat_district']; ?></p>
                                    <p class="card-text">จังหวัด: <?= $cat['cat_province']; ?></p>
                                    <p class="card-text">สถานะ: <?= $cat['cat_stat']; ?></p>
                                    <div class="d-grid gap-2 col-6 mx-auto">
                                        <!-- <input type="hidden" value="<?php echo $cat_id; ?>" name="val"> -->
                                        <button type="submit" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#catModal<?php echo $cat['cat_id']; ?>">ดูข้อมูลเพิ่มเติม</button>
                                    </div>

                                    <div class="modal fade" id="catModal<?php echo $cat['cat_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">ข้อมูลเพิ่มเติม</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">

                                                    <form>
                                                        <div class="mb-3">
                                                            <label for="cat_name" class="col-form-label">ชื่อแมว: <?= $cat['cat_name']; ?></label>
                                                            <!-- <input type="text" class="form-control" id="recipient-name"> -->
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_breeds" class="col-form-label">พันธุ์: <?= $cat['cat_breeds']; ?></label>
                                                            <!-- <textarea class="form-control" id="message-text"></textarea> -->
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_gender" class="col-form-label">พันธุ์: <?= $cat['cat_gender']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_characteristic" class="col-form-label">ลักษณะนิสัย: <?= $cat['cat_characteristic']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_address" class="col-form-label">ที่อยู่: <?= $cat['cat_address']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_address2" class="col-form-label">ตำบล: <?= $cat['cat_subdistrict']; ?> อำเภอ: <?= $cat['cat_district']; ?> จังหวัด: <?= $cat['cat_province']; ?></label>
                                                        </div>
                                                        <!-- <div class="mb-3">
                                                            <label for="cat_district" class="col-form-label">อำเภอ: <?= $cat['cat_district']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_province" class="col-form-label">จังหวัด: <?= $cat['cat_province']; ?></label>
                                                        </div> -->
                                                        <div class="mb-3">
                                                            <label for="cat_date" class="col-form-label">วันที่-เดือน-ปี: <?= $cat['cat_date']; ?>-<?= $cat['cat_month']; ?>-<?= $cat['cat_year']; ?></label>
                                                        </div>
                                                        <!-- <div class="mb-3">
                                                            <label for="cat_month" class="col-form-label">เดือน: <?= $cat['cat_month']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_year" class="col-form-label">ปี: <?= $cat['cat_year']; ?></label>
                                                        </div> -->
                                                        <div class="mb-3">
                                                            <label for="cat_tel" class="col-form-label">เบอร์ติดต่อ: <?= $cat['cat_tel']; ?></label>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="cat_stat" class="col-form-label">สถานะ: <?= $cat['cat_stat']; ?></label>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                                                            <!-- <button type="button" class="btn btn-primary">ปิด</button> -->
                                                        </div>
                                                    </form>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                <?php }
                } ?>
            </div>
        </div>
        <!-- <table class="table">
            <thead>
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
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT * FROM cat ORDER BY cat_id desc");
                $stmt->execute();
                $cats = $stmt->fetchAll();

                if (!$cats) {
                    echo "<tr><td colspan='13' class='text-center'>No cats found</td></tr>";
                } else {
                    foreach ($cats as $cat) {
                ?>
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
                        </tr>
                <?php }
                } ?>
            </tbody>
        </table> -->


        <!-- <div class="chart-container">
            <canvas id="graphCanvas"></canvas>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.mjs"></script>
        <script>

    .         $(document).ready(function() {
                showGraph();
            });

            function showGraph(){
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

        </script> -->
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>

    <!-- JavaScript for Toggle Menu -->
    <script>
        var navLinks = document.getElementById("navLinks");

        function showMenu() {
            navLinks.style.right = '0';
        }

        function hideMenu() {
            navLinks.style.right = "-200px";
        }
    </script>
</body>

</html>