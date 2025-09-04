<?php
$numero1 = $_POST["numero1"];
$numero2 = $_POST["numero2"];
$numero3 = $_POST["numero3"];

$pares = 0;
$impares = 0;


if ($numero1 % 2 == 0) {
    $pares++;
} else {
    $impares++;
}


if ($numero2 % 2 == 0) {
    $pares++;
} else {
    $impares++;
}


if ($numero3 % 2 == 0) {
    $pares++;
} else {
    $impares++;
}

echo "<h2>Resultado:</h2>";
echo "Números digitados: $numero1, $numero2 e $numero3 ";
echo "Números pares: $pares";
echo "Números ímpares: $impares";
?>
