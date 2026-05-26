<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    
    $booktitle=$_POST["booktitle"];
    $authorname=$_POST["authorname"];
    $genre=$_POST["genre"];
    $totalcopies=$_POST["totalcopies"];
    $availablecopies=$_POST["availablecopies"];

    if(
        !empty($booktitle) &&
        !empty($authorname) &&
        !empty($genre) &&
        !empty($totalcopies) &&
        !empty($availablecopies)
    ){

    $sql=$conn->prepare("insert into books(title,author,genre,total_copies,copies) values(?,?,?,?,?)");

    $sql->bind_param(
        'sssii',
        $booktitle,
        $authorname,
        $genre,
        $totalcopies,
        $availablecopies
    );

    if($sql->execute()){
        header("location:home.php");
    }else{
        echo "Data not inserted";
    }

}else{
    echo "All fields are required";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Document</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

</head>
<body>

<div class="container mt-5 border shadow p-4">

    <h2 class="text-center mb-4">Add Book Form</h2>

    <form method="POST">

       <div class="mb-3">
            <label class="form-label">Book Title</label>
            <input
                type="text"
                name="booktitle"
                class="form-control"
                required
            >
       </div>

       <div class="mb-3">
            <label class="form-label">Author Name</label>
            <input
                type="text"
                name="authorname"
                class="form-control"
                required
            >
       </div>

       <div class="mb-3">
            <label class="form-label">Genre</label>
            <input
                type="text"
                name="genre"
                class="form-control"
                required
            >
       </div>

       <div class="mb-3">
            <label class="form-label">Total Copies</label>
            <input
                type="number"
                name="totalcopies"
                class="form-control"
                required
            >
       </div>

       <div class="mb-3">
            <label class="form-label">Available Copies</label>
            <input
                type="number"
                name="availablecopies"
                class="form-control"
                required
            >
       </div>

       <button
            type="submit"
            class="btn btn-primary"
       >
            Insert
       </button>

    </form>

</div>
    
</body>
</html>