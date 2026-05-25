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
                                                    
function nomeCompleto($nome, $sobrenome): string {
    return "{$nome} {$sobrenome}";
}

function opcaoDeEmail($nome, $sobrenome): string {
    $nome = trim($nome);
    $sobrenomes = explode(' ',trim($sobrenome));
    var_dump($sobrenomes);
    // $ultimoSobrenome = $sobrenomes[count($sobrenomes)-1];
    // $ultimoSobrenome = end($sobrenomes);
    $ultimoIndex = $sobrenomes[array_key_last($sobrenomes)];
    $ultimoSobrenome = $sobrenomes[$ultimoIndex];
    return strtolower("{$nome}.{$ultimoSobrenome}@aula.com");
} 

function exibirDadosRetangulo($dados): string{
    return'<p> O resultado do calculo da area do retângulo é ' . $dados . '</p>';
}

function exibirDadosCubo($dados): string{
    return'<p> O resultado do calculo da area do cubo é ' . $dados . '</p>';
}

function area($x, $y, $callBack){
    $resultado = $x * $y;
    $callBack($resultado);
}

function somarValoresImpar($acumulador, $valor) : float{
    $resultado = ($valor % 2 !== 0)? $acumulador + $valor:$acumulador;
    return $resultado;
}

function impares($numeros){
    foreach ($numeros as $valor){
        $total = somarValoresImpar($total, $valor);
    }
}

function pares($numeros){
    foreach($numeros as $valor){
        if($valor % 2 == 0){
            $total += $valor;
        } 
    }
}
function somaDosValores($numeros=[], $callBack){
    $total = 0;
    

    
    return $total;
}


//exercicio 8

$noticias = [
    [
        "Titulo1" => "tecnologia-no-brasil",
        "Titulo2" => "Mercado de Jogos"
    ]
];

function montarVitrineNoticias($noticias){
    // $noticias2 = [
    //     "Titulo1" => criarSlug($noticias["Titulo1"], "-"),
    //     "Titulo2" => criarSlug($noticias["Titulo2"], "-")
    // ];

    $titulosSlug = [];
    $titulos = [];
    $count = 0;

    foreach($noticias as $x){
        $count++;
        $titulo = criarSlug($x, "-");
        $titulosSlug[] = $titulo;
        $titulos[] = "Titulo" . $count;
    }

    return criarArrayAssociativo([$titulos], [$titulosSlug]);

} 

//exercicio 9

$alunos = [
    ["Lia" => [10,10,10]],
];

function GerarBoletimRapido ($alunos)
{  
    $nomes = [];
    $mediaSituacao = [];
    foreach($alunos as $nome => $notas){
        $media = calcularMedia($notas);
        $situacao = "";

        if($media >= 7.0){
            $situacao = "Aprovado";
        } else if($media >= 5.0 && $media < 7.0){
            $situacao = "Recuperação";
        } else {
            $situacao = "Reprovado";
        }

        $nomes[] = $nome;
        $mediaSituacao[] = number_format($media, 1, ",", ".") . " - " . $situacao;
    }

    return criarArrayAssociativo([$nomes], [$mediaSituacao]);
}


//exercicio 10

$nomeEvento = "AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAa";
$dataEvento = "20/10/1999";

function resumoEvento($nomeEvento, $dataEvento){
    $dataBr = converterDataParaBD($dataEvento);
    $diferenca = diferencaDias(date("l"), $dataEvento);

    return "EVENTO: " . capitalizarPalavras($nomeEvento) . " | DATA: " . dataExtenso($dataBr) . " | DIAS: " . $diferenca;
}

//exercicio 11
function higienizarCadastros($usuarios) {
    $usuariosValidos = [];

    foreach ($usuarios as $usuario) {
        $nome     = $usuario['nome'];
        $email    = $usuario['email'];
        $telefone = $usuario['telefone'];

        $emailValido    = validarEmail($email);
        $telefoneValido = validarTelefone($telefone);

        if ($emailValido == true && $telefoneValido == true) {
            
            $nomeLimpo     = limparEspacos($nome);
            $nomeFormatado = capitalizarPalavras($nomeLimpo);
            
            
            $nomeSlug = criarSlug($nomeFormatado);

            $usuarioHigienizado = criarArrayAssociativo(["nome", "email", "telefone", "slug_nome"], [$nomeFormatado, $email, $telefone, $nomeSlug]);

            $usuariosValidos[] = $usuarioHigienizado;
        }
    }

    return $usuariosValidos;
}

// exercício 12

$textoTags = "php, web, backend, web, api";

function gerarTagsProduto($textoTags){
    $texto = "";

    $texto = dividirString($textoTags, ", ");
    
    $texto = limparEspacos($texto);
    
    $texto = removerDuplicatas($texto);
    
    $texto = ordenarAlfabeticamente($texto);

    $texto = capitalizarPrimeira($texto);

    $texto = dividirString($texto, " | ");

    return $texto;
    
}
