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
    public $NomeArvore;
    public $Descricao;
    public $Data;
    public $Assinaturas;
    public $Blocos;
    // ...............................................................
    
    //usar construtor somente em caso de ter std dentro de std
    // Funcoes ( Propriedades e mÃ©todos da classe )
    //a forma de inicializar um atributo para um objeto stdClassSEI é no construtor, conforme abaixo
    function __construct($ret) {        
        parent::__construct($ret);
        $this->sei = $this->ProcedimentoFormatado;
        if(!isAtributoSEIValido($this->Blocos)){
            foreach ($this->Blocos as $bloco){
                $this->Blocos[] = new stdClassSEIRetornoBloco($bloco);
            }
        }
    }        
}

class stdClassSEIRetornoBloco extends stdClassSEI{
    public $IdBloco;
    public $Unidade;
    public $Usuario;
    public $Descrição;
    public $Tipo;
    public $Estado;
    public $SinPrioridade;
    public $SinRevisao;
    public $UsuarioAtribuicao;
    public $UnidadesDisponibilizacao;
}

class stdClassSEIConsultaDocumento extends stdClassSEI{    
    public $objWS;
    public $sei;
    public $IdUnidade;
    public $ProtocoloDocumento;    
    
    public $SinRetornarAndamentoGeracao;
    public $SinRetornarAssinaturas;
    public $SinRetornarPublicacao;
    public $SinRetornarCampos;
    public $SinRetornarBlocos;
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