<?php
include_once(caminho_util."dominio.class.php");

Class dominioTipoModalidadeRemessaTCE extends dominio{
    /**
     (id=1) Leilão - Eletrônico
(id=2) Diálogo Competitivo - Eletrônico
(id=3) Concurso - Eletrônico
(id=4) Concorrência - Eletrônica
(id=5) Concorrência - Presencial
(id=6) Pregão - Eletrônico
(id=7) Pregão - Presencial
(id=8) Dispensa de Licitação - Eletrônica
(id=9) Inexigibilidade - Eletrônica
(id=10) Manifestação de interesse
(id=11) Pré-Qualificação
(id=12) Inexigibilidade - Credenciamento
(id=13) Leilão - Presencial
(id=21) Tomada de Preços - Eletrônica
(id=22) Tomada de Preços - Presencial
(id=23) Convite - Eletrônico
(id=24) Convite - Presencial
(id=25) Regime Diferenciado de Contratações Públicas - RDC - Eletrônico
(id=26) Modalidade Especial para Contratação de Startup - Eletrônica
(id=27) Chamamento público - Eletrônico
(id=28) Dispensa de Licitação - Presencial
(id=29) Inexigibilidade - Presencial
(id=30) Procedimento de Licitação Próprio
(id=31) Diálogo Competitivo - Presencial
(id=32) Concurso - Presencial
(id=33) Regime Diferenciado de Contratações Públicas - RDC - Presencial
(id=34) Modalidade Especial para Contratação de Startup - Presencial
(id=35) Chamamento Público - Presencial
(id=36) Procedimento de Licitação Próprio - Presencial
(id=37) Seleção Pública - Eletrônica
(id=38) Seleção Pública - Presencial
(id=100) BID - Licitação Pública Internacional (LPI)
(id=101) BID - Licitação Pública Nacional (LPN)
(id=102) BID - Licitação Pública Internacional Limitada ( LIL)
(id=103) BID - Comparação de Preços (CP)
(id=104) BID - Consultor Individual (CI)
(id=105) BID - Contratação Direta (CD)
(id=106) BID - Seleção Baseada nas Qualificações do Consultor (SQC)
(id=107) BID - Seleção Baseada em Orçamento Fixo (SBOF)
(id=108) BID - Seleção Baseada na Qualidade (SBQ)
(id=109) BID - Seleção Baseada na Qualidade e Custo (SBQC)
(id=110) BID - Seleção Baseada no Menor Custo (SBMC)
(id=111) BIRD - Licitação Pública Internacional (ICB)
(id=112) BIRD - Licitação Pública Nacional (NCB)
(id=113) BIRD - Licitação Internacional Limitada (LIL)
(id=114) BIRD - Comparação de Preços (CP)
(id=115) BIRD - Consultor Individual (CI)
(id=116) BIRD - Contratação Direta (CD)
(id=117) BIRD - Seleção Baseada nas Qualificações do Consultor (SQC)
(id=118) BIRD - Seleção Baseada em Orçamento Fixo (SOF)
(id=119) BIRD - Seleção Baseada na Qualidade (SBQ)
(id=120) BIRD - Seleção Baseada na Qualidade e Custo (SBQC)
(id=121) BIRD - Seleção Pelo Menor Custo (SMC)
(id=122) BIRD - Acordos-Macro
(id=123) BIRD - Execução direta

     */    //conforme 
    
    static $CD_CONTRATO = 1;
    static $CD_COMODATO = 2;
    static $CD_ARRENDAMENTO = 3;
    static $CD_CONCESSAO = 4;
    static $CD_TERMO_ADESAO = 5;
    static $CD_EMPENHO = 7;
    static $CD_OUTROS = 8;
    static $CD_CARTA_CONTRATO = 12;
    
    static $DS_CONTRATO = "Contrato";
    static $DS_COMODATO = "Comodato";
    static $DS_ARRENDAMENTO = "Arrendamento";
    static $DS_CONCESSAO = "Concessao";
    static $DS_TERMO_ADESAO = "TermoAdesao";
    static $DS_EMPENHO = "Empenho";
    static $DS_OUTROS = "Outros";
    static $DS_CARTA_CONTRATO = "CartaContrato";
    
    
    // ...............................................................
    // Construtor
    // ...............................................................
    // FunÃ§Ãµes ( Propriedades e mÃ©todos da classe )
    
    static function getColecao(){
        return array(
                self::$CD_CONTRATO  => static::$DS_CONTRATO,
                self::$CD_COMODATO => static::$DS_COMODATO,
                self::$CD_ARRENDAMENTO => self::$DS_ARRENDAMENTO,
                self::$CD_CONCESSAO => self::$DS_CONCESSAO,
                self::$CD_TERMO_ADESAO => self::$DS_TERMO_ADESAO,
                self::$CD_EMPENHO => self::$DS_EMPENHO,
                self::$CD_OUTROS => self::$DS_OUTROS,
                self::$CD_CARTA_CONTRATO => self::$DS_CARTA_CONTRATO,
        );
    }
}
