<?php  
include_once("../config_lib.php");
include_once(caminho_util."bibliotecaHTML.php");
include_once(caminho_util."constantes.class.php");

try{

    $funcao = getAtributoHTMLGETouPOST(constantes::$ID_REQ_CD_FUNCAO);
    $isNAOObrigatorioValidacaoUsuario = $funcao == voUsuarioInfo::$CD_FUNCAO_PESQUISA_SATISFACAO || $funcao == voUsuarioInfo::$CD_FUNCAO_REMOCAO_EMAIL;
//inicia os parametros
    if($isNAOObrigatorioValidacaoUsuario){
        inicio();
    }else{
        inicioComValidacaoUsuario(true);
    }

//inicioComValidacaoUsuario(true);


if(!isAtributoValido($funcao)){
    throw new excecaoGenerica("OPERAÇÃO NÃO DEFINIDA!");
}

$funcaohtml = getTextoHTMLDestaqueAmarelo($funcao);
$titulo = "OPERAÇÃO $funcaohtml";

$nivel = 1;
if($funcao == voUsuarioInfo::$CD_FUNCAO_PESQUISA_SATISFACAO){
    $titulo = "Pesquisa satisfação";
    setCabecalhoPorNivel ( $titulo, $nivel);
    
    $mail = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrEmail);
    $inEmailValidado = getAtributoHTMLGETouPOST(voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO);
    $temEmailValidado = getAtributoComoBooleano($inEmailValidado);
    if(!$temEmailValidado){
        //envia o email de autenticacao
        //$mail = "daniel.ribeiro@sefaz.pe.gov.br";
        $link = getLinkPesquisaSatisfacao(null, $mail, "CLIQUE.AQUI");
                
        $corpoemail = "<br><br>$link para responder a pesquisa de satisfação!";
        $log = enviarEmail($titulo, $corpoemail, true, array($mail));
        $msgSucesso = getMsgHTMLSucesso("Enviando email de autenticação para '$mail' ...  <br> $log");
    }else{
        //incluir AQUI o metodo que executa a pesquisa persistindo os dados
        $vopesquisa = new voPesquisaUsuario();
        $vopesquisa->getDadosFormulario();
        $msgSucesso = incluirPesquisaSatisfacao($vopesquisa);
    }
    
    $html = $msgSucesso;
}else if($funcao == voUsuarioInfo::$CD_FUNCAO_REMOCAO_EMAIL){
    $titulo = "Solicitação de remoção de email da lista de alerta de sistema";    
    setCabecalhoPorNivel ( $titulo, $nivel);    

    $mail = getAtributoHTMLGETouPOST(voUsuarioInfo::$nmAtrEmail);
    $inEmailValidado = getAtributoHTMLGETouPOST(voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO);
    $temEmailValidado = getAtributoComoBooleano($inEmailValidado);
    if(!$temEmailValidado){
        //envia o email de autenticacao
        //$mail = "daniel.ribeiro@sefaz.pe.gov.br";
        
        $link = constantes::getEnderecoServidorFuncoes() . voUsuarioInfo::getNmTabela()
        ."/pararEmailAlerta.php?funcao=$funcao"
        . "&".voUsuarioInfo::$nmAtrEmail."=$mail"
        . "&".voUsuarioInfo::$ID_REQ_EMAIL_VALIDADO."=S"
        ;
        $link = getLinkTexto(
                "CLIQUE.AQUI",
                $link);
        
        $corpoemail = "<br><br>$link para remover o email dos alertas do sistema!";
        $log = enviarEmail($titulo, $corpoemail, true, array($mail));
        $msgSucesso = getMsgHTMLSucesso("Enviando email de autenticação para '$mail' ...  <br> $log");
    }else{
        $msgSucesso = getMsgHTMLSucesso("Email '$mail' removido com sucesso! <br> $log");
    }
    
    $html = $msgSucesso;
}elseif($funcao == voDemanda::$NM_FUNCAO_INDICAR_PUBLICACAO){
    //varDumpAdmin("aqui");
    $titulo = "Indicação de publicação da demanda";
    setCabecalhoPorNivel ( $titulo, $nivel);
    
    $vodemanda = new voDemanda();
    $vodemanda->getVOExplodeChave();
    if($vodemanda->isDemandaValida()){
        $msg = indicarPublicacaoDemanda($vodemanda);
    }else{
        $msg = getMsgHTMLErro("Demanda inválida!");
    }
    $html = $msg;
}elseif($funcao == voDemanda::$NM_FUNCAO_GERAR_PDF_PNCP){
    //varDumpAdmin("aqui");
    $titulo = "Geração PDF de publicação da demanda";
    setCabecalhoPorNivel ( $titulo, $nivel);
    
    $vodemanda = new voDemanda();
    $vodemanda->getVOExplodeChave();
    if($vodemanda->isDemandaValida()){
        $msg = gerarPublicacaoPDFDemanda($vodemanda);
    }else{
        $msg = getMsgHTMLErro("Demanda inválida!");
    }
    $html = $msg;
    $semBotaoVoltar = true;
}else{
    setCabecalhoPorNivel ( $titulo, $nivel);
    
    $nmFiltroExportar = @$_GET [filtroManter::$ID_REQ_NmFiltroExportar];
    //DEMANDAS DE PLANILHA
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
        $html .= "<br>" . getTextoHTMLNegrito($str);
        
        $dbdemanda = new dbDemanda();
        if($isOperacaoSemConsultaDemanda){
            $html .= "<br>" . $dbdemanda->enviarColecaoSEIParaApostilamento($colecaoPlanilha);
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
                        $html .= "<br>" . "DEMANDA NÃO SE ENCONTRA NA GEAC! Resp.: " . getTextoHTMLDestacado($registrobanco[filtroManterDemanda::$NM_COL_NOME_RESP_UNCT]);
                        $html .= "<br>" ."Setor: " . getTextoHTMLDestacado(dominioSetor::getDescricao($vodemanda->cdSetorAtual));
                        $html .= "<br>" ."Situacao: " . getTextoHTMLDestacado(dominioSituacaoDemanda::getDescricao($vodemanda->situacao));
                    }else{
                        $vodemanda = $dbdemanda->receberSEIDemanda($vodemanda);
                    }
                    
                    $html .= "<br>" . $vodemanda->getMensagemRetornoTelaSucesso();
                    $qtdprocessadas++;
                } catch (Exception $e) {
                    $html .= "<br>" . $chavestr;
                    $html .= "<br>" .getTextoHTMLDestaqueAmarelo($e->getMessage());
                    //$html .= "<br>" .$e->getTraceAsString();
                }
                $html .= "<br>";
            }
        }
        $qtdprocessadas = complementarZerosAEsquerda($qtdprocessadas);
        $html .= "<br>" . "<br>".getTextoHTMLNegrito("$qtdprocessadas demandas processadas!");
        $avisoNovasDemandas = getTextoHTMLDestacado("ou SEREM DEMANDAS NOVAS");
        $html .= "<br>" . "* Demandas não relacionadas podem não preencher os requisitos para processamento $avisoNovasDemandas !";
    }else{
        $html .= "<br>" . getTextoHTMLNegrito("Nenhuma demanda selecionada para processamento!");
    }
}
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');window.close();");
//echo getTagHtmlJavaScript("alert('Operação realizada com sucesso!');");

//redirecionarPagina($linkSEI);
}catch (Exception $ex){
    tratarExcecaoHTML($ex,null, "mensagemErro.php","funcaoJS=window.close");
}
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
            			<TH class="campoformulario"><?=$html?></TH>
            			</TR>
            			            			
						<TR>
                            <TD class="conteinerbarraacoes">
                            <TABLE id="table_barraacoes" class="barraacoes" cellpadding="0" cellspacing="0">
                                <TBODY>
                                    <TR>
                                     <TD class='botaofuncao'>            			            			
									<?=getBotaoFechar()?>
									</TD>									
									<?php
									if(!$semBotaoVoltar){
									    $coluna = "<TD class='botaofuncao'>"; 
									    $coluna .= getBotaoVoltar();
									    $coluna .= "</TD>";
									    echo $coluna;
									}									
									?>
									</TR>
								</TBODY>
							</TABLE>     
						</TR>   			        			       			
    			</TBODY>
			</TABLE>
</BODY>
</HTML>