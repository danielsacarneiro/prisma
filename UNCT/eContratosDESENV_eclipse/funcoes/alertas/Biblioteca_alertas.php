<?php
// include_once ("../../config_lib.php");
require_once (caminho_vos . "vocontrato.php");
//require_once (caminho_funcoes . vocontrato::getNmTabela () . "/dominioAutorizacao.php");
require_once (caminho_lib . "phpmailer/config_email.php");
require_once (caminho_vos . "voDemandaTramitacao.php");
require_once (caminho_vos . "voMensageria.php");

function incluirColunaColecaoArray($colecao, $array){		
	$colecao[] = $array;
	return $colecao;
}
	/**
	 *
	 * @deprecated
	 *        	
	 * @return string
	 */

function incluirColunaColecao($colecao, $tituloColuna, $valorColuna, $tipoDado = null, $valorReferencia = null, $tpValidacao = null){	
	/*$colecao[] =array( 
			constantes::$CD_COLUNA_CHAVE => $tituloColuna,
			constantes::$CD_COLUNA_VALOR => $valorColuna,
			constantes::$CD_COLUNA_TP_DADO =>  $tipoDado,
			constantes::$CD_COLUNA_VL_REFERENCIA =>  $valorReferencia,
			constantes::$CD_COLUNA_TP_VALIDACAO =>  $tpValidacao,
			
	);*/
	
	$array =array(
	 constantes::$CD_COLUNA_CHAVE => $tituloColuna,
	 constantes::$CD_COLUNA_VALOR => $valorColuna,
	 constantes::$CD_COLUNA_TP_DADO =>  $tipoDado,
	 constantes::$CD_COLUNA_VL_REFERENCIA =>  $valorReferencia,
	 constantes::$CD_COLUNA_TP_VALIDACAO =>  $tpValidacao,	 	
	 );
	
	$colecao = incluirColunaColecaoArray($colecao, $array);
	return $colecao;
}

function getCorpoMensagemDemandaPorColecao($assunto, $filtro, $colunasAAcrescentar = null, $isPrioritario = false){	
	$voDemanda = new voDemanda ();
	$dbprocesso = $voDemanda->dbprocesso;
	$colecao = $dbprocesso->consultarTelaConsulta ( $voDemanda, $filtro );
	
	$colunas = incluirColunaColecao($colunas, 'ANO DEMANDA', voDemanda::$nmAtrAno);
	$colunas = incluirColunaColecao($colunas, 'NÚMERO', voDemanda::$nmAtrCd, constantes::$TAMANHO_CODIGOS);
	$colunas = incluirColunaColecao($colunas, 'TÍTULO', voDemanda::$nmAtrTexto);
	
	if($colunasAAcrescentar !=null){
		$colunas = array_merge($colunas, $colunasAAcrescentar);
	}
	
	$msg = getCorpoMensagemPorColecao($assunto, $colecao, $colunas, $isPrioritario);
	return getArrayRetornoMensagem($msg, $colecao);
}

function getCorpoMensagemDemandaContratoColecao($assunto, $colecao, $colunasAAcrescentar=null, $semTitulo=false) {
	$pArray = array($assunto, $colecao, $colunasAAcrescentar, $semTitulo);
	return getCorpoMensagemDemandaContratoArray($pArray);
}

function getCorpoMensagemDemandaContratoArray($pArray) {
	$assunto = $pArray[0];
	$colecao = $pArray[1];
	$colunasAAcrescentar = $pArray[2];
	$semTitulo = $pArray[3];
	$nmFuncaoValidacaoDestaqueRegistro = $pArray[4];
	$isAlertaPrioritario = $pArray[5];
	$isMudarCorPorSituacaoDemanda = $pArray[6];
	
	$funcaoformataSEI = "formatarSEI";
	if($isAlertaPrioritario){
		//$funcaoformataSEI = "formatarSEICorTextoBranco";
	}
	
	$array =array(
			constantes::$CD_COLUNA_CHAVE => 'SEI',
			constantes::$CD_COLUNA_TP_VALIDACAO => $funcaoformataSEI, 
			constantes::$CD_COLUNA_VALOR => voDemanda::$nmAtrProtocolo,
	        constantes::$CD_COLUNA_HTML_TD => "nowrap",
			//constantes::$CD_COLUNA_VALOR => filtroConsultarContratoConsolidacao::$NmColSEIDemTramitacao,
	);

	$colunas = incluirColunaColecaoArray($colunas, $array);
	
	$colunas = incluirColunaColecao($colunas, 'ANO DEMANDA', voDemanda::$nmAtrAno);
	$colunas = incluirColunaColecao($colunas, 'NÚMERO', voDemanda::$nmAtrCd, constantes::$TAMANHO_CODIGOS);
	
	$array =array(
			constantes::$CD_COLUNA_CHAVE => 'TIPO',
			constantes::$CD_COLUNA_TP_DADO => constantes::$CD_TP_DADO_DOMINIO,
			constantes::$CD_COLUNA_NM_CLASSE_DOMINIO => "dominioTipoDemandaContrato",
			constantes::$CD_COLUNA_VALOR => voDemanda::$nmAtrTpDemandaContrato,
	);
	$colunas = incluirColunaColecaoArray($colunas, $array);
	
	if(!$semTitulo){
		$colunas = incluirColunaColecao($colunas, 'TÍTULO', voDemanda::$nmAtrTexto);
	}
	$colunas = incluirColunaColecao($colunas, constantes::$CD_COLUNA_CONTRATO, null);

	if($colunasAAcrescentar !=null){
		$colunas = array_merge($colunas, $colunasAAcrescentar);
	}

	$pArray = array($assunto, $colecao, $colunas, $isAlertaPrioritario, $nmFuncaoValidacaoDestaqueRegistro, $isMudarCorPorSituacaoDemanda);
	return getCorpoMensagemPorColecaoArray($pArray);
}

function getCorpoMensagemPorColecao($titulo, $colecao, $colunasAExibir, $isPrioritario=false) {
	$pArray = array($titulo, $colecao, $colunasAExibir, $isPrioritario);
	return getCorpoMensagemPorColecaoArray($pArray);
}

function isFormatarCelularRegistro($nmFuncaoValidacaoDestaqueRegistro, $registro){
	$validacao = false;
	//ECHO "entrou aqui!";
	if(isAtributoValido($nmFuncaoValidacaoDestaqueRegistro)){
		try{
			$validacao = $nmFuncaoValidacaoDestaqueRegistro($registro);
		}catch(Exception $ex){
			;
		}
	}
	return $validacao;	
}

