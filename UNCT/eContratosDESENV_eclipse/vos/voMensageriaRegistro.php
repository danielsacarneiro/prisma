<?php
include_once (caminho_lib . "voentidade.php");
include_once (caminho_funcoes . "alertas/Biblioteca_alertas.php");

class voMensageriaRegistro extends voentidade {	
	
	static $nmAtrSq = "sq";
	static $nmAtrSqMensageria = "msg_sq";
			
	var $sq;
	var $sqMensageria;
	
	// ...............................................................
	// Funcoes ( Propriedades e mÃ©todos da classe )
	function __construct($arrayChave = null) {
		parent::__construct1 ($arrayChave);
		$this->temTabHistorico = false;
		
		// retira os atributos padrao que nao possui
		// remove tambem os que o banco deve incluir default
		$arrayAtribRemover = array (
				self::$nmAtrDhInclusao,
				self::$nmAtrCdUsuarioInclusao,
				self::$nmAtrDhUltAlteracao,
		);
		$this->removeAtributos ( $arrayAtribRemover );
		$this->varAtributosARemover = $arrayAtribRemover;
		
		$this->vocontratoinfo = new voContratoInfo();
	}
	public static function getTituloJSP() {
		return "MENSAGERIA REGISTRO";
	}
	public static function getNmTabela() {
		return "msg_registro";
	}
	public static function getNmClassProcesso() {
		return "dbMensageriaRegistro";
	}
	function getValoresWhereSQLChave($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $this->getValoresWhereSQLChaveLogicaSemSQ($isHistorico);
		$query .= " AND " . $nmTabela . "." . self::$nmAtrSq . "=" . $this->sq;
		
		if ($isHistorico)
			$query .= " AND " . $nmTabela . "." . self::$nmAtrSqHist . "=" . $this->sqHist;
		
		return $query;
	}
	function getValoresWhereSQLChaveLogicaSemSQ($isHistorico) {
		$nmTabela = $this->getNmTabelaEntidade ( $isHistorico );
		$query = $nmTabela . "." . self::$nmAtrSqMensageria . "=" . $this->sqMensageria;
		
		return $query;
	}
	static function getAtributosChavePrimaria() {
		$retorno = array (
				self::$nmAtrSq,
				self::$nmAtrSqMensageria,
		);
		
		return $retorno;
	}
	static function getAtributosFilho() {
		$retorno = static::getAtributosChavePrimaria();		
		return $retorno;
	}
	function getDadosRegistroBanco($registrobanco) {
		$this->sq = $registrobanco[self::$nmAtrSq];
		$this->sqMensageria = $registrobanco[self::$nmAtrSqMensageria];
	}
	function getDadosFormulario() {
		$this->sq = @$_POST[self::$nmAtrSq];
		$this->sqMensageria = @$_POST[self::$nmAtrSqMensageria];
		
		//completa com os dados da entidade
		$this->getDadosFormularioEntidade();
	}

	function toString() {
		$retorno .= "Registro" . complementarCharAEsquerda($this->sq, "0", constantes::$TAMANHO_CODIGOS) 
		. ". Alerta:" . complementarCharAEsquerda($this->sqMensageria, "0", constantes::$TAMANHO_CODIGOS);
		
		return $retorno;
	}
	function getValorChavePrimaria() {
		$separador = CAMPO_SEPARADOR;
		$chave = $this->sq
		. $separador
		. $this->sqMensageria;
		// $separador = "b";
		return $chave;
	}
	function getChavePrimariaVOExplode($array) {		
		$this->sq = $array[0];
		$this->sqMensageria = $array[1];
	}
	function getMensagemComplementarTelaSucesso() {
		$retorno = "Registro Mensageria: " . $this->toString();
		return $retorno;
	}
	
