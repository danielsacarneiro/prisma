<?php
include_once (caminho_lib . "voentidade.php");
//include_once ("dbProcLicitatorio.php");
include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_funcoes . "solic_compra/dominioTipoSolicCompra.php");
include_once (caminho_funcoes . "solic_compra/dominioSituacaoSolicCompra.php");
include_once (caminho_funcoes . "solic_compra/dominioUGSolicCompra.php");
include_once (caminho_funcoes . "solic_compra/biblioteca_htmlSolicCompra.php");

class voSolicCompra extends voentidade {
	
	static $nmColCdPEIntegrado = "nmColCdPEIntegrado";
	
	static $nmAtrCd = "solic_cd";
	static $nmAtrAno = "solic_ex";
	
	static $nmAtrUG = "solic_ug";

	static $nmAtrTipo = "solic_tp";	
	static $nmAtrObjeto = "solic_objeto";
	static $nmAtrObservacao = "solic_observacao";	
	
	static $nmAtrCdAquisicaoEfisco = "solic_cd_efisco_aquisicao";	
	static $nmAtrCdPEIntegrado = "solic_cd_peintegrado";
	static $nmAtrCdPEIntegradoCotacao = "solic_cdcotacao_peintegrado";
	
	static $nmAtrCdSolicCotacao = "solic_ex_soliccotacao";
	static $nmAtrAnoSolicCotacao = "solic_cd_soliccotacao";
	
	var $cd = "";
	var $ano = "";
	
	var $ug = "";
	
	var $tipo = "";
	var $objeto = "";
	var $obs = "";
	
	var $cdAquisicaoEfisco = "";
	var $cdPEIntegrado = "";
	var $cdPEIntegradoCotacao = "";
	