function getCorpoMensagemPorColecaoArray($pArray) {
	$titulo = $pArray[0];
	$colecao = $pArray[1];
	$colunasAExibir = $pArray[2];
	$isPrioritario = $pArray[3];
	$nmFuncaoValidacaoDestaqueRegistro = $pArray[4];
	$isCorCelulaIgualSituacaoDemanda = $pArray[5];
	
	if($colunasAExibir == null){
		throw new excecaoGenerica("Indique pelo menos uma coluna dos dados consultados para exibir.");
	}

	$dominioTipoContrato = new dominioTipoContrato ();
	$mensagem = "Nada a exibir";
	try {

		$mensagem = "PARABÉNS! Não há pendências.<br>";
		$nmClassCelulaTitulo = 'tabeladadosdestacadonegrito';
		$classColunaGeral = 'tabeladados';

		if (! isColecaoVazia ( $colecao )) {
			$registro = $colecao[0];
			
			if(isFormatarCelularRegistro($nmFuncaoValidacaoDestaqueRegistro, $registro)){
				$classColunaGeral = 'tabeladadosdestacadoamarelo';
				//echo "ENTROU AQUI!";
			}
			
			if($isPrioritario){
				//echo "prioritario VERDADEIRO";
				$classColunaGeral = "tabeladadosdestacadovermelho";
			}
				
			$mensagem = "HÁ PENDÊNCIAS.<BR>";				
			$colspan = count($colunasAExibir)+1;				
			// enviar o email com os registros a serem analisados
			$mensagem .= "\n<TABLE width='100%' id='table_tabeladados' class='tabeladados' cellpadding='2' cellspacing='2' BORDER=1>\n
		<TBODY>";
				
			$mensagem .= "<TR>\n";
			
			$mensagem .= "<TD class='$nmClassCelulaTitulo' width='1%'>X</TD>\n";
				
			foreach ($colunasAExibir as $coluna){
				$mensagem .= "<TD class='$nmClassCelulaTitulo'>". $coluna[constantes::$CD_COLUNA_CHAVE] ."</TD>\n";
			}

			$mensagem .= "</TR>\n";
				
			$contador = 0;
			foreach ( $colecao as $registro ) {
				$voDemandaChave = new voDemanda();
				$voDemandaChave->getDadosBanco ( $registro );
				
				$voDemandaContratoinfo = new voContratoInfo();
				$voDemandaContratoinfo->getDadosBanco ( $registro );
				
				$voChave = $voDemandaChave;
				if(!isAtributoValido($voDemandaChave->cd)){
					$voChave = $voDemandaContratoinfo;
				}
				
				//zera a cor da coluna para a padrao
				$classColuna = $classColunaGeral;
				//echoo("SITUACAO" . $voDemandaChave->situacao);
				if($isCorCelulaIgualSituacaoDemanda && $voDemandaChave->situacao != null){
					$classColuna = dominioSituacaoDemanda::getCorColuna($voDemandaChave->situacao);
				}
				
				$classColunaPadrao = $classColuna;

				$mensagem .= "<TR>\n";
				
				$mensagem .= "<TD class='$classColuna'>".getHTMLRadioButtonConsulta("rdb_consulta", "rdb_consulta", $voChave, false)."</TD>\n";

				foreach ($colunasAExibir as $coluna){
					$coluna_valor = $registro[$coluna[constantes::$CD_COLUNA_VALOR]];
					
					$coluna_html_td = $coluna[constantes::$CD_COLUNA_HTML_TD];					
					$colunaTipoDado = $coluna[constantes::$CD_COLUNA_TP_DADO];
					
					if(constantes::$CD_TP_DADO_DATA == $colunaTipoDado){
						$coluna_valor = getData($coluna_valor);
					}else if(constantes::$CD_TP_DADO_DOMINIO == $coluna[constantes::$CD_COLUNA_TP_DADO]){
						$nmClasseDominio = $coluna[constantes::$CD_COLUNA_NM_CLASSE_DOMINIO];
						$dominio = new $nmClasseDominio();
						//$mensagem .= "valor " . $coluna_valor;
						$coluna_valor = $dominio->getDescricaoChaveArrayOuComSeparador($coluna_valor);
					}					
					
					if(constantes::$TAMANHO_CODIGOS == $colunaTipoDado || constantes::$TAMANHO_CODIGOS_SAFI == $colunaTipoDado){
						$coluna_valor = complementarCharAEsquerda ( $coluna_valor, '0', $colunaTipoDado );
					}

					$colunaVlReferencia = $coluna[constantes::$CD_COLUNA_VL_REFERENCIA];
					$colunaTpValidacao = $coluna[constantes::$CD_COLUNA_TP_VALIDACAO];
					$colunaOperacao = $coluna[constantes::$CD_COLUNA_OPERACAO_VALOR_REFERENCIA];
					$colunaChave = $coluna[constantes::$CD_COLUNA_CHAVE];
					
					$classColuna = $classColunaPadrao;
					if($colunaVlReferencia != null){
						if(isAtributoValido($colunaOperacao)){
							if($colunaOperacao($coluna_valor,$colunaVlReferencia)){
								//echo "<br>tipo dado: $colunaTipoDado|valor: $coluna_valor e |referencia: $colunaVlReferencia";
								$classColuna = "tabeladadosdestacadovermelho";
							}								
						}
						else if($colunaTpValidacao == constantes::$CD_ALERTA_TP_VALIDACAO_MAIORQUE){
							if($coluna_valor > $colunaVlReferencia){
								//echo "<br>chave: $colunaChave|tipo dado: $colunaTipoDado|valor: $coluna_valor e |referencia: $colunaVlReferencia";
								$classColuna = "tabeladadosdestacadovermelho";
							}
							//$coluna_valor = complementarCharAEsquerda ( $coluna_valor, '0', $colunaTipoDado );
						}else if($colunaTpValidacao == constantes::$CD_ALERTA_TP_VALIDACAO_IGUAL){
							if($coluna_valor == $colunaVlReferencia){
								$classColuna = "tabeladadosdestacadovermelho";
							}
							//$coluna_valor = complementarCharAEsquerda ( $coluna_valor, '0', $colunaTipoDado );
						}else if($colunaTpValidacao == constantes::$CD_ALERTA_TP_VALIDACAO_MENORQUE){
							if($coluna_valor < $colunaVlReferencia){
								$classColuna = "tabeladadosdestacadovermelho";
							}
						}						
					}else if(isAtributoValido($colunaTpValidacao)){
						//executa qualquer funcao que vier dentro da validacao
						$coluna_valor = $colunaTpValidacao($coluna_valor);						
					}
											
					//para o caso de ter dados do contrato
					if(constantes::$CD_COLUNA_CONTRATO == $colunaChave){

						$voDemandaContrato = new voDemandaContrato ();
						$voDemandaContrato->getDadosBanco ( $registro );

						$contrato = "";
						$empresa = $registro [vopessoa::$nmAtrNome];
						if ($qtContratos > 1) {
							$contrato = "VÁRIOS";
						} else if($voDemandaContrato->voContrato->cdContrato != null || $empresa != null){
							
							$conectorContrato = "";
							$voContratoTemp = $voDemandaContrato->voContrato;
							if($voContratoTemp->cdContrato != null){
								$vocontratoinfo = voContratoInfo::getVOContratoInfoDeUmVoContrato($voContratoTemp);
								$cdEspeciaAtual = $voContratoTemp->cdEspecie;
								$sqEspeciaAtual = $voContratoTemp->sqEspecie;
								$contrato = formatarCodigoAnoComplemento ( $voContratoTemp->cdContrato, $voContratoTemp->anoContrato, $dominioTipoContrato->getDescricao ( $voContratoTemp->tipo ) );
								if($sqEspeciaAtual != null){
									$contrato .= "|";
									$strtemp = $cdEspeciaAtual==dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER?dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_MATER:$sqEspeciaAtual ."o$cdEspeciaAtual";
									$contrato .= $strtemp;
								}
								//$link = getLinkPesquisaVOListarFuncoes($vocontratoinfo);																
								$link = getLinkImagemVO($vocontratoinfo, null, "lupa.png", "email", true);
																
								$contrato = getTextoHTMLNegrito($contrato) . $link;																
								
								$conectorContrato = ": ";
							}

							if ($empresa != null) {
								$contrato .= $conectorContrato . $empresa;
							}
						}
						$coluna_valor = $contrato;
					}		
					
					if(isAtributoValido($coluna_html_td)){
					    $coluna_html_td = " $coluna_html_td ";
					}
					$mensagem .= "<TD class='$classColuna'$coluna_html_td>". $coluna_valor ."</TD>\n";
				}				

				$mensagem .= "</TR>\n";
				$contador++;
			}
				
			$mensagem .= "<TR>\n
			<TD class='totalizadortabeladadosalinhadodireita' colspan=$colspan> Total registros: $contador </TD>\n
			</TR>\n";				
				
			$mensagem .= "</TBODY>\n
			</TABLE>";			
						
		}
	
	} catch ( Exception $ex ) {
		$msg = $ex->getMessage ();
		echo $msg;
	}
	
	if (! isColecaoVazia ( $colecao ) || voMensageria::$IMPRIMIR_MENSAGEM_SE_CONSULTA_VAZIA) {
		$mensagem = "<b>$titulo</b><br>$mensagem";
		$mensagem .= "<br>";
	}else{
		$mensagem = "";
	}
	
	return $mensagem;
}

/**
 * retorna a pasta fisica ou virtual de imagens
 * Enter description here ...
 * @param int $qtdNiveisAcimaEmSeEncontraPagina
 * @param string $enderecoWebServidor
 */
function getEnderecoImagensMais($qtdNiveisAcimaEmSeEncontraPagina, $enderecoWebServidor = false){
	$retorno = getPastaImagensPorNivel ( $qtdNiveisAcimaEmSeEncontraPagina );
	if($enderecoWebServidor){
		$retorno = getEnderecoImagens($enderecoWebServidor);
	}
	return 	$retorno;
}

function getEnderecoImagens($enderecoWebServidor = false){
	$retorno = "C:/xampp/htdocs/wordpress/UNCT/eContratosDESENV_eclipse/imagens/";
	if($enderecoWebServidor){
		$nmServidor = constantes::$NM_SERVIDOR;
		$retorno = "http://$nmServidor/wordpress/UNCT/eContratosDESENV_eclipse/imagens/";
	}	
	return $retorno;
}

function getEnderecoCSS($enderecoWebServidor = false){
    $retorno = "C:/xampp/htdocs/wordpress/UNCT/eContratosDESENV_eclipse/imagens/";
    if($enderecoWebServidor){
        $nmServidor = constantes::$NM_SERVIDOR;
        $retorno = "http://$nmServidor/wordpress/UNCT/eContratosDESENV_eclipse/imagens/";
    }
    return $retorno;
}

