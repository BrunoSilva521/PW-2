<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <?php
    $tab = $_GET['txt_tab'];
    $tab2 = $_GET['txt_tab2'];
    
    echo '<h1> Tabuada a ser construída do ' . $tab . " até o " . $tab2 . "</h1>";

    for($x = 0; $x <= $tab2; $x++){
        $result = $x * $tab;
        echo "<p>{$x} x {$tab} = <span style='color:purple;'>{$result}</span></p>";
    }
?>
</body>
</html>