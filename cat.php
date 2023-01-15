<?php

session_start();
require_once "config/db.php";
// mysqli_query($conn, "SET NAMES 'utf8' ");
$sql = "SET NAMES 'utf8' ";
$query = $conn->prepare($sql);
$query->execute();
error_reporting(error_reporting() & ~E_NOTICE);
date_default_timezone_set('Asia/Bangkok');

if (isset($_POST["insertCat"])) {
    $cat_name = $_POST["cat_name"];
    $cat_breeds = $_POST["cat_breeds"];

    if ($cat_breeds == "other") {
        $cat_breeds = $_POST["breed-other"];
    }

    if (isset($_POST["cat_gender"])) {
        $cat_gender = $_POST["cat_gender"];
    }

    $cat_characteristic = $_POST["cat_characteristic"];
    $cat_address = $_POST["cat_address"];

    if (isset($_POST["cat_subdistrict"])) {
        $cat_subdistrict = $_POST["cat_subdistrict"];
        $sql_subdistrict = "SELECT id, name_th FROM districts WHERE id = '$cat_subdistrict'";
        $stmt_subdistrict = $conn->prepare($sql_subdistrict);
        $stmt_subdistrict->execute();
        $row_subdistrict = $stmt_subdistrict->fetch(PDO::FETCH_ASSOC);
        $cat_subdistrict = $row_subdistrict["name_th"];
    }

    if (isset($_POST["cat_district"])) {
        $cat_district = $_POST["cat_district"];
        $sql_district = "SELECT id, name_th FROM amphures WHERE id = '$cat_district'";
        $stmt_district = $conn->prepare($sql_district);
        $stmt_district->execute();
        $row_district = $stmt_district->fetch(PDO::FETCH_ASSOC);
        $cat_district = $row_district["name_th"];
    }

    if (isset($_POST["cat_province"])) {
        $cat_province = $_POST["cat_province"];
        $sql_province = "SELECT id, name_th FROM provinces WHERE id = '$cat_province'";
        $stmt_province = $conn->prepare($sql_province);
        $stmt_province->execute();
        $row_province = $stmt_province->fetch(PDO::FETCH_ASSOC);
        $cat_province = $row_province["name_th"];
    }

    $cat_tel = $_POST["cat_tel"];
    $cat_img = $_FILES["cat_img"];

    if (isset($_POST["cat_lostdate"])) {
        $cat_lostdate = $_POST["cat_lostdate"];

        $arr_datelist = explode('-', $cat_lostdate);

        if (count($arr_datelist) !== 3) {
            // error
        } else {
            list($cat_year, $cat_month, $cat_date) = $arr_datelist;
        }

        // $cat_year = $arr_datelist[0];
        // $cat_month = $arr_datelist[1];
        // $cat_date = $arr_datelist[2];

    }

    // $cat_year = date("Y", $cat_lostdate); 
    // $cat_month = date("m", $cat_lostdate); 
    // $cat_date = date("d", $cat_lostdate);

    $allow = array('jpg', 'jpeg', 'png');
    $extension = explode(".", $cat_img["name"]);
    $fileActExt = strtolower(end($extension));
    $fileNew = rand() . "." . $fileActExt;
    $filePath = "upload/" . $fileNew;

    $user_id = $_SESSION["user_login"];
    $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_id = $row["user_id"];

    if (empty($cat_name)) {
        $_SESSION["error"] = "กรุณากรอกชื่อแมว";
        // header("location: cat.php");
    } else if (empty($cat_breeds)) {
        $_SESSION["error"] = "กรุณาระบุพันธุ์แมว";
        // header("location: cat.php");
    } else if (empty($cat_gender)) {
        $_SESSION["error"] = "กรุณาระบุเพศแมว";
        // header("location: cat.php");
    } else if (empty($cat_characteristic)) {
        $_SESSION["error"] = "กรุณากรอกรูปร่างลักษณะแมว";
        // header("location: cat.php");
    } else if (empty($cat_address)) {
        $_SESSION["error"] = "กรุณากรอกที่อยู่";
        // header("location: cat.php");
    } else if (empty($cat_province)) {
        $_SESSION["error"] = "กรุณากรอกจังหวัด";
        // header("location: cat.php");
    } else if (empty($cat_district)) {
        $_SESSION["error"] = "กรุณากรอกอำเภอ/เขต";
        // header("location: cat.php");
    } else if (empty($cat_subdistrict)) {
        $_SESSION["error"] = "กรุณากรอกตำบล/แขวง";
        // header("location: cat.php");
    } else if (empty($cat_lostdate)) {
        $_SESSION["error"] = "กรุณากรอกวันที่ที่สูญหาย";
        // header("location: cat.php");
    } else if (empty($cat_tel)) {
        $_SESSION["error"] = "กรุณากรอกหมายเลขโทรศัพท์";
        // header("location: cat.php");
    } else {

        if (in_array($fileActExt, $allow)) {
            if ($cat_img["size"] > 0 && $cat_img["error"] == 0) {
                if (move_uploaded_file($cat_img["tmp_name"], $filePath)) {
                    $stmt = $conn->prepare("INSERT INTO cat(cat_name, cat_breeds, cat_gender, cat_characteristic, 
                                                    cat_address, cat_subdistrict,
                                                    cat_district, cat_province, cat_lostdate, cat_date,
                                                    cat_month, cat_year, cat_tel, cat_img, user_id) 
                                            VALUES(:cat_name, :cat_breeds, :cat_gender, :cat_characteristic, 
                                                :cat_address, :cat_subdistrict,
                                                :cat_district, :cat_province, :cat_lostdate, :cat_date,
                                                :cat_month, :cat_year, :cat_tel, :cat_img, :user_id)");
                    $stmt->bindParam(":cat_name", $cat_name);
                    $stmt->bindParam(":cat_breeds", $cat_breeds);
                    $stmt->bindParam(":cat_gender", $cat_gender);
                    $stmt->bindParam(":cat_characteristic", $cat_characteristic);
                    $stmt->bindParam(":cat_address", $cat_address);
                    $stmt->bindParam(":cat_subdistrict", $cat_subdistrict);
                    $stmt->bindParam(":cat_district", $cat_district);
                    $stmt->bindParam(":cat_province", $cat_province);
                    $stmt->bindParam(":cat_lostdate", $cat_lostdate);
                    $stmt->bindParam(":cat_date", $cat_date);
                    $stmt->bindParam(":cat_month", $cat_month);
                    $stmt->bindParam(":cat_year", $cat_year);
                    $stmt->bindParam(":user_id", $user_id);
                    $stmt->bindParam(":cat_tel", $cat_tel);
                    $stmt->bindParam(":cat_img", $fileNew);
                    $stmt->execute();
                    if ($stmt) {
                        $_SESSION["success"] = "บันทึกข้อมูลเรียบร้อยแล้ว!";
                        // header("location: cat.php");
                    } else {
                        $_SESSION["error"] = "มีบางอย่างผิดพลาด";
                        // header("location: cat.php");
                    }
                }
            }
        } else {
            $_SESSION["error"] = "กรุณาอัปโหลดรูปภาพ";
            // header("location: cat.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Cat Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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

        .signup_menu {
            text-align: right;
        }

        .home_menu {
            text-align: left;
        }

        .container {
            max-width: 550px;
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
                    <h3 class="mt-4">กรอกข้อมูลเกี่ยวกับแมว</h3>
                    <form action="" method="post" enctype="multipart/form-data">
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

                        <h5>เกี่ยวกับแมวที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_name" class="form-label">ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="cat_name" aria-describedby="cat_name" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                            echo $cat_name;
                                                                                                                        } ?>">
                        </div>
                        <div class="mb-2">
                            <label for="cat_breeds" class="form-label">พันธุ์ <span class="text-danger">*</span></label>
                            <select name="cat_breeds" id="">
                                <option value="">กรุณาเลือก</option>
                                <?php foreach ($arr_breed as $breed) { ?>
                                    <option value="<?php echo $breed->breed_name ?>"><?php if (isset($_POST["insertCat"]) && $cat_breeds == "$breed->breed_name") { echo "selected = 'selected'"; } ?><?php echo $breed->breed_name ?></option>
                                <?php } ?>
                                
                                <!-- <option value="สกอตติชโฟลด์" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "สกอตติชโฟลด์") {
                                                                    echo "selected = 'selected'";
                                                                } ?>>สกอตติชโฟลด์</option>
                                <option value="เปอร์เซีย" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "เปอร์เซีย") {
                                                                echo "selected = 'selected'";
                                                            } ?>>เปอร์เซีย</option>
                                <option value="บริติชขนสั้น" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "บริติชขนสั้น") {
                                                                    echo "selected = 'selected'";
                                                                } ?>>บริติชขนสั้น</option>
                                <option value="อเมริกันขนสั้น" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "อเมริกันขนสั้น") {
                                                                    echo "selected = 'selected'";
                                                                } ?>>อเมริกันขนสั้น</option>
                                <option value="ไทย" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "ไทย") {
                                                                echo "selected = 'selected'";
                                                            } ?>>ไทย</option>
                                <option value="วิเชียรมาศ" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "วิเชียรมาศ") {
                                                                echo "selected = 'selected'";
                                                            } ?>>วิเชียรมาศ</option>
                                <option value="ขาวมณี" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "ขาวมณี") {
                                                            echo "selected = 'selected'";
                                                        } ?>>ขาวมณี</option>
                                <option value="แมวจร" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "แมวจร") {
                                                            echo "selected = 'selected'";
                                                        } ?>>แมวจร</option>
                                <option value="ไทยผสมเปอร์เซีย" <?php if (isset($_POST["insertCat"]) && $cat_breeds == "ไทยผสมเปอร์เซีย") {
                                                            echo "selected = 'selected'";
                                                        } ?>>ไทยผสมเปอร์เซีย</option> -->
                            </select>
                            <input class="form-check-input" type="checkbox" name="cat_breeds" value="other">อื่นๆ: <input type="text" name="breed-other">
                            <!-- <input type="text" class="form-control" name="cat_breeds" aria-describedby="cat_breeds"> -->
                        </div>
                        <div class="mb-2-radio">
                            <label for="cat_gender" class="form-label">เพศแมว <span class="text-danger">*</span></label>
                            <!-- <input type="text" class="form-control" name="cat_gender" aria-describedby="cat_gender"> -->
                            <input type="radio" name="cat_gender" id="" value="ผู้" <?php if (isset($_POST["insertCat"]) && isset($_POST["cat_gender"]) == "ผู้") {
                                                                                        echo "checked = 'checked'";
                                                                                    } ?>>ผู้
                            <input type="radio" name="cat_gender" id="" value="เมีย" <?php if (isset($_POST["insertCat"]) && isset($_POST["cat_gender"]) == "เมีย") {
                                                                                            echo "checked = 'checked'";
                                                                                        } ?>>เมีย
                        </div>
                        <div class="mb-2">
                            <label for="cat_characteristic" class="form-label">ลักษณะนิสัย <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="cat_characteristic" aria-describedby="cat_characteristic" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                                                echo $cat_characteristic;
                                                                                                                                            } ?>">
                        </div>
                        <h5>เกี่ยวกับที่อยู่ที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_address" class="form-label">ที่อยู่ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="cat_address" aria-describedby="cat_address" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                                    echo $cat_address;
                                                                                                                                } ?>">
                        </div>
                        <div class="mb-2">
                            <label>จังหวัด <span class="text-danger">*</span></label>
                            <select class="form-control" name="cat_province" id="provinces">
                                <option value="-1" selected disabled>-กรุณาเลือกจังหวัด-</option>
                                <?php foreach ($arr_province as $province) { ?>
                                    <option value="<?php echo $province->id ?>"><?php echo $province->name_th ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <!-- <br> -->
                        <div class="mb-2">
                            <label for="cat_district" class="form-label">อำเภอ/เขต <span class="text-danger">*</span></label>
                            <select class="form-control" name="cat_district" id="amphures">
                                <option value="" selected disabled>-กรุณาเลือกอำเภอ-</option>
                            </select>
                        </div>
                        <!-- <br> -->
                        <div class="mb-2">
                            <label for="cat_subdistrict" class="form-label">ตำบล/แขวง <span class="text-danger">*</span></label>
                            <select class="form-control" name="cat_subdistrict" id="districts">
                                <option value="" selected disabled>-กรุณาเลือกตำบล-</option>
                            </select>
                        </div>
                        <h5>เกี่ยวกับเวลาที่สูญหาย</h5>
                        <div class="mb-2">
                            <label for="cat_lostdate" class="form-label">วันที่ <span class="text-danger">*</span></label>
                            <!-- <input type="text" class="form-control" name="cat_date" aria-describedby="cat_date"> -->
                            <input type="date" class="form-control" id="cat_lostdate" name="cat_lostdate" aria-describedby="cat_lostdate" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                                                        echo $cat_lostdate;
                                                                                                                                                    } ?>">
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
                            <label for="cat_tel" class="form-label">หมายเลขโทรศัพท์ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="cat_tel" aria-describedby="cat_tel" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                            echo $cat_tel;
                                                                                                                        } ?>">
                        </div>
                        <div class="mb-2">
                            <label for="cat_img" class="form-label">รูปภาพ <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="cat_img" id="cat_imgInput" value="<?php if (isset($_POST["insertCat"])) {
                                                                                                                echo $cat_img;
                                                                                                            } ?>">
                            <img src="" id="cat_previewImg" alt="">
                        </div>
                        <!-- <a href="user.php" class="btn btn-primary">กลับ</a> -->
                        <div class="modal-footer">
                            <button type="submit" name="insertCat" class="btn btn-primary">บันทึก</button>
                        </div>

                    </form>
                </div>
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
    </section>

</body>

</html>
<?php include('province_script.php'); ?>