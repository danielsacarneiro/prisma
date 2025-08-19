<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."bibliotecaSEI.php");
include_once(caminho_util."bibliotecaSistemasExternos.php");
include_once(caminho_util."constantes.class.php");

try{	
	//inicia os parametros
	inicio();

	$titulo = "MENU de Funï¿½ï¿½es";
	setCabecalho($titulo);
	
	include_once(caminho_util. "dominioTabelas.php");
	
	//$objWS = getObjetoComunicacaoSEI();	

	$SEI = "1500000387.000421/2024-23";
	
	$vo = new vocontrato();
	$vo->anoContrato = 2022;
	$vo->cdContrato = 16;
	$vo->tipo = 'C';
	$vo->cdEspecie = "TA";
	$vo->sqEspecie = 2;
	
	
	/*$vodoc = new voDocumento();
	$vodoc->ano = 2024;
	$vodoc->cdSetor = 2;
	$vodoc->tp = "CT";
	$vodoc->sq = 33;
	
	echo "este doc " . $vodoc->getNmArquivoUploadSEI($vo, "NOME DA EMPRESA");*/
	//echo "concluiu? " . concluirProcessoSEI($objWS, $SEI);
	
	//4 - inclui documento gerado em processo existente	
	//incluirDocumento($objWS, $SEI, "teste");
	
	//varDumpAdmin(executarComandoManual($objWS, "listarSeries"));	
	//varDumpAdmin(executarComandoManual($objWS, "listarTiposConferencia"));
	//varDumpAdmin(executarComandoManual($objWS, "listarUnidades"));
	//varDumpAdmin(executarComandoManual($objWS, "listarTiposProcedimento"));
	
	//$ret = executarComandoManual($objWS, "listarUsuarios");
	
	/*$ret = $objWS->listarUsuarios(
			constantes::$ID_SISTEMA_SEI_ECONTI
			, constantes::$ID_SERVICO_SEI
			, dominioTabelas::getColecaoUnidades()[dominioTabelas::$CD_UNID_GEAC_APOST]
			);
	
	varDumpAdmin($ret);*/
	
	/*echooAdmin ("total " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(null, null, false));
	echooAdmin ("PROFISCO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, null, false));
	echooAdmin ("PROFISCO MEIO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, dominioAreaSEFAZ::$IN_AREA_MEIO, false));
	echooAdmin ("PROFISCO FIM " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_PROFISCO, dominioAreaSEFAZ::$IN_AREA_FIM, false));
	

	echooAdmin ("<BR>TESOURO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, null, false));
	echooAdmin ("TESOURO MEIO " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, dominioAreaSEFAZ::$IN_AREA_MEIO, false));
	echooAdmin ("TESOURO FIM " . voContratoQTDCentralIT::getSaldoPorFonteRecurso(dominioCaracteristicasContratoConsumo::$CD_SALDO_TESOURO, dominioAreaSEFAZ::$IN_AREA_FIM, false));*/
	
	//echooAdmin(getSQLDataContratoEventoTermoNaoNumerado());
	
		
	/*Entrada
	SiglaSistema Valor informado no cadastro do sistema realizado no SEI
	IdentificacaoServico Valor informado no cadastro do serviï¿½o realizado no SEI
	IdUnidade Valor informado no cadastro do serviï¿½o realizado no SEI
	IdUsuario Opcional. Filtra determinado usuï¿½rio.*/	
	

	$vocontrato = new vocontrato();
	$vocontrato->anoContrato = 2024;
	$vocontrato->cdContrato = 9;
	/*$vocontrato->tipo = 'T';
	$vocontrato->cdEspecie = "CM";
	$vocontrato->sqEspecie = 1;*/
	
	$db = new dbcontrato();
	$filtro = new filtroManterContrato(false);
	$filtro->anoContrato = $vocontrato->anoContrato;
	$filtro->cdContrato = $vocontrato->cdContrato;
	$filtro->tipo = $vocontrato->tipo;
	$filtro->cdEspecie = "CM";
	$filtro->sqEspecie = 1;
	$filtro->inDesativado = "N";
	
	/*$colecao = $db->consultarTelaConsulta(array($filtro));
	$registro = $colecao[0];	
	$vocontrato->getDadosBanco($registro);*/
	

	//$token = acessoRemessaTCE::getTokenAcesso($registro);
	
    /*$array = consultarProcessoContratacaoTCE(array($token, $registro));
    varDumpAdmin($array);*/
	

	$SEI = "1500000349.000001/2025-84";	
	$SEI = "1500000349000001202584";
	//dominioTabelas::$IS_SERVIDOR_SEI_TREIN = true;
	
	$vodemtram = new voDemandaTramitacao();
	$vodemtram->cd = 663;
	$vodemtram->ano = 2023;
	$vodemtram->sq = 2;
	$dbdemandatram = new dbDemandaTramitacao();
		
	$vodemtram = $dbdemandatram->consultarPorChaveVO($vodemtram);	
	
	$vodemtram->sq = null;
	$vodemtram->dhUltAlteracao = getData($vodemtram->dhUltAlteracao);
	$vodemtram->dtReferencia = getData($vodemtram->dtReferencia);
	$vodemtram->dhInclusao = getData($vodemtram->dhInclusao);
	$vodemtram->prt = $SEI;
	$vodemtram->unidadedestino = array(110011582, 110011584);
	$vodemtram->textoTram = "finalmente";
	$vodemtram->despachoSEI = "DESPACHO CORRETO";
		
	//$dbdemandatram->encaminhar($vodemtram);	
	
	//varDumpAdmin($vodemtram->getMensagemRetornoTelaSucesso());
	
	$idbloco = 46637;
	//$ret = consultarBlocoSEI($idbloco);
	//$ret = incluirDocumentoBlocoSEI("0198061", $idbloco);	
	varDumpAdmin($ret);
	
	varDumpAdmin (getColecaoUnidadesSEIFormatada());
	
	
	/*$cancelou = disponibilizacaoBlocoSEI($idbloco, false);
	varDumpAdmin($cancelou);

	$incluiu = executarComandoManual($objWS, "incluirDocumentoBloco", $array) !== false;
	if(!$incluiu){
	    throw new excecaoGenerica("Inclusão do doc. '$numDocSEI' no bloco '$idbloco' não realizada!");
	}
	
	$disponibilizou = disponibilizacaoBlocoSEI($idbloco, true) !== false;
	if(!$disponibilizou){
	    throw new excecaoGenerica("Disponibilização do bloco '$idbloco' não realizada!");
	}*/
	
	
	
	//$ret = consultarBlocoSEI($idbloco);
	//varDumpAdmin($ret);
	
	//$ret = enviarProcessoSEI($SEI, array(110011582, 110011584), "testando andamento para unidade sem email");
	//varDumpAdmin($ret);
	
	// DILC "110006494";
	// SECRETARIA DILC "110011584"
	//geac 110011582	
	
	/*$ret = listarUnidadesSEI();
	varDumpAdmin($ret);*/
	?>

<HTML>

<style>
  .destaque-sublinhado-ondulado {
    text-decoration: underline wavy red; /* Cor, estilo */
  }

  .destaque-sublinhado-pontilhado {
    text-decoration: underline dotted blue;
  }
</style>

<p>Esta palavra tem um <span class="destaque-sublinhado-ondulado">sublinhado ondulado</span>.</p>
<p>Esta palavra tem um <span class="destaque-sublinhado-pontilhado">sublinhado pontilhado</span>.</p>

2.
<style>
  .destaque-circulo {
    display: inline-block;
    border: 2px solid green;
    border-radius: 50%; /* Cria um cï¿½rculo se largura e altura forem iguais */
    padding: 0.2em 0.4em; /* Ajuste o padding para o tamanho do cï¿½rculo */
  }
</style>

<p>Esta palavra estï¿½ em um <span class="destaque-circulo">cï¿½rculo</span>.</p>

3.
<style>
  .destaque-caixa {
    background-color: lightyellow;
    color: black;
    border: 1px solid orange;
    padding: 0.1em 0.3em;
  }

  .destaque-borda-arredondada {
    background-color: lightyellow;
    border: 2px solid blue;
    border-radius: 5px;
    padding: 0.1em 0.3em;
  }
</style>

<p>Esta palavra estï¿½ em uma <span class="destaque-caixa">caixa de destaque</span>.</p>
<p>Esta palavra tem uma <span class="destaque-borda-arredondada">borda arredondada</span>.</p>
<HEAD>

<link rel="stylesheet" href="estilo.css"/>
<script type="text/javascript" src="jquery-1.4.2.js"></script>

<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_treemenu.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_select.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>

<SCRIPT language="javascript">

function inicio(){
	getDiasBissextoAMAisIntervaloDatas();
}

function getDiasBissextoAMAisIntervaloDatas(){
	var datainicio = "28/02/2023";
	var datafim = "01/03/2028";
	
	var anoinicio = getAnoData(datainicio);
	var anofim = getAnoData(datafim);

	var dif = anofim - anoinicio;
	var qtdAnosBissextos = parseInt(dif/4);

	//se as datas inicio ou fim forem dia 29/02, nao devem contar como bissexto, posto que ja serao contabilizadas na qtd de dias entre as datas

	//presume que os anos inicio e fim sao bissextos pra depois remover caso contrario, dai a soma de +1
	qtdAnosBissextos = qtdAnosBissextos + 1;
	var retorno = qtdAnosBissextos;

	if(!isAnoBissexto(anoinicio) || (isAnoBissexto(anoinicio) && isDataMaior("28/02/"+anoinicio, datainicio, true))){
		alert("removeu ano inicio");
		retorno--;
	}
	if(!isAnoBissexto(anofim) || (isAnoBissexto(anofim) && !isDataMaior("29/02/"+anofim, datafim, true))){
		alert("removeu ano fim");
		retorno--;
	}

	if(retorno < 0){
		retorno = 0;
	}
		
	alert(retorno);
	return retorno;
}

</SCRIPT>
</HEAD>


<BODY CLASS="paginadados" onload=''>
	<FORM name="frm_principal" method="post">
		<INPUT type="hidden" id="id_contexto_sessao" name="id_contexto_sessao" value=""> 
		<INPUT type="hidden" id="evento" name="evento" value=""> 
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?php 
        			echo cabecalho;	
        			?>
        			<TR>
            			<TD class="conteinerconteudodados">
            			 <DIV id="div_conteudodados" class="conteudodados">
							<TABLE id="table_conteudodados" class="conteudodados" cellpadding="0" cellspacing="0">
	            <?php	
	            echo getHTMLTextoSpanCaixa("FiltroApost.Robï¿½");
	            
	            echo getInputText("asd", "asd", "daniel", null, 20, null, "onBlur=copiarTextoParaAreaTransferencia('asdasassdsasddsa','teste');");
	            $conteudo = getInputText("teste", "teste", "daniel");
	            //echo getInputHidden("teste", "teste", "daniel");
	            $array = array('qq', $conteudo, null, true);
	            /*$nmDiv = $pArray[0];
	            $conteudoDiv = $pArray[1];
	            $titulo = $pArray[2];
	            $visivel = $pArray[3];
	            $class = $pArray[4];
	            $corTexto = $pArray[5];
	            $semTagDIVFinal = $pArray[6];*/
	             
	            echo getDivHtmlExpansivelArray($array);
	            
	            //getInputHidden($idText, $nmText, $value=null, $complementoHTML = null) {
	            
	            $vocontratoconsulta = new vocontrato();
	            $vocontratoconsulta->anoContrato = $filtro->anoContrato;
	            $vocontratoconsulta->cdContrato = $filtro->cdContrato;
	            $vocontratoconsulta->tipo = $filtro->tipoContrato;
	            	            	           	             
	            $arrayComplementoHTML = array (
	            		" ",
	            		" ",
	            		" ",
	            		" multiple ",
	            		" ",
	            );
	            
	            $pNmCampoCdContrato = vocontrato::$nmAtrCdContrato;
	            $pNmCampoAnoContrato = vocontrato::$nmAtrAnoContrato;
	            $pNmCampoTipoContrato = vocontrato::$nmAtrTipoContrato;
	            
	            $arrayNmCamposFormularioContrato[0] = $pNmCampoCdContrato;
	            $arrayNmCamposFormularioContrato[1] = $pNmCampoAnoContrato;
	            $arrayNmCamposFormularioContrato[2] = $pNmCampoTipoContrato;
	            
	            $pArray = array($vocontratoconsulta,
	            		constantes::$CD_CLASS_CAMPO_NAO_OBRIGATORIO,
	            		NULL,
	            		NULL,
	            		false,
	            		FALSE,
	            		FALSE,
	            		FALSE,
	            		$arrayComplementoHTML,
	            		$arrayNmCamposFormularioContrato,	            		
	            		true
	            );
	             
	            getContratoHTMLArray($pArray);	            	 
	            
	            $idCdORgaoInterveniente = voContratoInfo::$nmAtrCdOrgaoInterveniente;	            
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $idCdORgaoInterveniente;
	            $arrayParamOrgao[] = $filtro->cdOrgaoInterveniente;
	            $arrayParamOrgao[5] = true;
	            echo " Interveniente: ".getComponenteHTMLOrgao($arrayParamOrgao) . "&nbsp";	            
	            ?>

                    				                				
            				</TABLE>
            				<?=$tam?>
            			</TD>
        			</TR>        			
    			</TBODY>
			</TABLE>
		</FORM>
</BODY>
<script type="text/javascript" src="script.js"></script>
</HTML>
<?php 
}catch(Exception $ex){
	echo $ex->getTrace() . "<br>";
	echo $ex->getMessage();
	//tratarExcecaoHTML($ex, null, "funcoes/mensagemErro.php");
}
?>
