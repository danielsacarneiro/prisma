<?php  
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{
//inicia os parametros
inicioComValidacaoUsuario(true);
//inicioComValidacaoUsuario(true);

$funcao = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_FUNCAO);
if(!isAtributoValido($funcao)){
    throw new excecaoGenerica("OPERAÇÃO NÃO DEFINIDA!");
}

$funcaohtml = getTextoHTMLDestaqueAmarelo($funcao);
$titulo = "OPERAÇÃO $funcaohtml";
//setCabecalho($titulo);
$nivel = 1;
setCabecalhoPorNivel ( $titulo, $nivel);
?>
<!DOCTYPE html>
<HTML>
<HEAD>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_principal.js"></SCRIPT>
<SCRIPT language="JavaScript" type="text/javascript" src="<?=caminho_js?>biblioteca_funcoes_radiobutton.js"></SCRIPT>
</HEAD>
<?php
//echo setTituloPagina($titulo);
echo setTituloPaginaPorNivel ( $titulo, $nivel);
?>
<BODY CLASS="paginadados">
			<TABLE id="table_conteiner" class="conteiner" cellpadding="0" cellspacing="0">
    			<TBODY>
        			<?=cabecalho?>
        			<TR>
            			<TH class="campoformulario">
<?php
$nmFiltroExportar = @$_GET [filtroManter::$ID_REQ_NmFiltroExportar];
if(isAtributoValido($nmFiltroExportar)){
    $filtro = getObjetoSessao($nmFiltroExportar);
    $colecaoPlanilha = $filtro->consultarExportarPlanilha();    
}elseif($funcao == vodemanda::$NM_FUNCAO_TRAMITAR_APOST){
    $isOperacaoSemConsultaDemanda = true;
    $textoDemanda = getAtributoHTMLGETouPOST(voDemanda::$nmAtrTexto);
    if(isAtributoValido($textoDemanda)){
        $colecaoPlanilha = explode(";", $textoDemanda);
    }    
}elseif($funcao == vodemanda::$NM_FUNCAO_MONITORAR_SEI){
    $textoDemanda = getAtributoHTMLGETouPOST(voDemanda::$nmAtrTexto);
    if(isAtributoValido($textoDemanda)){
        $filtroDemanda = new filtroManterDemanda(false);
        $vodemanda = new voDemanda();
        $arraySEI = explode(";", $textoDemanda);
        $vodemanda->prt = $arraySEI;
        $vodemanda->situacao = array_keys(dominioSituacaoDemanda::getColecaoAFazer());
        $filtroDemanda->cdSetorAtualExcludente = array(dominioSetor::$CD_SETOR_GEAC, dominioSetor::$CD_SETOR_FORNECEDOR);
        $filtroDemanda->vodemanda = $vodemanda;
        $filtroDemanda->tipoExcludente = array(dominioTipoDemanda::$CD_TIPO_DEMANDA_SOLIC_COMPRA); 
        //vodemanda->tipo = dominioTipoDemanda::$CD_TIPO_DEMANDA_CONTRATO;
        
        $dbdemanda = new dbDemanda();
        $colecaoPlanilha = $dbdemanda->consultarDemandasAReceber($filtroDemanda);
    }
    
}else{
    //throw new excecaoGenerica("CAAAAAAAAAALMA! A sra Danielle Lins detectou necessidade de ajustes por conta do SEI 1500000201.000095/2025-66!");
    //para o caso de receber demandas
    $textoDemanda = getAtributoHTMLGETouPOST(voDemanda::$nmAtrTexto);    
    if(isAtributoValido($textoDemanda)){
        $filtroDemanda = new filtroManterDemanda(false);
        $vodemanda = new voDemanda();
        $arraySEI = explode(";", $textoDemanda);
        $vodemanda->prt = $arraySEI;
        $vodemanda->situacao = array_keys(dominioSituacaoDemanda::getColecaoAFazer());
        $filtroDemanda->cdSetorAtualExcludente = dominioSetor::$CD_SETOR_GEAC;
        $filtroDemanda->vodemanda = $vodemanda;
        //recebe apenas aquelas demandas que passaram pela GEAC, caso contrario eh demanda nova e deve ser recebida manualmente
        $filtroDemanda->cdSetorPassagem = dominioSetor::$CD_SETOR_GEAC;
        
        $dbdemanda = new dbDemanda();        
        $colecaoPlanilha = $dbdemanda->consultarDemandasAReceber($filtroDemanda);
    }
}

