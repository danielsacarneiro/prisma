<?php
include_once(caminho_funcoes."contrato_info/dominioClassificacaoReajuste.php");
include_once (caminho_util."dominioSetor.php");
include_once ("vocontrato.php");
include_once ("vogestor.php");
//outros php referenciados estao sendo incluidos em vocontrato

Class voContratoInfo extends voentidade{
	
    static $NmAtrSequencialAtaPNCP = "NmAtrSequencialAtaPNCP";
    
    static $NM_PLANILHA_ALTERACAO_GESTORFISCAL = "alterar_gestorfiscal";
		
	static $MSG_FORMATO_CONTRATOEFISCO = "Utilize o formato informado no empenho ou CCCCC/AAAA/UGUGUG.";
	static $NM_TABELA_RERRA = "NM_TABELA_RERRA";
	static $NmColNumRerra = "NmColNumRerra";
	static $TEXTO_TAG_CONTRATO_SUBST = "SEI da demanda do contrato MATER substituto da presente contratação.";
	static $IDREQNmPessoaGestor = "IDREQNmPessoaGestor";
	static $IDREQNmPessoaFiscal = "IDREQNmPessoaFiscal";
	static $IDREQInConsultaDadosPessoa = "IDREQInConsultaDadosPessoa";
	static $IDREQInConsultaDadosOrgaoGestor = "IDREQInConsultaDadosOrgaoGestor";
	
	static $IDREQInLote = "IDREQInLote";
	
	static $NM_DIV_CONTRATO_SUBS = "NM_DIV_CONTRATO_SUBS";
	static $ID_REQ_DtVigenciaInicialMater = "ID_REQ_DtVigenciaInicialMater"; 
	
	static $nmAtrCdContrato  = "ct_numero";
	static $nmAtrAnoContrato  = "ct_exercicio";
	static $nmAtrTipoContrato =  "ct_tipo";
	
	static $nmAtrCdAutorizacaoContrato =  	"ctinf_cd_autorizacao";
	static $nmAtrObs = "ctinf_obs";	
	static $nmAtrDtProposta = "ctinf_dt_proposta";
	static $nmAtrDtLimiteContratacao = "ctinf_dtlimite_contrato";
	static $nmAtrDtBaseReajuste = "ctinf_dt_basereajuste";
	static $nmAtrIndiceReajuste = "ctinf_indice_reajuste";
			
	static $nmAtrInTemGarantia = "ctinf_in_garantia";
	static $nmAtrTpGarantia = "ctinf_tp_garantia";
	 
	static $nmAtrCdClasseObjeto = "ctinf_cd_classeobjeto";
	static $nmAtrCdClassificacao = "ctinf_cd_classificacao";
	static $nmAtrInCredenciamento = "ctinf_in_credenciamento";
	static $nmAtrInSeraProrrogado = "ctinf_in_seraprorrogado";	
	
	static $nmAtrInMaoDeObra = "ctinf_in_mao_obra";
	static $nmAtrCdPessoaGestor = "ctinf_cd_pegestor";
	static $nmAtrCdPessoaFiscal = "ctinf_cd_pefiscal";
	
	static $nmAtrNumPrazo = "ctinf_numprazo";
	static $nmAtrInEscopo =  	"ctinf_in_escopo";
	static $nmAtrInVariosItens =  	"ctinf_invarios_itens";	
	static $nmAtrInPrazoProrrogacao =  	"ctinf_in_prazoprorrogacao";
	static $nmAtrInEstudoTecnicoSAD =  	"ctinf_in_sad_estudotec";
	
	static $nmAtrNumPrazoMater = "ctinf_numprazoMATER";
	
	static $nmAtrInPendencias = "ctinf_pendencias";
	static $nmAtrInPendenciasBANCO = "ctinf_pendenciasBANCO";
	static $nmAtrInCaracteristicas = "ctinf_in_caracteristicas";
	static $nmAtrSEIContratoSubstituto = "ctinf_SEIcontratosubstituto";	
	
	static $nmAtrContratoPEIntegrado = "ctinf_contratopeintegrado";
	
	static $nmAtrCdContratoEfisco = "ctinf_cd_contratoefisco";
	static $nmAtrAnoContratoEfisco = "ctinf_ex_contratoefisco";
	static $nmAtrUGContratoEfisco = "ctinf_ug_contratoefisco";
	
	static $nmAtrEmailsAlternativosGestao = "ctinf_emails_alter";	
	
	static $nmAtrCdPlContratacaoRemessaTCE = "ctinf_processo_remessaTCE_cd";
	static $nmAtrPlContratacaoPNCP = "ctinf_processo_PNCP";	
	
	static $nmAtrContratoPNCP = "ctinf_contrato_PNCP";
	static $nmAtrCdPlContratacaoPNCP = "ctinf_processo_PNCP_cd";
	static $nmAtrAnoPlContratacaoPNCP = "ctinf_processo_PNCP_ano";
	static $nmAtrCdContratoPNCP = "ctinf_contrato_PNCP_cd";
	static $nmAtrAnoContratoPNCP = "ctinf_contrato_PNCP_ano";	
	
	static $nmAtrPLOrgao = "ctinf_pl_orgao_responsavel";
	static $nmAtrCdPLOrgaoSetor = "ctinf_pl_cd_orgao";
	static $nmAtrCdPessoaContratada = "ctinf_cdpessoa_contratada";
	static $nmAtrProcLicitatorio = "ctinf_processo_lic";
	static $nmAtrCdOrgaoInterveniente = "ctinf_cd_orgao_interveniente";	
	
	static $nmAtrCdModalidadePLTCE = "ctinf_plmodcdtce";	
	static $nmAtrCdRegramentoPL = "ctinf_plregramentocd";	
		
	var $cdModalidadePLTCE = "";
	var $cdRegramentoPL = "";
	
	var $cdContrato = "";
	var $anoContrato  = "";
	var $tipo = "";	
	var $cdAutorizacao = "";
	var $obs = "";
	var $dtProposta = "";
	var $dtLimiteContrato = "";
	var $dtBaseReajuste = "";
	var $indiceReajuste = "";
	
	var $inTemGarantia = "";
	var $tpGarantia = "";
	 
	var $inMaoDeObra = "";
	var $cdClassificacao = "";
	var $cdClasseObjeto = "";
	var $inCredenciamento = "";
	var $inSeraProrrogado = "";
	var $cdPessoaGestor = "";
	var $cdPessoaFiscal = "";
	var $inEscopo = "";
	var $inVariosItens = "";
	var $inPrazoProrrogacao = "";
	var $inEstudoTecnicoSAD = "";
	var $inPendencias = "";
	var $SEIContratoSubstituto = "";
	var $cdContratoEfisco = "";
	var $anoContratoEfisco = "";
	var $ugContratoEfisco = "";
	var $contratoPEIntegrado = "";
	var $inCaracteristicas;
	var $emailsAlternativosGestao;
	
	var $plContratacaoPNCP;
	var $contratoPNCP;
	var $cdPlContratacaoPNCP;
	var $cdPlContratacaoRemessaTCE;
	var $anoPlContratacaoPNCP;
	var $cdContratoPNCP;
	var $anoContratoPNCP;
	
	var $procLicitatorio;
	var $vopl;
	var $voarp;
	var $orgaoPL;
	var $cdOrgaoPL;
	var $cdPessoaContratada;
	var $cdOrgaoInterveniente;
	//TEMPORARIO
	var $cdDocPessoaContratada;	
		
	var $dbprocesso = null;
	// ...............................................................
	// Funcoes ( Propriedades e metodos da classe )

	function __construct() {
		parent::__construct();
		$this->temTabHistorico = true;
		//por enquanto nao tem tabela relacionada que impeca a exclusao do registro principal
		//diferente do voDemanda, por ex
		$this->temTabsRelacionamentoQueImpedemExclusaoDireta = false;
		$this->vopl = new voProcLicitatorio();
		$this->voarp = new voARP();
		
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
	}
	 
	public static function getTituloJSPReajusteConsolidacao(){
		return  "CONTRATO-REAJUSTE-CONSOLIDACAO";
	}
	
	public static function getTituloJSP(){
		return  "CONTRATO-INFORMAÇÕES GERAIS";
	}

	public static function getTituloJSPConsolidacaoGestor(){
		return  "CONTRATO-CONSOLIDAÇÃO-GESTOR";
	}
	
	public static function getTituloJSPConsolidacao(){
		return  "CONTRATO-CONSOLIDAÇÃO";
	}
	
	public static function getTituloJSPContratosAVencerAno(){
		return  "CONTRATOS-CONSOLIDAÇÃO-A VENCER";
	}
	
	public static function getNmFuncaoConsolidacao(){
		return  "contrato_consolidacao";
	}
	
	public static function getNmTabela(){
		return  "contrato_info";
	}

	public static function getNmClassProcesso(){
		return  "dbContratoInfo";
	}

	function getValoresWhereSQLChave($isHistorico){
		$nmTabela = $this->getNmTabelaEntidade($isHistorico);
		$query = $nmTabela . "." . self::$nmAtrAnoContrato . "=" . $this->anoContrato;
		$query .= " AND " . $nmTabela . "." . self::$nmAtrCdContrato . "=" . $this->cdContrato;
		$query .= " AND " . $nmTabela . "." . self::$nmAtrTipoContrato . "=" . getVarComoString($this->tipo);

		if($isHistorico)
			$query.= " AND ". $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;

			return $query;
	}

	static function getAtributosFilho(){
		$array1 = static::getAtributosChavePrimaria();
		$array2 = array(
				self::$nmAtrCdAutorizacaoContrato,
				self::$nmAtrObs,
				self::$nmAtrDtProposta,
				self::$nmAtrDtLimiteContratacao,
				self::$nmAtrDtBaseReajuste,
				self::$nmAtrIndiceReajuste,
				
				self::$nmAtrInTemGarantia,
				self::$nmAtrTpGarantia,
				self::$nmAtrCdClassificacao,
		        self::$nmAtrCdClasseObjeto,
				self::$nmAtrInCredenciamento,
				self::$nmAtrInSeraProrrogado,
				self::$nmAtrInMaoDeObra,
				self::$nmAtrCdPessoaGestor,
				self::$nmAtrCdPessoaFiscal,
				self::$nmAtrInEscopo,
				self::$nmAtrInVariosItens,
				self::$nmAtrInPrazoProrrogacao,
				self::$nmAtrInEstudoTecnicoSAD,
				self::$nmAtrInPendencias,
				self::$nmAtrInCaracteristicas,
				self::$nmAtrSEIContratoSubstituto,
				
				self::$nmAtrCdContratoEfisco,				
				self::$nmAtrAnoContratoEfisco,
				self::$nmAtrUGContratoEfisco,
				self::$nmAtrContratoPEIntegrado,
				self::$nmAtrEmailsAlternativosGestao,
				
		        self::$nmAtrCdPlContratacaoRemessaTCE,
		        self::$nmAtrPlContratacaoPNCP,
		    self::$nmAtrContratoPNCP,
		    self::$nmAtrCdPlContratacaoPNCP,
		    self::$nmAtrAnoPlContratacaoPNCP,
		    self::$nmAtrCdContratoPNCP,
		    self::$nmAtrAnoContratoPNCP,
		    
				self::$nmAtrProcLicitatorio,
				voProcLicitatorio::$nmAtrAno,
				voProcLicitatorio::$nmAtrCd,
				voProcLicitatorio::$nmAtrCdModalidade,
		        voProcLicitatorio::$nmAtrNumModalidade,
				voProcLicitatorio::$nmAtrCdCPL,
				voProcLicitatorio::$nmAtrCdDispensaArtigo,
				
				voARP::$nmAtrAno,
				voARP::$nmAtrCd,
				voARP::$nmAtrCdOrgaoGestor,
				
				self::$nmAtrPLOrgao,
				self::$nmAtrCdPLOrgaoSetor,
		        
		        self::$nmAtrCdModalidadePLTCE,
		        self::$nmAtrCdRegramentoPL,
		        
				self::$nmAtrCdPessoaContratada,
				self::$nmAtrCdOrgaoInterveniente,
				
		);

		$retorno = array_merge($array1, $array2);
		return $retorno;
	}

	static function getAtributosChavePrimaria(){
		$retorno = array(
				self::$nmAtrAnoContrato,				
				self::$nmAtrCdContrato,
				self::$nmAtrTipoContrato,
		);

		return $retorno;
	}
	
	function isValidaDTProposta(){
		$isConvenio = dominioTipoContrato::isConvenioEAfins($this->tipo);
		$isNAOCredenciamento = $this->inCredenciamento == 'N';
		//$isDispensa = in_array($this->vopl->cdModalidade, dominioModalidadeProcLicitatorio::getColecaoDispensa());
		$isSemCompeticao = $this->vopl != null && $this->vopl->cdDispensaArtigo != null && in_array($this->vopl->cdDispensaArtigo, array_keys(dominioDispensaLicitacao::getColecaoSemCompeticao()));
		//so valida a proposta se o PL foi inserido
		$validaDtProposta = !$isConvenio && $isNAOCredenciamento && !$isSemCompeticao && isAtributoValido($this->vopl->cd);
		return $validaDtProposta;
	}
	
	function incluirAtributosPropostaValidacao($colecaoatributos){
		if($this->isValidaDTProposta()){
			$retorno["Dt.Proposta"] = $this->dtProposta;
			//validacao da dt limite para contratacao feita no validargenerico do dbcontratoinfo
			$retorno["Dt.Limite.Contrato"] = $this->dtLimiteContrato;
		}		
	}
	
	/**
	 * para validar na mudanca da situacao da demanda para revisar
	 * @param string $situacao
	 * @return string
	 */
	function getValoresAtributosObrigatoriosDemanda($situacao=null){
			if(!in_array($this->tipo, dominioTipoContrato::getColecaoConvenios())){
				$retorno["PL"] = $this->procLicitatorio;				
				$this->incluirAtributosPropostaValidacao($retorno);
			}
		return $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
	}
	
	/**
	 * utilizada para validar a inclusao dos campos obrigatorios
	 * @return string[]
	 */
	function getValoresAtributosObrigatorios($votermo=null, &$vodemanda=null){		
		$retorno = array(
				"Estudo.Técnico.SAD" => $this->inEstudoTecnicoSAD,
				"Classificação" => $this->cdClassificacao,
				"Contratante/Interveniente" => $this->cdOrgaoInterveniente,
				"Prorrogação" => $this->inPrazoProrrogacao,
				"Escopo" => $this->inEscopo,
				"Credenciamento" => $this->inCredenciamento,
				"Tem.Garantia" => $this->inTemGarantia,
				"Check.Características" => $this->inCaracteristicas,
		        "Regramento" => $this->cdRegramentoPL,
		        "Classe.Reajuste" => $this->inMaoDeObra,
		);
		
		if($vodemanda != null){
			//$vodemanda = new voDemandaTramitacao();
			$isprioridadebaixa = $vodemanda->prioridade == dominioPrioridadeDemanda::$CD_PRIORI_BAIXA;
			$isDemandaFechadaObs = $vodemanda->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA_PENDENTE;
			$isDemandaDespachoValidoFechadaObs = existeStr1NaStr2Mais("PEI*peintegrado*pe-integrado*PNCP", $vodemanda->textoTram, false, false, "*");
			
			//varDumpAdmin($vodemanda);
			
			if($isDemandaFechadaObs && !$isDemandaDespachoValidoFechadaObs){
				throw new excecaoAtributoObrigatorio("Informe no despacho da demanda a pendência encontrada no fechamento.");
			}						
		}
		
		//$votermo = new vocontrato();
		$isMater = $votermo != null && $votermo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$isapost = $votermo != null && $votermo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
		$isTermoEventoObrigatorio = $votermo != null && existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::getColecaoDemandaContratoExecucaoObrigatorio(), $votermo->inCaracteristicas);
		$isApostEventoObrigatorio = $isTermoEventoObrigatorio && $isapost;
		
		$isTQ = $votermo != null && $votermo->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOQUITACAO;
		$validaDtProposta = false;
		$inCaracContratoInfo = $this->inCaracteristicas;
		$isSUiGeneres = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SUIGENERIS, $inCaracContratoInfo);
		$isSemImpactoFinanceiro = existeItemNoArrayOuString(dominioCaracteristicasContratoInfo::$CD_CONTRATO_SEM_IMPACTO_FIN, $inCaracContratoInfo);
		
		$isPEINAOInformado = !existeItemNoArrayOuString(dominioAutorizacao::$CD_PENDENCIA_PEINTEGRADO, $this->inPendencias) 
		  && !isAtributoValido($this->contratoPEIntegrado);
		$isPNCPObrigatorio = !existeItemNoArrayOuString(dominioAutorizacao::$CD_PENDENCIA_PNCP, $this->inPendencias)
		  && !$this->cdRegramentoPL == dominioLeiRegramentoPL::$CD_LEI_8666;
		
		//$isConvenio = $this->tipo == dominioTipoContrato::$CD_TIPO_CONVENIO;
		$isConvenio = dominioTipoContrato::isConvenioEAfins($this->tipo);
		$isTAC = isTAC($this);
		$isAdesaoSAD = dominioTipoContrato::$CD_TIPO_ADESAO_SAD == $this->tipo;
		$isNAOCredenciamento = $this->inCredenciamento == 'N';
		$naovalidaPL = $isConvenio || $isTAC;
		if(!$naovalidaPL){			
			$retorno["Proc.Licitatório"] = $this->procLicitatorio;
			$retorno["Órgão.PL"] = $this->cdOrgaoPL;
			if(!$isSUiGeneres){
				$retorno["ATA"] = $this->voarp->cdOrgaoGestor;
				if($this->voarp->cdOrgaoGestor != constantes::$CD_OPCAO_NENHUM_INTEIRO){
					$retorno["Ano.ARP"] = $this->voarp->ano;
					$retorno["CD.ARP"] = $this->voarp->cd;
				}
				
				//so valida se o termo tiver empenho
				if(!$isSemImpactoFinanceiro || isTemEmpenhoContrato($votermo)){
					$retorno["Cd.Contrato.Efisco"] = $this->cdContratoEfisco;
					$retorno["Ano.Contrato.Efisco"] = $this->anoContratoEfisco;
					$retorno["UG.Contrato.Efisco"] = $this->ugContratoEfisco;				
				}
		
				//$vodemanda = new voDemanda();
				/*$isValidarSistemasExternos = $isPEINAOInformado;
				if($isValidarPEIntegrado){
					$retorno["Contrato.PEIntegrado"] = $this->contratoPEIntegrado;
					$contratoPNCP = $this->contratoPNCP;
					$retorno["Contrato.PNCP"] = $contratoPNCP;
					$this->validaCNPJ();
				}*/
				
				//nao critica para apostilamento que nao tem evento obrigatorio
				//como por ex apost de empenho ou gestor fiscal
				if($isTermoEventoObrigatorio){
				    if($isPEINAOInformado){
				        $retorno["Contrato.PEIntegrado"] = $this->contratoPEIntegrado;
				    }
				    
				    if($isPNCPObrigatorio){
				        $contratoPNCP = $this->contratoPNCP;
				        $retorno["Contrato.PNCP"] = $contratoPNCP;
				        $this->validaCNPJ();
				    }				    
				}
				
				$isSemCompeticao = $this->vopl != null && $this->vopl->cdDispensaArtigo != null 
					&& in_array($this->vopl->cdDispensaArtigo, array_keys(dominioDispensaLicitacao::getColecaoSemCompeticao()));
				
				$validaDtProposta = !$isAdesaoSAD && !$isConvenio && $isNAOCredenciamento && !$isSemCompeticao;
				if($validaDtProposta){
					$retorno["Dt.Proposta"] = $this->dtProposta;
					//validacao da dt limite para contratacao feita no validargenerico do dbcontratoinfo
					$retorno["Dt.Limite.Contrato"] = $this->dtLimiteContrato;
				}
			}
			
			$retorno["Indice.Reajuste"] = $this->indiceReajuste;
				
			if(in_array($this->vopl->cdModalidade, dominioModalidadeProcLicitatorio::getColecaoDispensa())){
				$retorno["Art.Dispensa"] = $this->vopl->cdDispensaArtigo;
			}
		}
		
		if($isSUiGeneres){
			$this->acrescentarMsgComplementarRetornoTela("Contrato '".dominioCaracteristicasContratoInfo::$DS_CONTRATO_SUIGENERIS."'. Algumas validações foram desativadas.<br>");
		}
		$NAOValidaDadosComplementares = $isTQ || $isapost || $isSUiGeneres;  
		if(!$isAdesaoSAD){			
			if(!$NAOValidaDadosComplementares){
				$cdGestor = $this->cdPessoaGestor;
				$cdFiscal = $this->cdPessoaFiscal;
								
				if(isAtributoValido($cdGestor)){
					$verresponsavel = true;
					$colecaoPessoa[] = $cdGestor;
				}
				if(isAtributoValido($cdFiscal)){
					$verresponsavel = true;
					$colecaoPessoa[] = $cdFiscal;
				}
				
				if($verresponsavel){
					$filtropessoa = new filtroManterPessoa(false);
					$filtropessoa->cd = $colecaoPessoa;
					$dbpessoa = new dbpessoa();
					$colecao = $dbpessoa->consultarTelaConsulta($filtropessoa);
					if(isColecaoVazia($colecao)){
						throw new excecaoConsultaVazia("Consulta de gestor e fiscal do contrato não pode ser vazia!");
					}					
				
					if(sizeof($colecao)>2){
						throw new excecaoAtributoInvalido("Consulta de gestor e fiscal não deve retornar mais que 2 registros.");
					}
						
					foreach ($colecao as $registrobanco){
						//so valida o doc do fiscal porque eh o que o remessa TCE exige
						$vopessoa = new vopessoa();
						$vopessoa->getDadosBanco($registrobanco);
						$cd = $vopessoa->cd;
						$numdoc = $vopessoa->doc;
						$isdocGestor = $cd == $cdGestor; 
						/*if($isdocGestor){
							$retorno["Doc.Gestor"] = $numdoc;
						}else{
							$retorno["Doc.Fiscal"] = $numdoc;
						}*/
						
						if(!$isdocGestor){							
							$retorno["Doc.Fiscal"] = $numdoc;
						}
					}
				}				
				
				$retorno["Gestor"] = $cdGestor;
				$retorno["Fiscal"] = $cdFiscal;
				
				/*if(!$isprioridadebaixa){
					$retorno["Fiscal"] = $this->cdPessoaFiscal;
				}else{
					echoo("Demanda Prioridade BAIXA. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
					$vodemanda->setMsgComplementarRetornoTela("Prioridade demanda BAIXA: inclusão de fiscal não validada!", false);				
				}*/
			}
		}
								
		dbContratoInfo::validarAutorizacaoBIDProfisco($this);
		
		$retorno = $this->getValoresAtributosObrigatoriosPorEntidade($retorno);
		
		return $retorno;
	}
	
	static function getVOContratoInfoDeUmVoContrato($vocontrato){
		$retorno = new voContratoInfo();
		//$vocontrato = new vocontrato();		
		$retorno->cdContrato = $vocontrato->cdContrato;
		$retorno->anoContrato = $vocontrato->anoContrato;
		$retorno->tipo = $vocontrato->tipo;
		$retorno->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$retorno->sqEspecie = 1;
	
		return $retorno;
	}
	
	/**
	 * registrobanco serve somente pra completar as informacoes, quando existir
	 * @param array $registrobanco
	 * @return vocontrato
	 */
	function getVOContrato($registrobanco = null, $forcarMATER=true){
		$retorno = new vocontrato();
		$retorno->cdContrato = $this->cdContrato;
		$retorno->anoContrato = $this->anoContrato;
		$retorno->tipo = $this->tipo;
		if($registrobanco != null){
		    $retorno->getDadosBanco($registrobanco);
			//echo "nao eh nulo " . $registrobanco[vocontrato::$nmAtrVlMensalContrato];
			$retorno->vlMensal = $registrobanco[vocontrato::$nmAtrVlMensalContrato];
			$retorno->cdModalidadeLic = $registrobanco[voProcLicitatorio::$nmAtrCdModalidade];
			if(!isAtributoValido($retorno->cdModalidadeLic)){
				$retorno->cdModalidadeLic = $registrobanco[vocontrato::$nmAtrCdModalidadeProcessoLicContrato];
			}
		}
		
		if($forcarMATER){
		    $retorno->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		    $retorno->sqEspecie = 1;
		}
		/*else{
		    $retorno->sqEspecie = null;
		}*/		
		
		return $retorno;
	}
	
	function getDadosRegistroBanco($registrobanco){
		$this->vopl->getDadosBanco($registrobanco);
		$this->voarp->getDadosBanco($registrobanco);		
		//as colunas default de voentidade sao incluidas pelo metodo getDadosBanco do voentidade
		$this->cdContrato = $registrobanco[self::$nmAtrCdContrato];
		$this->anoContrato  = $registrobanco[self::$nmAtrAnoContrato];
		$this->tipo  = $registrobanco[self::$nmAtrTipoContrato];
		$this->cdAutorizacao  = $registrobanco[self::$nmAtrCdAutorizacaoContrato];
		$this->obs = $registrobanco[self::$nmAtrObs];
		$this->dtProposta = $registrobanco[self::$nmAtrDtProposta];		 
		$this->dtLimiteContrato = $registrobanco[self::$nmAtrDtLimiteContratacao];
		$this->dtBaseReajuste = $registrobanco[self::$nmAtrDtBaseReajuste];
		$this->indiceReajuste = $registrobanco[self::$nmAtrIndiceReajuste];
		
		$this->inTemGarantia = $registrobanco[self::$nmAtrInTemGarantia];
		$this->tpGarantia = $registrobanco[self::$nmAtrTpGarantia];
		
		$this->cdClassificacao = $registrobanco[self::$nmAtrCdClassificacao];
		$this->cdClasseObjeto = $registrobanco[self::$nmAtrCdClasseObjeto];
		$this->inCredenciamento = $registrobanco[self::$nmAtrInCredenciamento];
		$this->inSeraProrrogado = $registrobanco[self::$nmAtrInSeraProrrogado];
		$this->inMaoDeObra = $registrobanco[self::$nmAtrInMaoDeObra];
		$this->cdPessoaGestor = $registrobanco[self::$nmAtrCdPessoaGestor];
		$this->cdPessoaFiscal = $registrobanco[self::$nmAtrCdPessoaFiscal];
		$this->inEscopo = $registrobanco[self::$nmAtrInEscopo];
		$this->inVariosItens = $registrobanco[self::$nmAtrInVariosItens];
		$this->inPrazoProrrogacao = $registrobanco[self::$nmAtrInPrazoProrrogacao];
		$this->inEstudoTecnicoSAD = $registrobanco[self::$nmAtrInEstudoTecnicoSAD];
		$this->inPendencias = $registrobanco[self::$nmAtrInPendencias];
		$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
		$this->SEIContratoSubstituto = $registrobanco[self::$nmAtrSEIContratoSubstituto];		
		$this->cdContratoEfisco = $registrobanco[self::$nmAtrCdContratoEfisco];
		$this->anoContratoEfisco = $registrobanco[self::$nmAtrAnoContratoEfisco];
		$this->ugContratoEfisco = $registrobanco[self::$nmAtrUGContratoEfisco];
		$this->contratoPEIntegrado = $registrobanco[self::$nmAtrContratoPEIntegrado];
		$this->emailsAlternativosGestao = $registrobanco[self::$nmAtrEmailsAlternativosGestao];
		
		$this->plContratacaoPNCP = $registrobanco[self::$nmAtrPlContratacaoPNCP];
		$this->contratoPNCP = $registrobanco[self::$nmAtrContratoPNCP]; 
		$this->cdPlContratacaoPNCP = $registrobanco[self::$nmAtrCdPlContratacaoPNCP];
		$this->cdPlContratacaoRemessaTCE = $registrobanco[self::$nmAtrCdPlContratacaoRemessaTCE];
		
		$this->anoPlContratacaoPNCP = $registrobanco[self::$nmAtrAnoPlContratacaoPNCP];
		$this->cdContratoPNCP = $registrobanco[self::$nmAtrCdContratoPNCP];
		$this->anoContratoPNCP = $registrobanco[self::$nmAtrAnoContratoPNCP];
		
		$this->procLicitatorio = $registrobanco[self::$nmAtrProcLicitatorio];
		$this->orgaoPL = $registrobanco[self::$nmAtrPLOrgao];
		$this->cdOrgaoPL = $registrobanco[self::$nmAtrCdPLOrgaoSetor];
		
		$this->cdModalidadePLTCE = $registrobanco[self::$nmAtrCdModalidadePLTCE];
		$this->cdRegramentoPL = $registrobanco[self::$nmAtrCdRegramentoPL];
		
		$this->cdPessoaContratada = $registrobanco[self::$nmAtrCdPessoaContratada];
		$this->cdOrgaoInterveniente = $registrobanco[self::$nmAtrCdOrgaoInterveniente];
				
	}

	function getDadosFormulario($validarPL=true){
		$docContratada = @$_POST[vopessoa::$ID_DOC_DADOS_CONTRATADA];
		if(isAtributoValido($docContratada)){
			$this->cdDocPessoaContratada = documentoPessoa::getNumeroDocSemMascara($docContratada);
		}
		
		$this->vopl->getDadosFormulario();
		$this->voarp->getDadosFormulario();
		$cdorgao = $this->voarp->cdOrgaoGestor;
		if($cdorgao == constantes::$CD_OPCAO_NENHUM_INTEIRO){
			$this->voarp->cd = $this->voarp->ano = $cdorgao; 
		}
				
		$this->cdContrato = @$_POST[self::$nmAtrCdContrato];
		$this->anoContrato  = @$_POST[self::$nmAtrAnoContrato];
		$this->tipo  = @$_POST[self::$nmAtrTipoContrato];
		$this->cdAutorizacao  = @$_POST[self::$nmAtrCdAutorizacaoContrato];
		$this->obs = @$_POST[self::$nmAtrObs];
		$this->dtProposta = @$_POST[self::$nmAtrDtProposta];
		$this->dtLimiteContrato = @$_POST[self::$nmAtrDtLimiteContratacao];
		$this->dtBaseReajuste = @$_POST[self::$nmAtrDtBaseReajuste];
		$this->indiceReajuste = @$_POST[self::$nmAtrIndiceReajuste];
		
		$this->inTemGarantia = $_POST[self::$nmAtrInTemGarantia];
		$this->tpGarantia = $_POST[self::$nmAtrTpGarantia];
		
		$this->cdClassificacao = $_POST[self::$nmAtrCdClassificacao];
		$this->cdClasseObjeto = $_POST[self::$nmAtrCdClasseObjeto];
		$this->inCredenciamento = $_POST[self::$nmAtrInCredenciamento];
		$this->inSeraProrrogado = $_POST[self::$nmAtrInSeraProrrogado];
		$this->inMaoDeObra = $_POST[self::$nmAtrInMaoDeObra];		
		$this->cdPessoaGestor = $_POST[self::$nmAtrCdPessoaGestor];
		$this->cdPessoaFiscal = $_POST[self::$nmAtrCdPessoaFiscal];
		$this->inEscopo = $_POST[self::$nmAtrInEscopo];
		$this->inVariosItens = $_POST[self::$nmAtrInVariosItens];
		$this->inPrazoProrrogacao = $_POST[self::$nmAtrInPrazoProrrogacao];
		$this->inEstudoTecnicoSAD = $_POST[self::$nmAtrInEstudoTecnicoSAD];
		$this->inPendencias = $_POST[self::$nmAtrInPendencias];
		if(is_array($this->inPendencias)){
			$this->inPendencias = static::getArrayComoStringCampoSeparador($this->inPendencias);
		}
		$this->inCaracteristicas = $_POST[self::$nmAtrInCaracteristicas];
		if(is_array($this->inCaracteristicas)){
			$this->inCaracteristicas = static::getArrayComoStringCampoSeparador($this->inCaracteristicas);
		}
		
		$this->SEIContratoSubstituto = formatarSEI($_POST[self::$nmAtrSEIContratoSubstituto], false); 
		$this->setCodigoContratoEfiscoFormulario(self::$nmAtrCdContratoEfisco);
		
		$this->contratoPEIntegrado = $_POST[self::$nmAtrContratoPEIntegrado];
		$this->emailsAlternativosGestao = $_POST[self::$nmAtrEmailsAlternativosGestao];
		$this->emailsAlternativosGestao = formataEmail($this->emailsAlternativosGestao);

		$this->plContratacaoPNCP = $_POST[self::$nmAtrPlContratacaoPNCP];
		$this->contratoPNCP = $_POST[self::$nmAtrContratoPNCP];
		$this->cdPlContratacaoPNCP = $_POST[self::$nmAtrCdPlContratacaoPNCP];
		$this->cdPlContratacaoRemessaTCE = $_POST[self::$nmAtrCdPlContratacaoRemessaTCE];
		$this->anoPlContratacaoPNCP = $_POST[self::$nmAtrAnoPlContratacaoPNCP];
		$this->cdContratoPNCP = $_POST[self::$nmAtrCdContratoPNCP];
		$this->anoContratoPNCP = $_POST[self::$nmAtrAnoContratoPNCP];
		
		$this->procLicitatorio = $_POST[self::$nmAtrProcLicitatorio];		
		$this->orgaoPL = $_POST[self::$nmAtrPLOrgao];
		if(isAtributoValido($this->orgaoPL)){
			$this->cdOrgaoPL = $_POST[self::$nmAtrCdPLOrgaoSetor];
			$this->cdPessoaContratada = $_POST[self::$nmAtrCdPessoaContratada];
		}else{
			$isExclusao = getFuncaoOperacaoHTMLGETPOST() == constantes::$CD_FUNCAO_EXCLUIR;
			if(!$isExclusao){
				setProcLiciContratoINFOFormatado($this,$validarPL, false);			
			}
		}
				
		$this->cdModalidadePLTCE = $_POST[self::$nmAtrCdModalidadePLTCE];
		$this->cdRegramentoPL = $_POST[self::$nmAtrCdRegramentoPL];		
		
		$interveniente = $_POST[self::$nmAtrCdOrgaoInterveniente];
		$this->cdOrgaoInterveniente = $interveniente;
		if(!isAtributoValido($interveniente)){
			$interveniente = $_POST[select::getIDCheckExceto(self::$nmAtrCdOrgaoInterveniente)];
			$this->cdOrgaoInterveniente = $interveniente;			
			//throw new excecaoAtributoInvalido("Aqui valor:" . $interveniente);
		}
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}
	
	function geDadosFormularioInterveniente($nmatributo){
		$interveniente = $_POST[$nmatributo];
		$this->cdOrgaoInterveniente = $interveniente;
		if(!isAtributoValido($interveniente)){
			$interveniente = $_POST[select::getIDCheckExceto($nmatributo)];
			$this->cdOrgaoInterveniente = $interveniente;
		}		
	}
		 
	function toString(){
		/*$retorno.= $this->ano;
		$retorno.= "," . $this->tipo;
		$retorno.= "," . $this->cd;*/
		return formatarCodigoContrato($this->cdContrato, $this->anoContrato, $this->tipo);
	}

	function getValorChavePrimaria(){
		return $this->anoContrato
		. CAMPO_SEPARADOR
		. $this->cdContrato
		. CAMPO_SEPARADOR
		. $this->tipo
		. CAMPO_SEPARADOR
		. $this->sqHist;
		}

	function getChavePrimariaVOExplode($array){
		$this->anoContrato = $array[0];
		$this->cdContrato = $array[1];
		$this->tipo = $array[2];
		$this->sqHist = $array[3];
	}
	
	function getMensagemComplementarTelaSucesso(){
		$retorno = "Contrato : " . formatarCodigoContrato($this->cdContrato, $this->anoContrato, $this->tipo);
		return $retorno; 
	}
	
	static function getOperacaoFiltroCdAutorizacaoOR_AND($colecaoAutorizacao, $InOR_AND = null){
		//valor default
		if($InOR_AND == null){
			$InOR_AND = constantes::$CD_OPCAO_OR;
		}
		
		$parametroMetodoEspecifico = dominioAutorizacao::getColecaoCdAutorizacaoInterface($colecaoAutorizacao, $InOR_AND);
		$operador = " IN ";
		$parametroComparacao = " (" . getSQLStringFormatadaColecaoIN($parametroMetodoEspecifico, false) . ")";
		if($InOR_AND == constantes::$CD_OPCAO_AND){
			$operador = " = ";
			$parametroComparacao = $parametroMetodoEspecifico;
		}
		//var_dump($parametroMetodoEspecifico);
		
		$retorno = " $operador $parametroComparacao";
		;
		
		return $retorno;
		
	}
	
	static function getTextoAlertaManifestacaoSAD(){
		$retorno .=	"ATENÇÃO: contrato exige apreciação da SAD. Verifique se é caso também de envio à PGE.";
	
		return $retorno;
	}
	
	static function getTextoAlertaContratoLocação(){
		$retorno .=	"ATENÇÃO: Contratos de locação de imóvel NÃO se submetem ao art. 57, II, lei 8666/93.";
		$retorno .= " Tais contratos vão para a SAD em qualquer situação de RENOVAÇÃO/PRORROGAÇÃO,";
		$retorno .=	" inclusive exige-se laudo de avaliação a cada 5 anos (60meses, art6, par 2, da portaria),";
		$retorno .=	" de acordo com a portaria 1.116/2016. Em se tratando de REAJUSTE, é dispensável o envio à SAD (art 7, da mesma portaria).";
		
		return $retorno;		
	}
	
	static function getTextoAlertaContratoMaodeObra(){
		$retorno .=	"ATENÇÃO: O art. 3º da Lei Estadual nº 12.525/2003 impõe a fixação de garantia de execução em 5% (cinco por cento) do valor global do contrato.";	
		return $retorno;
	}

	static function getTextoAlertaContratoCredenciamento(){
		$retorno .=	"ATENÇÃO: Contratos de credenciamento NÃO EXIGEM aprovação da PGE (art. 1, par 5, do Decreto Estadual n 37.271/11)"; 
		$retorno .=	" e SAD (art. 5, VI, Decreto Estadual n 42.048/15), salvo a minuta, na fase do edital.";

		
		return $retorno;
	}
	
	function setCodigoContratoEfiscoValido($contratoEfisco, $lavantaExcecao=true){
		$arrayTemp = self::getArrayCodigoContratoEfiscoValido($contratoEfisco, $lavantaExcecao);
		$this->cdContratoEfisco = $arrayTemp[1];
		$this->anoContratoEfisco = $arrayTemp[2];
		$this->ugContratoEfisco = $arrayTemp[3];		
	}
	
	static function getArrayCodigoContratoEfiscoValido($contratoEfisco, $lavantaExcecao=true){
		$contratoEfisco = trim($contratoEfisco);
		$retorno = true;
		if(isAtributoValido($contratoEfisco)){
			//00038/2022-SEFAZ-PE-150101
			//002.2019.SEFAZ.001
			$isformatoempenho = existeStr1NaStr2("-", $contratoEfisco);
			
			$arrayTemp = explode("/", $contratoEfisco);
			$cd = $arrayTemp[0];
			$ano = $arrayTemp[1];
			$ug = $arrayTemp[2];
				
			if(!$isformatoempenho){
				if(!isNumero($cd) || !isNumero($ano) || !isNumero($ug)){
					if($lavantaExcecao){
						throw new excecaoAtributoInvalido(STATIC::getMSG_ALERTA_FORMATO_CONTRATOEFISCO());
					}
					$retorno = false;
				}
			}else{				
				//verifica o formato inserido
				if(isAtributoValido($ano)){
					//00001/2022-ENCARGOS-SEFAZ-290301
					//00025/2022-SEFAZ-PE-150101
					$arrayTemp = explode("-", $ano);
					$ano = $arrayTemp[0];
					$ug = $arrayTemp[sizeof($arrayTemp)-1];
				}else{
					$retorno = false;
				}				
			}
								
		}else{
			$retorno = false;
		}
		$retornoArr[] = $retorno;
		$retornoArr[] = $cd;
		$retornoArr[] = $ano;
		$retornoArr[] = $ug;
		
		return $retornoArr;		
	}
	
	static function isCodigoContratoEfiscoValido($contratoEfisco, $lavantaExcecao=true){
	    $array = static::getArrayCodigoContratoEfiscoValido($contratoEfisco, $lavantaExcecao);
	    return $array[0];
	}
	
	function setChaveContratoInfoFromString($strcontrato){
		$arrayTemp = explode(" ", $strcontrato);
		$tipo = $arrayTemp[0];
		if(!($tipo == dominioTipoContrato::$DS_TIPO_CONTRATO || $tipo == dominioTipoContrato::$DS_TIPO_PROFISCO)){
			throw new excecaoAtributoInvalido("Codigo contrato invalido: $strcontrato");
		}else{
			if($tipo == dominioTipoContrato::$DS_TIPO_CONTRATO){
				$cdtipo = dominioTipoContrato::$CD_TIPO_CONTRATO;
			}else{
				$cdtipo = dominioTipoContrato::$CD_TIPO_PROFISCO;
			}			 
		}
		
		$arrayTemp = explode("/", $arrayTemp[1]);
		$cd = $arrayTemp[0];
		$ano = $arrayTemp[1];		
		if(!isNumero($cd) || !isNumero($ano)){
			throw new excecaoAtributoInvalido("Cd e Ano contrato invalido: CD $cd e ANO $ano");
		}		
		
		$this->cdContrato = $cd;
		$this->anoContrato = $ano + 2000;		
		$this->tipo = $cdtipo;
	}
	
	
	function setCodigoContratoEfiscoFormulario($idForm){
		$contratoEfisco = getAtributoHTMLGETouPOST($idForm);
		$this->setCodigoContratoEfiscoValido($contratoEfisco);
	}
		
	function getCodigoContratoEfisco($somentecodigo=false){		
		if(isAtributoValido($this->anoContratoEfisco) && isAtributoValido($this->cdContratoEfisco)){
			$contratoefisco = complementarCharAEsquerda($this->cdContratoEfisco, "0", 5) . "/" . $this->anoContratoEfisco;
			if(!$somentecodigo){
				if(isAtributoValido($this->ugContratoEfisco)){
					$contratoefisco .= "-" . dominioTipoContrato::getDescricaoStatic($this->ugContratoEfisco, dominioTipoContrato::getColecaoDSContratoEfisco()) . "-" . $this->ugContratoEfisco;
				}else{
					$contratoefisco .= "-" . dominioTipoContrato::getDescricaoStatic($this->tipo, dominioTipoContrato::getColecaoDSContratoEfisco());
				}
			}else{
				if(isAtributoValido($this->ugContratoEfisco)){
					$contratoefisco .= "/" . $this->ugContratoEfisco;
				}				
			}
		}
		
		return $contratoefisco;
	}
	
	static function getMSG_ALERTA_FORMATO_CONTRATOEFISCO(){
		return "Formato do Contrato Efisco inválido. " . static::$MSG_FORMATO_CONTRATOEFISCO;		
	}
	
	function getArrayAtributosFiltroListar($filtro){
		$chave = getAtributoHTMLGETouPOST("chave");
		if(isAtributoValido($chave)){
			$vocontratoinfo = new voContratoInfo();
			$vocontratoinfo->getVOExplodeChave();
			$vosessao = $vocontratoinfo;
			//$filtro = new filtroManterContratoInfo();
			$filtro->anoContrato = $vocontratoinfo->anoContrato;
			$filtro->cdContrato = $vocontratoinfo->cdContrato;
			$filtro->tipoContrato = $vocontratoinfo->tipo;
		}
		//var_dump($vosessao);
		return isContratoValido($vosessao);
	}
	
	function isContratoValido() {
	    $voContrato = $this->getVOContrato(null, false);
	    $retorno = $voContrato != null && $voContrato->isContratoValido();
	    return $retorno;
	}	
	
	function getDtBaseReajuste(){
	    $retorno = $this->dtBaseReajuste;
	    if(!isAtributoValido($retorno)){
	        $retorno = $this->dtProposta;
	    }
	    return $retorno;
	}
	
	function setDadosContratoPNCPFormatado($plPNCP=null){
	    //$vocontratoinfo = new voContratoInfo();
	    if(!isAtributoValido($plPNCP)){
	        $plPNCP = $this->plContratacaoPNCP;
	    }
	    if(isAtributoPNCPValido($plPNCP)){
	        /** 0 - cnpj
	         * 1 - categoria
	         * 2 - numero
	         * 3 - ano*/
	        $array = getArrayDadosPorNumeroPNCP($plPNCP);
	        $this->cdPlContratacaoPNCP = $array[2];
	        $this->anoPlContratacaoPNCP = $array[3];
	    }
	    $contratoPNCP = $this->contratoPNCP;
	    if(isAtributoPNCPValido($contratoPNCP)){
	        /** 0 - cnpj
	         * 1 - categoria
	         * 2 - numero
	         * 3 - ano*/
	        $array = getArrayDadosPorNumeroPNCP($contratoPNCP);
	        $this->cdContratoPNCP = $array[2];
	        $this->anoContratoPNCP = $array[3];
	    }
	}
	
	function validaCNPJ(){
	    $contratoPNCP = $this->contratoPNCP;
	    if(isAtributoValido($contratoPNCP)){
	        $cnpjTermo = acessoSistemasExternos::getCNPJPorContrato($this);
	        $cnpjPNCP = getCNPJPorNumeroContratoPNCP($contratoPNCP);
	        if($cnpjTermo != $cnpjPNCP){
	            $cnpjTermoForm = documentoPessoa::getNumeroDocFormatado($cnpjTermo, true);
	            $cnpjPNCPForm = documentoPessoa::getNumeroDocFormatado($cnpjPNCP, true);
	            
	            $message = "CNPJ do termo '$cnpjTermoForm' difere daquele registrado para a SEFAZ '$cnpjPNCPForm' em relação à fonte de recurso.";
	            throw new excecaoGenerica($message);
	        }
	    }
	}
	
	function getNmImagemLogoSuperior(){
	    return constantes::$NM_IMAGEM_LOGO_SISTEMA_VERMELHO;
	}
	
	function isPublicacaoDOE(){
	    return $this->cdRegramentoPL == dominioLeiRegramentoPL::$CD_LEI_8666;
	}
	
}
?>