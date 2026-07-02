<?php
use MongoDB\BSON\ObjectId;

include_once (caminho_util . "bibliotecaFuncoesPrincipal.php");
include_once (caminho_util . "dominioTabelas.php");
include_once (caminho_util . "dominioBlocosSEI.php");
include_once (caminho_vos. "stdClassSEIRetornoDocumento.php");


function getServidorAPISEI(){	
    if(dominioTabelas::$IS_SERVIDOR_SEI_TREIN){
		$servidor = constantes::$SERVIDOR_ACESSO_SEI_TREINAMENTO;
	}else{
		$servidor = constantes::$SERVIDOR_ACESSO_SEI;
	}
	
	return "http://$servidor/sei/controlador_ws.php?servico=sei";
}

/**
 * 
 * @return SoapClient
 */
function getObjetoComunicacaoSEI(){
	if(dominioTabelas::isServicoSEIDisponivel()){
		try{
			$strWSDL = getServidorAPISEI();
			
			//$strWSDL = "http://sei.pe.gov.br/sei/controlador_ws.php?servico=sei";
			if(!file_get_contents($strWSDL)) {
			    //throw new excecaoServicoSEIIndisponivel("Arquivo WSDL '$strWSDL' não encontrado.<br>Tente novamente mais tarde.");
				throw new excecaoServicoSEIIndisponivel("O arquivo manipulador WSDL '$strWSDL' não encontrado.<br>Tente novamente mais tarde.
                    <br>Em permanecendo o erro, abrir incidente fazendo referencia ao incidente anterior 25 011885, de natureza semelhante.
                    <br>Detalhes mais técnicos também podem ser encontrados no incidente mais recente <b>25 018204</b>.");
			}
			//varDumpAdmin("CONECTADO");
			$objWS = new SoapClient($strWSDL, array('encoding'=>constantes::$CD_CODIFICACAO_PADRAO_ECONTI));
			//para uso com MTOM utilizar um componente que dê suporte a esta característica (ex.: BeSimpleSoap)
			//$objWS = new BeSimple\SoapClient\SoapClient($strWSDL, array ('encoding'=>'ISO-8859-1',
			// 'attachment_type'=>BeSimple\SoapCommon\Helper::ATTACHMENTS_TYPE_MTOM,
			// 'soap_version' => SOAP_1_1));
		}catch(Exception $e){
			throw new excecaoServicoSEIIndisponivel('Erro acessando serviço.', $e);
		}
	}else{
		throw new excecaoServicoSEIIndisponivel("Sinalização e-Conti desativada.");
	}
	
	return $objWS;
}

/**
 * stdClass eh o retorno de uma chamada ao SoapClient
 * o uso do operador splat operator permite passar para uma funcao os parametros na forma de array
 * @param SoapClient $objWS
 * @param string $comando
 * @param array $parametrosComandoAdicionais
 * @return stdClass
 */
function executarComandoManual($objWS, $comando, $parametrosComandoAdicionais=null){
	try{
	    $paraminiciais = array(constantes::$ID_SISTEMA_SEI_ECONTI, constantes::$ID_SERVICO_SEI);
	    if($parametrosComandoAdicionais != null){
	        $paraminiciais = array_merge($paraminiciais, $parametrosComandoAdicionais);
	    }	    
	    $retorno = $objWS->$comando(...$paraminiciais); 
	}catch(Exception $ex){		
	    throw new excecaoErroSEI('Erro acessando serviço.' . "<br>AMBIENTE: " . dominioTabelas::getDsAmbienteSEI(), $ex);
	}
	
	return $retorno;
}

/**
 * recupera a colecao de unidades relacionadas ao usuario
 * retorna array MULTI setor => unidadeSEI
 * @return number
 */
function getIdUnidadeSEIUsuarioColecao($isManutencao=true){
	varDumpAdmin("teste1");
	$colUnidade = getIdUnidadeSEIUsuarioArray($isManutencao);
	varDumpAdmin("teste2");
	$unidade = $colUnidade[0];
	$cdSetorVinculoUsu = $colUnidade[1];
	
	//em ultimo caso, acrescenta a unidade padrao
	$retorno[$cdSetorVinculoUsu] = $unidade;
	varDumpAdmin($retorno);
	
	//tabela fixa no econti da estrutura do SEI para usuarios com varias unidades
	$colecaoRelacao = dominioTabelas::getColecaoUnidadesPorUsuarioRelacionadas();
	$arraySetoresRelacionados = $colecaoRelacao[$cdSetorVinculoUsu];
	if(!isColecaoVazia($arraySetoresRelacionados)){
		foreach ($arraySetoresRelacionados as $setor){
			$unid = getIdUnidadeSEIUsuarioPorUnidadeEConti($setor);
			$retorno[$setor] = $unid;
			varDumpAdmin($retorno);
		}
	}
		
	return $retorno;
}

/**
 * 
 * @param string $unid
 * @param string $msgOpcional
 * @throws excecaoGenerica
 * @return string
 * @deprecated
 * usar o getColecaoIdUnidadeSEIUsuarioPorUnidadeEConti
 */
function getIdUnidadeSEIUsuarioPorUnidadeEConti($unid, $msgOpcional=null){
	try{
		$colecao = dominioTabelas::getColecaoUnidades();
		$retorno = $colecao[$unid];
	}catch(Exception $ex){
		throw new excecaoGenerica("Erro ao buscar unidade do usuário logado.$msgOpcional", 0, $ex);
	}
	return $retorno;
}

/**
 * recebe unidade econti e retorna unidade SEI
 * @param string $unid
 * @param string $msgOpcional
 * @throws excecaoGenerica
 * @return string[]
 */
function getColecaoIdUnidadeSEIUsuarioPorUnidadeEConti($unid, $msgOpcional=null){	
	try{		
		$colecaoMapeamentoSetorUndSEI = dominioTabelas::getColecaoMapeamentoUnidadeSetor();
		$colecaoUnidadeSEI = dominioTabelas::getColecaoUnidades();
		
		$unidadeSEI = $colecaoMapeamentoSetorUndSEI[$unid];
		if(is_array($unidadeSEI)){
			foreach ($unidadeSEI as $unit){
				//echoo($unit);
				//echoo($colecaoUnidadeSEI[$unit]);
				$retorno[] = $colecaoUnidadeSEI[$unit];
			}
			
		}else{
			$retorno = array($colecaoUnidadeSEI[$unidadeSEI]);
		}
		
	}catch(Exception $ex){		
		throw new excecaoGenerica("Erro ao buscar unidade do usuário logado.$msgOpcional", 0, $ex);
	}	
	return $retorno;	
}

function getColecaoIdUnidadeSEIUsuario(){
	return getIdUnidadeSEIUsuario(false);
}

function getIdUnidadeSEIUsuario($retornarPrimeira=true, $isManutencao =true){
    $retorno = getIdUnidadeSEIUsuarioArray($isManutencao)[0];
	
	if(is_array($retorno)){
		if($retornarPrimeira){
			$retorno = $retorno[0];
		}
	}
	
	return $retorno;
}
function getIdUnidadeSEIUsuarioArray($isManutencao=true){    
	//$unidade = dominioSetor::$CD_SETOR_GEAC;
	$vousu = getVOUsuarioInfoLogado();
	$msg = "<br>Certifique-se se houve login regular no ".constantes::$ID_SISTEMA_SEI_ECONTI." e no SEI.";
	//$vousu = new voUsuarioInfo();
	//varDumpAdmin($vousu);
	$isUsuarioVinculadoASEtor = $vousu != null && isAtributoValido($vousu->cdSetorVinculo); 
	if($isUsuarioVinculadoASEtor){
		//busca pelo vinculo do usuario no econti
		$setor = $vousu->cdSetorVinculo;
	}
	
	if(isAtributoValido($setor)){
	    $retorno = getColecaoIdUnidadeSEIUsuarioPorUnidadeEConti($setor, $msg);
	}
	
	//throw new excecaoGenerica("teste " . getStringDoArrayComSeparador($retorno));
	//o setor geac sempre sera o setor padrao, considerando que todas as demandas passam por ele
	if(isColecaoSemQualquerValor($retorno)){
		$setor = dominioSetor::$CD_SETOR_GEAC;		 
		//$retorno = array(dominioTabelas::getColecaoUnidades()[dominioTabelas::$CD_UNID_GEAC]);		
		$retorno = dominioTabelas::getIDUnidadeSEIColecaoPorSetor($setor);
	}
	
	//se for consulta, acrescenta tambem o setor mais alto
	if(!$isManutencao){
	    //throw new excecaoGenerica("ERRO MONITORADO: informe ao Excelentissimo a consulta pela unidade MAXIMA GGAD!");
	    $retorno[] = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_AUTORIDADE_ASSINANTE_SEFAZ);
	}	    
	
	return array($retorno, $setor);
}

/**
 * 
 * @param Exception $ex
 * @param string $message
 */
function tratarExcecaoComMensagem($ex, $message){
    if(!($ex instanceof excecaoGenerica)){
        $ex = new excecaoGenerica($message, 0, $ex);
        //__construct($message, $code = 0, Exception $previous = null, $voentidade=null) {
    }        
    $ex->acrescentarMsgExcecao($message);
    tratarExcecaoSEI($ex);
}

function levantarExcecaoSEI($message){
	$ex = new excecaoGenerica($message);
	tratarExcecaoSEI($ex);
}

function tratarExcecaoSEI($ex){
	$msg = $ex->getMessage();
	$conector = "<br>"; 

	$msg .= $conector . "Se é caso de acesso, sugere-se o envio do processo à unidade requisitada.";	
	
	if(!($ex instanceof excecaoUnidadeSemAcessoSEI) 
			&& 
			(existeStr1NaStr2(excecaoUnidadeSemAcessoSEI::$MSG_UNIDADE_SEM_ACESSO_SEI, $msg) || existeStr1NaStr2(excecaoUnidadeSemAcessoSEI::$MSG_UNIDADE_SEM_ACESSO_DOC, $msg))
			){
		//$exnova = new excecaoUnidadeSemAcessoSEI($msg, $ex);
		$exnova = new excecaoUnidadeSemAcessoSEI($msg);
		$exnova->setInVerificarOutraUnidade(true);

	}else{
		$exnova = $ex;
	}
	
	throw $exnova;
}

