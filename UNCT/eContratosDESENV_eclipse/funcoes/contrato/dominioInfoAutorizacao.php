<?php
include_once (caminho_util . "dominio.class.php");
include_once (caminho_util . "constantes.class.php");

class dominioInfoAutorizacao extends dominio {
	static $CD_VALOR = "VA";
	static $DS_VALOR = "Valor";

	static $CD_APOSTILAMENTO = "AP";
	static $DS_APOSTILAMENTO = "Apostilamento";
	
	static $CD_PRORROGACAO = "PR";
	static $DS_PRORROGACAO = "Prorrogação";
	
	static $CD_LOCACAO_IMOVEL = "LO";
	static $DS_LOCACAO_IMOVEL = "Locacao.Imovel";
	
	static $CD_LOCACAO_IMOVEL_PRAZO60 = "L6";
	static $DS_LOCACAO_IMOVEL_PRAZO60 = "Prorrog.Imovel>60meses";
	
	static $CD_LOCACAO_VEICULO = "LV";
	static $DS_LOCACAO_VEICULO = "Locacao.Veículo";
	
	static $CD_ESTUDO_TECNICO = "ES";
	static $DS_ESTUDO_TECNICO = "Estudo.Técnico";
	
	static $CD_CREDENCIAMENTO = "CR";
	static $DS_CREDENCIAMENTO = "Credenciamento";
	
	static $CD_OBJETO_PADRONIZADO = "OB";
	static $DS_OBJETO_PADRONIZADO = "Objeto.Padronizado";
	
	static $CD_NOVAS_DESPESAS = "ND";
	static $DS_NOVAS_DESPESAS = "Novas.Despesas";
	
	static $CD_PARECER_REFERENCIAL = "PA";
	static $DS_PARECER_REFERENCIAL = "Instrumento.Padronizado.PGE";
	
	static $CD_DISPENSA_LIC = "DL";
	static $DS_DISPENSA_LIC = "Dispensa";
	
	static $CD_EMERGENCIAL = "EM";
	static $DS_EMERGENCIAL = "Emergencial";
	
	static $CD_MATER = "CM";
	static $DS_MATER = "Mater";
	
	static $CD_PADRONIZADO_PGE_GERAL = "PG";
	static $DS_PADRONIZADO_PGE_GERAL = "Padronizado.Geral.PGE";
	
	static $CD_ADESAO_ATA_EXTERNA_PE = "AE";	
	static $DS_ADESAO_ATA_EXTERNA_PE = "ARP.Externa.PE";
	
	static $CD_CONTRATO_GESTAO = "CG";
	static $DS_CONTRATO_GESTAO = "Contrato.Gestão";
	
	static $CD_CONTRATO_CESSAO = "CC";
	static $DS_CONTRATO_CESSAO = "Cessao.Bem";
	
	static $CD_DISPENSA_PGE_FORNECEDOR = "DP";
	static $DS_DISPENSA_PGE_FORNECEDOR = "Fornecedor.Dispensado.PGE";
	
	static $CD_REAJUSTE_ANALISADO_SAD = "RS";
	static $DS_REAJUSTE_ANALISADO_SAD = "Reajuste.SAD";
	
	static $CD_ARP_CORPORATIVA = "AC";
	static $DS_ARP_CORPORATIVA = "ARP.Corporativa";	
	
	static $CD_ARP_CORPORATIVA_2023 = "AC3";
	static $DS_ARP_CORPORATIVA_2023 = "ARP.Corporativa.2023";
	
	static $CD_RECURSO_PROFISCO = "PF";
	static $DS_RECURSO_PROFISCO = "Profisco";
	
	static function getColecao() {
		$retorno = array (
				static::$CD_VALOR=> self::$DS_VALOR,
				STATIC::$CD_APOSTILAMENTO => dominioEspeciesContrato::$DS_ESPECIE_CONTRATO_APOSTILAMENTO,
				STATIC::$CD_PRORROGACAO => dominioTipoDemandaContrato::$DS_TIPO_PRORROGACAO,
				static::$CD_LOCACAO_IMOVEL=> self::$DS_LOCACAO_IMOVEL,
				static::$CD_LOCACAO_IMOVEL_PRAZO60=> self::$DS_LOCACAO_IMOVEL_PRAZO60,
				static::$CD_LOCACAO_VEICULO => self::$DS_LOCACAO_VEICULO,
				static::$CD_ESTUDO_TECNICO=> self::$DS_ESTUDO_TECNICO,
				static::$CD_OBJETO_PADRONIZADO=> self::$DS_OBJETO_PADRONIZADO,
				static::$CD_CREDENCIAMENTO=> self::$DS_CREDENCIAMENTO,												
				static::$CD_NOVAS_DESPESAS=> self::$DS_NOVAS_DESPESAS,
				static::$CD_PARECER_REFERENCIAL => self::$DS_PARECER_REFERENCIAL,
				static::$CD_DISPENSA_LIC => self::$DS_DISPENSA_LIC,
				static::$CD_EMERGENCIAL => self::$DS_EMERGENCIAL,
				static::$CD_MATER => self::$DS_MATER,
				static::$CD_PADRONIZADO_PGE_GERAL => self::$DS_PADRONIZADO_PGE_GERAL,
				static::$CD_ADESAO_ATA_EXTERNA_PE => self::$DS_ADESAO_ATA_EXTERNA_PE,
				static::$CD_CONTRATO_GESTAO => self::$DS_CONTRATO_GESTAO,
				static::$CD_CONTRATO_CESSAO => self::$DS_CONTRATO_CESSAO,
				static::$CD_DISPENSA_PGE_FORNECEDOR => self::$DS_DISPENSA_PGE_FORNECEDOR,
				static::$CD_REAJUSTE_ANALISADO_SAD => self::$DS_REAJUSTE_ANALISADO_SAD,
				static::$CD_ARP_CORPORATIVA => self::$DS_ARP_CORPORATIVA,
				static::$CD_ARP_CORPORATIVA_2023 => self::$DS_ARP_CORPORATIVA_2023,
				static::$CD_RECURSO_PROFISCO => self::$DS_RECURSO_PROFISCO,
		);

		return $retorno;
	}	
}
