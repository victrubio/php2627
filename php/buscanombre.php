<html>
<head>
</head>
<body>
    <br>Busca nombre:</br>
    <br>Introcuce el nombre:</br>
    <form action="buscanombre.php" method="post">
        <input type="text" name="nombre"><br>
    <input type="submit" label="Enviar">
    </form>

    <?php
        //Programa que nos dice si un nombre está en un vector o no

        $nombres =["Juan", "Sofia", "Julia", "Antonio", "María", "Pedro"]; 

        $nombreBuscado = $_POST["nombre"];
        

        $i = 0;
        $numNombres = count($nombres);
        $encontrado = false;
        while ($i < $numNombres && !$encontrado) {
            if ($nombres[$i] == $nombreBuscado){
                $encontrado = true; 
            } ; 
            $i++;
        }
        if($encontrado){
            echo "Nombre encontrado<br>";
        } else {
            echo "Nombre no encontrado<br>";
        } 

    ?>
</body>
</html>
