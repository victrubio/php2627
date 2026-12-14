
<html>
<body>

<?PHP

/*
    Programa que dados dos números nos diga si uno de ellos es mayor, igual o menor
    que el otro
    
    
*/

?>
<br>Mayor, menor o igual:</br>
<br>Introcuce dos números:</br>
<form action="mayormenor.php" method="get">
    Número 1: <input type="text" name="numero1"><br>
    Número 2: <input type="text" name="numero2"><br>
    <input type="submit" label="Enviar">
</form>
<?php

    if ($_GET){
        $numero1 = (int) $_GET["numero1"];
        $numero2 = (int) $_GET["numero2"];

        if ($numero1 > $numero2){
            echo "<p>El número $numero1 es mayor que $numero2</p>";
        } else{
            if ($numero1 < $numero2){
                echo "<p>El número $numero1 es menor que $numero2</p>";
            } else{
                echo "<p>Los números son iguales</p>";
            }  
        } 
   }
?>

</body>
</html>