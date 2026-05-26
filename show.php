<?php
include 'db.php';
$result=$conn->query("select * from emp");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <td>id</td>
            <td>user</td>
            <td>email</td>
            <td>password</td>
            

        </tr>
        <?php 
        while($row=$result->fetch_assoc()){
            ?>
            <tr>
                <td><?php echo $row['id'];?></td>
                <td><?php echo $row['user'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['password'];?></td>

        <?php }?>
</table>
        
        
        
        
        
        
        
</body>
</html>




   