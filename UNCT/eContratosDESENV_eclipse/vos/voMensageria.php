<?php
include_once(caminho_lib . "voentidade.php");
include_once(caminho_funcoes."alertas/alertas.php");
include_once(caminho_funcoes."alertas/Biblioteca_alertas.php");
include_once(caminho_funcoes."mensageria/dominioTipoMensageria.php");
include_once(caminho_funcoes."mensageria/dominioCaracteristicasMensageria.php");

class voMensageria extends voentidade {
	
    static $COOKIE_ALERTA_CONTRATO_EMERGENCIAL = "COOKIE_ALERTA_CONTRATO_EMERGENCIAL"; 
    static $CD_FUNCAO_DETALHAR_ULTIMA_MENSAGERIA = "FuncaoDetalharUltMensageria";
	static $IN_EXIBIR_ERROS = true;
	static $ATIVADO_LETREIRO = false;
	static $MSG_TEMPORARIA_LETREIRO = "Todos voces sao relevantes. A GEAC nao é indiferente a ninguem. Sejam felizes!";
	
	static $MSG_ALERTA_INCLUSAO_AUTOMATICA = "Alerta incluído automaticamente";
		 
	static $EXCELENTISSIMO_SR_DOUTOR = "Excelentíssimo Senhor Doutor Administrador";
	static $MSG_INFORMAR_SUPORTE = "Informe ao Excelentíssimo Senhor Doutor Administrador (teclar 'ctrl+f5' pode ajudar...).";
	static $MSG_CONFIRMACAO_SIM_NAO = "Clique em 'OK' para 'SIM', e em 'Cancelar' para 'NAO'";
	static $MSG_CONFIRMACAO_EXCLUSAO_VARIOS = "Deseja de fato excluir múltiplos registros?";
	static $MSG_INCLUSAO_VARIOS_EMAILS = "Para economizar espaço, insira o domínio de email apenas no primeiro registro, se todos forem iguais.";
	static $DS_RESPONSABILIDADE_CAMPO_OBR = "<b>*Assumo a responsabilidade de não incluir os campos obrigatórios.</b>";	
	static $MSG_IN_VERIFICAR_SERA_PRORROGADO = "Verifique a fundamentação legal da prorrogação do contrato, e se o contrato admite prorrogação.";
	static $MSG_SEM_DEMANDA_ECONTI = "SEM 'SEI' SUBSTITUTO e SEM DEMANDA ECONTI";
	static $MSG_SEM_DEMANDA_ECONTI_SEI_SUBST = "COM CONTRATO SUBSTITUTO NÃO ASSINADO";
	static $MSG_GESTAO_URGENTE =	"*** REQUER GESTÃO URGENTE.";
	static $MSG_SOLICITACAO_CADASTRO_NO_SISTEMA =	"Solicite o cadastro para o Excelentíssimo Senhor Doutor Administrador.";
	static $MSG_SEI_VARIOS_CONTRATOS = "Há mais de um MATER associado ao SEI informado. Confirme se a demanda está relacionada ao contrato correto!";
	
	static $MSG_FORMATACAO_PL = "Para os PLs da SEFAZ, o formato deve seguir o exemplo 0013.2018.CPLI.PE.0009.SEFAZ-PE";
	static $MSG_PAAP_RESCISAO_UNILATERAL = "Para rescisão unilateral, necessário PAAP prévio, nos termos do Boletim PGE 08.2019!";
	
	//ativa o envio da mensageria para a UNCT
	static $ATIVADO = true;
	//ativa o envio do email do relatorio diario ANALISTAS
	static $ENVIAR_EMAIL_RELATORIO_DIARIO = true;
	//disparo de mensagem por pesquisa de satisfacao realizada
	static $ENVIAR_EMAIL_PESQUISA_REALIZADA = true;
	//ativa o envio do email da mensageria ao gestor apenas para a UNCT
	static $ENVIAR_EMAIL_GESTOR_UNCT = true;
	//ativa o envio do email da mensageria ao gestor
	static $ENVIAR_EMAIL_GESTOR_CONTRATO = true;
	static $ENVIAR_EMAIL_ALTA_GESTAO = true;
	static $ENVIAR_EMAIL_TRAMITACAO_DEMANDA = true;
	//ativa o envio do email para teste permitindo o envio de mais de um email por dia
	static $IN_VERIFICAR_FREQUENCIA = "S";
	static $IMPRIMIR_MENSAGEM_SE_CONSULTA_VAZIA = true;
	
