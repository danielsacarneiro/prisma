<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");

class filtroManterContratoItem extends filtroManter {

	public $nmFiltro = "filtroManterContratoItem";
			
	STATIC $nmColValorItem = "nmColValorItem";
	var $voContratoItem;
	var $vocontrato;
	
	function getFiltroFormulario() {
		//$this->voContratoItem = new voContratoItem();
		$this->vocontrato = new vocontrato();
		$this->vocontrato->cdContrato = @$_POST [vocontrato::$nmAtrCdContrato];
		$this->vocontrato->anoContrato = @$_POST [vocontrato::$nmAtrAnoContrato];
		$this->vocontrato->tipo = @$_POST [vocontrato::$nmAtrTipoContrato];
		$this->vocontrato->cdEspecie = @$_POST [vocontrato::$nmAtrCdEspecieContrato];
		$this->vocontrato->sqEspecie = @$_POST [vocontrato::$nmAtrSqEspecieContrato];
		
		//$this->voContratoItem->vocontrato = $this->vocontrato;
		
		/*if ($this->cdOrdenacao == null) {
			$this->cdOrdenacao = constantes::$CD_ORDEM_DECRESCENTE;
			$this->cdAtrOrdenacao = voContratoModificacao::$nmAtrDtModificacao;
		}*/		
	}
	
	function getFiltroConsultaSQL($comAtributoOrdenacao = null) {
		$filtro = "";
		$conector = "";
		
		/*$nmTabela = voContratoModificacao::getNmTabelaStatic ( $this->isHistorico () );
		$nmTabelaContrato = vocontrato::getNmTabelaStatic ( false );
		$nmTabelaPessoaContrato = vopessoa::getNmTabelaStatic ( false );*/
		
		//$nmTabela = voContratoItem::getNmTabela($this->isHistorico());
		
		// seta os filtros obrigatorios
		if ($this->isSetaValorDefault ()) {
			// anoDefault foi definido como constante na index.php
			// echo "setou o ano defaul";
			;
		}
						
		if ($this->vocontrato->anoContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrAnoContrato . " = " . $this->vocontrato->anoContrato;
				
			$conector = "\n AND ";
		}
		
		if ($this->vocontrato->cdContrato != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdContrato . " = " . $this->vocontrato->cdContrato;
				
			$conector = "\n AND ";
		}
		
		if ($this->vocontrato->tipo != null) {
				
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrTipoContrato . " = " . getVarComoString ( $this->vocontrato->tipo );
				
			$conector = "\n AND ";
		}
		
		if ($this->vocontrato->cdEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrCdEspecieContrato . " = " . getVarComoString ( $this->vocontrato->cdEspecie );
		
			$conector = "\n AND ";
		}
		
		if ($this->vocontrato->sqEspecie != null) {
		
			$filtro = $filtro . $conector . $nmTabela . "." . vocontrato::$nmAtrSqEspecieContrato . " = " . getVarComoNumero($this->vocontrato->sqEspecie);
		
			$conector = "\n AND ";
		}
		
		// finaliza o filtro		
		//o voprincipal vai nulo para que os atributos de ordenacao nao sejam substituidos pela tabela do voprincipal
		//ja que a tabela dessa consulta especifica eh um UNION e nao pertence a um voprincipal
		//MARRETA
		$filtro = parent::getFiltroSQLCompleto($filtro, null, $comAtributoOrdenacao);
		
		return $filtro;
	}
	/*function getAtributoOrdenacaoAnteriorDefault() {
		$nmTabela = voContratoModificacao::getNmTabelaStatic ( $this->isHistorico );
		$retorno = $nmTabela . "." . voContratoModificacao::$nmAtrDhUltAlteracao . " " . $this->cdOrdenacao;
		return $retorno;
	}*/

	static function getAtributoValorItem($alias = null){
		//$str = "(".voContratoItem::$nmAtrVlUnitario."*".voContratoItem::$nmAtrQtd."*".voContratoItem::$nmAtrFator .")";
		if(isAtributoValido($alias)){
			$str.= " AS $alias ";
		}		
		return $str;
	}
	
	function getAtributosOrdenacao() {
		$varAtributos = array (
				voContratoModificacao::$nmAtrAnoContrato => "Ano",
				voContratoModificacao::$nmAtrDhUltAlteracao => "Dh.Ult.Alteracao",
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
		return array(static::$nmColValorItem);
	}
	
	
	/**
	 * chamado no filtromanter
	 * @return string[]
	 */
	static function getAtributosValoresTotalizadosFormula(){
		return array(array(static::getAtributoValorItem(), static::$nmColValorItem));
	}
	
	
}

?>