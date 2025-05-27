<?php
include_once("../../config_lib.php");

include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."bibliotecaDataHora.php");

//inicia os parametros
inicio();

// Configurações header para forçar o download
/*header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
header ("Cache-Control: no-cache, must-revalidate");
header ("Pragma: no-cache");
header ("Content-type: application/x-msexcel");
header ("Content-Disposition: attachment; filename=\"nome_arquivo.xls\"" );
header ("Content-Description: PHP Generated Data" );*/


$titulo = "LISTAR ARQUIVOS";
setCabecalho($titulo);

function getDataNomeArquivoPhone($nmarquivo){
	if(isAtributoValido($nmarquivo)){
		$array = explode("_", $nmarquivo);
		$data = $array[1];
		//varDumpAdmin($data);
		$retorno = getDataHtmlCorridaInvertida($data);
	}		
	return $retorno;
}

function getNumTelefoneArquivoPhone($nmarquivo){
	if(isAtributoValido($nmarquivo)){
		$array = explode("_", $nmarquivo);
		$data = $array[0];
		$array = explode(" ", $data);
		$tam = sizeof($array);
		$retorno = $array[$tam-1];
	}
	return $retorno;
}

?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>

</HEAD>
<?=setTituloPagina($titulo)?>
<BODY CLASS="paginadados">
	<FORM name="frm_principal" method="post">
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
    			<TR>
          			<TD class="conteinerconteudodados">
					<TABLE id="table_conteudodados" class="conteudodados" cellpadding="0" cellspacing="0">
					<?php
						$pasta = '../../imagens/daniel/';
						if(is_dir($pasta)){
							$diretorio = dir($pasta);
							$i = 0;
							$linkClarodrive = "../Claro/";
							$linkTimdrive = "../Tim/";
							
							//https://drive.google.com/file/d/16GXIwt1qjqZpyrG1-izL9KXo1dyRtbG4/view?usp=drive_link 
							
							while(($arquivo = $diretorio->read()) !== false){								
								if($arquivo != "." && $arquivo != ".."){
									
								$datetime = filemtime($pasta.$arquivo);
								$datetime = date ("d/m/Y H:i:s", $datetime);
								
								//MUDAR AQUI PRA EXIBIR X=1 IMAGENS POR LINHA
								$x = 1;
								$resto = $i%$x;
								$abrelinha = $resto == 0; 
								$fechalinha = !$abrelinha;
								if($abrelinha){
									echo "\n<TR align=center>";
								}	
								
								$dataretorno = "";
								$dataretorno = getDataNomeArquivoPhone($arquivo);
								if(isAtributoValido($dataretorno)){
									$dataretorno = "<br><b>- $dataretorno -</b>";
								}
								echo "<TH border=0 nowrap width=1%>";
								//echo getImagem($arquivo, "350", $arquivo, $pasta, 1);
								//echo "<br><b>$arquivo</b>$dataretorno";
								
								$link = getVarComoString(utf8_decode(getNumTelefoneArquivoPhone($arquivo)));
								echo "<br><b>" . getLinkTexto($link, $linkTimdrive. "$arquivo") . "</b>";

								if($fechalinha){
									echo "\n</TR>";
								}								
								
								echo "<TH>$datetime</TH>";
								echo "<TH>$arquivo</TH>";
								//echo '<a href='.$pasta.$arquivo.'>'.$arquivo.'</a><br />';	
								$i++;
								}
							}
						
							$diretorio->close();
						}else{
							echo 'A pasta não existe.';
						}
						?>		                						
					</TABLE>
            		</TD>
        		</TR>        			
    			</TBODY>
			</TABLE>
		</FORM>
</BODY>
</HTML>