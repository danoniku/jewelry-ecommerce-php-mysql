<?php 
 $conn = @new mysqli('localhost', 'root', '','proiect');
  // verifica conexiunea
   if (mysqli_connect_errno()) { exit('Conectare nereusita: '. mysqli_connect_error());
    } 
    else echo 'Conectare reusita';
     ?>