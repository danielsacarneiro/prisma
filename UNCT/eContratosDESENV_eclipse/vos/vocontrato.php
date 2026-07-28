<?php
include_once(caminho_lib."voentidade.php");
include_once (caminho_util."bibliotecaFuncoesPrincipal.php");
include_once (caminho_util."bibliotecaFuncoesUTF-8.php");
include_once(caminho_util."documentoPessoa.php");
include_once(caminho_funcoes."demanda/dominioTipoDemanda.php");
include_once(caminho_funcoes."documento/dominioTpDocumento.php");
include_once(caminho_funcoes."documento/biblioteca_htmlDocumento.php");
include_once(caminho_funcoes."contrato/dominioConsultaArquivoContrato.php");
include_once(caminho_funcoes."contrato/dominioPNCPTpContrato.php");
include_once(caminho_funcoes."contrato/dominioRemessaTCETpContrato.php");
include_once(caminho_funcoes."contrato/dominioTpTermoContratoSistemasExternos.php");
include_once(caminho_funcoes. "contrato/biblioteca_htmlContrato.php");

include_once(caminho_funcoes. "contrato/dominioAutorizacao.php");
include_once(caminho_funcoes. "contrato/dominioTpGarantiaContrato.php");
include_once(caminho_funcoes. "contrato/dominioEspeciesContrato.php");
include_once(caminho_funcoes. "contrato/dominioClassificacaoContrato.php");
include_once(caminho_funcoes. "contrato/dominioClassificacaoContratoRemessaTCE.php");
include_once(caminho_funcoes. "contrato/dominioTpDocumentoTermoSistemasExternos.php");

include_once(caminho_funcoes. "contrato/dominioProrrogacaoContrato.php");
include_once(caminho_funcoes. "contrato/dominioEstudoTecnicoSAD.php");
include_once(caminho_funcoes. "contrato/dominioProrrogacaoFiltroConsolidacao.php");
include_once(caminho_funcoes. "contrato/dominioInfoAutorizacao.php");
include_once(caminho_funcoes. "contrato/dominioCaracteristicasContrato.php");
include_once(caminho_funcoes. "contrato/dominioTipoContagemPrazo.php");
include_once(caminho_funcoes. "contrato/dominioTipoFonteRecurso.php");
include_once(caminho_funcoes. "contrato/dominioEstagioRemessaTCE.php");

include_once(caminho_funcoes. "contrato_licon/dominioSituacaoContratoLicon.php");

include_once(caminho_funcoes. "contrato_info/dominioCaracteristicasContratoInfo.php");
include_once(caminho_funcoes. "contrato_info/dominioIndiceReajuste.php");

include_once (caminho_util . "bibliotecaPlanilha.php");
include_once (caminho_util . "biblioteca_htmlArquivo.php");
include_once (caminho_util . "DocumentoPessoa.php");
include_once ("voProcLicitatorio.php");

//include_once(caminho_vos."vogestorpessoa.php");