function listarUsuarioSEIPorLogin($login, $objWS=null){
    $ret = listarUsuarioSEI($objWS);
    foreach ($ret as $stdClass){
        $loginSEI = $stdClass->Sigla;
        if($login == $loginSEI){
            $retorno = $stdClass;
            break;
        }        
    }    
    return $retorno;
}

/**
 * 
 * @param SoapClient $objWS
 * @param string $idusu
 * @param string $idunidadeSEI
 * @return array stdClass
 */
function listarUsuarioSEI($objWS=null, $idusu=null, $idunidadeSEI=null){    
    try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }
        if(!isAtributoValido($idunidadeSEI)){
            $idunidadeSEI = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
        }
        
        $array = array($idunidadeSEI);
        if(isAtributoValido($idusu)){
            $array[] = $idusu;
        }
        
        $ret = executarComandoManual($objWS, "listarUsuarios", $array);
        
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }
    
    return $ret;
}

/**
 * 
 * @param array $pArray
 * @return string|array
 */
function imprimelistarUsuarioSEI($pArray=null){
    if(!isColecaoVazia($pArray)){
        $objWS=$pArray[0];
        $idusu=$pArray[1];
        $idunidadeSEI=$pArray[2];        
        $loginEconti =$pArray[3];
    }
    
    $array = listarUsuarioSEI($objWS, $idusu, $idunidadeSEI);
    foreach ($array as $stClass){
        $idusu = $stClass->IdUsuario;
        $nome = $stClass->Nome;
        $login = $stClass->Sigla;
        $nome = getTextoHTMLDestacado($nome, "blue", false);
        
        if(isAtributoValido($loginEconti)){
            //varDumpAdmin("$loginEconti, $login");
            $achou = existeStr1NaStr2PHP($loginEconti, $login);
            if($achou){
                $retorno = "$nome | Login: $login | Id: $idusu";
                $retorno .= "<br>";
                break;
            }
        }        
                
        $strusu = "$nome | Login: $login | Id: $idusu"; 
        $retorno .= "$strusu<br>";
    }
    
    if(isAtributoValido($retorno)){
        $retorno = "<b>Usuários SEI</b>:<br> $retorno";
        if(!$achou){
            $retorno .= "Exibindo TODOS os usuários existentes";
        }else{
            $retorno = removerUltimaString("<br>", $retorno);
        }        
    }

    return $retorno;    
}

function isUsuarioSEIIgualEcontiPorLogin($loginEconti, $loginSEI){
    $retorno = existeStr1NaStr2PHP($loginEconti, $loginSEI);
    return $retorno;
}
/**
 * 
 * @param array $pArray
 * @return stdClass
 */
function consultarStdClassUsuarioSEI($pArray){
    $objWS=$pArray[0];
    $idusu=$pArray[1];
    $idunidadeSEI=$pArray[2];
    $loginEconti =$pArray[3];
    if(!isAtributoValido($loginEconti)){
        throw new excecaoAtributoObrigatorio("Login econti é obrigatório para consulta do usuário SEI.");
    }
    
    $array = listarUsuarioSEI($objWS, $idusu, $idunidadeSEI);
    foreach ($array as $stClass){
        $idusu = $stClass->IdUsuario;
        $nome = $stClass->Nome;
        $login = $stClass->Sigla;
        
        //$achou = existeStr1NaStr2PHP($loginEconti, $login);
        $achou = isUsuarioSEIIgualEcontiPorLogin($loginEconti, $login);
        //varDumpAdmin("$loginEconti, $login");
        if($achou){
          $retorno = $stClass;
          break;
        }        
    }
        
    return $retorno;
}

function consultarProcedimentoPorUnidade($objWS, $SEI, $unidSEI){
	try{
		$ret = $objWS->consultarProcedimento(
					constantes::$ID_SISTEMA_SEI_ECONTI
					, constantes::$ID_SERVICO_SEI
					, $unidSEI
					//, null
					,$SEI);				
		}catch(Exception $ex){
			tratarExcecaoSEI($ex);
		}
		
	return $ret;
}

/**
 * 
 * @param SoapClient $objWS
 * @param string $SEI
 * @param string $idUnd
 * @return stdClass
 * @deprecated usar o consultarProcessoSEIVariasUnidades
 */
function consultarProcessoSEI($objWS, $SEI, $idUnd = null){    
    return consultarProcessoSEIArray(array($objWS, $SEI, $idUnd));    
}
/**
 * consulta SEI atraves do numero SEI
 * @param $objWS
 * @return stdClass
 */
function consultarProcessoSEIArray($pArray){
    $objWS=$pArray[0];
    $SEI=$pArray[1];
    $idUnd=$pArray[2];
    $SinRetornarUltimoAndamento=$pArray[3];
    $SinRetornarUnidadesProcedimentoAberto=$pArray[4];
    $SinRetornarAndamentoConclusao=$pArray[5];    
    
    if(!isAtributoValido($SinRetornarAndamentoConclusao)){
        $SinRetornarAndamentoConclusao = "N";
    }
    if(!isAtributoValido($SinRetornarUltimoAndamento)){
        $SinRetornarUltimoAndamento = "N";
    }
    if(!isAtributoValido($SinRetornarUnidadesProcedimentoAberto)){
        $SinRetornarUnidadesProcedimentoAberto = "S";
    }    
    
	if(dominioTabelas::isServicoSEIDisponivel()){		
		try{
			
			if(!isAtributoValido($idUnd)){
				$idUnd = getIdUnidadeSEIUsuario();
			}
  
			$ret = $objWS->consultarProcedimento(
					constantes::$ID_SISTEMA_SEI_ECONTI
					, constantes::$ID_SERVICO_SEI
					, $idUnd
					//, null
					,$SEI
					, "N"
					, "N"
					, "N"
					, "N"
			        , $SinRetornarAndamentoConclusao
			        , $SinRetornarUltimoAndamento
			        , $SinRetornarUnidadesProcedimentoAberto
					);
		}catch(Exception $ex){
			tratarExcecaoSEI($ex);
		}
	}else{
		throw new excecaoServicoSEIIndisponivel();
	}
	return $ret;
}

/**
 * 
 * @param stdClass $objWS
 * @param string $SEI
 * @param string $idUnid
 * @param string $SinRetornarUltimoAndamento
 * @param string $SinRetornarUnidadesProcedimentoAberto
 * @param string $SinRetornarAndamentoConclusao
 * @return stdClass
 */
function consultarProcessoSEIUmaUnidade($objWS, $SEI, $idUnid, $SinRetornarUltimoAndamento=null, $SinRetornarUnidadesProcedimentoAberto=null, $SinRetornarAndamentoConclusao=null){
    if(dominioTabelas::isServicoSEIDisponivel()){
        $array = array($objWS, $SEI, $idUnid);
        $array[3] = $SinRetornarUltimoAndamento;
        $array[4] = $SinRetornarUnidadesProcedimentoAberto;
        $array[5] = $SinRetornarAndamentoConclusao;
        $ret = consultarProcessoSEIArray($array);
    }else{
        throw new excecaoServicoSEIIndisponivel();
    }
    return $ret;
}

function isSEINaoAbertoGEAC($objWS,$seiupload){    
    $arrayRetornoConsultaSEI = consultarProcessoSEIVariasUnidadesArray(array($objWS, $seiupload));
    $retornoConsultaSEI = $arrayRetornoConsultaSEI[0];
    if(isAtributoSEIValido($retornoConsultaSEI)){
        $stdClassSEI = new stdClassSEIProcesso($retornoConsultaSEI);
        $colecaoIDUnidades = $stdClassSEI->getColecaoIdUnidadesProcedimentoAberto();
        $isColecaoIDUnidadeVazia = isColecaoVazia($colecaoIDUnidades);
        if(!$isColecaoIDUnidadeVazia){
            foreach ($colecaoIDUnidades as $idunid){
                $isunidadeGEAC = dominioTabelas::isUnidadeGEAC($idunid);
                if($isunidadeGEAC){
                    break;
                }
            }
        }
        $retorno = $isColecaoIDUnidadeVazia || !$isunidadeGEAC;        
    }
    
    return $retorno;
}

/**
 * 
 * @param array $pArray
 * @return array[stdClassSEIProcesso]
 */
function consultarProcessoSEIVariasUnidadesArray($pArray){
    $objWS = $pArray[0];
    $SEI = $pArray[1];
    $SinRetornarUltimoAndamento = $pArray[2];
    $SinRetornarUnidadesProcedimentoAberto = $pArray[3];
    $SinRetornarAndamentoConclusao = $pArray[4];
    
	if(dominioTabelas::isServicoSEIDisponivel()){
			$arrayret =  getIdUnidadeSEIUsuarioArray(false);
			$arrayidund = $arrayret[0]; 
					
			foreach ($arrayidund as $idUnid){
				try{
				    $log.= "<br>Buscando na unidade '$idUnid'";
				    $ret = consultarProcessoSEIUmaUnidade($objWS, $SEI, $idUnid, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto, $SinRetornarAndamentoConclusao);
					$achou = true;
					break;
				}catch (excecaoUnidadeSemAcessoSEI $ex){
				    $log.= "<br>" . $ex->getMessage();
				}				
			}
			
			if(!$achou){
			    $exnova = new excecaoServicoSEIIndisponivel($log, null, true);
			    tratarExcecaoSEI($exnova);
			}								
	}else{
		throw new excecaoServicoSEIIndisponivel();
	}
	return array($ret,$idUnid);
}

/**
 * faz a consulta dos processos SEIs em todas as unidades do usuario registrado no econti
 * @param $objWS
 * @param string $SEI
 * @throws excecaoUnidadeSemAcessoSEI
 * @throws excecaoServicoSEIIndisponivel
 * @return stdClassSEIProcesso
 */
function consultarProcessoSEIVariasUnidades($objWS, $SEI, $SinRetornarUltimoAndamento=null, $SinRetornarUnidadesProcedimentoAberto=null, $SinRetornarAndamentoConclusao=null){
    return consultarProcessoSEIVariasUnidadesArray(array($objWS, $SEI, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto, $SinRetornarAndamentoConclusao))[0];
}

