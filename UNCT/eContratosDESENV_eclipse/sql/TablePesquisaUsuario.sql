ALTER DATABASE unct CHARACTER SET utf8 COLLATE utf8_general_ci;

drop table if exists pesquisa_usu;
CREATE TABLE pesquisa_usu (
	pesqusu_sq INT NOT NULL AUTO_INCREMENT,	
    
    pesqusu_cdhash CHAR(64) NOT NULL,
	dem_ex INT NOT NULL,
    dem_cd INT NOT NULL,

    pesqusu_score INT,
    pesqusu_obs VARCHAR(300) NULL,
    	
    dh_inclusao TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    cd_usuario_incl INT,
    
	UNIQUE KEY idhash_unico (pesqusu_cdhash),
    CONSTRAINT PRIMARY KEY (pesqusu_sq)
);
ALTER TABLE fila_distribuicaoafsddf ADD COLUMN dem_ex INT AFTER fila_sq;