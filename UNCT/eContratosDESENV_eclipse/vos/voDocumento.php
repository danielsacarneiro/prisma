<?php
include_once (caminho_lib . "voentidade.php");
include_once ("dbDocumento.php");
include_once (caminho_funcoes . "documento/dominioTpDocumento.php");
include_once (caminho_funcoes . "documento/dominioFalhaUpload.php");
include_once (caminho_funcoes . "documento/biblioteca_htmlDocumento.php");
include_once (caminho_util . "dominioSetor.php");

class voDocumento extends voentidade {
    
    static $CD_FUNCAO_EXIBIR_DOC_SEI = "CD_FUNCAO_EXIBIR_DOC_SEI"; 
	
	static $NM_DOC_EXPRESSO = "Doc.Expresso";
	
	static $ID_REQ_Endereco = "ID_REQ_Endereco";
	static $ID_FILE_UPLOAD_ORIGINAL = "name";
	static $ID_FILE_UPLOAD_TEMP = "tmp_name";
	
	static $ID_REQ_SQ_ATUAL = "ID_REQ_SQ_ATUAL";
	static $ID_REQ_FILE_UPLOAD = "ID_REQ_FILE_UPLOAD";
	static $ID_REQ_NM_FILE_UPLOAD = "ID_REQ_NM_FILE_UPLOAD"; 
	static $ID_REQ_DIV_SQATUAL = "ID_REQ_DIV_SQATUAL";
	static $ID_REQ_DIV_TpDocumentoSetor = "ID_REQ_DIV_TpDocumentoSetor";
	static $ID_REQ_DIV_Endereco = "ID_REQ_DIV_Endereco";
	static $nmAtrComplemento = "nmAtrComplemento";
	static $nmAtrCdARP = "nmAtrCdARP";
	static $nmAtrAnoARP = "nmAtrAnoARP";
	
	static $nmAtrCdSetor = "doc_cd_setor";
	static $nmAtrAno = "doc_ex";
	static $nmAtrSq = "sq";
	static $nmAtrTp = "doc_tp";
	static $nmAtrLink = "doc_link";	
	static $nmAtrLinkSEI = "doc_linkSEI";
	static $nmAtrCdDocSEI = "doc_cd_docSEI";
	
	var $sq = "";
	var $cdSetor = "";
	var $ano = "";
	var $tp = "";
	var $link = "";
	var $linkSEI = "";
	var $cdDocSEI = "";
	var $fileUpload;
	var $dbprocesso = "";
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct ($arrayChave);
		$this->temTabHistorico = false;
		$this->dbprocesso = new dbDocumento ();
		