	static $NUM_DIAS_FREQUENCIA_MAIL_PADRAO = 10;
	static $NUM_DIAS_FREQUENCIA_MAIL_PADRAO_CONVENIO = 25;
	static $NUM_DIAS_CONTRATOS_A_VENCER = 45;
	static $NUM_DIAS_CONTRATOS_A_VENCER_IMPRORROGAVEIS = 180;
	static $NUM_DIAS_SEM_RESPOSTA_INFORMAR_GESTOR = 90;
	static $NUM_DIAS_SEM_RESPOSTA_INFORMAR_SAFI = 60;
	static $NUM_DIAS_SEM_RESPOSTA_INFORMAR_SCI = 30;
	static $NUM_DIAS_AVISO_ENCERRAMENTO_CONTRATO_PADRAO = 15;
	static $NUM_DIAS_AVISO_ENCERRAMENTO_URGENTE = 15;
	static $NUM_DIAS_AVISO_ENCERRAMENTO_CONTRATO_CRITICO = 7;
	static $NUM_MSGS_MAX_NAO_RESPONDIDAS = 7;
	
	static $nmCOLDhUltimoEnvio = "nmCOLDhUltimoEnvio";
	
	static $nmAtrSq = "msg_sq";
	static $nmAtrAnoContrato  = "ct_exercicio";
	static $nmAtrCdContrato  = "ct_numero";
	static $nmAtrTipoContrato =  "ct_tipo";
	
	static $nmAtrTipo = "msg_tipo";
	static $nmAtrDtInicio = "msg_dt_inicio";
	static $nmAtrDtFim = "msg_dt_fim";
	static $nmAtrInHabilitado = "msg_in_habilitado";
	static $nmAtrNumDiasFrequencia = "msg_num_dias_frequencia";
	static $nmAtrSEIProrrogacao = "msg_SEIProrrog";
	static $nmAtrInCaracteristicas =  "msg_in_caracteristicas";
	
	static $nmAtrObs = "msg_obs";	
			
	var $sq;
	var $vocontratoinfo;
	var $dtInicio;
	var $dtFim;
	var $inHabilitado;
	var $tipo;
	var $SEIProrrogacao;
	var $numDiasFrequencia;
	var $inCaracteristicas;
	var $obs;	
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct1 ($arrayChave);
		$this->temTabHistorico = true;
				
