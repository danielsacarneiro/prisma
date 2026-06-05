<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");

class stdClassSEIProcesso extends stdClassSEI{    
    //ESTRUTURA SEI RetornoConsultaProcedimento
    
    public $UltimoAndamento;
    public $AndamentoConclusao;
    public $UnidadesProcedimentoAberto = "";
    public $IdProcedimento = "";       
    public $ProcedimentoFormatado = "";
    public $ProcedimentosRelacionados = "";
    
    public $colecaoUnidadesProcedimentoAberto = "";
    // ...............................................................
    // Funcoes ( Propriedades e mÃ©todos da classe )
            
    function __construct($ret) {
        parent::__construct($ret);
        $this->colecaoUnidadesProcedimentoAberto = $this->getUnidadesProcedimentoAberto();
        $this->UltimoAndamento = new stdClassSEIAndamento($this->UltimoAndamento);
        $this->AndamentoConclusao = new stdClassSEIAndamento($this->AndamentoConclusao);
    }
    
    /**
     * 
     * @return stdClassSEIUnidadeProcedimentoAberto[]
     */
    function getUnidadesProcedimentoAberto() {
        $colecao = $this->UnidadesProcedimentoAberto;
        //varDumpAdmin($colecao);
        foreach ($colecao as $unidade){
            $unidadeSEI = new stdClassSEIUnidadeProcedimentoAberto($unidade);
            $retorno[] = $unidadeSEI;
        }        
        return $retorno;
    }
    
    function getColecaoIdUnidadesProcedimentoAberto() {
        $colecao = $this->getUnidadesProcedimentoAberto();
        //varDumpAdmin($colecao);
        foreach ($colecao as $unidadeAberto){
            $unidade = $unidadeAberto->Unidade;
            $retorno[] = $unidade->IdUnidade;
        }
        return $retorno;
    }    
}

class stdClassSEIAndamento extends stdClassSEI{
    //ESTRUTURA SEI Andamento    
    public $IdAndamento;
    public $Descricao = "";
    public $DataHora = "";
    public $Unidade = "";
    public $Usuario = "";
    
    function __construct($ret) {
        parent::__construct($ret);
        $this->Unidade = new stdClassSEIUnidade($this->Unidade);
    }
    
}

?>