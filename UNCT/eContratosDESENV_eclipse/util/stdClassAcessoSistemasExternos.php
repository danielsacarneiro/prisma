<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassAcessoSistemasExternos extends stdClassSEI{
    
    public $login;
    public $senha;
    public $idSistemaExterno;
    public $cdFonte;
    public $idUnidadeCompradora;    
}
?>