<html>
<head>
</head>
<body>
    <br>Alumnos:</br>
    
    <?php
        //Programa que nos dice de una lista de alumnos
        //la media de sus notas, el alumno con la nota más alta 
        //y el numero de aprobados
        
        $alumnos = [
           [
            "nombre" => "Juan",
            "edad" => 18,
            "nota" => 5
           ],
           [
            "nombre" => "Antonio",
            "edad" => 18,
            "nota" => 5
           ],
           [
            "nombre" => "Pedro",
            "edad" => 18,
            "nota" => 4
           ],
           [
            "nombre" => "María",
            "edad" => 18,
            "nota" => 3
           ],
           [
            "nombre" => "Eva",
            "edad" => 18,
            "nota" => 9
           ],
           [
            "nombre" => "Susana",
            "edad" => 18,
            "nota" => 7
           ]
           
        ]; 

        $notaMayor = 0;
        $alumnoNotaMayor = "";
        $sumaNotas = 0;
        $mediaNotas = 0.0;
        $contadorAlumnos = count($alumnos);
        $numAprobados = 0;


        foreach($alumnos as $alumno){

            //Mostrar alumno_alumna  
            echo "Alumno\alumna: " . $alumno["nombre"] . "<br>";
            echo "Edad: " . $alumno["edad"] . "<br>";
            echo "<br><br>";

            //Número de aprobados
            if ($alumno["nota"] >= 5){
                $numAprobados++;
            }
            
            //Sumando notas para posteriormente calcular la media
            $sumaNotas = $sumaNotas + $alumno["nota"];
            
            //Alumno con la nota más alta
            if ($alumno["nota"] > $notaMayor){
                $notaMayor = $alumno["nota"];
                $alumnoNotaMayor = $alumno["nombre"];  
            }
        }
        //Calculamos media
        $mediaNotas = $sumaNotas / $contadorAlumnos;

        //Mostrar resultados
        echo "El alumno con mayor nota es: $alumnoNotaMayor<br>";
        echo "La media de las notas es: $mediaNotas<br>";

    ?>
</body>
</html>
