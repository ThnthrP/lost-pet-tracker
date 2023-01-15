<?php

    session_start();
    require_once "config/db.php";

    if (isset($_POST["insertCat"])) {
        $cat_name = $_POST["cat_name"];
        $cat_breeds = $_POST["cat_breeds"];
        $cat_gender = $_POST["cat_gender"];
        $cat_characteristic = $_POST["cat_characteristic"];
        $cat_address = $_POST["cat_address"];
        $cat_subdistrict = $_POST["cat_subdistrict"];
        $cat_district = $_POST["cat_district"];
        $cat_province = $_POST["cat_province"];
        $cat_lostdate = $_POST["cat_lostdate"];
        $cat_tel = $_POST["cat_tel"];
        $cat_img = $_FILES["cat_img"];

        list($cat_year, $cat_month, $cat_date) = explode('-', $cat_lostdate);

        $sql_province = "SELECT id FROM provinces WHERE id ='$cat_province'";
        $stmt_province = $conn->prepare($sql_province);
        $stmt_province->execute();
        $province = $stmt_province->fetchAll(PDO::FETCH_OBJ);

        // $cat_year = date("Y", $cat_lostdate); 
        // $cat_month = date("m", $cat_lostdate); 
        // $cat_date = date("d", $cat_lostdate);

        $allow = array('jpg', 'jpeg', 'png');
        $extension = explode(".", $cat_img["name"]);
        $fileActExt = strtolower(end($extension));
        $fileNew = rand() . "." . $fileActExt;
        $filePath = "upload/".$fileNew;

        $user_id = $_SESSION["user_login"];
        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $user_id = $row["user_id"];
        
        if (empty($cat_name)) {
            $_SESSION["error"] = "กรุณากรอกชื่อแมว";
            header("location: cat.php");
        } else if (empty($cat_breeds)) {
            $_SESSION["error"] = "กรุณาระบุพันธุ์แมว";
            header("location: cat.php");
        } else if (empty($cat_gender)) {
            $_SESSION["error"] = "กรุณาระบุเพศแมว";
            header("location: cat.php");
        } else if (empty($cat_characteristic)) {
            $_SESSION["error"] = "กรุณากรอกรูปร่างลักษณะแมว";
            header("location: cat.php");
        } else if (empty($cat_address)) {
            $_SESSION["error"] = "กรุณากรอกที่อยู่";
            header("location: cat.php");
        } else if (empty($cat_subdistrict)) {
            $_SESSION["error"] = "กรุณากรอกตำบล/แขวง";
            header("location: cat.php");
        } else if (empty($cat_district)) {
            $_SESSION["error"] = "กรุณากรอกอำเภอ/เขต";
            header("location: cat.php");
        } else if (empty($cat_province)) {
            $_SESSION["error"] = "กรุณากรอกจังหวัด";
            header("location: cat.php");
        } else if (empty($cat_lostdate)) {
            $_SESSION["error"] = "กรุณากรอกวันที่ที่สูญหาย";
            header("location: cat.php");
        } else if (empty($cat_tel)) {
            $_SESSION["error"] = "กรุณากรอกหมายเลขโทรศัพท์";
            header("location: cat.php");
        } 
        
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
                        header("location: cat.php");
                    } else {
                        $_SESSION["error"] = "มีบางอย่างผิดพลาด";
                        header("location: cat.php");
                    }
                }
            }
        }
    }
?>