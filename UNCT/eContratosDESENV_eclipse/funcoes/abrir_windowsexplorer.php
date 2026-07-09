<?php
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
// ESTA PAGINA ERA USADA APENAS QUANDO ERA POSSIVEL ABRIR OS ARQUIVOS DIRETO DO SERVIDOR

inicio();
$comando = @$_GET["comando"];
//echo $pasta;
//exec("Explorer.exe " . $comando);
//echo $pasta = caminho_menu;
/*echo $pasta = "../";
header ( "Location: $pasta . $comando", TRUE, 307 );*/

$doc = "../";
$doc .= $comando;

if(file_exists($doc)){
	leArquivo($doc);
}else{ 
	echo $msg = "<br>Arquivo não encontrado: '$doc'";
	$doc1 = "../Documentos/Contrato/".$comando;
	if(file_exists($doc1)){
		leArquivo($doc1);
	}else{
		echo $msg = "<br>Arquivo não encontrado: '$doc1'";
		$doc1 = vocontrato::getEnredeçoDocumento($comando, true);
		if(file_exists($doc1)){
			leArquivo($doc1);
		}else{
			echo "<!DOCTYPE html>";
			echo $msg = "<br>Arquivo não encontrado: '$doc1'";
			$exibirMsgErro = true;
		}
	}
}

//$handleFile = fopen($doc, "r");
function leArquivo($doc){
	echo $msg = "<br>Arquivo encontrado: '$doc'";
	$path = $doc;
	$extension = pathinfo($path, PATHINFO_EXTENSION);
	
	if(strtoupper($extension) == "PDF"){
		header("Content-type: application/$extension");
		readfile($doc);
	}else {
		//exec("Explorer.exe " . $doc);
		//header ( "Location: $doc", TRUE, 307 );
		$nmArquivoDownload = basename($doc);
		header("Content-Type: application/octet-stream");
		header("Content-Transfer-Encoding: Binary");
		header("Content-disposition: attachment; filename=\"$nmArquivoDownload\"");
		readfile($doc);
	}	
}

exit(0);
?>

<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript">
if(<?=!$exibirMsgErro?>){
	window.close();
}
</SCRIPT>
</HEAD>
</HTML>
