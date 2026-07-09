<?php
include_once(caminho_lib. "dbprocesso.obj.php");

  Class dbMensageriaRegistro extends dbprocesso{
  	static $FLAG_PRINTAR_SQL = false;
  	
  	function consultarPorChaveTela($vo, $isHistorico) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		$nmTabelaMensageria = voMensageria::getNmTabelaStatic ( false );
  		  		 
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrAnoContrato,
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrCdContrato,
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrTipoContrato,
  		);
  		  		
  		$queryJoin .= "\n LEFT JOIN " . $nmTabelaMensageria;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaMensageria . "." . voMensageria::$nmAtrSq . "=" . $nmTabela . "." . voMensageriaRegistro::$nmAtrSqMensageria;
  	
  		return $this->consultarPorChaveMontandoQuery ( $vo, $arrayColunasRetornadas, $queryJoin, $isHistorico );
  	}
  	
  	function consultarTelaConsulta($vo, $filtro, $ignorar=null) {
  		$nmTabela = $vo->getNmTabelaEntidade ( $isHistorico );
  		$nmTabelaMensageria = voMensageria::getNmTabelaStatic ( false );
  		 
  		$arrayColunasRetornadas = array (
  				$nmTabela . ".*",
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrAnoContrato,
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrCdContrato,
  				$nmTabelaMensageria . "." . voMensageria::$nmAtrTipoContrato,
  		);
  		
  		$queryJoin .= "\n LEFT JOIN " . $nmTabelaMensageria;
  		$queryJoin .= "\n ON ";
  		$queryJoin .= $nmTabelaMensageria . "." . voMensageria::$nmAtrSq . "=" . $nmTabela . "." . voMensageriaRegistro::$nmAtrSqMensageria;  		
  		
  		return parent::consultarMontandoQueryTelaConsulta ( $vo, $filtro, $arrayColunasRetornadas, $queryJoin );
  	} 	 
  	
  	function incluir($vo){
  		if ($vo->sq == null || $vo->sq == "") {
  			$vo->sq = $this->getProximoSequencialChaveComposta ( voMensageriaRegistro::$nmAtrSq, $vo );
  		}
  		
  		$retorno = parent::incluir($vo); 
  		return $retorno;
  	}
  	
  	function incluirComEnvioEmail($registroMensageria) {  		
  			$this->cDb->retiraAutoCommit ();  			
  			try { 				  				
  				$vomensageria = new voMensageria();
  				$vomensageria->getDadosBanco($registroMensageria);
  				
  				try{
  					$prazoMensageria = getQtdDiasEntreDatas(getData($vomensageria->dtInicio), getData($vomensageria->dtFim));
  					$log .= "<br>ATENCAO: Período da mensageria: $prazoMensageria dias (buscando fazer disparos com períodos mais justos para o gestor.)"; 
  				}catch (Exception $exprazo){
  					$log .= "<br>" . $exprazo->getMessage ();
  				}
  				
  				$log .= $this->enviarEmailGestor($registroMensageria, true);
  				
  				//se nao deu erro no envio do email acima, cria o mensageriaregistro
  				if(voMensageria::$ENVIAR_EMAIL_GESTOR_CONTRATO){
  					$vomensageria = new voMensageria();
  					$vomensageria->getDadosBanco($registroMensageria);
  						
  					$vomensagemregistro = new voMensageriaRegistro();
  					$vomensagemregistro->sqMensageria = $vomensageria->sq;
  					$this->incluir ( $vomensagemregistro );
  					// End transaction
  					$this->cDb->commit ();
  				}  				
  				
  			} catch ( Exception $e ) {
  				$this->cDb->rollback ();
  				throw new Exception ( $e->getMessage () );
  			}  			
  			return $log;
  	} 
  	
  	/**
  	 * 
  	 * @param array $registro
  	 * @param boolean $enviarEmail
  	 * @return string
  	 */
  	function enviarEmailGestor($registro, $enviarEmail=true){
  		$vomensageria = new voMensageria();
  		$vomensageria->getDadosBanco($registro);
  		$numFrequencia = $vomensageria->numDiasFrequencia;
  		//$numFrequencia = $registro[voMensageria::$nmAtrNumDiasFrequencia];
  		$vocontratoinfo = $vomensageria->vocontratoinfo;
  		$sqMensageria = $vomensageria->sq;
  		 
  		//$assunto = "COMUNICAÇÃO:";
  		$assunto = "SOLICITAÇÃO($sqMensageria):";
  		$emailFiscal = $registro[filtroManterMensageria::$NmColEmailFiscal];
  		$emailGestor = $registro[vopessoa::$nmAtrEmail];
  		$emailOrgaoGestorSuperiorOpcional = $registro[filtroManterGestor::$NmColEmailOrgaoPai];
  		$emailGestorAlternativo = $registro[voContratoInfo::$nmAtrEmailsAlternativosGestao];
  		//para o caso de ser mais de um email cadastrado
  		//$arrayEmailGestor = explode(";", $emailGestor);
  		$arrayEmailGestor = getEmailArrayFormatado($emailGestor);
  		if($arrayEmailGestor == null){
  		    $arrayEmailGestor = array();
  		}
  		
  		if(isAtributoValido($emailFiscal)){
  			$arrayEmailFiscal = getEmailArrayFormatado($emailFiscal);
  			$arrayEmailGestor = array_merge($arrayEmailGestor, $arrayEmailFiscal);
  		}
  		if(isAtributoValido($emailOrgaoGestorSuperiorOpcional)){
  		    $arrayEmailORgaoSuperior = getEmailArrayFormatado($emailOrgaoGestorSuperiorOpcional);
  		    $arrayEmailGestor = array_merge($arrayEmailGestor, $arrayEmailORgaoSuperior);
  		    $log = "<br>Email orgao superior selecionado '$arrayEmailORgaoSuperior'<br>";
  		}else{
  		    $log = "<br>NÃO HÁ email orgao superior selecionado<br>";
  		}
  		
  		$arrayEmailGestorAlter = getEmailArrayFormatado($emailGestorAlternativo);
  		$isEmailGestorValidoAlter = isAtributoValido($arrayEmailGestorAlter) && !isColecaoVazia($arrayEmailGestorAlter);
  		$isEmailGestorValido = isAtributoValido($emailGestor) && !isColecaoVazia($arrayEmailGestor);
  		
  		if($isEmailGestorValidoAlter){
  			$arrayEmailGestor = array_merge($arrayEmailGestor, $arrayEmailGestorAlter);
  		}  	
  		
  		$listaEmailTemp = array();
  		$listaEmailTemp = email_sefaz::getListaEmailAvisoGestorContrato();
  	
  		if(isColecaoVazia($listaEmailTemp)){
  			throw new excecaoGenerica("Não há responsáveis na UNCT cadastrados para o mensageria.");
  		}
  	
  		$codigo = getCodigoContratoMensageria($registro);
  		$assunto = "$assunto:$codigo.";
  	
  		$inSERAprorrog = $registro[voContratoInfo::$nmAtrInSeraProrrogado];
  		$isSERAprorrog = getAtributoComoBooleano($inSERAprorrog, true);
  		if($isSERAprorrog){
  			$msg .= voMensageriaRegistro::getMensagemGestor($registro);
  		}else{
  			$msg .= voMensageriaRegistro::getMensagemGestorContratoImprorrogavel($registro);
  		}
  	
  		//$msg .= "<br>O contrato vencerá em dias.";
  		if(!$isEmailGestorValido){
  			//se o alerta nao for valido, envia apenas para os responsaveis
  			$msg = "<br><br><u><b>Contrato SEM E-MAIL VÁLIDO para o Gestor. Mensageria:</b></u> $vomensageria->toString().";
  		}else{
  			//se o alerta for valido, acrescenta o e-mail do gestor
  			if(voMensageria::$ENVIAR_EMAIL_GESTOR_CONTRATO){
  				//$array2 = array($emailGestor);
  				$array2 = $arrayEmailGestor;
  				$listaEmailTemp = array_merge($listaEmailTemp, $array2);
  				//inclui a DIFIN
  				$listaEmailTemp = array_merge($listaEmailTemp, email_sefaz::getListaEmailDIFIN());
  			}else{
  				$msg .= "<br><br><u><b>Encaminhamento ao gestor desativado. Entre em contato com o administrador do mensageria</b></u>.";
  			}
  		}
  	
  		/*$siglaSetor = dominioSetor::$DS_SETOR_GEAC;
  		$siglaSUAD = dominioSetor::$DS_SETOR_SUAD;
  		$msg .= "<br><br>Atenciosamente, <br><br>$siglaSetor-$siglaSUAD" . ".";*/
  		 
  		$remetente = email_sefaz::$REMETENTE_PRINCIPAL;
  		$log .= enviarEmail($assunto, $msg, $enviarEmail, $listaEmailTemp, $remetente);
  		$log .= getLogComFlagImpressao($vomensageria->toString());
  		//echoo($vomensageria->toString());
  	
  		return $log;
  	}
  	
  	/**
  	 * 
  	 * @param voDemandaTramitacao $voDemandaTram
  	 * @throws excecaoGenerica
  	 * @throws excecaoChaveRegistroInexistente
  	 * @return boolean[]|boolean[]|string[] 
  	 * $enviado = $arrayEmail[0];
  	 * $listaEmails = $arrayEmail[1];
  	 * $msgComplementar = $arrayEmail[2];
  	 */
  	function enviarEmailTramitacaoDemanda($voDemandaTram){
  		$emailDestinoMonitorar = email_sefaz::$REMETENTE_UNCT;
  		$voDemandaTramTemp = clone $voDemandaTram;
  		/*if(isUsuarioAdmin()){
  			var_dump($voDemandaTram);
  		}*/
  		//$voDemandaTram = new voDemandaTramitacao();  		  
  		$isMonitorarComData = !isAtributoValido($voDemandaTram->dtMonitoramento) 
  		|| (isDataFimMaiorDataInicio($voDemandaTram->dtMonitoramento,getDataHoje()) || compararDatas($voDemandaTram->dtMonitoramento,getDataHoje())==1);
  		
  		$isMonitorar = getAtributoComoBooleano($voDemandaTram->inMonitorar) && $isMonitorarComData;  		
  		$isDemandaPrioridadeAlta = $voDemandaTram->prioridade == dominioPrioridadeDemanda::$CD_PRIORI_ALTA;
  		   		
  		$cdSetorOrigem = $voDemandaTramTemp->cdSetorOrigem;
  		$cdSetorDestinatario = $voDemandaTramTemp->cdSetorDestino;
  		
  		$isSituacaoAssinatura = $voDemandaTram->situacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA;
  		$isProvavelSetorSAFI = $isSituacaoAssinatura && ($cdSetorDestinatario == dominioSetor::$CD_SETOR_EXTERNO || dominioSetor::$CD_SETOR_SAFI);
  		$msgAssuntoComplementarTela = "Setor destino: " . dominioSetor::getDescricao($cdSetorDestinatario);
  		$conectorTemp = "<br>";
  		
  		$voUltimoContratoAssinado = $voDemandaTram->getContrato();
  		$isContratoAVencerUrgente = false;
  		if($isProvavelSetorSAFI && isContratoValido($voUltimoContratoAssinado)){  			
  			try{
  				//procura contrato vigente para verificar a data de fim e enviar email para SAFI caso seja urgente
	  			$votemp = getUltimoContratoVigenteValido($voUltimoContratoAssinado);
	  		}catch (excecaoChaveRegistroInexistente $exchave){
	  				;
	  		}	  			
	  			
  			if($votemp != null){
  				$votemp = getVODeRegistroBanco($votemp[0], new vocontrato());
	  			$voUltimoContratoAssinado = clone $votemp;
	  			//$voUltimoContratoAssinado = new vocontrato();
	  			$dtfimvigenciahtml = $voUltimoContratoAssinado->dtVigenciaFinal;
	  			$qtddias = getQtdDiasEntreDatas(getDataHoje(), $dtfimvigenciahtml);
	  			//se qtddias for negativo, eh contrato retroativo e nao adianta mandar email
	  			$isContratoAVencerUrgente = $qtddias >= 0 && $qtddias <= voMensageria::$NUM_DIAS_AVISO_ENCERRAMENTO_URGENTE;
	  			//$msgAssuntoComplementar .= "<br>DIAS $qtddias";
  			
	  			if($isContratoAVencerUrgente){
	  				$msgAssuntoComplementar .= "ATENCAO: CONTRATO VENCERÁ EM $qtddias dia(s).";
	  				$msgAssuntoComplementarTela .= "<br>ATENCAO: Informar à gestão sobre o prazo a vencer do contrato!";	  				
	  			}
  			}
  		}  
  		/**** TRECHO DOS DADOS DO CONTRATO --- ****/
  		$registroTemp = $voDemandaTramTemp->getRegistroDemandaPaiChave();
  		if($registroTemp == null){
  			throw new excecaoChaveRegistroInexistente("Demanda tramitação não possui demanda pai. Regularize-a.");
  		}
  		$voDemandaPai = new voDemanda();
  		$voDemandaPai->getDadosBanco($registroTemp);
  		//var_dump($voDemandaPai);
  		$vocontrato = $voDemandaPai->getContrato();
  		/**** -------------- ****/  		
  		//$votemp = new vocontrato();
  		$isApost = $vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
  		$inCaracteristicaContrato = $vocontrato->inCaracteristicas;
  		if(isContratoValido($vocontrato) && !isAtributoValido($inCaracteristicaContrato)){
  			$msgAssuntoComplementarTela .= $conectorTemp . "Informe as características do termo para um melhor monitoramento da demanda.";
  			$conectorTemp = "<br>";
  			//throw new excecaoAtributoObrigatorio("Ausente características do contrato. Informe ao " . voMensageria::$EXCELENTISSIMO_SR_DOUTOR);
  		}
  		$isReajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraValorContrato()), $inCaracteristicaContrato);
  		$isApostEmpenho = $isApost && !$isReajuste; 
  		 
  		$isdemandareajustenaonumerado = isDemandaReajustamentoNaoNumerado($voDemandaPai, false);
  		
  		$iscontratoAssinado = !$isdemandareajustenaonumerado && ($vocontrato != null && isAtributoValido($vocontrato->dtAssinaturaSQL));
  		$datahtml = getData($vocontrato->dtAssinaturaSQL);
  		//$msgAssuntoComplementar .= "%%";
  		if($iscontratoAssinado){
  			$msgAssuntoComplementarTela .= $conectorTemp. "Contrato assinado em '$datahtml'. Não enviar e-mail | " .$vocontrato->getMensagemRetornoTelaSucesso();
  			$conectorTemp = "<br>";  				
  		}
  		//$enviarEmailSAFI = $isProvavelSetorSAFI && $isContratoAVencerUrgente;
  		//envia o email se nao for pra o SAFI ou, envia todo jeito se CONTRATO URGENTE
  		$isEnviarEmail = $isMonitorar || $isDemandaPrioridadeAlta;
  		$registrarEmailGEAC = $isEnviarEmail || $isContratoAVencerUrgente;
  		$isEnviarEmail =  !$isApostEmpenho && !$iscontratoAssinado && ($isContratoAVencerUrgente || ($isEnviarEmail && (!$isProvavelSetorSAFI)));
  		//para o caso do envio de email ser obrigatorio
  		$isEnviarEmail = $isEnviarEmail || $voDemandaTram->isForcarEnvioEmailTram;
  		  		
  		//$voDemandaTram = new voDemandaTramitacao();
  		$cdUserUNCT = $voDemandaTram->cdPessoaRespUNCT;
  		$consultarSetorListaEmail = true;
  		if(isAtributoValido($cdUserUNCT)){
  			$vousu = getUsuarioInfoVO($cdUserUNCT);
  			$incaracteristicasusuresp = $vousu->inCaracteristicas;
  			
  			$NAOenviaremailresp = !isAtributoValido($incaracteristicasusuresp) || !isAtributoValido($vousu->cdSetorVinculo) || $vousu->cdSetorVinculo == constantes::$CD_OPCAO_NENHUM;
  			
  			$msgComplementarEmail .= getTextoHTMLNegrito("*Responsável: " . $vousu->name);
  			
  			if($cdSetorDestinatario == dominioSetor::$CD_SETOR_UNCT){	  			
	  			if(isAtributoValido($vousu->email)){	  					
	  				if(!$NAOenviaremailresp){
	  					$listaEmailTemp[] = $vousu->email;
	  					//como ja tem responsavel, nao precisa consultar outra lista
	  					$consultarSetorListaEmail = false;	  					
	  				}else{
	  					$msgComplementarEmail .= "<br>*Responsável desativado/inexistente. Enviando e-mail para lista automática.";
	  					$msgAssuntoComplementarTela .= $conectorTemp. $msgComplementarEmail;
	  					$conectorTemp = "<br>";
	  				}
	  			}
  			}
  		}else{
  			$msgComplementarEmail .= "*Responsável não informado.";
  		}  		
   		
  		//se nao achou o email do responsavel
  		//procura a lista precadastrada
   		if($consultarSetorListaEmail){
   			$listaEmailTemp = $emailDestinatario = dominioSetor::getColecaoEmailSetor()[$cdSetorDestinatario];
   		}   		 
  		
   		//se a lista nao for array, o cria
  		if(isAtributoValido($emailDestinatario) && $listaEmailTemp != null && !is_array($listaEmailTemp)){
  			$listaEmailTemp = array($emailDestinatario);
  		}
  		
  		//acrescenta a DILC se ja nao estiver na lista de email
  		if($isContratoAVencerUrgente){
  			if($listaEmailTemp == null){
  				$listaEmailTemp = email_sefaz::getListaEmailDILC();
  			}else if(!in_array(email_sefaz::$REMETENTE_DILC, $listaEmailTemp)){
  				//$listaEmailTemp[] = email_sefaz::$REMETENTE_DILC;
  				$listaEmailTemp = array_merge($listaEmailTemp, email_sefaz::getListaEmailDILC());
  			}  				
  		}
  		  		
  		//se a opcao monitorar for sim, so inclui o email da unct se nao ja tiver sido incluido antes
  		//so inclui email GEAC para demandas importantes
  		if($registrarEmailGEAC && ($listaEmailTemp == null || !in_array($emailDestinoMonitorar, $listaEmailTemp))){
  			$listaEmailTemp[] = $emailDestinoMonitorar;
  		}
  		
  		//n precisa enviar se o setor eh o mesmo
  		//salvo se o usu for administrativo, que ai eh importante o responsavel saber quem tramitou
  		//AS CARACTERISTICAS JA FORAM CONSULTADAS ACIMA
  		$isUsuAuxAdministrativo = existePeloMenosUmaCaracteristicaUsuario(array(dominioUsuarioCaracteristicas::$CD_ADMINISTRATIVO),"*",$incaracteristicasusuresp);
  		$isMesmoSetor = $cdSetorOrigem == $cdSetorDestinatario; 
  		$naoHaListaEmail = isColecaoVazia($listaEmailTemp); 
  		//echooAdmin("ENVIAREMAIL $isEnviarEmail OQUEVCQUER $isUsuAuxAdministrativo $isMesmoSetor NAOHAEMAIL $naoHaListaEmail");  		
  		if($naoHaListaEmail || (!$isUsuAuxAdministrativo && (!$isEnviarEmail || $isMesmoSetor))){
  			
  			if($isMesmoSetor){
  				$msgAssuntoComplementarTela .= $conectorTemp. "Tramitação no mesmo setor.";
  				$conectorTemp = "<br>";
  			}
  			if($naoHaListaEmail){
  				$msgAssuntoComplementarTela .= $conectorTemp. " NÃO HÁ LISTA DE EMAILS A ENVIAR";
  				$conectorTemp = "<br>";
  			}
  			
  			return array(false, null, $msgAssuntoComplementarTela);
  		}
  		
  		//$voDemandaTramTemp = new voDemandaTramitacao();
  		//$assunto = "COMUNICAÇÃO:";  
  		if($isDemandaPrioridadeAlta){
  			$msgcomplem = "PRIORITÁRIA";	
  		}
  		
  		$assunto = $msgAssuntoComplementar . "DEMANDA $msgcomplem ENCAMINHADA:";
  		  		  		  		 		  		  		
  		if(isColecaoVazia($listaEmailTemp)){
  			throw new excecaoGenerica("Verifique a lista de emails a enviar.");
  		}  		
  		  		  		
  		if(isContratoValido($vocontrato)){
  			$dsPessoa = $vocontrato->contratada;
  			if(isAtributoValido($dsPessoa)){
  				$codigoTemp .= " | $dsPessoa";
  			}
  		}
  		
  		$sei = $voDemandaPai->prt;
  		$assunto = "$assunto|SEI $sei";
  		
  		$seids = "$sei$codigoTemp";
  		$despachods = getTextoHTMLItalico($voDemandaTramTemp->textoTram);
  		  		
  		$descricaoSetorOrigem = dominioSetor::getDescricao($cdSetorOrigem);
  		$descricaoSetorDestino = dominioSetor::getDescricao($cdSetorDestinatario);
  		$descricaoSetores = getTextoHTMLNegrito("$descricaoSetorOrigem => $descricaoSetorDestino");
  		//$voDemandaPai = new voDemanda();
  		$demanda = "<br>".getTextoHTMLNegrito("<br>SEI: ") . getTextoHTMLDestacado($seids, "blue", false);
  		$demanda .= "<br>".getTextoHTMLNegrito($voDemandaPai->getMensagemComplementarTelaSucesso());
  		$demanda .= getTextoHTMLNegrito("<br>TÍTULO: ") . $voDemandaPai->texto;  		
  		$demanda .= getTextoHTMLNegrito("<br>DESPACHO: ") . "[$descricaoSetores]: '$despachods';";
  		$texto = " $demanda<br><br>,";
  		$msg .= voMensageriaRegistro::getMensagemDemandaEncaminhada($texto, $voDemandaPai);
  		
  		if($voDemandaTram->isAlertaComplementarRetornoTelaValido()){
  			$msgcomplementarAviso = getTextoHTMLDestacado($voDemandaTram->getAlertaComplementarRetornoTela(), "red", false, "yellow");
  			$msg .= "<br><br>$msgcomplementarAviso";
  			//$listaEmailTemp[] = "daniel.ribeiro@sefaz.pe.gov.br";
  		}
  		
  		if(isAtributoValido($msgComplementarEmail)){
  			$msg .= "<br><br>$msgComplementarEmail";
  		}
  		
  		//APAGAR!!!
  		//$msg .= "<BR><BR>MSG.CONFIG: *Sem lista de email: $naoHaListaEmail | *!Usu.Administracao: !$isUsuAuxAdministrativo |*!Enviar.mail: !$isEnviarEmail ou Mesmo.setor: $isMesmoSetor . ";
  	
  		$remetente = email_sefaz::$REMETENTE_PRINCIPAL;
		enviarEmail($assunto, $msg, $isEnviarEmail, $listaEmailTemp, $remetente, true);
		//echoo($vomensageria->toString());
		
		return array(true, $listaEmailTemp, $msgAssuntoComplementarTela);
  	}
  	 
  	function getSQLValuesInsert($vo){
  		  		
		$retorno = "";
		
		$retorno.= $this-> getVarComoNumero($vo->sq). ",";
		$retorno.= $this-> getVarComoNumero($vo->sqMensageria);
        
        $retorno.= $vo->getSQLValuesInsertEntidade();
		        
		return $retorno;                
    }
   
}
?>