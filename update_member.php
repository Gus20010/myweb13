<?php
    include 'condb.php';

    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastmame = $_POST['lastmame'];
    $tel = $_POST['tel'];

    $sql = "UPDATE tbmember set firstname = '$firstname', lastmame = '$lastmame', lastmame = '$lastmame', tel = '$tel' WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);

    if ($result){
        echo "<script>alert('เเก้ไขข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด');</script>"; 
    }
    mysqli_close($conn); //ปิดการเชื่อมต่อข้อมูล
?>