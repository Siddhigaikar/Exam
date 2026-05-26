<?php

session_start();

if(!isset($_SESSION["username"])){

    header("location:login.php");

    exit();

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
        <header>

           <nav class="navbar navbar-expand-sm navbar-dark bg-dark ">
    <div class="container">
        <a class="navbar-brand" href="#">Blog Application</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active">
                        Hello <?php echo $_SESSION["username"]; ?>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="insert.php">➕ Add Blog</a>
                </li>
            </ul>

            <form class="d-flex" action="logout.php">
                <button class="btn btn-outline-success">Logout</button>
            </form>
        </div>
    </div>
</nav>

<style>
.dashboard-header th{
    color: white;
    background: linear-gradient(270deg, #ff4e50, #1f1c2c, #24c6dc);
    background-size: 600% 600%;
    animation: move 6s ease infinite;
}

@keyframes move{
    0%{
        background-position: 0% 50%;
    }
    50%{
        background-position: 100% 50%;
    }
    100%{
        background-position: 0% 50%;
    }
}
</style>
        </header><br>
        <main>
            <div
                class="container"
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://images-platform.99static.com//mb8ztFRo0nT7UlpSOpwMMGDyJMs=/102x106:853x857/fit-in/500x500/projects-files/76/7608/760862/d0f70d67-0010-4164-91c0-bd5f3807960a.jpg"
                                class="w-100 d-block"
                                alt="First slide"
                                height="500"
                                width="900"
                            />
                            <div class="carousel-caption  "><h1>BOOK1</h1></div>
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://images-platform.99static.com//Q0AuIxVFVOOaVQIqggsVRq1O3Tc=/49x0:1061x1012/fit-in/500x500/99designs-contests-attachments/157/157238/attachment_157238890"
                                class="w-100 d-block"
                                alt="Second slide"
                                height="500"
                                width="900"

                            />
                            <div class="carousel-caption  "><h1>BOOK2</h1></div>

                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://images-platform.99static.com//p4Y8CuydgFh866e45jASiMD963I=/0x0:1497x1497/fit-in/500x500/99designs-contests-attachments/138/138561/attachment_138561645"
                                class="w-100 d-block"
                                alt="Third slide"
                                height="500"
                                width="900"
                            />
                            <div class="carousel-caption  "><h1>BOOK3</h1></div>
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                
            </div>
            
        </main>
        <br><br>

<div class="container-fluid">

    <h2 class="text-center mb-4">Book Dashboard</h2>

    <a href="pdf.php" class="btn btn-success mb-3">
Generate PDF
</a>

    <div class="table-responsive">

        <table class="table table-bordered table-hover text-center align-middle">

            <thead class="dashboard-header">

                <tr>
                    <th>Book ID</th>
                    <th>Book Title</th>
                    <th>Author Name</th>
                    <th>Genre</th>
                    <th>Available Copies</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>

            </thead>

            <tbody>

                <?php
                
                include "db.php";

                $sql = $conn->query("select * from books");

                while($row = $sql->fetch_assoc()){
                ?>

                <tr>

                    <td><?php echo $row['book_id']; ?></td>

                    <td><?php echo $row['title']; ?></td>

                    <td><?php echo $row['author']; ?></td>

                    <td><?php echo $row['genre']; ?></td>

                    <td><?php echo $row['copies']; ?></td>

                    <td>
                        <a href="update.php?id=<?php echo $row['book_id']; ?>" 
                           class="btn btn-warning">
                           Edit
                        </a>
                    </td>

                    <td>
                        <a href="delete.php?id=<?php echo $row['book_id']; ?>" 
                           class="btn btn-danger">
                           Delete
                        </a>
                    </td>

                </tr>

                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

</div>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
