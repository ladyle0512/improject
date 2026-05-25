<?php
include_once 'connection.php';

if (isset($_POST['create_student'])) {

    $studentID = $_POST['studentID'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "INSERT INTO student 
    (studentID, lastname, firstname, middlename, course, email, address)
    
    VALUES 
    
    ('$studentID', '$lastname', '$firstname', '$middlename', '$course', '$email', '$address')";

    if (mysqli_query($conn, $sql)) {

        header('Location: ../students.php');
        exit();

    } else {

        echo 'Error: ' . mysqli_error($conn);

    }
}
?>