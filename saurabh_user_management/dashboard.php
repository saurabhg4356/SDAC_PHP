<?php
include "db.php";
$result = $conn->query("select * from employe");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $num = $_POST["num"];
    $design = $_POST["design"];

    $depart = $_POST["depart"]; 
    $sal = $_POST["sal"];
    $date = $_POST["date"];

    $sql = $conn->prepare("insert into employe(employee_name,email,mobile,designation,department,salary,joining_date) values (?,?,?,?,?,?,?)");

    $sql ->bind_param("ssissis",$name,$email,$num,$design,$depart,$sal,$date);
    $sql->execute();
    if(empty($name) || empty($email) || empty($num) || empty($design) || empty($sal) || empty($date) || empty($depart)){
        echo "<script> alert('feild is require')</script>";
    }
    else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
         echo "<script> alert('email is invalid')</script>";
    }
    else{
        header("Location:dashboard.php");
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    
                    
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Home <?= $_SESSION["user"]?>
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="logout.php"
                                role="button"
                                >Logout</a
                            >
                            
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <div
                class="container text-center my-4"
            >
                <h2>Insert the Employee Data</h2>
            </div>
            <div
                class="container col-4 shadow border rounded py-4 my-4"
            >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Name :</label>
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
                        <label for="" class="form-label">Email :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile number :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="num"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Designation</label>
                        <input
                            type="text"
                            class="form-control"
                            name="design"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Department</label>
                        <select
                            class="form-select form-select-lg"
                            name="depart"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="IT">IT</option>
                            <option value="HR">HR</option>
                            <option value="Accounts">Accounts</option>
                            <option value="Sales">Sales</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Salary</label>
                        <input
                            type="number"
                            class="form-control"
                            name="sal"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Joining Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    
                    
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Insert
                    </button>
                    
                </form>
            </div>
            
            <div
                class="container text-center my-4"
            >
                <h2>Employee table</h2>
            </div>
            <div
                class="container"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">Employee Id</th>
                                <th scope="col">Employee Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Mobile Number</th>
                                <th scope="col">Designation</th>
                                <th scope="col">Department</th>
                                <th scope="col">Salary</th>
                                <th scope="col">Joining Date</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row=$result->fetch_assoc()) {?>
                               <tr class="">
                                <td scope="row"><?=$row["id"]?></td>
                                <td scope="row"><?=$row["employee_name"]?></td>
                                <td scope="row"><?=$row["email"]?></td>
                                <td scope="row"><?=$row["mobile"]?></td>
                                <td scope="row"><?=$row["designation"]?></td>
                                <td scope="row"><?=$row["department"]?></td>
                                <td scope="row"><?=$row["salary"]?></td>
                                <td scope="row"><?=$row["joining_date"]?></td>
                                <td scope="row"><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?=$row["id"]?>"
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
                            <?php } ?>
                            
                            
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
