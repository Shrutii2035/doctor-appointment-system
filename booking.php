<?php
if(isset($_GET['q']))
{
   $q= $_GET['q'];
   $xml = simplexml_load_file("doctor.xml") or die("Cannot load XML file...");
   foreach($xml->doctor as $doctor)
   {
     if($doctor->id==$q)
     {
      echo"Doctor's Information : "."</br></br>";
      echo"Name ".$doctor->name."</br></br>";
      echo"Speciality in  ".$doctor->speciality."</br></br>";
      echo"Email ".$doctor->email."</br></br>";
      echo"Timing ".$doctor->timing."</br></br>";
      echo"Contact No: ".$doctor->number;
      exit;
     }
   }
   echo"Not Found...";
}
?>