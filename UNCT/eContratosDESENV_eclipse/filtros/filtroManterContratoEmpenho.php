<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterContratoEmpenho extends filtroManter {

	public $nmFiltro = "filtroManterContratoEmpenho";
	
	public static $NmColNumEmpenhos = "NmColNumEmpenhos";
	public static $NmColVlEmpenhos = "NmColVlEmpenhos";
	
	public static $ID_REQ_DtInicial = "ID_REQ_DtInicial";
	public static $ID_REQ_DtFinal = "ID_REQ_DtFinal";
			
	var $vocontratoempenho;
	var $dtinicial;
	var $dtfinal;
	
	function getFiltroFormulario() {
		//$this->voContratoItem = new voContratoItem();
		$this->vocontratoempenho = new voContratoEmpenho();
		$this->vocontratoempenho->getDadosFormulario();
		
		$this->dtinicial = @$_POST[self::$ID_REQ_DtInicial];
		$this->dtfinal = @$_POST[self::$ID_REQ_DtFinal];
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		
		/*$nmTabela = voContratoModificacao::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );*/
		
		$nmTabela = voContratoEmpenho::getNmTabela($this->isHistorico());
		
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
		
		$vocontratoempenho = $this->vocontratoempenho;
		$vocontrato = $vocontratoempenho->vocontrato;
		//varDumpAdmin($vocontrato);
						
		if ($vocontrato->anoContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . " = " . $vocontrato->anoContrato;
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->cdContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdContrato . " = " . $vocontrato->cdContrato;
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->tipo != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . " = " . getVarComoString ( $vocontrato->tipo );
				
			$conector = "\n AND ";
		}
		
		if ($vocontrato->cdEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . " = " . getVarComoString ( $vocontrato->cdEspecie );
		
			$conector = "\n AND ";
		}
		
		if ($vocontrato->sqEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . " = " . getVarComoNumero($vocontrato->sqEspecie);
		
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtinicial)) {
		    $filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrData . " >= " . getVarComoData($this->dtinicial);
		    $conector = "\n AND ";
		}
		
		if (isAtributoValido($this->dtfinal)) {
		    $filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrData . " <= " . getVarComoData($this->dtfinal);
		    $conector = "\n AND ";
		}
		
		if (isAtributoValido($vocontratoempenho->ano)) {		
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrAno . " = " . getVarComoNumero($vocontratoempenho->ano);		
			$conector = "\n AND ";
		}
		if (isAtributoValido($vocontratoempenho->cd)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrCd . " = " . getVarComoNumero($vocontratoempenho->cd);
			$conector = "\n AND ";
		}
		if (isAtributoValido($vocontratoempenho->cdUG)) {
		    $atributo = "$nmTabela." . voContratoEmpenho::$nmAtrCdUG;
			//$filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrCdUG . " = " . getVarComoNumero($vocontratoempenho->cdUG);
			$filtro = $filtro . $conector . static::getSQLFiltroAtributoOuArray($vocontratoempenho->cdUG, $atributo);
			$conector = "\n AND ";
		}
		if (isAtributoValido($vocontratoempenho->numDocSEI)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrNumDocSEI . " = " . getVarComoNumero($vocontratoempenho->numDocSEI);
			$conector = "\n AND ";
		}
		
		if (isAtributoValido($vocontratoempenho->tipo)) {
			$filtro = $filtro . $conector . $nmTabela . "." . voContratoEmpenho::$nmAtrTipo . " = " . getVarComoString($vocontratoempenho->tipo);
			$conector = "\n AND ";
		}
		
		// finaliza o filtro		
		//o voprincipal vai nulo para que os atributos de ordenacao nao sejam substituidos pela tabela do voprincipal
		//ja que a tabela dessa consulta especifica eh um UNION e nao pertence a um voprincipal
		//MARRETA
		$filtro = parent::getFiltroSQLCompleto($filtro, null, $comAtributoOrdenacao);
		
		return $filtro;
	}
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				vocontrato::$nmAtrAnoContrato => "Ano.Contrato",
				voContratoEmpenho::$nmAtrAno => "Ano.Empenho",
				voContratoEmpenho::$nmAtrData => "Dt.Empenho",
		);
		return $varAtributos;
	}
	
	/**
	 * chamado no filtromanter
	 * retorna os atributos que serao totalizados
	 * se um dos itens do array retornado TAMBEM for um array
	 * quer dizer que ele eh composto pelo atributo e seu alias
	 */
	static function getAtributosValoresTotalizados(){
	    return array(voContratoEmpenho::$nmAtrValor);
	}	
	
}

?>