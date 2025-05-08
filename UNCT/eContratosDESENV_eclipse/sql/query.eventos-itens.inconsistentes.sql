select  display_name, contrato_evento.ctevent_vlglobal, contrato.ct_valor_global
, contrato_evento.ct_exercicio, contrato_evento.ct_numero, contrato_evento.ct_tipo,contrato_evento.ct_cd_especie, contrato_evento.ct_sq_especie 
from contrato_evento
inner join (
select MAX(dh_ultima_alt) AS dh_ultima_alt, contrato_evento.ct_exercicio, contrato_evento.ct_numero, contrato_evento.ct_tipo,contrato_evento.ct_cd_especie, contrato_evento.ct_sq_especie 
from contrato_evento
GROUP BY contrato_evento.ct_exercicio, contrato_evento.ct_numero, contrato_evento.ct_tipo,contrato_evento.ct_cd_especie, contrato_evento.ct_sq_especie 
) TESTE
on contrato_evento.ct_exercicio = TESTE.ct_exercicio
and contrato_evento.ct_numero = TESTE.ct_numero
and contrato_evento.ct_tipo = TESTE.ct_tipo
and contrato_evento.ct_cd_especie = TESTE.ct_cd_especie
and contrato_evento.ct_sq_especie = TESTE.ct_sq_especie
and contrato_evento.dh_ultima_alt = TESTE.dh_ultima_alt
INNER JOIN CONTRATO
on contrato_evento.ct_exercicio = CONTRATO.ct_exercicio
and contrato_evento.ct_numero = CONTRATO.ct_numero
and contrato_evento.ct_tipo = CONTRATO.ct_tipo
and contrato_evento.ct_cd_especie = CONTRATO.ct_cd_especie
and contrato_evento.ct_sq_especie = CONTRATO.ct_sq_especie
INNER JOIN wp_users
on contrato_evento.cd_usuario_ultalt = wp_users.id
where 
CONTRATO.IN_DESATIVADO = 'N'
AND abs(contrato_evento.ctevent_vlglobal - CONTRATO.ct_valor_global) > 5
order by display_name




