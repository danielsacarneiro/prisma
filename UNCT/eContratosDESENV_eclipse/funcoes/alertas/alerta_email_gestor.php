<?php
// envia alertas dos editais
require_once ("alertas.php");
require_once ("Biblioteca_alertas.php");
require_once (caminho_util . "bibliotecaFuncoesPrincipal.php");

$ativado = voMensageria::$ATIVADO;
$enviarEmail = @$_GET [constantes::$ID_REQ_IN_ENVIAR_EMAIL];

//se for nulo, eh pq veio do disparo automatico
$isEnvioEmail = $enviarEmail == null || getAtributoComoBooleano($enviarEmail);
$isEnvioEmail = $isEnvioEmail && voMensageria::$ENVIAR_EMAIL_GESTOR_UNCT;

if(!$ativado){
	echoo ("Mensageria Desativado.");
}else{
	if(!$isEnvioEmail){
		echoo ("Mensageria: Seleção NÃO ENVIAR email para os contratos cadastrados.");
	}
}

$enviarEmailAlerta = $ativado && $isEnvioEmail;
if ($enviarEmailAlerta){
	/**
	 *  
	6 MESES	PARA INFORMAR SE VAI SER PRORROGADO OU NOVA LICITAÇÃO
	5 MESES	SEM RESPOSTA DO GESTOR, ENCAMINHAR EMAIL AO SAFI INFORMANDO A SITUAÇÃO
	3 MESES: 	SISTEMA VOLTA A AVISAR O GESTOR SOBRE A PRORROGAÇÃO, COBRANDO A CHEGADA DO SEI À DILC
	2 MESES: NÃO CHEGAR O SEI DA PRORROGAÇÃO, ENVIAR E-MAIL AO SAFI INFORMANDO DA SITUAÇÃO
	1 MÊS: AVISAR AO SCI, SAFI E DILC
	 */

	$arrayAlertasASinalizar = array();
	try{
		$log .= getLogComFlagImpressao("<br> NOVOS PARÂMETROS DE GESTÃO___________________________");
		$arrayRetornoAlertas = criarAlertasEmailGestor(); 	
		$log .= $arrayRetornoAlertas[0];
		$alertasVerificados = $arrayRetornoAlertas[1];
		
		if (! isColecaoVazia ( $alertasVerificados )) {
			foreach ( $alertasVerificados as $registrobanco) {			
				try{
					$vomensageria = criarVOMEnsageriaAlerta($registrobanco);
					//$voMensageria = new voMensageria();
					$dtInicioVigenciaAlerta = getData($vomensageria->dtInicio);
					$isEmailNaoRespondidoMes = getQtdDiasEntreDatas($dtInicioVigenciaAlerta, getDataHoje()) >= 30;
				
					if($isEmailNaoRespondidoMes){
						$arrayAlertasASinalizar[] = $registrobanco;
					}
				}catch (Exception $e){
					$log .= getLogComFlagImpressao("<br> Erro indicando alerta em atraso: ". $vomensageria->getMensagemRetornoTelaSucesso());
				}
			}
		}	
		
		$enviarEmailSAFI = !isColecaoVazia($arrayAlertasASinalizar);
		if($enviarEmailSAFI){
			$log .= enviarEmailContratoEmAtraso($arrayAlertasASinalizar);		
		}
		
		//busca os alertas a enviar
		$filtro = getFiltroMensageriaAEnviarEmail();
	
		$log .= getLogComFlagImpressao("<br>Verificador de Frequência do email: '$filtro->inVerificarFrequencia'.");
		
		$dbMensageria = new dbMensageria ();
		$colecao = $dbMensageria->consultarTelaConsulta ( new voMensageria (), $filtro );
		
		$dbMensageriaRegistro = new dbMensageriaRegistro ();
		if (! isColecaoVazia ( $colecao )) {
			//lembrando que, se o alerta foi criado antes da conclusao do termo de prorrogacao, ele sera enviado mesmo assim
			//devendo ser desabilitado apos indicacao do gestor
			$log .= getLogComFlagImpressao("<br>___________________________");
			$log .= getLogComFlagImpressao("<br>Enviando email para os gestores cadastrados.");
			
			$qtdEmailsEnviados = 0;
			$qtdEmailsErros = 0;
			foreach ( $colecao as $registro ) {
				try {
					$log .= getLogComFlagImpressao($dbMensageriaRegistro->incluirComEnvioEmail ( $registro ));
					$qtdEmailsEnviados++;
									
				} catch ( Exception $e ) {
					//echoo ( $e->getMessage () );
					$log .= getLogComFlagImpressao("<br>".$e->getMessage ());
					$qtdEmailsErros++;
				}
			}
			
			$log .= getLogComFlagImpressao("<br>$qtdEmailsEnviados emails enviados com sucesso.");
			$log .= getLogComFlagImpressao("<br>$qtdEmailsErros emails com erro.");
			
		}else{
			$msg = getTextoHTMLDestacado("<br>Mensageria: não existem alertas para o dia de hoje.", "blue", false);
			$log .= getLogComFlagImpressao($msg);
		}
		
		$numAlertasASinalizar = 0;
		if(!is_null($arrayAlertasASinalizar)){
			$numAlertasASinalizar = sizeof($arrayAlertasASinalizar);
		}
		$log .= getLogComFlagImpressao("<br>Há $numAlertasASinalizar alerta(s) não respondidos há 1 mês.");	
		
		$log .= getLogComFlagImpressao("<br>FIM Mensageria.");
	}catch(Exception $exfim){
		$log .= getLogComFlagImpressao("<br>" . $exfim->getTrace());
	}
	//envia email com o log
	$log .= enviarEmail("Log execução criação de alertas automático", $log, true, email_sefaz::getListaEmailLogAlertasGestor());
	
	echoo($log);	
}

