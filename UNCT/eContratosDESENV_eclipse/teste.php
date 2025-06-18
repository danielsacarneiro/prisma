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
	$vocontrato->anoContrato = 2022;
	$vocontrato->cdContrato = 21;
	$vocontrato->tipo = 'P';
	$vocontrato->cdEspecie = "CM";
	$vocontrato->sqEspecie = 1;
	
	$db = new dbcontrato();
	$filtro = new filtroManterContrato(false);
	$filtro->anoContrato = $vocontrato->anoContrato;
	$filtro->cdContrato = $vocontrato->cdContrato;
	$filtro->tipo = $vocontrato->tipo;
	$filtro->cdEspecie = "CM";
	$filtro->sqEspecie = 1;
	$filtro->inDesativado = "N";
	
	$colecao = $db->consultarTelaConsulta(array($filtro));
	$registro = $colecao[0];	
	
	$vocontrato->getDadosBanco($registro);

	
	$textoExemplo = "
Messagem:excecaoGenerica->NOTA DE EMPENHO DATA DO EMPENHO: NÚMERO: FOLHA: 1207/07/2022 2022NE000095 UNIDADE GESTORA EMITENTE: CÓDIGO UG: GESTÃO: CREDOR: ENDEREÇO DO CREDOR: U.F.: CEP:CIDADE: CÓDIGO U.O.: PROGRAMA DE TRABALHO: IMPORTÂNCIA:NAT. DA DESPESA: FONTE: IMPORTÂNCIA POR EXTENSO: UCP-PE PROFISCO 150110 00001 VS DATA COMERCIO & DISTRIBUICAO LTDA 07.268.152/0004-61 ROD ANTONIO HEIL N. 800 ITAJAI SC 88316001 TREZENTOS MIL, CENTO E QUARENTA E DOIS REAIS 00109 04.129.0587.3441.1724 4.4.90.40 0103004757 300.142,00 MODALIDADE DE EMPENHO: TIPO DE DESPESA: Nº DA N.E. DE REFERÊNCIA: LICITAÇÃO: MODALIDADE DA LICITAÇÃO: REFERÊNCIA LEGAL NÚMERO DO PROTOCOLO: CONVÊNIO: 3 - GLOBAL 1501102022000027 7 - PREGAO ELETRONICO LEI FEDERAL Nº 8.666/93, ART.42. §5º(LICITAÇÕES PROMOVIDAS COM RECURSOS DE DOADOR/FINANCIADOR ESTRANGEIRO). 1 - NORMAL CRONOGRAMA DE DESEMBOLSO JANEIRO: FEVEREIRO: MARÇO: ABRIL: MAIO: JUNHO: JULHO: AGOSTO: SETEMBRO: OUTUBRO: NOVEMBRO: DEZEMBRO: 0,00 0,00 0,00 0,00 0,00 0,00 0,00 300.142,00 0,00 0,00 0,00 0,00 FICHA FINANCEIRA: 2022.150110.00001.0103004757.44000000.776 - OPERAÇÕES DE CRÉDITO - Operações de Crédito CNPJ: CNPJ: 10.572.014/0010-24 CONTRATO: CEO: 00032/2022-PROFISCO-150110 150110.2022.CEO.000037 ITENS DO EMPENHO ITEM CÓDIGO DO ITEM ITEM DE GASTO ESPECIFICAÇÃO QUANTIDADE UNIDADE DE FORNECIMENTO PREÇO UNITÁRIO PREÇO TOTAL 1 518900-44.4.90.40.01 ATUALIZACAO DE LICENCA PARA USO DE SOFTWARE - IBM SPECTRUM PROTECT SUITE, FRONT-END TERABYTE (101-250) ANNUAL SW SUBSCRIPTION & SUPPORT RENEWAL, PART NUMBER E0LUXLL,VERSAO ATUALIZADA,PARA LINUX, AIX E WINDOWS- Marca:NENHUMA MARCA REGISTRADA 12,00 UNIDADE 7.516,0000 90.192,00 2 463278-84.4.90.40.01 ATUALIZACAO DE LICENCA PARA USO DE SOFTWARE - TIPO IBM DB2 ENTERPRISE SERVER EDITION PROCESSOR VALUE UNIT (PVU),SW SUBSCRIPTION & SUPPORT,VERSAO RENEWAL,PARA: LINUX, AIX E WINDOWS- Marca:NENHUMA MARCA REGISTRADA 650,00 UNIDADE DE VALOR DO PROCESSADOR 323,0000 209.950,00 NOTA DE EMPENHO DATA DO EMPENHO: NÚMERO: FOLHA: 2207/07/2022 2022NE000095 ALFREDO OTTONI DE CARVALHO NETO conforme Decreto Estadual nº 46.837, de 5 de dezembro de 2018. Documento assinado digitalmente por: A autenticidade do documento e as informações da assinatura podem ser conferidas no site: DULCINEA MARIA ALVES DA SILVA https://efisco.sefaz.pe.gov.br/sfi_fin_gfu/PRConsultarDocumentoDigital?Doc=2022NE00009515011000001 RESPONSÁVEL PELA EMISSÃO: OBSERVAÇÃO AQUISIÇÃO DE RENOVAÇÃO DE LICENÇAS DE USO DOS SOFTWARES IBM SPECTRUM PROTECT SUITE E DB2 ENTERPRISE EDITION,ITEM 1,2, PL. 0005.2022.CL II- PRO.PE.0005.PROFISCO, CIS.360 E 134/2022-STI/SEFAZ,1500000195.000128/2021-71. LOCALIDADE DE ENTREGA: TOTAL 300.142,00 RUA IMPERADOR DOM PEDRO II, 00. EDIFICIO SEDE DA SEFAZ ANDAR 5, SL.507/508.--- Metadados do PDF --- CreationDate: 2022-07-11T09:36:44+00:00 Creator: PDFium Producer: PDFium Pages: 2 ------------------------
";
	//$retorno = extrairDadosTexto($textoExemplo);
	$retornovalor = extrairDadosTextoSemZero($textoExemplo);
	varDumpAdmin($retornovalor[0]["valor"]);
	//varDumpAdmin($retorno);
	
	varDumpAdmin($retorno["datas"]);
	varDumpAdmin($retorno["cnpjs"]);
	varDumpAdmin($retorno["cpfs"]);
	varDumpAdmin($retorno["valores_financeiros"]);
	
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
