CREATE DATABASE sistema_crud;

USE sistema_crud;

CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modelo VARCHAR(100) NOT NULL,
    marca VARCHAR(80) NOT NULL,
    ano INT NOT NULL,
    placa VARCHAR(10) NOT NULL
);