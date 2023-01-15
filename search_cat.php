<?php

require_once "config/db.php";
if (isset($_POST["search"])) {
?>
    <h3>ผลการค้นหา</h3>
    <table class="table table-bordered" style="background-color: #fff">
        <thead class="alert-info">
            <tr>
                <th scope="col">#</th>
                <th scope="col">ชื่อแมว</th>
                <th scope="col">พันธุ์</th>
                <th scope="col">เพศ</th>
                <th scope="col">ลักษณะนิสัย</th>
                <th scope="col">ที่อยู่</th>
                <th scope="col">ตำบล</th>
                <th scope="col">อำเภอ</th>
                <th scope="col">จังหวัด</th>
                <th scope="col">วันที่</th>
                <th scope="col">เดือน</th>
                <th scope="col">ปี</th>
                <th scope="col">หมายเลขโทรศัพท์</th>
                <th scope="col">สถานะ</th>
                <th scope="col">รูปภาพ</th>
                <th scope="col">การดำเนินการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $cat_id = $_POST["cat_id"];
            $cat_name = $_POST["cat_name"];
            $query = $conn->query("SELECT * FROM cat WHERE cat_id = '" . $cat_id . "' or cat_name LIKE '" . $cat_name . "' ORDER BY cat_id DESC");
            $query->execute();
            while ($cat = $query->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <th scope="row"><?= $cat['cat_id']; ?></th>
                    <td><?= $cat['cat_name']; ?></td>
                    <td><?= $cat['cat_breeds']; ?></td>
                    <td><?= $cat['cat_gender']; ?></td>
                    <td><?= $cat['cat_characteristic']; ?></td>
                    <td><?= $cat['cat_address']; ?></td>
                    <td><?= $cat['cat_subdistrict']; ?></td>
                    <td><?= $cat['cat_district']; ?></td>
                    <td><?= $cat['cat_province']; ?></td>
                    <td><?= $cat['cat_date']; ?></td>
                    <td><?= $cat['cat_month']; ?></td>
                    <td><?= $cat['cat_year']; ?></td>
                    <td><?= $cat['cat_tel']; ?></td>
                    <td><?= $cat['cat_stat']; ?></td>
                    <td width="250px"><img width="100%" src="upload/<?= $cat['cat_img']; ?>" class="rounded" alt=""></td>
                    <td>
                        <!-- <a href="edit_cat.php?id=<?= $cat['cat_id']; ?>" class="btn btn-warning">แก้ไข</a> -->
                        <form action="edit_cat.php" method="POST">
                            <input type="hidden" value="<?php echo $cat_id; ?>" name="val">
                            <input type="hidden" value="<?php echo $cat_name; ?>" name="name_val">
                            <input type="submit" class="btn btn-warning" value="แก้ไข" name="submit">
                            <a href="?delete=<?= $cat_id ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจไหมที่จะลบ')">ลบ</a>
                        </form>
                        <!-- <a href="?delete=<?= $cat['cat_id']; ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบ');">ลบ</a> -->
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <hr>
<?php } ?>
<h3>ข้อมูลของแมวทั้งหมด</h3>
<table class="table table-bordered" style="background-color: #fff">
    <thead class="alert-info">
        <tr>
            <th scope="col">#</th>
            <th scope="col">ชื่อแมว</th>
            <th scope="col">พันธุ์</th>
            <th scope="col">เพศ</th>
            <th scope="col">ลักษณะนิสัย</th>
            <th scope="col">ที่อยู่</th>
            <th scope="col">ตำบล</th>
            <th scope="col">อำเภอ</th>
            <th scope="col">จังหวัด</th>
            <th scope="col">วันที่</th>
            <th scope="col">เดือน</th>
            <th scope="col">ปี</th>
            <th scope="col">หมายเลขโทรศัพท์</th>
            <th scope="col">สถานะ</th>
            <th scope="col">รูปภาพ</th>
            <th scope="col">การดำเนินการ</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = $conn->prepare("SELECT * FROM cat ORDER BY cat_id DESC");
        $query->execute();
        while ($cat = $query->fetch()) { ?>
            <tr>
                <th scope="row"><?= $cat['cat_id']; ?></th>
                <td><?= $cat['cat_name']; ?></td>
                <td><?= $cat['cat_breeds']; ?></td>
                <td><?= $cat['cat_gender']; ?></td>
                <td><?= $cat['cat_characteristic']; ?></td>
                <td><?= $cat['cat_address']; ?></td>
                <td><?= $cat['cat_subdistrict']; ?></td>
                <td><?= $cat['cat_district']; ?></td>
                <td><?= $cat['cat_province']; ?></td>
                <td><?= $cat['cat_date']; ?></td>
                <td><?= $cat['cat_month']; ?></td>
                <td><?= $cat['cat_year']; ?></td>
                <td><?= $cat['cat_tel']; ?></td>
                <td><?= $cat['cat_stat']; ?></td>
                <td width="250px"><img width="100%" src="upload/<?= $cat['cat_img']; ?>" class="rounded" alt=""></td>
                <td>
                    <!-- <a href="edit_cat.php?id=<?= $cat['cat_id']; ?>" class="btn btn-warning">แก้ไข</a> -->
                    <form action="edit_cat.php" method="POST">
                        <input type="hidden" value="<?php echo $cat['cat_id']; ?>" name="val">
                        <input type="hidden" value="<?php echo $cat['cat_name']; ?>" name="name_val">
                        <input type="submit" class="btn btn-warning" value="แก้ไข" name="submit">
                        <a href="?delete=<?= $cat['cat_id']; ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจไหมที่จะลบ')">ลบ</a>
                    </form>
                    <!-- <a href="?delete=<?= $cat['cat_id']; ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบ');">ลบ</a> -->
                </td>
            </tr>
        <?php }
        ?>

    </tbody>
</table>