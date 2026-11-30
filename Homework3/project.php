<?php
include "db.php";
$result = $conn->query("select * from Project");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $desc = $_POST["desc"];
    $status = $_POST["status"];
    $start = $_POST["start"];
    $end = $_POST["end"];

    $sql = $conn->prepare("insert into Project(project_name,project_description,status,start_date,end_date) values(?,?,?,?,?)");
    $sql->bind_param("sssss",$name,$desc,$status,$start,$end);
    $sql->execute();
    if(empty($name) || empty($desc) || empty($status) || empty($start) || empty($end)){
        echo "<script> alert('field is required')</script>";
    }
    else{
        header("Location:project.php");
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
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container text-center"
            >
                <h3>Project Dashboard</h3>
            </div>
            <div
                class="container col-4 shadow rounded border py-4"
            >
                <h3>Add the Project</h3>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Project Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Project Description</label>
                        <input
                            type="text"
                            class="form-control"
                            name="desc"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select
                            class="form-select form-select-lg"
                            name="status"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="pending">pending</option>
                            <option value="in-progress">in-progress</option>
                            <option value="completed">completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Start Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="start"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">End Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="end"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <button
                        type="Submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    
                    
                    
                </form>
            </div>
            <div
                class="container text-center my-4"
            >
                <h3>Project Details</h3>

            </div>
            <div
                class="container "
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">Project ID</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Project Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">End Date</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                while ($row=$result->fetch_assoc()) { ?>
                                    <tr class="">
                                <td scope="row"><?=$row["id"] ?></td>
                                <td scope="row"><?=$row["project_name"] ?></td>
                                <td scope="row"><?=$row["project_description"] ?></td>
                                <td scope="row"><?=$row["status"] ?></td>
                                <td scope="row"><?=$row["start_date"] ?></td>
                                <td scope="row"><?=$row["end_date"] ?></td>
                                <td scope="row"><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?= $row["id"]?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td scope="row"><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="delete.php?id=<?=$row["id"]?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                                
                            </tr>
                            <?php    }
                            ?>
                            
                            
                        </tbody>
                    </table>
                </div>
                
            </div>
            
            
        </main>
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

