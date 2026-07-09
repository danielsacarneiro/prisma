<?php 
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util. "select.php");
include_once(caminho_lib. "filtroManter.php");
include_once(caminho_vos. "vocontrato.php");

try{
	inicio();
	
	$nmFiltroExportar = @$_GET [filtroManter::$ID_REQ_NmFiltroExportarPlanilha];
	$filtro = getObjetoSessao($nmFiltroExportar);	
	$colecaoPlanilha = $filtro->consultarExportarPlanilha();
					
	$titulo = "EXPORTAR PLANILHA";
	
	//$filtro = new filtroConsultarContratoConsolidacao();
	$isplanilhaLAI = getAtributoComoBooleano($filtro->inFiltroLAI);
	$isplanilhaRoboApost = getAtributoComoBooleano($filtro->inFiltroPlanilhaRoboApostilamento);
	//varDumpAdmin("apost $isplanilhaRoboApost");
	
	//throw new excecaoAlteracaoEspecificaInvalida("apost $isplanilhaRoboApost");	
	if($isplanilhaLAI){
		gerarPlanilhaContratosLAI($filtro, $colecaoPlanilha);
		echo "<script>alert('Planilha gerada com sucesso. Verifique na pasta ".getPastaExportacao(false)."');window.close()</script>";
		//echo "<script>alert('Planilha gerada com sucesso. Verifique na pasta ".getPastaExportacao(false)."');</script>";
	}else if($isplanilhaRoboApost){
		$tamplanilha = sizeof($colecaoPlanilha);
		if($tamplanilha > 40){
			throw new excecaoGenerica("Tamanho máximo da planilha extrapolado.");
		}
		
		gerarPlanilhaExportacaoApostilamentoRobo($filtro, $colecaoPlanilha);
		echo "<script>alert('Planilha gerada com sucesso. Verifique na pasta ".getPastaExportacao(false, true)."');window.close()</script>";
	}else{
	    /*header('Content-Type: application/vnd.ms-excel; charset=utf-8');
	    header('Content-Disposition: attachment; filename="nome_arquivo_' . date('Ymd_His') . '.xls"');
	    // Headers adicionais para compatibilidade com navegadores antigos (não sempre necessários)
	    header('Pragma: no-cache');
	    header('Expires: 0');*/
	    
	    // É CRUCIAL que não haja NADA antes dessas linhas de header(), nem mesmo espaços em branco ou HTML.
	    // Se houver, o PHP emitirá um erro de "Headers already sent".
	    
	    // Opcional: Desativar a exibição de erros no navegador para não poluir o arquivo Excel
	    ini_set('display_errors', 0);
	    error_reporting(E_ALL);
	    
	    // Define os cabeçalhos HTTP para indicar que é um arquivo Excel e forçar o download
	    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
	    header('Content-Disposition: attachment; filename="nome_arquivo_'. date('Ymd_His') .'.xls"');
	    
	    // Cabeçalhos adicionais para compatibilidade e controle de cache (especialmente para IE)
	    header('Pragma: no-cache');
	    header('Expires: 0');
	}

?>
<head>
<meta http-equiv="Content-type" content="text/html;charset=<?=constantes::$CD_CODIFICACAO_PADRAO_ECONTI?>"/>
<title><?=$titulo?></title>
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
							<TR>
							<TH class="headertabeladados" rowspan=3 width=1%>
							<?php
							$numColunas = sizeof($filtro->getArrayColunasExportarPlanilha());
							//so o filtro de contrato faz a extracao pra LAI
							//$isExtracaoLAI = $filtro->nmFiltro == "filtroManterContrato";
							$isExtracaoLAI = $isplanilhaLAI;							
								
							//colunas a exibir tem a situacao ao final e o numero de ordem no comeco
							$numcolunasAexibir = $numColunas;
							if($isExtracaoLAI){
								//se for da LAI acrescenta 2 colunas = EM EXECUCAO e SITUACAO
								$numcolunasAexibir = $numcolunasAexibir + 2;
							}
							$nmcolunascomimagem = $numcolunasAexibir-1;
							//echo getImagem(email_sefaz::$NM_IMAGEM_SEFAZLOGO_HTML, 1, "SEFAZ", null, true);
							echo "<img  title='SEFAZ' src='https://drive.google.com/file/d/1IW4dUFQsqGyMAJB2JPC11Yul8yj283yj/view?usp=sharing'>";
							?>
							</TH>
													
							<TH class="headertabeladados" colspan=<?=$nmcolunascomimagem?>>GOVERNO DO ESTADO DE PERNAMBUCO</TH>
							</TR>
							<TR>
							<TH class="headertabeladados" colspan=<?=$nmcolunascomimagem?>>SECRETARIA DA FAZENDA - SEFAZ</TH>
							</TR>							
							<TR>
						<?php
						$arrayAtributos = $filtro->getArrayColunasExportarPlanilha();
						$colecao = $colecaoPlanilha;
						
						$tamAtributos = sizeof($arrayAtributos);
						
						$dsTitulo = "PLANILHA EXTRAÇÃO " . constantes::$nomeSistema;
						if($isExtracaoLAI){
							$dsTitulo = "ANEXO IX - MAPA DE CONTRATOS (ITEM 12.1 DO ANEXO I, DA PORTARIA SCGE No 27/2022)";
							$iscontrato = true;
							if(existeItemNoArrayOuString(dominioTipoContrato::$CD_TIPO_CONVENIO, $filtro->tipo)){
								$dsTitulo = "ANEXO VI - MAPA DE ACORDOS DE COOPERAÇÃO TÉCNICA (ITEM 9.3 DO ANEXO I, DA PORTARIA SCGE No 27/2022)";
								$iscontrato = false;
							}
						}
						?>
							<TH class="headertabeladados" colspan=<?=$nmcolunascomimagem?>><?=$dsTitulo?></TH>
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
                <TH class="headertabeladados" width="1%">ORDEM [3]</TH>                
                <?php                
                for ($j=0;$j<$tamAtributos;$j++) {
                	$colunaPlanilhaAtual = $arrayAtributos[$j];
                	//$colunaPlanilhaAtual = new colunaPlanilha();
                	
                	$tituloAtributo = $colunaPlanilhaAtual->titulo;
				?>                
                    <TH class="headertabeladados" width="1%"><?=$tituloAtributo?></TH>
                <?php								
                }
                
                if($isExtracaoLAI){
				?>
					<TH class="headertabeladados" width="1%">SITUAÇÃO [20]</TH>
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
	                
	                if($isExtracaoLAI){
	                ?>
	                <TD class="tabeladados" width="1%">EM EXECUÇÃO</TD>
	                <?php								
	                }
	                ?>	                	                
                </TR>					
                <?php
				}				
				/*if($iscontrato){
					include_once 'rodape.extracao.LAI.php';
				}*/
				?>
                
            </TBODY>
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
