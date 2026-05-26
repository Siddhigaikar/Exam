<?php

include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=$_POST['id'];
    
    $sql=$conn->prepare("delete from emp where id=?");
    $sql->bind_param("i",$id);
    if($sql->execute()){
        echo "Data deleted";
    }else{
        echo "Data not deleted";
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




<input type="submit" value="Delete">

</form>

</body>
</html>