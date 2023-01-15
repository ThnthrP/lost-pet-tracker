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
    <title>Report Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <style>
        .highcharts-figure,
        .highcharts-data-table table {
            min-width: 310px;
            max-width: 800px;
            margin: 1em auto;
        }

        #container {
            height: 400px;
        }

        .highcharts-data-table table {
            font-family: Verdana, sans-serif;
            border-collapse: collapse;
            border: 1px solid #ebebeb;
            margin: 10px auto;
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        .highcharts-data-table caption {
            padding: 1em 0;
            font-size: 1.2em;
            color: #555;
        }

        .highcharts-data-table th {
            font-weight: 600;
            padding: 0.5em;
        }

        .highcharts-data-table td,
        .highcharts-data-table th,
        .highcharts-data-table caption {
            padding: 0.5em;
        }

        .highcharts-data-table thead tr,
        .highcharts-data-table tr:nth-child(even) {
            background: #f8f8f8;
        }

        .highcharts-data-table tr:hover {
            background: #f1f7ff;
        }

        /* devbanban.com */
    </style>
    <!-- highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/data.js"></script>
    <script src="https://code.highcharts.com/modules/drilldown.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>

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
                    <!-- <h3 class="mt-4">Welcome Admin, <?php echo $row["fname"] . " " . $row["lname"] ?></h3> -->
                    <br>
                    <center>
                        <h4>รายงานการออกสถิติของแมวที่สูญหาย</h4>
                    </center>
                    <hr>
                    <?php
                    echo "วันที่: " . date('d-m-Y');
                    ?>
                    <hr>

                    <!-- <form action="" method="POST"> -->

                    <!-- <h5>เลือกคุณลักษณะ</h5>

                        <p>คุณลักษณะ <span class="text-danger">*</span>:</p>
                        <div class="row">
                            <div class="col-md-4">
                                <input type="checkbox" name="cat_breed" id="breedCheck" value="พันธุ์" onclick="breedFunction()"> พันธุ์ <span class="text-danger">*</span>
                                <p id="list_breed" style="display:none"><label for="cat_breeds" class="form-label">พันธุ์:</label>
                                    <select name="cat_breed" id="">
                                        <option value="-1">-ไม่ระบุ-</option>
                                        <?php foreach ($arr_breed as $breed) { ?>
                                            <option value="<?php echo $breed->breed_name ?>"><?php echo $breed->breed_name ?></option>
                                        <?php } ?>
                                    </select>
                                    <script>
                                        function breedFunction() {
                                            var checkBox = document.getElementById("breedCheck");
                                            var list = document.getElementById("list_breed");
                                            if (checkBox.checked == true) {
                                                list.style.display = "block";
                                            } else {
                                                list.style.display = "none";
                                            }
                                        }
                                    </script>
                                </p>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="cat_province" id="provinceCheck" value="จังหวัด" onclick="provinceFunction()"> จังหวัด <span class="text-danger">*</span>
                                <p id="list_province" style="display:none"><label for="cat_months" class="form-label">จังหวัด:</label>
                                    <select name="cat_province" id="">
                                        <option value="-1">-ไม่ระบุ-</option>
                                        <?php foreach ($arr_province as $province) { ?>
                                            <option value="<?php echo $province->name_th ?>"><?php echo $province->name_th ?></option>
                                        <?php } ?>
                                    </select>
                                    <script>
                                        function provinceFunction() {
                                            var checkBox = document.getElementById("provinceCheck");
                                            var list = document.getElementById("list_province");
                                            if (checkBox.checked == true) {
                                                list.style.display = "block";
                                            } else {
                                                list.style.display = "none";
                                            }
                                        }
                                    </script>
                                </p>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="cat_period" id="periodCheck" value="ช่วงเวลา" onclick="periodFunction()"> ช่วงเวลา <span class="text-danger">*</span>
                                <p id="list_period" style="display:none"><label for="cat_months" class="form-label">เดือน <span class="text-danger">*</span>:</label>
                                    <select name="cat_month" id="">
                                        <option value="-1">-ไม่ระบุ-</option>
                                        <option value="01">มกราคม</option>
                                        <option value="02">กุมภาพันธ์</option>
                                        <option value="03">มีนาคม</option>
                                        <option value="04">เมษายน</option>
                                        <option value="05">พฤษภาคม</option>
                                        <option value="06">มิถุนายน</option>
                                        <option value="07">กรกฎาคม</option>
                                        <option value="08">สิงหาคม</option>
                                        <option value="09">กันยายน</option>
                                        <option value="10">ตุลาคม</option>
                                        <option value="11">พฤศจิกายน</option>
                                        <option value="12">ธันวาคม</option>
                                    </select>
                                    <label for="cat_years" class="form-label">ปี <span class="text-danger">*</span>:</label>
                                    <select name="cat_year" id="">
                                        <option value="-1">-ไม่ระบุ-</option>
                                        <option value="2022">2022</option>
                                    </select>
                                    <script>
                                        function periodFunction() {
                                            var checkBox = document.getElementById("periodCheck");
                                            var list = document.getElementById("list_period");
                                            if (checkBox.checked == true) {
                                                list.style.display = "block";
                                            } else {
                                                list.style.display = "none";
                                            }
                                        }
                                    </script>
                                </p>
                            </div>
                        </div>

                        <center>
                            <button type="submit" name="genReport" class="btn btn-primary">ค้นหา</button>
                            <hr style="width:60%">
                        </center>

                    </form> -->

                    <!-- <center>
                        <h4>ผลการค้นหา (สถิติ)</h4>
                    </center>
                    <br> -->


                    <div class="row">
                        <div class="col-md-12">
                            <?php


                            $stmt = $conn->query("SELECT COUNT(cat_id) AS amount, cat_breeds FROM cat GROUP BY cat_breeds ORDER BY COUNT(cat_breeds) DESC");
                            $stmt->execute();
                            $result = $stmt->fetchAll();
                            // $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            // $result = $stmt->fetch(PDO::FETCH_ASSOC);
                            $report_data = array();
                            foreach ($result as $rs) {
                                /*
โครงสร้างข้อมูลของกราฟ
		{
		name: "Chrome",
		y: 62.74,
		drilldown: "Chrome"
		},
*/
                                //ทำข้อมูลให้ถูกโครงสร้างก่อนนำไปแสดงในกราฟ docs : https://www.highcharts.com/demo/column-drilldown
                                $report_data[] = '
{
	name:' . '"' . $rs['cat_breeds'] . '"' . ',' //label
                                    . 'y:' . $rs['amount'] . //ตัวเลขยอดขาย
                                    ','
                                    . 'drilldown:' . '"' . $rs['cat_breeds'] . '"' . ',' //label ด้านล่าง
                                    . '}';
                            }
                            //ตัด , ตัวสุดท้ายออก
                            $report_data = implode(",", $report_data);

                            ?>

                            <div class="container">
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-10">
                                        <br>
                                        <!-- <b> แสดงโครงสร้างข้อมูลที่จะนำไปแสดงในกราฟ </b><br>
                                        <?= $report_data; ?> -->
                                        <hr>
                                        <figure class="highcharts-figure">
                                            <div id="container"></div>
                                            <!-- <p class="highcharts-description">.</p> -->
                                        </figure>
                                        <script>
                                            // Create the chart
                                            Highcharts.chart('container', {
                                                chart: {
                                                    type: 'column'
                                                },
                                                title: {
                                                    text: 'สถิติยอดของพันธุ์แมวแต่ละพันธุ์'
                                                },
                                                subtitle: {
                                                    text: 'จากฐานข้อมูล'
                                                },
                                                accessibility: {
                                                    announceNewData: {
                                                        enabled: true
                                                    }
                                                },
                                                xAxis: {
                                                    type: 'category'
                                                },
                                                yAxis: {
                                                    title: {
                                                        text: 'จำนวน'
                                                    }
                                                },
                                                legend: {
                                                    enabled: false
                                                },
                                                plotOptions: {
                                                    series: {
                                                        borderWidth: 0,
                                                        dataLabels: {
                                                            enabled: true,
                                                            format: '{point.y} ตัว'
                                                        }
                                                    }
                                                },
                                                tooltip: {
                                                    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                                                    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y} ตัว</b> of total<br/>'
                                                },
                                                series: [{
                                                    name: "ยอดของพันธุ์แมวแต่ละพันธุ์",
                                                    colorByPoint: true,
                                                    //เอาข้อมูลมา echo ตรงนี้
                                                    data: [<?= $report_data; ?>]
                                                }]
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>

                            <h4>-พันธ์ุ-</h4>
                            <table class="table table-bordered">
                                <thead class="alert-info" align="center">
                                    <tr>
                                        <!-- <th scope="col">#</th> -->
                                        <th scope="col">พันธุ์</th>
                                        <th scope="col">จำนวน</th>
                                    </tr>
                                </thead>
                                <tbody align="center">
                                    <?php
                                    $stmt = $conn->query("SELECT COUNT(cat_id), cat_breeds FROM cat GROUP BY cat_breeds ORDER BY COUNT(cat_breeds) DESC");
                                    $stmt->execute();
                                    $max = 0;
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <?php
                                        if ($row["COUNT(cat_id)"] > $max) {
                                            $max = $row["COUNT(cat_id)"];
                                            $max_breed = $row["cat_breeds"];
                                        }
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $row['cat_breeds']; ?></th>
                                            <td><?= $row["COUNT(cat_id)"]; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <h5>พันธุ์ที่มีจำนวนมากที่สุดคือ <?= $max_breed ?> </h5>
                            <hr>

                            <h4>-จังหวัด-</h4>
                            <table class="table table-bordered">
                                <thead class="alert-info" align="center">
                                    <tr>
                                        <!-- <th scope="col">#</th> -->
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">จำนวน</th>
                                    </tr>
                                </thead>
                                <tbody align="center">
                                    <?php
                                    $stmt = $conn->query("SELECT COUNT(cat_id), cat_province FROM cat GROUP BY cat_province ORDER BY COUNT(cat_province) DESC");
                                    $stmt->execute();
                                    $max = 0;
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <?php
                                        if ($row["COUNT(cat_id)"] > $max) {
                                            $max = $row["COUNT(cat_id)"];
                                            $max_province = $row["cat_province"];
                                        }
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $row['cat_province']; ?></th>
                                            <td><?= $row["COUNT(cat_id)"]; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <h5>จังหวัดที่มีจำนวนมากที่สุดคือ <?= $max_province ?> </h5>
                            <hr>

                            <h4>-เดือน-</h4>
                            <table class="table table-bordered">
                                <thead class="alert-info" align="center">
                                    <tr>
                                        <!-- <th scope="col">#</th> -->
                                        <th scope="col">เดือน</th>
                                        <th scope="col">จำนวน</th>
                                    </tr>
                                </thead>
                                <tbody align="center">
                                    <?php
                                    $stmt = $conn->query("SELECT COUNT(cat_id), cat_month FROM cat GROUP BY cat_month ORDER BY COUNT(cat_month) DESC");
                                    $stmt->execute();
                                    $max = 0;
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <?php
                                        if ($row["COUNT(cat_id)"] > $max) {
                                            $max = $row["COUNT(cat_id)"];
                                            $max_month = $row["cat_month"];

                                            if ($max_month == "01") {
                                                $max_month = "มกราคม";
                                            } else if ($max_month == "02") {
                                                $max_month = "กุมภาพันธ์";
                                            } else if ($max_month == "03") {
                                                $max_month = "มีนาคม";
                                            } else if ($max_month == "04") {
                                                $max_month = "เมษายน";
                                            } else if ($max_month == "05") {
                                                $max_month = "พฤษภาคม";
                                            } else if ($max_month == "06") {
                                                $max_month = "มิถุนายน";
                                            } else if ($max_month == "07") {
                                                $max_month = "กรกฎาคม";
                                            } else if ($max_month == "08") {
                                                $max_month = "สิงหาคม";
                                            } else if ($max_month == "09") {
                                                $max_month = "กันยายน";
                                            } else if ($max_month == "10") {
                                                $max_month = "ตุลาคม";
                                            } else if ($max_month == "11") {
                                                $max_month = "พฤศจิกายน";
                                            } else if ($max_month == "12") {
                                                $max_month = "ธันวาคม";
                                            }
                                        }

                                        if ($row['cat_month'] == "01") {
                                            $row['cat_month'] = "มกราคม";
                                        } else if ($row['cat_month'] == "02") {
                                            $row['cat_month'] = "กุมภาพันธ์";
                                        } else if ($row['cat_month'] == "03") {
                                            $row['cat_month'] = "มีนาคม";
                                        } else if ($row['cat_month'] == "04") {
                                            $row['cat_month'] = "เมษายน";
                                        } else if ($row['cat_month'] == "05") {
                                            $row['cat_month'] = "พฤษภาคม";
                                        } else if ($row['cat_month'] == "06") {
                                            $row['cat_month'] = "มิถุนายน";
                                        } else if ($row['cat_month'] == "07") {
                                            $row['cat_month'] = "กรกฎาคม";
                                        } else if ($row['cat_month'] == "08") {
                                            $row['cat_month'] = "สิงหาคม";
                                        } else if ($row['cat_month'] == "09") {
                                            $row['cat_month'] = "กันยายน";
                                        } else if ($row['cat_month'] == "10") {
                                            $row['cat_month'] = "ตุลาคม";
                                        } else if ($row['cat_month'] == "11") {
                                            $row['cat_month'] = "พฤศจิกายน";
                                        } else if ($row['cat_month'] == "12") {
                                            $row['cat_month'] = "ธันวาคม";
                                        }
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $row['cat_month']; ?></th>
                                            <td><?= $row["COUNT(cat_id)"]; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <h5>เดือนที่มีจำนวนมากที่สุดคือ <?= $max_month ?> </h5>
                            <hr>

                            <h4>-ปี-</h4>
                            <table class="table table-bordered">
                                <thead class="alert-info" align="center">
                                    <tr>
                                        <!-- <th scope="col">#</th> -->
                                        <th scope="col">ปี</th>
                                        <th scope="col">จำนวน</th>
                                    </tr>
                                </thead>
                                <tbody align="center">
                                    <?php
                                    $stmt = $conn->query("SELECT COUNT(cat_id), cat_year FROM cat GROUP BY cat_year ORDER BY COUNT(cat_year) DESC");
                                    $stmt->execute();
                                    $max = 0;
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                                        <?php
                                        if ($row["COUNT(cat_id)"] > $max) {
                                            $max = $row["COUNT(cat_id)"];
                                            $max_year = $row["cat_year"];
                                        }
                                        ?>
                                        <tr>
                                            <th scope="row"><?= $row['cat_year']; ?></th>
                                            <td><?= $row["COUNT(cat_id)"]; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <h5>ปีที่มีจำนวนมากที่สุดคือ <?= $max_year ?> </h5>
                            <hr>

                        </div>
                    </div>

    </section>


</body>

</html>