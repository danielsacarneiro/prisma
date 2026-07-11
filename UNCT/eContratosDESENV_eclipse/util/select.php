<?php
include_once (caminho_util . "multiplosConstrutores.php");
include_once (caminho_util . "dominio.class.php");

// .................................................................................................................
// Classe select
// cria um combo select html
class select extends multiplosConstrutores {
	static $TAM_PADRAO = 30;
	static $TAM_MEDIO = 45;
	static $TAM_MAIOR = 60;
	
	var $colecao;
	// ...............................................................
	// Construtor
	// recebe uma colecao Cd x Descricao
	function __construct0() {
		self::__construct1 ( array () );
	}
	function __construct1($colecao) {
		$this->colecao = $colecao;
		reset ( $this->colecao );
	}
	function __construct3($recordSet, $nmColCD, $nmColDS) {
		$colecao = array();
		
		if(!isColecaoVazia($recordSet)){
			for ($i=0; $i<count($recordSet);$i++){			
				$cd = $recordSet[$i][$nmColCD];
				$ds = $recordSet[$i][$nmColDS];			
				$colecao[$cd]=$ds;
			}
		}

		self::__construct1($colecao);	
	}
	
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
	function getHtml($idSelect, $nmSelect, $opcaoSelecionada) {
		return $this->getHtmlOpcao ( $idSelect, $nmSelect, $opcaoSelecionada, true );
	}
	function getHtmlComObrigatorio($idSelect, $nmSelect, $opcaoSelecionada, $isTrazerValuenoOption, $isCampoObrigatorio) {
		$html = "";
		if ($isCampoObrigatorio)
			$html = " required";
		
		return $this->getHtmlCombo ( $idSelect, $nmSelect, $opcaoSelecionada, true, "camponaoobrigatorio", $isTrazerValuenoOption, $html );
	}
	function getHtmlOpcao($idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione) {
		return $this->getHtmlOpcaoClass ( $idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, "camponaoobrigatorio" );
	}
	function getHtmlOpcaoClass($idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, $class) {
		return $this->getHtmlSelect ( $idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, $class, false );
	}
	function getHtmlSelect($idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, $class, $isTrazerValuenoOption) {
		return $this->getHtmlCombo ( $idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, $class, $isTrazerValuenoOption, "" );
	}
	
	function getHtmlCombo($idSelect, $nmSelect, $opcaoSelecionada, $comOpcaoSelecione, $class, $isTrazerValuenoOption=false, 
			$TagEJavaScript="", $comOpcaoTem=null) {
		$array = array(
			$idSelect,
			$nmSelect,
			$opcaoSelecionada,				
			$comOpcaoSelecione,
			null,
			$class,				
			$isTrazerValuenoOption,
			$TagEJavaScript,			
		);
		
		$array[13] = $comOpcaoTem; 
		$retorno = $this->getHtmlComboArray($array);
	
		return $retorno;
	}
	
