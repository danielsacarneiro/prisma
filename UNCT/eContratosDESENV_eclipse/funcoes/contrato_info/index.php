<?php
include_once("../../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");
include_once(caminho_util."selectExercicio.php");
include_once(caminho_filtros . "filtroManterContratoInfo.php");

//inicia os parametros
inicio();

$vo = new voContratoInfo();

$titulo = "CONSULTAR " . voContratoInfo::getTituloJSP();
setCabecalho($titulo);

$filtro  = new filtroManterContratoInfo();
$filtro->voPrincipal = $vo;
$filtro = filtroManter::verificaFiltroSessao($filtro);

$cdHistorico = $filtro->cdHistorico;
$cdOrdenacao = $filtro->cdOrdenacao;
$isHistorico = "S" == $cdHistorico; 

$isFuncaoListar = $vo->getArrayAtributosFiltroListarVOEntidade($filtro);

$dbprocesso = $vo->dbprocesso;
$colecao = $dbprocesso->consultarTelaConsulta($vo, $filtro);

$paginacao = $filtro->paginacao;
if($filtro->temValorDefaultSetado){
	;
}

$qtdRegistrosPorPag = $filtro->qtdRegistrosPorPag;
$numTotalRegistros = $filtro->numTotalRegistros;

$idCampoCarac = voContratoInfo::$nmAtrInCaracteristicas;
$nmCampoCarac = $idCampoCarac ."[]";

?>

<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_datahora.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_text.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_cnpfcnpj.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>tooltip.js"></SCRIPT>

<SCRIPT language="JavaScript" type="text/javascript">

// Verifica se o formulario esta valido para alteracao, exclusao ou detalhamento
function isFormularioValido() {
	if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
		return false;		
	return true;
}

function detalhar(isExcluir) { 
	var funcao;
    if(isExcluir == null || !isExcluir)
        funcao = "<?=constantes::$CD_FUNCAO_DETALHAR?>";
    else
        funcao = "<?=constantes::$CD_FUNCAO_EXCLUIR?>";
    
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
    	
	var chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("detalhar.php")?>&chave=" + chave + "&funcao=" + funcao;
}

function excluir() {
    detalhar(true);
}

function incluir() {
	location.href="<?=getLinkManter("manter.php", constantes::$CD_FUNCAO_INCLUIR)?>";
}

function alterar() {
    if (!isRadioButtonConsultaSelecionado("document.frm_principal.rdb_consulta"))
            return;
        
    <?php
    if($isHistorico){
    	echo "exibirMensagem('Registro de historico nao permite alteracao.');return";
    }?>
    
	chave = document.frm_principal.rdb_consulta.value;	
	location.href="<?=getLinkManter("manter.php",constantes::$CD_FUNCAO_ALTERAR)?>&chave=" + chave;
}

function iniciar(){
	<?php
	submitFormFuncaoListarJS($isFuncaoListar);
	?>
}

</SCRIPT>
<?=setTituloPagina(voContratoInfo::getTituloJSP())?>
</HEAD>
<BODY class="paginadados" onload="iniciar()">
	  
