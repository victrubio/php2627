<html>
<body>

<?PHP

/*
    Programa que cuente el número de vocales que tiene una frase
*/

?>
<br>Contador de vocales:</br>
<br>Introcuce una frase:</br>
<form action="contadorvocales.php" method="post">
    <input type="text" name="frase"><br>
    <input type="submit" label="Enviar">
</form>
<?php
    if (!empty($_POST["frase"])){
        $frase = $_POST["frase"];

        $fraseArray = str_split($frase);
        $longitudFrase = strlen($frase);
        $contadorVocales = 0;

        for ($i = 0; $i < $longitudFrase; $i++){
            switch ($fraseArray[$i]){
                case "a":
                case "A":
                    $contadorVocales++;
                    break;
                case "e":
                case "E":
                    $contadorVocales++;
                    break;
                case "i":
                case "I":
                    $contadorVocales++;
                    break;
                case "o":
                case "O":
                    $contadorVocales++;
                    break;
                case "u":
                case "U":
                    $contadorVocales++;

            } 
        }  
        echo "$frase ==> $contadorVocales vocales";
   }
?>

</body>
</html>