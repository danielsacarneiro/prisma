<?php
use MongoDB\BSON\Decimal128;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat\Wizard\Number;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\NumberFormat;

include_once (caminho_lib . "voentidade.php");
include_once (caminho_funcoes . "documento/dominioFalhaUpload.php");
include_once ("dbContratoEventoItem.php");
include_once ("voContratoEvento.php");

class voContratoEventoItem extends voentidade {
		
	static $idCampoVlAlteradoContrato = "idCampoVlAlteradoContrato";
	static $idCampoVlAtualContrato = "idCampoVlAtualContrato";
	static $idCampoVlAtualLoteContrato = "idCampoVlAtualLoteContrato";
	static $idCampoVlMATERAtualizadoContrato = "idCampoVlMATERAtualizadoContrato";
	
	static $idCampoPercContrato = "idCampoPercContrato";
	static $idCampoPercAcrescimoContrato = "idCampoPercAcrescimoContrato";
	static $idCampoPercSupressaoContrato = "idCampoPercSupressaoContrato";
	static $idCampoPercAcrescimoLegal = "idCampoPercAcrescimoLegal";
	
	static $idVlItemHidden = "vl";
	static $idQTDItemHidden = "qtd";
	static $idVlUnitItemHidden = "vu";
	static $idFatorItemHidden = "fa";
	static $idPercentualItemHidden = "perc";
	static $idPercentualAcresItemHidden = "perc_acres";
	static $idPercentualSupresItemHidden = "perc_supres";	
	
	static $idVlItemAlteradoHidden = "idvlItemAlterado";
	static $idVlItemAcrescidoOpcional = "idVlItemAcrescidoOpcional";
	static $idQTDItemAcrescidoOpcional = "idQTDItemAcrescidoOpcional";
	static $idQTDItemAlteradoHidden = "idQTDItemAlterado";
	static $idVlItemMaterAtualizadoHidden = "idVlItemMaterAtualizadoHidden";
	static $idQTDItemMaterAtualizadoHidden = "idQTDItemMaterAtualizadoHidden";
	
	static $ID_REQ_VlReferenciaMater = "ID_REQ_VlReferenciaMater";
	static $ID_REQ_VlReferenciaAtual = "ID_REQ_VlReferenciaAtual";
	
	static $NM_PLANILHA_MODELO_ITENS = "modelo.planilha.itens.xlsx";
	
	static $ID_REQ_VlModificacao= "ID_REQ_VlModificacao";
	static $ID_REQ_VlPercentualAlteracao = "ID_REQ_VlPercentualAlteracao";
	static $ID_REQ_QTDModificacao= "ID_REQ_QTDModificacao";
	static $ID_REQ_VOCONTRATOEVENTO_SESSAO = "ID_REQ_VOCONTRATOEVENTO_SESSAO";
	static $ID_REQ_FILE_IMPORTACAO_ITEM = "ID_REQ_FILE_IMPORTACAO_ITEM";
	static $ID_REQ_CHAVES_IMPORTAR_ITENS_EVENTO = "ID_REQ_CHAVESIMPORTAR_ITENS_EVENTO";
	static $ID_REQ_ValoresItemBanco = "ID_REQ_ValoresItemBanco";
	static $NmDivDadosContratoEvento = "NmDivDadosContratoEvento";
	static $NmDivDadosContratoEventoItem = "NmDivDadosContratoEventoItem";
	
	static $nmAtrSqLote = "ctevent_sqlote";
	static $nmAtrCdItem = "ctevent_cditem";
	static $nmAtrQtd = "ctitem_qtd";
	static $nmAtrVlUnitario = "ctitem_vlunitario";
	static $nmAtrFator = "ctitem_fator";
	static $nmAtrVlItem =  "ctitem_vlItem";
	
	var $cdItem;
	var $sqLote;
	var $qtd;
	var $vlUnitario;
	var $fator;
	var $vlItem;
	