<FORM name="frm_principal" method="post" action="index.php?consultar=S">
<?php
inserirInputsFormConsultar($numTotalRegistros, $isFuncaoListar);
?>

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
	        <?php	        	
            $selectExercicio = new selectExercicio();
	        require_once (caminho_funcoes . vocontrato::getNmTabela() . "/biblioteca_htmlContrato.php");
	        $arrayCssClass = array("camponaoobrigatorio","camponaoobrigatorio", "camponaoobrigatorio");
	        ?>        
            <TR>
	            <TH class="campoformulario" nowrap width="1%">Contrato:</TH>
	            <TD class="campoformulario" colspan="3">
	            <?php 
	            
	            $vocontratoconsulta = new vocontrato();
	            $vocontratoconsulta->anoContrato = $filtro->anoContrato;
	            $vocontratoconsulta->cdContrato = $filtro->cdContrato;
	            $vocontratoconsulta->tipo = $filtro->tipoContrato;
	            
	            $array = array($vocontratoconsulta, $arrayCssClass);
	            $array[4] = false;
	            $nmCheckFonte = filtroConsultarContratoConsolidacao::$ID_REQ_InFonteRecurso . "[]";
	            $array[12] = $nmCheckFonte;
	            $array[13] = $filtro->inFonteRecurso;
	            getContratoEntradaDeDadosVOGenericoArray($array);
	            	            
	            //getContratoEntradaDeDados($filtro->tipoContrato, $filtro->cdContrato, $filtro->anoContrato, $arrayCssClass, null, null);
	            
	            $arrayParamCarac = array($nmCampoCarac, $filtro->inCaracteristicasCtInfo, null, 1, false, "$jsOnClickAdicional", false, " ");
	            $arrayParamCarac[12] = true;
	            echo dominioCaracteristicasContratoInfo::getHtmlChecksBoxArray($arrayParamCarac);
	             ?>
	            </TD>
			</TR>
			<TR>
                <TH class="campoformulario" nowrap>Nome Contratada:</TH>
                <TD class="campoformulario" width="1%"><INPUT type="text" id="<?=vopessoa::$nmAtrNome?>" name="<?=vopessoa::$nmAtrNome?>"  value="<?php echo($filtro->nmContratada);?>"  class="camponaoobrigatorio" size="50"></TD>
                <TH class="campoformulario" width="1%" nowrap>CNPJ/CPF Contratada:</TH>
                <TD class="campoformulario" ><INPUT type="text" id="<?=vopessoa::$nmAtrDoc?>" name="<?=vopessoa::$nmAtrDoc?>" onkeyup="formatarCampoCNPFouCNPJ(this, event);" value="<?php echo($filtro->docContratada);?>" class="camponaoobrigatorio" size="20" maxlength="18"></TD>
            </TR>
            <?php 
            $comboAutorizacao = new select(dominioAutorizacao::getColecao());
            
            include_once(caminho_funcoes. "contrato/dominioTpGarantiaContrato.php");            
            $comboGarantia = new select(dominioTpGarantiaContrato::getColecao());
            include_once(caminho_util. "dominioSimNao.php");
            $comboSimNao = new select(dominioSimNao::getColecao());            
            ?>                    
			<TR>
				<?php
				require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioAutorizacao.php");
				//$combo = new select(dominioAutorizacao::getColecao());				
				$nmCheckAutorizacaoArray = voContratoInfo::$nmAtrCdAutorizacaoContrato . "[]";
				$colecaoAutorizacao = $filtro->cdAutorizacao;
								
				require_once (caminho_util . "/selectOR_AND.php");
				$comboOuE = new selectOR_AND();
				?>
	            <TH class="campoformulario" nowrap>Autorização:</TH>
	            <TD class="campoformulario" width="1%">
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_SAD?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_SAD?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_SAD, $colecaoAutorizacao)?> >SAD
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_PGE?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_PGE?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_PGE, $colecaoAutorizacao)?>>PGE
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_GOV?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_GOV?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_GOV, $colecaoAutorizacao)?>>GOV
	            <INPUT type="checkbox" id="<?=vocontrato::$nmAtrCdAutorizacaoContrato.dominioAutorizacao::$CD_AUTORIZ_NENHUM?>" name="<?=$nmCheckAutorizacaoArray?>" value="<?=dominioAutorizacao::$CD_AUTORIZ_NENHUM?>>" <?=dominioAutorizacao::checkedTemAutorizacao(dominioAutorizacao::$CD_AUTORIZ_NENHUM, $colecaoAutorizacao)?>>Nenhum
	            <?php echo $comboOuE->getHtmlSelect(filtroManterContratoInfo::$NmAtrInOR_AND,filtroManterContratoInfo::$NmAtrInOR_AND, $filtro->InOR_AND, false, "camponaoobrigatorio", false);?>
	            <!-- <TH class="campoformulario" nowrap width="1%">Autorização:</TH>
	            <TD class="campoformulario" width="1%"><?php echo $comboAutorizacao->getHtmlCombo(voContratoInfo::$nmAtrCdAutorizacaoContrato, voContratoInfo::$nmAtrCdAutorizacaoContrato, $filtro->cdAutorizacao, true, "camponaoobrigatorio", false, "");?></TD>-->	            
	            <TH class="campoformulario" nowrap width="1%">Garantia:</TH>
	            <TD class="campoformulario">
	            Tem?: <?php echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInTemGarantia,voContratoInfo::$nmAtrInTemGarantia, $filtro->inTemGarantia, true, "camponaoobrigatorio", false,
	            		"");?>
	            Tipo: <?php echo $comboGarantia->getHtmlCombo(voContratoInfo::$nmAtrTpGarantia,voContratoInfo::$nmAtrTpGarantia, $filtro->tpGarantia, true, "camponaoobrigatorio", true, "");?>
	            </TD>
			</TR>
			<TR>
				<?php
				require_once (caminho_funcoes . vocontrato::getNmTabela() . "/dominioClassificacaoContrato.php");
				$comboClassificacao = new select(dominioClassificacaoContrato::getColecao());
				?>
	            <TH class="campoformulario" nowrap>Classificação:</TH>
	            <TD class="campoformulario" width="1%" colspan=3>
	            <?php 
	            echo $comboClassificacao->getHtmlCombo(voContratoInfo::$nmAtrCdClassificacao,voContratoInfo::$nmAtrCdClassificacao, $filtro->cdClassificacao, true, "camponaoobrigatorio", true, "");
	            //$radioMaodeObra = new radiobutton ( dominioSimNao::getColecao());
	            //echo "&nbsp;&nbsp;Mão de obra incluída (planilha de custos)?: " . $radioMaodeObra->getHtmlRadioButton ( voContratoInfo::$nmAtrInMaoDeObra, voContratoInfo::$nmAtrInMaoDeObra, $vo->inMaoDeObra, false, " required " );
	            
	            include_once(caminho_util. "dominioSimNao.php");
	            $comboSimNao = new select(dominioSimNao::getColecao());	             
	            echo "&nbsp;&nbsp;Terceirização (planilha de custos)?: ";
	            echo $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInMaoDeObra,voContratoInfo::$nmAtrInMaoDeObra, $filtro->inMaoDeObra, true, "camponaoobrigatorio", false,"");
	            ?>
	        </TR>
			<TR>
               <TH class="campoformulario" nowrap>Prorrogação:</TH>
               <TD class="campoformulario">
				<?php 
				$comboProrrogacaoContrato = new select(dominioProrrogacaoContrato::getColecao());
				echo $comboProrrogacaoContrato->getHtmlCombo(voContratoInfo::$nmAtrInPrazoProrrogacao,voContratoInfo::$nmAtrInPrazoProrrogacao, $filtro->inPrazoProrrogacao, true, "camponaoobrigatorio", false,"");				
				echo " |Será?: " . $comboSimNao->getHtmlCombo(voContratoInfo::$nmAtrInSeraProrrogado,voContratoInfo::$nmAtrInSeraProrrogado, $filtro->inSeraProrrogado, true, "camponaoobrigatorio", false,"");				
				?>
                </TD>
	            <TH class="campoformulario" nowrap width="1%">Gestor:</TH>
	            <TD class="campoformulario">Tem? 
	            <?php echo $comboSimNao->getHtmlCombo(
	            		filtroManterContratoInfo::$ID_REQ_InGestor,
	            		filtroManterContratoInfo::$ID_REQ_InGestor, 
	            		$filtro->inGestor, true, "camponaoobrigatorio", false,
	            	"");?>
	            	
	            	| Email: <INPUT type="text" id="<?=filtroManterContratoInfo::$ID_REQ_EmailGestor?>" name="<?=filtroManterContratoInfo::$ID_REQ_EmailGestor?>"  
	            	value="<?=$filtro->emailGestor;?>"  class="camponaoobrigatorio" size="40" >
	            </TD>                
            </TR>            
	        
			<TR>
                <TH class="campoformulario" nowrap>Observação:</TH>
                <TD class="campoformulario"><INPUT type="text" id="<?=voContratoInfo::$nmAtrObs?>" name="<?=voContratoInfo::$nmAtrObs?>"  value="<?php echo($filtro->obs);?>"  class="camponaoobrigatorio" size="50"></TD>
	            <TH class="campoformulario" nowrap width="1%">Fiscal:</TH>
	            <TD class="campoformulario">Tem? 
	            <?php echo $comboSimNao->getHtmlCombo(
	            		filtroManterContratoInfo::$ID_REQ_InFiscal,
	            		filtroManterContratoInfo::$ID_REQ_InFiscal, 
	            		$filtro->inFiscal, true, "camponaoobrigatorio", false,
	            	"");?>
	            	
	            	| Email: <INPUT type="text" id="<?=filtroManterContratoInfo::$ID_REQ_EmailFiscal?>" name="<?=filtroManterContratoInfo::$ID_REQ_EmailFiscal?>"  
	            	value="<?=$filtro->emailFiscal;?>"  class="camponaoobrigatorio" size="40" >
				</TD>
            </TR>
			<TR>
				<TH class="campoformulario" nowrap>Tp.Vigência:</TH>
				<TD class="campoformulario" colspan=3>
				<?php
				include_once(caminho_util."dominioTpVigencia.php");
				$comboVigencia = new select(dominioTpVigencia::getColecao());
				echo $comboVigencia->getHtmlOpcao($filtro::$nmAtrTpVigencia,$filtro::$nmAtrTpVigencia, $filtro->tpVigencia, false);
				
				$idcampoDTalteracaoInicio = filtroManterContratoInfo::$ID_REQ_DtAlteracaoInicio;
				$idcampoDTalteracaoFim = filtroManterContratoInfo::$ID_REQ_DtAlteracaoFim;
				echo "| Período Alteração: " . getInputTextData($idcampoDTalteracaoInicio, $idcampoDTalteracaoInicio, $filtro->dtAlteracaoInicio);
				echo " a " . getInputTextData($idcampoDTalteracaoFim, $idcampoDTalteracaoFim, $filtro->dtAlteracaoFim);
				?>
				</TD>
            </TR>            	        
       <?php
       echo getComponenteConsultaFiltro($vo->temTabHistorico, $filtro);
        ?>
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
                  <TH class="headertabeladados" width="1%">&nbsp;&nbsp;X</TH>
                  <?php 
                  if($isHistorico){					                  	
                  	?>
                  	<TH class="headertabeladados" width="1%">Sq.Hist</TH>
                  <?php 
                  }
                  ?>
                    <TH class="headertabeladados" width="1%" nowrap>Contrato</TH>
                    <TH class="headertabeladados" width="1%" nowrap>PL</TH>
                    <TH class="headertabeladados" width="80%">Contratada</TH>
                    <TH class="headertabeladados" width="1%">CNPJ/CNPF</TH>
                    <TH class="headertabeladados" width="1%">Prog.</TH>
                    <TH class="headertabeladados" width="1%">Prazo.</TH>
                    <TH class="headertabeladados" width="1%">Fund.legal</TH>
                    <TH class="headertabeladados" width="1%">Classe</TH>
                    <TH class="headertabeladados" width="1%">Proposta</TH>
                    <TH class="headertabeladados" width="1%">Autorização</TH>
                </TR>
                <?php								
                if (is_array($colecao))
                        $tamanho = sizeof($colecao);
                else 
                        $tamanho = 0;
                
                //echoo($tamanho);               
                                
                $colspan=11;
                if($isHistorico){
                	$colspan++;
                }
                
                $dominioTipoContrato = new dominioTipoContrato();
                $dominioAutorizacao = new dominioAutorizacao();
                
               for ($i=0;$i<$tamanho;$i++) {
                        $voAtual = new voContratoInfo();
                        $voAtual->getDadosBanco($colecao[$i]);     

                        $voPessoa = new voPessoa();
                        $voPessoa->getDadosBanco($colecao[$i]);                        
                                           
                        $tipo = $dominioTipoContrato->getDescricao($colecao[$i]["ct_tipo"]);
                        $autorizacaoAtual = $colecao[$i][filtroManterContratoInfo::$NmColAutorizacao];
                        
                        $dsPessoa = $voPessoa->nome;
                        if($dsPessoa == null){
                        	$dsPessoa = "<B>CONTRATO NÃO INCLUÍDO</B>";
                        }
                        
                        $contrato = formatarCodigoAnoComplemento($voAtual->cdContrato,
                        		$voAtual->anoContrato,
                        		$dominioTipoContrato->getDescricao($voAtual->tipo));
                    echo getHTMLTRAbreConsulta($voAtual);
                   ?>
                    <TD class="tabeladados">
                    <?=getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voAtual, true, getAtributoComoBooleano(getAtributoHTMLGETouPOST("funcao_listar")) && $tamanho == 1);?>                    					
                    </TD>
                  <?php                  
                  if($isHistorico){                  	
                  	?>
                  	<TD class="tabeladados"><?php echo complementarCharAEsquerda($colecao[$i][$voAtual::$nmAtrSqHist], "0", TAMANHO_CODIGOS);?></TD>
                  <?php 
                  }
                  ?>                    
                    <TD class="tabeladados" nowrap><?php echo $contrato?></TD>
                    <TD class="tabeladados" nowrap><?=$voAtual->procLicitatorio?></TD>
					<TD class="tabeladados" ><?php echo $dsPessoa?></TD>
					<TD class="tabeladados" nowrap><?php echo documentoPessoa::getNumeroDocFormatado($voPessoa->doc)?></TD>
                    <TD class="tabeladados" nowrap><?php echo dominioSimNao::getDescricao($voAtual->inSeraProrrogado)?></TD>
                    <TD class="tabeladados" nowrap><?php echo dominioProrrogacaoContrato::getDescricao($voAtual->inPrazoProrrogacao)?></TD>
                    <TD class="tabeladados" nowrap><?php echo dominioLeiRegramentoPL::getDescricao($voAtual->cdRegramentoPL)?></TD>
                    <TD class="tabeladados" nowrap><?php echo dominioClassificacaoContrato::getDescricao($voAtual->cdClassificacao)?></TD>
                    <TD class="tabeladados" nowrap><?php echo getData($voAtual->dtProposta)?></TD>
                    <TD class="tabeladados" nowrap><?php echo $dominioAutorizacao->getDescricao($autorizacaoAtual)?></TD>
                </TR>					
                <?php
				}                
                ?>
                <TR>
                    <TD class="tabeladadosalinhadocentro" colspan=<?=$colspan?>><?=$paginacao->criarLinkPaginacaoGET()?></TD>
                </TR>				
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s) na página: <?=$i?></TD>
                </TR>
                <TR>
                    <TD class="totalizadortabeladadosalinhadodireita" colspan=<?=$colspan?>>Total de registro(s): <?=$numTotalRegistros?></TD>
                </TR>				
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
                            <?php                            
                            echo getBotoesRodapeComRestricao(null, false, array(constantes::$CD_FUNCAO_ALTERAR));
                            ?>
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