function consultarProcessoSEIMais($objWS, $SEI){
	if(dominioTabelas::isServicoSEIDisponivel()){
		try{
			$hashSetorUnidades = getIdUnidadeSEIUsuarioColecao();
			$colecaoUnidadesUsu = array_values($hashSetorUnidades);
			$colecaoSetoresEconti = array_keys($hashSetorUnidades);
			
			foreach ($colecaoUnidadesUsu as $unidade){
				$unidSEI = getIdUnidadeSEIUsuarioPorUnidadeEConti($unidade);	
				try{								
					$ret = consultarProcedimentoPorUnidade($objWS, $SEI, $unidSEI);
					$achou = true;
					break;
				}catch(excecaoUnidadeSemAcessoSEI $ex){
					$colecaoExcecao[] = $ex;
					$msgExcecao .= $conector . $ex->getMessage();
					$conector = "<br>";
				}
			}		
			
			varDumpAdmin($colecaoUnidadesUsu);
		}catch(Exception $ex){
				tratarExcecaoSEI($ex);
		}	
		
		if(!$achou){
			//$msgUnidades = dominioSetor::getDescricaoColecaoChave($colecaoSetoresEconti);
			levantarExcecaoSEI($msgExcecao);
		}
		
	}else{
		throw new excecaoServicoSEIIndisponivel();
	}	
	return $ret;	
}

function consultarDocumentoSEI($objWS, $numDoc, $idUnidadeUSU=null){
    if(dominioTabelas::isServicoSEIDisponivel()){
        
        if(!isAtributoValido($idUnidadeUSU)){
            $idUnidadeUSU = getIdUnidadeSEIUsuario();
        }
        
        $ret = $objWS->consultarDocumento(
                constantes::$ID_SISTEMA_SEI_ECONTI
                , constantes::$ID_SERVICO_SEI
                , $idUnidadeUSU
                ,$numDoc,
                "N",
                "S");
                
    }else{
        throw new excecaoServicoSEIIndisponivel();
    }
    return $ret;
}

/**
 * 
 * @param stdClassSEIConsultaDocumento $stdClassSEIConsultaDocumento
 * @return stdClassSEIRetornoDocumento
 */
function consultarDocumentoSEIStd($stdClassSEIConsultaDocumento){
	if(dominioTabelas::isServicoSEIDisponivel()){
	    
	    $objWS = $stdClassSEIConsultaDocumento->objWS;
	    if($objWS == null){
	        $objWS = getObjetoComunicacaoSEI();
	        $stdClassSEIConsultaDocumento->objWS = $objWS; 
	    }
	    
	    $idUnidadeUSU = $stdClassSEIConsultaDocumento->IdUnidade;
		if(!isAtributoValido($idUnidadeUSU)){
			$idUnidadeUSU = getIdUnidadeSEIUsuario(); 
			$stdClassSEIConsultaDocumento->IdUnidade = $idUnidadeUSU;
		}
		
		if(!isAtributoSEIValido($stdClassSEIConsultaDocumento->SinRetornarAndamentoGeracao)){
		    $stdClassSEIConsultaDocumento->SinRetornarAndamentoGeracao = "N";
		}
		
		if(!isAtributoSEIValido($stdClassSEIConsultaDocumento->SinRetornarAssinaturas)){
		    $stdClassSEIConsultaDocumento->SinRetornarAssinaturas = "S";
		}
		
		if(!isAtributoSEIValido($stdClassSEIConsultaDocumento->SinRetornarBlocos)){
		    $stdClassSEIConsultaDocumento->SinRetornarBlocos = "N";
		}
		
		$ret = $objWS->consultarDocumento(
				constantes::$ID_SISTEMA_SEI_ECONTI
				, constantes::$ID_SERVICO_SEI
				, $idUnidadeUSU
		        ,$stdClassSEIConsultaDocumento->ProtocoloDocumento,
		        $stdClassSEIConsultaDocumento->SinRetornarAndamentoGeracao,
		        $stdClassSEIConsultaDocumento->SinRetornarAssinaturas,
		        null,
		        null,
		        $stdClassSEIConsultaDocumento->SinRetornarBlocos);
	 
	}else{
		throw new excecaoServicoSEIIndisponivel();
	}
	return new stdClassSEIRetornoDocumento($ret);
}

/**
 *
 NivelAcesso
 0 - público
 1 - restrito
 2 - sigiloso
 Null - o documento assumirá o nível de acesso e hipótese legal sugeridos para o tipo do processo, conforme cadastro no SEI.
 * @param $objWS
 * @param string $SEI
 * @param number $nivelAcesso
 * @param string $observacao
 */
function gerarProcessoSEI($objWS, $SEIACriar, $tpProcedimento=null, $assunto=null, $SEIRelacionado=null, $nivelAcesso = 0, $observacao=null){
	if(!isAtributoValido($tpProcedimento)){
		$tpProcedimento = dominioTabelas::$TP_PROCEDIMENTO_GESTAO_CONTRATOS_OUTROS;
	}
	
	if(!isAtributoValido($assunto)){
		$assunto = dominioTabelas::$CD_ASSUNTO_CONTRATOS;
	}
	
	if(dominioTabelas::isServicoSEIDisponivel()){
		
		$unidade = getIdUnidadeSEIUsuario();
		//Procedimento
		$Procedimento = array();
		$Procedimento['IdTipoProcedimento'] = $tpProcedimento; 
		$Procedimento['NumeroProtocolo'] = $SEIACriar;
		$Procedimento['DataAutuacao'] = getDataHoje();		
		
		$Procedimento['Especificacao'] = "SEI DE REGISTRO $SEIACriar";
		$arrAssuntos = array();
		$arrAssuntos[] = array('CodigoEstruturado'=>$assunto);
		$Procedimento['Assuntos'] = $arrAssuntos;

		$Procedimento['Observacao'] = $observacao;
		$Procedimento['NivelAcesso'] = $nivelAcesso;
		
		$arrInteressados = array();
		//$arrInteressados[] = array('Sigla'=>'dgx', 'Nome' => 'Alberto');
		$Procedimento['Interessados'] = $arrInteressados;		

		if(isAtributoValido($SEIRelacionado)){
		    if(!is_array($SEIRelacionado)){
		        $SEIRelacionado = array($SEIRelacionado);
		    }
		    $ProcedimentosRelacionados = $SEIRelacionado;
		}

		//1 - gera processo
		$ret = $objWS->gerarProcedimento(
				constantes::$ID_SISTEMA_SEI_ECONTI
				, constantes::$ID_SERVICO_SEI
				, $unidade
				, $Procedimento
				, array()
				,$ProcedimentosRelacionados);
	}else{
		throw new excecaoServicoSEIIndisponivel("Erro ao gerar processo SEI.");
	}
	return $ret;
}

function concluirProcessoSEI($objWS, $SEI, $unidade=null){
	if(!isAtributoValido($unidade)){
		$unidade = getIdUnidadeSEIUsuario(); 
	}
	if(dominioTabelas::isServicoSEIDisponivel()){
		$ret = $objWS->concluirProcesso(
				constantes::$ID_SISTEMA_SEI_ECONTI
				, constantes::$ID_SERVICO_SEI
				, $unidade
				, $SEI);
	}else{
		throw new excecaoServicoSEIIndisponivel("Erro ao concluir processo.");
	}
	return $ret;
}

function copiarDocumento($objWS, $numdoc, $seidestino, $nomedocdestino, $numDocumentoOpcional = null, $gerarComoPDF=false){
	$ret = consultarDocumentoSEI($objWS, $numdoc); 
	
	/*NivelAcessoLocal 0 - público
	1 - restrito
	2 - sigiloso
	Indica o nível de acesso registrado no cadastro do documento.
	NivelAcessoGlobal 0 - público
	1 - restrito
	2 - sigiloso
	Indica o nível de acesso geral aplicado ao processo.*/	
	
	$isDocNaoPublico = $ret->NivelAcessoLocal != 0;
	$isProcessoNaoPublico = $ret->NivelAcessoGlobal != 0;
	
	if($isDocNaoPublico || $isProcessoNaoPublico){
		throw new excecaoSEIDocumentoSemAcesso("Documento '$numdoc' possui acesso restrito para compartilhamento de link. Refaça a operação utilizando o PDF gerado.");
	}
	
	$colecaoIdUsu = getColecaoIdUnidadeSEIUsuario();
	$tam = sizeof($colecaoIdUsu);
	
	$unidade = $colecaoIdUsu[0];	
	
	$RetornoInclusaoDocumento = $objWS->incluirDocumento(
			constantes::$ID_SISTEMA_SEI_ECONTI
			, constantes::$ID_SERVICO_SEI
			, $unidade 
			//, gerarDocumentoInterno($seidestino));
			, gerarDocumento($seidestino, $nomedocdestino, null, $ret, null, $numDocumentoOpcional, $gerarComoPDF));
	
	return $RetornoInclusaoDocumento;
}

function incluirDocumentoExterno($objWS, $Procedimento, $nomearvore, $enderecoarquivo, $cdSerie=null){
	return incluirDocumento($objWS, $Procedimento, $nomearvore, $enderecoarquivo, $cdSerie);
}

function incluirDocumento($objWS, $Procedimento, $nomearvore, $enderecoarquivo=null, $cdSerie=null){	
	if(dominioTabelas::isServicoSEIDisponivel()){
		$RetornoInclusaoDocumento = $objWS->incluirDocumento(
		 constantes::$ID_SISTEMA_SEI_ECONTI
		 , constantes::$ID_SERVICO_SEI
		 , getIdUnidadeSEIUsuario()
		 , gerarDocumento($Procedimento,$nomearvore, $enderecoarquivo, null, $cdSerie));
	}else{
		throw new excecaoServicoSEIIndisponivel();
	}
	
	return $RetornoInclusaoDocumento;
}

