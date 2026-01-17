<?php
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "shop";

     $conn = new mysqli($servername,$username,$password,$dbname);
     if($conn->connect_error){
          die("Connection failed".$conn->connect_error);
     }
     if (isset($_POST['username'])&& !empty(trim($_POST['username']))){
          $name = $_POST['username'];
          $sql = "INSERT INTO order (username) VALUES ($name)";
          if($conn->query($sql)==TRUE){
               echo "Successfully added";
          }
          else{
               echo "Error : " . $sql . "<br>" . $conn->error;
          }}
     else{
          echo "Name Field Cannot be empty";
          }
     $conn->close();
?>