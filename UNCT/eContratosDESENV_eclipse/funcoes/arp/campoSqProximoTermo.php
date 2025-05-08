<?php
include_once("../../config_lib.php");

$chave = @$_GET ["chave"];
$voentidade = @$_GET ["voentidade"];
$vo = new voARP();
$vo->getVOExplodeChave();

try {	
	$db = new dbARP();	
	//pega prox registro
	//echo "teste";
	$sqProximoRegistro = $db->getProximoSequencialChaveComposta($vo::$nmAtrCd, $vo);
	
	$retorno .= "Próximo " . getTextoHTMLDestacado ($vo->getTituloJSP(), "black" ) . " A REGISTRAR será " . getTextoHTMLDestacado ( $sqProximoRegistro ) . ".";
	/*if ($complemento != null) {
		$retorno .= $complemento;
	}*/
} catch ( excecaoGenerica $ex ) {
	$retorno = $ex->getMessage ();
}


//NAO SE PERMITE DECLARACAO DE QUALQUER FUNCAO NESTA PAGINA
echo $retorno;

?>