function criarDocumentoSEIComoFisico($SEI, $retoorno, $cdSerie = null, $numDocumentoOpcional = null){
	
	$ret = consultarDocumentoSEI($objWS, $numdocSEI);
	$conteudo = $ret->Conteudo; 
	$nmArquivoCopia = $ret->NomeArvore . "_COPIA";
	
	$DocumentoGerado = array ();	
	// echo("fisico");
	$DocumentoGerado ['Tipo'] = 'R';
	// endereco do arquivo a enviar
	$DocumentoGerado ['NomeArquivo'] = $nmArquivoCopia;
	$DocumentoGerado ['NomeArvore'] = $nmArquivoCopia;
	/*$string = file_get_contents ( $enderecoarquivofisico );
	$DocumentoGerado ['Conteudo'] = base64_encode ( $string );*/	
	$DocumentoGerado ['Conteudo'] = base64_encode ( $conteudo );
			
	$DocumentoGerado ['Data'] = getDataHoje ();
	$DocumentoGerado ['NivelAcesso'] = 0; // publico
	$DocumentoGerado ['IdTipoConferencia'] = dominioTabelas::getColecaoTpConferenciaDocumento () [dominioTabelas::$TP_CONFERENCIA_ORIGINAL];
	$DocumentoGerado['Numero'] = $numDocumentoOpcional;
	$DocumentoGerado ['ProtocoloProcedimento'] = $SEI;		
	$DocumentoGerado ['IdSerie'] = $cdSerie;
	
	throw new excecaoGenerica("nao eh possível gerar documento pdf de um doc SEI por nao haver acesso ao conteudo do documento no webservice do SEI.");
		
	return $DocumentoGerado;
}

/**
 * 
 * @param string $SEI
 * @param string $nomearvore
 * @param string $enderecoarquivo
 * @param string $documentomodelo
 * @param string $cdSerie
 * @throws excecaoAtributoInvalido
 * @throws excecaoServicoSEIIndisponivel
 * @return NULL[]|number[]|string[]|string[]
 */
function gerarDocumento($SEI, $nomearvore, $enderecoarquivofisico = null, $documentomodelo = null, $cdSerie = null, $numDocumentoOpcional = null, $gerarComoPDF=false) {
	$docfisico = isAtributoValido ( $enderecoarquivofisico );
	
	if (dominioTabelas::isServicoSEIDisponivel ()) {
		if (! isAtributoValido ( $cdSerie )) {
			$cdSerie = dominioTabelas::getColecaoCdDocumentoSeries () [dominioTabelas::$CD_SERIE_ANEXO_INTERNO];
			if($docfisico){
				$cdSerie = dominioTabelas::getColecaoCdDocumentoSeries () [dominioTabelas::$CD_SERIE_ANEXO_EXTERNO];
			}
		}
		// caminho_documentos . "ATJ NT 093-24_G4F SOLUCOES CORPORA_C-PROFISCO 030-21_2TA.pdf";
		
		//varDumpAdmin("teste1");
		$DocumentoGerado = array ();		
		
		if ($docfisico) {
			// echo("fisico");
			$DocumentoGerado ['Tipo'] = 'R';
			// endereco do arquivo a enviar
			$DocumentoGerado ['NomeArquivo'] = $enderecoarquivofisico;
			$string = file_get_contents ( $enderecoarquivofisico );
			$DocumentoGerado ['Conteudo'] = base64_encode ( $string );
			$DocumentoGerado ['Data'] = getDataHoje ();
			$DocumentoGerado ['NivelAcesso'] = 0; // publico
			$DocumentoGerado ['IdTipoConferencia'] = dominioTabelas::getColecaoTpConferenciaDocumento () [dominioTabelas::$TP_CONFERENCIA_ORIGINAL];			
			$DocumentoGerado['Numero'] = $numDocumentoOpcional;
			$DocumentoGerado ['NomeArvore'] = $nomearvore;			
		} else {
			// documento gerado
			if ($documentomodelo == null) {
				throw new excecaoAtributoInvalido ( "Documento modelo SEI é obrigatório." );
			}
			
				$DocumentoGerado['Tipo'] = 'G';
				//se incluindo em um processo existente informar o id neste campo
				//se incluindo o documento no momento da geracao do processo passar null
				$DocumentoGerado['IdProcedimento'] = null;			
				$DocumentoGerado['Data'] = null;			
				$DocumentoGerado['NomeArquivo'] = null;
				$linkAcessoDocModelo = $documentomodelo->LinkAcesso;
				
				$arrayespecial = array("º");
				$arrayconversao = array("");
				$nomearvorelink = str_replace($arrayespecial, $arrayconversao, $nomearvore);			
				$linkAcessoDocModelo = getLinkTexto($nomearvorelink, $linkAcessoDocModelo, null, false, true);
				
				//getLinkTexto($texto, $href, $javascript=null, $isJanelaAuxiliar=false, $isAbrirOutraJanela=false, $class="linkNormal") {
				$DocumentoGerado['Conteudo'] = base64_encode("Segue link para o documento original: <b>$linkAcessoDocModelo</b>");
				$DocumentoGerado['NivelAcesso'] = null;
				//$DocumentoGerado['SinBloqueado'] = "S";
				$DocumentoGerado['Numero'] = $nomearvore;
				$DocumentoGerado ['NomeArvore'] = null;
				
				/*if($gerarComoPDF && isUsuarioAdmin()){
					throw new excecaoGenerica("nao eh possível gerar documento pdf de um doc SEI por nao haver acesso ao conteudo do documento no webservice do SEI.");
					criarDocumentoSEIComoFisico($objWS, $SEI, $documentomodelo);
				}*/
			
		}

		// se incluindo em um processo existente informar o id neste campo
		// se incluindo o documento no momento da geracao do processo passar null
		// $DocumentoGerado['IdProcedimento'] = $procedimento["IdProcedimento"];
		$DocumentoGerado ['ProtocoloProcedimento'] = $SEI;
		// $DocumentoGerado['IdProcedimento'] = 221703; //opcional caso o SEI tiver sido passado
		$DocumentoGerado ['IdSerie'] = $cdSerie;		
		//$DocumentoGerado ['IdArquivo'] = 0;	
			
				
		// $DocumentoGerado['NivelAcesso'] = null;
	} else {
		throw new excecaoServicoSEIIndisponivel ();
	}
	
	return $DocumentoGerado;
}

/**
 * verifica se inclui ou se copia o doc no SEI
 * @param $objWS
 * @param string $seiupload
 * @param string $nmarquivo
 * @param string $numDocSEIAcopiar
 * @param string $enderecofile
 * @param string $serieDocSEI
 * @return string
 */
function uploadDocumentoSEI($objWS, $seiupload, $nmarquivo, $numDocSEIAcopiar=null,$enderecofile=null, $serieDocSEI=null, $numDocumentoOpcional = null){
    $temArquivoFisico = file_exists($enderecofile);
    if(!$temArquivoFisico && isAtributoValido($numDocSEIAcopiar)){
		$ret = copiarDocumento($objWS, $numDocSEIAcopiar, $seiupload, $nmarquivo, $numDocumentoOpcional);
		$flag = dominioTabelas::$IN_DOC_GERADO; 
	}else{
		$ret = incluirDocumentoExterno($objWS, $seiupload, $nmarquivo, $enderecofile, $serieDocSEI);
		$flag = dominioTabelas::$IN_DOC_EXTERNO;
	}
	
	$numDocRetorno = $ret->DocumentoFormatado;
	$linkDocSEIRetorno = $ret->LinkAcesso;	
		
	return array($numDocRetorno,$flag, $linkDocSEIRetorno);
}

function gerarDocumentoInterno($SEI, $cdSerie=null) {
	if (! isAtributoValido ( $cdSerie )) {
		$cdSerie = dominioTabelas::getColecaoCdDocumentoSeries () [dominioTabelas::$CD_SERIE_ANEXO_INTERNO];
	}
	
	$DocumentoGerado = array();
	$DocumentoGerado['Tipo'] = 'G';
	//se incluindo em um processo existente informar o id neste campo
	//se incluindo o documento no momento da geracao do processo passar null
	$DocumentoGerado ['ProtocoloProcedimento'] = $SEI;
	$DocumentoGerado['IdProcedimento'] = null;
	
	$DocumentoGerado['IdSerie'] = $cdSerie;
	$DocumentoGerado['Numero'] = null;
	$DocumentoGerado['Data'] = null;

	$DocumentoGerado['NomeArquivo'] = null;
	$DocumentoGerado['Conteudo'] = base64_encode('aaabbbccc');
	$DocumentoGerado['NivelAcesso'] = null;
	
	return	$DocumentoGerado;
}

/**
 * a funcao busca o acesso em todas as unidades relacionadas ao usuario
 * @param string $numDoc
 * @param $objWS
 * @throws excecaoGenerica
 * @return string
 */
function getLinkSEIAcessoDiretoDocumento($numDoc, $objWS = null){
    $href = getDadosDocumentoSEI($numDoc, $objWS);
    return $href->LinkAcesso;
}

/**
 * usar consultarDocumentoSEIStd
 * @param string $numDoc
 * @param $objWS
 * @return stdClass
 */
function getDadosDocumentoSEI($numDoc, $objWS = null){ 
	try{
		if(isAtributoValido($numDoc)){
			if($objWS == null){
				$objWS = getObjetoComunicacaoSEI();
			}			
			//busca as unidades relacionadas
			$colecaoIdUnidadeUSU = getColecaoIdUnidadeSEIUsuario();
			//varDumpAdmin($colecaoIdUnidadeUSU);
			$msgorientacao .= "<br>Buscando acesso nas unidades ". getArrayComoStringCampoSeparador($colecaoIdUnidadeUSU);
			foreach ($colecaoIdUnidadeUSU as $idUnidadeUSU){
				try{
					//varDumpAdmin("AQUI1");
					$msgorientacao .= "<br>Buscando em $idUnidadeUSU ";
					$ret = consultarDocumentoSEI($objWS, $numDoc, $idUnidadeUSU);
					break;
				}catch(Exception $exSEI){
					try{
						tratarExcecaoSEI($exSEI);
					}catch (excecaoUnidadeSemAcessoSEI $ex){						
						//varDumpAdmin("AQUI2");
						$msgorientacao .= "<br>".$ex->getMessage();
						if($ex->isVerificarOutraUnidade()){
							//varDumpAdmin("AQUI3");
							;
						}else{
							//varDumpAdmin("AQUI4");
							$ex->acrescentarMsgExcecao($msgorientacao);
							throw $ex;
						}						
					}
				}
			}
				
			if($ret == null || $ret === false){
				throw new excecaoGenerica("Erro ao consultar link de acesso ao documento '$numDoc':$msgorientacao");
			}		
			 
		}
	}catch(Exception $ex){
		//varDumpAdmin("AQUIXXXXXXX $msgorientacao");
		tratarExcecaoSEI($ex);		  
	}
		
	return $ret;
}

