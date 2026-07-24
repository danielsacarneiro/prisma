<?php
include_once ("../config_lib.php");
include_once (caminho_funcoes . "contrato/biblioteca_htmlContrato.php");


$chave = @$_GET ["chave"];
$funcao = @$_GET ["funcao"];

if (function_exists($funcao)) {
    // Executa a função dinamicamente de forma segura se ela existir
    echo $funcao($chave);
} else {
    echo "Erro: A função de callback '{$funcao}' não foi encontrada ou não está incluída neste escopo.";
}