function getPadraoHTMLMensagem($corpoMensagem, &$mail, $incluirConfigInclude=true){
	if($incluirConfigInclude){
		include_once("config_lib.php");
	}
	include_once(caminho_util."bibliotecaHTML.php");
	include_once(caminho_util."constantes.class.php");
	
	$enderecoImagem = getEnderecoImagens();	
	//$mail = new email_sefaz ($assuntoParam);	
	$mail->addImagem("$enderecoImagem/marca_sefaz.preto.png", email_sefaz::$CD_IMAGEM_SEFAZLOGO);
	
	//inicia os parametros
	//inicio();
	$titulo = "EMAIL INFORMATIVO - " . constantes::$NM_SERVIDOR;
	$cabecalho = setCabecalhoEmail($titulo, $mail);
 
	$html =
	"<!DOCTYPE html>
	<HTML>
	<HEAD>
	"
	//. getStyleEmail()
	.
	"			
	<SCRIPT language='JavaScript' type='text/javascript' src='<?=caminho_js?>tooltip.js'></SCRIPT>\n
	<SCRIPT language='JavaScript' type='text/javascript' src='<?=caminho_js?>biblioteca_funcoes_principal.js'></SCRIPT>\n
	<SCRIPT language='JavaScript' type='text/javascript' src='<?=caminho_js?>biblioteca_funcoes_radiobutton.js'></SCRIPT>\n
    " 
    . setTituloPagina($titulo, $mail)
	.	
	"</HEAD><BODY CLASS='paginadados'>
		<FORM name='frm_principal' method='post' action='index.php?consultar=S'>
			<INPUT type='hidden' id='id_contexto_sessao' name='id_contexto_sessao' value=''>
			<INPUT type='hidden' id='evento' name='evento' value=''>
				<TABLE id='table_conteiner' class='conteiner' cellpadding='0' cellspacing='0'>
	    			<TBODY>
	        			" . $cabecalho . "
	        			<TR>
	            			<TD class='conteinerconteudodados'>
	            			 <DIV id='div_conteudodados' class='conteudodados'>
								<TABLE id='table_conteudodados' class='conteudodados' cellpadding='0' cellspacing='0'>"
	        					
	        					. $corpoMensagem
	        					
	        					. "
	            				</TABLE>
	            			</TD>
	        			</TR>
	    			</TBODY>
				</TABLE>
			</FORM>
	</BODY>
	</HTML>";

	return $html;

}

/**
 * 
 * @param string $assuntoParam
 * @param string $mensagemParam
 * @param bool $enviarEmail
 * @param string $listaEmail
 * @param string $remetente
 */
function enviarEmail($assuntoParam, $mensagemParam, $enviarEmail=true, $listaEmail=null,$remetente = null, $levantarExcecao=false, $indicarEmailDestino=false) {
	
	$log = "";
	
	$isIncluirIncludeConfig = !$levantarExcecao;
	//varDumpAdmin($listaEmail);
	if(!isAtributoValido($listaEmail) || isColecaoSemQualquerValor($listaEmail)){		
		throw new excecaoGenerica("Destinatário email inválido.");
		//$listaEmail = email_sefaz::getListaEmailJuridico ();
	}
	
	if($remetente == null){
		$remetente = email_sefaz::$REMETENTE_PRINCIPAL;
	}
	
	try {
		if ($enviarEmail && email_sefaz::$FLAG_ENVIAR_EMAIL) {
			$mail = new email_sefaz ($assuntoParam, $remetente);			 
			$mail->criarEmail($listaEmail);
			
			$mensagemParam = getPadraoHTMLMensagem($mensagemParam, $mail, $isIncluirIncludeConfig);
			
			$enviado = $mail->enviarMensagem ($mensagemParam, $assuntoParam );
			if ($enviado) {
				//echoo ("Email enviado com sucesso");
				$emailDestino = ".";
				if($indicarEmailDestino){
					$emailDestino = " para '" . implode(";", $listaEmail) . "'.";
				}
				$log .= getLogComFlagImpressao("<br>Email enviado com sucesso" . $emailDestino);
			} else {
				/*echo "Não foi possível enviar o e-mail.<br /><br />";
				echo "<b>Informações do erro:</b> <br>" . $mail->mail->ErrorInfo;*/
				$dsEmail = "SERVIDOR:" . $mail->getHost() . " e PORTA:" . $mail->getPort();
				$erroEmail = $mail->mail->ErrorInfo .  "<br>|$dsEmail";
				$log .= getLogComFlagImpressao("<br>Não foi possível enviar o e-mail.<br>");
				$log .= getLogComFlagImpressao("<b>Informações do erro:</b> <br />" . $erroEmail);
				
				$strErroServidorSMTP = "SMTP connect() failed";
				//erro grave, deve levantar excecao 
				$levantarErroSMTP = existeStr1NaStr2($strErroServidorSMTP, $erroEmail, false, false);
				
				if($levantarErroSMTP){
					//throw new excecaoErroServidorEmailSMTP($erroEmail);
				}
				
				if($levantarExcecao){
					throw new excecaoGenerica($log);
				}
			}
		} else {
			$log .= getLogComFlagImpressao("<br>FLAG CONFIGURADA: NÃO enviar email.<BR>$assuntoParam<BR>*******<BR>");
		}
	} catch ( excecaoErroServidorEmailSMTP $exSMTP ) {
			throw $exSMTP;
	} catch ( excecaoMetodoNaoImplementado $exSMTP ) {
			throw $exSMTP;			
	} catch ( Exception $ex ) {
		if($levantarExcecao){
			throw $ex;
		}
		$msg = $ex->getMessage ();
		//echo $msg;
		$log .= getLogComFlagImpressao($msg);
	}
	
	return $log;
}

