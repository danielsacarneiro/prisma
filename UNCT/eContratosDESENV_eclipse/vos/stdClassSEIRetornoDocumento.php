<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassSEIRetornoDocumento extends stdClassSEI{    
    public $sei;
    public $IdProcedimento;
    public $ProcedimentoFormatado;    
    public $IdDocumento;
    public $DocumentoFormatado;
    public $NivelAcessoLocal;
    public $NivelAcessoGlobal;
    public $LinkAcesso;
    public $Numero;
    public $Descricao;
    public $Data;
    public $Assinaturas;
    // ...............................................................
    
    //usar construtor somente em caso de ter std dentro de std
    // Funcoes ( Propriedades e mÃ©todos da classe )
    //a forma de inicializar um atributo para um objeto stdClassSEI é no construtor, conforme abaixo
    function __construct($ret) {        
        parent::__construct($ret);
        $this->sei = $this->ProcedimentoFormatado;
    }        
}
?>