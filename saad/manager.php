<?php
session_start();
include("general.php");




if(isset($_GET['updateEmployee'])){
$id=$_GET['emp_id'];
$name=$_GET['emp_name'];
$email=$_GET['emp_email'];
$Phone=$_GET['emp_Phone'];
$salary=$_GET['emp_salary'];

mysqli_query($con,"UPDATE employees SET name='$name', email='$email', Phone='$Phone', Salary='$salary' WHERE id=$id");

header("Location: manager.php");

exit;
}










$employees = mysqli_fetch_all(mysqli_query($con,"SELECT * FROM employees WHERE id != ".$_SESSION['user_id']),MYSQLI_ASSOC);
$resources = mysqli_fetch_all(mysqli_query($con,"SELECT * FROM resources"),MYSQLI_ASSOC);
$projects  = mysqli_fetch_all(mysqli_query($con,"SELECT * FROM projects"),MYSQLI_ASSOC);





if(isset($_GET['logout'])){
    session_destroy();
    header("Location: e.php");
    exit;
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body{background:#f4f7fb;}
.navbar{background:#113d5d;}

.section{background:white;padding:30px;border-radius:20px;margin-top:40px;box-shadow:0 15px 40px rgba(0,0,0,0.1);}


.custom-table-head{
  background-color:rgba(9, 86, 195, 0.55);
  color:white;
}


</style>
</head>

<body class="container">







<nav class="navbar fixed-top navbar-dark px-4">


<div>
  <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#logoutMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
</div>  


  <h3 class="text-white ">Engineer Project Dashboard</h3>
  <h5 class="text-white">Welcome <?php echo $_SESSION['user_name'] ?></h5>
</nav>

<div class="offcanvas offcanvas-start" id="logoutMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Account</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">

    <p>Do you want to logout?</p>
    <a href="?logout=1" class="btn btn-danger w-100">
      Logout
    </a>
  </div>
</div>




<br><br><br><br><br>




<h1 class="mt-4">Admin Dashboard</h1>


<div class="section">
<h2>Employees Management</h2>
<table class="table table-hover table-bordered">
<thead class="custom-table-head"><tr><th>ID</th><th>Name</th><th>Email</th> <th>Phone</th> <th>HireDate</th> <th>Roles</th> <th>Salary</th></tr></thead>
<tbody>
<?php foreach($employees as $emp): ?>
<tr data-bs-toggle="modal" data-bs-target="#emp<?php echo $emp['id']; ?>" style="cursor:pointer">
<td><?= $emp['id'] ?></td><td><?= $emp['name'] ?></td><td><?= $emp['Email'] ?></td> <td><?= $emp['Phone'] ?></td> <td><?= $emp['HireDate'] ?></td> <td><?= $emp['RoleID'] ?></td> <td><?= $emp['Salary'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<?php foreach($employees as $emp): ?>
<div class="modal fade" id="emp<?= $emp['id'] ?>"><div class="modal-dialog"><div class="modal-content">
<form method="GET">
<input type="hidden" name="emp_id" value="<?= $emp['id'] ?>">
<div class="modal-body">
<h4>Edit Employee</h4>

<input name="emp_name" class="form-control mb-2" value="<?= $emp['name'] ?>">
<input name="emp_email" class="form-control mb-2" value="<?= $emp['Email'] ?>">
<input name="emp_Phone" class="form-control mb-2" value="<?= $emp['Phone'] ?>">
<input name="emp_salary" class="form-control mb-2" value="<?= $emp['Salary'] ?>">

</div>
<div class="modal-footer"><button name="updateEmployee" class="btn btn-success">Save</button></div>
</form>
</div></div></div>
<?php endforeach; ?>

<br><br><br><br><br><br><br><br><br>

</body>
</html>