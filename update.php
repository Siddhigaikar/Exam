<?php

include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=$_POST['id'];
    $user=$_POST['user'];
    $sql=$conn->prepare("update emp set user=? where id=?");
    $sql->bind_param("si",$user,$id);
    if($sql->execute()){
        echo "Data updated";
    }else{
        echo "Data not updated";
    }
}

?>




<!DOCTYPE html>
<html>
<head>
    <title>Employee Form</title>
</head>
<body>

<h2>Employee Form</h2>

<form method="POST" action="">

ID:
<input type="text" name="id" required><br><br>

USER:
<input type="text" name="user" required><br><br>


<input type="submit" value="Update">

</form>

</body>
</html>