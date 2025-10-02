<?php
    //pegando os valores do input
    $peso = filter_input(INPUT_POST, "peso");
    $altura = filter_input( INPUT_POST, "altura");

    //formatando pra separar por pontos
    $AlturaNumPrimeiro = substr($altura, 0, 1);
    $AlturaNumSobras = substr($altura, 1);

    //concatenando o número formatado
    $novaAltura = $AlturaNumPrimeiro.".".$AlturaNumSobras ; 
    $imc = $peso / ($novaAltura * $novaAltura);
    
    //formatando o imc
    $imcFormatado = number_format($imc, 2, "." , "");
   
    if($imcFormatado < 18.5){
        echo "seu <strong> imc é </strong> : ".$imcFormatado.","." <strong> classificação : </strong> baixo peso" ;
    }
    else if($imcFormatado <= 24.99){
        echo "seu <strong> imc é </strong> : ".$imcFormatado.","." <strong> classificação : </strong> normal" ;
    }
    else if($imcFormatado <= 29.99){
        echo "seu <strong> imc é </strong> : ".$imcFormatado.","." <strong> classificação : </strong> sobrePeso " ;
    }
    else{
        echo "<p style='color:blue; font-size:35px; backgroud:'> seu <strong> imc é </strong> : ".$imcFormatado.","." <strong> classificação : </strong> Obesidade </p>" ;
    }