/**
 * funcao que consulta os dados de um SEI de forma generica
 * @param string $SEI
 * @param string $objWS
 * @return string
 */
function getDadosConsultarSEI($SEI, $objWS=null, $SinRetornarUltimoAndamento=null, $SinRetornarUnidadesProcedimentoAberto=null, $SinRetornarAndamentoConclusao=null){
    return getDadosConsultarSEIArray(array($SEI, $objWS, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto, $SinRetornarAndamentoConclusao));
}
/**
 * 
 * @param array $pArray
 * @param string $idUnidadeOperacaoSEI
 * @return stdClass 
 */
function getDadosConsultarSEIArray($pArray, $idUnidadeOperacaoSEI=null){
    $SEI = $pArray[0];
    $objWS = $pArray[1];
    $SinRetornarUltimoAndamento = $pArray[2];
    $SinRetornarUnidadesProcedimentoAberto = $pArray[3];
    $SinRetornarAndamentoConclusao = $pArray[4];
    
    try{
        if(isAtributoValido($SEI)){
            if($objWS == null){
                $objWS = getObjetoComunicacaoSEI();
            }
            if(isAtributoValido($idUnidadeOperacaoSEI)){
                $ret = consultarProcessoSEIUmaUnidade($objWS, $SEI, $idUnidadeOperacaoSEI, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto, $SinRetornarAndamentoConclusao);
            }else{
                $ret = consultarProcessoSEIVariasUnidades($objWS, $SEI, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto, $SinRetornarAndamentoConclusao);
            }
        }
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }    
    return $ret;
}

/**
 * 
 * @param string $SEI
 * @param SoapClient $objWS
 * @return stdClassSEIProcesso
 */
function getStdClassSEIProcesso($SEI, $objWS=null, $SinRetornarUltimoAndamento=null, $SinRetornarUnidadesProcedimentoAberto=null, $SinRetornarAndamentoConclusao=null){  
    $ret = getDadosConsultarSEI($SEI, $objWS, $SinRetornarUltimoAndamento, $SinRetornarUnidadesProcedimentoAberto,$SinRetornarAndamentoConclusao);
    return new stdClassSEIProcesso($ret);
}


function getLinkSEIAcessoDireto($SEI){
    $ret = getDadosConsultarSEI($SEI);
    if(isAtributoValido($ret) && $ret !== false){
        $retorno = $ret->LinkAcesso;
    }
    return $retorno;
}

/**
 * @deprecated usar getSEIExibicaoPadraoEconti
 * @param string $SEI
 * @param string $descricaolink
 * @return string
 */
function getLinkSEI($SEI, $descricaolink="SEI"){
	try{
		if(isAtributoValido($SEI)){
			$objWS = getObjetoComunicacaoSEI();
			$ret = consultarProcessoSEI($objWS, $SEI);
			$href = $ret->LinkAcesso;
			$retorno = getLinkTextoSEI($descricaolink, $href);
		}
	}catch(Exception $ex){
		tratarExcecaoSEI($ex);
	}	
	return $retorno;	
}
	
function exemplo(){
	$numIdUnidade = '100000969'; //CORREG
	
	//Procedimento
	$Procedimento = array();
	$Procedimento['IdTipoProcedimento'] = '100000368'; //Vitaliciamento
	$Procedimento['Especificacao'] = 'especificacao teste processo';
	$arrAssuntos = array();
	$arrAssuntos[] = array('CodigoEstruturado'=>'00.01.01.01');
	$arrAssuntos[] = array('CodigoEstruturado'=>'00.01.08.02');
	$Procedimento['Assuntos'] = $arrAssuntos;
	$arrInteressados = array();
	$arrInteressados[] = array('Sigla'=>'dgx', 'Nome' => 'Alberto');
	$arrInteressados[] = array('Sigla'=>'utv', 'Nome' => 'Maria');
	$Procedimento['Interessados'] = $arrInteressados;
	$Procedimento['Observacao'] = 'observacao teste processo';
	$Procedimento['NivelAcesso'] = null;
	
	$ProcedimentosRelacionados = array('1210000004770');
	
	$UnidadesEnvio = array('110000015','100000983');
	//Documento Gerado
	$DocumentoGerado = array();
	$DocumentoGerado['Tipo'] = 'G';
	//se incluindo em um processo existente informar o id neste campo
	//se incluindo o documento no momento da geracao do processo passar null
	$DocumentoGerado['IdProcedimento'] = null;
	
	$DocumentoGerado['IdSerie'] = '3'; //Portaria
	$DocumentoGerado['Numero'] = null;
	$DocumentoGerado['Data'] = null;
	$DocumentoGerado['Descricao'] = 'descricao teste documento';
	$DocumentoGerado['Remetente'] = null;
	
	$arrInteressados = array();
	$arrInteressados[] = array('Sigla'=>'kiv', 'Nome' => 'Pedro');
	$DocumentoGerado['Interessados'] = $arrInteressados;
	$arrDestinatarios = array();
	$arrDestinatarios[] = array('Sigla'=>'udv', 'Nome' => 'João');
	$arrDestinatarios[] = array('Sigla'=>'prm', 'Nome' => 'Paulo');
	$DocumentoGerado['Destinatarios'] = $arrDestinatarios;
	$DocumentoGerado['Observacao'] = 'observacao teste documento';
	$DocumentoGerado['NomeArquivo'] = null;
	$DocumentoGerado['Conteudo'] = base64_encode('aaabbbccc');
	$DocumentoGerado['NivelAcesso'] = null;
	//Documento Recebido
	$DocumentoRecebido = array();
	$DocumentoRecebido['Tipo'] = 'R';	
	
	//se incluindo em um processo existente informar o id neste campo
	//se incluindo o documento no momento da geracao do processo passar null
	$DocumentoRecebido['IdProcedimento'] = null;
	$DocumentoRecebido['IdSerie'] = '301'; //Ofício
	$DocumentoRecebido['Numero'] = '1000';
	$DocumentoRecebido['Data'] = '10/09/2011';
	$DocumentoRecebido['Descricao'] = 'descricao teste documento';
	$DocumentoRecebido['Remetente'] = array('Sigla'=>'lmr','Nome'=>'Luiza');
	
	$arrInteressados = array();
	$arrInteressados[] = array('Sigla'=>'rub', 'Nome' => 'Roberto');
	$arrInteressados[] = array('Sigla'=>'nay', 'Nome' => 'Nadir');
	
	$DocumentoRecebido['Interessados'] = $arrInteressados;
	$DocumentoRecebido['Destinatarios'] = null;
	$DocumentoRecebido['Observacao'] = 'observacao teste documento';
	$DocumentoRecebido['NomeArquivo'] = 'oficio.txt';
	$DocumentoRecebido['Conteudo'] = base64_encode('conteudo do documento oficio.txt');
	//Para MTOM
	//$DocumentoRecebido['Conteudo'] = '';
	//$DocumentoRecebido['ConteudoMTOM'] = file_get_contents(dirname(__FILE__).'/OFIC832014CEF.pdf');
	$DocumentoRecebido['NivelAcesso'] = null;
	
	//1 - gera processo
	//$ret = $objWS->gerarProcedimento('Corregedoria', Vitaliciamento ', $numIdUnidade, $Procedimento, array(),$ProcedimentosRelacionados, $UnidadesEnvio);
	
	//2 - gera processo + documento gerado
	//$ret = $objWS->gerarProcedimento('Corregedoria', Vitaliciamento ', $numIdUnidade, $Procedimento, array($DocumentoGerado), array(),$UnidadesEnvio);
	
	//3 - gera processo + documento gerado + documento externo
	//$ret = $objWS->gerarProcedimento('Corregedoria',' Vitaliciamento ', $numIdUnidade, $Procedimento,	array($DocumentoGerado, $DocumentoRecebido));
	
	//4 - inclui documento gerado em processo existente
	//$DocumentoGerado['IdProcedimento'] deve estar com o id preenchido
	//$ret = $objWS->incluirDocumento('Corregedoria',' Vitaliciamento ', $numIdUnidade, $DocumentoGerado);
	//5 -inclui documento externo em processo existente
	//$DocumentoRecebido['IdProcedimento'] deve estar com o id preenchido
	//$ret = $objWS->incluirDocumento('Corregedoria',' Vitaliciamento ', $numIdUnidade, $DocumentoRecebido);
}

function isDocNaoAssinado($flag){
	return $flag == dominioTabelas::$IN_DOC_GERADO;
}

function isSEINaoEncontrado($ex){
	//$ex = new Exception();
	$strPadraoErro = "Processo [C-PROFISCO 008-24] não encontrado.";
	$strbusca = "Processo*não encontrado";
	$str2 = $ex->getMessage();
	return existeStr1NaStr2Mais($strbusca, $str2, false, false,"*");
	//existeStr1NaStr2Mais($str1, $str2, $casesensitive = false, $procurarTODASOcorrenciasST1ComSeparador=false, $camposeparador=null) {
}

/**
 * retorna array de ids unidades
 * @param string $ret
 * @return array
 */
function getIdUnidadesRetornoSEIConsulta($ret){
    /*UnidadeProcedimentoAberto
     Unidade
        IdUnidade
        Sigla
     UsuarioAtribuicao
        IdUsuario
     */
    $array = getUnidadesRetornoSEIConsulta($ret);
    if(!isColecaoVazia($array)){
        foreach ($array as $UnidadeProcedimentoAberto){
            $unidade = $UnidadeProcedimentoAberto->Unidade;
            $idunid = $unidade->IdUnidade;
            $retorno[] = $idunid;
        }
    }
    return $retorno;
}

