<?php
include_once 'connection.php';

if(isset($_POST['id'])){

    $id = $_POST['id'];


    $sql = "DELETE FROM student WHERE studentID = '$id'";
    $result = mysqli_query($conn, $sql);

    if($result){
        header("location:../students.php");
        exit;
    } else {
        echo "Error deleting student: " . mysqli_error($conn);
        exit;
    }
}
?>