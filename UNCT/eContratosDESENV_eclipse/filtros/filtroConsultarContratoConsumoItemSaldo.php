<?php
include_once (caminho_util . "bibliotecaSQL.php");
include_once (caminho_lib . "filtroManter.php");
include_once ("filtroManterContratoConsumoItem.php");

class filtroConsultarContratoConsumoItemSaldo extends filtroManterContratoConsumoItem {
	public $nmFiltro = "filtroConsultarContratoConsumoItemSaldo";
	
	static $nmColQTDSALDO_NAO_FATURADO_OS = "QTD_SALDO";
	static $nmColVLSALDO_NAO_FATURADO_OS = "VL_SALDO";
}	
