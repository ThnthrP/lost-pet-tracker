<?php

session_start();
require_once "config/db.php";

if (isset($_POST["updateInstitute"])) {
    $i_id = $_POST["i_id"];
    $i_name = $_POST["i_name"];
    $i_desc = $_POST["i_desc"];
    $i_address = $_POST["i_address"];
    $i_tel = $_POST["i_tel"];
    $i_email = $_POST["i_email"];

    $sql = $conn->prepare("UPDATE institute SET i_id = :i_id, i_name = :i_name, i_desc = :i_desc, i_address = :i_address, i_email = :i_email WHERE i_id = :i_id");
    $sql->bindParam(":i_id", $i_id);
    $sql->bindParam(":i_name", $i_name);
    $sql->bindParam(":i_desc", $i_desc);
    $sql->bindParam(":i_address", $i_address);
    $sql->bindParam(":i_tel", $i_tel);
    $sql->bindParam(":i_email", $i_email);
    $sql->execute();

    if ($sql) {
        $_SESSION["success"] = "อัปเดตข้อมูลเรียบร้อยแล้ว!";
        header("location: institute.php");
    } else {
        $_SESSION["error"] = "มีบางอย่างผิดพลาด";
        header("location: institute.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Institute Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* body {
            width: 1000px;
            margin: 3rem auto;
        } */

        .homeheader {
            text-align: center;
            font-size: 5rem;
        }

        .container {
            max-width: 900px;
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
            <div class="main">
                <div class="homeheader">
                    <h1>เว็บแอปพลิเคชันระบบฐานข้อมูลแมวที่สูญหาย</h1>
                    <h2>Now I C U</h2>
                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <div class="container">
                    <?php

                    if (isset($_SESSION["admin_login"])) {
                        $user_id = $_SESSION["admin_login"];
                        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    }

                    ?>

                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                        header("Location: admin.php");
                    } else {
                        $i_id = $_POST["val"];
                        // echo $cat_id;
                        $sql_i = "SELECT * FROM institute WHERE i_id = :i_id";
                        $stmt = $conn->prepare($sql_i);
                        $stmt->execute([
                            ":i_id" => $i_id
                        ]);
                        if ($institute = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $i_id = $institute["i_id"];
                            $i_name = $institute["i_name"];
                            $i_desc = $institute["i_desc"];
                            $i_address = $institute["i_address"];
                            $i_tel = $institute["i_tel"];
                            $i_email = $institute["i_email"];
                        }
                    }
                    ?>

                    <h3 class="mt-4">แก้ไขขัอมูลหน่วยงาน</h3>
                    <form action="edit_institute.php" method="post" enctype="multipart/form-data">
                        <div class="mb-2">
                            <label for="i_id" class="form-label">รหัส:</label>
                            <input type="text" readonly value="<?php echo $i_id; ?>" class="form-control" name="i_id">
                        </div>
                        <div class="mb-2">
                            <label for="i_name" class="form-label">ชื่อหน่วยงาน:</label>
                            <input type="text" value="<?php echo $i_name; ?>" class="form-control" name="i_name">
                        </div>
                        <div class="mb-2">
                            <label for="i_desc" class="form-label">เกี่ยวกับ:</label>
                            <input type="text" value="<?php echo $i_desc; ?>" class="form-control" name="i_desc">
                        </div>
                        <div class="mb-2">
                            <label for="i_address" class="form-label">ที่อยู่:</label>
                            <input type="text" value="<?php echo $i_address; ?>" class="form-control" name="i_address">
                        </div>
                        <div class="mb-2">
                            <label for="i_tel" class="form-label">หมายเลขติดต่อ:</label>
                            <input type="text" value="<?php echo $i_tel; ?>" class="form-control" name="i_tel">
                        </div>
                        <div class="mb-2">
                            <label for="i_email" class="form-label">อีเมล:</label>
                            <input type="text" value="<?php echo $i_email; ?>" class="form-control" name="i_email">
                        </div>

                        <div class="modal-footer">
                            <button type="submit" name="updateInstitute" class="btn btn-success">อัปเดต</button>
                        </div>
                    </form>
                </div>

            </div>

    </section>


</body>

</html>
<?php include('province_script.php'); ?>