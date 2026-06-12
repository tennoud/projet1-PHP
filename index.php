<h1>Calcilatrise</h1>
<form action="" method="POST">
    <label for="nombre1">Nombre 1: </label>
    <input type="number" name="nombre1" placeholder="donner le nombre "><br><br>
    <label for="nombre2">Nombre 2: </label>
    <input type="number" name="nombre2" placeholder="donner le nombre "><br><br><br>

    <input type="submit" value="calcule">

</form>



<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre1=$_POST["nombre1"];
    $nombre2=$_POST["nombre2"];

    $nombre1=(double)$nombre1;
    $nombre2=(double)$nombre2;


    echo $nombre1." + ".$nombre2." = ".($nombre1+$nombre2);
}
?>