	var $anoSolicCotacao = "";
	var $cdSolicCotacao = "";
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct() {
		parent::__construct ();
		$this->temTabHistorico = true;		
		
		/*$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrCdUsuarioInclusao,
		);*/		
		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);
	}
	
	public static function getNomeObjetoJSP($isPL = false) {
		$retorno = dominioTipoDemanda::$DS_TIPO_DEMANDA_SOLIC_COMPRA; 
		return $retorno;
	}
	public static function getTituloJSP() {
		//return "DEMANDA " . dominioSetor::$DS_SETOR_GCOMP;		
		return "COMPRA";		
	}
	public static function getNmTabela() {
		return "solic_compra";
	}
	public static function getNmClassProcesso() {
		return "dbSolicCompra";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico );
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCd . "=" . $this->cd;
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . self::$nmAtrAno . "=" . $this->ano;
		
		return $query;
	}
	
	/**
	 * Define os atributos do VO
	 */
	function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
		
		$array2 = array (
				self::$nmAtrUG,
				self::$nmAtrTipo,
				self::$nmAtrObjeto,
				self::$nmAtrObservacao,
				
				self::$nmAtrCdAquisicaoEfisco,
				self::$nmAtrCdPEIntegrado,
				self::$nmAtrCdPEIntegradoCotacao,
				self::$nmAtrAnoSolicCotacao,
				self::$nmAtrCdSolicCotacao,
		);
		$retorno = array_merge($array1, $array2);
		
		return $retorno;
	}
	
	/**
	 *  Chave primaria
	 */
	function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrAno,
				self::$nmAtrCd
		);
		
		return $retorno;
	}
	
	function getDadosRegistroBanco($registrobanco) {		
		// as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->ano = $registrobanco [self::$nmAtrAno];
		$this->ug = $registrobanco [self::$nmAtrUG];		
		$this->cd = $registrobanco [self::$nmAtrCd];
		
		$this->tipo = $registrobanco [self::$nmAtrTipo];
		$this->objeto = $registrobanco [self::$nmAtrObjeto];
		$this->obs = $registrobanco [self::$nmAtrObservacao];
		
		$this->cdAquisicaoEfisco = $registrobanco [self::$nmAtrCdAquisicaoEfisco];
		$this->cdPEIntegrado = $registrobanco [self::$nmAtrCdPEIntegrado];
		$this->cdPEIntegradoCotacao = $registrobanco [self::$nmAtrCdPEIntegradoCotacao];
		
		$this->anoSolicCotacao = $registrobanco [self::$nmAtrAnoSolicCotacao];
		$this->cdSolicCotacao = $registrobanco [self::$nmAtrCdSolicCotacao];
		
	}
	
	function getDadosFormulario() {
		$this->ano = @$_POST [self::$nmAtrAno];
		$this->ug = @$_POST [self::$nmAtrUG];
		$this->cd = @$_POST [self::$nmAtrCd];
		
		$this->tipo = @$_POST [self::$nmAtrTipo];		
		if(is_array($this->tipo)){
			$this->tipo = static::getArrayComoStringCampoSeparador($this->tipo);
		}
		
		$this->objeto = @$_POST [self::$nmAtrObjeto];
		$this->obs = @$_POST [self::$nmAtrObservacao];
		
		$this->cdAquisicaoEfisco = @$_POST  [self::$nmAtrCdAquisicaoEfisco];
		$this->cdPEIntegrado = @$_POST  [self::$nmAtrCdPEIntegrado];	
		$this->cdPEIntegradoCotacao = @$_POST  [self::$nmAtrCdPEIntegradoCotacao];
		
		$this->anoSolicCotacao = @$_POST [self::$nmAtrAnoSolicCotacao];
		$this->cdSolicCotacao = @$_POST [self::$nmAtrCdSolicCotacao];		
		
		// completa com os dados da entidade
		$this->getDadosFormularioEntidade ();
	}

	function toString() {
		$retorno .= $this->ano;
		$retorno .= "," . $this->cd;
		$retorno .= "," . $this->ug;
		
		return $retorno;
	}
	function getValorChavePrimaria() {
		return $this->ano . CAMPO_SEPARADOR . $this->cd . CAMPO_SEPARADOR . $this->sqHist;
	}
	function getChavePrimariaVOExplode($array) {
		$this->ano = $array [0];
		$this->cd = $array [1];
		$this->sqHist = $array [2];
	}
	function getMensagemComplementarTelaSucesso() {
		$retorno = static::getTituloJSP() . " (UG.CD/ANO): " . formatarCodigoAnoComplementoArgs ( $this->cd, $this->ano, TAMANHO_CODIGOS, $this->ug.".");

		if ($this->sqHist != null) {
			$retorno .= "<br>Núm. Histórico: " . complementarCharAEsquerda ( $this->sqHist, "0", TAMANHO_CODIGOS );
		}
		return $retorno;
	}
	
	/**
	 * utilizada para validar a inclusao dos campos obrigatorios
	 * @return string[]
	 */
	function getValoresAtributosObrigatorios(){
		$retorno = array(
				"UG" => $this->ug,
				"Tipo" => $this->tipo,
				"Objeto" => $this->objeto,
		);
		
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
	
		return $retorno;
	}
	
	function getCodigoSolicCompra($comTipo=true){
		$retorno = "";
		if(isAtributoValido($this->cd)){
			if($comTipo){
				$tipo = "-" .dominioTipoSolicCompra::getDescricaoColecaoChave($this->tipo);
			}
			$retorno = formatarCodigoAnoComplementoArgs ( $this->cd, $this->ano, TAMANHO_CODIGOS, $this->ug.".", false) . $tipo;;
		}
		return $retorno;
	}
	
	static function formataCdCotacaoSemMascara($cd) {
		if($cd != null){
			$formatado = str_replace(".", "", $numPRT);
			$formatado = str_replace("-", "", $formatado);
			$formatado = str_replace("/", "", $formatado);
		}
		return $formatado;
	}
	
	static function getCdCotacaoComMascara($cd, $levantarExcecao=false){
		$formatadoRetorno = $cd;
		if($cd != null){
			$formatado = static::formataCdCotacaoSemMascara($numPRT);
			$tamanho = strlen($formatado);			
			if ($tamanho != 8) {
				if($levantarExcecao){
					throw new excecaoAtributoInvalido("Codigo cotação inválido.");
				}
			}else{			
				//$formatadoRetorno = vlCampo.substr(0, 4) + '-' + vlCampo.substr(4, 2) + '/' + vlCampo.substr(6,2);				 
				 $formatadoRetorno  = substr( $formatado, 0, 4 ) . '-';
				 $formatadoRetorno .= substr( $formatado, 4, 2 ) . '/';
				 $formatadoRetorno .= substr( $formatado, 6, 2 );
			}
		}
	
		return $formatadoRetorno;
	}
	
	function getCdPEIntegradoComMascara($levantarExcecao=false){
		$retorno = $this->cdPEIntegrado;
		$tipo = $this->tipo;
		$isCotacao = existeItemNoArrayOuString(dominioTipoSolicCompra::$CD_TIPO_COTACAO_PRECO, $tipo);
		if($isCotacao){
			$retorno = static::getCdCotacaoComMascara($this->cdPEIntegradoCotacao,$levantarExcecao);
		}				
		return $retorno;
	}
	
	/**
	 * funcao usada para listar qq registro que tenha o VO como origem
	 * ver metodo getArrayAtributosFiltroListarVOEntidade no voentidade
	 * @return NULL[]
	 */
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$this->getVOExplodeChave();
			//$filtro = new filtroManterSolicCompra();
			$filtro->ano = $this->ano;
			$filtro->cd = $this->cd;
			return true;
		}else{
			$nmClasse = get_class($this);				
			$vo = getObjetoSessao($nmClasse);
			if($vo != null){
				$filtro->ano = $vo->ano;
				$filtro->cd = $vo->cd;
				return true;
			}
		}
		
		return false;
	}
	
}
?>