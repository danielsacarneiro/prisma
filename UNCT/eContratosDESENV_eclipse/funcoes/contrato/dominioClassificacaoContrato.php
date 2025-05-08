<?php
include_once(caminho_util."dominio.class.php");

Class dominioClassificacaoContrato extends dominio{
	static $CD_SERVICOS = 1;	
	static $CD_FORNECIMENTO_AQUISICAO = 2;
	static $CD_MAO_OBRA = 3;
	static $CD_LOCACAO_IMOVEL = 4;
	static $CD_LOCACAO_VEICULO = 5;
	static $CD_SERV_REFORMA_EDIFICIO = 6;
	static $CD_SERVICOS_ENGENHARIA = 7;
	static $CD_SERVICOS_MANUTENCAO_VEICULOS = 8;
	
	static $CD_A_CLASSIFICAR = 99;

	static $DS_SERVICOS = 'Serviços';
	static $DS_SERVICOS_ENGENHARIA = 'Serviços.Eng.';
	static $DS_FORNECIMENTO_AQUISICAO = "Fornec./Aquisição";
	static $DS_MAO_OBRA = "Terc. Mão de Obra";
	static $DS_LOCACAO_IMOVEL = "Locação imóvel";
	static $DS_LOCACAO_VEICULO = "Locação veículo";
	static $DS_SERV_REFORMA_EDIFICIO = "Reforma/Obra Edf/Equip.";
	static $DS_SERVICOS_MANUTENCAO_VEICULOS = "Man.Veículos";
	
	static $DS_A_CLASSIFICAR = "*A classificar*";
	
	// ...............................................................
	// Construtor
	function __construct () {
		$this->colecao = self::getColecao();
	}
	// ...............................................................
	// FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )

	static function getColecao(){
		return array(
				self::$CD_FORNECIMENTO_AQUISICAO => self::$DS_FORNECIMENTO_AQUISICAO,
				self::$CD_LOCACAO_IMOVEL => self::$DS_LOCACAO_IMOVEL,
				self::$CD_LOCACAO_VEICULO => self::$DS_LOCACAO_VEICULO,
				self::$CD_SERVICOS_MANUTENCAO_VEICULOS => self::$DS_SERVICOS_MANUTENCAO_VEICULOS,
				self::$CD_SERV_REFORMA_EDIFICIO => self::$DS_SERV_REFORMA_EDIFICIO,
				self::$CD_SERVICOS_ENGENHARIA => self::$DS_SERVICOS_ENGENHARIA,
				self::$CD_SERVICOS => self::$DS_SERVICOS,
				self::$CD_MAO_OBRA => self::$DS_MAO_OBRA,
				self::$CD_A_CLASSIFICAR => self::$DS_A_CLASSIFICAR,
		);
	}

	static function isClassificaoMaoDeObra($opcao){
		return self::$CD_MAO_OBRA == $opcao;
	}
	
	/**
	 * define a classificacao do contrato que incidirá no art 75 , I NLC
	 * @return string[]
	 */
	static function getColecaoValorLimiteEspecificoLicitacoes(){
		return array(
				self::$CD_SERVICOS_MANUTENCAO_VEICULOS,
				self::$CD_SERV_REFORMA_EDIFICIO,
				self::$CD_SERVICOS_ENGENHARIA,
		);
	}
	
}
?>