	static function getMensagemDemandaEncaminhada($textoParam, $voDemanda){		
		//$voDemanda = new voDemanda();
		$prioridade = $voDemanda->prioridade;		
		$ismonitorada = getAtributoComoBooleano($voDemanda->inMonitorar);
		
		if($ismonitorada){
			$monitorada = '[<b>Monitorada</b>]';
		}
		
		if(isAtributoValido($prioridade)){
			$prioridade = dominioPrioridadeDemanda::getDescricao($prioridade);
			$prioridade = strtoupper($prioridade);
			$prioridade = " (prioridade <b>$prioridade</b>)";
		}
				
		$retorno .= "<br>Prezados,
		<br><br>Informamos a tramitação do processo$prioridade".$monitorada.": $textoParam para as devidas providências</b>.";
		
		$vousu = $voDemanda->voUsuarioInfo;
		if($vousu != null){
			$retorno .= getTextoHTMLNegrito("<br>*Responsável: " . $vousu->name);
		} 
		
		$retorno .= static::getMensagemAtenciosamente($voDemanda); 
	
		return $retorno;
	}
	
	static function getMensagemAtenciosamente($voentidade=null, $msgOrientacao = null, $cdSetor=null, $comPesquisaSatisfacao = false){
		if(isAtributoValido($cdSetor)){
		    $cdSetor = dominioSetor::getDescricao($cdSetor);			
			$cdSetor = "<br>SEFAZ-$cdSetor";
		}
		if($voentidade != null){
			$retorno .= "<br>Mais informações podem ser obtidas no link a seguir: " . getLinkTextoVO("Clique.Aqui", $voentidade);
		}
		
		if(isAtributoValido($msgOrientacao)){
			$retorno .= "<br>$msgOrientacao";
		}				
		
		if($comPesquisaSatisfacao){
		    $link = constantes::getEnderecoServidorFuncoes() . voUsuarioInfo::getNmTabela()
		    ."/pesquisaSatisfacao.php";
		    $link = getLinkTexto(
		            "CLICANDO AQUI!",
		            $link,
		            "",
		            false,
		            true,
		            );	
		    
		    $retorno .= "<br><br>** Responda também nossa pesquisa de satisfação $link.";
		}
		
		$retorno .= "<br><br>**ATENÇÃO: estas informações são confidenciais. Acaso tenha recebido esta mensagem por engano, favor informar.";
		
		$retorno .= "<br><br>Atenciosamente,$cdSetor";	
		
		
		return $retorno;
	}
		
	static function getMensagemAltaGestaoGestor($registro){
		
		$conteudoContratos = getConteudoContratoGestor( array($registro) );
		$vocontrato = getVODeRegistroBanco($registro, new voContratoInfo());
		
		$strdestaque = getTextoHTMLDestacado("prorrogação, substituição ou interrupção");
		$retorno = "Prezado Gestor,";
		$retorno .= "<br><br>Informamos que está pendente de recebimento o processo que trata da continuidade do contrato abaixo, seja ela $strdestaque:";
		$retorno .= "<br><br>$conteudoContratos";
		
		$retorno .= "<br><br>Portanto, <b>faz-se necessária a tramitação do respectivo SEI a esta superintendência</b>, sob pena de interrupção do objeto contratual.";
		
		$retorno .= static::getMensagemAtenciosamente($vocontrato);
	
		return $retorno;
	}
	
	static function getMensagemAltaGestao($conteudoContratos=null){
		
		$retorno = "Prezados,";
		$retorno .= "<br><br>Informamos que, para os contratos abaixo, não constam informações sobre a respectiva continuidade:";
		$retorno .= "<br><br>$conteudoContratos";
		$retorno .= static::getMensagemAtenciosamente();
	
		return $retorno;
	}
	
	static function getMensagemIndicacaoGestorFiscal($registro){
		$fiscal = $registro[voContratoInfo::$IDREQNmPessoaFiscal];
		$gestor = $registro[voContratoInfo::$IDREQNmPessoaGestor];
		
		$conector = "";
		if(isAtributoValido($gestor)){
			$gestor = strtoupper($gestor);
			$str = getTextoHTMLNegrito("GESTOR") . ": $gestor;";			
			$conector = "<br>";
		}
		
		if(isAtributoValido($fiscal)){
			$fiscal = strtoupper($fiscal);
			$str .= $conector . getTextoHTMLNegrito("FISCAL") . ": $fiscal;";
			$conector = "<br>";
		}		
		
		return $str;
	}
	
