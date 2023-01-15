<?php

session_start();
require_once "config/db.php";

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_stmt = $conn->query("DELETE FROM institute WHERE i_id = $delete_id");
    $delete_stmt->execute();

    if ($delete_stmt) {
        echo "<script>alert('Data has been deleted successfully.');</script>";
        $_SESSION["success"] = "Data has been deketed successfully.";
        header("refresh: 1; url = institute.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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

        .chart-container {
            width: 100%;
            height: auto;
        }

        .homeheader {
            text-align: center;
            font-size: 5rem;
        }

        .form {
            margin-left: 15%;
            margin-right: 15%;
            width: 70%;
            background: #ffefe4;
            padding: 20px;
            border-radius: 15px;
        }

        /* .session {
            margin-left: 15%;
            margin-right: 15%;
            width: 70%;
        } */

        /* .container {
            
            background: #ffe0ca;
            padding: 20px;
            border-radius: 15px;
        } */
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
                <div class="container">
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

                </div>

                <!-- <div class="container" class="context" style="background: #ffe0ca; width: 100%"> -->
                <div class="container">


                    <!-- <?php

                            if (isset($_SESSION["admin_login"])) {
                                $admin_id = $_SESSION["admin_login"];
                                $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $admin_id");
                                $stmt->execute();
                                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            }

                            ?> -->
                    <!-- <h3 class="mt-4">Welcome Admin, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->

                    <div class="form">
                        <h3 class="mt-4">บันทึกข้อมูลหน่วยงาน</h3>
                        <hr>
                        <form action="institute_db.php" method="post" enctype="multipart/form-data">
                            <div class="mb-2">
                                <label for="i_name" class="form-label">ชื่อหน่วยงาน <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="i_name" aria-describedby="i_name">
                            </div>
                            <div class="mb-2">
                                <label for="i_desc" class="form-label">เกี่ยวกับ <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="i_desc" aria-describedby="i_desc">
                            </div>
                            <div class="mb-2">
                                <label for="i_address" class="form-label">ที่อยู่ <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="i_address" aria-describedby="i_address">
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="i_tel" class="form-label">หมายเลขติดต่อ <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="i_tel" aria-describedby="i_tel">
                                </div>
                                <div class="col-md-8">
                                    <label for="i_email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="i_email" aria-describedby="i_email">
                                </div>
                            </div>
                            <br>
                            <div class="modal-footer">
                                <button type="submit" name="insertInstitute" class="btn btn-primary">บันทึก</button>
                                <!-- <a href="admin.php" class="btn btn-primary">กลับ</a> -->
                            </div>

                        </form>
                    </div>
                    <!-- <hr style="width: 50%; margin-left:25% !important; margin-right:25% !important;"> -->
                    <hr style="width: 100% !important;">
                    <div class="container">
                        <h3>ข้อมูลหน่วยงานทั้งหมด</h3>
                        <table class="table table-bordered" style="background-color: #fff">
                            <thead class="alert-info">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">ชื่อหน่วยงาน</th>
                                    <th scope="col">เกี่ยวกับ</th>
                                    <th scope="col">ที่อยู่</th>
                                    <th scope="col">หมายเลขติดต่อ</th>
                                    <th scope="col">อีเมล</th>
                                    <th scope="col" style="text-align: center;">การดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = $conn->prepare("SELECT * FROM institute");
                                $query->execute();
                                while ($institute = $query->fetch()) { ?>
                                    <tr>
                                        <th scope="row"><?= $institute['i_id']; ?></th>
                                        <td><?= $institute['i_name']; ?></td>
                                        <td><?= $institute['i_desc']; ?></td>
                                        <td><?= $institute['i_address']; ?></td>
                                        <td><?= $institute['i_tel']; ?></td>
                                        <td><?= $institute['i_email']; ?></td>
                                        <td>
                                            <!-- <a href="edit_cat.php?id=<?= $cat['cat_id']; ?>" class="btn btn-warning">แก้ไข</a> -->
                                            <form action="edit_institute.php" method="POST" style="text-align: center">
                                                <input type="hidden" value="<?php echo $institute['i_id']; ?>" name="val">
                                                <input type="submit" class="btn btn-warning" value="แก้ไข" name="submit">
                                                <a href="?delete=<?= $institute['i_id'] ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจไหมที่จะลบ')">ลบ</a>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

    </section>





</body>

</html>