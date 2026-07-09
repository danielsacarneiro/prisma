<?php
//envia alertas dos editais
require_once ("alertas.php");
require_once ("Biblioteca_alertas.php");
require_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
require_once (caminho_funcoes."demanda/biblioteca_htmlDemanda.php");

$enviarEmail = @$_GET [constantes::$ID_REQ_IN_ENVIAR_EMAIL];
if($enviarEmail != null){
	$enviarEmail = getAtributoComoBooleano($enviarEmail);
	$msgComplementar = getTextoHTMLDestacado("DISPARO MANUAL!") . "<br>";
}else{
	$enviarEmail = true;
}
$enviarEmail = $enviarEmail && voMensageria::$ATIVADO && voMensageria::$ENVIAR_EMAIL_RELATORIO_DIARIO;


// ----- GEAC
$arrayRetorno = enviarEmailUNCT($enviarEmail);
$count = $arrayRetorno[0];
//varDumpAdmin(strlen($arrayRetorno[1]));
$msgAproveitavel = $msgComplementar . $arrayRetorno[1];
$log = $arrayRetorno[2];
// ----- GEAC

// ----- SULIC
$arrayRetorno = enviarEmailDiretoria($enviarEmail, $count, $msgAproveitavel);
$countAproveitavel = $arrayRetorno[0];
$msgAproveitavel = $arrayRetorno[1];
$log .= $arrayRetorno[2];
// ----- SULIC

$log .= enviarEmailAltaGestao($enviarEmail, $countAproveitavel, $msgAproveitavel);