	static function getMensagemGestor($registro){
		$vomensageria = new voMensageria();
		$vomensageria->getDadosBanco($registro);		
		$vocontratoinfo = $vomensageria->vocontratoinfo;

		$emailPrincipal = email_sefaz::$REMETENTE_PRINCIPAL;
		$emailCopia = email_sefaz::$REMETENTE_CONTRATOS;
	
		$retorno = static::getMensagemPreambulo($registro);
		$cotacoes = ", incluindo as cotações de preços e a anuência da Contratada";
		//$vocontratoinfo = new voContratoInfo();
		if($vocontratoinfo != null && $vocontratoinfo->tipo == dominioTipoContrato::$CD_TIPO_CONVENIO){
			$cotacoes = "";
		}
		
		$retorno .= "<br><br>Havendo interesse pela continuidade, requere-se provocação tempestiva, via SEI, à SEFAZ-".dominioSetor::$DS_SETOR_SUAD.", devidamente instruído com a documentação pertinente$cotacoes.	
		<br><br><b>Não sendo possível nova prorrogação, e persistindo a necessidade da contratação, o gestor deverá solicitar novo processo licitatório
		em tempo hábil, sob pena de encerramento da prestação do serviço</b>.";
		
		$retorno .= static::getMensagemCorpoGeral($vomensageria);
		
		return $retorno;
	}
	 
	static function getMensagemGestorContratoImprorrogavel($registro){
		$vomensageria = new voMensageria();
		$vomensageria->getDadosBanco($registro);

		$emailPrincipal = email_sefaz::$REMETENTE_PRINCIPAL;
		$emailCopia = email_sefaz::$REMETENTE_CONTRATOS;
		 
		$retorno = static::getMensagemPreambulo($registro);
		
		$retorno .= "<br><br>Tendo em vista sua <b>improrrogabilidade</b>, havendo interesse por sua manutenção, requere-se provocação tempestiva, via SEI, à SEFAZ-".dominioSetor::$DS_SETOR_SUAD.",
		pleiteando a abertura de novo processo licitatório.	
		<br><br><b>Excepcionalmente, permite-se a análise extraordinária da manutenção dos serviços, desde que atendidos os requisitos legais.</b>";
		 
		$retorno .= static::getMensagemCorpoGeral($vomensageria);
		 
		return $retorno;
	}

	/**
	 * funcao usada apenas para exigir Ci de prorrogacao na funcao consolidacao
	 * nao sendo usada para geracao de emails de alerta
	 * @param array $registro
	 * @return string
	 */
	static function getMensagemSeiProrrogacao($registro){
		$codigoContrato = getCodigoContratoMensageria($registro);
		
		$dsContrato = "contrato";
		if($vocontratoinfo != null && $vocontratoinfo->tipo != null){
			$dsContrato = dominioTipoContrato::getColecaoInstrumentos()[$vocontratoinfo->tipo];
		}
		
		$data = $registro[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia];
		$data = getTextoHTMLNegrito(getData($data));
		
		$retorno = "<b>Assunto</b>: Continuidade do $dsContrato <b>$codigoContrato</b>";
		$retorno .= "<BR><BR>";
		
		$retorno .= "Prezado gestor,";		
		$retorno .= "<BR><BR>";
		
		$retorno .= "Solicitamos informações referentes à continuidade do $dsContrato $codigoContrato, cuja vigência se encerrará em $data.";
		$retorno .= "<BR><br>";		
		$retorno .= "Havendo interesse por sua continuidade, requer-se provocação tempestiva, via SEI, à <b>SEFAZ-".dominioSetor::$DS_SETOR_SUAD."</b>, devidamente instruída com a documentação pertinente.";
		
		return $retorno;
	}

