<?php
include_once (caminho_lib . "voentidade.php");
include_once(caminho_funcoes. "arp/dominioCaracteristicasARP.php");
include_once(caminho_funcoes. "arp/biblioteca_htmlARP.php");

Class voARP extends voentidade{
			
	static $NmDivDadosARP = "NmDivDadosARP"; 
	static $nmAtrAno = "arp_exercicio";
	static $nmAtrCd = "arp_cd";	
	static $nmAtrDtProposta = "arp_dt_proposta";
	static $nmAtrDtAssinatura = "arp_dt_assinatura";
	static $nmAtrDtPublicacao = "arp_dt_publicacao";

	static $nmAtrDtVigenciaInicio = "arp_dtinicio_vigencia";
	static $nmAtrDtVigenciaFim = "arp_dtfim_vigencia";
	
	static $nmAtrObs = "arp_obs";	
	static $nmAtrValor = "arp_valor";
	static $nmAtrCdOrgaoGestor = "arp_cd_orgaogestor";
	static $nmAtrCdDocPessoaContratada = "arp_docpessoacontratada";
	static $nmAtrInCaracteristicas = "arp_in_caracteristicas";	
	static $nmAtrARP = "arp_arp";
	static $nmAtrIdARP_PNCP = "arp_idPNCP";
	
	static $ID_REQ_DsOrgaoGestor = "ID_REQ_DsOrgaoGestor";
	
	var $arp;

	var $cd = "";
	var $ano = "";
	var $cdOrgaoGestor = "";
	
	var $dtProposta = "";
	var $dtAssinatura = "";
	var $dtPublicacao = "";
	var $dtVigenciaInicio = "";
	var $dtVigenciaFim = "";
	
	var $idARPPNCP;
	
	var $obs = "";	
	var $cdDocPessoaContratada = "";
	var $valor = "";
	var $inCaracteristicas;
	var $vopl = "";
	var $voorgaogestor = "";
	var $vodemanda = "";
	
	var $dbprocesso = null;
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )

	function __construct() {
		parent::__construct();
		$this->temTabHistorico = true;
		//por enquanto nao tem tabela relacionada que impeca a exclusao do registro principal
		//diferente do voDemanda, por ex
		$this->temTabsRelacionamentoQueImpedemExclusaoDireta = false;
		
		$class = self::getNmClassProcesso();
		$this->dbprocesso= new $class();
		//retira os atributos padrao que nao possui
		//remove tambem os que o banco deve incluir default
		$arrayAtribRemover = array(
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao
		);
		$this->removeAtributos($arrayAtribRemover);
		$this->varAtributosARemover = $arrayAtribRemover;
		
		$this->voorgaogestor = new vogestor();
		$this->vopl = new voProcLicitatorio();
		$this->vodemanda = new voDemanda();
	}
	 
	public static function getTituloJSP(){
		return  "ATA-REGISTRO-PREÇOS";
	}
	
	public static function getNmTabela(){
		return  "arp";
	}

	public static function getNmClassProcesso(){
		return  "dbARP";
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
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCdOrgaoGestor . "=" . $this->cdOrgaoGestor;
		return $query;
	}
	
	function getAtributosFilho(){
		$array1 = static::getAtributosChavePrimaria();
		$array2 = array(
				voProcLicitatorio::$nmAtrAno,
				voProcLicitatorio::$nmAtrCd,
				voProcLicitatorio::$nmAtrCdModalidade,
				voProcLicitatorio::$nmAtrCdCPL,
				
				voDemanda::$nmAtrAno,
				voDemanda::$nmAtrCd,
				
				self::$nmAtrARP,
				self::$nmAtrDtAssinatura,
				self::$nmAtrDtPublicacao,
				self::$nmAtrDtVigenciaInicio,
				self::$nmAtrDtVigenciaFim,
				self::$nmAtrDtProposta,
				self::$nmAtrCdDocPessoaContratada,
				self::$nmAtrInCaracteristicas,
				self::$nmAtrValor,
				self::$nmAtrObs,
		        self::$nmAtrIdARP_PNCP,
		);

		$retorno = array_merge($array1, $array2);
		return $retorno;
	}

	function getAtributosChavePrimaria(){
		$retorno = array(
				self::$nmAtrAno,				
				self::$nmAtrCd,
				self::$nmAtrCdOrgaoGestor,
		);

		return $retorno;
	}
	
	/**
	 * utilizada para validar a inclusao dos campos obrigatorios
	 * @return string[]
	 */
	function getValoresAtributosObrigatorios($isValidarEspecifico=true){
		//varDumpAdmin($this);
		$retorno = array(
				"Ano.PL" => $this->vopl->ano,
				"Cd.PL" => $this->vopl->cd,
				"Modalidade.PL" => $this->vopl->cdModalidade,
				"CPL" => $this->vopl->cdCPL,
				"Orgao.Gestor" => $this->cdOrgaoGestor,
				"Contratada" => $this->cdDocPessoaContratada,
				"Check.Características" => $this->inCaracteristicas,
				"Dt.Assinatura" => $this->dtAssinatura,
				"Dt.Inicio" => $this->dtVigenciaInicio,
				"Dt.Fim" => $this->dtVigenciaFim,
				"Valor" => $this->valor,				
				"Número completo da ARP" => $this->arp,
		);
		
		$validaDtProposta = false;
		$isARPCorporativa = existeItemNoArrayOuString(dominioCaracteristicasARP::$CD_CONTRATO_ARP_CORPORATIVA, $this->inCaracteristicas);
		//echoo($this->inCredenciamento . " CREDENCIAMENTO");				
		$validaDtProposta = !$isARPCorporativa;
		if($validaDtProposta){
			//comentou para que andrielle pudesse fechar uma demanda de ARP do TJRS...entender porque diabos precisou guardar a data da proposta da ARP
			//$retorno["Dt.Proposta"] = $this->dtProposta;
		}
		
		$isARPSEFAZ = isOrgaoSEFAZ($this->voorgaogestor->cd);
		if($isARPSEFAZ){
			$retorno["Ano.demanda"] = array($this->vodemanda->ano,"A demanda é necessária para o monitoramento do setor|" . $this->getMensagemRetornoTelaSucesso());
			$retorno["Cd.demanda"] = $this->vodemanda->cd;				
		}
		
		if($isValidarEspecifico){
			$retorno["Dt.Publicacao"] = $this->dtPublicacao;
		}
		
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
		
		return $retorno;
	}
	
	function getDadosRegistroBanco($registrobanco){
		//as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->vopl->getDadosRegistroBanco($registrobanco);
		$this->vodemanda->getDadosRegistroBanco($registrobanco);
		$this->voorgaogestor->getDadosRegistroBanco($registrobanco);
		
		$this->cd = $registrobanco[self::$nmAtrCd];
		$this->ano = $registrobanco[self::$nmAtrAno];
		
		$this->arp = $registrobanco[self::$nmAtrARP];
		
		$this->dtAssinatura = $registrobanco[self::$nmAtrDtAssinatura];
		$this->dtPublicacao = $registrobanco[self::$nmAtrDtPublicacao];
		$this->dtVigenciaInicio = $registrobanco[self::$nmAtrDtVigenciaInicio];
		$this->dtVigenciaFim = $registrobanco[self::$nmAtrDtVigenciaFim];
		$this->dtProposta = $registrobanco[self::$nmAtrDtProposta];
		
		$this->obs = $registrobanco[self::$nmAtrObs];		
		$this->idARPPNCP = $registrobanco[self::$nmAtrIdARP_PNCP];
		
		$this->cdOrgaoGestor = $registrobanco[self::$nmAtrCdOrgaoGestor];
		$this->cdDocPessoaContratada = $registrobanco[self::$nmAtrCdDocPessoaContratada];
		$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
		$this->valor = $registrobanco[self::$nmAtrValor];
	}

	function getDadosFormulario(){
		$this->voorgaogestor->getDadosFormulario();
		$this->vopl->getDadosFormulario();
		$this->vodemanda->getDadosFormulario();
		
		$this->cd = @$_POST[self::$nmAtrCd];
		$this->ano = @$_POST[self::$nmAtrAno];
		
		$this->arp = @$_POST[self::$nmAtrARP];

		$this->dtAssinatura = @$_POST[self::$nmAtrDtAssinatura];
		$this->dtPublicacao = @$_POST[self::$nmAtrDtPublicacao];
		$this->dtVigenciaInicio = @$_POST[self::$nmAtrDtVigenciaInicio];
		$this->dtVigenciaFim = @$_POST[self::$nmAtrDtVigenciaFim];
		$this->dtProposta = @$_POST[self::$nmAtrDtProposta];
		
		$this->obs = @$_POST[self::$nmAtrObs];
		$this->idARPPNCP = $_POST[self::$nmAtrIdARP_PNCP];		
		$this->cdOrgaoGestor = @$_POST[self::$nmAtrCdOrgaoGestor];
		
		//como permite-se inclusao de mais de um cnpj por ata, o campo abaixo sera array e deve ser convertido para guardar na base
		$arrayDocPessoaContratada = @$_POST[self::$nmAtrCdDocPessoaContratada];
		if(!isColecaoVazia($arrayDocPessoaContratada)){			
			foreach ($arrayDocPessoaContratada as $doc){
				if(isAtributoValido($doc)){
					$arrayretorno[] = documentoPessoa::getNumeroDocSemMascara($doc);
				}			
			}		
			
			if(!isColecaoVazia($arrayretorno)){
				$this->cdDocPessoaContratada = implode(CAMPO_SEPARADOR, $arrayretorno);
			}
		}
				
		//throw new excecaoAtributoInvalido($this->cdDocPessoaContratada);
		
		$this->inCaracteristicas = @$_POST[self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		
		$this->valor = @$_POST[self::$nmAtrValor];
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}
		 
	function toString(){
		/*$retorno.= $this->ano;
		$retorno.= "," . $this->tipo;
		$retorno.= "," . $this->cd;*/
		return formatarCodigoContrato($this->cd, $this->ano, $this->cdOrgaoGestor);
	}

	function getValorChavePrimaria(){
		return $this->ano
		. CAMPO_SEPARADOR
		. $this->cd
		. CAMPO_SEPARADOR
		. $this->cdOrgaoGestor
		. CAMPO_SEPARADOR
		. $this->sqHist;
		}
		
	function getValorChaveHTML(){
		return $this->getValorChavePrimaria() . CAMPO_SEPARADOR . $this->voorgaogestor->sigla 
		. CAMPO_SEPARADOR . getData($this->dtVigenciaFim)
		. CAMPO_SEPARADOR . $this->vodemanda->ano
		. CAMPO_SEPARADOR . $this->vodemanda->cd
		;
	}		

	function getChavePrimariaVOExplode($array){
		$this->ano = $array[0];
		$this->cd = $array[1];
		$this->cdOrgaoGestor = $array[2];
		$this->sqHist = $array[3];
	}
	
	static function getCodigoFormatado($voarp){
		return "ARP".formatarCodigoAno($voarp->cd, $voarp->ano) . "-" . $voarp->cdOrgaoGestor;
	}
	
	function getMensagemComplementarTelaSucesso(){
		$retorno = "ARP : " . formatarCodigoAnoComplemento($this->cd, $this->ano);
		$dsorgao = $this->voorgaogestor->descricao;
		if(isAtributoValido($dsorgao)){			
			$retorno .= "-".vogestor::getDescricaoSigla($dsorgao);
		}
		return $retorno; 
	}
	
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$vo = new voARP();
			$vo->getVOExplodeChave();
			//$filtro = new filtroManterARP();
			$filtro->voARP = $vo;
		}
		//var_dump($vosessao);
		return isAtributoValido($vo->cd);
	}	
}
?>