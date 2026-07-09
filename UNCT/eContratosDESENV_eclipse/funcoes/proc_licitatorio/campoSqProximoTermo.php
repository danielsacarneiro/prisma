<?php
include_once("../../config_lib.php");

$chave = @$_GET ["chave"];
$voentidade = @$_GET ["voentidade"];
$vo = new voProcLicitatorio();
$vo->getVOExplodeChave();

try {	
	$db = new dbProcLicitatorio();	
	//pega prox registro
	//echo "teste";
	$sqProximoRegistro = $db->getProximoSequencialChaveComposta(voProcLicitatorio::$nmAtrCd, $vo);
	
	$retorno .= "Próximo " . getTextoHTMLDestacado ("PL.", "black" ) . " A REGISTRAR será " . getTextoHTMLDestacado ( $sqProximoRegistro ) . ".";
	/*if ($complemento != null) {
		$retorno .= $complemento;
	}*/
} catch ( excecaoGenerica $ex ) {
	$retorno = $ex->getMessage ();
}


//NAO SE PERMITE DECLARACAO DE QUALQUER FUNCAO NESTA PAGINA
echo $retorno;

?>