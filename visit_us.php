<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Us Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="body_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" class="rel">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* body {
            width: 1000px;
            margin: 3rem auto;
        } */

        .container {
            max-width: 550px;

        }

        .visit-form {
            /* top: 200px; */
            margin-top: 100px;
        }
    </style>
</head>

<body>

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
    <!-- <div class="signup_menu">
        <a href="signup.php">ลงทะเบียน</a> <a href="signin.php">เข้าสู่ระบบ</a> <a href="logout.php" class="btn btn-danger">ลงชื่อออก</a>
    </div>
    <div class="home_menu">
        <a href="index.php">หน้าแรก</a>
    </div> -->
    <section class="visit-form">
    <section style="padding-top:30px; padding-bottom:20px; background:#E8E8E8; background-image:url(img/bg-page-contact.jpg); background-position:left bottom; background-repeat:no-repeat;">
	<div class="container">
		<div class="col-md-12 col-sm-12 card-default">
			<div class="col-md-12">
				<div class="card-title-text">
					<span>
						<i class="fas fa-chevron-circle-right"></i>
						เกี่ยวกับเรา					</span>
				</div>
				<div style="font-size:17px; line-height:25px;">
					<div align="center">
						<br>
                        <img src = "images/image3.jpg" style="width:100%; width:800px; height:auto;">
                        <br><br>
					</div>
                    <strong class="text-purple">
					web application					</strong> :
					สำหรับการตามหาแมว					<br>
					<strong class="text-purple">
					โดย					</strong> :	 เกิดขึ้นจากความตั้งใจของนิสิตนักศึกษา ที่ต้องการ สร้างช่องทางสำหรับการตามหาแมวที่สูญหาย โดยจัดทำเว็บแอปพลิเคชัน FALCAT ขึ้น เพื่อให้บุคคลทั่วไป สามารถเข้าถึงได้ง่าย ใช้งานได้สะดวก. <br>
					
					<div align="center" style=" margin-top:15px;background:#E8E8E8; padding:10px; border-radius:10px; box-shadow:0px 5px 15px #999;">
                        "Have a chance to meet"
						<br>"เรามาช่วยกันเพิ่มโอกาสให้แมวได้เจอเจ้าของกันเร็วๆ นะคะ"
					</div>
				</div>
			</div>
			<div class="col-md-6">
				
			</div>
			<!--<div class="col-md-12">
				<img src="img/map-cat.jpg" width="100%" />
			</div>-->
			<!--<div class="col-md-12" align="center"><br>
                <a href="https://shorturl.asia/8vjGa" target="_blank" class="btn btn-primary btn-lg">นำทางด้วย Google Map คลิก!!</a><br><br>
                
				<iframe src="https://www.google.com/maps/d/embed?mid=1Xyt3aJ0HIyUGcjyOYTPJ2jxm7mM&hl=en&ehbc=2E312F" width="1200" height="500"></iframe>
                
                <a href="https://shorturl.asia/8vjGa" target="_blank"></a>
			</div>
		</div>
	</div>-->
</section>
    </section>

</body>

</html>