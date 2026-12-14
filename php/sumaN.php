
<html>
<body>

<?PHP

/*
    Programa que compruebe dado un número pedido en
    un formulario muestre su tabla de multiplicar
*/

?>
<br>Suma N:</br>
<br>Introcuce el número límite:</br>
<form action="sumaN.php" method="post">
    <input type="text" name="numero"><br>
<input type="submit" label="Enviar">
</form>
<?php
    $numero = (int) $_POST["numero"];

    $resultado = 0;
    if ($_POST){
        for ($i = 1; $i <= $numero; $i++){
            $resultado = $resultado + $i;
        }  
        echo "La suma de los números del 1 al $numero es:<br>";
        echo "$resultado";
   }
?>

</body>
</html>