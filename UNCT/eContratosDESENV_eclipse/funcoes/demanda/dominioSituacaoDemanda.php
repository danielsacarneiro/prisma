<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioSituacaoDemanda extends dominio{	
	static $CD_SITUACAO_DEMANDA_ABERTA = 1;
	static $CD_SITUACAO_DEMANDA_FECHADA = 2;
	static $CD_SITUACAO_DEMANDA_EM_ANDAMENTO = 3;
	static $CD_SITUACAO_DEMANDA_SUSPENSA = 4;
	static $CD_SITUACAO_DEMANDA_ARQUIVADA = 5;
	static $CD_SITUACAO_DEMANDA_A_REVISAR = 6;
	static $CD_SITUACAO_DEMANDA_ASSINATURA = 7;
	static $CD_SITUACAO_EM_PUBLICACAO = 8;
	static $CD_SITUACAO_AGUARDANDO_EMPENHO = 9;
	static $CD_SITUACAO_AGUARDANDO_LICON = 10;
	static $CD_SITUACAO_PARA_FECHAMENTO = 11;
	static $CD_SITUACAO_AGR_GARANTIA = 12;
	
	static $CD_SITUACAO_DEMANDA_FECHADA_PENDENTE = 13;
	
	static $CD_SITUACAO_DEMANDA_A_FAZER = 99;
	
	
	static $DS_SITUACAO_DEMANDA_ABERTA = "Aberta";
	static $DS_SITUACAO_DEMANDA_FECHADA = "Fechada";
	static $DS_SITUACAO_DEMANDA_EM_ANDAMENTO = "Andamento";
	static $DS_SITUACAO_DEMANDA_SUSPENSA = "Suspensa";	
	static $DS_SITUACAO_DEMANDA_ARQUIVADA = "Arquivada";
	static $DS_SITUACAO_DEMANDA_A_REVISAR = "Revisão";
	static $DS_SITUACAO_DEMANDA_ASSINATURA = "Assinatura";
	static $DS_SITUACAO_EM_PUBLICACAO = "Publicação";
	static $DS_SITUACAO_AGUARDANDO_EMPENHO = "Sem.Orçamento";
	static $DS_SITUACAO_AGUARDANDO_LICON = "Sistemas Externos";
	static $DS_SITUACAO_PARA_FECHAMENTO = "A Fechar";
	static $DS_SITUACAO_AGR_GARANTIA = "Ag.Garantia";
	
	static $DS_SITUACAO_DEMANDA_A_FAZER = "A Fazer";
	static $DS_SITUACAO_DEMANDA_FECHADA_PENDENTE = "Fechada.Obs";	
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}

	static function getColecao(){
		/*return array(				
				self::$CD_SITUACAO_DEMANDA_ABERTA => self::$DS_SITUACAO_DEMANDA_ABERTA,
				self::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO => self::$DS_SITUACAO_DEMANDA_EM_ANDAMENTO,
				self::$CD_SITUACAO_DEMANDA_FECHADA => self::$DS_SITUACAO_DEMANDA_FECHADA,
				self::$CD_SITUACAO_DEMANDA_SUSPENSA => self::$DS_SITUACAO_DEMANDA_SUSPENSA,
				self::$CD_SITUACAO_DEMANDA_ARQUIVADA => self::$DS_SITUACAO_DEMANDA_ARQUIVADA,
		);*/
		
		$array1= static::getColecaoAFazer();
		$array2= static::getColecaoEncerrada();		
		
		$colecao = putElementoArray2NoArray1ComChaves($array1, $array2);
		
		$array3= array(
				self::$CD_SITUACAO_DEMANDA_SUSPENSA => self::$DS_SITUACAO_DEMANDA_SUSPENSA,
		);
		
		$colecao = putElementoArray2NoArray1ComChaves($colecao, $array3);
		return $colecao;
		
	}

	static function getColecaoHTMLConsulta(){
		$acrescentar= array(
				self::$CD_SITUACAO_DEMANDA_A_FAZER => self::$DS_SITUACAO_DEMANDA_A_FAZER,
		);
		
		$colecao = putElementoArray2NoArray1ComChaves($acrescentar, static::getColecao());
		return $colecao;
	}
	
	static function getColecaoAFazer(){
		$acrescentar= array(
				self::$CD_SITUACAO_AGUARDANDO_EMPENHO => self::$DS_SITUACAO_AGUARDANDO_EMPENHO,
				self::$CD_SITUACAO_EM_PUBLICACAO => self::$DS_SITUACAO_EM_PUBLICACAO,
				self::$CD_SITUACAO_AGUARDANDO_LICON => self::$DS_SITUACAO_AGUARDANDO_LICON,
				self::$CD_SITUACAO_PARA_FECHAMENTO => self::$DS_SITUACAO_PARA_FECHAMENTO,
		);
		
		$colecao = putElementoArray2NoArray1ComChaves(static::getColecaoAFazerComplemento(), $acrescentar);
		return $colecao;
	}
	
	private static function getColecaoAFazerComplemento(){
		return array(
				self::$CD_SITUACAO_DEMANDA_ABERTA => self::$DS_SITUACAO_DEMANDA_ABERTA,
				self::$CD_SITUACAO_DEMANDA_EM_ANDAMENTO => self::$DS_SITUACAO_DEMANDA_EM_ANDAMENTO,
				self::$CD_SITUACAO_DEMANDA_A_REVISAR => self::$DS_SITUACAO_DEMANDA_A_REVISAR,
				self::$CD_SITUACAO_DEMANDA_ASSINATURA => self::$DS_SITUACAO_DEMANDA_ASSINATURA,
				self::$CD_SITUACAO_AGR_GARANTIA => self::$DS_SITUACAO_AGR_GARANTIA,				
		);
	}
	
	static function getColecaoNaoPermiteTramitacaoCondicionada(){
		return array(
				self::$CD_SITUACAO_DEMANDA_ASSINATURA,
				self::$CD_SITUACAO_EM_PUBLICACAO,
				self::$CD_SITUACAO_DEMANDA_FECHADA,
		);
	}
	
	static function isSituacaoDemandaConcluida($situacao){
	    return existePeloMenosUmItemNoArrayOuString($situacao, array_keys(static::getColecaoEncerrada()));
	}
	
	static function getColecaoEncerrada(){		
		$colecao = static::getColecaoFechada();
		$colecao[self::$CD_SITUACAO_DEMANDA_ARQUIVADA] = self::$DS_SITUACAO_DEMANDA_ARQUIVADA;
		return $colecao;
	}
	
	/**
	 * demandas descontinuadas
	 * @return number
	 */
	static function getColecaoDescontinuada(){		
		$colecao[] = self::$CD_SITUACAO_DEMANDA_ARQUIVADA;
		$colecao[] = self::$CD_SITUACAO_DEMANDA_SUSPENSA;
		return $colecao;
	}
	
	static function getColecaoValidacaoValorContrato(){
		return array(
				self::$CD_SITUACAO_AGUARDANDO_EMPENHO,
				self::$CD_SITUACAO_DEMANDA_A_REVISAR,
				self::$CD_SITUACAO_DEMANDA_ASSINATURA,
				self::$CD_SITUACAO_PARA_FECHAMENTO,
		);
	}	
	
	static function getColecaoDemandasNaoPrioritarias(){
		$retorno = array_keys(static::getColecaoEncerrada());
		//as situacoes abaixo foram incluidas para demandas do tipo ATA
		$retorno[] = self::$CD_SITUACAO_EM_PUBLICACAO;
		$retorno[] = self::$CD_SITUACAO_PARA_FECHAMENTO;
		return $retorno; 
	}
	
	/**
	 * 
	 * @return string[]
	 */
	static function getColecaoFechada(){
		return array(
				self::$CD_SITUACAO_DEMANDA_FECHADA => self::$DS_SITUACAO_DEMANDA_FECHADA,
				self::$CD_SITUACAO_DEMANDA_FECHADA_PENDENTE => self::$DS_SITUACAO_DEMANDA_FECHADA_PENDENTE,			
		);				
	}
	
	static function getColecaoAssinaturaContratoObrigatoria(){	    
	    return array(
	            self::$CD_SITUACAO_DEMANDA_FECHADA,
	            self::$CD_SITUACAO_EM_PUBLICACAO,
	            self::$CD_SITUACAO_AGUARDANDO_LICON,
	            self::$CD_SITUACAO_PARA_FECHAMENTO,
	            self::$CD_SITUACAO_AGR_GARANTIA
	    );
	}	
	
	static function getColecaoPermiteAlteracaoSistemasExternos(){
	    return array(
	            self::$CD_SITUACAO_AGUARDANDO_LICON,
	            self::$CD_SITUACAO_EM_PUBLICACAO,
	            self::$CD_SITUACAO_DEMANDA_ASSINATURA,
	    );
	}
	
	static function getCorLinha($voAtual, $voContratoDadosDemandaAtual=null, $registro=null){
		if(isAtributoValido($voAtual->tpDemandaContrato)){
			$isreajuste = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVLUnitario()), $voAtual->tpDemandaContrato);
			$isacrescimo = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraQuantidade()), $voAtual->tpDemandaContrato);
			$isDemandaCorAlternativaMater = existePeloMenosUmItemNoArrayOuString(array_keys(dominioTipoDemandaContrato::getColecaoAlteraVigencia(false, false)), $voAtual->tpDemandaContrato);			
		}
		
		$isDemandaMater = existeItemNoArrayOuString(dominioTipoDemandaContrato::$CD_TIPO_MATER, $voAtual->tpDemandaContrato);
		$isMater = $voContratoDadosDemandaAtual->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_MATER;
		$isApost = $voContratoDadosDemandaAtual->cdEspecie == dominioEspeciesContrato::$CD_ESPECIE_CONTRATO_APOSTILAMENTO;
		$isdemandanaonumerada = !$isDemandaMater && $isMater;
		
		$classLinha = "dados";
		$isSetorGEAC = $registro != null && $registro[voDemandaTramitacao::$nmAtrCdSetorDestino] == dominioSetor::$CD_SETOR_GEAC;
		
		//se o termo ja for assinado, n precisa sinalizar mais a urgencia
		$exibirCorDemandaPrioridade = $voAtual->prioridade == dominioPrioridadeDemanda::$CD_PRIORI_ALTA && ($voContratoDadosDemandaAtual == null || !isAtributoValido($voContratoDadosDemandaAtual->dtAssinatura));				
		if($exibirCorDemandaPrioridade){		
			/*$classLinha = "dadosdestacadoconvertida";
			if(!in_array($voAtual->situacao, dominioSituacaoDemanda::getColecaoDemandasNaoPrioritarias())){
				if($voContratoDadosDemandaAtual == null || !isAtributoValido($voContratoDadosDemandaAtual->dtAssinatura) || $isdemandanaonumerada){
					$classLinha = "dadosdestacado";
				}
			}*/			
			$classLinha = "dadosdestacado";
		}else{
			if(array_key_exists($voAtual->situacao, dominioSituacaoDemanda::getColecaoAFazer())){
				if($isacrescimo){
					$classLinha = dominioTipoDemandaContrato::$class_cor_acrescimo;
				}else  if($isreajuste && !$isDemandaMater){
					$classLinha = dominioTipoDemandaContrato::$class_cor_reajuste;
					if($isApost){
						$classLinha = dominioTipoDemandaContrato::$class_cor_reajuste_apost;
					}
				}else if($isDemandaCorAlternativaMater){
					$classLinha = dominioTipoDemandaContrato::$class_cor_mater;
				}			
			}
		}
		return $classLinha;		
	}
	
	static function getCorColuna($cdSituacao){
		$classColunaSituacao = "situacaodadosdestacadoverde";
		if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA
				|| $cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_FECHADA_PENDENTE){
			$classColunaSituacao = "situacaodadosdestacadoazulclaro";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ABERTA){
			$classColunaSituacao = "situacaodadosdestacadoverdeclaro";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_EM_PUBLICACAO){
						$classColunaSituacao = "situacaodadosdestacadoazul";		
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_AGR_GARANTIA){
			$classColunaSituacao = "situacaodadosdestacadovermelhoclaro";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_SUSPENSA
				|| $cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ASSINATURA
				|| $cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_EMPENHO){
			$classColunaSituacao = "situacaodadosdestacadovermelho";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_ARQUIVADA){
			$classColunaSituacao = "situacaodadosdestacadomarrom";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_DEMANDA_A_REVISAR){
			$classColunaSituacao = "situacaodadosdestacadolaranja";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_AGUARDANDO_LICON){
				$classColunaSituacao = "situacaodadosdestacadocinza";
		} else if($cdSituacao == dominioSituacaoDemanda::$CD_SITUACAO_PARA_FECHAMENTO){
		        $classColunaSituacao = "situacaodadosdestacadocinzaclaro";
		}
		
		return $classColunaSituacao;		
	}
	
	/**
	 * a situacao fechada por padrao nao eh incluida pq depende se vai validar o fechamento em demanda ou nao
	 * @param boolean $comSituacaoFechada
	 * @return array
	 */
	static function getColecaoValidarDadosContrato($comSituacaoFechada=false){
	    $array1 = array();
	    if($comSituacaoFechada){
	       $array1 = static::getColecaoFechada();
	    }
	    $array2 = array(
	            static::$CD_SITUACAO_DEMANDA_ASSINATURA,
	            static::$CD_SITUACAO_EM_PUBLICACAO,
	            static::$CD_SITUACAO_DEMANDA_ARQUIVADA,
	            static::$CD_SITUACAO_DEMANDA_A_REVISAR,
	    );
	    
	    $retorno = array_merge($array2, $array1);
	    
	    return $retorno;	    
	}
}
?>