function getStyleEmail(){
	$html = "	
<style type='text/css'>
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
		
TABLE.conteudodados {
	width: 100%;
	background-color: #ffffff;
	text-align: left;
	vertical-align: top;
}
			
TD.conteinerconteudodados {
	height: 100%;
	vertical-align: top;
}
		
/*  Representa o header de uma tabela de visualização de dados */
TD.tabeladados,TD.tabeladadosalinhadodireita,TD.tabeladadosalinhadocentro,TD.tabeladadosdestacado,TD.tabeladadosdestacadoamarelo, TD.tabeladadosdestacadoverde,TD.tabeladadosdestacadovermelho,TD.tabeladadosdestacadoazulclaro,TD.tabeladadosdestacadonegrito
	{
	color: #222;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 13px;
	/*font-weight: bolder;*/
	border-right: 1px solid #D3D3D5;
	border-bottom: 1px solid #D3D3D5;
	padding: 4px;
	vertical-align: top;
}
		
TD.tabeladados,TD.tabeladadosalinhadodireita,TD.tabeladadosalinhadocentro,TD.tabeladadosdestacado,TD.tabeladadosdestacadoverde,TD.tabeladadosdestacadovermelho,TD.tabeladadosdestacadoazulclaro,TD.tabeladadosdestacadonegrito{
		color: #000;
		border: 1px solid #aaa;
}
		
TD.tabeladadosdestacadovermelho {
	text-align: left;
	background-color: red;
	color: white;
}
		
TD.tabeladadosdestacadonegrito {
	text-align: center;
	font-weight: bolder;
}

/* Totalizador para campos calculados na tabela de resultado da interface de consulta*/
TD.totalizadortabeladadosalinhadodireita {
	background-color: #cccccc;
	color: #000000;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 13px;
	font-weight: bolder;
	text-align: right;
	border-width: 1px;
	border-color: #ffffff;
	border-style: solid;
	padding-left: 3px;
}

TABLE.headertabeladados {
	width: 100%;
	height: 32px;
	background-color: #ffffff;
	text-align: left;
	background-color: black;
	vertical-align: top;
}


TD.conteinerheadertabeladados {
	height: 32px;
	vertical-align: top;
}

/*  Representa o header de uma tabela de visualização de dados
 */
TH.headertabeladados,TH.headertabeladadosalinhadodireita,TH.headertabeladadosalinhadocentro
	{
	background: #006CA9;
	font-weight: bold;
	color: #fff;
	text-shadow: 0 1px 1px #194b7e;
	background-image: -webkit-gradient(linear, left top, left bottom, from(#00599C),
		to(#006CA9) );
	background-image: -webkit-linear-gradient(#00599C, #006CA9);
	background-image: -moz-linear-gradient(#00599C, #006CA9);
	background-image: -ms-linear-gradient(#00599C, #006CA9);
	background-image: -o-linear-gradient(#00599C, #006CA9);
	background-image: linear-gradient(#00599C, #006CA9);
	/*filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00599C', endColorstr='#006CA9',GradientType=0 ); /* IE6-9 */
	font-family: Helvetica, Arial, sans-serif;
	font-size: 14px;
	text-align: left;
	padding: 0.2em 4px;
	border: 1px solid #FFF;
	font-weight: bold;
	border-collapse: collapse;
}

/*  Representa o header de uma tabela de visualização de dados
 */
TH.headertabeladados {
	text-align: left;
}

/*  Representa o header de uma tabela de visualização de dados
 */
TH.headertabeladadosalinhadodireita {
	text-align: right;
}

/*  Representa o header de uma tabela de visualização de dados
 */
TH.headertabeladadosalinhadocentro {
	text-align: center;
}
TH.headertabeladados,TH.headertabeladadosalinhadodireita,TH.headertabeladadosalinhadocentro {
		text-shadow: none;
		color: #000;
		background: #e5e8f0;
		border: solid 1px #777;
}
			
A.linkbranco, A.linkbrancomenor, A.linkbrancofav,A.linkpretofav {
	font-family: Verdana;
	font-size: 14px;
	font-weight: normal;
	color: white;
	list-style-type: none;
	text-decoration: none;
    font-weight: bolder;
}

A.linkbranco:hover,A.linkbrancomenor:hover, A.linkbrancofav:hover,A.linkpretofav:hover {
	color: orange;
	text-decoration: underline;
}

A.linkbranco:active, A.linkbrancomenor:active, A.linkbrancofav:active,A.linkpretofav:active {
	color: white;
}

A.linkbrancomenor {
	font-size: 12px;
}

A.linkbrancofav {
	font-size: 11px;
	color: #E2BE8B;
}

A.linkpretofav {
	font-size: 11px;
	color: black;
}

A.linkbrancoinativo {
	font-family: Verdana;
	font-weight: normal;
	color: white;
	list-style-type: none;
	text-decoration: none;
}

A.linkbrancoinativo:hover {
	color: white;
	text-decoration: none;
}

A.linkfavoritos {
	font-family: Verdana;
	font-weight: normal;
	color: black;
	list-style-type: none;
	text-decoration: none;
}

A.linkfavoritos:hover {
	color: blue;
}

A.linkfavoritos:active {
	color: black;
}
	</style>
";

	return $html;
}

function getBotaoDetalharAlertas($vo=null){
	if($vo == null){
		$vo=new voDemanda();
	}
	
	$voDemanda = new voDemanda();
	$vocontratoinfo = new voContratoInfo();
	
	$nmFuncaoJSDemanda = getNmFuncaoDetalharJSPorVO($voDemanda);
	$nmFuncaoJSContrato = getNmFuncaoDetalharJSPorVO($vocontratoinfo);
	
	$retorno .= getTagHTMLAbreJavaScript();
	$retorno .= getFuncaoJSDetalharEmailPorVO($voDemanda);
	$retorno .= getFuncaoJSDetalharEmailPorVO($vocontratoinfo);
	$retorno .= getTagHTMLFechaJavaScript();
	$retorno .= "\n<TABLE width='100%' id='table_tabeladados' class='tabeladados' cellpadding='2' cellspacing='2' BORDER=0>\n
				<TBODY>";
	$retorno .= "<TR>\n";	
	$retorno .= "<TD class='botaofuncao' colspan=$colspan>" 
			//. getBotaoDetalhar ()
			. getBotaoValidacaoAcesso("bttDetalharDemanda", "Det.Demanda", "botaofuncaop", false, false,true,true,"onClick='javascript:$nmFuncaoJSDemanda();' accesskey='d'")
			. "</TD>\n";
	
	$retorno .= "<TD class='botaofuncao' colspan=$colspan>"
			. getBotaoValidacaoAcesso("bttDetalharContrato", "Det.Contrato", "botaofuncaop", false, false,true,true,"onClick='javascript:$nmFuncaoJSContrato();' accesskey='c'")
			. "</TD>\n";
				
			$retorno .= "</TR>\n";

	$retorno .= "</TBODY>\n
				</TABLE>";

	return $retorno;
}

function imprimeTituloalerta($enviarEmail, $setor=null){
	$titulo = "<br>RELATÓRIO DIÁRIO $setor<BR>";
	echo getTextoHTMLDestacado($titulo, "blue", true);
	if (!($enviarEmail && email_sefaz::$FLAG_ENVIAR_EMAIL)) {
		echoo("<font color='red'><b><u>SEM email</u>.</b></font></br>");
	}	
}

function enviarEmailATJA($enviarEmail, $count = 0){
	$setor = "ATJA";
	imprimeTituloalerta($enviarEmail, $setor);

	//envia alertas dos editais
	$mensagem .= getMensagemAltaPrioridade($count);
	//demandas que seguem para a SAD
	$mensagem .= getMensagemDemandaSAD($count);
	//envia alertas dos PAAPs pendentes de abertura
	$mensagem .= getMensagemPAAPAbertoNaoEncaminhado($count);
	//envia alertas dos PAAPs A Executar
	//$mensagem .= getMensagemPAAPAExecutar($count);
	//envia alertas dos PAAPs cujas analises tiveram prazo vencido
	$mensagem .= getMensagemFimPrazoPAAP($count);
	//envia alertas das demandas que devem ser analisadas pois ja tem suas proposta de precos vencida, tornando possivel o calculo do reajuste
	$mensagem .= getMensagemDemandaContratoPropostaVencida($count);
	
	echo $mensagem . getBotaoDetalharAlertas();

	$assunto = "Relatório diário";
	enviarEmail($assunto, $mensagem, $enviarEmail);
}

function enviarEmailGestao($enviarEmail, $count = 0){
    $setor = dominioSetor::$DS_SETOR_GEAC;
    imprimeTituloalerta($enviarEmail, $setor);
    
    //demandas prioritarias
    $arrayRetorno = getMensagemAltaPrioridade($count, dominioSetor::$CD_SETOR_UNCT, true);
    $mensagemX = $arrayRetorno[0];
    //$msgAproveitavel .= $mensagemX;
    $mensagem .= $mensagemX;
    
    //demandas de MATER que precisam ser assinados por conta da data da proposta do PL q tem vencimento
    $arrayRetorno4 = getMensagemDemandasPrazoLimitePropostaAVencer($count);
    $mensagemX = $arrayRetorno4[0];
    $msgAproveitavel .= $mensagemX;
    $mensagem .= $mensagemX;
    
    //demandas a revisar
    /*$arrayRetorno1 = getMensagemPorSituacao($count, null, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR);
     $mensagemX = $arrayRetorno1[0];
     $mensagem .= $mensagemX;*/
    
    //demandas com contratos a vencer
    $arrayRetorno2 = getMensagemDemandasDeContratosAVencer($count);
    $mensagemX = $arrayRetorno2[0];
    $msgAproveitavel .= $mensagemX;
    $mensagem .= $mensagemX;
    
    //envia demandas monitoradas
    /*$arrayRetorno3 = getMensagemDemandasMonitoradas($count);
     $mensagemX = $arrayRetorno3[0];
     $mensagem .= $mensagemX;*/
    
    //sistemas licon portal da transparencia
    //$mensagem .= getMensagemSistemasExternos($count);
    /*$arrayRetorno5 = getMensagemContratosLicon($count);
    $mensagemX = $arrayRetorno5[0];
    //$msgAproveitavel .= $mensagemX;
    $mensagem .= $mensagemX;*/
    
    echo $mensagem . getBotaoDetalharAlertas();
    
    $assunto = "$setor - Relatório diário";
    $listaEMAILGEAC = getListaEmailGEAC();
    
    //$log = enviarEmail($assunto, $mensagem, $enviarEmail, $listaEMAILGEAC);
    
    $countAproveitavel = 1;
    return array($countAproveitavel, $msgAproveitavel, $log);
}

function enviarEmailUNCT($enviarEmail, $count = 0){	
	$setor = dominioSetor::$DS_SETOR_GEAC;
	imprimeTituloalerta($enviarEmail, $setor);	
	
	//demandas prioritarias
	$arrayRetorno = getMensagemAltaPrioridade($count, dominioSetor::$CD_SETOR_UNCT, true); 
	$mensagemX = $arrayRetorno[0];
	//$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;
	
	//demandas de MATER que precisam ser assinados por conta da data da proposta do PL q tem vencimento
	$arrayRetorno4 = getMensagemDemandasPrazoLimitePropostaAVencer($count);
	$mensagemX = $arrayRetorno4[0];
	//$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;	

	//demandas a revisar
	/*$arrayRetorno1 = getMensagemPorSituacao($count, null, dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR);
	$mensagemX = $arrayRetorno1[0];	 
	$mensagem .= $mensagemX;*/
	
	//demandas com contratos a vencer
	$arrayRetorno2 = getMensagemDemandasDeContratosAVencer($count);
	$mensagemX = $arrayRetorno2[0]; 
	$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;	
	
	//envia demandas monitoradas
	/*$arrayRetorno3 = getMensagemDemandasMonitoradas($count);
	$mensagemX = $arrayRetorno3[0]; 
	$mensagem .= $mensagemX;*/
		
	//sistemas licon portal da transparencia
	//$mensagem .= getMensagemSistemasExternos($count);
	/*$arrayRetorno5 = getMensagemContratosLicon($count);
	$mensagemX = $arrayRetorno5[0];	
	//$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;*/
	
	$arrayRetorno5 = getMensagemPorPrazoSemAtividade($count, null, dominioSetor::$CD_SETOR_GEAC);
	$mensagemX = $arrayRetorno5[0];
	$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;
	
	$arrayRetorno6 = getMensagemPorPrazoSemAtividade($count, null, dominioSetor::$CD_SETOR_GEAC, true);
	$mensagemX = $arrayRetorno6[0];
	$msgAproveitavel .= $mensagemX;
	$mensagem .= $mensagemX;
	
	echo $mensagem . getBotaoDetalharAlertas();
	
	$assunto = "$setor - Relatório diário";
	$listaEMAILGEAC = getListaEmailGEAC();
	
	$log = enviarEmail($assunto, $mensagem, $enviarEmail, $listaEMAILGEAC);	
	//enviarEmail($assuntoParam, $mensagemParam, $enviarEmail=true, $listaEmail=null,$remetente = null) {
	
	$countAproveitavel = 1;
	return array($countAproveitavel, $msgAproveitavel, $log);
}

function getListaEmailGEAC($comdilc=false){
	$retorno = getColecaoUsuariosDemandasGEAC();
	$retorno = getColecaoAtributoDeUMAColecaoRegistro($retorno, voUsuarioInfo::$nmAtrEmail);
	
	if($comdilc){
		$retorno[] = email_sefaz::$REMETENTE_DILC;
	}
	
	//$retorno = email_sefaz::getListaEmailUNCT();
	return $retorno;
}

function enviarEmailDiretoria($enviarEmail, $count = 0, $msgAproveitavel = null){
	$setor = "DILC";
	imprimeTituloalerta($enviarEmail, $setor);

	//contratos a vencer
	$arrayRetorno0 = getMensagemContratosProrrogAVencer($count);
	$mensagem .= $arrayRetorno0[0];
	$msgAproveitavelTemp = $mensagem;
	$exibirContratosProrrogAVEncer = $arrayRetorno0[1];
	
	//GUARDA PARA VERIFICAR SE VAI MUDAR PRIORIDADE
	$colecaoPrioridadeAlta = $arrayRetorno0[2];
	
	//mensagens nao respondidas pelo gestor
	/*$arrayRetorno = getMensagemEmailsGestorNaoRespondidos($count); 
	$mensagem .= $arrayRetorno[0];
	$exibirEmailGestorNaoRespondido = $arrayRetorno[1];
	//envia contratos a vencer SEM DEMANDA 
	$arrayRetorno1 = getMensagemContratosAVencerGestor($count);
	$mensagem .= $arrayRetorno1[0];
	$exibirContratosAVencerGestor = $arrayRetorno1[1];
	//envia contratos a vencer SEM DEMANDA QUE NAO ADMITEM PRORROGACAO
	$arrayRetorno2 = getMensagemContratosAVencerImprorrogaveisGestor($count);
	$mensagem .= $arrayRetorno2[0];
	$exibirContratosAVencerGestorImprorrogaveis = $arrayRetorno2[1];*/
	
	$arrayRetorno3 = getMensagemContratosAVencerSEISubstituto($count);
	$mensagemtemp = $arrayRetorno3[0];
	$mensagem .= $mensagemtemp;
	$msgAproveitavelTemp .= $mensagemtemp;
	$exibirContratosAVencerSEISubstituto = $arrayRetorno3[1];
	
	//GUARDA PARA VERIFICAR SE VAI MUDAR PRIORIDADE
	if(!isColecaoVazia($arrayRetorno3[2])){
		if(isColecaoVazia($colecaoPrioridadeAlta)){
			$colecaoPrioridadeAlta = array();
		}		
		$colecaoPrioridadeAlta = array_merge($colecaoPrioridadeAlta, $arrayRetorno3[2]);
	}
	 
	$enviarEmailMensagemComRegistroRetornado = $enviarEmail && ($exibirContratosProrrogAVEncer 
			|| $exibirEmailGestorNaoRespondido 
			|| $exibirContratosAVencerGestor 
			|| $exibirContratosAVencerGestorImprorrogaveis
			|| $exibirContratosAVencerSEISubstituto);
	$enviarEmailEmCasoDeRegistroVazio = $enviarEmail && !$enviarEmailMensagemComRegistroRetornado;
	
	$assunto = "$setor - Relatório diário DILC";
	$mensagem = $mensagem . $msgAproveitavel;
	
	echo $mensagem . getBotaoDetalharAlertas(new voContratoInfo());
	
	if($enviarEmailEmCasoDeRegistroVazio){
		$assunto .= " - SEM REGISTRO A INFORMAR.";
		$log = enviarEmail($assunto, $mensagem, $enviarEmailEmCasoDeRegistroVazio, array(email_sefaz::$REMETENTE_UNCT));
	}else{
		$log = enviarEmail($assunto, $mensagem, $enviarEmailMensagemComRegistroRetornado, email_sefaz::getListaEmailContratosAVencer());
	}
	
	setarPrioridadeAlta($colecaoPrioridadeAlta, $log);
	
	$countAproveitavel = 1;
	return array($countAproveitavel, $msgAproveitavelTemp, $log);
}

/**
 * altera as demandas para prioridade alta
 * @param array $colecao
 */
function setarPrioridadeAlta($colecao, &$log){
	$dbdemanda = new dbDemanda();
	$idusu = getIdUsuarioLogado();
	$isusubatch = isUsuarioVisitante($idusu);
	if($isusubatch){
		$log .= "<br>Executando JOB-USUÁRIO BATCH";
		$vousuinfo = getVOUsuarioBatch();
		//isto porque o setor de vinculo eh necessario para buscar os usuarios que participarao de demandas eventualmente criadas
		if(!isAtributoValido($vousuinfo->cdSetorVinculo)){
			throw new excecaoAtributoObrigatorio("O usuário logado deve estar vinculado a um setor!");
		}
	}else{
		$vousuinfo = getVOUsuarioInfoLogado();
	}
	$idusu = $vousuinfo->id;
	$idusustr = complementarZerosAEsquerda($idusu);
	$log .= "<br>Executando CÓDIGO USUÁRIO '$idusustr'";
	
	//varDumpAdmin($colecao);
	if(!isColecaoVazia($colecao)){
		foreach ($colecao as $registro){
			$vocontrato = vocontrato::getVODeRegistroBanco($registro);
			try{
				try{
					$log .= "<br><br>Buscando prorrogação..." . $vocontrato->getMensagemComplementarTelaSucesso();
					$vodemanda = getVODemandaProrrogPorContrato($vocontrato, true);
					$log .= "<br>Demanda de prorrogação encontrada: ".$vodemanda->getMensagemComplementarTelaSucesso();
				}catch(excecaoChaveRegistroInexistente $exinex){					
					//se nao existir demanda de prorrog, tenta demanda de contrato emergencial
					try{
						$log .= "<br>Não encontrada, buscando contrato substituto...";
						$vocontratoinfo = voContratoInfo::getVODeRegistroBanco($registro);
						$vodemanda = getVODemandaContratoSubstituto($vocontratoinfo, true);
						$log .= "<br>Encontrada demanda contrato substituto:".$vodemanda->getMensagemComplementarTelaSucesso();
						$msgTramitacaoComplementar .= "Demanda de contrato substituto";
					}catch(excecaoChaveRegistroInexistente $exinex){
						$log .= "<br>Sem contrato substituto";
						//se nao existir demanda inclui
						//$vocontratoinfo = new voContratoInfo();
						$seraprorrogado = getAtributoComoBooleano($vocontratoinfo->inSeraProrrogado);
						if($vocontratoinfo->inSeraProrrogado == null){
							$log .= "<br>ATENÇÃO: ERRO INCLUSÃO DEMANDA AUTOMÁTICA: ausente indicador de 'será prorrogado' do contrato. Favor regularizar."
									.$vocontrato->getMensagemComplementarTelaSucesso();
						}else{
							if($seraprorrogado){
								try{
									//$vocontrato = new vocontrato();
									$vocontratotemp = clone $vocontrato;
									$vocontratotemp->voUsuarioInfo = $vousuinfo;
									$vocontratotemp->dbprocesso->copiarConexao($dbdemanda);									
									$log .= getTextoHTMLDestacado("<br>Iniciar INCLUSÃO AUTOMÁTICA DEMANDA PRORROGAÇÃO (Sera.Prorrog.: '".$vocontratoinfo->inSeraProrrogado."') "
									        .$vocontratotemp->getMensagemComplementarTelaSucesso());
									$vodemanda = incluirDemandaContratoProrrogMonitoramento($vocontratotemp, $registro); 
									$log .= "<br>INCLUSÃO SUCESSO " . $vodemanda->getMensagemRetornoTelaSucesso();						
									//throw $exinex;
									$jaincluiu = true;
								}catch (Exception $ex){
									$log .= "<br>".$ex->getMessage();
									//para o caso de ser chamada na funcao PAINEL
									echoo($log);
								}
							}else{
								$log .= "<br>Contrato não será prorrogado. Não há necessidade de inclusão de demanda. ".$vocontrato->getMensagemComplementarTelaSucesso();
							}
						}
						$temmsg = true;						
					}
				}
				$log .= "<br>Busca de dados do termo finalizada.";
				
				if(!$jaincluiu && $vodemanda != null){
					//$vodemanda = new voDemanda();
					$vodemanda->dbprocesso->copiarConexao($dbdemanda);
					$prioridade = $vodemanda->prioridade;				
					if($prioridade != dominioPrioridadeDemanda::$CD_PRIORI_ALTA){
						$log .= "<br>Iniciando ALTERAR DEMANDA $msgretorno| mudar prioridade de '".dominioPrioridadeDemanda::getDescricao($prioridade)."' para ALTA.<br>"
								. $vodemanda->getMensagemComplementarTelaSucesso();
						//CONSULTA PARA SINCRONIZAR DATA HORA MARRETA!! corrigir para ja trazer a data hora na consulta anterior por questao de performance
						//como sao poucos registros, e a rotina eh executada de madrugada, nao traz impactos
						//$vodemanda = $dbdemanda->consultarPorChaveVO($vodemanda);
						
						//para tambem trazer dados da ultima tramitacao, a ser usada para encaminhar a demanda de forma automatica
						$log .= "<br>Buscando demanda...";								
						$registrovodemanda = $dbdemanda->consultarPorChaveTelaJoinContrato($vodemanda, false, true);
						$log .= "<br>Encontrada.";
						$vodemanda = voDemanda::getVODeRegistroBanco($registrovodemanda);
						$log .= "<br>Data entidade base para verificar se houve alteração intercorrente: " . getDataHora($vodemanda->dhUltAlteracao);											
						
						$vodemanda->prioridade = dominioPrioridadeDemanda::$CD_PRIORI_ALTA;						
						//$vodemanda = new voDemandaTramitacao();
						$vodemanda->cdUsuarioUltAlteracao = constantes::$CD_USUARIO_BATCH;						
						$pArrayNmAtributos[voDemanda::$nmAtrPrioridade] = array("prioridade", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
						$pArrayNmAtributos[voDemanda::$nmAtrCdUsuarioUltAlteracao] = array("cdUsuarioUltAlteracao", dominioTpDadosSQL::$CD_TP_DADO_DECIMAL);
						
						/*$vodemanda->dhUltAlteracao = constantes::$CD_USUARIO_BATCH;
						$pArrayNmAtributos[voDemanda::$nmAtrDhUltAlteracao] = array("dh_ultima_alt", dominioTpDadosSQL::$CD_TP_DADO_DATA);*/					 
						
						$log .= "<br>Iniciando alteracao especifica...";						
						//aqui o levantarexacecao eh false pra ele forcar a alteracao
						//considerando que se trata apenas de alterar a prioridade da demanda
						$vodemanda->voUsuarioInfo = $vousuinfo;
						$vodemanda->textoTramitacaoComplementar = $msgTramitacaoComplementar;
						//$vodemandaalterada = $dbdemanda->alterarVOAtributosEspecificosDemanda($vodemanda, $pArrayNmAtributos, $registrovodemanda, false);					
						$arrayret = $dbdemanda->alterarVOAtributosEspecificosDemandaArray($vodemanda, $pArrayNmAtributos, $registrovodemanda, false, true);

						$vodemandaalterada = $arrayret[0];
						$logtemp = $arrayret[1];
						
						$log .= "<br>$logtemp";
						$log .= "<br>Alteracao Concluida:";
						
						$msgretorno = $vodemanda->getMensagemComplementarTelaSucesso();
						
						$log .= $msgretorno;
						
						$temmsg = true;
					}	
				}
				$log .= "<br>Monitoramento do termo finalizado.";
				
			}catch(Exception $ex){
				$log .= "<br>ERRO:";
				$msg = $ex->getMessage();		
				$log .= $msg;				
				try{
					enviarEmail("ERRO EXECUCAO JOB", "Informamos a existência de erro na execucao do job conforme abaixo:<br> $log", true, array(email_sefaz::$REMETENTE_CHEFE_UNCT));
				}catch(Exception $ex){
					$log .= "<br>ERRO AO ENVIAR EMAIL : " . $ex->getMessage();
				}
			}
		}		
	}
	
	if(!$temmsg){
		$log .= "<br><br>SEM DEMANDAS PARA ALTERAR/INCLUIR PRIORIDADE.<br><br>";
	}	
}

/**
 * @param string $inTemDemandaProrrogEmTratamento
 * @return filtroConsultarContratoConsolidacao
 */
function getFiltroContratosAVencerImprorrog($inTemDemandaProrrogEmTratamento = null){
	$filtro = getFiltroContratosAVencer($inTemDemandaProrrogEmTratamento);
	
	$filtro->qtdDiasParaVencimento = voMensageria::$NUM_DIAS_CONTRATOS_A_VENCER_IMPRORROGAVEIS;
	$filtro->inProrrogacao = dominioProrrogacaoFiltroConsolidacao::$CD_NAOPRORROGAVEL;
	
	return $filtro;	
}

/**
 * 
 * @param boolean $inTemDemandaProrrogEmTratamento
 * @return filtroConsultarContratoConsolidacao
 */
function getFiltroContratosAVencer($inTemDemandaProrrogEmTratamento = null){
	$filtro = new filtroConsultarContratoConsolidacao ( false );
	$vo = new voContratoInfo();

	//$filtro->voPrincipal = $vo;
	$filtro->setCdHistorico("N", $vo);
	
	$filtro->isValidarConsulta = false;
	$filtro->setaFiltroConsultaSemLimiteRegistro ();

	$filtro->tpVigencia = dominioTpVigencia::$CD_OPCAO_VIGENTES;

	setFiltroConsultarContratoProrrogacaoValido($filtro);
	//traz somente os contratos a vencer nos dias abaixo
	$filtro->qtdDiasParaVencimento = voMensageria::getNumDiasAlertaGestorContratosAVencer();
	
	$filtro->tipoContratoExceto = dominioTipoContrato::$CD_TIPO_ADESAO_SAD;
	//traz somente os contratos indicados como "serao prorrogados"
	$filtro->inSeraProrrogado = constantes::$CD_SIM;
	
	if($inTemDemandaProrrogEmTratamento != null){
		//o nome dos atributos abaixo estao definidos no filtro da consulta getColecaoCaracteristicas
		/*$nmFiltroInTemDemanda = getIdComponenteHtmlCheckSimNao(voDemanda::$nmAtrAno, $inTemDemandaProrrogEmTratamento);
		$inCaracteristica = array($nmFiltroInTemDemanda);
		$filtro->inCaracteristicas = $inCaracteristica;*/
		$filtro->inTemDemandaProrrogacao = $inTemDemandaProrrogEmTratamento;
	}

	$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
	$filtro->cdAtrOrdenacao = 
	filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento
	. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
	. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
	. "," . "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato;

	return $filtro;
}

/**
 * verifica se ja existe alerta vigente, estando ele habilitado ou nao
 * somente inclui um novo alerta NAO havendo alerta vigente.
 * se estiver vigente, porem desabilitado, significa que o email NAO deve ser enviado, pelo motivo que for, embora esteja vigente
 * dai que nao deve ser incluido novo alerta
 * @param vocontratoinfo $vocontratoinfo
 * @return boolean
 */
function existeAlertaVigenteGestorContrato($vocontratoinfo){
	//$vocontratoinfo = new voContratoInfo();	
	$db = new dbMensageria();
	$filtro = new filtroManterMensageria(false);
	$filtro->anoContrato = $vocontratoinfo->anoContrato;
	$filtro->cdContrato = $vocontratoinfo->cdContrato;
	$filtro->tipoContrato = $vocontratoinfo->tipo;
	//$filtro->inHabilitado = constantes::$CD_SIM;
	$filtro->inVerificarPeriodoVigente = constantes::$CD_SIM;
	$filtro->setCdHistorico('N', new voMensageria());
	
	$filtro->tipo = dominioTipoMensageria::getColecaoTipoAlertaGestor();
	
	$colecao = $db->consultarTelaConsulta(new voMensageria(), $filtro);
	
	return !isColecaoVazia($colecao);
}

function criarAlertasEmailGestor(){
	return criarAlertasEmailGestorColecaoContratos();
}

/**
 * cria os alertas (se nao existirem) a partir de uma colecao de contratos
 * para os contratos IMPRORROGAVEIS
 */
function criarAlertasEmailGestorColecaoContratosImprorrog(){
	$filtro = getFiltroContratosAVencerImprorrog(constantes::$CD_NAO);
	$log = "<br>CONTRATOS IMPRORROGÁVEIS.";
	return criarAlertasEmailGestorColecaoContratos($filtro, $log, dominioTipoMensageria::$CD_CONTRATO_IMPRORROGAVEL);
}

function consultarContratosAlerta($filtro=null){
    if($filtro == null){
        $filtro = getFiltroContratosAVencer(constantes::$CD_NAO);
    }
    
    $dbprocesso = new dbContratoInfo();
    $nmTabelaContratoInfo = voContratoInfo::getNmTabela();
    $filtro->cdAtrOrdenacao =
    "$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
    . ",".filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento
    . ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
    . ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato
    ;
    
    $colecao = $dbprocesso->consultarTelaConsultaConsolidacao ($filtro);
    return $colecao;
}

/**
 * cria os alertas (se nao existirem) a partir de uma colecao de contratos
 */
function criarAlertasEmailGestorColecaoContratos($filtro=null, $log=null, $tipoMensageria=null){	
	if($filtro == null){
		$filtro = getFiltroContratosAVencer(constantes::$CD_NAO);
	}
	$log .= $msgtemp = "<br>Início de verificação dos contratos a vencer que gerarão alertas - (". $filtro->qtdDiasParaVencimento . ") dias para o vencimento.";
	echoo($msgtemp);
	
	/*$dbprocesso = new dbContratoInfo();
	$nmTabelaContratoInfo = voContratoInfo::getNmTabela();
	$filtro->cdAtrOrdenacao =	
	"$nmTabelaContratoInfo." . voContratoInfo::$nmAtrTipoContrato
	. ",".filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento
	. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrAnoContrato
	. ",$nmTabelaContratoInfo." . voContratoInfo::$nmAtrCdContrato
	;	
	$colecao = $dbprocesso->consultarTelaConsultaConsolidacao ($filtro);*/
	
	$colecao = consultarContratosAlerta($filtro);
	
	if(!isColecaoVazia($colecao)){
		//$colecao = array($colecao[0]);
		$tam = sizeof($colecao);
		$log .= $msgtemp = "<br>Proceder à inclusão de <b>$tam alertas</b>.";
		echoo($msgtemp);
		$countAlertasIncluidos = 0;
		$countAlertasExistentes = 0;
		$countAlertasErro = 0;
		
		foreach ($colecao as $registrobanco){
			
			$vocontratoinfo = new voContratoInfo();
			$vocontratoinfo->getDadosBanco($registrobanco);			
						
			$voAlerta = criarVOMEnsageriaAlerta($registrobanco,$tipoMensageria);
						
			$db = new dbMensageria();
			$msgIdContrato = $vocontratoinfo->toString();
			try{
				if(!existeAlertaVigenteGestorContrato($vocontratoinfo)){
					//so inclui se nao houver alerta vigente					
				    $vocontratoValidarPeriodo = vocontrato::getVOContratoConsolidacaoTermoATUAL($registrobanco);
				    //se o termo atual nao muda vigencia, nao ha como saber se a ultima prorrog ocorreu recentemente
				    $isMudancaVigencia = existePeloMenosUmItemNoArrayOuString(array_keys(dominioCaracteristicasContrato::getColecaoAlteraVigencia(false,false)), $vocontratoValidarPeriodo->inCaracteristicas);
				    $qtdDiasPeriodoTermoAtual = getQtdDiasEntreDatas($vocontratoValidarPeriodo->dtVigenciaInicial, $vocontratoValidarPeriodo->dtVigenciaFinal);
				    $qtdDiasVencimento = $registrobanco[filtroConsultarContratoConsolidacao::$NmColQtdDiasParaVencimento];
				    $isPeriodoCurtoTermoAtual = $isMudancaVigencia && intval($qtdDiasPeriodoTermoAtual) < 190;
				    $isAlertarFimProximo = intval($qtdDiasVencimento) < 30;
				    //se o termo atual for um periodo curto, so inclui alerta se faltar menos de 30 dias pro fim
				    $naoIncluirAlerta = $isPeriodoCurtoTermoAtual && !$isAlertarFimProximo; 
				    if($naoIncluirAlerta){
				        throw new excecaoGenerica("Termo RECENTEMENTE prorrogado!");
				    }else{
    					$db->incluir($voAlerta);
    					$log .= "<br>Alerta incluído com sucesso: $msgIdContrato";
    					$countAlertasIncluidos++;
				    }
				}else{
					//havendo alerta vigente, deve seguir a indicacao do alerta ja existente
					//$log .= "<br>Já existe alerta vigente ao contrato:";
					$countAlertasExistentes++;
				}							
				//$log .= " $msgIdContrato.";				
				$alertasVerificados[]=$registrobanco;
				
			}catch(excecaoGenerica $ex){
				$log .= getTextoHTMLDestacado("<br>Erro ao incluir alerta ao contrato:" 
						. "$msgIdContrato |" . $ex->getMessage());				
				$countAlertasErro++;
			}
			
		}
		
		$log .= getLogComFlagImpressao("<br>Alertas Incluídos: <b>$countAlertasIncluidos</b>.");
		$log .= getLogComFlagImpressao("<br>Alertas Existentes: <b>$countAlertasExistentes</b>.");
		$msgAlertaErro = "Alertas Erro: <b>$countAlertasErro</b>.";
		if($countAlertasErro > 0){
			$msgAlertaErro = getTextoHTMLDestacado("Alertas Erro: $countAlertasErro.");
		}
		$log .= getLogComFlagImpressao("<br>$msgAlertaErro");
		
	}else{
		$log .= "<br>Não há alertas a serem criados.";
	}	
	echoo("FIM");
	
	$retorno[] = $log;
	$retorno[] = $alertasVerificados;
	return $retorno;
}

//verifica se eh pra imprimir o log
function getLogComFlagImpressao($log, $imprimir=false){
	if($imprimir){
		echoo($log);
	}
	
	return $log;	
}

function isAlertaFormatarCelulaDemandaMonitorada($registro){
	return $registro[voDemandaTramitacao::$nmAtrCdSetorDestino] == dominioSetor::$CD_SETOR_UNCT;	
}

function formatarSEICorTextoBranco($sei){
	return formatarSEI($sei, true, "linkbrancomenor");
}
 
//function formatarSEI($sei, $comMascara=true, $classlink="linkNormal"){
function formatarSEI($sei, $comMascara=true, $classlink="linkSEIOficial"){    
	if($comMascara){
		$retorno = voDemandaTramitacao::getNumeroPRTComMascara($sei, false);
		$retorno = getSEIExibicaoPadraoEconti($retorno, true,null, "", $classlink);  
		return $retorno; 
	}else{
		return voDemandaTramitacao::formataPRTParaApenasNumero($sei);
	}
}

function getArrayRetornoMensagem($msg, $colecao, $retornarColecao=false){
	$retorno = array($msg, !isColecaoVazia($colecao));
	
	if($retornarColecao){
		$retorno[] = $colecao;
	}	
	return $retorno;
}

/**
 * 
 * @param boolean $verificarFrequencia
 * @return filtroManterMensageria
 */
function getFiltroMensageriaAEnviarEmail($verificarFrequencia=true){
	$filtro = new filtroManterMensageria ( false );
	$filtro->isValidarConsulta = false;
	$filtro->voPrincipal = new voMensageria();
	$filtro->inHabilitado = constantes::$CD_SIM;
	$filtro->inVerificarPeriodoVigente = constantes::$CD_SIM;
	//pega somente os alertas para os contratos que serao prorrogados
	$filtro->inSeraProrrogado = constantes::$CD_SIM;
	
	//alteracao recente 13.04.2026
	//incluindo o filtro para verificar os alertas apenas dos contratos vigentes
	$filtro->tpVigenciaContrato = dominioTpVigencia::$CD_OPCAO_VIGENTES;

	if($verificarFrequencia){
		$filtro->inVerificarFrequencia = voMensageria::$IN_VERIFICAR_FREQUENCIA;
	}
	$filtro->setCdHistorico('N', new voMensageria());
	$filtro->tipo = dominioTipoMensageria::getColecaoTipoAlertaGestor();
	//echoo("Verificador de Frequência do email: '$filtro->inVerificarFrequencia'.");	
	$filtro->setaFiltroConsultaSemLimiteRegistro ();
	
	return $filtro;	
}

function criarVOMEnsageriaAlerta($registrobanco,$tipoMensageria=null){
	$voAlerta = new voMensageria();
	if($registrobanco == null){
		throw new excecaoGenerica("Registro não pode ser nulo para geração de alerta.");
	}
	
	$vocontrato = new vocontrato();		 
	$vocontrato->getDadosBanco($registrobanco);
	
	$vocontratoinfo = new voContratoInfo();
	$vocontratoinfo->getDadosBanco($registrobanco);
	$voAlerta->vocontratoinfo = $vocontratoinfo;
	
	$isconvenio = $vocontrato->tipo == dominioTipoContrato::$CD_TIPO_CONVENIO;
	
	$dtInicio = getDataHoje();
	$voAlerta->dtInicio = $dtInicio;
	//a data fim do alerta vai ser a metade do prazo utilizado para buscar os contratos a vencer
	/*$qtDiasValidadeAlerta = (voMensageria::getNumDiasAlertaGestorContratosAVencer())/2;
	$voAlerta->dtFim = somarOuSubtrairDiasNaData($dtInicio, $qtDiasValidadeAlerta);*/		
	$voAlerta->dtFim = $vocontrato->dtVigenciaFinal;
	
	$voAlerta->tipo = dominioTipoMensageria::$CD_CONTRATO_ACLASSIFICAR;		
	if(isAtributoValido($tipoMensageria)){
		$voAlerta->tipo = $tipoMensageria;
	}
		
	$voAlerta->inHabilitado = constantes::$CD_SIM;
	if(!$isconvenio){
		$voAlerta->numDiasFrequencia = voMensageria::$NUM_DIAS_FREQUENCIA_MAIL_PADRAO;
	}else{
		$voAlerta->numDiasFrequencia = voMensageria::$NUM_DIAS_FREQUENCIA_MAIL_PADRAO_CONVENIO;
	}
	$voAlerta->obs = "Alerta incluído automaticamente.";
	$voAlerta->cdUsuarioInclusao = $voAlerta->cdUsuarioUltAlteracao = constantes::$CD_USUARIO_BATCH;
	
	return $voAlerta;	
}

function getConteudoContratoGestor($array){
	if (isColecaoVazia ( $array )) {
		throw new excecaoGenerica ( "Lista contratos vazia" );
	}

	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, constantes::$CD_COLUNA_CONTRATO, null);
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, 'Fim.Vigência', filtroConsultarContratoConsolidacao::$NmColDtFimVigencia, constantes::$CD_TP_DADO_DATA);

	$retorno = getCorpoMensagemPorColecao("", $array, $colunasAAcrescentar);

	return $retorno;
}

function getConteudoContratos($array){
	if (isColecaoVazia ( $array )) {
		throw new excecaoGenerica ( "Lista contratos vazia" );
	}
		
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, constantes::$CD_COLUNA_CONTRATO, null);
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, 'Gestor', voContratoInfo::$IDREQNmPessoaGestor);
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, 'Email', vopessoa::$nmAtrEmail);
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, 'Fim.Alerta', voMensageria::$nmAtrDtFim, constantes::$CD_TP_DADO_DATA);
	$colunasAAcrescentar = incluirColunaColecao($colunasAAcrescentar, 'Num.Emails', $nmColunaNumMsgsEnviadas);
	
	$retorno = getCorpoMensagemPorColecao("", $array, $colunasAAcrescentar); 
	
	return $retorno;	
}

function enviarEmailContratoEmAtraso($arrayRegistroAlertas, $enviarEmail=true) {
	$remetente = email_sefaz::$REMETENTE_PRINCIPAL;
	$assunto = "COMUNICAÇÃO(CONTRATOS SEM RESPOSTA)";
	$listaEmailTemp = email_sefaz::getListaEmailSAFI();
	try{
		if (isColecaoVazia ( $listaEmailTemp )) {
			throw new excecaoGenerica ( "Destinatário inválido" );
		}
		
		if (! voMensageria::$ENVIAR_EMAIL_ALTA_GESTAO) {
			throw new excecaoGenerica ( "Envio de email alta gestão desativado." );
		}
		
		$conteudo = getConteudoContratos ( $arrayRegistroAlertas );
		$msg = voMensageriaRegistro::getMensagemAltaGestao ( $conteudo );
		
		$log = enviarEmail ( $assunto, $msg, $enviarEmail, $listaEmailTemp, $remetente );
	}catch (Exception $ex){
		$log = $ex->getMessage();
	}
	
	return $log;
}

function enviarEmailAltaGestao($enviarEmail, $count = 0, $msgAproveitavel = null){
	if($enviarEmail){
		$ds = "'Alta Gestão'";
		$log .= "<br><br>Consultando contratos $ds para gerenciar e-mail.";
		
		//consulta no periodo maximo, pra depois filtra por competencia/setor
		$arrayRetorno = getMensagemContratosAVencerSemRespostaSAFI(voMensageria::$NUM_DIAS_SEM_RESPOSTA_INFORMAR_GESTOR);
		$log .= "<br>Enviando e-mail $ds.<br>";
		//envia email pros gestores
		$log .= enviarEmailGestorPendenciasAltaGestao($arrayRetorno);

		//email SAFI 
		//$log .= enviarEmailPorSetor(dominioSetor::$CD_SETOR_SAFI, $arrayRetorno, $msgAproveitavel);
		
		$log .= "<br>Emails $ds enviados.<br>";
		
		//$log .= enviarEmail("Log execução envio email $ds", $log, true, email_sefaz::getListaEmailLogAlertasGestor());
	}
	
	return $log;
}

/**
 * envia os emails da SEGUNDA fase dos alertas para os gestores
 * @param array $pArrayColecao
 * @throws excecaoAtributoObrigatorio
 * @return string
 */
function enviarEmailGestorPendenciasAltaGestao($pArrayColecao){		
	$colecao = $pArrayColecao[2];
	//var_dump($colecao);
	if(!isColecaoVazia($colecao)){
		$indice=0;
		foreach($colecao as $registro){
			$assunto = "AVISO DE DESCONTINUIDADE ";
			//$registro = $colecao[0];
			$emailGestor = $registro[filtroConsultarContratoConsolidacao::$NmColEmailGestor];
			$emailFiscal = $registro[filtroConsultarContratoConsolidacao::$NmColEmailFiscal];
			$listaEmailTemp = getListaEmailExpandida($emailGestor);
			$listaEmailTemp = array_merge($listaEmailTemp, getListaEmailExpandida($emailFiscal));
			
			try{
				//$vocontrato = new vocontrato();
				$vocontrato = getVODeRegistroBanco($registro, new vocontrato());
				$isconvenio = $vocontrato->tipo == dominioTipoContrato::$CD_TIPO_CONVENIO;				
				$dsContrato = $vocontrato->getMensagemRetornoTelaSucesso();
				
				//if(!$isconvenio){
				if(true){
					if(isColecaoVazia($listaEmailTemp) || isAtributoArrayVazio($listaEmailTemp)){
						throw new excecaoAtributoObrigatorio("Não há indicação de email de gestor e fiscal do contrato. $dsContrato");
					}
					//acrescenta email unct que fara gestao
					$listaEmailTemp[] = email_sefaz::$REMETENTE_CONTRATOS;
					$listaEmailTemp[] = email_sefaz::$REMETENTE_UNCT;
								
					$log .= "<br>Enviando email $dsContrato";					 
					$msg = voMensageriaRegistro::getMensagemAltaGestaoGestor ( $registro);
					//echo $msg;
					$assunto .= $dsContrato;				
					$log .= enviarEmail ( $assunto, $msg, true, $listaEmailTemp);
					$indice++;
				}else{
					$log .= "<br>Não enviar email dessa modalidade para Convênios | $dsContrato";
				}
				
			}catch (Exception $ex){
				$log .= getTextoHTMLDestacado("<BR>ERRO: ".$ex->getMessage() . "<BR>");
			}
		}
		
		$log .= "<br>Número de envios $indice .";
	}
	//echo $log;
	return $log;
}

function enviarEmailPorSetor($setor, $pArrayColecao, $msgAproveitavel = null){	
	$colecao = $pArrayColecao[2];
	
		if($setor == dominioSetor::$CD_SETOR_SAFI){
			$prazo = voMensageria::$NUM_DIAS_SEM_RESPOSTA_INFORMAR_SAFI;
			$listaEmail = email_sefaz::getListaEmailSAFI();
		}else if($setor == dominioSetor::$CD_SETOR_SCI){
			$prazo = voMensageria::$NUM_DIAS_SEM_RESPOSTA_INFORMAR_SCI;
			$listaEmail = email_sefaz::getListaEmailSCI();
		}else{
			throw new excecaoGenerica("Setor para envio de email com relatório não informado.");
		}
				
		//edita a colecao para pegar apenas os registros com o prazo especifico
		
		if(!isColecaoVazia($colecao)){
			foreach($colecao as $registro){
				$dtHoje = getDataHoje();
				$dtReferencia = getData($registro[filtroConsultarContratoConsolidacao::$NmColDtFimVigencia]);
				$numDias = getQtdDiasEntreDatas($dtHoje, $dtReferencia);
			
				if($numDias <= $prazo){
					$colecaoAltaGestao[] = $registro;
				}
			}
		}
			
	$temMensagemAproveitavel = isAtributoValido($msgAproveitavel);
	$temRegistroPramostrar = false;
	if(isColecaoVazia($colecaoAltaGestao) && !$temMensagemAproveitavel){
		return "<BR> ENVIO EMAIL POR SETOR: Sem email a enviar ao $setor .";
	}else{
		$temRegistroPramostrar = true;
	}
	
	$pArrayColecao = getMensagemContratosAVencerSemRespostaSAFI($prazo, $count, $colecaoAltaGestao);	
	
	$setor = dominioSetor::getDescricao($setor);	
	$assunto = "$setor - Relatório ";
	
	$mensagem = $msgAproveitavel . $pArrayColecao[0];
	//$mensagem .= getBotaoDetalharAlertas(new voContratoInfo());

	if($temRegistroPramostrar && $listaEmail != null){
		//echo $mensagem;
		$log .= "<br>Enviando email a $setor .<br>";
		$log .= enviarEmail($assunto, $mensagem, $temRegistroPramostrar, $listaEmail, null, true, true);
	}else{
		$log .= "<br>Sem email a enviar.";
	}
	
	return $log;
}

function getSQLPrazoProporcionalAlerta($diasVencer=null){
	if(!isAtributoValido($diasVencer)){
		$diasVencer = voMensageria::getNumDiasAlertaGestorContratosAVencer();
	}
	$nmtabconsolidado = filtroConsultarContratoConsolidacao::$NmTabContratoConsolidado;
	$nmatributoDtInicioOpcional = "$nmtabconsolidado." . vocontrato::$nmAtrDtVigenciaInicialContrato;
	$nmatributoDtFimOpcional = "$nmtabconsolidado." . filtroConsultarContratoConsolidacao::$NmColDtFimVigencia;
	
	$sqlAlternativo = getDataSQLDiferencaDias($nmatributoDtInicioOpcional, $nmatributoDtFimOpcional);
	$sqlAlternativo = getSQLCASEBooleano("$sqlAlternativo<=$diasVencer", "$diasVencer/2", $diasVencer);	
	
	return $sqlAlternativo;	
}

?>