<?php
include_once(caminho_util."dominio.class.php");
include_once(caminho_util."constantes.class.php");

Class dominioTpContratoModificacao extends dominio{	

	static $CD_TIPO_REAJUSTE = 1;
	static $CD_TIPO_ACRESCIMO = 2;
	static $CD_TIPO_SUPRESSAO = 3;
	static $CD_TIPO_PRORROGACAO = 4;
	static $CD_TIPO_REPACTUACAO = 5;
	
	//caracteristicas contrato
	/*static $CD_TIPO_REAJUSTE = "05";
	static $CD_TIPO_ACRESCIMO = "03";
	static $CD_TIPO_SUPRESSAO = "04";
	static $CD_TIPO_PRORROGACAO = "08";
	static $CD_TIPO_REEQUILIBRIO = "11";*/
	
	static $DS_TIPO_ACRESCIMO = "Acréscimo";
	static $DS_TIPO_SUPRESSAO = "Supressão";
	static $DS_TIPO_REAJUSTE = "Reajuste";
	static $DS_TIPO_PRORROGACAO = "Prorrogação";
	static $DS_TIPO_REPACTUACAO = "Revisão";
	// ...............................................................

	static function getColecao(){
		return array(				
				self::$CD_TIPO_ACRESCIMO => self::$DS_TIPO_ACRESCIMO,
				self::$CD_TIPO_SUPRESSAO=> self::$DS_TIPO_SUPRESSAO,
				self::$CD_TIPO_REAJUSTE=> self::$DS_TIPO_REAJUSTE,
				self::$CD_TIPO_PRORROGACAO => self::$DS_TIPO_PRORROGACAO,
				self::$CD_TIPO_REPACTUACAO => self::$DS_TIPO_REPACTUACAO,
		);
	}
	
	/**
	 * usado para o calculo de contrato modificacao
	 * @return string[]
	 */
	static function getColecaoAjustamentos(){
		return array(
				self::$CD_TIPO_REAJUSTE=> self::$DS_TIPO_REAJUSTE,
				self::$CD_TIPO_REPACTUACAO => self::$DS_TIPO_REPACTUACAO,
		);
	}
	
	static function getColecaoChavesQueNaoAlteramValorContrato(){
		return array(
				self::$CD_TIPO_PRORROGACAO,
		);
	}
		
	static function getColecaoChavesQueALTERAMValorContrato(){
		$colecao = static::getColecao();
		foreach ($colecao as $cd => $ds){
			if(!in_array($cd, static::getColecaoChavesQueNaoAlteramValorContrato())){
				$retorno[$cd] = $ds;
			}
		}
		return $retorno;
	}
	
	static function getColecaoChavesPercentuaisMatematicos(){
		return array(
				self::$CD_TIPO_ACRESCIMO,
				self::$CD_TIPO_SUPRESSAO,
		);
	}
	
	/**
	 * tabela de cores html https://celke.com.br/artigo/tabela-de-cores-html-nome-hexadecimal-rgb
	 * @param unknown $tipo
	 * @return string
	 */
	static function getCorTpModificacao($tipo) {
		$cor = "";
		if ($tipo == static::$CD_TIPO_REAJUSTE) {
			$cor = "green";
		} else if ($tipo == static::$CD_TIPO_ACRESCIMO) {
			$cor = "blue";
		} else if ($tipo == static::$CD_TIPO_SUPRESSAO) {
			$cor = "red";
		} else if ($tipo == static::$CD_TIPO_PRORROGACAO) {
			$cor = "Chocolate";
		} else if ($tipo == static::$CD_TIPO_REPACTUACAO) {
			$cor = "Olive";
		}
		
		return $cor;
	}
	
	/**
	 * identifica os tps de contrato modificacao comparados as caracteristicas dos termos contratuais
	 * @return string[]
	 */
	static function getColecaoChaveadaTpModificacaoCaracteristicasContrato(){
		return array(
				static::$CD_TIPO_ACRESCIMO => dominioTipoDemandaContrato::$CD_TIPO_ACRESCIMO,
				static::$CD_TIPO_SUPRESSAO => dominioTipoDemandaContrato::$CD_TIPO_SUPRESSAO,
				static::$CD_TIPO_PRORROGACAO => dominioTipoDemandaContrato::$CD_TIPO_PRORROGACAO,
				static::$CD_TIPO_REAJUSTE => dominioTipoDemandaContrato::$CD_TIPO_REAJUSTE,
				static::$CD_TIPO_REPACTUACAO => dominioTipoDemandaContrato::$CD_TIPO_REEQUILIBRIO,				
		);
	}
}
?>