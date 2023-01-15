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
    <title>Contact Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- <link rel="stylesheet" href="background_styles.css"> -->
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* body {
            width: 1500px;
            margin: 3rem auto;
        } */

        .contact-context {
            margin-top: 100px;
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
    
    $sql_institutes = "SELECT * FROM institute";
    $query_institutes = $conn->prepare($sql_institutes);
    $query_institutes->execute();
    $arr_institute = $query_institutes->fetchAll(PDO::FETCH_OBJ);

    ?>
    <!-- <header> -->
    <section>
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

        <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
        <script src="script.js"></script>
    </section>

    <section class="contact-context">
        <section style="padding-top:30px; padding-bottom:20px; background:#E8E8E8; background-image:url(img/bg-page-contact.jpg); background-position:left bottom; background-repeat:no-repeat;">
            <div class="container">
                <div class="col-md-12 col-sm-12 card-default">
                    <div class="col-md-12">
                        <div class="card-title-text">
                            <span>
                                <i class="fas fa-chevron-circle-right"></i>
                                ติดต่อข้อมูลเพิ่มเติม </span>
                        </div>
                        <div style="font-size:17px; line-height:25px;">
                            <div align="center">
                                <br>
                                <img src="images/FindALostCat.png" style="width:80%; width:800px; height:auto;">
                                <br><br>
                            </div>
                            <strong class="text-purple">
                                ที่อยู่ </strong> :
                            มหาวิทยาลัยสงขลานครินทร์ 15 ถ.กาญจนวณิชย์ อ.หาดใหญ่ จ.สงขลา 90110 <br>
                            <strong class="text-purple">
                                เบอร์โทรศัพท์ </strong> : 000-0000000, 000-0000000 (Tanatorn, Adeelah)<br>
                            <strong class="text-purple">E-Mail : </strong>
                            adeelah.tym35@gmail.com<br>

                            <div align="center" style=" margin-top:15px;background:#E8E8E8; padding:10px; border-radius:10px; box-shadow:0px 5px 15px #999;">
                                "Although other animals may be different from us, this does not make them LESS than us"
                                <br>"แม้ว่าสัตว์อื่น ๆ จะแตกต่างไปจากเรา แต่นั่นไม่ได้ทำให้พวกมันมีค่าน้อยไปกว่าเราเลย"
                                <br><br> ― Marc Bekoff, Animals Matter ―
                                <br> (ศาสตราจารย์แห่งมหาวิทยาลัยโคโลราโด)
                                <br>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">

                    </div>
                    <!--<div class="col-md-12">
				<img src="img/map-cat.jpg" width="100%" />
			</div>-->
                    <div class="col-md-12" align="center"><br>
                        <a href="https://shorturl.asia/8vjGa" target="_blank" class="btn btn-primary btn-lg">นำทางด้วย Google Map คลิก!!</a><br><br>

                        <iframe src="https://www.google.com/maps/d/embed?mid=1Xyt3aJ0HIyUGcjyOYTPJ2jxm7mM&hl=en&ehbc=2E312F" width="1000" height="500"></iframe>

                        <a href="https://shorturl.asia/8vjGa" target="_blank"></a>
                    </div>
                    <br>
                    <span><i class="fas fa-chevron-circle-right"></i> ข้อมูลหน่วยงาน</span>
                    <br><br>
                    <?php foreach ($arr_institute as $institute) { ?>

                        <p>ชื่อหน่วยงาน: <?php echo $institute->i_name ?></p>
                        <p>เกี่ยวกับ: <?php echo $institute->i_desc ?></p>
                        <p>ที่อยู่: <?php echo $institute->i_address ?></p>
                        <p>หมายเลขโทรศัพท์: <?php echo $institute->i_tel ?></p>
                        <p>อีเมล: <?php echo $institute->i_email ?></p>
                        <br>

                    <?php } ?>
                </div>
            </div>
        </section>
    </section>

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