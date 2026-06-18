<?php
include_once(caminho_util."dominio.class.php");

class dominioInstrumentoConvocatorioPNCP extends dominio{
    //conforme https://www.gov.br/pncp/pt-br/central-de-conteudo/manuais/manual-de-integracao-pncp no item 5.1
    //https://pncp.gov.br/app/entidades-dominio
    
    static $CD_EDITAL = 1;
    static $CD_AVISO_CONTRATACAO_DIRETA = 2;
    static $CD_AUTORIZACAO_CONTRATACAO_DIRETA = 3;
    static $CD_CHAMAMENTO_PUBLICO = 4;
    
    static $DS_EDITAL = "Edital";
    static $DS_AVISO_CONTRATACAO_DIRETA = "Aviso.Contratação.Direta";
    static $DS_AUTORIZACAO_CONTRATACAO_DIRETA = "Autorização.Contratação.Direta";
    static $DS_CHAMAMENTO_PUBLICO = "Edital.Chamamento.Público";
    
    // ...............................................................
    // Construtor
    // ...............................................................
    // FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
    
    static function getColecao(){
        return array(
                self::$CD_EDITAL  => static::$DS_EDITAL,
                self::$CD_AVISO_CONTRATACAO_DIRETA => static::$DS_AVISO_CONTRATACAO_DIRETA,
                self::$CD_AUTORIZACAO_CONTRATACAO_DIRETA => self::$DS_AUTORIZACAO_CONTRATACAO_DIRETA,
                self::$CD_CHAMAMENTO_PUBLICO => self::$DS_CHAMAMENTO_PUBLICO,
        );
    }

    /**
     * definida com Patricia CPL em 06/05/2026
     * @return array|number[]
     */
    private static function getColecaoChavesModalidadeLicitacao(){
        return array(
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_PREGAO_ELETRONICO => static::$CD_EDITAL,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_CONSULTOR_INDIV => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_LPI => static::$CD_EDITAL,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_LPN => static::$CD_EDITAL,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SB_MENOR_CUSTO => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SB_QUALIDADE_CUSTO => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SB_QUALIDADE => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SQC => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SBOF => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_SD => static::$CD_CHAMAMENTO_PUBLICO,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_COMPARACAO_PRECOS => static::$CD_EDITAL,
                dominioModalidadeProcLicitatorio::$CD_MODALIDADE_CONTRATACAO_DIRETA => static::$CD_AUTORIZACAO_CONTRATACAO_DIRETA,
        );
    }
    
    static function getIdInstrumentoConvocatorioPNCPPorModalidade($cdmod){
        $retorno = static::getColecaoChavesModalidadeLicitacao();
        $retorno = $retorno[$cdmod];
        return $retorno;
    }    
}
?>