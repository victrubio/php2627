
<html>
<body>

<?PHP

/*
    Programa que compruebe dado un número pedido en
    un formulario muestre su tabla de multiplicar
*/

?>
<br>Factorial de un número:</br>
<br>Introcuce el número:</br>
<form action="factorial.php" method="post">
    <input type="text" name="numero"><br>
<input type="submit" label="Enviar">
</form>
<?php
    $numero = (int) $_POST["numero"];

    $resultado = 1;
    if ($_POST){
        echo "Factorial de $numero! = ";
        for ($i = $numero; $i >= 1; $i--){
            $resultado = $resultado * $i;
            if ($i != 1){
                echo "$i * ";
            } else{
                echo $i;
            }  
        }  
        echo "==> $resultado";
   }
?>

</body>
</html>