/**
 * retorna array de UnidadeProcedimentoAberto
 * @param string $ret
 * @return array
 */
function getUnidadesRetornoSEIConsulta($ret){
	/*UnidadeProcedimentoAberto
		Unidade
			IdUnidade
			Sigla		
		UsuarioAtribuicao
			IdUsuario
			*/
	$retorno = $ret->UnidadesProcedimentoAberto;
	return $retorno;	
}

function getAssinaturasDocDados($arrayassinaturas){    
    $isSemAssinatura = count($arrayassinaturas) == 0 && $arrayassinaturas !== false;  
    if(!$isSemAssinatura){
        if($arrayassinaturas != null && $arrayassinaturas !== false){
            if(is_array($arrayassinaturas)){    
                //varDumpAdmin($arrayassinaturas);
                foreach ($arrayassinaturas as $arraytemp){
                    $assinaturas .= $arraytemp->Nome . " em (".$arraytemp->DataHora.")<br>";
                }
            }else{
                $assinaturas = $arrayassinaturas;
            }  
        }else{
            return "Erro ao consultar: verifique a disponibilidade do site.";
        }
    }
    
    if(!isAtributoValido($assinaturas)){
        $assinaturas = "Nenhum";
    }
    
    return $assinaturas;
}

function getAssinaturasDocString($numDoc){    
    if(isAtributoValido($numDoc)){
        $arrayassinaturas = getArrayDadosAssinaturasDoc($numDoc);
        //varDumpAdmin(arrayassinaturas);
        if(!isAtributoValido($arrayassinaturas) || $arrayassinaturas === false){
            return "Erro ao consultar: verifique a disponibilidade do site.";
        }
        if($arrayassinaturas instanceof string){
            return $arrayassinaturas;
        }
        $assinaturas = getAssinaturasDocDados($arrayassinaturas);
    }
    
    if(!isAtributoValido($assinaturas)){
        $assinaturas = "Nenhum";
    }
    return $assinaturas;    
}

/**
 * [Nome]
 * [DataHora]
 * [Sigla] equivale ao email 
 * @param string $numDoc
 * @return boolean|array
 */
function getArrayDadosAssinaturasDoc($numDoc){
    $arrayassinaturas = false;    
    $ret = getDadosSEIAssinaturasDoc($numDoc);
    if($ret != null){
        $arrayassinaturas = $ret->Assinaturas;
    }
    return $arrayassinaturas;
}

/** 
 * @param string $numDoc
 * @return string|boolean
 */
function getDadosSEIAssinaturasDoc($numDoc){
    if(isAtributoValido($numDoc)){
        try{
            $ret = getDadosDocumentoSEI($numDoc);
        }catch(Exception $ex){
            return $ex->getMessage();
        }
    }
    return $ret;
}


/**
 * Ordena um array de objetos por sua propriedade 'DataHora' em ordem decrescente.
 * A propriedade 'DataHora' deve estar no formato 'DD/MM/AAAA HH:MM:SS'.
 *
 * @param array $data O array de objetos a ser ordenado. Cada objeto deve ter uma propriedade 'DataHora'.
 * @return array O array de objetos ordenado.
 */
function ordenarPorDataHoraDecrescente(array $data): array
{
    // Usamos usort para um algoritmo de ordenação personalizado
    usort($data, function($a, $b) {
        // Converte as strings de data/hora para objetos DateTime para comparação confiável
        // O formato esperado é 'd/m/Y H:i:s'
        $dateA = DateTime::createFromFormat('d/m/Y H:i:s', $a->DataHora);
        $dateB = DateTime::createFromFormat('d/m/Y H:i:s', $b->DataHora);
        
        // Verifica se a conversão foi bem-sucedida. Se não, trata como erro ou mantém a ordem original
        // Neste caso, se a data for inválida, considera-a menor para que vá para o final
        if ($dateA === false && $dateB === false) {
            return 0; // Ambas inválidas, mantém a ordem relativa
        }
        if ($dateA === false) {
            return 1; // A é inválida, B é válida, então A vai depois de B
        }
        if ($dateB === false) {
            return -1; // B é inválida, A é válida, então B vai depois de A
        }
        
        // Para ordem decrescente, comparamos $dateB com $dateA.
        // Se $dateB é mais recente que $dateA, $b deve vir antes de $a (retorna > 0).
        // A maneira mais limpa de fazer isso é usar o "spaceship operator" (<=>)
        // Comparando $dateB <=> $dateA para ordem decrescente.
        return $dateB <=> $dateA;
    });
        
        return $data;
}

function isAtributoSEIValido($param){
    return isAtributoValido($param) && $param !== false;
}

/**
 * Encontra o stclassunidade que corresponde ao IdUnidade fornecido.
 * se um ID enviado, um objetostdclass eh retornado
 * se um array de id enviado, um array de stdclass eh retornado
 *
 * @param array  $arrayDeItens O array contendo os objetos stdClass aninhados.
 * @param string $idUnidadeProcurado O IdUnidade a ser procurado dentro dos objetos 'Unidade'.
 * @return stdClassSEIUnidadeProcedimentoAberto[]
 * Retorna colecao do objeto completo (stdClass) que contém o IdUnidade correspondente,
 * ou null se nenhum for encontrado.
 */
function getRegistroPorIdUnidade(array $arrayDeItens, string|array $idUnidadeProcurado): ?array{
    $retorno = null;
    if(!is_array($idUnidadeProcurado)){
        $idUnidadeProcurado = array($idUnidadeProcurado);
    }

    foreach ($arrayDeItens as $item) {
        $unidadeProcedimentoAberto = new stdClassSEIUnidadeProcedimentoAberto($item);
        // Verifica se 'Unidade' existe e é um objeto
        if (isset($unidadeProcedimentoAberto->Unidade) && is_object($unidadeProcedimentoAberto->Unidade)) {
            $stdclassUnidade = new stdClassSEIUnidade($unidadeProcedimentoAberto->Unidade);
            // Verifica se 'IdUnidade' existe dentro do objeto 'Unidade'
            if (isset($stdclassUnidade->IdUnidade)) {
                // Compara o IdUnidade do item com o IdUnidade procurado
                // Usamos === para comparação rigorosa (tipo e valor)
                foreach ($idUnidadeProcurado as $idunidade) {
                    if ($stdclassUnidade->IdUnidade === $idunidade) {
                        $retorno[] = $unidadeProcedimentoAberto;
                    }
                }
            }
        }
    }
    
    return $retorno; // Retorna null se nenhum item correspondente for encontrado após a iteração
}

/**
 * recuperar o $ret = getDadosConsultarSEI($SEI);
 * @param SoapClient $ret
 * @return array
 */
function getArrayIdUnidadeUsuarioRetornoSEIConsulta($ret){
    /*UnidadeProcedimentoAberto
     Unidade
        IdUnidade
        Sigla
     UsuarioAtribuicao
        IdUsuario
     */
    $array = getUnidadesRetornoSEIConsulta($ret);
    if(!isColecaoVazia($array)){
        foreach ($array as $UnidadeProcedimentoAberto){
            $unidade = $UnidadeProcedimentoAberto->Unidade;
            $usuAtrib = $UnidadeProcedimentoAberto->UsuarioAtribuicao;
            $idusu = $usuAtrib->IdUsuario;
            $idunid = $unidade->IdUnidade;
            $retorno[$idunid] = $idusu;
        }
    }
    return $retorno;
}

/**
 * 
 * @param string $SEI
 * @param string $andamento
 * @param array $parray
 * @return stdClass
 */
function lancarAndamentoSEI($SEI, $andamento, $parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];        
    }
    if (!isAtributoValido($andamento)) {
        throw new excecaoGenerica("Texto do andamento obrigatório!");
    }
            
    try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }        
        
        if(!isAtributoValido($idUnidade)){
            throw new excecaoErroSEI("Id. Unidade obrigatório para inclusão de andamento!");
            //$idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
        }        
        
        $array = array($idUnidade);
        $array[] = $SEI;
        $idTarefa = 65; //tarefa que indica atualizar andamento ver MANUAL SEI
        $array[] = $idTarefa;
        $array[] = null;
        
        $atributoandamento = new stdClass();
        $atributoandamento->Nome = "DESCRICAO";
        $atributoandamento->Valor = $andamento;
        $atributoandamento->IdOrigem = "";
        $arrayandamento[] = $atributoandamento;               
        
        $array[] = $arrayandamento;
        
        $ret = executarComandoManual($objWS, "lancarAndamento", $array);
        
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }
    
    return $ret;
}

/**
 * 
 * @param string $SEI
 * @param array $parray
 * @return stdClass|array
 */
function listarAndamentos($SEI, $parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
    }
    
    try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }
        
        if(!isAtributoValido($idUnidade)){
            throw new excecaoErroSEI("Id. Unidade obrigatório para inclusão de andamento!");
            //$idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
        }
        
        $array = array($idUnidade);
        $array[] = $SEI;
        $array[] = "N";
        //$array[] = array(655544432);
        $array[] = null;
        $array[] = array(dominioTabelas::$ID_TAREFA_LANCAR_ANDAMENTO);
        //$idTarefa = 65; //tarefa que indica atualizar andamento ver MANUAL SEI
        //$array[] = $idTarefa;
        
        $ret = executarComandoManual($objWS, "listarAndamentos", $array);
        
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }
    
    return $ret;
}
    
/**
 * 
 * @param array $parray
 * @return string
 */