	static function getMensagemPreambulo($registro){
		$vomensageria = new voMensageria();
		$vomensageria->getDadosBanco($registro);
		$vocontratoinfo = $vomensageria->vocontratoinfo;
		
		$codigoContrato = getCodigoContratoMensageria($registro);		
		
		$dsContrato = "contrato";
		if($vocontratoinfo != null && $vocontratoinfo->tipo != null){
			$dsContrato = dominioTipoContrato::getColecaoInstrumentos()[$vocontratoinfo->tipo];
		}
		
		/*$strMsgData = "que em breve se encerrará";
		$dtFimVigencia = $vomensageria->dtFim;
		if(isAtributoValido($dtFimVigencia)){
			$strMsgData = "cujo monitoramento se encerrará em " . getData($dtFimVigencia);
		}*/
		
		//$strMsgData = ", cujo monitoramento se encerrará em " . voMensageria::getNumDiasAlertaGestorContratosAVencer() . " dias";
		
		$indicacaoGestorFiscal = static::getMensagemIndicacaoGestorFiscal($registro);
		if(isAtributoValido($indicacaoGestorFiscal)){
			$retorno = "<br>$indicacaoGestorFiscal<br>";
		}			

		$retorno .= "<br>Prezado gestor/fiscal,
				<br><br><br>Solicitamos informações referentes à <b>continuidade</b> do $dsContrato <b>$codigoContrato</b>$strMsgData.";
				
		return $retorno;
	}
	
	static function getMensagemCorpoGeral($vomensageria){
		//$vomensageria = new voMensageria();
		$numFrequencia = $vomensageria->numDiasFrequencia;
		//<br><br>A resposta deve ser enviada para o seguinte correio eletrônico: <b><u>$emailPrincipal</u></b>, com cópia para <u>$emailCopia</u> .
		$msgALERTA = getTextoHTMLDestaqueAmarelo("É DE EXTREMA IMPORTÂNCIA indicar, no email em resposta:")
					 . "<br>&nbsp;&nbsp;". getTextoHTMLDestaqueAmarelo("a) se NÃO haverá continuidade, OU;")
				     . "<br>&nbsp;&nbsp;". getTextoHTMLDestaqueAmarelo("b) se a continuidade da contratação se refere a NOVO PROCESSO LICITATÓRIO ou PRORROGAÇÃO CONTRATUAL, quando cabível;")
				     . "<br>&nbsp;&nbsp;". getTextoHTMLDestaqueAmarelo("c) o número do SEI que trata da referida solicitação, e;")		
				     . "<br>&nbsp;&nbsp;". getTextoHTMLDestaqueAmarelo("d) outro assunto pertinente.");
		$msgALERTA = getTextoHTMLDestacado("ATENÇÃO") . ":" . $msgALERTA;
		
		$linkmensageria = getLinkMensageriaJanela($vomensageria->sq);
		
		$retorno = "<br><br>A resposta deve ser enviada para <b><u>TODOS OS CONTATOS</u></b> deste email.
		<br><br><b>Sem prejuízo quanto à responsabilidade referente à gestão contratual própria do setor demandante,
		é imprescindível a resposta deste email, ainda que inexista interesse na prorrogação da prestação dos serviços, para fins de controle e registro desta unidade</b>.
			
		<br><br>$msgALERTA.
		
		<br><br>Caso esta solicitação já tenha sido respondida, <b>favor informar o número do SEI que trata da presente questão</b>.
		<br><br>Na ausência de manifestação, este e-mail será reenviado a cada <b>$numFrequencia dia(s)</b>.";
		

		/*$msgOrient = "<br>Se os responsáveis pelo termo possuirem 'conta' na rede SEFAZ e desejarem informar diretamente ao sistema, basta realizar os passos a seguir:";
		$msgOrient .= "<br>  1. Ao clicar no link acima, selecione o botão '".constantes::$NM_BOTAO_MANUTENCAO."'. Caso não o encontre, responda este email solicitando acesso.";
		$msgOrient .= "<br>  2. Ao ser direcionado à tela de manutenção do registro, clique em 'Alterar'.";
		$msgOrient .= "<br>  3. Altere as informações pertinentes, confirmando ao final.";*/
				
		$retorno .= static::getMensagemAtenciosamente($vomensageria, $msgOrient);		 
				
		return $retorno;
	}
	