		// retira os atributos padrao que nao possui
		// remove tambem os que o banco deve incluir default
		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao,
				self::$nmAtrCdUsuarioInclusao 
		);
		$this->removeAtributos ( $arrayAtribRemover );
		$this->varAtributosARemover = $arrayAtribRemover;
	}
	public static function getTituloJSP() {
		return "DOCUMENTOS";
	}
	public static function getNmTabela() {
		return "documento";
	}
	public static function getNmClassProcesso() {
		return "dbDocumento";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ ( $isHistorico );
		$query .= " AND " . $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . self::$nmAtrCdSetor . "=" . $this->cdSetor;
		$query .= "\n AND " . $nmTabela . "." . self::$nmAtrAno . "=" . $this->ano;
		$query .= "\n AND " . $nmTabela . "." . self::$nmAtrTp . "='" . $this->tp . "'";
		
		return $query;
	}
	static function getAtributosFilho() {
		$retorno = array (
				self::$nmAtrSq,
				self::$nmAtrCdSetor,
				self::$nmAtrAno,
				self::$nmAtrTp,
				self::$nmAtrLink ,
				self::$nmAtrLinkSEI,
				self::$nmAtrCdDocSEI
		);
		
		return $retorno;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrSq,
				self::$nmAtrCdSetor,
				self::$nmAtrAno,
				self::$nmAtrTp 
		);
		
		return $retorno;
	}
	function getDadosRegistroBanco($registrobanco) {
		/*if(isColecaoVazia($registrobanco)){
			$msg = "ERRO MAPEADO - INFORMAR AO " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR;
			throw new excecaoGenerica($msg);
		}*/
		// as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->sq = $registrobanco [self::$nmAtrSq];
		$this->cdSetor = $registrobanco [self::$nmAtrCdSetor];
		$this->ano = $registrobanco [self::$nmAtrAno];
		$this->tp = $registrobanco [self::$nmAtrTp];
		$this->link = $registrobanco [self::$nmAtrLink];
		$this->linkSEI = $registrobanco [self::$nmAtrLinkSEI];
		$this->cdDocSEI = $registrobanco [self::$nmAtrCdDocSEI];
	}
	function getDadosFormulario() {
		$this->sq = @$_POST [self::$nmAtrSq];
		$this->cdSetor = @$_POST [self::$nmAtrCdSetor];
		$this->ano = @$_POST [self::$nmAtrAno];
		$this->tp = @$_POST [self::$nmAtrTp];
		$this->link = $_POST [self::$nmAtrLink];
		$this->linkSEI = $_POST [self::$nmAtrLinkSEI];
		$this->cdDocSEI = $_POST [self::$nmAtrCdDocSEI];
		
		$this->dhUltAlteracao = @$_POST [self::$nmAtrDhUltAlteracao];
		$this->sqHist = @$_POST [self::$nmAtrSqHist];
		// usuario de ultima manutencao sempre sera o id_user
		$this->cdUsuarioUltAlteracao = id_user;
	}
	
	function getEnderecoVirtual($isTrazerComNomeDoc=true){
	    //http://sf013800/wordpress/UNCT/eContratosDESENV_eclipse/Documentos/Contrato/Contrato%202024/C-SUAD%20009-24/C-SUAD%20009-24_1TA_GEAC.CT.237-25.pdf
	    return constantes::getURLServidor() . "/Documentos/". $this->getEnderecoTpDocumento($isTrazerComNomeDoc, true, false);
	}
	
	function getEnderecoFisico($isTrazerComNomeDoc=true){
		return caminho_documentos . $this->getEnderecoTpDocumento($isTrazerComNomeDoc, true, false);
	}
	
	function getEnderecoTpDocumentoMigracao($isTrazerComNomeDoc=true){
		return caminho_documentos . $this->getEnderecoTpDocumento($isTrazerComNomeDoc);
	}
	
	function getEnderecoTpDocumento($isTrazerComNomeDoc=true, $levantarExcecao = true, $isIncluirPastaDocumentos = true) {
		$isDocLinkSEI = $this->isDocSEI();
		$retorno = "";		
		// $domDoc = new dominioTpDocumento();		
		if(isAtributoValido($this->link)){			
			$domSetor = new dominioSetor ();
			if($isTrazerComNomeDoc && $isIncluirPastaDocumentos){
				$retorno = dominioTpDocumento::$ENDERECO_PASTA_DOCUMENTOS."\\";
			}		
			/*if ($this->cdSetor == dominioSetor::$CD_SETOR_UNCT) {
				// ESTRUTURA DE PASTAS DA UNCT EH OUTRA
				$retorno = dominioTpDocumento::getEnderecoPastaBaseUNCT ();
			}*/
			if ($this->tp != null) {
				//$enderecoTemp = "\\" . dominioTpDocumento::getEnderecoPastaBasePorTpDocumento ( $this->tp );
				$enderecoTemp = dominioTpDocumento::getEnderecoPastaBasePorTpDocumento ( $this->tp );
				//$enderecoTemp = $enderecoTemp . "\\";
				
				//if ($this->tp != dominioTpDocumento::$CD_TP_DOC_CONTRATO) {
				//echooAdmin($this->tp);
				if (!in_array($this->tp, dominioTpDocumento::getColecaoSEIRegistro())) {
					$isDocPA = in_array ( $this->tp, array_keys ( dominioTpDocumento::getColecaoDocsPAAP () ) );
					// verifica se eh doc de PA
					if ($isDocPA) {
						$enderecoPA = dominioTpDocumento::$ENDERECO_PASTA_PA . "\\";
					}
					
					// excecao
					if ($this->tp == dominioTpDocumento::$CD_TP_DOC_APOSTILAMENTO) {
						$retorno .= "\\ANO $this->ano" . "\\$enderecoTemp";
						$retorno .= "\\";
					} else {
						// regra geral
						//$retorno .= dominioTpDocumento::$ENDERECO_PASTA_DOCUMENTOS;
						$retorno .= $enderecoPA . $enderecoTemp;
						$retorno .= "\\$enderecoTemp" . " $this->ano\\";
					}		
				} else {
					//echo $this->tp;
					// separa o nome do doc pelo separador '_' para pegar o contrato
					// CUIDADO COM O FORMATO DO NOME DO ARQUIVO QUE NAO PODE SER ALTERADO!				
					$arrayDoc = explode ( "_", $this->link );
					//varDumpAdmin($this->link);
					$pastacontrato = $arrayDoc [0];
					//echooAdmin("teste=> " . $pastacontrato);
					if(!existePeloMenosUmaStr1ColecaoNaStr2(dominioTipoContrato::getColecaoConsulta(), $pastacontrato)){
						$pastacontrato = $arrayDoc [2];
						//echooAdmin("teste=> " . $pastacontrato);
					}
					// explode pra pegar o ano do contrato
					$arrayDoc = explode ( "-", $pastacontrato );				
					$anoTemp = $arrayDoc[2];
					//para o caso do ano vir em outro indice
					if(!isAtributoValido($anoTemp)){
						$anoTemp = $arrayDoc[1];
					}
					$anoDocContrato = $anoTemp + 2000;
					// regra geral
					//$retorno .= dominioTpDocumento::$ENDERECO_PASTA_DOCUMENTOS;
					$retorno .= $enderecoPA . $enderecoTemp;
					$retorno .= "\\$enderecoTemp" . " $anoDocContrato\\" . "$pastacontrato\\";
					
					if($levantarExcecao && !isAtributoValido($anoTemp)){
						throw new excecaoGenerica("Pasta destino inválida: $retorno.");
					}					
				}
				
				if($isTrazerComNomeDoc){
					$retorno .= $this->link;
				}
			}
			
			if($retorno != null){
				//mudando para pasta relativa
				$retorno = str_replace(dominioTpDocumento::$ENDERECO_DRIVE, "", $retorno);
				$retorno = str_replace(dominioTpDocumento::$ENDERECO_PASTABASE . "\\", "", $retorno);
				$retorno = str_replace("\\", "/" , $retorno);
			}
		}
		
		//echoo("endereco:" . $retorno); 
		
		return $retorno;
	}
	
	function formatarCodigo($comDescricaoPorExtenso = false) {
		$retorno = self::formatarCodigoDocumento ( $this->sq, $this->cdSetor, $this->ano, $this->tp );
		
		if($comDescricaoPorExtenso)
			$retorno = $this->link;		
		
		return $retorno;
	}
	static function formatarCodigoDocumento($sq, $cdSetor, $ano, $tpDoc) {
		// biblioteca_htmlDocumento
		$retorno = formatarCodigoDocumento ( $sq, $cdSetor, $ano, $tpDoc );		
		return $retorno;
	}
	
	function getSiglaNomeDocumento() {
		$retorno  = dominioSetor::getDescricao($this->cdSetor) . " " . $this->tp;
		if(isAtributoValido($this->sq)){
			$retorno  .= " " . complementarZerosAEsquerda($this->sq);
		}else{
			$retorno  .= " AUT";
		}
		$ano = $this->ano . "";
		if(!isAtributoValido($ano)){
			throw new excecaoGenerica("Ano invalido para o documento");
		}
		$retorno .= "-" . substr($ano, strlen($ano)-3);		
		return $retorno ;
	}
	
	function toString() {
		$retorno .= "Ano:" . $this->ano . ",";
		$retorno .= "Setor:" . $this->cdSetor . ",";
		$retorno .= "TpDoc:" . $this->tp . ",";
		$retorno .= "Sq:" . $this->sq . ",";
		$retorno .= "Link:" . $this->link . ",";
		return $retorno;
	}
	
	function isDocSEI(){
		return isAtributoValido($this->cdDocSEI);
	}
	
	function getValorChaveHTML(){		
		$chave = $this->getValorChavePrimaria()
			. CAMPO_SEPARADOR
			. $this->cdDocSEI ;
		
		return $chave;
	}
	
	function getValorChavePrimaria($comdescricaoSetor=false) {
		$separador = CAMPO_SEPARADOR;
		$setor = $this->cdSetor;
		if($comdescricaoSetor){
			$setor = dominioSetor::getDescricao($setor);
		}
		// $separador = "b";
		return $this->ano . $separador . $setor . $separador . $this->tp . $separador . $this->sq;
	}
	function getChavePrimariaVOExplode($array) {
		$this->ano = $array [0];
		$this->cdSetor = $array [1];
		$this->tp = $array [2];
		$this->sq = $array [3];
		//apenas para indicar se tem linkSEI ou nao
		//MARRETA: NAO EH O PROPRIO LINK SEI
		$this->cdDocSEI = $array [4];
	}
	function getMensagemComplementarTelaSucesso() {
		$retorno = "Documento: " . $this->formatarCodigo ();
		return $retorno;
	}
	
	function isDocValido(){		
		return isAtributoValido($this->ano) && isAtributoValido($this->cdSetor) && isAtributoValido($this->tp) && isAtributoValido($this->sq);
	}
	
	function isDocFisico(){
	    return !$this->isDocSEI();
	}
	
	function isNmArquivoFisicoValido(){
	    $nmarquivo = $this->link;
	    $array = explode(".", $nmarquivo);
	    $extensao = $array[sizeof($array)-1]; 
	    return isAtributoValido($nmarquivo) && strtolower($extensao) == "pdf";
	}
	
	function getNmArquivoFisicoGeral($array){
	    $votermo=$array[0];
	    $nmEmpresa=$array[1];
	    $extensaoarquivo=$array[2];
	    if(!isAtributoValido($extensaoarquivo)){
	        //$extensaoarquivo = ".pdf";
	    }
	        
	    if($votermo != null && $votermo instanceof vocontrato){
	        $retorno = $this->getNmArquivoFisico($votermo, $nmEmpresa, $extensaoarquivo);
	    }elseif(!isAtributoValido($this->link)){
	        $retorno = $this->getNmArquivoFisicoDoc($nmEmpresa, $extensaoarquivo);
	    }else{
	        $retorno = $this->link;
	    }
	    
	    return $retorno;
	}
	
	/**
	 * 
	 * @param voARP $voarp
	 * @param string $nmEmpresa
	 * @param string $extensaoarquivo
	 * @return string
	 */
	function getNmArquivoFisicoDoc($nmEmpresa=null, $extensaoarquivo=".pdf"){	    
	    $separador = "_";
	    $separadorPonto = ".";
	    $separadorTraco = "-";
	    //$vocontrato = new vocontrato();
	    $ds .= " " . dominioTpDocumento::getDescricao($this->tp);
	    $ds .= " " . formatarCodigoAnoComplemento ( $this->sq, $this->ano);
	    if(isAtributoValido($nmEmpresa)){
	        $nmEmpresa = $nmEmpresa . $separador;
	    }	    
	    $ds = str_replace("/", "-", $ds);
	    
	    $ds .= $separador
	    . $nmEmpresa
	    . dominioSetor::getDescricao($this->cdSetor)
	    . $separadorPonto . $this->tp
	    . $separadorPonto . complementarZerosAEsquerda($this->sq)
	    . $separadorTraco . ($this->ano-2000);
	    ;
	    
	    if(isAtributoValido($extensaoarquivo)){
	        $extensaoarquivo = str_replace(".", "", $extensaoarquivo);
	        $ds .= "." . $extensaoarquivo;
	    }
	    
	    return $ds;
	}
	
	function getNmArquivoFisico($vocontrato=null, $nmEmpresa=null, $extensaoarquivo=null){
				if($vocontrato == null){
					throw new excecaoGenerica("Informação de contrato obrigatória para nome do documento.");
				}
					
				$separador = "_";
				$separadorPonto = ".";
				$separadorTraco = "-";
				//$vocontrato = new vocontrato();
				$ds = formatarCodigoAnoComplemento ( $vocontrato->cdContrato, $vocontrato->anoContrato, dominioTipoContrato::getDescricao ( $vocontrato->tipo ) );
				$strEspecie = getDsEspecie($vocontrato, false, true, false, true);
				if(isAtributoValido($strEspecie)){
					$strEspecie = $strEspecie . $separador;
				}
				if(isAtributoValido($nmEmpresa)){
					$nmEmpresa = $nmEmpresa . $separador;
				}
		
				$ds = str_replace("/", "-", $ds);
		
				$ds .= $separador . $strEspecie
				. $nmEmpresa
				. dominioSetor::getDescricao($this->cdSetor)
				. $separadorPonto . $this->tp
				. $separadorPonto . complementarZerosAEsquerda($this->sq)
				. $separadorTraco . ($this->ano-2000);
				;
				//C-SUAD 006-24_FUNDAÇÃO INSTITUTO D_GEAC.CT.136-24.pdf
				//C-SUAD 018-23_1TA_RENOVATION SERVIÇOS _GEAC.CT.475-23
				
				if(isAtributoValido($extensaoarquivo)){
				    $extensaoarquivo = str_replace(".", "", $extensaoarquivo);
				    $ds .= "." . $extensaoarquivo;
				}
				
				return $ds;		
	}
	
	function getNmArquivoUploadSEI($vocontrato=null, $nmEmpresa=null){
		$tpdoc = $this->tp;
		$isDocSEI = $this->isDocSEI();
		if(!$isDocSEI){
			//se nao for doc SEI, usa o nome do arquivo fisico original
			$qtdCaracterMAXIMOSEI = 50;
			$nmarquivo = $this->link;			
			if(!isAtributoValido($nmarquivo) && $this->tp == dominioTpDocumento::$CD_TP_DOC_CONTRATO){
				$nmarquivo = $this->getNmArquivoFisico($vocontrato, $nmEmpresa);
			}
			//$nmarquivo = truncarStringHTML($nmarquivo, $qtdCaracterMAXIMOSEI);			
			$nmarquivo = substr($nmarquivo, 0, $qtdCaracterMAXIMOSEI);			
		}else{
			if($vocontrato != null){
				$dscontrato = $vocontrato->getCodigoContratoFormatado(true, true);
				$dscontrato = "-$dscontrato";
				$nmarquivo = $tpdoc . $dscontrato;
			}else{
				$ds = $this->ano . "." . dominioSetor::getDescricao($this->cdSetor) . $this->sq;
				$nmarquivo = $tpdoc . $ds;
			}		
		}
		return $nmarquivo;		
	}
	
	function uploadArquivo($levantaExcecaoArquivoNaoSelecionado=false, $forcarUpload=false){	    
		$isDocLinkSEI = $this->isDocSEI();		
		if(!$isDocLinkSEI || $forcarUpload){
		    //throw new excecaoAlteracaoEspecificaInvalida("CAAALMA");		    
			$nmArquivo = $this->link;
			$nmPastaFinal = $this->getEnderecoTpDocumentoMigracao(false);
			$idArquivo = voDocumento::$ID_REQ_FILE_UPLOAD;
			
			try{
				if(isUpLoadValido($idArquivo)){
					$arquivo = $_FILES [$idArquivo];
					$arquivo[voDocumento::$ID_REQ_NM_FILE_UPLOAD] = $nmArquivo;
					//var_dump($arquivo);
			
					//define os tipos permitidos
					$tipos[0]="pdf";
					$tipos[1]="docx";
					$tipos[2]="xls";
					$tipos[3]="xlsx";
						
					$upArquivo = new Upload();
					$pArray = array($arquivo, $tipos, $nmPastaFinal,$idArquivo);
					if($upArquivo->UploadArquivo($pArray)){
						$nome = $upArquivo->nome;
						$tipo = $upArquivo->tipo;
						$tamanho = $upArquivo->tamanho;
						//echo "Envio com sucesso.<br>";
					}else{
						throw new excecaoFalhaUpload("Falha no envio do arquivo.");
					}
				}
			}catch (excecaoGenerica $ex){
				//echo "arquivo nao selecionado:$nmPastaFinal";
				if($levantaExcecaoArquivoNaoSelecionado)
					throw $ex;
			}
		}else{
			$this->acrescentarMsgComplementarRetornoTela("Não há arquivo para upload.");
		}
	}
	
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$vo = new voDocumento();
			$vo->getVOExplodeChave();
			//$filtro = new filtroManterDocumento();
			$filtro->sq = $vo->sq;
			$filtro->ano = $vo->ano;
			$filtro->cdSetor = $vo->cdSetor;
			$filtro->tp = $vo->tp;			
		}
		//var_dump($vocontrato);
		return isAtributoValido($vo->sq);
	}
	
	/**
	 *
	 * @param array $registro
	 */
	function setDadosVODocRegistroSistemasExternos($registro){
	    $this->ano = $registro[filtroManterContrato::$NmColAnoDocPL];
	    $this->cdSetor = $registro[filtroManterContrato::$NmColCdSetorDocPL];
	    $this->tp = $registro[filtroManterContrato::$NmColTPDocPL];
	    $this->sq = $registro[filtroManterContrato::$NmColSQDocPL];
	    $this->link = $registro[filtroManterContrato::$NmColLinkDocPL];
	}	
	
}
?>