<?php
    include 'condb.php';

    $id = $_GET['id'];
    $sql = "SELECT * FROM tbmember WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css"/>
    <title>แก้ไขข้อมูลสมาชิก</title>
</head>
<body>
    <div class="container">
    <div class="row">
        
            

    
    <div class="container">
    <div class="h3 text-center alert alert-primary">เพิ่มข้อมูลสมาชิก</div> 
    

<form method="POST" action="update_member.php">

    <label>รหัสสมาชิก</label>
    <input type="text" name="id" class="form-control mb-3" value="<?=$row['id']?>" class=" for,-control mb-3"  readonly></label>  
    <label>ชื่อสมาชิก</label>
    <input type="text" name="firstname" value="<?=$row['firstname']?>" class="form-control mb-3">

    <label>นามสกุล</label>
    <input type="text" name="lastmame" value="<?=$row['lastmame']?>" class="form-control mb-3">

    <label>เบอร์โทร</label>
    <input type="number" name="tel" value="<?=$row['tel']?>" class="form-control mb-3">
    
    <input type="submit" value="บันทึกข้อมูล"class="form-control mb-3">
    <a href="show_member.php">ยกเลิก</a>
    </form>


    </div>
    </div>


</body>
</html>