	var $vocontratoevento;
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )	
	function __construct($arrayChave = null, $isabrirconexao=true) {
	    parent::__construct2 ($arrayChave, $isabrirconexao);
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
	
		//$this->vocontrato = new vocontrato();
	}
	public static function getTituloJSP() {
		return "CONTRATO x ITEM";
	}
	public static function getNmTabela() {
		return "contratoev_item";
	}
	public static function getNmClassProcesso() {
		return "dbContratoEventoItem";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrSqLote . "=" . $this->sqLote;
	
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
	
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );		
		$query .= $this->vocontratoevento->getValoresWhereSQLChaveComOutraTabela($isHistorico, $nmTabela);
		$query .= " AND " . $nmTabela . "." . static::$nmAtrCdItem . "=" . $this->cdItem;
		
		/*$query = $nmTabela . "." . vocontrato::$nmAtrAnoContrato . "=" . $this->vocontrato->anoContrato;
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdContrato . "=" . $this->vocontrato->cdContrato;
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . "=" . getVarComoString($this->vocontrato->tipo);
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($this->vocontrato->cdEspecie);
		$query .= " AND " . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . "=" . getVarComoNumero($this->vocontrato->sqEspecie);
		$query .= " AND " . $nmTabela . "." . voContratoEvento::$nmAtrTp . "=" . $this->vocontratoevento->tp;*/
	
		return $query;
	}
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				self::$nmAtrQtd,
				self::$nmAtrVlUnitario,
				self::$nmAtrFator,
				self::$nmAtrVlItem,
		);
		$retorno = array_merge($array1, $array2);
		
		return $retorno;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				static::$nmAtrSqLote,
				static::$nmAtrCdItem,
				voContratoEvento::$nmAtrSq,
				voContratoEvento::$nmAtrTp,
				vocontrato::$nmAtrAnoContrato,
				vocontrato::$nmAtrCdContrato,
				vocontrato::$nmAtrTipoContrato,
				vocontrato::$nmAtrCdEspecieContrato,
				vocontrato::$nmAtrSqEspecieContrato,
		);

		return $retorno;
	}
	
	function getValorHTMLItemLote(){
		return getTextoHTMLNegrito($this->cdItem) . " Lote(". complementarZerosAEsquerda($this->sqLote) . ")";
	}
	
	function getValorChaveItemIsolado($separador=null){
		if(!isAtributoValido($separador)){
			$separador = constantes::$CD_CAMPO_SEPARADOR;			
		}
		return $this->cdItem . $separador. $this->sqLote;
	}
	
	static function getColecaoNomeAtributosChaveItemIsolado(){
		return array("cdItem", "sqLote");
	}
	
	function getDadosRegistroBanco($registrobanco) {
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->getDadosBanco($registrobanco);

		$this->sqLote = $registrobanco[self::$nmAtrSqLote];
		$this->cdItem = $registrobanco[self::$nmAtrCdItem];
		$this->qtd = $registrobanco[self::$nmAtrQtd];
		$this->vlUnitario = $registrobanco[self::$nmAtrVlUnitario];
		$this->fator = $registrobanco[self::$nmAtrFator];
		$this->vlItem = $registrobanco[self::$nmAtrVlItem];
	}
	
	function getDadosFormulario() {
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->getDadosFormulario();

		$this->sqLote = @$_POST[self::$nmAtrSqLote];
		
		$cdItem = @$_POST[self::$nmAtrCdItem];
		$cdItem = removerNaoNumericos($cdItem);
		//$cdItem = str_replace("-", "", $cdItem);		
		$this->cdItem = $cdItem;
		$this->qtd = @$_POST[self::$nmAtrQtd];
		$this->vlUnitario = @$_POST[self::$nmAtrVlUnitario];
		$this->fator = @$_POST[self::$nmAtrFator];
		$this->vlItem = @$_POST[self::$nmAtrVlItem];		

		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($completo = true) {		
	    $retorno .= "Item:" . $this->cdItem;
	    $retorno .= " (".$this->sqLote.")";
		$retorno .= " | Contrato:" . $this->vocontratoevento->toString($completo);
		
		return $retorno;
	}

	function getValorChavePrimaria($comTiposExplicitos=false){		
		return $this->sqLote
		. CAMPO_SEPARADOR
		. $this->cdItem
		. CAMPO_SEPARADOR
		. $this->vocontratoevento->getValorChavePrimaria()
		;
	}

	function getValorChavePrimariaTermo(){
		return $this->vocontratoevento->getValorChavePrimariaTermo();
	}
	
	function getChavePrimariaVOExplode($array){
		$this->sqLote = removerNaoNumericos($array[0]);
		$this->cdItem = removerNaoNumericos($array[1]);
		$this->vocontratoevento = new voContratoEvento();
		$this->vocontratoevento->vocontrato = new vocontrato();
		$this->vocontratoevento->sq = $array[2];
		$this->vocontratoevento->tp = $array[3];
		$this->vocontratoevento->vocontrato->anoContrato = $array[4];
		$this->vocontratoevento->vocontrato->cdContrato = $array[5];
		$this->vocontratoevento->vocontrato->tipo = $array[6];
		$this->vocontratoevento->vocontrato->cdEspecie = $array[7];
		$this->vocontratoevento->vocontrato->sqEspecie = $array[8];
		$this->vlUnitario = $array[9];
		$this->vocontratoevento->dtReferencia = $array[10];
	}

	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP(). ":" . $this->toString(true);
		return $retorno;
	}
	
	/**
	 * para uso da funcao listar quando a pagina de consulta eh chamada 
	 * @param filtroManterContratoEventoItem $filtro
	 * @return boolean
	 */
	function getArrayAtributosFiltroListar($filtro, $incluirVONaSessao=false){
		$vocontratoev = new voContratoEvento();		
		$vocontrato = new vocontrato();
		//pega primeiro se passou por parametro		
		$vocontrato->getVOExplodeChave();
		$vocontratoev->vocontrato = $vocontrato;
		
		//varDumpAdmin($vocontrato);
		if(!isContratoValido($vocontrato)){
		    //varDumpAdmin(1);
		    //tenta pegar como itemcontrato
		    $vocontratoevitem = new voContratoEventoItem();
		    $vocontratoevitem->getVOExplodeChave();
		    $vocontratoev = $vocontratoevitem->vocontratoevento;
		    $vocontrato = $vocontratoev->vocontrato;
		    if(!isContratoValido($vocontrato)){
		        //varDumpAdmin(2);
		        //tenta pegar se tiver na sessao
		        $vocontratoev = getObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO);
		        if($vocontratoev != null){
		            $vocontrato = $vocontratoev->vocontrato;
		        }
		    }
		}		
		
		if($vocontratoev != null && $incluirVONaSessao){
		    //varDumpAdmin(3);
			//echoo("colocou veoeventonasessao $incluirVONaSessao");
			putObjetoSessao(voContratoEventoItem::$ID_REQ_VOCONTRATOEVENTO_SESSAO, $vocontratoev);
		}
				
		$vocontratoeventonew = new voContratoEvento();
		$vocontratoeventonew->vocontrato = $vocontrato;
		$filtro->voContratoEvento =  $vocontratoeventonew;
		
		//varDumpAdmin($vocontrato);
		$retorno = isContratoValido($vocontrato);		
		return $retorno;
	}
	
	function normalizarValoresHTML($casasDecimais=2){
		$casasTabela = 4;
		$this->qtd = getMoeda($this->qtd,$casasDecimais);
		$this->vlUnitario = getMoeda($this->vlUnitario, $casasTabela);
		$this->fator =  getMoeda($this->fator,$casasDecimais);
		$this->vlItem  = getMoeda($this->vlItem,$casasTabela);
	}
	
	/**
	 * funcao que pega a quantidade correta e calcula o valor atualizado do item
	 * @param string $voitem
	 * @param string $vlunitarioATUAL
	 * @return number
	 */
	function setVlItemAtualizado($vlunitarioATUAL=null, $fatorAtual=null, $percentual=null){
		if($vlunitarioATUAL == null && $percentual == null){
			throw new excecaoAtributoObrigatorio("Indique pelo menos o valor unitário atual do item ou o percentual a ser aplicado.");
		}
		
		if($fatorAtual != null){
			$this->fator = $fatorAtual;			 
		}
		
		$fator = $this->fator;
		//$voitem = new voContratoEventoItem();
		$vlitem = $this->vlItem;
		$vlunititem = $this->vlUnitario;
		
		//considerando que o qtd nao é um valor exato, nem suficientemente aproximado, vamos encontra-lo
		/*$qtd = $vlitem/$vlunititem/$fator;
		$retorno = $qtd*$vlunitarioATUAL*$fator;*/
		
		if($percentual == null){
			$percentual = $this->getPercentualAtualizacao($vlunitarioATUAL);
		}
		
		//aplicando ao valor do item o mesmo indice reajustado ao valor unitario
		$retorno = $vlitem*$percentual;
		
		$this->vlItem = $retorno;
	}
	
	function atualizarItemPercentual($percentual){
	    if($percentual == null){
	        throw new excecaoAtributoObrigatorio("Indique o percentual a ser aplicado.");
	    }	    	    
	    
	    //varDumpAdmin($percentual); 
	    //transforma em fraco
	    $percentual = floatval(getVarComoDecimal($percentual))/100;
	    $percentual = round($percentual,6);
	   
	    //varDumpAdmin($percentual);
	    
	    
	    $fator = $this->fator;
	    $qtd = $this->qtd;
	    $vlitem = $this->vlItem;
	    $vlunititem = $this->vlUnitario;
	    
	    $fatorajuste = 1+$percentual;
	    $vlunititem = round($vlunititem*$fatorajuste,4);
	    //varDumpAdmin("$vlunititem e $fatorajuste");
	    $vlitem = round($vlitem*$fatorajuste,4);
	    	    
	    $this->vlItem = $vlitem;
	    $this->vlUnitario = $vlunititem;
	}
	
	
	function getPercentualAtualizacao($vlunitarioATUAL){
		$vlunititem = $this->vlUnitario;
		return $vlunitarioATUAL/$vlunititem;
	}
	
	function getQTDRelativaPercentual(){
		//varDumpAdmin($this->fator);
	    if(isZero($this->qtd)){
	        return 0;
	    }
		$retorno = 0;
		$denom = $this->fator * $this->vlUnitario;
		if($denom != 0){
			$retorno = $this->vlItem/$denom;
		}
		return $retorno ;
	}
	
	function getVlRelativo($qtd){		
		$retorno = $this->fator * $this->vlUnitario*$qtd;
		return $retorno ;
	}
	
	/**
	 * 
	 * @param string $vlunitario
	 * @param string $qtd
	 * @param string $fator
	 * @return number
	 */
	function getVlItemOpcional($vlunitario=null, $qtd=null, $fator=null){
		if(!isAtributoValido($vlunitario)){
			$vlunitario = $this->vlUnitario;			
		}
		if(!isAtributoValido($qtd)){
			$qtd = $this->qtd;
		}
		if(!isAtributoValido($fator)){
			$fator = $this->fator;
		}
		
		$retorno = $vlunitario*$qtd*$fator;
		return $retorno;
	}	
	
	/**
	 * identifica os ids usados na tela de acrescimo
	 * TODOS OS CAMPOS ABAIXO DEVEM ESTAR RENDERIZADOS NA TELA DE ACRESCIMO
	 * ATENCAO: nao alterar a ordem, posto que esta sincronizada com o js (setValorPercentual) do calculo
	 * @return string
	 */
	static function getArrayIdsRequisicaoAcrescimoSupres(){
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoVlAtualContrato;
		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idVlItemHidden;
		$pArrayIdRequisicao[] = voContratoEventoItem::$idVlItemAlteradoHidden;
		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idQTDItemHidden;
		$pArrayIdRequisicao[] = voContratoEventoItem::$idQTDItemAlteradoHidden;		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idVlItemMaterAtualizadoHidden ;
		$pArrayIdRequisicao[] = voContratoEventoItem::$idQTDItemMaterAtualizadoHidden;
		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idPercentualItemHidden; //campoPercMatematico
		$pArrayIdRequisicao[] = voContratoEventoItem::$idPercentualSupresItemHidden; //campoPercSupressao
		$pArrayIdRequisicao[] = voContratoEventoItem::$idPercentualAcresItemHidden ; //campoPercAcrescimo

		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoPercContrato; //campoPercMatematicoContrato
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoPercSupressaoContrato; //campoPercSupressaoContrato
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoPercAcrescimoContrato; //campoPercAcrescimoContrato
		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoPercAcrescimoLegal;
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoVlAlteradoContrato;		
		$pArrayIdRequisicao[] = voContratoEventoItem::$idCampoVlMATERAtualizadoContrato;
		$pArrayIdRequisicao[] = voContratoInfo::$IDREQInLote;
				
		return $pArrayIdRequisicao;
	}
	
	/**
	 * define a relacao entre as colunas da base e os atributos do VO
	 */
	static function getColecaoColunasEAtributos(){
		//var $dtAssinatura;
		//var $dtAssinaturaSQL;
		$retorno[self::$nmAtrSqLote] = array("sqLote", "Sq.Lote", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
		$retorno[self::$nmAtrCdItem] = array("cdItem", "Cd.Item/Efisco", dominioTpDadosSQL::$CD_TP_DADO_NUMERO);
		return $retorno;
	}
	
	
}
