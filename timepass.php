<?php
session_start();
include 'db.php';

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("
    SELECT blogs.*, users.name 
    FROM blogs 
    JOIN users ON blogs.user_id = users.user_id
");
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <title>Dashboard</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<header>
<nav class="navbar navbar-expand-sm navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">Blog Application</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active">
                        Hello <?php echo $_SESSION["name"]; ?>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="addblog.php">➕ Add Blog</a>
                </li>
            </ul>

            <form class="d-flex" action="logout.php">
                <button class="btn btn-outline-success">Logout</button>
            </form>
        </div>
    </div>
</nav>
</header>

<main>
<div class="container mt-4">

    <div class="row justify-content-center g-3">

        <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="col-3">
            <div class="card">

                <img class="card-img-top"
                     src="uploads/<?php echo $row["image"]; ?>"
                     alt="Blog Image" />

                <div class="card-body">

                    <small>
                        By <?php echo $row["name"]; ?>
                        || <?php echo $row["created_at"]; ?>
                    </small>

                    <h4><?php echo $row["title"]; ?></h4>

                    <p><?php echo $row["content"]; ?></p>

                    <?php if ($_SESSION["id"] == $row["user_id"]) { ?>

                        <a class="btn btn-primary" href="edit.php?id=<?php echo $row['blog_id']; ?>">
                            Edit
                        </a>

                        <a class="btn btn-danger" href="delete.php?id=<?php echo $row['blog_id']; ?>">
                            Delete
                        </a>

                    <?php } ?>

                </div>
            </div>
        </div>

        <?php } ?>

    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>