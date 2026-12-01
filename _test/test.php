<?php
$idade = 16;

if ($idade == 67) {
    echo "resenha";
} elseif ($idade >= 21) {
    echo "Entrada permitida";
} else {
    echo "Entrada não permitida";
}

// operadores basicos
// == igual
// != diferente
// > maior
// < menor
// >= maior ou igual
// <= menor ou igual
?>
<hr>

<?php
$nota = 8;
if ($nota >= 6) {
    echo "Aprovado";
} else {
    echo "Reprovado";
}

?>
<hr>

<?php

for ($i = 1; $i <= 5; $i++) {
    echo "Número: $i <br>";
}

?>
<hr>

<?php

$i = 1;

while ($i <= 5) {
    echo "Número: $i <br>";
    $i++;
}

?>
<hr>