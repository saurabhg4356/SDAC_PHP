<?php
include "db.php";

if(isset($_GET["id"])){
    $id = $_GET["id"];
    


        $sql=$conn->prepare("select project_name,project_description,status,start_date,end_date from Project where id = ?");
        $sql->bind_param("i",$id);
        // $sql = $conn->prepare("update project set project_name=?,project_description=?,status=?,start_date=?,end_date=? where id=?");
        // $sql->bind_param("sssssi",$name,$desc,$status,$start,$end,$id);
        $sql->execute();
    
        $row = $sql->get_result()->fetch_assoc();
        if($_SERVER["REQUEST_METHOD"]==="POST"){
        $name = $_POST["name"];
        $desc = $_POST["desc"];
        $status = $_POST["status"];
        $start = $_POST["start"];
        $end = $_POST["end"];

        $s = $conn->prepare("update project set project_name= ?,project_description=?,status=?,start_date=?,end_date=? where id = ?");
        $s->bind_param("sssssi",$name,$desc,$status,$start,$end,$id);
        if($s->execute()){
            header("Location:project.php");
        }
        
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
                class="container my-4 text-center"
            >
                <h3>Update the Project Detail</h3>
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
                            value="<?=$row["project_name"]?>"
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
                            value="<?=$row["project_description"]?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select
                            class="form-select form-select-lg"
                            name="status"
                            id=""
                            value="<?=$row["status"]?>"
                        >
                            <option selected >Select one</option>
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
                            value="<?=$row["start_date"]?>"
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
                            value=<?=$row["end_date"]?>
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
