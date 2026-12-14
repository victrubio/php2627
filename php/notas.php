<!DOCTYPE html>
<html lang="es">
<body>
    <h1>Nota</h1>
    <form action="notas.php" method="get">
        <input type="number" step="1" name="nota">
        <input type="submit" value="Comprobar">
    </form>
    <?php
        if ($_GET){
            $nota = $_GET["nota"];

            switch ($nota){
                case 10:
                case 9:
                    $mensaje = "Sobresaliente";
                    break;
                case 8:
                case 7:
                    $mensaje = "Notable";
                    break;
                case 6:
                    $mensaje = "Bien";
                    break;
                case 5:
                    $mensaje = "Suficiente";
                    break;
                default:
                    $mensaje = "Suspenso";
            }
            
            echo "<p>Con un $nota tienes un $mensaje</p>";
        } 

    ?>
</body>
</html>