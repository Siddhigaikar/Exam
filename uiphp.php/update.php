<?php

include 'db.php';

$id=$_GET['id'];

$result=$conn->query("select * from books where book_id=$id");

$row=$result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $booktitle=$_POST['booktitle'];
    $authorname=$_POST['authorname'];
    $genre=$_POST['genre'];
    $copies=$_POST['copies'];

    $sql=$conn->prepare("update books set title=?,author=?,genre=?,copies=? where book_id=?");

    $sql->bind_param(
        "sssii",
        $booktitle,
        $authorname,
        $genre,
        $copies,
        $id
    );

    if($sql->execute()){
        header("location:home.php");
    }else{
        echo "Data not updated";
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>

<div class="container mt-5 border shadow p-4">

<h2 class="text-center">Update Book</h2>

<form method="POST">

<div class="mb-3">

<label class="form-label">Book Title</label>

<input
type="text"
name="booktitle"
class="form-control"
value="<?php echo $row['title']; ?>"
required
>

</div>

<div class="mb-3">

<label class="form-label">Author Name</label>

<input
type="text"
name="authorname"
class="form-control"
value="<?php echo $row['author']; ?>"
required
>

</div>

<div class="mb-3">

<label class="form-label">Genre</label>

<input
type="text"
name="genre"
class="form-control"
value="<?php echo $row['genre']; ?>"
required
>

</div>

<div class="mb-3">

<label class="form-label">Available Copies</label>

<input
type="number"
name="copies"
class="form-control"
value="<?php echo $row['copies']; ?>"
required
>

</div>

<button
type="submit"
class="btn btn-primary"
>
Update
</button>

</form>

</div>

</body>
</html>
