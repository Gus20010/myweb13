<?php
    include 'condb.php';
    $firstname = $_POST['firstname'];
    $lastmame = $_POST['lastmame'];
    $tel = $_POST['tel'];
    $nickname = $_POST['nickname'];
    $sex = $_POST['sex'];

    $sql = "INSERT INTO tbmember (firstname, lastmame, tel, nickname, sex) 
    VALUES ('$firstname', '$lastmame', '$tel', '$nickname', '$sex')";

    $result = mysqli_query($conn, $sql);

    if ($result){
        echo "<script>alert('บันทึกข้อมูลสำเร็จ');</script>";
        echo "<script>window.location='show_member.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด');</script>"; 
    }
    mysqli_close($conn);
?>