		$arrayAtribInclusaoDBDefault = array (
				self::$nmAtrSq,
				self::$nmAtrDhInclusao,
				self::$nmAtrDhUltAlteracao,
				
		);
		$this->setaAtributosRemocaoEInclusaoDBDefault($arrayAtribRemover, $arrayAtribInclusaoDBDefault);		
		$this->vocontratoinfo = new voContratoInfo();
	}
	public static function getTituloJSP() {
		return "MENSAGERIA";
	}
	public static function getNmTabela() {
		return "mensageria";
	}
	public static function getNmClassProcesso() {
		return "dbMensageria";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		/*$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;
		$query .= " AND " . $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;*/
		
		return $query;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrSq,
		);
		
		return $retorno;
	}
	static function getAtributosFilho() {
		$array1 = static::getAtributosChavePrimaria();
				
		$array2 = array (
				self::$nmAtrAnoContrato,
				self::$nmAtrCdContrato,				
				self::$nmAtrTipoContrato,
				
				self::$nmAtrTipo,
				self::$nmAtrDtInicio,
				self::$nmAtrDtFim,
				self::$nmAtrInHabilitado,
				self::$nmAtrNumDiasFrequencia,
				self::$nmAtrSEIProrrogacao,
		        self::$nmAtrInCaracteristicas,
				self::$nmAtrObs,
		);		
		$retorno = array_merge($array1, $array2);		
		
		return $retorno;
	}
	function getDadosRegistroBanco($registrobanco) {
		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->vocontratoinfo->getDadosRegistroBanco($registrobanco);
		
		$this->dtInicio = $registrobanco[self::$nmAtrDtInicio];		
		$this->dtFim = $registrobanco[self::$nmAtrDtFim];
		$this->inHabilitado = $registrobanco[self::$nmAtrInHabilitado];
		$this->tipo = $registrobanco[self::$nmAtrTipo];
		$this->numDiasFrequencia = $registrobanco[self::$nmAtrNumDiasFrequencia];
		$this->SEIProrrogacao = $registrobanco[self::$nmAtrSEIProrrogacao];
		$this->obs = $registrobanco[self::$nmAtrObs];
		$this->inCaracteristicas = $registrobanco[self::$nmAtrInCaracteristicas];
	}
	function getDadosFormulario() {
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->vocontratoinfo->getDadosFormulario(false);
		
		$this->dtInicio = @$_POST[self::$nmAtrDtInicio];
		$this->dtFim = getCampoRequest(self::$nmAtrDtFim, true);
		
		$this->inHabilitado = @$_POST[self::$nmAtrInHabilitado];
		$this->tipo = @$_POST[self::$nmAtrTipo];
		$this->numDiasFrequencia = @$_POST[self::$nmAtrNumDiasFrequencia];
		$this->SEIProrrogacao = @$_POST[self::$nmAtrSEIProrrogacao];
		$this->obs = @$_POST[self::$nmAtrObs];
		
		$this->inCaracteristicas = static::getAtributoFormCaracteristicasString(self::$nmAtrInCaracteristicas);
				
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString($comContrato=true) {
		$retorno .= "Alerta " . complementarCharAEsquerda($this->sq, "0", constantes::$TAMANHO_CODIGOS);
		if($comContrato){
			$retorno .= ".Contrato:" 
				. formatarCodigoContrato($this->vocontratoinfo->cdContrato, $this->vocontratoinfo->anoContrato, $this->vocontratoinfo->tipo);
		}
		return $retorno;
	}
	function getValorChavePrimaria() {
		$separador = CAMPO_SEPARADOR;
		// $separador = "b";
		return $this->sq . $separador . $this->sqHist;
	}
	function getChavePrimariaVOExplode($array) {		
		$this->sq = $array[0];
		$this->sqHist = $array[1];
	}
	function getMensagemComplementarTelaSucesso() {
		$retorno = "Mensageria: " . $this->toString();
		return $retorno;
	}
	
	/**
	 * funcao usada para listar qq registro que tenha o VOMensageria como origem
	 * ver metodo getArrayAtributosFiltroListarVOEntidade no voentidade
	 * @return NULL[]
	 */
	function getArrayAtributosFiltroListar($filtro){
		$this->getVOExplodeChave();
		$filtro->sq = $this->sq;
		return isAtributoValido($this->sq);
	}
	
	static function getNumDiasAlertaGestorContratosAVencer(){
		return static::$NUM_DIAS_CONTRATOS_A_VENCER_IMPRORROGAVEIS;
	}
	
	static function getMsgHTMLVariosContratosMATER(){
		return getTextoHTMLDestacado("ATENÇÃO: " . static::$MSG_SEI_VARIOS_CONTRATOS, "red", false, "yellow");
	}
	
	static function getMsgTramitacaoIdUserRobo(){
		return 	"[" . constantes::$NM_USUARIO_ROBO . "]:";
	}

	static function getMsgTramitacaoIdUserBatch(){
	    return 	"[" . constantes::$NM_USUARIO_BATCH . "]";
	}
	
	static function getMSGSemIncidenteCadastroPessoaSEI(){
		return vopessoa::$MSG_INCIDENTE_PADRAO . constantes::$DS_OPCAO_NAO_INFORMADO;
	}
	
	static function getMSGIndicacaoSistemasExternos(){
	    $retorno = "<b>Salvo previsão contratual expressa, ou dispensa normativa</b>, o termo deve ser <b>OBRIGATORIAMENTE</b> enviado aos sistemas externos";
	    return $retorno;
	}
	
}
?>