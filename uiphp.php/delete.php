<?php

include 'db.php';

$id=$_GET['id'];

$sql=$conn->prepare("delete from books where book_id=?");

$sql->bind_param("i",$id);

if($sql->execute()){

    header("location:home.php");

}else{

    echo "Data not deleted";
}

?>