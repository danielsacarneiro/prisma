<?php
include_once("config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."bibliotecaSEI.php");
include_once(caminho_util."bibliotecaSistemasExternos.php");
include_once(caminho_util."constantes.class.php");

try{	
	//inicia os parametros
	inicio();

	$titulo = "MENU de Funcoes";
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
	
	/*$vodemtram = new voDemandaTramitacao();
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
	$vodemtram->despachoSEI = "DESPACHO CORRETO";*/
		
	//$dbdemandatram->encaminhar($vodemtram);	
	
	//varDumpAdmin($vodemtram->getMensagemRetornoTelaSucesso());
	
	$idbloco = 1033443;
	//$ret = consultarBlocoSEI($idbloco);
	//$ret = incluirDocumentoBlocoSEI("0198061", $idbloco);	

	//dominioTabelas::$IS_SERVIDOR_SEI_TREIN = true;
	$removertudo = false;
	//limparBlocoDocumento($idbloco, !$removertudo);
	
	$sei = "1500000377000032202506";
	//$class = getStdClassSEIProcesso($sei, null, "S", "S");
	//$stdClassSEI = new stdClassSEIProcesso($ret);
	//$colecao = $stdClassSEI->UnidadesProcedimentoAberto;
	
	//varDumpAdmin($colecao);
	//varDumpAdmin($ret);
	
	$dbdemanda = new dbDemanda();
	$vodemanda = new voDemanda();
	$vodemanda->cd = 557;
	$vodemanda->ano = 2025;	 
	
	//$vodemanda = $dbdemanda->consultarPorChaveTelaColecaoContrato($vodemanda);
	//varDumpAdmin($vodemanda);
	//$retorno = $dbdemanda->receberSEIDemanda($vodemanda);
	//varDumpAdmin($retorno->getMensagemRetornoTelaSucesso());
	
	$vocontratoconsumoitem = new voContratoConsumoItem();
	$vocontratoeventoitem = new voContratoEventoItem();
	$vocontrato = new vocontrato();
	$vocontrato->anoContrato = 2022;
	$vocontrato->tipo = 'P';
	$vocontrato->cdContrato = 27;
	$vocontrato->cdEspecie = 'TA';
	$vocontrato->sqEspecie = 4;
	
	$vocontratoevento = new voContratoEvento();
	$vocontratoevento->vocontrato = $vocontrato;
	$vocontratoevento->sq = 5;
	
	$vocontratoeventoitem->vocontratoevento = $vocontratoevento;
	$vocontratoeventoitem->cdItem = 5220467;
	$vocontratoconsumoitem->vocontratoeventoitem = $vocontratoeventoitem;

	$filtro = new filtroConsultarContratoConsumoItemSaldo(false);
	setFiltroContratoConsumo($filtro, $vocontratoconsumoitem, true, true);
	//varDumpAdmin(voentidade::getAtributosNaoEstaticos($filtro, false, true));
	$filtro->isSaldoTACumulavel = false;	
	$colecao = consultaSaldoUsadoPorAmbasAsAreas($filtro, $levantarExcecao);
	varDumpAdmin($colecao);
	
	//varDumpAdmin($class->getValorAtributo($class::$ProcedimentoFormatado));	
	//varDumpAdmin($class->Sigla);	
	
		
	/*$voDemanda = new voDemanda();
	//$voDemanda->cd = 480;
	//$voDemanda->ano = 2025;
	$SEI = "1500000165000190202381";
	$voDemanda->prt = $SEI;
	$voDemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
	$voDemanda->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_FAZER;
	
	$filtro = new filtroManterDocumento(false);
	$filtro->vodemanda = $voDemanda;
	$dbconexaoDemanda = new dbDocumento();	
	$colecao = $dbconexaoDemanda->consultarDocumentoDemanda($filtro);		
	$colecaoDemanda = getColecaoVOEntidadeDeUMAColecaoRegistroArray(array($colecao, new voDemanda()));	
	
	$voDemandaconsulta = new voDemanda();
	$voDemandaconsulta->cd = 480;
	$voDemandaconsulta->ano = 2025;	
	$chave = $voDemandaconsulta->getValorChavePrimaria();
	
	$arrayparam = array($colecao, new voDocumento());
	$arrayparam[6] = array(voDemanda::$nmAtrAno => $voDemandaconsulta->ano, voDemanda::$nmAtrCd => $voDemandaconsulta->cd);
	$colecaoDocs = getColecaoVOEntidadeDeUMAColecaoRegistroArray($arrayparam);	
	imprimeColecao($colecaoDocs);*/
	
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
