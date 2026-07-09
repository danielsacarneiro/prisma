<?php
//importa o contratoeventoitem porque a maioria das coisas sao dele
include_once ("voContratoEventoItem.php");
include_once ("dbContratoConsumoItem.php");
include_once (caminho_filtros ."filtroManterContratoConsumoItem.php");
include_once (caminho_funcoes ."contrato_item_consumo/dominioCaracteristicasContratoConsumo.php");
include_once (caminho_funcoes . "solic_compra/dominioUGSolicCompra.php");

class voContratoConsumoItem extends voentidade {

	static $ID_REQ_VOCONTRATOCONSUMO_SESSAO = "ID_REQ_VOCONTRATOCONSUMO_SESSAO";
	static $ID_REQ_InAplicarGlosa = "ID_REQ_InAplicarGlosa";
	static $ID_REQ_InAtualizarValor = "ID_REQ_InAtualizarValor";
	
	static $nmAtrTpDoc = "ctcons_tpdoc";
	static $nmAtrNumDoc = "ctcons_numdoc";
	static $nmAtrIdDocSEI = "ctcons_iddoc_sei";
	
	static $nmAtrDtReferencia = "ctcons_dtreferencia";
	static $nmAtrQtd = "ctcons_qtd";
	static $nmAtrVlConsumo = "ctcons_vlConsumo";
	static $nmAtrSq = "ctcons_sq";
	static $nmAtrCdPessoaFiscal = "ctcons_cd_pefiscal";
	static $nmAtrCdItemNivel2 = "ctcons_cditemnivel2";	
	
	static $nmAtrVlPercGlosa = "ctcons_vlpercglosa";	
	static $nmAtrInArea = "ctcons_inarea";
	static $nmAtrObs = "ctcons_obs";
	static $nmAtrInAutorizacaoSaldoGestao = "ctcons_insaldoautorizado";
	static $nmAtrInCaracteristicas = "ctcons_incaracteristicas";

	var $dtReferencia;
	var $sq;
	var $qtd;	
	var $vlConsumo;
	var $vlPercGlosa;
	var $idDocSEI;
	var $numDoc;
	var $tpDoc;
	var $cdPessoaFiscal;
	var $cdItemNivel2;
	var $inArea;	
	var $obs;
	var $inAutorizacaoSaldo;
	var $inCaracteristicas;
		
