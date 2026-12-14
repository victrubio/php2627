<html>
<body>

<?PHP
    /*
        Objetivo: Operaciones matemáticas.

        Enunciado: Dados dos números almacenados en variables, muestra:

        Suma
        Resta
        Multiplicación
        División

        Controlador
    */

    $operando1 = (int) $_GET["operando1"];
    $operando2 = (int) $_GET["operando2"];

    //val_dump($operando1);
    //val_dump($operando2);
    
    $suma = $operando1 + $operando2;
    $resta = $operando1 - $operando2;
    $multiplicacion = $operando1 * $operando2;
    if ($operando2 != 0) {
        $division = $operando1 / $operando2;
    }
    


?>
<br>Resultados (Suma, resta, multiplicación y división)</br>
<br>Suma: <?php echo $suma; ?></br>
<br>Resta: <?php echo $resta; ?></br>
<br>Multiplicación: <?php echo $multiplicacion; ?></br>
<br>Division: <?php echo $division; ?></br>
</body>
</html>