if(!isColecaoVazia($colecaoPlanilha)){
    $numDemandas = sizeof($colecaoPlanilha);
    $str = complementarZerosAEsquerda($numDemandas) . " SEI(s) encontrados para processamento!<br>";
    echoo(getTextoHTMLNegrito($str));
    
    $dbdemanda = new dbDemanda();
    if($isOperacaoSemConsultaDemanda){
        echo $dbdemanda->enviarColecaoSEIParaApostilamento($colecaoPlanilha);
    }else{        
        $qtdprocessadas = 0;
        foreach ($colecaoPlanilha as $registrobanco){
            $vodemanda = new voDemanda();
            $vodemanda->getDadosBanco($registrobanco);
            
            try {
                $chavestr = $vodemanda->getMensagemRetornoTelaSucesso();
                $numDemandasPorSEI = $registrobanco[filtroManterDemanda::$NmColQtdDemandas];
                $sei = $vodemanda->prt;
                $sei = voDemanda::getNumeroPRTComMascara($sei);
                if($numDemandasPorSEI != 1){
                    throw new excecaoGenerica("Erro operação: $numDemandasPorSEI demandas encontradas para o SEI '$sei'.");
                }
                
                if($funcao == vodemanda::$NM_FUNCAO_MONITORAR_SEI){
                    echoo("DEMANDA NÃO SE ENCONTRA NA GEAC! Resp.: " . getTextoHTMLDestacado($registrobanco[filtroManterDemanda::$NM_COL_NOME_RESP_UNCT]));
                    echoo("Setor: " . getTextoHTMLDestacado(dominioSetor::getDescricao($vodemanda->cdSetorAtual)));
                    echoo("Situacao: " . getTextoHTMLDestacado(dominioSituacaoDemanda::getDescricao($vodemanda->situacao)));
                }else{
                    $vodemanda = $dbdemanda->receberSEIDemanda($vodemanda);
                }
                
                echoo($vodemanda->getMensagemRetornoTelaSucesso());
                $qtdprocessadas++;
            } catch (Exception $e) {
                echoo($chavestr);
                echoo(getTextoHTMLDestaqueAmarelo($e->getMessage()));
            }
            echoo("");
        }
    }
    $qtdprocessadas = complementarZerosAEsquerda($qtdprocessadas);
    echoo("<br>".getTextoHTMLNegrito("$qtdprocessadas demandas processadas!"));
    
}else{
    echoo(getTextoHTMLNegrito("Nenhuma demanda selecionada para processamento!"));
}
$avisoNovasDemandas = getTextoHTMLDestacado("ou SEREM DEMANDAS NOVAS");
echoo("* Demandas não relacionadas podem não preencher os requisitos para processamento $avisoNovasDemandas !");
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');window.close();");
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');");

//redirecionarPagina($linkSEI);
}catch (Exception $ex){
	tratarExcecaoHTML($ex,null, "mensagemErro.php","funcaoJS=window.close");
}
?>
            			</TH>
            			</TR>
            			
						<TR>
                            <TD class="conteinerbarraacoes">
                            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                                <TBODY>
                                    <TR>
                                     <TD class='botaofuncao'>            			            			
									<?=getBotaoFechar()?>
									</TD>
									<TD class='botaofuncao'>            			            			
									<?=getBotaoVoltar()?>
									</TD>																		
									</TR>
								</TBODY>
							</TABLE>     
						</TR>   			        			       			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>