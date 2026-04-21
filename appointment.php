<?php

if($_SERVER["REQUEST_METHOD"]== "POST")
{
   $username =$_POST['name'];
   $password =$_POST['pass'];
   $Confirm_password =$_POST['confirm_pass'];
   if($password !== $Confirm_password)
   {
    echo"<script>alert('Both Passwords do not match!');
   window.location.href='signup.php';</script>";
   }
   else
   {
    echo"<script>alert('Succesfull Sign-Up!!');</script>";
    header("Location: welcm.php");
    exit();
   }
}
?>