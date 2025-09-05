<?php
include_once(caminho_util."dominio.class.php");

  Class dominioFilaUsuarioDistribuicao extends dominio{
  	
  	static $DATA_BASE_DISTRIBUICAO = "23/02/2024";
  	static $ID_REQ_CRITERIO_FILA = "ID_REQ_CRITERIO_FILA";
  	  	 
  	static $CD_MATER = "CM";
  	static $CD_TAC = "TAC";
  	static $CD_MINUTA = "MI";
  	static $CD_TA = "TA";  	
  	static $CD_REAJUSTE = "RE";
  	static $CD_AP = "AP";
  	static $CD_PRIORIDADE = "PP";
  	static $CD_COMUM = "CC";
  	
  	static $CD_PAAP = "PAAP";
  	static $CD_CONSULTA = "CON";
  	static $CD_PROC_lIC = "PL";
  	static $CD_COMPRADIRETA = "CD";
// ...............................................................
// Construtor
	function __construct () {        
		$this->colecao = self::getColecao();
	}	
// ...............................................................
// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){		
		$array2 = static::getColecaoGEAC();
		$array3 = static::getColecaoJuridico();
		
		$retorno = array_merge_keys($array2, $array3);
		$retorno[static::$CD_COMUM] = "Comum";
		return $retorno;		
	}
	
	static function getColecaoGEAC(){
		return array(
				static::$CD_PRIORIDADE => "PRIORIDADE",
				static::$CD_MATER => "Mater",
				static::$CD_TAC => "TAC",
				static::$CD_MINUTA => "Minuta.PL",
				static::$CD_TA => "Aditivo",
				static::$CD_REAJUSTE => "Reajuste",
				static::$CD_AP => "Apostilamento",
		);
	}
	
	static function getColecaoJuridico(){
		return array(
				static::$CD_PAAP => dominioTipoDemanda::$DS_TIPO_DEMANDA_PROCADM,
				static::$CD_CONSULTA => dominioTipoDemanda::$DS_TIPO_DEMANDA_SUBSIDIOS,
				static::$CD_PROC_lIC => dominioTipoDemanda::$DS_TIPO_DEMANDA_EDITAL,
				static::$CD_COMPRADIRETA => "Compra.Direta",
		);
	}
	
	static function getCdFilaDistribuicaoGeral($vodemanda, $idChaveResp){
		if($vodemanda == null){
			$vodemanda = new voDemanda();
		}		
		$isrespATJ = voDemanda::$nmAtrCdPessoaRespATJA == $idChaveResp;
		
		if($isrespATJ){
			//varDumpAdmin(1);
			$criterio = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicaoATJ($vodemanda);
		}else{
			//varDumpAdmin(2);
			$criterio = dominioFilaUsuarioDistribuicao::getCdFilaDistribuicao($vodemanda);
		}	
		
		if(!isAtributoValido($criterio)){
			$criterio = static::$CD_COMUM;
		}
		
		return $criterio;
	}
	
	/**
	 * 
	 * @param voDemanda $vodemanda
	 * @return string
	 */
	static function getCdFilaDistribuicao($vodemanda){
		//$vodemanda = new voDemanda();		
		$vocontrato = $vodemanda->getContrato();		
		$tpdemanda = $vodemanda->tipo; 
		$tpdemandacontrato = $vodemanda->tpDemandaContrato;
		$tpdemandacontrato = formatarTpDemandaContrato($tpdemandacontrato);
		
		$isprorrog = isAtributoValido($tpdemandacontrato) && existeItemNoArrayOuString(dominioCaracteristicasContrato::$CD_TIPO_PRORROGACAO, $tpdemandacontrato);		
		
		if($vodemanda->prioridade == dominioPrioridadeDemanda::$CD_PRIORI_ALTA){
			$retorno = static::$CD_PRIORIDADE;
		}else if($tpdemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC){
			$retorno = static::$CD_TAC;
		}else if($tpdemanda == dominioTipoDemanda::$CD_TIPO_DEMANDA_MINUTA){
			$retorno = static::$CD_MINUTA;
		}else {
		    $isDemandaReajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $tpdemandacontrato);
		    $isDemandaMater = existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpdemandacontrato);
		    $isTermoMater = isMaterContrato($vocontrato);
		    $isDemandaReajusteEMater = $isDemandaReajuste && $isDemandaMater;
		    
		    if($isDemandaReajusteEMater){
		        $retorno = static::$CD_MATER;
		    }else if($isDemandaReajuste){
				$retorno = static::$CD_REAJUSTE;
			}else if($isprorrog || in_array($vocontrato->cdEspecie,dominioEspeciesContrato::getColecaoTermosAditivosDistribuicao())){
					$retorno = static::$CD_TA;
			}else if($isTermoMater && $isDemandaMater){
					$retorno = static::$CD_MATER;				
			}else if($vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO){
					$retorno = static::$CD_AP;
			}			
		}

		//varDumpAdmin($tpdemandacontrato);
		return $retorno;
	}
	
	static function getCdFilaDistribuicaoATJ($vodemanda){
		//$vodemanda = new voDemanda();
		$vocontrato = $vodemanda->getContrato();
		$tpdemandacontrato = $vodemanda->tpDemandaContrato;
		$tpdemandacontrato = formatarTpDemandaContrato($tpdemandacontrato);		
						
		if($vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_PROCADM){
			$retorno = static::$CD_PAAP;
		}else if($vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC){
			$retorno = static::$CD_TAC;
		}else if($vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_SUBSIDIOS){
				$retorno = static::$CD_CONSULTA;
		}else if($vodemanda->tipo == dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL){
					$retorno = static::$CD_PROC_lIC;		
		}else {	
		    $isDemandaReajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $tpdemandacontrato);
		    $isDemandaMater = existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpdemandacontrato);
		    $isTermoMater = isMaterContrato($vocontrato);
		    $isDemandaReajusteEMater = $isDemandaReajuste && $isDemandaMater;
		    
		    if($isDemandaReajusteEMater){
		        $retorno = static::$CD_MATER;		        
		    }else if(existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $tpdemandacontrato)){
				$retorno = static::$CD_REAJUSTE;
			}else if(in_array($vocontrato->cdEspecie,dominioEspeciesContrato::getColecaoTermosAditivosDistribuicao())){
				$retorno = static::$CD_TA;
			}else if($vocontrato->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER
			        && existePeloMenosUmItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $tpdemandacontrato)){
						$retorno = static::$CD_MATER;
			}			
		}	
		//varDumpAdmin($retorno);
		return $retorno;
	}
	
	static function getSQLTabelaDemanda($vodemanda){
		$nmtabelaDemanda = voDemanda::getNmTabela();
		$idFila = static::getCdFilaDistribuicao($vodemanda);
		$vocontrato = $vodemanda->getContrato();
	
		if(isAtributoValido($idFila)){
			if($idFila == static::$CD_PRIORIDADE){
				$retorno = voDemanda::$nmAtrPrioridade . "=" . dominioPrioridadeDemanda::$CD_PRIORI_ALTA;
			}else if($idFila == static::$CD_TAC){
				$retorno =  voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC;
			}else if($idFila == static::$CD_MINUTA){
				$retorno =  voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_MINUTA;
			}else if($idFila == static::$CD_REAJUSTE){
				$retorno =  getSQLBuscarStringCampoSeparador(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), voDemanda::$nmAtrTpDemandaContrato);
			}else if($idFila == static::$CD_MATER){
				$retorno =  getSQLBuscarStringCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, voDemanda::$nmAtrTpDemandaContrato);
				$retorno .= " AND " . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);
			}else if($idFila == static::$CD_TA || $idFila == static::$CD_AP){
				$retorno =  voDemandaContrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($vocontrato->cdEspecie);
			}
		}
	
		return $retorno;
	}
	
	static function getSQLTabelaDemandaATJ($vodemanda){
		$nmtabelaDemanda = voDemanda::getNmTabela();
		$idFila = static::getCdFilaDistribuicaoATJ($vodemanda);
		$vocontrato = $vodemanda->getContrato();
		
		if(isAtributoValido($idFila)){
			if($idFila == static::$CD_PAAP){
				$retorno = voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_PROCADM;
			}else if($idFila == static::$CD_TAC){
				$retorno =  voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_TAC;
			}else if($idFila == static::$CD_CONSULTA){
				$retorno =  voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_SUBSIDIOS;
			}else if($idFila == static::$CD_PROC_lIC){
					$retorno =  voDemanda::$nmAtrTipo . "=" . dominioTipoDemanda::$CD_TIPO_DEMANDA_EDITAL;				
			}else if($idFila == static::$CD_REAJUSTE){
					$retorno =  getSQLBuscarStringCampoSeparador(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), voDemanda::$nmAtrTpDemandaContrato);							
			}else if($idFila == static::$CD_MATER){
				$retorno =  getSQLBuscarStringCampoSeparador(dominioTipoDemandaContrato::$CD_TIPO_MATER, voDemanda::$nmAtrTpDemandaContrato);
				$retorno .= " AND " . voDemandaContrato::$nmAtrCdEspecieContrato . "=" . getVarComoString(dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER);			
			}else if($idFila == static::$CD_TA || $idFila == static::$CD_AP){
					$retorno =  voDemandaContrato::$nmAtrCdEspecieContrato . "=" . getVarComoString($vocontrato->cdEspecie);
			}			
		}
		
		return $retorno;
	}
		
				
  }
?>