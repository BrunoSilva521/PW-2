<?php

function somar_v1(): float{
    $resultado = 10 + 10;
    return $resultado;
}

function somar_v2(): void{
    $resultado = 10 + 10;
    echo "<p style='color: purple;'>Soma: {$resultado} </p>";
}

function somar_v3(float $x, float $y): float{
    $resultado = $x + $y;
    return $resultado;
}

function somar_v4($x, $y): float{
    $valores = [2,2,2,2,2,2,2];

    $resultado = array_sum($valores);
    return $resultado;
}




?>