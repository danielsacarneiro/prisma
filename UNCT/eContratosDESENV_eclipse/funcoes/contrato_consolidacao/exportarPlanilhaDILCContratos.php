<!DOCTYPE html>
<HTML>
<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
header ("Cache-Control: no-cache, must-revalidate");
header ("Pragma: no-cache");

/*header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
 header('Content-Disposition: attachment;filename="01simple.xlsx"');
 header('Cache-Control: max-age=0');
 // If you're serving to IE 9, then the following may be needed
 header('Cache-Control: max-age=1');*/

// Configurao header para forcar download

header("Content-type: application/x-msexcel; charset=".constantes::$CD_CODIFICACAO_PADRAO_ECONTI);
//header ("Content-type: application/x-msexcel");
header ("Content-Disposition: attachment; filename=\"nome_arquivo.xls\"" );
header ("Content-Description: PHP Generated Data" );

try{
	inicio();

	$filtro = new filtroConsultarContratoConsolidacao ( false );
	$filtro->tipoConsulta = filtroConsultarContratoConsolidacao::$TP_CONSULTA_TRAZER_DADOS_PRORROG;
	$vo = new voContratoInfo();
	$dbprocesso = new dbContratoInfo();
	
	//$filtro->voPrincipal = $vo;
	$filtro->setCdHistorico("N", $vo);
	
	$filtro->isValidarConsulta = false;
	$filtro->setaFiltroConsultaSemLimiteRegistro ();
	
	$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;
	//$filtro->tipoContrato = dominioTipoContrato::getColecaoContratosLAI();
	//setFiltroConsultarContratoProrrogacaoValido($filtro);
	$filtro->faseDemanda = array(dominio::getChaveCheckSimNaoHtml(dominioFaseDemanda::$CD_ASSINADO, constantes::$CD_SIM));
	//traz somente os contratos a vencer nos dias abaixo
	//$filtro->qtdDiasParaVencimento = voMensageria::getNumDiasAlertaGestorContratosAVencer();
	//traz somente os contratos indicados como "serao prorrogados"
	//$filtro->inSeraProrrogado = constantes::$CD_SIM;
	//$filtro->inTemSEISubstituto = constantes::$CD_NAO;
	/*if($inTemDemandaProrrogEmTratamento != null){
		$filtro->inTemDemandaProrrogacao = $inTemDemandaProrrogEmTratamento;
	}*/
	
	$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
	$filtro->cdAtrOrdenacao =
	filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento
	. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
	. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
	. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato;
	
	$dbcontratoinfo = new dbContratoInfo();
	$colecaoPlanilha = $dbcontratoinfo->consultarTelaConsultaConsolidacao($filtro);
	$arrayAtributos = $filtro->getArrayColunasExportarPlanilhaDILCContratos();
	//$filtro = new filtroManterContrato();
	$numColunas = sizeof($arrayAtributos);

	$titulo = "EXPORTAR PLANILHA";

	?>
<meta http-equiv="Content-type" content="text/html;charset=<?=constantes::$CD_CODIFICACAO_PADRAO_ECONTI?>"/>
 <style type="text/css">
 TABLE.conteiner {
	height: 98%;
	width: 100%;
	text-align: left;
	border-width: 0;
	vertical-align: top;
}

TABLE.conteiner table {
	border-collapse: collapse
}

TABLE.tabeladados {
	width: 100%;
	background-color: #ffffff;
	text-align: left;
	vertical-align: top;
	border-collapse: collapse;
}

TH.headertabeladados,TH.headertabeladadosalinhadodireita,TH.headertabeladadosalinhadocentro
	{	
	font-weight: bold;
	color: #fff;
	text-shadow: 0 1px 1px #194b7e;
	background: #006CA9;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 14px;
	
	padding: 0.2em 4px;
	border: 1px solid #FFF;
	border-collapse: collapse;
	text-align: top;
	text-align: left;
}
	/*TH.headertabeladados,TH.headertabeladadosalinhadodireita,TH.headertabeladadosalinhadocentro {
		text-shadow: none;
		color: #000;
		background: #e5e8f0;
		border: solid 1px #777;
	}*/

TD.conteinertabeladados {
	height: 100%;
	vertical-align: top;
	background-color: #F8F8F8;
}

TD.tabeladados,TD.tabeladadosalinhadodireita,TD.tabeladadosalinhadocentro,TD.tabeladadosdestacado,TD.tabeladadosdestacadoamarelo, TD.tabeladadosdestacadoverde,TD.tabeladadosdestacadovermelho,TD.tabeladadosdestacadoazulclaro,TD.tabeladadosdestacadonegrito, TD.tabeladadosdestacadomarrom
	{
	color: #222;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 13px;
	/*font-weight: bolder;*/
	border-right: 1px solid #D3D3D5;
	border-bottom: 1px solid #D3D3D5;
	padding: 4px;
	vertical-align: left;
	color: #000;
	border: 1px solid #aaa;	
}

TD.tabeladadosalinhadoesquerda{
	text-align: left;		
}
  
TD.tabeladadosdestacadoamarelo{
	background-color: yellow;		
}
 </style>
</head>
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
	<TR>
       <TD class="conteinertabeladados">
         <TABLE id="table_tabeladados" class="filtro" cellpadding="0" cellspacing="0">						
             <TBODY>
						<?php
							//colunas a exibir tem a situacao ao final e o numero de ordem no comeco
							$numcolunasAexibir = $numColunas + 1;
						?>
							<TR>													
							<TH class="headertabeladados" colspan=<?=$numcolunasAexibir?>>GOVERNO DO ESTADO DE PERNAMBUCO</TH>
							</TR>
							<TR>
							<TH class="headertabeladados" colspan=<?=$numcolunasAexibir?>>SECRETARIA DA FAZENDA - SEFAZ</TH>
							</TR>							
							<TR>
						<?php
						$colecao = $colecaoPlanilha;
						
						$tamAtributos = sizeof($arrayAtributos);
						
						$dsTitulo = "PLANILHA EXTRAÇÃO DILC :: " . constantes::$nomeSistema;
						$iscontrato = true;
						?>
							<TH class="headertabeladados" colspan=<?=$numcolunasAexibir?>><?=$dsTitulo?></TH>
							</TR>
				             <TR>
				             <?php
				            if(isColecaoVazia($colecao)){
				             $semregistros = " :SEM REGISTROS A EXIBIR.";
							}
				             ?>
							<TD class="tabeladadosdestacadoamarelo" colspan=<?=$numcolunasAexibir?>><?=getTextoHTMLDestacado("ATUALIZADO EM " . getDataHoje() . $semregistros, "red", true, "yellow")?></TD>
							</TR>             
                <TR>
                <TH class="headertabeladados" width="1%">ORDEM</TH>                
                <?php                
                for ($j=0;$j<$tamAtributos;$j++) {
                	$colunaPlanilhaAtual = $arrayAtributos[$j];
                	//$colunaPlanilhaAtual = new colunaPlanilha();
                	
                	$tituloAtributo = $colunaPlanilhaAtual->titulo;
				?>                
                    <TH class="headertabeladados" width="1%"><?=$tituloAtributo?></TH>
                <?php								
                }                
				?>
					
                </TR>
                <?php								
                for ($i=0;$i<sizeof($colecao);$i++) {
                	$registro = $colecao[$i];
                ?>
                <TR>
	                <?php					
	                echo "<TD class='tabeladados' width='1%'>". ($i+1) . "</TD>";
	                for ($k=0;$k<$tamAtributos;$k++) { 
	                	$colunaPlanilhaAtual = $arrayAtributos[$k];
	                	//$colunaPlanilhaAtual = new colunaPlanilha();	                	
	                	$valorAtributo = $colunaPlanilhaAtual->getValorCampoRegistro($registro);
	                ?>                
                    <TD class="tabeladados"><?=$valorAtributo?></TD>
	                <?php								
	                }
	                ?>
                </TR>					
                <?php
				}				
				?>
                
            </TBODY>
            <SCRIPT language="JavaScript" type="text/javascript">
				window.close();
			</script>
        </TABLE>
       </TD>
       </TR>
    </TBODY>
</TABLE>
</FORM>

</HTML>
<?php 
}catch(Exception $ex){
	putObjetoSessao("vo", $vo);
	tratarExcecaoHTML($ex, $vo, "mensagemErro.php");	
}
?>
