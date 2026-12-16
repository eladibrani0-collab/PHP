<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>

    <style>
        table,td,th{
            border: 1px solid pink;
            border-collapse:collapse;
        }
        td,th{
            padding: 10px 20px;
        }


    </style>


</head>
<body>

<?php

include_once('connection.php');
$sql="select * from users";
$getusers=$conn->prepare($sql);
$getusers->execute();
$users=$getusers->fetchAll();

?>

<h2>users</h2>

<table>
    <tr>
        <th>ID</th>
        <th>username</th>
        <th>pass</th>

    </tr>

    <?php
    foreach($users as $user){
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "<td><a href='edit.php?id=" .$user['id']. "'>Edit</a> ";
        echo "<td><a href='delete.php?id=" .$user['id']. "'onclick='return confirm(\"delete this user?\")'>Delete</a></td>";
        echo "</tr>";
    }

    ?>

</table>

<br>
<a href="index.php"> add users</a>




</body>
</html>

<?php

include_once('connection.php');


if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}


$sql="select * from users";
$getusers=$conn->prepare($sql);
$getusers->execute();
$users=$getusers->fetchAll();
?>

<?php include('header.php');?>

<nav class="navbar navbar-primary bg-primary p-3">
    <a href="dashboard.php" class="navbar-brand">Welcome, <?php $_SESSION['username']; ?></a>
    <a href="logout.php" class="text-pink"> Sign out </a>

</nav>

<div class="container-fluid">
    <div class="row">
            <div class="col-md-2 bg-light">
                <ul class="nav flex-column">
                    <li>
                        <a href="dashboard.php" class="nav-link">Dashboard</a>

                    </li>
                    <li>
                        <a href="index.php" class="nav-link">ADD User</a>

                    </li>

                </ul>    
            </div>


        <div class="col-md-10 p-3">
            <h2>users</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>username</th>
                    <th>pass</th>

                </tr>

                <?php foreach($users as $user){?>
                    <tr>
                    <td> <?php $user['id'] .?> </td>
                    <td> <?php $user['username'] .?> </td>
                    <td>
                        <a class="btn btn-primary" href="edit.php?id=<?php echo $user['id'];?>"> Update </a>
                        <a class="btn btn-danger" href="delete.php?id= <?php echo $user['id'];?> "'onclick='return confirm(\"delete this user?\")'>Delete</a></td>";
                    </tr>
                }

                ?>

            </table>

            <br>
            <a href="index.php"> add users</a>


        </div>

    </div>


</div>





</body>
</html>