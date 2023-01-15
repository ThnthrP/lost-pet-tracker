<?php

    session_start();
    require_once "config/db.php";

    if (isset($_POST["insertInstitute"])) {
        $i_name = $_POST["i_name"];
        $i_desc = $_POST["i_desc"];
        $i_address = $_POST["i_address"];
        $i_tel = $_POST["i_tel"];
        $i_email = $_POST["i_email"];

        $user_id = $_SESSION["admin_login"];
        $stmt = $conn->query("SELECT * FROM user_group1 WHERE user_id = $user_id");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $user_id = $row["user_id"];

        if (empty($i_name)) {
            $_SESSION["error"] = "กรุณากรอกชื่อหน่วยงาน";
            header("location: institute.php");
        } else if (empty($i_desc)) {
            $_SESSION["error"] = "กรุณากรอกเกี่ยวกับหน่วยงาน";
            header("location: institute.php");
        } else if (empty($i_address)) {
            $_SESSION["error"] = "กรุณากรอกที่อยู่หน่วยงาน";
            header("location: institute.php");
        } else if (empty($i_tel)) {
            $_SESSION["error"] = "กรุณากรอกหมายเลขติดต่อหน่วยงาน";
            header("location: institute.php");
        } else if (empty($i_email)) {
            $_SESSION["error"] = "กรุณากรอกอีเมลหน่วยงาน";
            header("location: institute.php");
        } else if (!filter_var($i_email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["error"] = "รูปแบบอีเมลไม่ถูกต้อง";
            header("location: institute.php");
        } else {
            try {
                if (!isset($_SESSION["error"])) {
                    $stmt = $conn->prepare("INSERT INTO institute(i_name, i_desc, i_address, i_tel, i_email, user_id) 
                                            VALUES(:i_name, :i_desc, :i_address, :i_tel, :i_email, :user_id)");
                    $stmt->bindParam(":i_name", $i_name);
                    $stmt->bindParam(":i_desc", $i_desc);
                    $stmt->bindParam(":i_address", $i_address);
                    $stmt->bindParam(":i_tel", $i_tel);
                    $stmt->bindParam(":i_email", $i_email);
                    $stmt->bindParam(":user_id", $user_id);
                    $stmt->execute();
                    $_SESSION["success"] = "บันทึกข้อมูลเรียบร้อยแล้ว!";
                    header("location: institute.php");
                } else {
                    $_SESSION["error"] = "มีบางอย่างผิดพลาด";
                    header("location: institute.php");
                }

            } catch(PDOException $e) {
                echo $e->getMessage();
            }
        }
        
    }

?>