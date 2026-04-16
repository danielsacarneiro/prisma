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
	include_once(caminho_vos. "stdClassArray.php");
	
	//$objWS = getObjetoComunicacaoSEI();
	

	// -------------------------------------------------------------------------
	// EXECUTANDO A BUSCA
	// -------------------------------------------------------------------------
	
	
	/*$objWS = getObjetoComunicacaoSEI();
	$idunidadegeac = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);	
	$ret = listarAndamentos('1500000070.001383/2025-71', array($objWS, $idunidadegeac));
	
	$std = new stdClassSEIAndamento($ret[0]);*/
	
	/*$colecao = consultarContratosAlerta();
	$registro = $colecao[0];
	$vocontrato = vocontrato::getVOContratoConsolidacaoTermoATUAL($registro);
	varDumpAdmin($vocontrato);
	
	$naoIncluirAlerta = isMaterContrato($vocontrato) && getQtdDiasEntreDatas($vocontrato->dtVigenciaInicial, $vocontrato->dtVigenciaFinal) > 181;
	varDumpAdmin($naoIncluirAlerta);
	varDumpAdmin(getQtdDiasEntreDatas($vocontrato->dtVigenciaInicial, $vocontrato->dtVigenciaFinal));
	varDumpAdmin($registro[filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento]);*/
	
	//limparBlocoDocumento('1033443', true, array(null, dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC_APOST)));
	//limparBlocoDocumento('1033433');
	
	
	//listarContratosProgramaIntegridadeObrigatorio();
	
	
	//manterDadosContratoPEIntegrado();
	
	
	//imprimeColecao($reteorno);
	
	$vocontrato = new vocontrato();
	$vocontrato->anoContrato = 2022;
	$vocontrato->cdContrato = 34;
	$vocontrato->tipo = 'C';
	

	$filtro = getFiltroMensageriaAEnviarEmail();
	$filtro->inVerificarFrequencia = null;
	$filtro->tpVigenciaContrato = dominioTpVigencia::$CD_OPCAO_VIGENTES;
	
	$log .= getLogComFlagImpressao("<br>Verificador de Frequência do email: '$filtro->inVerificarFrequencia'.");
	
	$dbMensageria = new dbMensageria ();
	$colecao = $dbMensageria->consultarTelaConsulta ( new voMensageria (), $filtro );
	imprimeColecao($colecao);
	
	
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
	            
	            echo getLinkPesquisaJS(caminho_funcoesHTML . voUsuarioInfo::getNmTabela()."/pesquisaSatisfacao.php", null, "lupa.png", true, true);
	            $count = 0;
	            echo getMensagemPorPrazoSemAtividade($count, null, dominioSetor::$CD_SETOR_GEAC)[0];
	            echo getMensagemPorPrazoSemAtividade($count, null, dominioSetor::$CD_SETOR_GEAC, true)[0];
	            
	            echo getHTMLTextoSpanCaixa("FiltroApost");
	            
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
