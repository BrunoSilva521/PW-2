<?php

function media($valores=[]){
    $soma = 0;
    $count = 0;

    foreach($valores as $n){
        $soma+=$n;
        $count++;
    }

    $media = $soma / $count;

    return $media;
}

function cardProduto($nome, $desc, $img,  $preço){
    echo "<div class='card' style='width: 18rem;'>
            <img src='{$img}' class='card-img-top' alt='...'>
                <div class='card-body'>
                    <h5 class='card-title'>{$nome}</h5>
                    <p class='card-text'>{$desc}</p>
                    <p>{$preço}</p>
                </div>
        </div>";

}

function Mensagem($texto, $cor){

}

function ApenasLetras($texto){
    foreach(str_split($texto) as $a){
        
    }
}

function(){

}


?>