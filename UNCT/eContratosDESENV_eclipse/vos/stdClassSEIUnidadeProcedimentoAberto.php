<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassSEIUnidadeProcedimentoAberto extends stdClassSEI{    
    public $Unidade;
    public $UsuarioAtribuicao;
    // ...............................................................
    
    // Funcoes ( Propriedades e mÃ©todos da classe )
    //a forma de inicializar um atributo para um objeto stdClassSEI é no construtor, conforme abaixo
    function __construct($ret) {
        parent::__construct($ret);
        $this->Unidade = new stdClassSEIUnidade($this->Unidade);
        $this->UsuarioAtribuicao = new stdClassSEIUsuario($this->UsuarioAtribuicao);
    }        
}

class stdClassSEIUsuario extends stdClassSEI{
    public $IdUsuario;
    public $Sigla;
    public $Nome;  
    
    
    function isUsuarioAtribuido(){
        return isAtributoValido($this->IdUsuario);
    }
}
?>