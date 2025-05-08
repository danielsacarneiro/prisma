<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."bibliotecaDataHora.php");
include_once(caminho_util."bibliotecaPlanilha.php");
include_once(caminho_funcoes_alertas."/Biblioteca_alertas.php");

//inicia os parametros
try{
inicio();

$titulo = "TESTE de Funções UNCT";
setCabecalho($titulo);

//echo getMensagemContratosProrrogAVencer()[0];

gerarPlanilhaContratosLAI();


//$arrayRetorno = getMensagemContratosAVencerSemRespostaSAFI(voMensageria::$NUM_DIAS_SEM_RESPOSTA_INFORMAR_GESTOR);
//var_dump($arrayRetorno);

//atualizarContratoEfisco();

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
<?php 
echo setTituloPagina($titulo);

$numColunas = 2;
?>
<BODY CLASS="paginadados">
	<FORM name="frm_principal" method="post">
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
	<TR>
       <TD class="conteinertabeladados">
         <TABLE id="table_tabeladados" class="filtro" cellpadding="0" cellspacing="0">						
             <TBODY>
				<TR>
			       <TD class="conteinertabeladados" colspan=<?=$numColunas?>>
			         <TABLE id="table_tabeladados" class="filtro" cellpadding="0" cellspacing="0">						
			             <TBODY>
							<TR>
							<TH class="headertabeladados" rowspan=3 width=1%><?=getImagem(email_sefaz::$NM_IMAGEM_SEFAZLOGO_HTML, 1, "SEFAZ", null, true)?></TH>
							<TH class="headertabeladados" colspan=<?=$numColunas-1?>>GOVERNO DO ESTADO DE PERNAMBUCO</TH>
							</TR>
							<TR>
							<TH class="headertabeladados" colspan=<?=$numColunas-1?>>SECRETARIA DA FAZENDA - SEFAZ</TH>
							</TR>
							<TR>
							<TH class="headertabeladados" colspan=<?=$numColunas-1?>>ANEXO VI - MAPA DE ACORDOS DE COOPERAÇÃO TÉCNICA (ITEM 9.3 DO ANEXO I, DA PORTARIA SCGE No 27/2022)</TH>
							</TR>
				             <TR>
				             <?php
				             $semregistros = " :SEM REGISTROS A EXIBIR."
				             ?>
							<TH class="campoformulario" colspan=<?=$numColunas?>><?=getTextoHTMLDestacado("ATUALIZADO EM " . getDataHoje() . $semregistros, "red", true, "yellow")?></TH>
							</TR>							
						</TBODY>
					</TABLE>
				</TR>
            </TBODY>
        </TABLE>
       </TD>
       </TR>
    </TBODY>
</TABLE>
</FORM>
</BODY>
</HTML>
<?php 
}catch(Exception $ex){
	echo $ex->getMessage();
}
?>
