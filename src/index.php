<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    


<?php
include "lista_produtos.php";

    echo '<div style="">';
    foreach($produtos as $produto){
    echo "
    <div class='card' style='width: 20rem;'>
        <img src='{$produto['img']}' class='card-img-top' alt=''>
        <div class='card-body'>
            <h5 class='card-title'>{$produto['nome']}</h5>
            <p class='card-text'>{$produto['desc']}</p>
            <p class='card-text' style='font-size: 25px; font-weight: 600;'>{$produto['valor']}</p>
        </div>
    </div>
    ";
    }
    echo '</div>'
?>
</body>
</html>