function atribuirProcessoUsuarioSEI($parray){
    $objWS = $parray[0];
    $idusuSEI=$parray[1];
    $SEI = $parray[2];
    $idUnidade = $parray[3];
    $andamento = $parray[4];
    $loginusu =$parray[5];
    $retDadosSEIExistente = $parray[6];
    
    if(!isAtributoValido($idusuSEI) && !isAtributoValido($loginusu)){
        throw new excecaoGenerica("Obrigatória indicação do usuário SEI ou usuário do sistema para atribuição de responsabilidade ao processo.");
    }
    
    if(!isAtributoValido($SEI) && $retDadosSEIExistente == null){
        throw new excecaoGenerica("Obrigatória indicação do SEI ou dos dados anteriormente consultados para atribuição do usuário '$idusuSEI' ao processo.");
    }
    
    if(!isAtributoValido($idUnidade)){
        throw new excecaoGenerica("Obrigatória indicação da Unidade para atribuição do usuário '$idusuSEI' ao processo.");
    }
    
    try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }
                        
        $array = array($idUnidade);
        $array[] = $SEI;
        $array[] = $idusuSEI;
        
        $ret = executarComandoManual($objWS, "atribuirProcesso", $array);
        
        if($ret !== false){
            //apos atribuir o processo na unidade, execuca o lancamento na mesma unidade
            $parraylanc = array($objWS, $idUnidade);
            //acrescenta o andamento indicando a atribuicao
            lancarAndamentoSEI($SEI, $andamento, $parraylanc); 
        }        
        
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }
    
    return $ret;
}

/**
 *
 * @param string $SEI
 * @param string|array $unidadedestino
 * @param string $andamento
 * @param array $parray
 * @return stdClass
 */
function enviarProcessoSEI($SEI, $unidadedestino, $andamento=null, $parray=null){
/**
SiglaSistema Valor informado no cadastro do sistema realizado no SEI
IdentificacaoServico Valor informado no cadastro do serviço realizado no SEI
----------- OS DOIS ACIMA JA SAO PASSADOS PELO BIBLIOTECA
IdUnidade Valor informado no cadastro do serviço realizado no SEI
ProtocoloProcedimento Número do processo visível para o usuário, ex: 12.1.000000077-4
UnidadesDestino Conjunto de unidades destinatárias (ver estrutura Unidade)
SinManterAbertoUnidade S/N - sinalizador indica se o processo deve ser mantido aberto na unidade de origem (valor padrão N)
SinRemoverAnotacao S/N - sinalizador indicando se deve ser removida anotação do processo (valor padrão N)
SinEnviarEmailNotificacao S/N - sinalizador indicando se deve ser enviado email de aviso para as unidades destinatárias (valor padrão N)
DataRetornoProgramado Data para definição de Retorno Programado (passar nulo se não for desejado)
DiasRetornoProgramado Número de dias para o Retorno Programado (valor padrão nulo)
SinDiasUteisRetornoProgramado S/N - sinalizador indica se o valor passado no parâmetro DiasRetornoProgramado corresponde a dias úteis ou não (valor padrão N) 
SinReabrir S/N - sinalizador indicando se o processo deve ser reaberto automaticamente caso esteja concluído na unidade. 
    Para realizar a reabertura o serviço deverá ter também a operação "Reabrir Processo" liberada no SEI.
     */
    $indicadorManterAberto = "N";
    //$indicadorEnviarEmailDestino = "S";
    
    if($parray != null){
        $objWS = $parray[0];                
        $idUnidade = $parray[1];        
        $indicadorManterAberto = getAtributoBooleanoComoString($parray[2]);
    }
    //TRATA-SE DA UNIDADE RESPONSAVEL PELA OPERACAO
    if(!isAtributoValido($idUnidade)){
        $idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    }       
    
    //try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }
        if(!is_array($unidadedestino)){
            $unidadedestino = array($unidadedestino);
        }
        
        foreach ($unidadedestino as $item) {
            if(is_numeric($item)){
                $unidadesValidas[] = $item;
            }
        }
        
        if(isColecaoVazia($unidadesValidas)){
            throw new excecaoAtributoObrigatorio("A indicação das unidades destino é obrigatória para envio do SEI.");
        }
        
        //lancar andameneto tem q vir antes de enviar o processo        
        $temandamento = isAtributoValido($andamento);
        if($temandamento){
              try {
                  $retlancamento = lancarAndamentoSEI($SEI, $andamento, $parray);
              } catch (Exception $errolancamento) {
                tratarExcecaoComMensagem($errolancamento, "Erro ao incluir andamento.");
              }
        }        
                        
        //ordem de acordo com o manual SEI
        $array = array($idUnidade);
        $array[] = $SEI;
        $array[] = $unidadesValidas;
        $array[] = $indicadorManterAberto;
        $array[] = null;
        $array[] = $indicadorEnviarEmailDestino;
        
        try {
            $ret = executarComandoManual($objWS, "enviarProcesso", $array);                                
        } catch (Exception $erroenvio) {   
            tratarExcecaoComMensagem($erroenvio, "Erro ao enviar processo à(s) unidade(s) destino.");
        }        
        
        $sucesso = $ret !== false;
        $retorno = $sucesso && $retlancamento !== false;
    
    return $retorno;
}

function listarUnidadesSEI($parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $retDadosSEIExistente = $parray[6];        
    }    
    
    try{
        if($objWS == null){
            $objWS = getObjetoComunicacaoSEI();
        }        
       
        //ao passar qq numero, a API retorna as unidades pelas quais voce ja tramitou
        $array[] = 1;
        //$array[] = dominioTabelas::$TP_PROCEDIMENTO_GESTAO_CONTRATOS_OUTROS;
        
        $ret = executarComandoManual($objWS, "listarUnidades", $array);
        
    }catch(Exception $ex){
        tratarExcecaoSEI($ex);
    }
    
    return $ret;
}

function isResponseAPISEIValido($ret){
    return $ret !== false;    
}

function retornaObjetoSEIValido($objeto){
    $retorno = null;
    if(dominioTabelas::isServicoSEIDisponivel()){
        $retorno = $objeto;
    }
    
    return $retorno;
}

function incluirDocumentoBlocoSEI($numDocSEI, $idbloco, $parray=null){    
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
        $anotacao = $parray[2];
    }
    //TRATA-SE DA UNIDADE RESPONSAVEL PELO BLOCO
    if(!isAtributoValido($idUnidade)){
        $idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    }
        
    if(!isAtributoValido($idbloco)){
        throw new excecaoAtributoObrigatorio("Informe o bloco para inclusão do documento SEI.");
    }    
    
    if(!isAtributoValido($numDocSEI)){
        throw new excecaoAtributoObrigatorio("Informe o número do documento para inclusão em bloco.");
    }
    
    //try{
    if($objWS == null){
        $objWS = getObjetoComunicacaoSEI();
    }
    /*if(!is_array($bloco)){
        $bloco = array($bloco);
    }
    
    foreach ($bloco as $item) {
        if(is_numeric($item)){
            $unidadesValidas[] = $item;
        }
    }
    
    if(isColecaoVazia($unidadesValidas)){
        throw new excecaoAtributoObrigatorio("A indicação dos blocos é obrigatória para inclusão do documento.");
    }*/
    
    //ordem de acordo com o manual SEI
    $array = array($idUnidade);
    $array[] = $idbloco;
    $array[] = $numDocSEI;
    $array[] = $anotacao;    
    
        $cancelou = cancelarDisponibilizacaoBlocoSEI($idbloco) !== false;
        if(!$cancelou){
            throw new excecaoGenerica("Cancelamento do bloco '$idbloco' não realizado!");
        }
        
        try {
            $incluiu = executarComandoManual($objWS, "incluirDocumentoBloco", $array) !== false;
        } catch (Exception $e) {
            //listar apenas as situacoes/excecoes permitidas
            //qq erro diferente de sucesso ou nao previsto, tem q levantar a excecao
            if(!existeStr1NaStr2PHP("já consta no bloco", $e->getMessage())){
                $exnova = new excecaoErroSEI(excecaoGenerica::getMensagemIsolada($e));
                throw $exnova;
            }       
            $incluiu = true;
        }        
        if(!$incluiu){
            throw new excecaoGenerica("Inclusão do doc. '$numDocSEI' no bloco '$idbloco' não realizada!");
        }
        
        $disponibilizou = disponibilizarBlocoSEI($idbloco) !== false;
        if(!$disponibilizou){
            throw new excecaoGenerica("Disponibilização do bloco '$idbloco' não realizada!");
        }    
    
    $retorno = $disponibilizou;        
    return $retorno;
}

function cancelarDisponibilizacaoBlocoSEI($idbloco, $parray=null){    
    return disponibilizacaoBlocoSEI($idbloco, true, $parray);
}
function disponibilizarBlocoSEI($idbloco, $parray=null){    
    try{
        $retorno = disponibilizacaoBlocoSEI($idbloco, false, $parray);
    } catch (Exception $erroenvio) {
        if(existeStr1NaStr2PHP("não possui documentos", $erroenvio->getMessage())){
            $retorno = true;
        }else{
            throw $erroenvio;
        }
    }    
    return $retorno;
}

/**
 * disponibiliza ou cancela disponibilizacao do bloco
 * @param int $idbloco
 * @param boolean $isCancelamento
 * @param array $parray
 * @return boolean
 */
function disponibilizacaoBlocoSEI($idbloco, $isCancelamento, $parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
        $anotacao = $parray[2];
    }
    //TRATA-SE DA UNIDADE RESPONSAVEL PELO BLOCO
    if(!isAtributoValido($idUnidade)){
        $idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    }
    
    if(!isAtributoValido($idbloco)){
        throw new excecaoAtributoObrigatorio("Informe o bloco para cancelar sua disponibilização.");
    }
    
    //try{
    if($objWS == null){
        $objWS = getObjetoComunicacaoSEI();
    }
    
    $operacao = "disponibilizarBloco";
    if($isCancelamento){
        $operacao = "cancelarDisponibilizacaoBloco";
    }
    
    //ordem de acordo com o manual SEI
    $array = array($idUnidade);
    $array[] = $idbloco;
    $msgerro = "Erro ao executar '$operacao' para o bloco '$idbloco'.";    
    try {
        $ret = executarComandoManual($objWS, $operacao, $array);
        //
    } catch (Exception $erroenvio) {
        if($isCancelamento){
            //colocar nos if´s todos os erros que podem ocorrer quando tenta cancelar bloco
            if(!existeStr1NaStr2PHP("não está disponibilizado", $erroenvio->getMessage())){
                $exnova = new excecaoErroSEI(excecaoGenerica::getMensagemIsolada($erroenvio));
                $exnova->acrescentarMsgExcecao($msgerro);
                throw $exnova;                
            }else{
                return true;
            }
        }else{
            //eh disponibilizacao
            //colocar nos if´s todos os erros que podem ocorrer quando tenta disponibilizar bloco
            if(!existeStr1NaStr2PHP("já foi disponibilizado", $erroenvio->getMessage())){
                $exnova = new excecaoErroSEI(excecaoGenerica::getMensagemIsolada($erroenvio));
                $exnova->acrescentarMsgExcecao($msgerro);
                throw $exnova;
            }else{
                return true;
            }            
        }
    } 
    
    $retorno = $ret !== false;
    
    return $retorno;
}