// .................................................................................................................
// Classe select
// cria um combo select html

  Class vocontrato extends voentidade{
  	
  	//static $CD_BLOCO_ASSINATURA_APOST = 1164280;
  	static $DS_TERMO_NAO_NUMERADO = "TERMO NÃO NUMERADO";
  	static $CD_BLOCO_ASSINATURA_APOST = 1241484;  	 
  	
  	//"SEFAZ - DILC";
  	static $CD_SETOR_SEI_ENVIO_APOSTILAMENTO = "SEFAZ - SULIC SECRETARIA";
  	static $CD_SETOR_SEI_ENVIO_APOST_GESTOR_FISCAL = "SEFAZ - GGAD (antiga SUAD) - GERENCIA GERAL ADMINISTRATIVA";
  	static $ID_REQ_VOCONTRATO_SESSAO = "ID_REQ_VOCONTRATO_SESSAO";  	

  	static $ID_REQ_NUM_EMPENHO_AUX = "ID_REQ_NUM_EMPENHO_AUX";
  	static $ID_REQ_DTASSINATURA_MATER = "ID_REQ_DTASSINATURA_MATER";
  	
  	static $NM_PLANILHA_EXPORTACAO_ROBO_APOST = "Planilha.apost";
  	static $NM_PLANILHA_EXPORTACAO_CONTRATOS_GESTOR_FISCAL = "Anexo_Gestor_fiscal";
  	static $NM_PLANILHA_EXPORTACAO_CONTRATOS_LAI = "Anexo_IX_Contratos";
  	static $NM_PLANILHA_EXPORTACAO_CONVENIOS_LAI = "Anexo_VI_Acordos_de_cooperacao_tecnica";
  	
  	static $VL_CONTRATO_ESCONDER_PUBLICACAO = 2000000; 
  	static $VALIDA_INCLUSAO_ITENS_CONTRATO =  true;
  	static $TRAVA_INCLUSAO_APOSTILAMENTO_NAO_SEQUENCIADO =  true;
  	static $ID_REQ_DtVigenciaFinalTermoAnterior =  "ID_REQ_DtVigenciaFinalTermoAnterior";
  	static $ID_REQ_DtVigenciaInicialTermoAnterior =  "ID_REQ_DtVigenciaInicialTermoAnterior";
  	static $ID_REQ_CdContratoProximo =  "ID_REQ_CdContratoProximo";
  	static $ID_REQ_DtUltimaAssinaturaSEI =  "ID_REQ_DtUltimaAssinaturaSEI";
  	
  	static $NmColDtInicioVigenciaMater = "NmColDtInicioVigenciaMater";
  	static $NUM_PRAZO_PADRAO = 12;
  	static $NUM_PRAZO_MESES_MAXIMO_PRORROG_IMOVEIS_SAD = 60;
  	static $ID_REQ_COLECAO_EXPORTAR_EXCEL = "ID_REQ_COLECAO_EXPORTAR_EXCEL";
  	static $ID_REQ_DIV_DADOS_MANTER_CONTRATO = "ID_REQ_DIV_DADOS_MANTER_CONTRATO";
  	
  	static $ID_REQ_InTemLembreteDemanda = "ID_REQ_InTemLembreteDemanda";
  	
  	static $DS_ESPECIE_MATER = "Mater"; 
  		static $ID_REQ_NumDias = "ID_REQ_NumDias";
  		static $ID_REQ_NumDiasExecucao = "ID_REQ_NumDiasExecucao";
  		static $ID_REQ_NumDiasGarantia = "ID_REQ_NumDiasGarantia";
  		static $ID_REQ_NumMesesUltimaProrrogacao = "ID_REQ_NumMesesUltimaProrrogacao";
  		static $ID_REQ_CAMPO_CONTRATO = "ID_REQ_CAMPO_CONTRATO";
  		static $matrizImportacao;
  		//static $ID_REQ_QTD_CONTRATOS = "ID_REQ_QTD_CONTRATOS";
		
  		static $nmAtrSqContrato  = "sq";
		static $nmAtrCdContrato  = "ct_numero";
		static $nmAtrAnoContrato  = "ct_exercicio";		
		static $nmAtrTipoContrato =  "ct_tipo";
		static $nmAtrEspecieContrato =  "ct_especie"; 
        static $nmAtrSqEspecieContrato =  "ct_sq_especie"; //sequencial da especie (primeiro, segundo TA, por ex)
        static $nmAtrCdEspecieContrato =  "ct_cd_especie"; //especie propriamente dita(TA, apostilamento)
        static $nmAtrCdSituacaoContrato =  "ct_cd_situacao";
        
		static $nmAtrObjetoContrato =  "ct_objeto";
		static $nmAtrGestorPessoaContrato =  "ct_gestor_pessoa";
        static $nmAtrCdPessoaGestorContrato =  "pe_cd_resp";
		static $nmAtrGestorContrato =  "ct_gestor";
		static $nmAtrFiscalContrato =  "ct_fiscal";
        static $nmAtrCdGestorContrato =  "gt_cd";//vogestor::$nmAtrCd;
		static $nmAtrProcessoLicContrato =  "ct_processo_lic";
		static $nmAtrCdProcessoLicContrato =  "ct_cd_processo_lic";
		static $nmAtrAnoProcessoLicContrato =  "ct_ano_processo_lic";
		static $nmAtrCdModalidadeProcessoLicContrato =  "ct_cdmod_processo_lic";
		static $nmAtrModalidadeContrato =  "ct_modalidade_lic";
		static $nmAtrDataPublicacaoContrato =  "ct_data_public";
        static $nmAtrDtPublicacaoContrato =  "ct_dt_public";
		static $nmAtrDtAssinaturaContrato  =  "ct_dt_assinatura";
		static $nmAtrDtVigenciaInicialContrato =  "ct_dt_vigencia_inicio";
		static $nmAtrDtVigenciaFinalContrato =  "ct_dt_vigencia_fim";		

		static $nmAtrDtExecucaoInicialContrato =  "ct_dt_execucao_inicio";
		static $nmAtrDtExecucaoFinalContrato =  "ct_dt_execucao_fim";
		
		static $nmAtrDtGarantiaInicial =  "ct_dt_garantia_inicio";
		static $nmAtrDtGarantiaFinal =  "ct_dt_garantia_fim";
		
		static $nmAtrContratadaContrato =  	"ct_contratada";
		static $nmAtrDocContratadaContrato =  	"ct_doc_contratada";
		static $nmAtrNumEmpenhoContrato =  	"ct_num_empenho";
		static $nmAtrTipoAutorizacaoContrato =  	"ct_tp_autorizacao";
		static $nmAtrCdAutorizacaoContrato =  	"ct_cd_autorizacao";
		static $nmAtrInLicomContrato =  	"ct_in_licom";
        static $nmAtrInImportacaoContrato =  	"ct_in_importacao";
        static $nmAtrInCaracteristicas =  "ct_in_caracteristicas";
        static $nmAtrInPGEModeloPadrao =  "ct_in_pge_padronizado";        
        
		static $nmAtrObservacaoContrato =  	"ct_observacao";
		static $nmAtrVlGlobalContrato =  	"ct_valor_global";
		static $nmAtrVlMensalContrato =  	"ct_valor_mensal";
        static $nmAtrDtProposta =  	"ct_dt_proposta";
        static $nmAtrCdPessoaContratada =  	"pe_cd_contratada";
        static $nmAtrLinkDoc =  	"ct_doc_link";
        static $nmAtrLinkMinutaDoc =  	"ct_doc_minuta";
        
        static $nmAtrTpContagemPrazo = "ct_tpcontagem_prazo";
        static $nmAtrNumPrazo = "ct_numprazo";
        
        static $nmAtrIdRemessaTCE = "ct_idremessatce";
        static $nmAtrIdPNCP = "ct_idPNCP";
        static $nmAtrFundamentacaoLegal = "ct_fundamentacaolegal";        
		
		var $sq;
		var $cdContrato;
		var $anoContrato;
        var $tipo;
        
        var $situacao;
		var $contratada;
		var $cdPessoaContratada;
		var $docContratada;
		var $gestor;
		var $nmGestorPessoa;
		var $cdPessoaGestor;
		var $objeto;
		var $dtVigenciaInicial;
		var $dtVigenciaFinal;	
		var $dtVigenciaInicialSQL;
		var $dtVigenciaFinalSQL;

		var $dtExecucaoInicialSQL;
		var $dtExecucaoFinalSQL;
		
		var $dtGarantiaInicialSQL;
		var $dtGarantiaFinalSQL;
		
		var $vlMensal;
		var $vlMensalSQL;
		var $vlGlobal ; 
		var $vlGlobalSQL;	
		
		var $procLic ;			
		var $cdProcLic ;
		var $anoProcLic ;
		var $cdModalidadeLic;
		var $modalidade	;		
        var $especie;
        var $sqEspecie;
        var $cdEspecie;
		var $dtAssinatura; 
		var $dtAssinaturaSQL;
		var $dtPublicacao;
        var $dtProposta;
        var $dataPublicacao; 
		var $empenho ;
		var $tpAutorizacao ;
		var $cdAutorizacao ;
		var $licom ;
        var $importacao ;
        var $inCaracteristicas;
        var $inPGEModeloPadrao;
        
		var $obs ;
		var $linkDoc ;
		var $linkMinutaDoc ;
		var $tpContagemPrazo;	
		var $numPrazo;
		
		var $idRemessaTCE;
		var $fundamentacaoLegal;

// ...............................................................
// Construtor

		function __construct() {
			parent::__construct ();
			$this->temTabHistorico = true;
		
			$arrayAtribInclusaoDBDefault = array (
					self::$nmAtrSqContrato,
					self::$nmAtrDhInclusao,
					self::$nmAtrDhUltAlteracao
			);
			$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
			$this->sqEspecie = 1;
			$this->importacao = "N";	
		}	
		
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	public static function getTituloCalculoReajusteJSP(){
		return  "CÁLCULO-REAJUSTE";
	}
	
	public static function getTituloEstatisticasJSP(){
		return  "CONTRATO-ESTATISTICAS";
	}
    
	public static function getTituloJSP(){
		return  "CONTRATO";
	}
	
	public static function getNmTabela(){
        return  "contrato";
    }
    
    public static function getNmClassProcesso(){
        return  "dbcontrato";
    } 
    
    /**
     * metodo usado para copiar as chaves entre vos
     */
    static function defineChave(){
    	return array(
    			static::$nmAtrAnoContrato => "anoContrato",
    			static::$nmAtrCdContrato => "cdContrato",
    			static::$nmAtrTipoContrato => "tipo",
    			static::$nmAtrCdEspecieContrato => "cdEspecie",
    			static::$nmAtrSqEspecieContrato => "sqEspecie",
    	);
	} 
    
    function getValoresWhereSQLChave($isHistorico){
    	$nmTabela = self::getNmTabelaStatic($isHistorico);
    	$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
    
    	//aqui so usa o sq se a chave logica nao estiver completa
    	//DO JEITO QUE ESTA ESTA ERRADO...deveria consultar com o sq SOMENTE se a chave logica tivesse incompleta
    	//do jeito que esta ele consulta com a chave incompleta e com o sq, ai dá erro. CORRIGIR DEPOIS
    	if(!$this->isChaveLogicaValida()){
    		//echo "incompleta";
    		$query.= " AND ". $nmTabela . "." . self::$nmAtrSqContrato . "=" . $this->sq;
    	}
    
    	if($isHistorico)
    		$query.= " AND ". $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
    
    		return $query;
    }
    
    function getValoresWhereSQLChaveLogicaContrato($isHistorico, $semNomeTabela=false){
    	if(!$semNomeTabela){
    		$nmTabela = self::getNmTabelaStatic($isHistorico);
    		$nmTabela = "$nmTabela.";
    	}
    	$query = $nmTabela . self::$nmAtrTipoContrato . "=" . getVarComoString($this->tipo);
    	$query.= " AND " . $nmTabela . self::$nmAtrAnoContrato . "=" . $this->anoContrato;
    	$query.= " AND " . $nmTabela . self::$nmAtrCdContrato . "=" . $this->cdContrato;    
    	//echo "<br>$query";    
    	return $query;
    }
    
    function getValoresWhereSQLChaveLogicaSemSQ($isHistorico){
    	$nmTabela = self::getNmTabelaStatic($isHistorico);
    	$query = $nmTabela . "." . self::$nmAtrTipoContrato . "=" . getVarComoString($this->tipo);
    	$query.= " AND " . $nmTabela . "." . self::$nmAtrAnoContrato . "=" . $this->anoContrato;
    	$query.= " AND " . $nmTabela . "." . self::$nmAtrCdContrato . "=" . $this->cdContrato;
    	$query.= " AND " . $nmTabela . "." . self::$nmAtrCdEspecieContrato . "=" . getVarComoString($this->cdEspecie);
    	$query.= " AND " . $nmTabela . "." . self::$nmAtrSqEspecieContrato . "=" . $this->sqEspecie;
    
    	//echo "<br>$query";
    
    	return $query;
    }
    
    /**
     *  Chave primaria
     */
    static function getAtributosChavePrimaria() {
    	$retorno = array (
    			vocontrato::$nmAtrSqContrato,
    	);
    
    	return $retorno;
    }
    
    /**
     *  Chave logica
     */
    static function getAtributosChaveLogica($nmTabelaOpcional = null) {
    	if($nmTabelaOpcional != null){
    		$nmTabelaOpcional = "$nmTabelaOpcional.";
    	}
    	$retorno = array (
    			$nmTabelaOpcional.vocontrato::$nmAtrAnoContrato,
    			$nmTabelaOpcional.vocontrato::$nmAtrCdContrato,
    			$nmTabelaOpcional.vocontrato::$nmAtrTipoContrato,
    			$nmTabelaOpcional.vocontrato::$nmAtrCdEspecieContrato,
    			$nmTabelaOpcional.vocontrato::$nmAtrSqEspecieContrato,
    	);
    
    	return $retorno;
    }
   
    static function getNmCamposLimparManterContrato() {
    	$arrayexcecao = static::getAtributosChaveLogica();
    	$arrayexcecao[] = static::$nmAtrDtAssinaturaContrato;
    	
    	$retorno = static::getAtributosFilho();
    	
    	$retorno = array_diff($retorno, $arrayexcecao);
    	//varDumpAdmin($retorno);
    	
    	return $retorno;
    }
    
    /**
     * define a relacao entre as colunas da base e os atributos do VO
     */
    static function getColecaoColunasEAtributos(){
    	//var $dtAssinatura;
    	//var $dtAssinaturaSQL;    	 
    	$retorno[self::$nmAtrDtAssinaturaContrato] = array("dtAssinatura", "Dt.Assinatura", dominioTpDadosSQL::$CD_TP_DADO_DATA);
    	$retorno[self::$nmAtrDtPublicacaoContrato] = array("dtPublicacao", "Dt.Publicação", dominioTpDadosSQL::$CD_TP_DADO_DATA);
    	return $retorno; 
    }
    
  	static function getAtributosFilho(){
    	$array1 = static::getAtributosChavePrimaria();
    	
    	$array2 = array(
            self::$nmAtrAnoContrato,            
            self::$nmAtrCdContrato,
            self::$nmAtrTipoContrato,
            self::$nmAtrEspecieContrato,
            self::$nmAtrSqEspecieContrato,
            self::$nmAtrCdEspecieContrato,
            self::$nmAtrCdSituacaoContrato,
            self::$nmAtrObjetoContrato,
            self::$nmAtrGestorPessoaContrato,
            self::$nmAtrCdPessoaGestorContrato,            
            self::$nmAtrGestorContrato,
            self::$nmAtrCdGestorContrato,
            self::$nmAtrProcessoLicContrato,
        	self::$nmAtrCdProcessoLicContrato,
        	self::$nmAtrAnoProcessoLicContrato,
        	self::$nmAtrCdModalidadeProcessoLicContrato,
            self::$nmAtrModalidadeContrato,
            self::$nmAtrDataPublicacaoContrato,
            self::$nmAtrDtPublicacaoContrato,
            self::$nmAtrDtAssinaturaContrato ,
            self::$nmAtrDtVigenciaInicialContrato,
            self::$nmAtrDtVigenciaFinalContrato,
    		
    			self::$nmAtrDtExecucaoInicialContrato,
    			self::$nmAtrDtExecucaoFinalContrato,    			 
    			
    	        self::$nmAtrDtGarantiaInicial,
    	        self::$nmAtrDtGarantiaFinal,
    	        
    	        self::$nmAtrContratadaContrato,
            self::$nmAtrDocContratadaContrato,
            self::$nmAtrNumEmpenhoContrato,
            self::$nmAtrTipoAutorizacaoContrato,
        	self::$nmAtrCdAutorizacaoContrato,
            self::$nmAtrInLicomContrato,
            self::$nmAtrInImportacaoContrato,
    		self::$nmAtrInCaracteristicas,
    		self::$nmAtrInPGEModeloPadrao,
            self::$nmAtrObservacaoContrato,
            self::$nmAtrVlGlobalContrato,
            self::$nmAtrVlMensalContrato,
            self::$nmAtrDtProposta,
        	self::$nmAtrCdPessoaContratada,
        	self::$nmAtrLinkDoc,
        	self::$nmAtrLinkMinutaDoc,
    		self::$nmAtrTpContagemPrazo,
    		self::$nmAtrNumPrazo,
    	        self::$nmAtrIdRemessaTCE,
    	        self::$nmAtrFundamentacaoLegal,
        );
    	
    	$retorno = array_merge($array1, $array2);        
        return $retorno;    
    }
    
    static function getAtributosMovimentacoes(){
        $retorno = array(
            self::$nmAtrSqContrato,
            self::$nmAtrAnoContrato,            
            self::$nmAtrCdContrato,
            self::$nmAtrTipoContrato,
            self::$nmAtrEspecieContrato,
            self::$nmAtrCdEspecieContrato,            
            self::$nmAtrSqEspecieContrato,
            self::$nmAtrObjetoContrato,
            self::$nmAtrDtAssinaturaContrato,
        	self::$nmAtrDtVigenciaInicialContrato,
        	self::$nmAtrDtVigenciaFinalContrato,            
            self::$nmAtrVlGlobalContrato,
            self::$nmAtrVlMensalContrato,
        	self::$nmAtrLinkDoc,
        	self::$nmAtrLinkMinutaDoc,
        );
        
        return $retorno;    
    }
    
    function isTermoAutonomo(){
        return isTermoAutonomo($this);
    }
    

    /**
     * utilizada para validar a inclusao dos campos obrigatorios
     * @param voContratoInfo $vocontratoinfo
     * @param voDemanda $vodemanda
     * @return array 
     */
    function getValoresAtributosObrigatorios($vocontratoinfo=null, &$vodemanda = null){    	
    	
        $caracteristicasTermo = $this->inCaracteristicas;
        $isTermoAutonomo = $this->isTermoAutonomo();
        $isApost = $this->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
    	$dtAssinatura = $this->dtAssinatura;
    	
    	$retorno = array(
    			"Dt.Assinatura" => $dtAssinatura,
    	        "Características" => $caracteristicasTermo,
    			"Dt.Vigencia.Inicial" => $this->dtVigenciaInicial,
    			//"Proc.Licitatorio"=> $this->procLic,
    	);
    	
    	//a validacao do remessa se dá com o fechamento da demanda
    	//para verificar se o id eh obrigatorio ou nao
    	
    	if(!isInclusaoSistemasExternosValida($this, $vocontratoinfo)){
    	   $retorno["Id.Remessa.TCE"] = $this->idRemessaTCE;
    	}  
    	
    	//throw new excecaoGenerica(toString($retorno));
    	
    	//isso pq os dados da lei ja estao no contratoinfo para o termo mater
    	if(!$isTermoAutonomo){
    	    $retorno["Fundamentação.Legal"] = $this->fundamentacaoLegal;
    	}
    	
    	if(!$isApost){
    		$retorno["Indicador.PGE.Modelo"] = $this->inPGEModeloPadrao;
    	}
    	    	
    	if($vocontratoinfo != null){
    	    //$vocontratoinfo = new voContratoInfo();
    	    $arrayContratoInfo = $vocontratoinfo->getValoresAtributosObrigatorios($this, $vodemanda);
    	    $isEscopo = getAtributoComoBooleano($vocontratoinfo->inEscopo);
    	    $temGarantia = getAtributoComoBooleano($vocontratoinfo->inTemGarantia);
    	    $isSUiGeneres = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SUIGENERIS, $vocontratoinfo->inCaracteristicas);
    	    $isSemImpactoFin = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SEM_IMPACTO_FIN, $vocontratoinfo->inCaracteristicas);
    	}    	
    	
    	if(!in_array($this->tipo, dominioTipoContrato::getColecaoConvenios()) && !$isSemImpactoFin){
    		$retorno["Vl.Mensal"] = $this->vlMensal;
    		$retorno["Vl.Global"] = $this->vlGlobal;    		
    	}
    	    	    	
    	//conforme boletim PGE TAC nao publicamos
    	//Considerando que o boletim PGE 10/2022 sumariza o TAC e nada menciona a respeito da obrigatoriedade da publicação, manteremos sem publicacao
    	//apostilamento nao publica, eh mera declaracao 
    	$isPublicaTermo = !$isApost && in_array($this->cdEspecie, dominioEspeciesContrato::getColecaoTermosPublicacao($caracteristicasTermo)) 
    	&& $this->tipo != dominioTipoContrato::$CD_TIPO_TAC;    	   	
    	
    	$isNaoValidaDocsTram = existeItemNoArrayOuString(dominioCaracteristicasDemandaTram::$CD_NAO_VALIDA_DOCS, $vodemanda->inCaracteristicas);
    	
    	if($isSUiGeneres){
    		$this->acrescentarMsgComplementarRetornoTela("Contrato '".dominioCaracteristicasContratoInfo::$DS_CONTRATO_SUIGENERIS."' não valida Dt.Publicação.");
    	}else if($isPublicaTermo && !$isNaoValidaDocsTram){
    		$retorno["Dt.Publicacao"] = $this->dtPublicacao;
    	}    	 
    	
    	$array = array($this, $vocontratoinfo, false);
    	$validarDataFim = !isPermiteDtFimVigenciaTermoNula($array);
    	 
    	if($validarDataFim){
    		$retorno["Dt.Vigencia.Final"] = $this->dtVigenciaFinal;
    	}
    	
    	$isValidarPrazoExecucao = $isEscopo && !$isApost;
    	if($isValidarPrazoExecucao){
    		$retorno["Dt.Execução.Inicial"] = $this->dtExecucaoInicialSQL;
    		$retorno["Dt.Execução.Final"] = $this->dtExecucaoFinalSQL;
    	}
    	
    	$isAtualizarGarantia = isAtributoValido($caracteristicasTermo)
    	&& existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoGarantiaObrigatoria($isEscopo)), $caracteristicasTermo);    	
    	if($isAtualizarGarantia && $temGarantia){
    	    $retorno["Dt.Garantia.Inicial"] = $this->dtGarantiaInicialSQL;
    	    $retorno["Dt.Garantia.Final"] = $this->dtGarantiaFinalSQL;    	    
    	}
    	
    	$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
    	
    	if(!isColecaoVazia($arrayContratoInfo)){
    		$retorno = array_merge_keys($retorno, $arrayContratoInfo);
    	} 
    	return $retorno;
    }    
    
    function getValoresAtributosObrigatoriosSituacaoDemanda($situacao=null){
    	$isSituacaoARevisar = $situacao == dominioSituacaoDemanda::$DS_SITUACAO_DEMANDA_A_REVISAR;
    	
    	if($isSituacaoARevisar){
    		$retorno["Indicador.PGE.Modelo"] = $this->inPGEModeloPadrao;    		
    		
    		if($this->tipo != dominioTipoContrato::$CD_TIPO_CONVENIO){
    			$retorno["Vl.Global"] = $this->vlGlobal;
    		}    		
    	}    
    	return $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
    }

    function getAtributosInsertImportacao(){
        $novosAtributos = $this->getAtributosFilho();        
        return $retorno;    
    }

	function getDadosRegistroBanco($registrobanco){		
		$this->sq = $registrobanco[self::$nmAtrSqContrato];
		$this->cdContrato = $registrobanco[self::$nmAtrCdContrato];
		$this->anoContrato = $registrobanco[self::$nmAtrAnoContrato];
        $this->tipo = $registrobanco[self::$nmAtrTipoContrato];
        $this->especie	 = $registrobanco[self::$nmAtrEspecieContrato];
        $this->sqEspecie	 = $registrobanco[self::$nmAtrSqEspecieContrato];
        $this->cdEspecie	 = $registrobanco[self::$nmAtrCdEspecieContrato];
        $this->situacao	 = $registrobanco[self::$nmAtrCdSituacaoContrato];
        $this->modalidade	 = $registrobanco[self::$nmAtrModalidadeContrato];
        $this->cdModalidadeLic	 = $registrobanco[self::$nmAtrCdModalidadeProcessoLicContrato];
		$this->cdPessoaContratada= $registrobanco[self::$nmAtrCdPessoaContratada];
		$this->contratada = $registrobanco[self::$nmAtrContratadaContrato];
		$this->docContratada = $registrobanco[self::$nmAtrDocContratadaContrato];
		if($this->docContratada == null){
			$this->docContratada = $registrobanco[vopessoa::$nmAtrDoc];
		}
		
		$this->gestor = $registrobanco[self::$nmAtrGestorContrato];
        $this->cdGestor = $registrobanco[self::$nmAtrCdGestorContrato];
		$this->nmGestorPessoa = $registrobanco[self::$nmAtrGestorPessoaContrato];
        $this->cdPessoaGestor = $registrobanco[self::$nmAtrCdPessoaGestorContrato];
		$this->objeto = $registrobanco[self::$nmAtrObjetoContrato];
		$this->dtVigenciaInicial = getData($registrobanco[self::$nmAtrDtVigenciaInicialContrato]);
		$this->dtVigenciaFinal = getData($registrobanco[self::$nmAtrDtVigenciaFinalContrato]);
		$this->dtVigenciaInicialSQL = $registrobanco[self::$nmAtrDtVigenciaInicialContrato];
		$this->dtVigenciaFinalSQL = $registrobanco[self::$nmAtrDtVigenciaFinalContrato];
		
		$this->dtExecucaoInicialSQL = $registrobanco[self::$nmAtrDtExecucaoInicialContrato];
		$this->dtExecucaoFinalSQL = $registrobanco[self::$nmAtrDtExecucaoFinalContrato];
		
		$this->dtGarantiaInicialSQL = $registrobanco[self::$nmAtrDtGarantiaInicial];
		$this->dtGarantiaFinalSQL = $registrobanco[self::$nmAtrDtGarantiaFinal];
				
		$this->vlMensal = getMoeda($registrobanco[self::$nmAtrVlMensalContrato]);
		$this->vlGlobal = getMoeda($registrobanco[self::$nmAtrVlGlobalContrato]);
		
		//os campos valores abaixo sao usados para manter a formatacao original
		//isso ocorreu por mudanca do framework, considerando que o contrato foi o primeiro vo a ser criado
		$this->vlMensalSQL = $registrobanco[self::$nmAtrVlMensalContrato];
		$this->vlGlobalSQL = $registrobanco[self::$nmAtrVlGlobalContrato];
		
		$this->procLic = $registrobanco[self::$nmAtrProcessoLicContrato];				
		$this->cdProcLic = $registrobanco[self::$nmAtrCdProcessoLicContrato];
		$this->anoProcLic = $registrobanco[self::$nmAtrAnoProcessoLicContrato];
		$this->dtAssinaturaSQL = $registrobanco[self::$nmAtrDtAssinaturaContrato];
		$this->dtAssinatura = getData($this->dtAssinaturaSQL);
		
        $this->dtPublicacao = getData($registrobanco[self::$nmAtrDtPublicacaoContrato]);
        $this->dtProposta = getData($registrobanco[self::$nmAtrDtProposta]);
        $this->dataPublicacao = $registrobanco[self::$nmAtrDataPublicacaoContrato];
		$this->empenho = $registrobanco[self::$nmAtrNumEmpenhoContrato];		
		$this->numPrazo = $registrobanco[self::$nmAtrNumPrazo];
		$this->idRemessaTCE = $registrobanco[self::$nmAtrIdRemessaTCE];
		$this->fundamentacaoLegal = $registrobanco[self::$nmAtrFundamentacaoLegal];		
		
		$this->tpAutorizacao = $registrobanco[self::$nmAtrTipoAutorizacaoContrato];
		$this->cdAutorizacao = $registrobanco[self::$nmAtrCdAutorizacaoContrato];
		$this->licom = $registrobanco[self::$nmAtrInLicomContrato];
        $this->importacao = $registrobanco[self::$nmAtrInImportacaoContrato];
        $this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
        $this->inPGEModeloPadrao = $registrobanco[self::$nmAtrInPGEModeloPadrao];
		$this->obs = $registrobanco[self::$nmAtrObservacaoContrato];
		$this->linkDoc = $registrobanco[self::$nmAtrLinkDoc];
		$this->linkMinutaDoc = $registrobanco[self::$nmAtrLinkMinutaDoc];
		
		$this->tpContagemPrazo = $registrobanco[self::$nmAtrTpContagemPrazo];
		
        $this->dhInclusao = $registrobanco[self::$nmAtrDhInclusao];
        $this->dhUltAlteracao = $registrobanco[self::$nmAtrDhUltAlteracao];
        $this->cdUsuarioInclusao = $registrobanco[self::$nmAtrCdUsuarioInclusao];
        $this->cdUsuarioUltAlteracao = $registrobanco[self::$nmAtrCdUsuarioUltAlteracao];
        
        $this->nmUsuarioInclusao = $registrobanco[self::$nmAtrNmUsuarioInclusao];
        $this->nmUsuarioUltAlteracao = $registrobanco[self::$nmAtrNmUsuarioUltAlteracao];        
		
	}   
	
	function getDadosFormulario(){
        $this->sq = @$_POST[self::$nmAtrSqContrato];
		$this->cdContrato = @$_POST[self::$nmAtrCdContrato];
		$this->anoContrato = @$_POST[self::$nmAtrAnoContrato];
        $this->tipo = @$_POST[self::$nmAtrTipoContrato];
        if(!isAtributoValido($this->tipo)){
        	$this->tipo = @$_POST[self::$nmAtrTipoContrato . "[]"];
        	/*varDumpAdmin("verificar se vai dar erro");
        	varDumpAdmin($this->tipo);*/
        }
        
        //if(isset($_POST[self::$nmAtrSqEspecieContrato]))
        $this->sqEspecie = @$_POST[self::$nmAtrSqEspecieContrato];
            
		$this->especie = @$_POST[self::$nmAtrEspecieContrato];
        $this->sqEspecie = @$_POST[self::$nmAtrSqEspecieContrato];        
        $this->cdEspecie = @$_POST[self::$nmAtrCdEspecieContrato]; 
        if(!isAtributoValido($this->cdEspecie)){
        	$this->cdEspecie = @$_POST[self::$nmAtrCdEspecieContrato . "[]"];
        }
        
        $this->modalidade = @$_POST[self::$nmAtrModalidadeContrato];
        $this->cdModalidadeLic = @$_POST[self::$nmAtrCdModalidadeProcessoLicContrato];
        
        //garante o sqEspecie == 1 para o contrato MATER
        if($this->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
        	$this->sqEspecie = 1;
        }        
        
        $this->cdPessoaContratada= @$_POST[self::$nmAtrCdPessoaContratada];
        $this->contratada = @$_POST[self::$nmAtrContratadaContrato];
		$this->docContratada = @$_POST[self::$nmAtrDocContratadaContrato];
		if($this->docContratada != null){
			$this->docContratada = str_replace(" ", "", $this->docContratada);
			$this->docContratada = documentoPessoa::getNumeroDocSemMascara($this->docContratada);			
		}
		$this->gestor = @$_POST[self::$nmAtrGestorContrato];
        $this->cdGestor = @$_POST[self::$nmAtrCdGestorContrato];        
        $this->nmGestorPessoa = @$_POST[self::$nmAtrGestorPessoaContrato];
        $this->cdPessoaGestor = @$_POST[self::$nmAtrCdPessoaGestorContrato];		
		$this->objeto = @$_POST[self::$nmAtrObjetoContrato];
		$this->dtVigenciaInicial = @$_POST[self::$nmAtrDtVigenciaInicialContrato];
		$this->dtVigenciaFinal = @$_POST[self::$nmAtrDtVigenciaFinalContrato];
		
		$this->dtExecucaoInicialSQL = @$_POST[self::$nmAtrDtExecucaoInicialContrato];
		$this->dtExecucaoFinalSQL = @$_POST[self::$nmAtrDtExecucaoFinalContrato];
		
		$this->dtGarantiaInicialSQL = @$_POST[self::$nmAtrDtGarantiaInicial];
		$this->dtGarantiaFinalSQL = @$_POST[self::$nmAtrDtGarantiaFinal];
		
		$this->vlMensal = @$_POST[self::$nmAtrVlMensalContrato];
		if(isAtributoValido($this->vlMensal)){
			$this->vlMensalSQL = getVarComoDecimal($this->vlMensal);
		}
		$this->vlGlobal = @$_POST[self::$nmAtrVlGlobalContrato];
		if(isAtributoValido($this->vlGlobal)){
			$this->vlGlobalSQL = getVarComoDecimal($this->vlGlobal);
		}
		
		$this->procLic = @$_POST[self::$nmAtrProcessoLicContrato];
		$this->cdProcLic = @$_POST[self::$nmAtrCdProcessoLicContrato];
		$this->anoProcLic = @$_POST[self::$nmAtrAnoProcessoLicContrato];
		
		$this->dtAssinatura = @$_POST[self::$nmAtrDtAssinaturaContrato];
		$this->dtPublicacao = @$_POST[self::$nmAtrDtPublicacaoContrato];
        $this->dtProposta = @$_POST[self::$nmAtrDtProposta];
		$this->empenho = @$_POST[self::$nmAtrNumEmpenhoContrato][0];		
		$this->numPrazo = @$_POST[self::$nmAtrNumPrazo];
		if(!is_numeric($this->numPrazo)){
		    $this->numPrazo = null;
		}
		$this->idRemessaTCE = @$_POST[self::$nmAtrIdRemessaTCE];
		$this->fundamentacaoLegal = @$_POST[self::$nmAtrFundamentacaoLegal];
		
		$this->tpAutorizacao = @$_POST[self::$nmAtrTipoAutorizacaoContrato];
		$this->cdAutorizacao = @$_POST[self::$nmAtrCdAutorizacaoContrato];
		$this->licom = @$_POST[self::$nmAtrInLicomContrato];
		//se veio da tela nao eh importacao
		$this->importacao = constantes::$CD_NAO;
		$this->inCaracteristicas = @$_POST[self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		
		$this->inPGEModeloPadrao = @$_POST[self::$nmAtrInPGEModeloPadrao];
		$this->obs = @$_POST[self::$nmAtrObservacaoContrato];
		
		/*$this->linkDoc = @$_POST[self::$nmAtrLinkDoc];
		$this->linkMinutaDoc = @$_POST[self::$nmAtrLinkMinutaDoc];*/        
		$this->linkDoc = $this->getFormularioLinkDoc(self::$nmAtrLinkDoc);
		$this->linkMinutaDoc = $this->getFormularioLinkDoc(self::$nmAtrLinkMinutaDoc);
		
		$this->tpContagemPrazo = @$_POST[self::$nmAtrTpContagemPrazo];
		
		// completa com os dados da entidade
        $this->getDadosFormularioEntidade ();        
	}
	
	function getFormularioLinkDoc($nmatr){
		$retorno = @$_POST[$nmatr];
		//se for nulo, verifica se o endereco veio no campo identificado com a chave do contrato
		if(!isAtributoValido($retorno)){
			$nmCampo = $this->getValorChaveLogica();
			$nmCampo .= $nmatr;
			$retorno = @$_POST[$nmCampo];
		}		
		return $retorno;		
	}
	
	function isChaveLogicaValida(){
		$retorno = isAtributoValido($this->tipo)
		&& isAtributoValido($this->anoContrato)
		&& isAtributoValido($this->cdContrato)
		&& isAtributoValido($this->cdEspecie)
		&& isAtributoValido($this->sqEspecie);
		
		return $retorno;
	}
            
    function getValorChavePrimaria(){    	
    	return $this->sq;
    }
    
    function isMesmoContrato($vocontrato){
    	return $this->isIgualChavePrimaria($vocontrato);
    }
    
    /*usada quando ha chave logica na entidade
     * */
    function getValorChaveLogica(){    	
    	return $this->anoContrato . CAMPO_SEPARADOR . $this->cdContrato . CAMPO_SEPARADOR . $this->tipo . CAMPO_SEPARADOR . $this->cdEspecie . CAMPO_SEPARADOR . $this->sqEspecie;
    }
    
    function getValorChaveMater(){
    	return $this->anoContrato . CAMPO_SEPARADOR . $this->cdContrato . CAMPO_SEPARADOR . $this->tipo . CAMPO_SEPARADOR . dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER . CAMPO_SEPARADOR . 1;
    }
    
    function toString(){
		
		$retorno = $this->sq . ",";				
		$retorno.= $this->anoContrato . ",";
		$retorno.= $this->cdContrato. ",";
        $retorno.= $this->tipo. ",";
        $retorno.= $this->cdEspecie. ",";
        $retorno.= $this->sqEspecie. ",";
        
        $retorno.= " formato contrato ";
        $retorno.= formatarCodigoContrato($this->cdContrato, $this->anoContrato, $this->tipo);
		
		return $retorno;		
	}   
		
	//se a chaveHTML for igual a getValorChavePrimaria nao precisa desse metodo
	//pq ja tem no voentidade
	function getValorChaveHTML(){
		 $chave = $this->sq
					. "*"
					. $this->anoContrato
					. "*"
					. $this->cdContrato
					. "*"
					. $this->tipo
					. "*"
					. $this->cdEspecie
					. "*"
					. $this->sqEspecie
					. "*"
					. $this->sqHist
					;
		 	
		return $chave;
	}
	
	/*	  
	 * @ deprecated	  
	 */	
	function getVOExplodeChave(){
		$chave = @$_GET["chave"];
		
		$array = explode("*",$chave);
		$this->sq = $array[0];
		$this->anoContrato = $array[1];		
		$this->cdContrato = $array[2];
		$this->tipo = $array[3];
		$this->cdEspecie = $array[4];
		$this->sqEspecie = $array[5];
		$this->sqHist = $array[6];
	}
	
	function getChavePrimariaVOExplode($array){
		$this->sq = $array[0];
		$this->anoContrato = $array[1];
		$this->cdContrato = $array[2];
		$this->tipo = $array[3];
		
		//os artificos abaixo exitem para garantir que os valores passados pela $array sejam corretos
		$cdEspecie = $array[4];
		if(array_key_exists($cdEspecie, dominioEspeciesContrato::getColecao())){			
			$this->cdEspecie = $array[4];
		}		
		
		$sqEspecie = $array[5];
		if(is_numeric($sqEspecie)){
			$this->sqEspecie = $sqEspecie;
		}
		
		$sqhist = $array[6];
		if(is_numeric($sqhist)){
			$this->sqHist = $sqhist;
		}		
	}	
	
	function isTermoDocAtualizado($link){
		$retorno = !isAtributoValido($this->dhUltAlteracao) || (isDataFimMaiorDataInicio("01/12/2021", getData($this->dhUltAlteracao)) && !(existeStr1NaStr2(":", $link) || existeStr1NaStr2("DIGITALIZADOS", $link))); 
		return $retorno;
	}
	
	function getLinkDocumento(){
		$isdocNovo= $this->isTermoDocAtualizado($this->linkDoc);
		if(!$isdocNovo){
			return static::getEnredeçoDocumento($this->linkDoc);
		}else{
			return $this->linkDoc;
		}
	}
	 
	function getLinkMinutaDocumento(){
		$isdocNovo= $this->isTermoDocAtualizado($this->linkMinutaDoc);
		if(!$isdocNovo){		
			return static::getEnredeçoDocumento($this->linkMinutaDoc);
		}else{
			return $this->linkMinutaDoc;
		}
	}
	
	/**
	 * retorna o caminho para o documento
	 * @param string $link
	 * @return string|mixed
	 */	
	static function getEnredeçoDocumento($link, $isLinkAntigo=false){
		//return $link;
		
		$link = str_ireplace("\\\\", "\\" , $link);
		$link = str_ireplace("//", "/" , $link);
	
		//para o caso de o link do doc vier em endereco relativo ("../")
		$pastaUNCTPrincipalSubs = dominioTpDocumento::$ENDERECO_DRIVE . "\\" . dominioTpDocumento::$ENDERECO_PASTABASE_UNCT;
		$link = str_ireplace("../", $pastaUNCTPrincipalSubs . "\\" , $link);
		$link = str_ireplace("..\\", $pastaUNCTPrincipalSubs . "\\" , $link);
		
		//echoo($link);
	
		$link = str_ireplace("/", "\\" , $link);
		
		//aqui remove a unidade de rede que pode variar de maquina para maquina
		//$link = str_ireplace(dominioTpDocumento::$UNIDADE_REDE_PLANILHA, dominioTpDocumento::$ENDERECO_DRIVE, $link);
		$partes = explode(":", $link);
		if(is_array($partes) && sizeof($partes) > 1){
			//pega o segundo trecho do array a partir dos : que separam o link da unidade mapeada
			$link = $partes[1];
			$link = dominioTpDocumento::$ENDERECO_DRIVE . $link;
		}
		
		//seta a pasta relativa
		$link = str_replace(dominioTpDocumento::$ENDERECO_DRIVE . "\\", "", $link);
		$link = str_replace(dominioTpDocumento::$ENDERECO_PASTABASE_UNCT, "", $link);
			
		//echoo("<br>LINK BASE $link");
		//so substitui pela nova pasta se ja nao tiver sido substituido antes
		if(strrpos($link, dominioTpDocumento::$ENDERECO_NOVA_PASTA_PDF) === false){
			//echo "teste";
			$arraypastaAmodificar = dominioTpDocumento::getEnderecoAntigoPastaTermoDigitalizado();
			foreach ($arraypastaAmodificar as $pasta){
				//sobrescreve se existir
				//echoo("PASTAS<BR>".$link ."<br>". $pasta);
				//if(strrpos($link, $pasta) === true){
				if(existeStr1NaStr2($pasta, $link)){
					$link = str_replace($pasta, dominioTpDocumento::getEnderecoPastaTermoDigitalizado(!$isLinkAntigo), $link);
					break;
				}
			}
		}

		if($isLinkAntigo){
			//$link = dominioTpDocumento::$ENDERECO_DRIVE . "\\". dominioTpDocumento::$ENDERECO_PASTABASE_UNCT . "\\". $link;
			$link = "..\\".$link;
			$link = str_replace("\\", "/" , $link);
		}else{
			//formata para as barras windows
			$link = str_replace("\\", "/" , $link);				
			//tira a primeira barra se existir
			$arrayDoc = explode ( "/", $link, 2);
			$link = $arrayDoc [1];
		}
	
		return $link;
	}
	
	function getEspecieFormatada($isDescricaoSimples=false,$vodemanda = null, $comCaracterGrau=true) {
		$istermonaonumerado = isContratoTermoNaoNumerado($this, $vodemanda);
		//so indica a especie se for termo numerado
		if(!$istermonaonumerado){
			if($this->cdEspecie != null){
				if($this->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER){
					$complemento = "Mater";
				}else{
				    $complemento = $this->sqEspecie;
				    if($comCaracterGrau){
					   $complemento.= "º";
				    }
					$ds = $this->cdEspecie;
					if(!$isDescricaoSimples){
						$ds = dominioEspeciesContrato::getDescricaoStatic($this->cdEspecie);
					}
				}			
				$complemento .= $ds;
			}
		}
			
		return $complemento;
	}
		
	function getCodigoContratoFormatado($chaveCompleta = false, $isDescricaoSimples=false, $html=false, $comCaracteristicas=false, $vodemanda=null) {
		if($chaveCompleta){			
			$strtemp = $this->getEspecieFormatada($isDescricaoSimples, $vodemanda);
			if(isAtributoValido($strtemp)){
				if($html){
					$complemento = getTextoHTMLNegrito($strtemp) . "-";					
					if($comCaracteristicas && isAtributoValido($this->inCaracteristicas) && $this->inCaracteristicas != constantes::$CD_OPCAO_NENHUM){
						$incarac = $this->inCaracteristicas;
						$incarac = dominioCaracteristicasContrato::getDescricaoColecaoChave($incarac, false, null, true, false);
						$incarac = ":" . $incarac;
					}
				}else{				
					$complemento =  $strtemp . "-";			
				}
			}
		}
				
		return $complemento . static::getCodigoContratoFormatadoStatic($this->cdContrato, $this->anoContrato, $this->tipo) . $incarac;
	}
	
	function getSEIRegistro(){
		$retorno = $this->getCodigoContratoFormatado();		
		//$retorno = str_replace("/", "-", $this->getCodigoContratoFormatado());
		/*if($isGerarProcessoSeiRegistro){
			$retorno = $this->getCodigoContratoFormatado();
		}*/
		return $retorno;
	}
	
	static function getCodigoContratoFormatadoStatic($cd, $ano, $tipo) {
		$dominioTipoContrato = new dominioTipoContrato ();
		$complemento = $dominioTipoContrato->getDescricao ( $tipo );
		return formatarCodigoAnoComplemento ( $cd, $ano, $complemento );
	}
	
	/**
	 * retorna atributos necessarios para o consulta de execucao do contrato mod
	 */
	function getRegistroGenerico(){
		$retorno = array();
		
		$retorno[self::$nmAtrSqContrato]=$this->sq;		
		$retorno[self::$nmAtrCdContrato]=$this->cdContrato;
		$retorno[self::$nmAtrAnoContrato]=$this->anoContrato;
		$retorno[self::$nmAtrTipoContrato]=$this->tipo;
		$retorno[self::$nmAtrSqEspecieContrato]=$this->sqEspecie;
		$retorno[self::$nmAtrCdEspecieContrato]=$this->cdEspecie;
		$retorno[self::$nmAtrDtVigenciaInicialContrato]=$this->dtVigenciaInicial;
		$retorno[self::$nmAtrDtVigenciaFinalContrato]=$this->dtVigenciaFinal;
		
		$retorno[self::$nmAtrDtExecucaoInicialContrato]=$this->dtExecucaoInicialSQL;
		$retorno[self::$nmAtrDtExecucaoFinalContrato]=$this->dtExecucaoFinalSQL;
		
		$retorno[self::$nmAtrDtGarantiaInicial]=$this->dtGarantiaInicialSQL;
		$retorno[self::$nmAtrDtGarantiaFinal]=$this->dtGarantiaFinalSQL;
		
		$vlMensal = $this->vlMensalSQL;
		$vlGlobal = $this->vlGlobalSQL;
		
		$retorno[self::$nmAtrVlMensalContrato]=$vlMensal;
		$retorno[self::$nmAtrVlGlobalContrato]=$vlGlobal;
		
		//usado para o caso do contratomod, quando o valor referencia sera igual ao do termo especifico
		$retorno[voContratoModificacao::$nmAtrVlMensalModAtual]=$vlMensal;
		$retorno[voContratoModificacao::$nmAtrVlGlobalModAtual]=$vlGlobal;
		
		$retorno[self::$nmAtrDtAssinaturaContrato]=$this->dtAssinatura;		
		$retorno[self::$nmAtrTpContagemPrazo]=$this->tpContagemPrazo;
					
		$retorno[voContratoModificacao::$nmAtrVlMensalAtualizado]=$vlMensal;
		$retorno[voContratoModificacao::$nmAtrVlGlobalAtualizado]=$vlGlobal;			
		
		
		return $retorno; 
	}
	
	function getVOContratoInfo(){
		return voContratoInfo::getVODeRegistroBanco($this->getRegistroGenerico());
	}
	
	function getMensagemInfoRegistroTelaSucesso() {
	    $retorno = "Contrato : " . $this->getCodigoContratoFormatado();
	    return $retorno;	    
	}
	
	function getMensagemComplementarTelaSucesso($comCaracteristicas=false, $isDescricaoSimples=false, $html=false){
		$retorno = "Contrato : " . $this->getCodigoContratoFormatado(true, $isDescricaoSimples, $html, $comCaracteristicas);		
		return $retorno;
	}
	
	function getChaveHTMLContratoExecucao(){
		$retorno = "" 
		. constantes::$CD_CAMPO_SEPARADOR
		. $this->anoContrato
		. constantes::$CD_CAMPO_SEPARADOR
		. $this->cdContrato
		. constantes::$CD_CAMPO_SEPARADOR
		. $this->tipo;
		/*. constantes::$CD_CAMPO_SEPARADOR
		. "1";*/
		
		return $retorno;
	}
	
	/**
	 * serve para retirar os eventuais zeros nos campos que seriam numeros, mas foram passadas strings com zero a esquerda 
	 */
	function normalizarValoresChave(){
		$this->anoContrato = intval($this->anoContrato);
		$this->cdContrato = intval($this->cdContrato);
		$this->sqEspecie = intval($this->sqEspecie);
	}
	
	static function getVOContratoChave($vocontrato){
		$retorno = new vocontrato();
		$retorno->anoContrato = $vocontrato->anoContrato;
		$retorno->cdContrato =$vocontrato->cdContrato;
		$retorno->tipo = $vocontrato->tipo;
		$retorno->cdEspecie = $vocontrato->cdEspecie;
		$retorno->sqEspecie = $vocontrato->sqEspecie;	
		return $retorno;
	}
	
	static function getVOContratoMater($vocontrato){
		$retorno = clone $vocontrato;
		$retorno->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$retorno->sqEspecie = 1;
	
		return $retorno;
	}
	
	/**
	 * busca o codigo de um contrato em um link/nome de documento econti
	 * @param string $codigo
	 * @param string $isContratoOrdinarioForce
	 * @throws excecaoAtributoInvalido
	 * @return vocontrato
	 */
	static function getVOContratoChaveCodigoGenerico($codigo, $isContratoOrdinarioForce=false){
		/** FORMATOS POSSIVEIS
		 ADESAO? 001.2022.SEFAZ.001
		 CONTRATO ORDINARIO: C-SAFI 017/22
		 CONTRATO EFISCO: 00098/2018-SEFAZ-PE-150101
		 */
		$isContratoOrdinario = $isContratoOrdinarioForce;
		if(!$isContratoOrdinarioForce){
			$isContratoAdesao = existeStr1NaStr2(".", $codigo);
			$isContratoOrdinario = !$isContratoAdesao && existeStr1NaStr2ComSeparador($codigo, getStringDoArrayComSeparador(dominioTipoContrato::getColecaoSimplesApenasDescricao(),CAMPO_SEPARADOR), false);
			$isContratoEfisco = !$isContratoOrdinario && existeStr1NaStr2("-", $codigo);
		}
		
		$retorno = new vocontrato(); 
		if($isContratoAdesao){
			$tipo = dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
			$array = explode(".",$codigo);
			$cd = $array[0];
			$ano = $array[1];
				
		}else if($isContratoOrdinario){
			
			$tipo = dominioTipoContrato::getChaveDeUmaStringPorExtenso($codigo);
			$dstipo = dominioTipoContrato::getDescricao($tipo);
			$numeros = str_replace($dstipo, "", $codigo);
			$numeros = str_replace(" ", "", $numeros);
			$array = explode("/",$numeros);

			$cd = $array[0];
			$ano = $array[1];
			//verifica se tem underline no ano, pra tentar corrigir o ano
			//como por exemplo, a busca de um contrato no link de um documento
			if(!is_numeric($ano)){
				$array = explode("-",$numeros);
				$cd = $array[0];
				$anostring = $array[1];
				
				$array = explode("_",$anostring);
				$ano = $array[0];
				
				if(!is_numeric($ano)){
					throw new excecaoAtributoInvalido("O atributo ANO do contrato é NÃO numérico: CODIGO: '$codigo'. |'$dstipo'|'$cd'. ");
				}
			}
			
			if($ano < 100){
				$ano = $ano + 2000;
			}		
			
		}elseif ($isContratoEfisco){
			;	
		}
		
		$retorno->tipo = $tipo;
		//para retirar os zeros a esquerda				
		$retorno->cdContrato = intval($cd);
		$retorno->anoContrato = $ano;
		
		return $retorno;
	}
	
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$vocontrato = new vocontrato();
			$vocontrato->getVOExplodeChave();
			//varDumpAdmin($vocontrato);
			//$filtro = new filtroManterContrato();
			$filtro->anoContrato = $vocontrato->anoContrato;
			$filtro->cdContrato = $vocontrato->cdContrato;
			$filtro->tipo = $vocontrato->tipo;
			$filtro->cdEspecie = $vocontrato->cdEspecie;
			$filtro->sqEspecie = $vocontrato->sqEspecie;
		}
		//var_dump($vocontrato);
		return $vocontrato->isContratoValido();
	}
	
	/**
	 *
	 * @param vocontrato $voContrato
	 * @param boolean $permiteInCaracteristicasVazio
	 * @param boolean $isTermoSqEspecie99Valido
	 * @return boolean
	 */
	function isContratoValido($permiteInCaracteristicasVazio=true, $isTermoSqEspecie99Valido = true) {
	    $voContrato = $this;
	    // so exibe contrato se tiver
	    //$voContrato = new vocontrato();
	    $istpValido = isAtributoValido($voContrato->tipo) && !is_numeric($voContrato->tipo);
	    $retorno = $voContrato != null && isAtributoValido($voContrato->cdContrato) &&  $istpValido && isAtributoValido($voContrato->anoContrato);
	    if(!$permiteInCaracteristicasVazio){
	        $retorno = $retorno && isAtributoValido($voContrato->inCaracteristicas);
	    }
	    
	    if(!$isTermoSqEspecie99Valido){
	        $retorno = $retorno && intval($voContrato->sqEspecie) != 99;
	    }
	    return $retorno;
	}	
	
	function getIdHiddenContratoChaveHTML($chaveopcional){
		return $chaveopcional . constantes::$CD_CAMPO_SEPARADOR_CHAVES . $this->getValorChaveHTML();		
	}
	
	function getChaveHTMLIdHiddenContrato(){
		return $this->getValorChaveHTML();
	}
	
	function getTextoDadosLinkDetalhar($comValor=true){
	    $conectorTemp = "| ";	    
	    if(isAtributoValido($this->dtAssinaturaSQL)){
	        $retorno .= $conector . "Ass.:" . getData($this->dtAssinaturaSQL);
	        $conector = $conectorTemp;
	    }
	    
	    if(isAtributoValido($this->dtExecucaoInicialSQL)){
	        $retorno .= $conector . "Exec.Inicio:" . getData($this->dtExecucaoInicialSQL);
	        $conector = $conectorTemp;
	    }
	    
	    if(isAtributoValido($this->dtExecucaoFinalSQL)){
	        $retorno .= $conector . "Exec.Fim:" . getData($this->dtExecucaoFinalSQL);
	        $conector = $conectorTemp;
	    }
	    
	    if($comValor && isAtributoValido($this->vlGlobalSQL)){
	        $retorno .= $conector . "Vl.Global: " . getMoeda($this->vlGlobalSQL);
	        $conector = $conectorTemp;
	    }
	    
	    if(isAtributoValido($this->idRemessaTCE)){
	        $retorno .= $conector . "Id.Remessa: " . $this->idRemessaTCE;
	        $conector = $conectorTemp;
	    }
	    
	    return  $retorno;
	}
	
	function getCodigoTermoPadrao($removerBarraArquivo=false){
	   $retorno = $this->getCodigoContratoFormatado(true,true, false, false);
	   if($removerBarraArquivo){
	       $retorno = str_replace("/", "-", $retorno);
	       $retorno = str_replace("\\", "-", $retorno);
	   }
	   return $retorno;
	}
	/**
	 * exibicao padrao HTML do codigo contrato
	 * @return string
	 */
	function getCodigoTextoHTML($dimensaoquadrada = 15){
	    static $imprimiu = false;
	    $nmvartermocontratojs = "varcolecaotermocontratojs";
	    $varJSOnclicklink = getJSColecaoComoVariavel(vocontrato::getAtributosChaveLogica(), $nmvartermocontratojs);
	    if(!$imprimiu){
	        echo getTagHtmlJavaScript($varJSOnclicklink);
	        $imprimiu = true;
	    }	    
	    
	    $caminhoFuncoes = getCaminhoServidorFuncoes();
	    
	    $contratocodigo = $this->getCodigoContratoFormatado(true,true, false, false);
	    $chavecontrato = $this->getValorChaveHTML();
	    $arraylinkcontrato = array($caminhoFuncoes . "contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato
	            , "lupa.png"
	            , null
	            , "Detalhar"
	            , null
	            , true);
	    $arraylinkcontrato[8] = array($dimensaoquadrada+1,$dimensaoquadrada+1);
	    $arraylinkcontrato[10] = false;
	    //$linkdetalhar = getLinkPesquisa ( "../contrato/detalharContrato.php?funcao=" . constantes::$CD_FUNCAO_DETALHAR . "&chave=" . $chavecontrato);
	    $linkdetalhar = getImagemLinkArray ($arraylinkcontrato);
	    	    
	    $textoDetalhar = $this->getTextoDadosLinkDetalhar();
	    if(isAtributoValido($textoDetalhar)){
	        $textoDetalhar = " ($textoDetalhar)";
	    }	    
	    
	    $contrato =
	    getHTMLSpan($contratocodigo, "onClick=\"copiarFiltroTermoContrato('$chavecontrato',$nmvartermocontratojs);\"", "destaque-borda-arredondada_brancofixo_bold", null,"Clique para filtrar$textoDetalhar") .
	    "<br>" . getLinkMovimentacoesContrato($this, true, true, "", $dimensaoquadrada) .$linkdetalhar;
	    
	     return $contrato;
	}
	
	/**
	 * FUNCAO QUE DETERMINAR A CONFIGURACAO DOS ATRIBUTOS DO VO
	 * @return stdClassAtributoEntidade[] Lista de atributos
	 */
	static function getHashAtributos(){
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrSqContrato, "tipo", true, array(dominioTpDadosSQL::$CD_TP_DADO_STRING));
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrCdContrato , "cdContrato", true, array(dominioTpDadosSQL::$CD_TP_DADO_NUMERO));
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrSqContrato, "anoContrato", true, array(dominioTpDadosSQL::$CD_TP_DADO_NUMERO));
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrSqContrato, "sqEspecie", true, array(dominioTpDadosSQL::$CD_TP_DADO_NUMERO));
	    $hashAtributos[] = new stdClassAtributoEntidade(static::$nmAtrSqContrato, "cdEspecie", true, array(dominioTpDadosSQL::$CD_TP_DADO_STRING));
	    
	    return $hashAtributos;
	}
	
	/**
	 * 
	 * @param array $registrobanco
	 * @return vocontrato
	 */
	static function getVOContratoConsolidacaoTermoATUAL($registrobanco){
	    $vocontrato = static::getVOContratoConsolidacao($registrobanco);
	    $vocontrato->cdEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
	    $vocontrato->sqEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
	    $vocontrato->inCaracteristicas = $registrobanco[filtroConsultarContratoConsolidacao::$NmColInCaracteristicasConsolidado];
	    
	    $vocontrato->dtVigenciaFinalSQL = $registrobanco[vocontrato::$nmAtrDtVigenciaFinalContrato];
	    $vocontrato->dtVigenciaInicialSQL = $registrobanco[filtroConsultarContratoConsolidacao::$NmColDtInicioVigenciaAtual];	    
	    $vocontrato->dtVigenciaFinal = getData($vocontrato->dtVigenciaFinalSQL);
	    $vocontrato->dtVigenciaInicial = getData($vocontrato->dtVigenciaInicialSQL);	    
	    
	    return $vocontrato;
	}
	
	static function getVOContratoConsolidacao($registrobanco){
	    $vocontrato = new vocontrato();
	    $vocontrato->getDadosBanco($registrobanco);
	    $vocontrato->cdEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColCdEspecieContratoAtual];
	    $vocontrato->sqEspecie = $registrobanco[filtroConsultarContratoConsolidacao::$NmColSqEspecieContratoAtual];
	    $vocontrato->dtVigenciaFinalSQL = $registrobanco[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia];
	    $vocontrato->dtVigenciaInicialSQL = $registrobanco[filtroConsultarContratoConsolidacao::$NmColDtInicioVigencia];
	    $vocontrato->dtVigenciaFinal = getData($vocontrato->dtVigenciaFinalSQL);
	    $vocontrato->dtVigenciaInicial = getData($vocontrato->dtVigenciaInicialSQL);
	    
	    return $vocontrato;
	}
	
	
}

?>