	var $vocontratoeventoitem;
	var $isPermiteSaldoNegativo = false; 

	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct1 ($arrayChave);
		//apenas tera historico quando reajuste retroativo for incluido
		$this->temTabHistorico = false;

		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrCdUsuarioInclusao,
		);

		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhUltAlteracao
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);

		$this->vocontratoeventoitem = new voContratoEventoItem();
		//$this->setNmPaginaARetornarConsulta("indexSaldo.php");
	}
	public static function getTituloJSP() {
		return "CONTRATO x CONSUMO";
	}
	public static function getNmTabela() {
		return "contrato_item_consumo";
	}
	public static function getNmClassProcesso() {
		return "dbContratoConsumoItem";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrSq . "=" . $this->sq;

		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;

			return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query .= $this->vocontratoeventoitem->getValoresWhereSQLChaveComOutraTabela($isHistorico, $nmTabela);

		return $query;
	}
	static function getAtributosChavePrimaria() {
		$retorno = voContratoEventoItem::getAtributosChavePrimaria();
		//adiciona no comeco do array
		array_unshift($retorno, static::$nmAtrSq);
	
		return $retorno;
	}
	
	static function getAtributosChaveLogicaPorTpDoc() {
		$retorno = voContratoEventoItem::getAtributosChavePrimaria();
		//adiciona no comeco do array
		//array_unshift($retorno, static::$nmAtrSq);
		$retorno[] = voContratoConsumoItem::$nmAtrNumDoc;
		$retorno[] = voContratoConsumoItem::$nmAtrCdItemNivel2;
		
		return $retorno;
	}
	
	static function getAtributosFilho() {		
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				self::$nmAtrInArea,
				self::$nmAtrDtReferencia,
				self::$nmAtrIdDocSEI,
				self::$nmAtrNumDoc,
				self::$nmAtrTpDoc,
				self::$nmAtrCdPessoaFiscal,
				self::$nmAtrCdItemNivel2,
				self::$nmAtrInAutorizacaoSaldoGestao,
				self::$nmAtrInCaracteristicas,
				self::$nmAtrObs,
				
				self::$nmAtrQtd,
				self::$nmAtrVlConsumo,				
				self::$nmAtrVlPercGlosa,
		);
		$retorno = array_merge($array1, $array2);
	
		return $retorno;
	}
	
	function isChaveLogicaValida(){
		//varDumpAdmin($this);
		$vocontrato = $this->vocontratoeventoitem->vocontratoevento->vocontrato;
		$retorno = $vocontrato->isChaveLogicaValida()
		&& isAtributoValido($this->sq)
		&& isAtributoValido($this->vocontratoeventoitem->cdItem)
		&& isAtributoValido($this->vocontratoeventoitem->sqLote)
		&& isAtributoValido($this->vocontratoeventoitem->vocontratoevento->sq)
		&& isAtributoValido($this->vocontratoeventoitem->vocontratoevento->tp)
		;
	
		return $retorno;
	}
	
	function getValorHTMLItemLote(){
		return $this->vocontratoeventoitem->getValorHTMLItemLote();
	}

	function getValorChaveItemIsolado($separador=null){
		return $this->vocontratoeventoitem->getValorChaveItemIsolado($separador);
	}

	static function getColecaoNomeAtributosChaveItemIsolado(){
		return $this->vocontratoeventoitem->getColecaoNomeAtributosChaveItemIsolado();
	}

	function getDadosRegistroBanco($registrobanco) {
		$this->vocontratoeventoitem->getDadosRegistroBanco($registrobanco);

		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->qtd = $registrobanco[self::$nmAtrQtd];
		$this->vlConsumo = $registrobanco[self::$nmAtrVlConsumo];
		$this->dtReferencia = $registrobanco[self::$nmAtrDtReferencia];
		$this->numDoc = $registrobanco[self::$nmAtrNumDoc];
		$this->idDocSEI = $registrobanco[self::$nmAtrIdDocSEI];
		$this->tpDoc = $registrobanco[self::$nmAtrTpDoc];
		$this->cdPessoaFiscal = $registrobanco[self::$nmAtrCdPessoaFiscal];
		$this->cdItemNivel2 = $registrobanco[self::$nmAtrCdItemNivel2];
		
		$this->inArea = $registrobanco[self::$nmAtrInArea];
		$this->obs = $registrobanco[self::$nmAtrObs];
		$this->inAutorizacaoSaldo = $registrobanco[self::$nmAtrInAutorizacaoSaldoGestao];
		$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
		$this->vlPercGlosa = $registrobanco[self::$nmAtrVlPercGlosa];		
	}

	function getDadosFormulario() {
		$this->vocontratoeventoitem->getDadosFormulario() ;
		//inicia o valor do lote quando nao informado
		if(!isAtributoValido($this->vocontratoeventoitem->sqLote)){
			$this->vocontratoeventoitem->sqLote = 1;
		}
		
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->qtd = @$_POST[voContratoConsumoItem::$nmAtrQtd];
		$this->vlConsumo = @$_POST[voContratoConsumoItem::$nmAtrVlConsumo];
		
		$this->dtReferencia = @$_POST[self::$nmAtrDtReferencia];
		$this->numDoc = @$_POST[self::$nmAtrNumDoc];
		$this->idDocSEI = @$_POST[self::$nmAtrIdDocSEI];
		$this->tpDoc = @$_POST[self::$nmAtrTpDoc];
		$this->cdPessoaFiscal = @$_POST[self::$nmAtrCdPessoaFiscal];
		$this->cdItemNivel2 = @$_POST[self::$nmAtrCdItemNivel2];
		
		$this->inArea = @$_POST[self::$nmAtrInArea];
		$this->obs = @$_POST[self::$nmAtrObs];
		$this->inAutorizacaoSaldo = @$_POST[self::$nmAtrInAutorizacaoSaldoGestao];
		
		$this->inCaracteristicas = $_POST[self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		
		$this->vlPercGlosa = @$_POST[self::$nmAtrVlPercGlosa];
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {
		$retorno .= "Num.Doc:" . $this->numDoc;
		$retorno .= "|Tp.Doc:" . $this->tpDoc;
		$retorno .= "|Sq.Consumo:" . $this->sq;
		$retorno .= " | ". $this->vocontratoeventoitem->toString($completo);

		return $retorno;
	}

	function getValorChavePrimaria(){
		return $this->sq 
		. CAMPO_SEPARADOR
		. $this->vocontratoeventoitem->getValorChavePrimaria();
		;
	}

	function getValorChavePrimariaTermo(){
		return $this->vocontratoeventoitem->getValorChavePrimariaTermo();
	}

	function getChavePrimariaVOExplode($array){
		//varDumpAdmin($array);
		$this->sq = removerNaoNumericos($array[0]);
		//$this->vocontratoeventoitem = new voContratoEventoItem();
		array_shift($array);
		$this->vocontratoeventoitem->getChavePrimariaVOExplode($array);
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString(true);
		return $retorno;
	}

	/**
	 * para uso da funcao listar quando a pagina de consulta eh chamada
	 * @param string $filtro
	 * @return boolean
	 */
	function getArrayAtributosFiltroListar($filtro, $incluirVONaSessao=false, $isconsultasaldo=false){
		$voconsumo = new voContratoConsumoItem();
		$voitem = new voContratoEventoItem();
		$vocontrato = new vocontrato();
		//pega primeiro se passou por parametro
		$voitem->getVOExplodeChave();
		$voitem->vocontratoevento->sq = null;
		$voconsumo->vocontratoeventoitem = $voitem; 
		$vocontrato = $voitem->vocontratoevento->vocontrato;
		//varDumpAdmin($voconsumo);
		
		/*if(!isContratoValido($vocontrato)){
			//tenta pegar se tiver na sessao
			$vocontratoev = getObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO);
			if($vocontratoev != null){
				$vocontrato = $vocontratoev->vocontrato;
			}
		}*/

		if($voconsumo != null && $incluirVONaSessao){
			//echoo("colocou veoeventonasessao $incluirVONaSessao");
			putObjetoSessao($voconsumo::$ID_REQ_VOCONTRATOCONSUMO_SESSAO, $voconsumo);
		}

		/*
		//$filtro = new filtroManterContratoConsumoItem();
		$filtro->voContratoEvento =  $voitem->vocontratoevento;
		$filtro->voContratoEvento->vocontrato = $vocontrato;
		//$filtro->voContratoEvento->vocontrato = $vocontrato;
		$filtro->cdItem = $voconsumo->vocontratoeventoitem->cdItem;		
		$filtro->sqLote = $voconsumo->vocontratoeventoitem->sqLote;
		$filtro->tpDocConsumo = $voconsumo->tpDoc;
		
		$retorno = $filtro->cdItem != null;*/
		if(!$isconsultasaldo){
			$filtro->voContratoEvento =  $voitem->vocontratoevento;
			$filtro->voContratoEvento->vocontrato = $vocontrato;
			//$filtro->voContratoEvento->vocontrato = $vocontrato;
			$filtro->cdItem = $voconsumo->vocontratoeventoitem->cdItem;
			$filtro->sqLote = $voconsumo->vocontratoeventoitem->sqLote;
			$filtro->tpDocConsumo = $voconsumo->tpDoc;
			
			$retorno = $filtro->cdItem != null;
		}else{
			//$filtro = new filtroManterContratoConsumoItem();
			$retorno = isContratoValido($filtro->voContratoEvento->vocontrato);				
		}

		$isPaginaChamadaConsulta = existeStringNoNomeDaPagina("Saldo"); 
		return $retorno && !$isPaginaChamadaConsulta;
	}

	function normalizarValoresHTML(){
		$this->qtd = getMoeda($this->qtd);
		$this->vlConsumo = getMoeda($this->vlConsumo, 4);
		$this->vlPercGlosa = getMoeda($this->vlPercGlosa, 4);
		$this->vocontratoeventoitem->normalizarValoresHTML();
	}
}

class dominioTpDocConsumo extends dominio {
	static $CD_DOC_OS = "OS";
	static $CD_DOC_FATURA = "FA";
	static $CD_DOC_NAO_FATURADO = "NF";
	static $CD_DOC_COMPROMETIDO= "CP";

	static $DS_DOC_OS = "Ordem.Servico";
	static $DS_DOC_FATURA = "Fatura";
	static $DS_DOC_NAO_FATURADO = "OS.Não.Faturada";
	static $DS_DOC_COMPROMETIDO = "Comprometido";
	// ...............................................................
	// Construtor
	function __construct() {
		$this->colecao = self::getColecao();
	}
	static function getColecao() {
		$retorno = array (
				self::$CD_DOC_OS => self::$DS_DOC_OS,
				self::$CD_DOC_FATURA => self::$DS_DOC_FATURA,
				self::$CD_DOC_NAO_FATURADO => self::$DS_DOC_NAO_FATURADO,
		        self::$CD_DOC_COMPROMETIDO => self::$DS_DOC_COMPROMETIDO,
		);

		return $retorno;
	}
	
	static function getColecaoComposicaoSaldoFinanceiro() {
	    $retorno = array (
	            self::$CD_DOC_FATURA,
	            self::$CD_DOC_NAO_FATURADO,
	    );	    
	    return $retorno;
	}
	

}
	class dominioProjetosCentralIT extends dominio {
		static $CD_Almoxarifado =1;
		static $CD_Chatbot =2;
		static $CD_Compras =3;
		static $CD_Contratos=4;
		static $CD_Diarias=5;
		static $CD_GerencFinanceiro=6;
		static $CD_ManutPredial=7;
		static $CD_MercadoriasApreend=8;
		static $CD_Pagamentos=9;
		static $CD_Portal=10;
		static $CD_ProjetosArq=11;
		static $CD_SuprimentoIndv=12;
		static $CD_Sustentacao=13;
		static $CD_Portal_Contribuinte =14;
		static $CD_Chatbot_Sustent =15;
		static $CD_Capacitacao =16;
				
		static $DS_Almoxarifado= "Almoxarifado";
		static $DS_Chatbot= "Chatbot";
		static $DS_Compras= "Planej.Contratação";
		static $DS_Contratos= "Contratos";
		static $DS_Diarias= "Diárias.Passagens";
		static $DS_GerencFinanceiro= "Gerenc.Financeiro";
		static $DS_ManutPredial= "Manut.Predial";
		static $DS_MercadoriasApreend= "Mercadorias.Apreend";
		static $DS_Pagamentos= "Pagamentos";
		static $DS_Portal= "Central.Serv.Internos";
		static $DS_ProjetosArq= "Servicos.Arq";
		static $DS_SuprimentoIndv= "Suprimento.Indv";
		static $DS_Sustentacao= "Sustentação";
		static $DS_Portal_Contribuinte ="Portal.Contribuinte";
		static $DS_Chatbot_Sustent ="Sustentação.Chatbot";
		static $DS_Capacitacao ="Capacitação";
		
		static $CD_ITEM_SUST_SERVICOS_ITEM21 = 5220475;
		static $CD_ITEM_SUST_PORTAL_ITEM20 = 5220467;
		static $CD_ITEM_CAPACITACAO_ITEM31 = 5220572;
				
		// ...............................................................
		// Construtor
		function __construct() {
			$this->colecao = self::getColecao();
		}
		static function getColecao() {
			$retorno = array (					
					static::$CD_Almoxarifado => static::$DS_Almoxarifado,  
					static::$CD_Chatbot => static::$DS_Chatbot,
					static::$CD_Compras => static::$DS_Compras,
					static::$CD_Contratos => static::$DS_Contratos,
					static::$CD_Diarias => static::$DS_Diarias,
					static::$CD_GerencFinanceiro => static::$DS_GerencFinanceiro,
					static::$CD_ManutPredial => static::$DS_ManutPredial,
					static::$CD_MercadoriasApreend => static::$DS_MercadoriasApreend,
					static::$CD_Pagamentos => static::$DS_Pagamentos,
					static::$CD_Portal => static::$DS_Portal,
					static::$CD_Portal_Contribuinte => static::$DS_Portal_Contribuinte,
					static::$CD_ProjetosArq => static::$DS_ProjetosArq,
					static::$CD_SuprimentoIndv => static::$DS_SuprimentoIndv,
					static::$CD_Sustentacao => static::$DS_Sustentacao,
					static::$CD_Chatbot_Sustent => static::$DS_Chatbot_Sustent,
			        static::$CD_Capacitacao => static::$DS_Capacitacao,
			);
	
			return $retorno;
		}
		
		static function getColecaoAreaComum() {
			$retorno = array (
					static::$CD_Sustentacao,
			);			
			return $retorno;			
		}
		
		static function getColecaoSustentacao() {
			$retorno = array (
					static::$CD_Chatbot_Sustent,
					static::$CD_Sustentacao,
			);				
			//$retorno = array_merge($retorno, static::getColecaoAreaComum());		
			return $retorno;
		}
		
		static function getColecaoAreaFIM() {
			$retorno = array (					
					static::$CD_Chatbot,
					static::$CD_Portal_Contribuinte,
					static::$CD_Chatbot_Sustent,
			);
			
			$retorno = array_merge($retorno, static::getColecaoAreaComum());
		
			return $retorno;
		}		
		
		/**
		 * valores informados pela Central It
		 * deve ser constantemente atualizado
		 * @return number[]
		 */
		static function getColecaoValoresRestantesAFaturar() {
			$retorno = array (
					static::$CD_Compras => 2288,
					static::$CD_Diarias => 6728,
					static::$CD_ManutPredial => 2288,
					static::$CD_MercadoriasApreend => 156356,
					static::$CD_Portal_Contribuinte => 649868,
					static::$CD_ProjetosArq => 4440,					
					static::$CD_SuprimentoIndv => 69184,
					static::$CD_Sustentacao . '*' . STATIC::$CD_ITEM_SUST_SERVICOS_ITEM21 => 445480,
					static::$CD_Sustentacao . '*' . STATIC::$CD_ITEM_SUST_PORTAL_ITEM20 => 82880,
			);
		
			return $retorno;
		}
		
		/**
		 * SERVE PARA QUANTIFICAR OS ITEMS POR AREA
		 * @return number[]
		 */
		static function getColecaoQTDPorItemDFA() {
			$retorno = array (
					static::$CD_ITEM_SUST_SERVICOS_ITEM21 => 11780,
					static::$CD_ITEM_CAPACITACAO_ITEM31 => 64,
					static::$CD_ITEM_SUST_PORTAL_ITEM20 => 0,
			);
		
			return $retorno;
		}
		
	}

	class dominioAreaSEFAZ extends dominio {	
		static $IN_AREA_MEIO = "1";
		static $IN_AREA_FIM = "2";
	
		static $DS_AREA_MEIO = "SCI";
		static $DS_AREA_FIM = "DFA";
		// ...............................................................
		// Construtor
		function __construct() {
			$this->colecao = self::getColecao();
		}
		static function getColecao() {
			$retorno = array (
					self::$IN_AREA_MEIO => self::$DS_AREA_MEIO,
					self::$IN_AREA_FIM => self::$DS_AREA_FIM,
			);
	
			return $retorno;
		}
		
		/**
		 * serve para buscar o saldo usado por outra area
		 * @param string $area
		 * @return string
		 */
		static function getAreaOutra($area) {
			$retorno = self::$IN_AREA_FIM;
			if($area == self::$IN_AREA_FIM){
				$retorno = self::$IN_AREA_MEIO;
			}		
			return $retorno;
		}
		
	}
	
	class dominioItemEfiscoCentralIT extends dominio {		
		// ...............................................................
		// Construtor
		function __construct() {
			$this->colecao = self::getColecao();
		}
		static function getColecao() {
			$retorno = array (
					5220386 => array(17, "Serviço de Desenvolvimento Low-Code e Implantação de Aplicações e Sistemas de Informação na(s) solução(ões) tecnológica(s)"),
					5220394 => array(18, "Serviço de Operação Assistida para Aplicações e Sistemas de Informação, desenvolvidos em Tecnologia Low-Code, na(s) solução(ões) tecnológica(s)"),
					5220459 => array(19, "Serviço de manutenção e suporte técnico de 2º nível para Aplicações e Sistemas de Informação, desenvolvidos em Tecnologia Low-Code, na(s) solução(ões) tecnológica(s)"),
					5220467 => array(20, "Serviço de Construção, Implantação e manutenção de Interfaces Digitais do tipo Portais Web e integração de interfaces, na(s) solução(ões) tecnológica(s)"),
					5220475 => array(21, "Serviço de Transformação, Design, Desenvolvimento, Implantação e Manutenção de Processos e Serviços Públicos digitais, com o uso da(s) solução(ões) tecnológica(s)"),
					5220483 => array(22, "Serviço de Capacitação Técnica Especializada em Análise e Gestão de  Processos e de Transformação Digital, Perfil Analista de Transformação Digital  na(s) solução(ões) tecnológica(s)"),
					5220491 => array(23, "Serviço de Capacitação Técnica Especializada em Tecnologia de Gerenciamento de Processos e Gestão de Documentos, Perfil Desenvolvedor Automação de Processos na(s) solução(ões) tecnológica(s)"),
					5220513 => array(25, "Serviço de Capacitação Técnica Especializada em Tecnologia de Gerenciamento de Processos e Gestão de Documentos, Perfil Administrador/ Gestor Técnico na(s) solução(ões) tecnológica(s)"),
					5220521 => array(26, "Serviço de Capacitação Técnica Especializada em Tecnologia LOW-CODE para Desenvolvimento de Aplicações, Perfil Desenvolvedor Low-Code na(s) solução(ões) tecnológica(s)"),
					5220530 => array(27, "Serviço de Capacitação Técnica Especializada em Tecnologia LOW-CODE para Desenvolvimento de Aplicações, Perfil Administrador/ Gestor Técnico na(s) solução(ões) tecnológica(s)"),
					5220548 => array(28, "Serviço de Capacitação Técnica Especializada em Tecnologia FRONT-END para Construção de Interfaces Digitais, Perfil Desenvolvedor Front-End na(s) solução(ões) tecnológica(s)"),
					5220556 => array(29, "Serviço de Capacitação Técnica Especializada em Tecnologia FRONT-END para Construção de Interfaces Digitais, Perfil Gestor de Conteúdo e Operador de Interfaces Digitais e Portais Web na(s) solução(ões) tecnológica(s)"),
					5220564 => array(30, "Serviço de Capacitação Técnica Especializada em Tecnologia FRONT-END para Construção de Interfaces Digitais, Perfil Administrador/ Gestor Técnico na(s) solução(ões) tecnológica(s)"),
					5220572 => array(31, "Serviço de Capacitação Técnica Especializada para Utilização do Produto Desenvolvido na Solução Tecnológica, Perfil Usuário de Negócio"),					
			);
	
			return $retorno;
		}
		
		static function getCdItemARP($item) {
			return static::getDescricao($item)[0];
		}
		static function getDsItemARP($item) {
			return static::getDescricao($item)[1];
		}
		
	}