/**
 * 
 * @param string $idbloco
 * @param array $parray
 * @return stdClass RetornoConsultaBloco
 */
function consultarBlocoSEI($idbloco, $parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
        $inRetornarProtocolos = $parray[2];
    }
    //TRATA-SE DA UNIDADE RESPONSAVEL PELO BLOCO
    if(!isAtributoValido($idUnidade)){
        $idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    }
    
    /*if(!isAtributoValido($idbloco)){
        throw new excecaoAtributoObrigatorio("Informe o bloco para cancelar sua disponibilização.");
    }*/
    
    //try{
    if($objWS == null){
        $objWS = getObjetoComunicacaoSEI();
    }
    
    $operacao = "consultarBloco";
    
    //ordem de acordo com o manual SEI
    $array = array($idUnidade);
    $array[] = $idbloco;
    if(isAtributoValido($inRetornarProtocolos) && in_array($inRetornarProtocolos, array_keys(dominioSimNao::getColecao()))){
        $array[] = $inRetornarProtocolos;
    }
    try {        
        $retorno = executarComandoManual($objWS, $operacao, $array);
        //
    } catch (Exception $erroenvio) {
        tratarExcecaoComMensagem($erroenvio, "Erro ao executar '$operacao' para o bloco '$idbloco'.");
    }       
    
    return $retorno;
}

function getColecaoSiglaSEIFormatada($colecaoemail){
    $separador = ";";
    $stringmanipular = implode($separador , $colecaoemail);
    $stringmanipular = str_replace("@sefaz.pe.gov.br", "", $stringmanipular);
    
    $colecaoemail = explode($separador , $stringmanipular);    
    return $colecaoemail;
}

/**
 * 
 * @param string|array $sigla
 * @param array $colecaoAutoridade
 * @return boolean
 */
function isAssinaturaAutoridade($sigla, $colecaoAutoridade=null){
    if($colecaoAutoridade == null){
        $colecaoAutoridade = email_sefaz::getListaEmailAuoridadeAssinante();        
    }        
    $colecaoAutoridade = getColecaoSiglaSEIFormatada($colecaoAutoridade);
    $colecaoAutoridade[] = "carloseduardo.pereira";
    //varDumpAdmin($colecaoAutoridade);
    
    $msg = "A sigla da assinatura é obrigatória para validação de autoridade assinante.";
    if(!is_array($sigla)){
        $sigla = array($sigla);
    }    
    
    if(isColecaoVazia($sigla)){
        throw new excecaoAtributoObrigatorio($msg);
    }        
        
    $retorno = false;
    foreach ($sigla as $item){
        if($item instanceof stdClass){
            $item = $item->Sigla;
        }        
        //varDumpAdmin($item);        
        $isautoridade = !isColecaoVazia($colecaoAutoridade) && existeStringDoArrayNaStringParaEncontrar($item, $colecaoAutoridade);
        if($isautoridade){
            //se tiver assinatura da autoridade, pode parar
            //varDumpAdmin("tem autoridade assinante '$item'");
            $retorno = true;
            break;
        }
    }
            
    return $retorno;
}
/**
 * manipula ProtocoloBloco
 * @param string $idbloco
 * @param array $parray
 */
function limparBlocoDocumento($idbloco, $removerApenasComAutoridadeAssinante = true, $parray=null){
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
    }
    
    $inRetornarProtocolos = "S";    
    if($objWS == null){
        $objWS = getObjetoComunicacaoSEI();
        $parray[0]= $objWS;
    }        
    $parray[2]= $inRetornarProtocolos;
    
    $retornoConsultaBloco = consultarBlocoSEI($idbloco, $parray);    
    $protocolos = $retornoConsultaBloco->Protocolos;    

    $colecaoAutoridade = email_sefaz::getListaEmailAuoridadeAssinante();
    
    cancelarDisponibilizacaoBlocoSEI($idbloco, $parray);
    
    foreach ($protocolos as $stdClass){
        //Identificacao tp se eh doc ou processo
        //ProtocoloFormatado id doc
        //Assinaturas        
        $id = $stdClass->ProtocoloFormatado;
        $colecaoAssinaturas = $stdClass->Assinaturas;
        
        $removertudo = !$removerApenasComAutoridadeAssinante;
        if(!$removertudo){
            $temassinatura = !isColecaoVazia($colecaoAssinaturas);
            $isautoridade = $temassinatura && isAssinaturaAutoridade($colecaoAssinaturas, $colecaoAutoridade);            
        }        
        
        $naoRemoverDoc = !$removertudo && !$isautoridade;
        
        if(!$naoRemoverDoc){
            retirarDocumentoBloco($idbloco, $id, false, $parray);
        }        
    }
    
    disponibilizarBlocoSEI($idbloco, $parray);
    
}

/**
 * usar retirarDocumentoBlocoAtual
 * @param string $idbloco
 * @param string $iddoc
 * @param boolean $manterBloco
 * @param array $parray
 * @return boolean
 */
function retirarDocumentoBloco($idbloco, $iddoc, $manterBloco=true, $parray=null){
    return retirarDocumentoBlocoAtual($iddoc, $idbloco, $manterBloco, $parray);
}

function retirarDocumentoBlocoSTDClass($iddoc, $objWS=null, $idUnidade=null, $manterBloco=true){
    $stdClassSEIConsultaDocumento = new stdClassSEIConsultaDocumento(null);
    $stdClassSEIConsultaDocumento->objWS = $objWS;
    
    if(!isAtributoValido($idUnidade)){
        $idUnidade = getIdUnidadeSEIUsuario();
    }    
    
    $stdClassSEIConsultaDocumento->IdUnidade = $idUnidade;
    $stdClassSEIConsultaDocumento->ProtocoloDocumento = $iddoc;
    $stdClassSEIConsultaDocumento->SinRetornarBlocos = "S";
    
    try{
        $std = consultarDocumentoSEIStd($stdClassSEIConsultaDocumento);
                
        $dsdoc = $iddoc = $stdClassSEIConsultaDocumento->ProtocoloDocumento; 
        if(isAtributoSEIValido($std->NomeArvore)){
            $dsdoc = $iddoc . "-". $std->NomeArvore;
        }
        if($std->Blocos == null){
            $log .= "O doc. '$dsdoc' não possui blocos a remover.";
            $conector = "<br>";
        }else{
            $log .= sizeof($std->Blocos) . " bloco(s) encontrado(s):";
            $conector = "<br>";
            $arrayparam = array($stdClassSEIConsultaDocumento->objWS, $stdClassSEIConsultaDocumento->IdUnidade);
            foreach ($std->Blocos as $stdBloco){
                $idbloco = $stdBloco->IdBloco;
                retirarDocumentoBlocoAtual($iddoc, $idbloco, $manterBloco, $arrayparam);
                $log .= $conector . "Doc. '$dsdoc' removido com sucesso do bloco '$idbloco'.";
                $conector = "<br>";
            }            
        } 
        
        $log = getMsgHTMLSucesso($log);
    }catch(Exception $e){
        $log .= $conector . getMsgHTMLErro("Erro ao remover doc. '$iddoc'<br>". $e->getMessage());
    }
    
    return $log;
}

function retirarDocumentoBlocoAtual($iddoc, $idbloco, $manterBloco=true, $parray=null){
    if($idbloco instanceof stdClassSEIRetornoBloco){
        $idbloco = $idbloco->IdBloco;
    }
    if($parray != null){
        $objWS = $parray[0];
        $idUnidade = $parray[1];
    }
    //TRATA-SE DA UNIDADE RESPONSAVEL PELO BLOCO
    if(!isAtributoValido($idUnidade)){
        $idUnidade = dominioTabelas::getIDUnidadeSEI(dominioTabelas::$CD_UNID_GEAC);
    }
    
    if($objWS == null){
        $objWS = getObjetoComunicacaoSEI();
        $parray[0] = $objWS;
        $parray[1] = $idUnidade;
    }
    
    $operacao = "retirarDocumentoBloco";
    
    if(!isAtributoSEIValido($idbloco)){
        throw new excecaoErroSEI("Indicação do bloco obrigatória para remoção de documento!");
    }
    //ordem de acordo com o manual SEI
    $array = array($idUnidade);
    $array[] = $idbloco;
    $array[] = $iddoc;
    try {
        $passo1 = true;
        if($manterBloco){
            $passo1 = cancelarDisponibilizacaoBlocoSEI($idbloco, $parray);
        }
        
        try{
            $passo2 = executarComandoManual($objWS, $operacao, $array);
        } catch (Exception $erroenvio) {
            if(existeStr1NaStr2PHP("não consta no bloco", $erroenvio->getMessage())){
                $passo2 = true;
            }else{
                throw $erroenvio;
            }
        }
        $passo3 = true;
        if($manterBloco){
            $passo3 = disponibilizarBlocoSEI($idbloco, $parray);
        }
        
    } catch (Exception $erroenvio) {
        tratarExcecaoComMensagem($erroenvio, "Erro ao executar '$operacao' para o bloco '$idbloco' e doc. '$iddoc'.");
    }
    
    $retorno = $passo1 && $passo2 && $passo3;
    return $retorno;
}

function getDespachoSEI($texto, $loginusu){
    return "$texto". "\nProcesso remetido pelo usuário '$loginusu'.";
}

/**
 * 
 * @param stdClassSEIUnidadeProcedimentoAberto[] $colecaoStdUnidadeAberta
 */
function getColecaoIdUnidades($colecaoStdUnidadeAberta){
    foreach ($colecaoStdUnidadeAberta as $unidadeaberta){
        $retorno[] = $unidadeaberta->Unidade->IdUnidade;
    }
    return $retorno;
}



