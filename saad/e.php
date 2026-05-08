<?php 
session_start(); 
include('general.php');
$v=FALSE;

if(isset($_GET['login'])){
        $email = $_GET['email'];
        $password = $_GET['password'];

        $sql = "SELECT *
                FROM Employees
                WHERE email = '$email' AND password = '$password'";
      
        $result = mysqli_query($con ,$sql);
      
        if(mysqli_num_rows($result) == 1 ){
            $arr = mysqli_fetch_all($result , MYSQLI_ASSOC);
            $_SESSION['user_name'] =  $arr[0]['name'];    
            $_SESSION['user_id'] =  $arr[0]['id'];         
            


            if($arr[0]['RoleID'] == "3")
            header('location:manager.php');

            else if($arr[0]['RoleID'] == "1")
           header('location:engineer.php');

            else if($arr[0]['RoleID'] == "2")
             header('location:worker.php');

        }else{
          $v=True;
        }
      } 

?>

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>saad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


<style>

    .divider:after,
.divider:before {
content: "";
flex: 1;
height: 1px;
background: #eee;
}
.h-custom {
height: calc(100% - 73px);
}
@media (max-width: 450px) {
.h-custom {
height: 100%;
}
}

.blurred {
  filter: blur(5px);
  pointer-events: none;
}



#successMessage {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 9999;
      background-color:rgba(20, 83, 45, 0.89); 
      color: #ffffff;
      padding: 15px 25px;
      border-radius: 6px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      font-weight: bold;
      opacity: 1;
      transition: opacity 1s ease-out;
       width:404px
       
    }

</style>



</head>


<body>
    



<section class="vh-100">
  <div  class="container-fluid h-custom">
    <div  class="row d-flex justify-content-center align-items-center h-100">
      <div  class="col-md-9 col-lg-6 col-xl-5">
        <img src="img/mm.png"
          class="img-fluid" alt="Sample image">
      </div >
      <div style="background: linear-gradient(to right,rgba(0, 123, 255, 0.14),rgba(110, 66, 193, 0.1)); padding: 100px;border: 1px solid #ccc;border-radius: 18px; " class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
       
      
      
      
      
      
      
      <form  action="" >

          <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
            <p class="lead fw-normal mb-0 me-3">Sign in </p>
          </div>

<br><br>

        
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" name="email" id="form3Example3" class="form-control form-control-lg"
              placeholder="Enter a valid email address" />
            <label class="form-label" for="form3Example3">Email address</label>
          </div>

          
          <div data-mdb-input-init class="form-outline mb-3">
            <input type="password" name="password" id="form3Example4" class="form-control form-control-lg"
              placeholder="Enter password" />
            <label class="form-label" for="form3Example4">Password</label>
          </div>
          
<?php
if($v){
  echo "<p style=\"font-size: 20px\"  class=\"text-danger \">
          Your account was not found.
         </p>";
}
  ?>
         

          <div class="text-center text-lg-start mt-4 pt-2">
            <input type="submit"  class="btn btn-primary btn-lg"
              style="padding-left: 2.5rem; padding-right: 2.5rem;" value="Login" name="login"> 


            
          </div>

        </form>
       
      </div>
    </div>
  </div>
</div>


<div
    class="d-flex flex-column flex-md-row text-center text-md-start justify-content-between py-4 px-4 px-xl-5 bg-primary">
    
    <div class="text-white mb-3 mb-md-0">
     Smart Construction Project Management System
 project@2026
    </div>
   
</section>

</body>