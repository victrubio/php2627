
<html>
<body>

<?PHP

/*
    Programa que compruebe si un numero dado
    es par o impar
*/

?>
<br>Par o impar:</br>
<br>Introcuce un número:</br>
<form action="parimpar.php" method="get">
    Número: <input type="text" name="numero"><br>
<input type="submit" label="Enviar">
</form>
<?php
    $numero = (int) $_GET["numero"];

    if ($_GET){
        if ($numero % 2 == 0){
            echo "<p>El número es par</p>";
        } else{
            echo "<p>El número es impar</p>";
        } 
   }
?>

</body>
</html>