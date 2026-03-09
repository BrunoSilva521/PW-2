<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $pessoa = [
            'cpf' => 12312323,
            'nome' => 'Amanda Silvério',
            'idade' => 33,
            "sexo" => "F",
            "salario" => 1066.7,
            "habilitado" => true,
            "casado" => false,
        ];

        var_dump($pessoa);
    ?>
</body>
</html>