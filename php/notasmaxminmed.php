<html>
<head>
</head>
<body>
    <?PHP
    
        $notas = [4,5, 7, 9, 10];
        $notaMinima = $notas[0];
        $notaMaxima = $notas[0];
        $mediaNotas = 0.0;
        $sumaNotas = $notas[0];
        
        for($i = 1; $i < count($notas); $i++){
            //Valor mínimo
            if ($notaMinima > $notas[$i]){
                $notaMinima = $notas[$i];
            }
            //Valor máximo
            if ($notaMaxima < $notas[$i]){
                $notaMaxima = $notas[$i];
            }
            $sumaNotas = $sumaNotas + $notas[$i]; 
        }
        $mediaNotas = $sumaNotas / count($notas);
        
        echo "Nota mínima = $notaMinima <br>";
        echo "Nota máxima = $notaMaxima <br>";
        echo "Nota media = $mediaNotas <br>";
    ?>
</body>
</html>