	static function getMensagemAssinaturaTermo($vocontrato, $arrayEmailGestor=null){
		try{
			if($arrayEmailGestor == null){
				$arrayEmailGestor = getEmailGestaoContratoArray($vocontrato);
			}
			
			$arrayEmailGestor[] = email_sefaz::$REMETENTE_CHEFE_UNCT;
			//$vocontrato = new vocontrato();			
			$msgConteudo = "<br>Prezado(s),<br><br>Informamos a assinatura do termo ". $vocontrato->getCodigoContratoFormatado(true, true, true, true) . ".";
			
			$msgConteudo .= static::getMensagemAtenciosamente($vocontrato);
		
			//enviarEmail($assuntoParam, $mensagemParam, $enviarEmail=true, $listaEmail=null,$remetente = null, $levantarExcecao=false, $indicarEmailDestino=false) {
			$msgAux = "<br>".enviarEmail(constantes::$nomeSistema . "-AVISO DE ASSINATURA de termo.", $msgConteudo, voMensageria::$ENVIAR_EMAIL_GESTOR_CONTRATO, $arrayEmailGestor, null, true, true);			
		}catch(Exception $ex){
			$msgAux = "Erro ao enviar e-mail de assinatura. " . $ex->getMessage();
		}
		return $msgAux;
	}
	
	static function getMensagemPadraoAlteracaoUsuExterno($vomensageria, $vousuinfo = null){
		if($vousuinfo == null){
			$vousuinfo = getVOUsuarioInfoLogado();
		}		
		$msgConteudo = "<br>Prezado,<br><br>Informamos a alteração, por meio do usuário EXTERNO, da entidade ". $vomensageria->getMensagemRetornoTelaSucesso() . ".";
	
		$msgConteudo .= "<br>" . getLinkTextoVO("Link.opcional", $vomensageria);
	
		$msgAux = "<br>".enviarEmail(constantes::$nomeSistema . "-AVISO DE ALTERAÇÃO POR USUÁRIO EXTERNO.", $msgConteudo, true, array(email_sefaz::$REMETENTE_GERENTE_GEAC), null, true, true);
				
		return $msgAux;
	}
	
	/**
	 * 
	 * @param voDemanda|voDemandaTramitacao $vo
	 * @param string|int $cdUsuarioAtual
	 * @param string $dsTipoResponsabilidade
	 * @return string
	 */
	static function getMensagemPadraoAtribuicaoResponsavel($vo, $cdUsuarioAtual, $dsTipoResponsabilidade){		
		$vousuinfo = getUsuarioInfoVO($cdUsuarioAtual);
		$msgConteudo = "<br>Prezado,<br><br>Informamos a atribuição de seu/sua <b>$dsTipoResponsabilidade</b> à ". $vo->getMensagemRetornoTelaSucesso() . ".";
		
		$vodemandatemp = clone $vo;
		$isTramitacao = $vo instanceof voDemandaTramitacao;
		if($isTramitacao){
		    $vodemandatemp = clone $vo->getVOPai();
		}
		
		$msgConteudo .= "<br>" . getLinkTextoVO("Link.opcional", $vodemandatemp);
		
		$msgAux = "<br>".enviarEmail(constantes::$nomeSistema . "-AVISO DE $dsTipoResponsabilidade de demanda.", $msgConteudo, true, array($vousuinfo->email), null, true, true);
		return $msgAux;		
	}
	
