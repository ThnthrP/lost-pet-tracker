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
    <title>Filter Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- <link rel="stylesheet" href="navbar_styles.css"> -->
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" class="rel">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">

    <script src="filter.js"></script>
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

        .filter-table {
            width: 80%;
            margin: auto;
            text-align: center;
            padding-top: 110px;
        }
    </style>
</head>

<body>
    <!-- <header> -->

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

    <section class="filter-table">

        <table id="catTable" class="table table-striped">
            <thead>
                <th col-index=1>ชื่อ</th>
                <th col-index=2>พันธุ์
                    <select class="table-filter" onchange="filter_rows()">
                        <option value="all"></option>
                    </select>
                </th>
                <th col-index=3>เพศ
                    <select class="table-filter" onchange="filter_rows()">
                        <option value="all"></option>
                    </select>
                </th>
                <th col-index=4>ลักษณะนิสัย</th>
                <th col-index=5>ตำบล</th>
                <th col-index=6>อำเภอ</th>
                <th col-index=7>จังหวัด
                    <select class="table-filter" onchange="filter_rows()">
                        <option value="all"></option>
                    </select>
                </th>
                <th col-index=8>วันที่สูญหาย</th>
                <th col-index=9>สถานะ
                    <select class="table-filter" onchange="filter_rows()">
                        <option value="all"></option>
                    </select>
                </th>
                <th col-index=10>รูปภาพ</th>
                <!-- <th>รูป</th> -->
            </thead>
            <tbody>

                <?php

                $stmt = $conn->query("SELECT * FROM cat");
                $stmt->execute();

                $cats = $stmt->fetchAll();

                foreach ($cats as $cat) {
                ?>
                    <tr>
                        <td><?php echo $cat['cat_name'] ?></td>
                        <td><?php echo $cat['cat_breeds'] ?></td>
                        <td><?php echo $cat['cat_gender'] ?></td>
                        <td><?php echo $cat['cat_characteristic'] ?></td>
                        <td><?php echo $cat['cat_subdistrict'] ?></td>
                        <td><?php echo $cat['cat_district'] ?></td>
                        <td><?php echo $cat['cat_province'] ?></td>
                        <td><?php echo $cat['cat_lostdate'] ?></td>
                        <td><?php echo $cat['cat_stat'] ?></td>
                        <td>><img src="upload/<?= $cat['cat_img']; ?>" alt="" width="150px" height="200px" alt="Cat images"></td>
                    </tr>

                <?php
                }
                ?>
            </tbody>

        </table>

        <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

        <!-- <script>
            $(document).ready(function() {
                $('#catTable').DataTable();
            });
        </script> -->

        <script>
            window.onload = () => {
                console.log(document.querySelector("#catTable > tbody > tr:nth-child(1) > td:nth-child(2)").innerHTML);

            };

            getUniqueValuesFromColumn()
        </script>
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