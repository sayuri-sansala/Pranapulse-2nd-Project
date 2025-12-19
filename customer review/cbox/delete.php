<?php
 include 'db_connect.php';

 if(isset($_GET['id'])){
    $id=$_GET['id'];

    $conn->query("DELETE FROM ratings WHERE id=$id");
        header("Location:view_table.php");
        exit();
    }else{
        echo "Invalid request";
    }
    $conn->close();
 
?>