	/**
	 * 
	 * @param voDemanda $vo
	 * @return string
	 */
	static function enviarMensagemConclusaoDemanda($vo){	    
	    $arrayemail = getEmailGestaoContratoArray($vo->getContrato());
	    if(isColecaoVazia($arrayemail)){
	        throw new excecaoAtributoObrigatorio("Não há email da gestão do contrato para envio.", null, $vo);
	    }
	    	    
	    $vodemandatemp = clone $vo;
	    $vodemandatemp->limparMsgComplementarRetornoTela();
	    
	    /*$sei = $vodemandatemp->prt;
	    if(isAtributoValido($sei)){
	        $sei = getSEIExibicaoPadraoEconti($sei, true);
	        $sei = " SEI $sei";
	    }*/
	    
	    $msgConteudoGeral = "<br>Prezado,<br><br>Informamos a conclusão da ". $vodemandatemp->getMensagemRetornoTelaSucesso() . ".";	    
	    $msgConteudoGeral .= "<br>Clique " . getLinkTextoVO("AQUI", $vodemandatemp) . " para acessar os detalhes da demanda.";	    

	    //inclui a gestao
	    //$arrayemail[] = email_sefaz::$REMETENTE_SAFI;
	    $arrayemail[] = email_sefaz::$REMETENTE_DILC;
	    $arrayemail[] = email_sefaz::$REMETENTE_GERENTE_GEAC;
	    
	    $strDestinatarios = getArrayComoStringCampoSeparador($arrayemail, "<br>");
	    
	    $msgAux = getMsgHTMLSucesso("<br>PESQUISA DE SATISFAÇÃO enviada à gestão contratual: ");
	    $dsdemanda = $vo->getMensagemRetornoTelaSucesso();
	    foreach ($arrayemail as $email){
	        $linkpesquisa = getLinkPesquisaSatisfacao($vodemandatemp, $email, "CLICANDO.AQUI");
	        $msgConteudo = "";
	        $msgConteudo .= $msgConteudoGeral;
	        $msgConteudo .= "<br><br>Aproveitamos a oportunidade para sugerir o preenchimento da pesquisa de satisfação $linkpesquisa. ";
	        
	        if($email == email_sefaz::$REMETENTE_GERENTE_GEAC){
	            $msgConteudo .= "<br><br>Total ".sizeof($arrayemail)." emails da lista:<br>$strDestinatarios ";
	        }
	        
	        try{
	            $msgAux .= getMsgHTMLSucesso(enviarEmail("AVISO DE CONCLUSÃO de demanda.", $msgConteudo, true, array($email), null, true, true));
	        }catch (Exception $ex){
	            $msgConteudo = getMsgHTMLErro("Erro no envio de email de conclusão de demanda: " 
	                    . $dsdemanda
	                    . "<br><br>" . $ex->getMessage());
	            enviarEmail("ERRO ao AVISO DE CONCLUSÃO de demanda.", $msgConteudo, true, array(email_sefaz::$REMETENTE_GERENTE_GEAC), null, false, true);
	            $msgAux .= getMsgHTMLErro($ex->getMessage());
	        }	        
	    }
	    
	    return $msgAux;
	}
	
	static function getTextoPadraoEmailDespachoDemanda($vodemandatram, $assunto){
		//$vodemandatram = new voDemandaTramitacao();
		$vodemandapai = $vodemandatram->getVOPai(); 
		$sei = $vodemandatram->prt;
		$infodemanda = $vodemandatram->getMensagemComplementarTelaSucesso();
		if(isAtributoValido($sei)){
			$seids = $sei;
			$assunto = "$assunto|SEI $sei";
		}else{
			$assunto = "$assunto| $infodemanda";
		}		
				
		$despachods = getTextoHTMLItalico($vodemandatram->textoTram);

		$demanda .= "<br>".getTextoHTMLNegrito($infodemanda);
		if(isAtributoValido($sei)){
			$demanda .= "<br>".getTextoHTMLNegrito("<br>SEI: ") . getTextoHTMLDestacado($seids, "blue", false);
		}
		$demanda .= getTextoHTMLNegrito("<br>DESPACHO: ") . "'$despachods'";
		$texto = " $demanda<br><br>,";
		$msg .= voMensageriaRegistro::getMensagemDemandaEncaminhada($texto, $vodemandapai);				
		
		return array($msg, $assunto);
	}
}
?>