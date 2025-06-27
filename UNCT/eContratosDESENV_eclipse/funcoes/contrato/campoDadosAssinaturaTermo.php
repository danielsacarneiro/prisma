<?php
include_once ("../../config_lib.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");


$chave = @$_GET ["chave"];
if(!isPRTSEI($chave)){
    echo getRetornoHTMLAssinaturaTermo($chave);
}else{
    echo getRetornoHTMLSetoresSEI($chave);
}

