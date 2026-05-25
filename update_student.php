<?php
include_once "connection.php";

if(isset($_POST['update_student'])){

    
    $id = $_POST['id'];

    
    $studentID = $_POST['studentID'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    
    $sql = "UPDATE student SET
        studentID = '$studentID',
        lastname = '$lastname',
        firstname = '$firstname',
        middlename = '$middlename',
        course = '$course',
        email = '$email',
        address = '$address'
        WHERE studentID = '$id'";

    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: ../students.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>