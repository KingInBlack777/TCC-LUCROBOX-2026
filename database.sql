CREATE DATABASE IF NOT EXISTS lucrobox CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lucrobox;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    qtd INT UNSIGNED NOT NULL,
    preco_lote DECIMAL(12,2) NOT NULL,
    venda_tipo ENUM('U','L') NOT NULL DEFAULT 'U',
    preco_venda DECIMAL(12,2) NOT NULL,
    preco_unitario DECIMAL(12,4) NOT NULL,
    lucro_unitario DECIMAL(12,4) NOT NULL,
    lucro_total DECIMAL(12,4) NOT NULL,
    status VARCHAR(20) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
