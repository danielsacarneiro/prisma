SELECT  
    ct_exercicio,
    ct_numero,
    ct_tipo,
    G.PE_NOME AS GESTOR,
    G.PE_EMAIL AS EMAIL,
    G.PE_DOC AS DOC_GESTOR,
    C.gt_sigla as SIGLA_SETOR_GESTOR,
    C.gt_DESCRICAO as DS_SETOR_GESTOR,
    F.PE_NOME AS FISCAL,
    F.PE_EMAIL AS EMAIL,
    F.PE_DOC AS FISCAL_DOC,
    D.gt_sigla as SIGLA_SETOR_fiscal,
    D.gt_DESCRICAO as DS_SETOR_fiscal
FROM
    contrato_info
        LEFT JOIN
    PESSOA G ON G.PE_CD = ctinf_cd_pegestor
        LEFT JOIN
    PESSOA F ON F.PE_CD = ctinf_cd_pefiscal
            LEFT JOIN
    PESSOA_GESTOR A ON A.PE_CD = G.PE_CD
            LEFT JOIN
    PESSOA_GESTOR B ON B.PE_CD = F.PE_CD
            LEFT JOIN
    GESTOR C ON C.GT_CD = A.GT_CD
			LEFT JOIN
    GESTOR D ON D.GT_CD = B.GT_CD
WHERE
    G.IN_dESATIVADO = 'N'
	AND F.IN_dESATIVADO = 'N'
    AND
    (ct_exercicio , ct_numero, ct_tipo) IN ((2025 , 2, 'P') , (2025 , 12, 'T'),
        (2025 , 13, 'P'),
        (2025 , 13, 'T'),
        (2025 , 24, 'P'),
        (2025 , 26, 'P'),
        (2025 , 38, 'T'),
        (2025 , 39, 'T'),
        (2024 , 5, 'U'),
        (2024 , 25, 'P'),
        (2022 , 9, 'C'),
        (2022 , 21, 'C'),
        (2022 , 26, 'C'),
        (2022 , 27, 'P'),
        (2022 , 30, 'C'),
        (2022 , 35, 'C'),
        (2021 , 16, 'P'),
        (2021 , 35, 'P'))
	order by ct_exercicio DESC, ct_numero DESC, ct_tipo