	function getHtmlComboArray($array){
		$idSelect = $array[0];
		$nmSelect  = $array[1];
		$opcaoSelecionada  = $array[2];
		$comOpcaoSelecione  = $array[3];
		$comOpcaoNenhum = $array[4];
		$class = $array[5];
		$isTrazerValuenoOption = $array[6];
		$TagEJavaScript = $array[7];
		$tamMaximoDescricao = $array[8];
		$comCampoHiddenACompararBanco = $array[9];
		$inMultiplo = $array[10];
		$temCheckExceto = $array[11];		
		$cdOpcaoSelecionadCheckExceto = $array[12];
		$comOpcaoTem = getAtributoComoBooleano($array[13]);
		$colecaoOpcoesDesabilitadas = $array[14];		
		$colecaoOpcoesLegendas = $array[15];		
		
		$comCampoHiddenACompararBanco = $comCampoHiddenACompararBanco == null?false:$comCampoHiddenACompararBanco;
		
		$html = "";
		if(!isAtributoValido($class)){
			$class = constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO;
		}
		if(constantes::isClassCampoObrigatorio($class)){
			$required = constantes::$IN_TAGHTML_CAMPO_OBRIGATORIO; 
		}
				
		if($inMultiplo == constantes::$CD_SIM){
			$multiplo = "multiple";
		}elseif(is_string($inMultiplo)){
		    $multiplo = $inMultiplo;
		}
		$ismultiple = existeStr1NaStr2PHP("multiple", $multiplo);
		if($ismultiple && !is_array($opcaoSelecionada)){
		    $opcaoSelecionada = explode("*", $opcaoSelecionada);
		}
		
		$html = "<select id='$idSelect' name='$nmSelect' class='$class' $TagEJavaScript $required $multiplo>\n";
		
		// inclui opcao vazio
		if ($comOpcaoSelecione) {
			$html .= $this->getOpcao ( "", constantes::$DS_OPCAO_SELECIONE, null );
			// $html .= $this->getOpcao(constantes::$CD_OPCAO_VAZIO, "-- Selecione --", null);
		}
		if ($comOpcaoNenhum) {
			$html .= $this->getOpcao ( constantes::$CD_OPCAO_NENHUM, "* ".constantes::$DS_OPCAO_NENHUM . " *", $opcaoSelecionada );
			// $html .= $this->getOpcao(constantes::$CD_OPCAO_VAZIO, "-- Selecione --", null);
		}
		if ($comOpcaoTem) {
			$html .= $this->getOpcao ( constantes::$CD_OPCAO_TEM, "* ".constantes::$DS_OPCAO_TEM . " *", $opcaoSelecionada );
			// $html .= $this->getOpcao(constantes::$CD_OPCAO_VAZIO, "-- Selecione --", null);
		}
		
		// var_dump( $this->colecao);
		// echo $idSelect .":". $opcaoSelecionada;
		
		$totalResultado = count ( $this->colecao );
		$chaves = array_keys ( $this->colecao );
		
		$temOpcaoDesabilitada = is_array($colecaoOpcoesDesabilitadas) && !isColecaoVazia($colecaoOpcoesDesabilitadas);
		for($i = 0; $i < $totalResultado; $i ++) {
			$cd = $chaves [$i];
			$ds = $this->colecao [$cd];
			
			if($tamMaximoDescricao != null){
				//varDumpAdmin("$tamMaximoDescricao");
				$ds = truncarStringHTML($ds, $tamMaximoDescricao, true,false);
			}
			
			$isDesabilitado = $temOpcaoDesabilitada && in_array($cd, $colecaoOpcoesDesabilitadas);
			$js = "";
			if($isDesabilitado){
			    $js = "disabled";
			}
			
			if($colecaoOpcoesLegendas != null){
			    $legenda = $colecaoOpcoesLegendas[$cd];
			}
			
			$html .= $this->getOpcaoValue ( $cd, $ds, $opcaoSelecionada, $isTrazerValuenoOption, $js, $legenda);
		}
		
		$html .= "</select>";
		
		if($comCampoHiddenACompararBanco){
			$html .= getInputHiddenACompararBanco($idSelect, $nmSelect, $opcaoSelecionada);
		}
				
		if($temCheckExceto){			
			$idCheckExceto = select::getIDCheckExceto($idSelect);
			$isCheckExcetoSelecionado = $cdOpcaoSelecionadCheckExceto == $idCheckExceto;
			//varDumpAdmin($cdOpcaoSelecionadCheckExceto . " " . $idCheckExceto);
			$html .= getTextoHTMLDestacado("Excp.", "red", false).getCheckBoxBoolean($idCheckExceto, $idCheckExceto, $idCheckExceto, $isCheckExcetoSelecionado);
		}
		
		return $html;
	}
	static function getIDCheckExceto($idCombo){
		return $idCombo . "_ckExceto";		
	}
	function getOpcao($cd, $ds, $opcaoSelecionada) {
		return $this->getOpcaoValue ( $cd, $ds, $opcaoSelecionada, false );
	}
	function getOpcaoValue($cd, $ds, $opcaoSelecionada, $isTrazerValuenoOption, $jsopcional=null, $legenda=null) {
		$selected = "";
		if ($cd!="" && $this->selected ( $cd, $opcaoSelecionada)){
			$selected = "selected";			
			//echo "selecionado:".$cd;
		}		
		$descricao = $ds;
		if ($isTrazerValuenoOption){
			$descricao = $this->getDescricaoComValueNoOption($cd, $ds);
			//$descricao = $cd . " - " . $ds;
		}		
		
		if(isAtributoValido($legenda)){
		    $legenda = "title='$legenda' ";
		}
		return "<option ". $legenda . "value='" . $cd . "' " . $selected . " $jsopcional>" . $descricao . "</option>\n";
	}
	function selected($cd, $opcaoSelecionada) {
		if (! is_array ( $opcaoSelecionada )) {
			return $cd == $opcaoSelecionada;
		} else {
			return in_array ( $cd, $opcaoSelecionada );
		}
	}
	function getRecordSetComoColecaoSelect($nmColunaCd, $nmColunaDs, $recordSet, $tam=null) {
		return $this->getRecordSetComoColecaoSelectArray(array($nmColunaCd, $nmColunaDs, $recordSet, $tam));
	}
	
