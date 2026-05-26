<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $id=$_POST['id'];
    $user=$_POST['user'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql=$conn->prepare("insert into emp values(?,?,?,?)");

    $sql->bind_param('isss',$id,$user,$email,$password);

    if($sql->execute()){
        echo "Data inserted";
    }else{
        echo "Data not inserted";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Employee Form </h2>
    <form method="POST" action="">
        ID:
       <input type="text" name="id" required><br><br>

       USER:
       <input type="text" name="user" required><br><br>

       EMAIL:
       <input type="text" name="email" required><br><br>

       PASSWORD:
       <input type="text" name="password" required><br><br>

       <input type="submit" value="Insert">

    </form>
</body>
</html>


