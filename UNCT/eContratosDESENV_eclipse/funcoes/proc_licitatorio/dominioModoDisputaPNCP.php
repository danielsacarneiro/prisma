<?php
include_once(caminho_util."dominio.class.php");

class dominioModoDisputaPNCP extends dominio{
    //conforme https://www.gov.br/pncp/pt-br/central-de-conteudo/manuais/manual-de-integracao-pncp no item 5.1
    //https://pncp.gov.br/app/entidades-dominio
    
    static $CD_ABERTO = 1;
    static $CD_FECHADO = 2;
    static $CD_ABERTO_FECHADO = 3;
    static $CD_DISPENSA_COM_DISPUTA = 4;
    static $CD_NAO_SE_APLICA = 5;
    static $CD_FECHADO_ABERTO = 6;
    
    static $DS_ABERTO = "Aberto";
    static $DS_FECHADO = "Fechado";
    static $DS_ABERTO_FECHADO = "Aberto-Fechado";
    static $DS_DISPENSA_COM_DISPUTA = "Dispensa com Disputa";
    static $DS_NAO_SE_APLICA = "Não se aplica";
    static $DS_FECHADO_ABERTO = "Fechado-Aberto";
    
    // ...............................................................
    // Construtor
    // ...............................................................
    // Funções ( Propriedades e métodos da classe )
    
    static function getColecao(){
        return array(
                self::$CD_ABERTO => static::$DS_ABERTO,
                self::$CD_FECHADO => static::$DS_FECHADO,
                self::$CD_ABERTO_FECHADO => static::$DS_ABERTO_FECHADO,
                self::$CD_DISPENSA_COM_DISPUTA => static::$DS_DISPENSA_COM_DISPUTA,
                self::$CD_NAO_SE_APLICA => static::$DS_NAO_SE_APLICA,
                self::$CD_FECHADO_ABERTO => static::$DS_FECHADO_ABERTO,
        );
    }
}
?>