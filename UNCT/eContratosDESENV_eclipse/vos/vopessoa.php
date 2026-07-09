<?php
include_once(caminho_vos."vopessoavinculo.php");
include_once(caminho_vos."vogestor.php");
include_once(caminho_util."DocumentoPessoa.php");
include_once (caminho_funcoes . "pessoa/dominioVinculoPessoa.php");
include_once (caminho_funcoes . "pessoa/biblioteca_htmlPessoa.php");
include_once (caminho_funcoes . "pessoa/dominioPessoaCaracteristicas.php");

  Class vopessoa extends voentidade{
        //var $nmTable = "contrato_import";
		//para teste       
  		static $CD_FISCAL_GENERICO_GRUPO = "898";
  		static $MSG_INCIDENTE_PADRAO_NUMERO = "Incidente: XXXXXXXX";
  		static $MSG_INCIDENTE_PADRAO = "Incidente:";
  		static $ID_REQ_DIV_CONTRATADO = "ID_REQ_DIV_CONTRATADO";
		static $ID_REQ_DIV_SERVIDOR = "ID_REQ_DIV_SERVIDOR";
		static $ID_REQ_InNAOValidarDoc = "ID_REQ_InNAOValidarDoc";
  	
		static $nmAtrCd  = "pe_cd";
		static $nmAtrIdUser  = "ID";
		static $nmAtrNome= "pe_nome";		
		static $nmAtrDoc =  "pe_doc";
        static $nmAtrTel =  "pe_tel";
		static $nmAtrEmail =  "pe_email";
		static $nmAtrEmailSEI =  "pe_email_SEI";
		static $nmAtrEndereco =  "pe_endereco";
		static $nmAtrObservacao =  "pe_obs";
		static $nmAtrInCaracteristicas =  "pe_in_caracteristicas";
		//indicador de participacao ao programa de acesso ao trabalhador
		static $nmAtrInPAT = "pe_in_pat";
		
		static $ID_CONTRATO = "ID_CONTRATO_PESSOA";
		static $ID_NOME_DADOS_CONTRATADA = "ID_NOME_DADOS_CONTRATADA";
		static $ID_DOC_DADOS_CONTRATADA = "ID_DOC_DADOS_CONTRATADA";
        
		var $cd  = "";        
		var $nome= "";		
		var $doc =  "";
		var $email =  "";
		var $emailSEI =  "";
        var $tel =  "";
        var $obs =  "";
        var $inPAT = "";
        var $cdVinculo = "";
        var $inAtribuicaoPAAP = "";
        var $inAtribuicaoPregoeiro = "";
        var $cdPessoaRepresentante = "";
        var $inCaracteristicas = "";
        var $endereco = "";

// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

   function __construct() {
       parent::__construct();
       $this->temTabHistorico = true;
   }
   
	public static function getTituloJSP(){
		return  "PESSOA";
	}    
   
    public static function getNmTabela(){
        return  "pessoa";
    }
    
    public static function getNmClassProcesso(){
        return  "dbpessoa";
    }      
    
    public static function getID_REQ_ColecaoContrato(){
    	return  self::$ID_CONTRATO."[]";
    }
    
    function getValoresWhereSQLChave($isHistorico){
        $nmTabela = $this->getNmTabelaEntidade($isHistorico);        
		$query = $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $this->cd;
		//$query.= " AND ". $nmTabela . "." . vopessoa::$nmAtrCd . "=" . $this->cd;
        if($isHistorico)
            $query.= " AND ". $nmTabela . "." . vopessoa::$nmAtrSqHist . "=" . $this->sqHist;
        
        return $query;        
    }    
    
    function getAtributosFilho(){                
        $retorno = array(
            self::$nmAtrCd,            
        	self::$nmAtrIdUser,            
            self::$nmAtrNome,
            self::$nmAtrDoc,
            self::$nmAtrTel,            
            self::$nmAtrEmail,
        	self::$nmAtrEmailSEI,
        	self::$nmAtrEndereco,
        	self::$nmAtrObservacao,
        	self::$nmAtrInCaracteristicas,
        	self::$nmAtrInPAT
        );
        
        return $retorno;    
    }
    function getAtributosChavePrimaria() {
    	$retorno = array (    
    			self::$nmAtrCd
    	);
    
    	return $retorno;
    }
    
	function getDadosRegistroBanco($registrobanco){
        //as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cd = $registrobanco[vopessoa::$nmAtrCd];
		$this->id = $registrobanco[vopessoa::$nmAtrIdUser];
        
		$this->nome = $registrobanco[vopessoa::$nmAtrNome];
        $this->doc = $registrobanco[vopessoa::$nmAtrDoc];
        $this->tel = $registrobanco[vopessoa::$nmAtrTel];
        
        $this->email = $registrobanco[vopessoa::$nmAtrEmail];
        $this->emailSEI = $registrobanco[vopessoa::$nmAtrEmailSEI];
        $this->email = formataEmail($this->email);
        $this->emailSEI = formataEmail($this->emailSEI);
        
        $this->endereco = $registrobanco[vopessoa::$nmAtrEndereco];
        $this->obs = $registrobanco[vopessoa::$nmAtrObservacao];
        $this->inCaracteristicas = $registrobanco[vopessoa::$nmAtrInCaracteristicas];
        $this->inPAT = $registrobanco[vopessoa::$nmAtrInPAT];
        $this->cdVinculo = $registrobanco[vopessoavinculo::$nmAtrCd];
        $this->cdPessoaRepresentante = $registrobanco[vopessoavinculo::$nmAtrCdPessoaRepresentante];
	}   
	
	function getDadosFormulario(){
		$this->cd = @$_POST[vopessoa::$nmAtrCd];
		$this->id = @$_POST[vopessoa::$nmAtrIdUser];
        
		$this->nome = @$_POST[vopessoa::$nmAtrNome];
        $this->email = @$_POST[vopessoa::$nmAtrEmail];
        $this->emailSEI = @$_POST[vopessoa::$nmAtrEmailSEI];
        $this->email = formataEmail($this->email);
        $this->emailSEI = formataEmail($this->emailSEI);
        
        $this->doc = @$_POST[vopessoa::$nmAtrDoc];
        if($this->doc != null){
        	$this->doc = documentoPessoa::getNumeroDocSemMascara($this->doc);
        }
        $this->tel = @$_POST[vopessoa::$nmAtrTel]; 
        $this->endereco = @$_POST[vopessoa::$nmAtrEndereco];
        $this->obs= @$_POST[vopessoa::$nmAtrObservacao];
        $this->inCaracteristicas = @$_POST[vopessoa::$nmAtrInCaracteristicas];
        if(is_array($this->inCaracteristicas)){
        	$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
        }
        
        $this->inPAT = @$_POST[vopessoa::$nmAtrInPAT];
                
        //vinculo
        $this->cdVinculo = @$_POST[vopessoavinculo::$nmAtrCd];
        $this->inAtribuicaoPAAP = @$_POST[vopessoavinculo::$nmAtrInAtribuicaoPAAP];
        $this->inAtribuicaoPregoeiro = @$_POST[vopessoavinculo::$nmAtrInAtribuicaoPregoeiro];
        $this->cdPessoaRepresentante = @$_POST[vopessoavinculo::$nmAtrCdPessoaRepresentante];
               
        $this->cdGestor = @$_POST[vogestor::$nmAtrCd];
        
        //completa com os dados da entidade
        $this->getDadosFormularioEntidade();            
	}
                
	function toString(){						
		$retorno.= $this->cd . ",";
        $retorno.= $this->nome . ",";		
		return $retorno;		
	}   
	
	function getValorChavePrimaria(){
		return $this->cd 
		. constantes::$CD_CAMPO_SEPARADOR . $this->nome
		. constantes::$CD_CAMPO_SEPARADOR . $this->sqHist
		;
	}
	
	function getValorChaveHTML(){
		$chave = $this->cd
		. constantes::$CD_CAMPO_SEPARADOR . $this->nome
		. constantes::$CD_CAMPO_SEPARADOR . $this->sqHist
		. constantes::$CD_CAMPO_SEPARADOR . $this->doc
		. constantes::$CD_CAMPO_SEPARADOR . $this->email
		;
	
		return $chave;
	}
	
	
	function getChavePrimariaVOExplode($array){
		$this->cd = $array[0];
		$this->nome = $array[1];
		$this->sqHist = $array[2];
	}	
				
	function getMensagemComplementarTelaSucesso(){				
		$retorno = $this->getMensagemComplementarTelaSucessoPadrao($this->getTituloJSP(), $this->cd, $this->nome);
		return $retorno;
	}
	
	function validaRepresentante(){
		$dsVinculo = dominioVinculoPessoa::$DS_VINCULO_CONTRATADO;
		$isCNPJ = documentoPessoa::getTpDocSemMascara($this->doc) == dominioTpDOCPessoa::$CD_TPDOC_CNPJ;
		$cdPessoaRepresentante = $this->cdPessoaRepresentante;
		
		if($isCNPJ){
			if(!isAtributoValido($cdPessoaRepresentante)){
				$msg = "Informe o representante legal do '$dsVinculo'.";
				$msg .= "Acaso não exista no sistema, cadastre-o na função '".vopessoa::getTituloJSP()."', com o vínculo '".dominioVinculoPessoa::$DS_VINCULO_CONTATO ."'.";
				throw new excecaoAtributoObrigatorio($msg);
			}
			
			$vopessoaTemp = new vopessoa();
			$vopessoaTemp->cd = $cdPessoaRepresentante;
			$vopessoaTemp = $this->dbprocesso->consultarPorChaveVO($vopessoaTemp);
			if(!isAtributoValido($vopessoaTemp->doc)){
				throw new excecaoAtributoObrigatorio("Inclua o documento do representante legal na função '" . vopessoa::getTituloJSP() . "'.");
			}				
		}
	}
	
	function getValoresAtributosObrigatorios(){
		$retorno = array(
				"Nome" => $this->nome,
				"E-mail" => $this->email,
				"Telefone" => $this->tel,
				"Endereco" => $this->endereco, 
		);
		
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
	
		return $retorno;
	}
	
	function getVOPessoaVinculo(){
		$vopvinculo = new vopessoavinculo ();
		$vopvinculo->cd = $this->cdVinculo;
		$vopvinculo->cdPessoa = $this->cd;
		$vopvinculo->inAtribuicaoPAAP = $this->inAtribuicaoPAAP;
		$vopvinculo->inAtribuicaoPregoeiro = $this->inAtribuicaoPregoeiro;
		$vopvinculo->cdPessoaRepresentante = $this->cdPessoaRepresentante;		
	
		return $vopvinculo;
	}
	
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$vo = new vopessoa();
			$vo->getVOExplodeChave();
			//varDumpAdmin($vocontrato);
			//$filtro = new filtroManterPessoa();
			$filtro->cd = $vo->cd;			
		}
		//var_dump($vocontrato);
		return isAtributoValido($vo->cd);
	}
}
?>