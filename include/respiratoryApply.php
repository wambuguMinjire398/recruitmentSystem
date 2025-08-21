<?php

require_once 'connectdb.php';

if (isset($_POST["submit"])) {
    $fullName =$_POST['fullName'];
    $DOB =$_POST['DOB'];
    $phoneNo =$_POST['phoneNo'];
    $email =$_POST['email'];
    $address =$_POST['address'];
    $gender = $_POST['gender'];
    $file = $_FILES['file'];


    $fileName = $_FILES['file']['name'];
    $fileTmpname = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileError = $_FILES['file']['error'];
    $fileType = $_FILES['file']['type'];

    $fileExt = explode('.', $fileName);
    $fileActualExt = strtolower(end($fileExt));

    $allowed = array('jpg, jpeg', 'png', 'pdf', 'txt');

if(in_array($fileActualExt, $allowed)){
    if($fileError === 0){
        if($fileSize < 1000000){

            $fileNameNew = uniqid('', true).".".$fileActualExt;

            $fileDestination = '../uploads/'.$fileNameNew;

            move_uploaded_file($fileTmpname, $fileDestination);

            $sql = "INSERT INTO respiratory(fullname, DOB, phoneNo, email, address, gender, cv_files) VALUES ('$fullName', '$DOB', '$phoneNo', '$email', '$address', '$gender', '$fileDestination')";
            $result = mysqli_query($conn, $sql);
            echo "Data inserted successfully";

            
        }else{
            echo "Your file is too big!";
        }
    }else{
        echo "There was an error uploading file!";
    }
}else{
    echo "you cannot upload files of this type!";

}

}
header ("Location: ../php/instructions.php");






