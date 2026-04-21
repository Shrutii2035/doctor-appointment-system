<?php
   $name= $_POST['name'];
   $email=$_POST['email'];
   $age= $_POST['age'];
   $num= $_POST['number'];
   $date= $_POST['date'];

   //database conn
   $conn =  new mysqli('localhost','root','','project2');
   if($conn->connect_error){
    die('Connection Failed:'.$conn->connect_error);
   }

    //function to generate app id
    function generateAppointmentId($conn, $date)
    {
         $datePrefix = date('Ymd', strtotime($date));


         //query to count existing app
         $stmt = $conn->prepare("SELECT COUNT(*) FROM appointment WHERE DATE= ?");
         $stmt->bind_param("s", $date);
         $stmt->execute();
         $stmt->bind_result($existingcount);
         $stmt->fetch();
         $stmt->close();


         //generate next number
         $next = str_pad($existingcount + 1, 3, '0', STR_PAD_LEFT);


         //create id
         return "{$datePrefix}{$next}";
      }


      //generation

      $id= generateAppointmentId($conn, $date);

     $stmt = $conn->prepare("INSERT INTO appointment(id, name, email, age, number, date) VALUES (?, ?, ?, ?, ?, ?)");
     $stmt->bind_param("sssiss", $id, $name, $email, $age, $num, $date);
   if($stmt->execute())
   {
    header("Location: receipt.php?id= $id");
    exit();
   }
   else
   {
    echo"Error:". $stmt->error;
   }
   $stmt->close();
   $conn->close();
 ?>
