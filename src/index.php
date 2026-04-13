<!DOCTYPE html>
<html lang="pt-br">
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


echo '<div class="container mt-5 pt-5">';
echo '<div class="row">';

foreach($produtos as $produto){
    echo "
    <div class='col-12 col-sm-6 col-md-6 col-lg-4 mb-4'>
        <div class='card h-100 shadow-sm'>
            <img src='{$produto['img']}' class='card-img-top' alt=''>

            <div class='card-body d-flex flex-column'>

                <h5 class='card-title'>{$produto['nome']}</h5>
                <p class='card-text'>{$produto['desc']}</p>

                <p class='card-text fs-4 fw-bold'>
                    {$produto['valor']}
                </p>

                <a href='#' class='btn btn-primary mt-auto'>Comprar</a>
            </div>
        </div>
    </div>
    ";
}

echo '</div></div>';
?>
</body>
</html>