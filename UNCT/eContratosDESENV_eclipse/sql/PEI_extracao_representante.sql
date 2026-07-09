SELECT 
    TAB_CONTRATO_CONSOLIDADO.ct_exercicio,
    TAB_CONTRATO_CONSOLIDADO.ct_numero,
    TAB_CONTRATO_CONSOLIDADO.ct_tipo,
    pessoa.pe_nome,
    pessoa.pe_doc,
    a.pe_nome,
    a.pe_doc
FROM
    contrato_info
        LEFT JOIN
    (SELECT 
        contrato.*,
            NM_TABELA_CONTRATO_MAX_SQ.sq_MAX AS NmColSqContratoAtual,
            NM_TABELA_CONTRATO_MAX_SQ.ct_cd_especie AS NmColCdEspecieContratoAtual,
            NM_TABELA_CONTRATO_MAX_SQ.ct_sq_especie AS NmColSqEspecieContratoAtual,
            NM_TABELA_CONTRATO_MAX_SQ.ct_dt_vigencia_fim AS NmColDtFimVigencia,
            NM_TABELA_CONTRATO_MAX_SQ.ct_dt_vigencia_inicio AS NmColDtInicioVigenciaAtual,
            NM_TABELA_CONTRATO_MAX_SQ.ct_dt_execucao_fim AS NmColDtFimExecucaoConsolidado,
            NM_TABELA_CONTRATO_MAX_SQ.ct_valor_mensal AS NmColVlMensalConsolidado,
            NM_TABELA_CONTRATO_MAX_SQ.ct_valor_global AS NmColVlGlobalConsolidado,
            NM_TABELA_CONTRATO_MAX_SQ.ct_num_empenho AS NmColEmpenhoConsolidado,
            NM_TABELA_CONTRATO_MAX_SQ.ct_in_caracteristicas AS NmColInCaracteristicasConsolidado,
            NM_TABELA_CONTRATO_MAX_SQ.ct_dt_assinatura AS NmColDtAssinaturaConsolidado
    FROM
        contrato
    LEFT JOIN (SELECT 
        A.*,
            A.sq AS sq_MAX,
            A.ct_dt_assinatura AS ct_dt_assinatura_MAX
    FROM
        contrato A
    INNER JOIN (SELECT 
        contrato_info.ct_exercicio,
            contrato_info.ct_numero,
            contrato_info.ct_tipo,
            MAX(ct_dt_assinatura) AS ct_dt_assinatura
    FROM
        contrato
    LEFT JOIN contrato_info ON contrato_info.ct_exercicio = contrato.ct_exercicio
        AND contrato_info.ct_numero = contrato.ct_numero
        AND contrato_info.ct_tipo = contrato.ct_tipo
        AND contrato_info.in_desativado = 'N'
    WHERE
        contrato.in_desativado = 'N'
            AND (contrato.ct_dt_assinatura IS NOT NULL)
            AND ((contrato.ct_cd_especie NOT IN ('AJ' , 'TQ')
            AND (contrato.ct_cd_especie = 'CM'
            OR ((CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*05*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*11*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*12*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*03*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*04*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*08*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*07*%'
            OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*13*%'))))
            AND ((ct_dt_vigencia_fim IS NOT NULL
            AND ct_dt_vigencia_fim <> '0000-00-00')
            OR ((contrato.ct_tipo IN ('V' , 'Z', 'S')
            OR ctinf_in_prazoprorrogacao IN (8 , 9, 11, 12, 6)))))
    GROUP BY contrato_info.ct_exercicio , contrato_info.ct_numero , contrato_info.ct_tipo) B ON B.ct_exercicio = A.ct_exercicio
        AND B.ct_numero = A.ct_numero
        AND B.ct_tipo = A.ct_tipo
        AND B.ct_dt_assinatura = A.ct_dt_assinatura
    WHERE
        A.sq = (SELECT 
                MAX(sq)
            FROM
                contrato
            INNER JOIN contrato_info ON contrato_info.ct_tipo = contrato.ct_tipo
                AND contrato_info.ct_exercicio = contrato.ct_exercicio
                AND contrato_info.ct_numero = contrato.ct_numero
                AND contrato_info.in_desativado = 'N'
            WHERE
                contrato.ct_numero = B.ct_numero
                    AND contrato.ct_tipo = B.ct_tipo
                    AND contrato.ct_exercicio = B.ct_exercicio
                    AND contrato.ct_dt_assinatura = B.ct_dt_assinatura
                    AND contrato.in_desativado = 'N'
                    AND contrato.in_desativado = 'N'
                    AND (contrato.ct_dt_assinatura IS NOT NULL)
                    AND ((contrato.ct_cd_especie NOT IN ('AJ' , 'TQ')
                    AND (contrato.ct_cd_especie = 'CM'
                    OR ((CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*05*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*11*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*12*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*03*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*04*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*08*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*07*%'
                    OR CONCAT('*', contrato.ct_in_caracteristicas, '*') LIKE '%*13*%'))))
                    AND ((ct_dt_vigencia_fim IS NOT NULL
                    AND ct_dt_vigencia_fim <> '0000-00-00')
                    OR ((contrato.ct_tipo IN ('V' , 'Z', 'S')
                    OR ctinf_in_prazoprorrogacao IN (8 , 9, 11, 12, 6))))))) NM_TABELA_CONTRATO_MAX_SQ ON contrato.ct_exercicio = NM_TABELA_CONTRATO_MAX_SQ.ct_exercicio
        AND contrato.ct_numero = NM_TABELA_CONTRATO_MAX_SQ.ct_numero
        AND contrato.ct_tipo = NM_TABELA_CONTRATO_MAX_SQ.ct_tipo
    LEFT JOIN contrato_info ON contrato_info.ct_exercicio = contrato.ct_exercicio
        AND contrato_info.ct_numero = contrato.ct_numero
        AND contrato_info.ct_tipo = contrato.ct_tipo
        AND contrato_info.in_desativado = 'N'
    WHERE
        contrato.ct_cd_especie = 'CM'
            AND contrato.in_desativado = 'N'
            AND (contrato.ct_dt_assinatura IS NOT NULL)) TAB_CONTRATO_CONSOLIDADO ON contrato_info.ct_exercicio = TAB_CONTRATO_CONSOLIDADO.ct_exercicio
        AND contrato_info.ct_numero = TAB_CONTRATO_CONSOLIDADO.ct_numero
        AND contrato_info.ct_tipo = TAB_CONTRATO_CONSOLIDADO.ct_tipo
        AND contrato_info.in_desativado = 'N'
        
        left join pessoa
        on pessoa.pe_cd = TAB_CONTRATO_CONSOLIDADO.pe_cd_contratada
        left join pessoa_vinculo
        on pessoa.pe_cd = pessoa_vinculo.pe_cd
        left join pessoa A
        on A.pe_cd = pessoa_vinculo.vi_cdpessoarepresentante
WHERE
    (TAB_CONTRATO_CONSOLIDADO.ct_exercicio , TAB_CONTRATO_CONSOLIDADO.ct_numero, TAB_CONTRATO_CONSOLIDADO.ct_tipo) IN ((2025 , 23, 'P') , (2021 , 33, 'P'),
        (2026 , 1, 'P'),
        (2025 , 5, 'P'),
        (2025 , 12, 'P'),
        (2025 , 15, 'P'),
        (2024 , 21, 'P'),
        (2023 , 34, 'P'),
        (2022 , 6, 'P'),
        (2022 , 7, 'P'),
        (2022 , 7, 'C'),
        (2022 , 33, 'C'),
        (2012 , 18, 'C'),
        (2025 , 4, 'T'),
        (2025 , 5, 'T'),
        (2025 , 20, 'T'),
        (2025 , 27, 'T'),
        (2025 , 32, 'T'),
        (2023 , 27, 'U'),
        (2023 , 28, 'U'))
ORDER BY TAB_CONTRATO_CONSOLIDADO.ct_exercicio DESC, TAB_CONTRATO_CONSOLIDADO.ct_numero desc, TAB_CONTRATO_CONSOLIDADO.ct_tipo