	function getRecordSetComoColecaoSelectArray($array) {
		$nmColunaCd=$array[0];
		$nmColunaDs=$array[1];
		$recordSet=$array[2];
		$tam=$array[3];
		$funcaoAuxiliarParaDescricaoCd =$array[4];
		
		$totalResultado = 0;
		if(!isColecaoVazia($recordSet)){
			$totalResultado = count ( $recordSet );			
		}
		
		// var_dump($recordSet);
		// echo "qtd" . $totalResultado;
		$retorno = array ();
		if ($recordSet != "") {
			for($i = 0; $i < $totalResultado; $i ++) {
				$cd = $recordSet [$i] [$nmColunaCd] . "";
				$ds = $recordSet [$i] [$nmColunaDs];
				if(isAtributoValido($funcaoAuxiliarParaDescricaoCd)){					
					$ds = $funcaoAuxiliarParaDescricaoCd($cd);					
				}
				
				if(isAtributoValido($tam)){
					$ds = truncarStringHTML($ds, $tam, true, false);
				}
				//varDumpAdmin("cd $cd | ds $ds");
				$retorno [$cd] = $ds;
				// $atual = array($cd => $ds);
				// $retorno = array_merge($retorno, $atual);
			}
			// var_dump($retorno);
		}
		$this->colecao = $retorno;
		// reset($this->colecao);
	}
	function getHtmlComboMultiplo($pNmSelectOrigem, $pNmSelectDestino, $pColecaoSelecionada, $classDestino, $size, $javaScript, $descricao=null) {
		
		$colecaoOrigem = $this->colecao;
		if (! isColecaoVazia ( $pColecaoSelecionada )) {
			$colecaoOrigem = dominio::getColecaoComElementosARemover ( $pColecaoSelecionada, $this->colecao );
		}
		
		$colecaoDestino = dominio::getColecaoApenasComElementos ( $pColecaoSelecionada, $this->colecao );
		
		$comboOrigem = new select ( $colecaoOrigem );
		$comboDestino = new select ( $colecaoDestino );
		
		$html .= $this->getJQueryComboMultiplo($pNmSelectOrigem, $pNmSelectDestino);
		$html .= "<TABLE cellpadding='0' cellspacing='0'>";
		$html .= "<TBODY>";
		$html .= "<TR>";
		$html .= "<TD class='campoformulario'>";
		$html .= $comboOrigem->getHtmlCombo ( $pNmSelectOrigem, $pNmSelectOrigem, "", false, "camponaoobrigatorio", false, " size=$size multiple " );
		$html .= "</TD>";
		$html .= "<TD class='campoformulario'>$descricao";
		$html .= "	<input id='pAdd' type='button' value='>' ><br>";
		$html .= "	<input id='pAddAll' type='button' value='>>' > <br>";
		$html .= "	<input id='pRemove' type='button' value='<' ><br>";
		$html .= "	<input id='pRemoveAll' type='button' value='<<' >";
		$html .= "</TD>";
		$html .= "<TD class='campoformulario'>";
		$html .= $comboDestino->getHtmlCombo ( $pNmSelectDestino, $pNmSelectDestino . "[]", $pColecaoSelecionada, false, "$classDestino", false, " size=$size multiple $javaScript " );
		$html .= "</TD>";
		$html .= "</TR>";
		$html .= "</TBODY>";
		$html .= "</TABLE>";
		
		return $html;
	}
	function getJQueryComboMultiplo($ID_REQ_CDSETOR_ORIGEM, $ID_REQ_CDSETOR_DESTINO) {
		
		$html .= "<SCRIPT language='JavaScript' type='text/javascript' src='".caminho_js."jquery.js'></SCRIPT>";
		$html .= "<SCRIPT language='JavaScript' type='text/javascript'>";
		// jquery
		$html .= "$( document ).ready(function() {";
		
		$html .= "$('#pAdd').on('click', function() {";
		$html .= "var p = $('#$ID_REQ_CDSETOR_ORIGEM option:selected');";
		$html .= "p.clone().appendTo('#$ID_REQ_CDSETOR_DESTINO');";
		$html .= "p.remove();";
		
		$html .= "$('#$ID_REQ_CDSETOR_DESTINO option').prop('selected', true);";
		
		$html .= "});";
		
		$html .= "$('#pAddAll').on('click', function() {";
		$html .= "var p = $('#$ID_REQ_CDSETOR_ORIGEM option');";
		$html .= "p.clone().appendTo('#$ID_REQ_CDSETOR_DESTINO');";
		$html .= "p.remove();";
		
		$html .= "$('#$ID_REQ_CDSETOR_DESTINO option').prop('selected', true);";
		$html .= "});";
		
		$html .= "$('#pRemove').on('click', function() {";
		$html .= "var p = $('#$ID_REQ_CDSETOR_DESTINO option:selected');";
		$html .= "p.clone().appendTo('#$ID_REQ_CDSETOR_ORIGEM');";
		$html .= "p.remove();";
		
		$html .= "$('#$ID_REQ_CDSETOR_DESTINO option').prop('selected', true);";
		$html .= "});";
		
		$html .= "$('#pRemoveAll').on('click', function() {";
		$html .= "var p = $('#$ID_REQ_CDSETOR_DESTINO option');";
		$html .= "p.clone().appendTo('#$ID_REQ_CDSETOR_ORIGEM');";
		$html .= "p.remove();";
		
		$html .= "$('#$ID_REQ_CDSETOR_DESTINO option').prop('selected', true);";
		$html .= "});";
		
		$html .= "});";
		
		$html .= "</SCRIPT>";
		
		return $html;
	}
	
	static function getDescricaoComValueNoOption($cd, $ds){		
			return ($cd . " - " . $ds);
	}
	
	function getHTMLDetalhamento($id, $nm, $chave){
		return getDetalhamentoHTML($id, $nm, $this->colecao[$chave]);
	}
}
?>