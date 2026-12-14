
<html>
<body>

<?PHP

/*
    Programa que compruebe dado un número pedido en
    un formulario muestre su tabla de multiplicar
*/

?>
<br>Tabla de multiplicar:</br>
<br>Introcuce un número:</br>
<form action="multiplicar.php" method="post">
    <input type="text" name="numero"><br>
<input type="submit" label="Enviar">
</form>
<?php
    $numero = (int) $_POST["numero"];

    $resultado = 0;
    if ($_POST){
        for ($i = 1; $i <= 10; $i++){
            $resultado = $numero * $i;
            echo "$numero x $i = $resultado";
            echo "<br>";
        }  
   }
?>

</body>
</html>