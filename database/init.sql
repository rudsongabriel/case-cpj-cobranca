CREATE DATABASE IF NOT EXISTS cpj_cobranca CHARACTER SET utf8 COLLATE utf8_general_ci;
USE cpj_cobranca;

CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    email VARCHAR(180) NULL,
    phone VARCHAR(40) NULL,
    address VARCHAR(255) NULL,
    city VARCHAR(120) NULL,
    state VARCHAR(2) NULL,
    birth_date DATE NULL,
    debt_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    due_date DATE NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'pendente',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY uq_customers_cpf (cpf),
    KEY idx_customers_name (name),
    KEY idx_customers_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
