<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");

try{
//inicia os parametros
inicio();
$chave = @$_GET["chave"];
$titulo = "DETALHAR " . voDemanda::getTituloDemandaMETASJSP();
setCabecalho($titulo);

$vo = new voDemanda();
$filtro = new filtroConsultarDemandaUsuario(false);
$filtro->nmAtributoACompararPeriodoConsulta = voDemanda::$nmAtrDtReferencia;
$vocontratoExcepto = $vocontrato = new vocontrato();
$vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
$filtro->situacao = dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA;
$filtro->vocontrato = $vocontrato;

$filtro->voPrincipal = $vo;

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$dbprocesso = NEW dbDemandaTramitacao();
$mesFiltro = getAtributoHTMLGETouPOST(filtroConsultarDemandaUsuario::$ID_REQ_MES);
$filtro->mesFiltro = $mesFiltro;

$ano = getAtributoHTMLGETouPOST(voDemanda::$nmAtrAno);
if(!isAtributoValido($ano)){
	$ano = getAnoHoje();
}
$filtro->anoFiltro = $ano;
$filtro->setCdHistorico(constantes::$CD_NAO, $vo);

$colecao = $dbprocesso->consultarMetasTramitacao($filtro);

//TERMOS ADITIVOS
/*$vocontratoExcepto->cdEspecie = array(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER, dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO);
$filtro->vocontrato = null;
$filtro->vocontratoExcepto = $vocontratoExcepto;
$colecaoAditivos = $dbprocesso->consultarTelaConsulta($vo,$filtro);

//TERMOS ADITIVOS
$vocontrato->cdEspecie = dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
$filtro->vocontrato = $vocontrato;
$filtro->vocontratoExcepto = null;
$colecaoApost = $dbprocesso->consultarTelaConsulta($vo,$filtro);*/

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$inConsultaHTML = getInConsultarHTMLString();

?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_oficio.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_demanda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_moeda.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_checkbox.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

<?php 
//getFuncaoJSDetalhar()
?>

function detalharDemandaRendimento(){
	funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta")){
            return;
    }
	chave = document.frm_principal.rdb_consulta.value;
    url = "../demanda_gestao/detalharDemandaRendimento.php?funcao=" + funcao + "&chave=" + chave + "&lupa=S";	
    abrirJanelaAuxiliar(url, true, false, false);
}

</SCRIPT>
<?=setTituloPagina($vo->getTituloDemandaRendimentoJSP())?>
</HEAD>
<BODY class="paginadados" onload="">
	  
<FORM name="frm_principal" method="post" action="<?=getLinkManter("exibirMetaGEAC.php");?>">

<INPUT type="hidden" name="utilizarSessao" value="N">
<INPUT type="hidden" id="numTotalRegistros" value="<?=$numTotalRegistros?>">
<INPUT type="hidden" name="consultar" id="consultar" value="N">    

<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    <TBODY>
		<TR>
		<TD class="conteinerfiltro">
        <?=cabecalho?>
		</TD>
		</TR>
<TR>
    <TD class="conteinerfiltro">
    <DIV id="div_filtro" class="div_filtro">
    <TABLE id="table_filtro" class="filtro" cellpadding="0" cellspacing="0">
        <TBODY>
			<TR>
                <TH class="campoformulario" nowrap width="1%">
                       <?php                        
                        	/*$comboMeses = new select(dominioMeses::getColecao());
                        	echo "Mês " . $comboMeses->getHtmlCombo(filtroConsultarDemandaUsuario::$ID_REQ_MES
                        			,filtroConsultarDemandaUsuario::$ID_REQ_MES
                        			,$filtro->mesFiltro
                        			, true
                        			, "camponaoobrigatorio"
                        			, true
                        			, " onChange='frm_principal.submit();'");*/
                        	
                        	$selectExercicio = new selectExercicio ();
                        	echo " Ano ". $selectExercicio->getHtmlCombo (voDemanda::$nmAtrAno, 
                        			voDemanda::$nmAtrAno, 
                        			$ano, 
                        			true
                        			, "campoobrigatorio"
                        			, false
                        			, " onChange='frm_principal.submit();' required");
                       ?>                
				</TH>
            </TR>
       </TBODY>
  </TABLE>
		</DIV>
  </TD>
</TR>

<TR>
       <TD class="conteinertabeladados">
        <DIV id="div_tabeladados" class="tabeladados">
         <TABLE id="table_tabeladados" class="tabeladados" cellpadding="0" cellspacing="0">						
             <TBODY>
                <TR>
                    <TH class="headertabeladados" width="90%">ESPÉCIE</TH>
                    <TH class="headertabeladados"width="1%" nowrap >Média(Dias)</TH>                                       
                </TR>
                <?php
                if(!isColecaoVazia($colecao)){
                	foreach ($colecao as $registro){
	                	$especie = dominioEspeciesContrato::getDescricao($registro[vocontrato::$nmAtrCdEspecieContrato]);
	                	$inReajuste = $registro[filtroConsultarDemandaUsuario::$NmColInAtributoReajuste];
	                	if($inReajuste){
	                		$especie .= "-REAJUSTE"; 
	                	}
	                	$meta = $registro[filtroConsultarDemandaUsuario::$NmColNumDias];
	                	if(isAtributoValido($meta) && $meta != 0){
	                		$numDias = $registro[filtroConsultarDemandaUsuario::$NmColNumDias];
	                		$numDemandas = $registro[filtroConsultarDemandaUsuario::$NmColNumTotalDemandas];
	                		$meta = $numDias/$numDemandas;
	                	}
                ?>
                <TR>
                    <TD class="totalizadortabeladados" ><?=$especie?></TD>
					<TD class="totalizadortabeladadosalinhadodireita"><?=getMoeda($meta)?></TD>
                </TR>                
                <?php
                	}
                }
				//echo getLinhaHTMLDemandaGestaoMetas($colecao, dominioEspeciesContrato::getDescricao(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER));
				//echo getLinhaHTMLDemandaGestaoMetas($colecaoApost, dominioEspeciesContrato::getDescricao(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO));
				//echo getLinhaHTMLDemandaGestaoMetas($colecaoAditivos, dominioEspeciesContrato::getDescricao(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_TERMOADITIVO));
                ?>
                <!-- <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total:</TD>
					<TD class="totalizadortabeladadosalinhadodireita"><?=complementarCharAEsquerda($numTotalDemandas, "0", constantes::$TAMANHO_CODIGOS_SAFI)?></TD>
                </TR>
				<TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan+1?>>Total de registros(s): <?=$numTotalRegistros?></TD>
                </TR>-->
            </TBODY>
        </TABLE>
        </DIV>
       </TD>
</TR>
        <TR>
            <TD class="conteinerbarraacoes">
            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                <TBODY>
                    <TR>
                       <TD>
                        <TABLE class="barraacoesaux" cellpadding="0" cellspacing="0">
	                   	<TR> 
                            <TD class='botaofuncao'>
                            <?php 
                            echo getBotaoFechar();
                            ?>                                                        
                            </TD>                            
                         </TR>
                         </TABLE>
	                   </TD>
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
	tratarExcecaoHTML($ex, $vo);
}
?>
