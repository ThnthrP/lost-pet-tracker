<?php

session_start();
require_once "config/db.php";

if (isset($_POST["updateCat"])) {
    $cat_id = $_POST["cat_id"];
    $cat_stat = $_POST["cat_stat"];

    $sql = $conn->prepare("UPDATE cat SET cat_stat = :cat_stat WHERE cat_id = :cat_id");
    $sql->bindParam(":cat_id", $cat_id);
    $sql->bindParam(":cat_stat", $cat_stat);
    $sql->execute();

    if ($sql) {
        $_SESSION["success"] = "อัปเดตข้อมูลเรียบร้อยแล้ว!";
        header("location: update_status.php");
    } else {
        $_SESSION["error"] = "มีบางอย่างผิดพลาด";
        header("location: update_status.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cat Page</title>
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

        .main {
            position: relative;
            top: 100px;
            width: calc(100% - 260px);
            left: 260px;
            min-height: calc(100vh - 60px);
        }

        .homeheader {
            /* position: absolute; */
            text-align: center;
            font-size: 5rem;
        }

        .container {
            max-width: 900px;
            background: #ffefe4;
            position: relative;
            padding: 20px;
            border-radius: 15px;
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

                <div class="container">
                    <?php

                    if (isset($_SESSION["admin_login"])) {
                        $admin_id = $_SESSION["admin_login"];
                        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $admin_id");
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    }

                    ?>

                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                        header("location: search_cat.php");
                    } else {
                        $cat_id = $_POST["val"];
                        $cat_name = $_POST["name_val"];
                        // echo $cat_id;
                        if (isset($_POST["val"]) && $_POST["name_val"] == '') {
                            $sql_cat = "SELECT * FROM cat WHERE cat_id = :cat_id";

                            $stmt = $conn->prepare($sql_cat);
                            $stmt->execute([
                                ":cat_id" => $cat_id

                            ]);
                            if ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $cat_id = $cat["cat_id"];
                                $cat_name = $cat["cat_name"];
                                $cat_breeds = $cat["cat_breeds"];
                                $cat_gender = $cat["cat_gender"];
                                $cat_characteristic = $cat["cat_characteristic"];
                                $cat_address = $cat["cat_address"];
                                $cat_province = $cat["cat_province"];
                                $cat_district = $cat["cat_district"];
                                $cat_subdistrict = $cat["cat_subdistrict"];
                                $cat_lostdate = $cat["cat_lostdate"];
                                $cat_tel = $cat["cat_tel"];
                                $cat_img = $cat["cat_img"];
                                $cat_stat = $cat["cat_stat"];
                            }
                        } else if (isset($_POST["name_val"]) && $_POST["val"] == '') {
                            $sql_cat2 = "SELECT * FROM cat WHERE cat_name = :cat_name";

                            $stmt2 = $conn->prepare($sql_cat2);
                            $stmt2->execute([
                                ":cat_name" => $cat_name

                            ]);
                            if ($cat = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                                $cat_id = $cat["cat_id"];
                                $cat_name = $cat["cat_name"];
                                $cat_breeds = $cat["cat_breeds"];
                                $cat_gender = $cat["cat_gender"];
                                $cat_characteristic = $cat["cat_characteristic"];
                                $cat_address = $cat["cat_address"];
                                $cat_province = $cat["cat_province"];
                                $cat_district = $cat["cat_district"];
                                $cat_subdistrict = $cat["cat_subdistrict"];
                                $cat_lostdate = $cat["cat_lostdate"];
                                $cat_tel = $cat["cat_tel"];
                                $cat_img = $cat["cat_img"];
                                $cat_stat = $cat["cat_stat"];
                            }
                        } else if (isset($_POST["name_val"]) && isset($_POST["val"])) {
                            $sql_cat3 = "SELECT * FROM cat WHERE cat_id = :cat_id and cat_name = :cat_name";
                            $stmt3 = $conn->prepare($sql_cat3);
                            $stmt3->execute([
                                ":cat_id" => $cat_id,
                                ":cat_name" => $cat_name
                            ]);
                            if ($cat = $stmt3->fetch(PDO::FETCH_ASSOC)) {
                                $cat_id = $cat["cat_id"];
                                $cat_name = $cat["cat_name"];
                                $cat_breeds = $cat["cat_breeds"];
                                $cat_gender = $cat["cat_gender"];
                                $cat_characteristic = $cat["cat_characteristic"];
                                $cat_address = $cat["cat_address"];
                                $cat_province = $cat["cat_province"];
                                $cat_district = $cat["cat_district"];
                                $cat_subdistrict = $cat["cat_subdistrict"];
                                $cat_lostdate = $cat["cat_lostdate"];
                                $cat_tel = $cat["cat_tel"];
                                $cat_img = $cat["cat_img"];
                                $cat_stat = $cat["cat_stat"];
                            }
                        };
                        // $stmt = $conn->prepare($sql_cat);
                        // $stmt->execute([
                        //     ":cat_id" => $cat_id,

                        // ]);
                        // if ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        //     $cat_id = $cat["cat_id"];
                        //     $cat_name = $cat["cat_name"];
                        //     $cat_breeds = $cat["cat_breeds"];
                        //     $cat_gender = $cat["cat_gender"];
                        //     $cat_characteristic = $cat["cat_characteristic"];
                        //     $cat_address = $cat["cat_address"];
                        //     $cat_province = $cat["cat_province"];
                        //     $cat_district = $cat["cat_district"];
                        //     $cat_subdistrict = $cat["cat_subdistrict"];
                        //     $cat_lostdate = $cat["cat_lostdate"];
                        //     $cat_tel = $cat["cat_tel"];
                        //     $cat_img = $cat["cat_img"];
                        //     $cat_stat = $cat["cat_stat"];
                        // }
                    }
                    ?>
                    <h3 class="mt-4">แก้ไขขัอมูลสถานะ</h3>
                    <form action="edit_cat.php" method="post" enctype="multipart/form-data">

                        <!-- <input type="hidden" value="<?php echo $cat_img; ?>" class="form-control" name="cat_img2"> -->
                        <h5>เกี่ยวกับแมวที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_id" class="form-label">รหัสแมว:</label>
                            <input type="text" readonly value="<?php echo $cat_id; ?>" class="form-control" name="cat_id">
                        </div>
                        <div class="mb-2">
                            <label for="cat_stat" class="form-label">สถานะการดำเนินการ:</label>
                            <!-- <input type="text" class="form-control" name="cat_stat" value="<?php echo $cat_stat; ?>"> -->
                            <input type="radio" name="cat_stat" id="" value="สูญหาย" <?php if ($cat_stat == "สูญหาย") {
                                                                                            echo "checked = 'checked'";
                                                                                        } ?>>สูญหาย
                            <input type="radio" name="cat_stat" id="" value="พบแล้ว" <?php if ($cat_stat == "พบแล้ว") {
                                                                                            echo "checked = 'checked'";
                                                                                        } ?>>พบแล้ว
                        </div>
                        <div class="mb-2">
                            <label for="cat_name" class="form-label">ชื่อแมว:</label>
                            <input type="text" readonly class="form-control" name="cat_name" value="<?php echo $cat_name; ?>">
                        </div>
                        <div class="mb-2 form-inline">
                            <label for="cat_breeds" class="form-label">พันธุ์แมว:</label>
                            <input type="text" readonly class="form-control" name="cat_breeds" value="<?php echo $cat_breeds; ?>">
                            <!-- <select  readonly name="cat_breeds" id="">
                    <option value="">กรุณาเลือก</option>
                    <option value="สกอตติชโฟลด์" <?php if ($cat_breeds == "สกอตติชโฟลด์") {
                                                        echo "selected = 'selected'";
                                                    } ?>>สกอตติชโฟลด์</option>
                    <option value="เปอร์เซีย" <?php if ($cat_breeds == "เปอร์เซีย") {
                                                    echo "selected = 'selected'";
                                                } ?>>เปอร์เซีย</option>
                    <option value="บริติชขนสั้น" <?php if ($cat_breeds == "บริติชขนสั้น") {
                                                        echo "selected = 'selected'";
                                                    } ?>>บริติชขนสั้น</option>
                    <option value="อเมริกันขนสั้น" <?php if ($cat_breeds == "อเมริกันขนสั้น") {
                                                        echo "selected = 'selected'";
                                                    } ?>>อเมริกันขนสั้น</option>
                    <option value="วิเชียรมาศ" <?php if ($cat_breeds == "วิเชียรมาศ") {
                                                    echo "selected = 'selected'";
                                                } ?>>วิเชียรมาศ</option>
                    <option value="ขาวมณี" <?php if ($cat_breeds == "ขาวมณี") {
                                                echo "selected = 'selected'";
                                            } ?>>ขาวมณี</option>
                    <option value="แมวจร" <?php if ($cat_breeds == "แมวจร") {
                                                echo "selected = 'selected'";
                                            } ?>>แมวจร</option>
                </select> -->
                            <!-- <input type="text" class="form-control" name="cat_breeds" aria-describedby="cat_breeds"> -->
                        </div>
                        <div class="mb-2">
                            <label for="cat_gender" class="form-label">เพศแมว:</label>
                            <input type="text" readonly class="form-control" name="cat_breeds" value="<?php echo $cat_gender; ?>">
                            <!-- <input type="text" class="form-control" name="cat_gender" aria-describedby="cat_gender"> -->
                            <!-- <input type="radio" name="cat_gender" id="" value="ผู้" <?php if ($cat_gender == "ผู้") {
                                                                                                echo "checked = 'checked'";
                                                                                            } ?>>ผู้
                <input type="radio" name="cat_gender" id="" value="เมีย" <?php if ($cat_gender == "เมีย") {
                                                                                echo "checked = 'checked'";
                                                                            } ?>>เมีย -->
                        </div>
                        <div class="mb-2">
                            <label for="cat_characteristic" class="form-label">รูปร่างลักษณะแมว:</label>
                            <input type="text" readonly class="form-control" name="cat_characteristic" value="<?php echo $cat_characteristic; ?>">
                        </div>
                        <h5>เกี่ยวกับที่อยู่ที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_address" class="form-label">ที่อยู่:</label>
                            <input type="text" readonly class="form-control" name="cat_address" value="<?php echo $cat_address; ?>">
                        </div>
                        <div class="mb-2">
                            <label for="cat_province" class="form-label">จังหวัด:</label>
                            <input type="text" readonly class="form-control" name="cat_province" value="<?php echo $cat_province; ?>">
                            <!-- <select class="form-control" name="cat_province" id="provinces">
                    <option value="-1" selected disabled>-กรุณาเลือกจังหวัด-</option>
                    <?php foreach ($arr_province as $province) { ?>
                        <option value="<?php echo $province->id ?>"><?php echo $province->name_th ?></option>
                    <?php } ?>
                </select> -->
                        </div>
                        <!-- <br> -->
                        <div class="mb-2">
                            <label for="cat_district" class="form-label">อำเภอ/เขต:</label>
                            <input type="text" readonly class="form-control" name="cat_district" value="<?php echo $cat_district; ?>">
                            <!-- <select class="form-control" name="cat_district" id="amphures">
                    <option value="" selected disabled>-กรุณาเลือกอำเภอ-</option>
                </select> -->
                        </div>
                        <!-- <br> -->
                        <div class="mb-2">
                            <label for="cat_subdistrict" class="form-label">ตำบล/แขวง:</label>
                            <input type="text" readonly class="form-control" name="cat_subdistrict" value="<?php echo $cat_subdistrict; ?>">
                            <!-- <select class="form-control" name="cat_subdistrict" id="districts">
                    <option value="" selected disabled>-กรุณาเลือกตำบล-</option>
                </select> -->
                        </div>
                        <h5>เกี่ยวกับเวลาที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_lostdate" class="form-label">วันที่:</label>
                            <!-- <input type="text" class="form-control" name="cat_date" aria-describedby="cat_date"> -->
                            <input type="date" readonly class="form-control" id="cat_lostdate" name="cat_lostdate" value="<?php echo $cat_lostdate; ?>">
                        </div>
                        <!-- <div class="mb-2">
                <label for="cat_month" class="form-label">เดือน</label>
                <input type="text" class="form-control" name="cat_month" aria-describedby="cat_month">
            </div>
            <div class="mb-2">
                <label for="cat_year" class="form-label">ปี</label>
                <input type="text" class="form-control" name="cat_year" aria-describedby="cat_year">
            </div> -->
                        <h5>ช่องทางติดต่อ</h5>
                        <div class="mb-2">
                            <label for="cat_tel" readonly class="form-label">หมายเลขโทรศัพท์:</label>
                            <input type="text" readonly class="form-control" name="cat_tel" value="<?php echo $cat_tel; ?>">
                        </div>
                        <div class="mb-2">
                            <label for="cat_img" class="form-label">รูปภาพ:</label>
                            <input type="hidden" class="form-control" name="cat_img" id="cat_imgInput" value="<?php echo $cat_img; ?>">
                            <img width="100%" src="upload/<?= $cat_img; ?>" id="cat_previewImg" alt="">
                        </div>
                        <div class="modal-footer">
                            <!-- <a href="update_status.php" class="btn btn-secondary">กลับ</a> -->
                            <button type="submit" name="updateCat" class="btn btn-success">อัปเดต</button>
                        </div>
                    </form>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
                <script>
                    let cat_imgInput = document.getElementById("cat_imgInput");
                    let cat_previewImg = document.getElementById("cat_previewImg");

                    cat_imgInput.onchange = evt => {
                        const [file] = cat_imgInput.files;
                        if (file) {
                            cat_previewImg.src = URL.createObjectURL(file);
                        }
                    }
                </script>

            </div>
        </div>

    </section>
    <script src="https://code.jquery.com/jquery-3.6.1.js"></script>
    <script>
        $window.scroll(function() {
            if ($(window).scrollTop()) {
                $("nav").addClass("black");

            } else {
                $("nav").removeClass("black");
            }
        });
    </script>





</body>

</html>
<?php include('province_script.php'); ?>