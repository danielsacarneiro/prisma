<?php
include_once("../../config_lib.php");

$chave = @$_GET ["chave"];
$voentidade = @$_GET ["voentidade"];
$vo = new vocontrato();
$vo->getVOExplodeChave();

$isCdContratoInserido = isAtributoValido($vo->cdContrato);
try {
	
	$db = new dbcontrato ();	
	if ($isCdContratoInserido) {
		// pega o prox termo e complementa com os dados do contrato
		$sqProximoContratoRegistro = $db->consultarProxSequencialTermoContrato ( $vo, vocontrato::$nmAtrSqEspecieContrato);
		$complemento = "<BR>" . getDadosContratada ( $chave, $voentidade );
	}else{
		//pega prox contrato
		//echo "teste";
		$vo->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$sqProximoContratoRegistro = $db->consultarProxSequencialTermoContrato ( $vo, vocontrato::$nmAtrCdContrato );
	}
	
	$retorno .= "Próximo " . getTextoHTMLDestacado ( dominioEspeciesContrato::getDescricao ( $vo->cdEspecie ), "black" ) 
	. " A REGISTRAR será " . getTextoHTMLDestacado ( $sqProximoContratoRegistro ) . " (não considerando demandas '".dominioSituacaoDemanda::$DS_SITUACAO_DEMANDA_ARQUIVADA."(s)')."
	//. getInputHidden(vocontrato::$ID_REQ_CdContratoProximo, vocontrato::$ID_REQ_CdContratoProximo, $sqProximoContratoRegistro)
	;
	
	if ($complemento != null) {
		$retorno .= $complemento;
	}
} catch ( excecaoGenerica $ex ) {
	$retorno = $ex->getMessage ();
}


//NAO SE PERMITE DECLARACAO DE QUALQUER FUNCAO NESTA PAGINA
echo $retorno;

?>