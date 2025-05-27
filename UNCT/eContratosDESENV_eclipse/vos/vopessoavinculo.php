<?php
include_once(caminho_lib."voentidade.php");

  Class vopessoavinculo extends voentidade{
  		static $ID_REQ_NmRepresentante = "ID_REQ_NmRepresentante";
  		static $ID_REQ_DocRepresentante = "ID_REQ_DocNmRepresentante";
  		
		static $nmAtrCd  = "vi_cd";
		static $nmAtrCdPessoa  = "pe_cd";
		static $nmAtrInAtribuicaoPAAP = "vi_inatribuicaoPAAP";
		static $nmAtrInAtribuicaoPregoeiro = "vi_inatribuicaoPregoeiro";
		static $nmAtrCdPessoaRepresentante = "vi_cdpessoarepresentante";
        
		var $cd  = "";		
        var $cdPessoa  = "";
        var $cdPessoaRepresentante  = "";
        var $inAtribuicaoPAAP = "";
        var $inAtribuicaoPregoeiro = "";

// ...............................................................
// Funcoes ( Propriedades e mÃ©todos da classe )

   function __construct() {
       parent::__construct();
       $this->temTabHistorico = false;
       $this->inAtribuicaoPAAP = constantes::$CD_NAO;
       $this->inAtribuicaoPregoeiro = constantes::$CD_NAO;
              
       //retira os atributos padrao que nao possui
       //remove tambem os que o banco deve incluir default
        $arrayAtribRemover = array(
       		self::$nmAtrDhInclusao,        		
        	self::$nmAtrDhUltAlteracao,
       		self::$nmAtrCdUsuarioInclusao        	
       );
       $this->removeAtributos($arrayAtribRemover);
              
   }
   
    public static function getNmTabela(){
        return  "pessoa_vinculo";
    }
    
    public static function getNmClassProcesso(){
        return  "dbpessoavinculo";
    }      
    
    function getValoresWhereSQLChave($isHistorico){
        $nmTabela = $this->getNmTabelaEntidade($isHistorico);        
		$query = $nmTabela . "." . self::$nmAtrCd . "=" . $this->cd;
		$query .= "\n AND " . $nmTabela . "." . self::$nmAtrCdPessoa . "=" . $this->cdPessoa;
		//$query.= " AND ". $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $this->cd;
        if($isHistorico)
            $query.= " AND ". $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
        
        return $query;        
    }    
    
    function getAtributosFilho(){                
        $retorno = array(
            self::$nmAtrCd,            
        	self::$nmAtrCdPessoa,
        	self::$nmAtrInAtribuicaoPAAP,
        	self::$nmAtrInAtribuicaoPregoeiro,
        	self::$nmAtrCdPessoaRepresentante,
        );
        
        return $retorno;    
    }
        
    function getDadosRegistroBanco($registrobanco){
        //as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cd = $registrobanco[self::$nmAtrCd];
		$this->cdPessoa = $registrobanco[self::$nmAtrCdPessoa];
		$this->cdPessoaRepresentante = $registrobanco[self::$nmAtrCdPessoaRepresentante];
		$this->inAtribuicaoPAAP = $registrobanco[self::$nmAtrInAtribuicaoPAAP];
		$this->inAtribuicaoPregoeiro = $registrobanco[self::$nmAtrInAtribuicaoPregoeiro];
		$this->cdPessoaRepresentante = $registrobanco[self::$nmAtrCdPessoaRepresentante];
	}   
	                
	function toString(){						
		$retorno.= $this->cd . ",";
        $retorno.= $this->cdPessoa . ",";
        $retorno.= $this->inAtribuicaoPAAP . ",";
        $retorno.= $this->inAtribuicaoPregoeiro . ",";
		return $retorno;		
	}   
	
	function getValorChavePrimaria(){
		return $this->cd . CAMPO_SEPARADOR . $this->cdPessoa;
	}
	
	function getVOExplodeChave(){
		$chave = @$_GET["chave"];	
		$array = explode(CAMPO_SEPARADOR,$chave);
		$this->cd = $array[0];
		$this->cdPessoa = $array[1];
		$this->inAtribuicaoPAAP = $array[2];
		$this->inAtribuicaoPregoeiro = $array[3];
	}	

}
?>