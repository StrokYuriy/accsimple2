CREATE DATABASE test_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE test_db;

CREATE TABLE users (
                       id INT PRIMARY KEY AUTO_INCREMENT,
                       first_name VARCHAR(50) NOT NULL,
                       last_name VARCHAR(50) NOT NULL,
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contracts (
                           id INT PRIMARY KEY AUTO_INCREMENT,
                           name VARCHAR(100) NOT NULL,
                           amount DECIMAL(10, 2) DEFAULT 0,
                           created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_contracts (
                                user_id INT,
                                contract_id INT,
                                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                PRIMARY KEY (user_id, contract_id),
                                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                                FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE CASCADE
);

-- Тестовые данные
INSERT INTO users (first_name, last_name) VALUES
                                              ('Иван', 'Петров'),
                                              ('Наталья', 'Сидорова'),
                                              ('Василий', 'Иванов');

INSERT INTO contracts (name, amount) VALUES
                                         ('Хотят люстру', 4000),
                                         ('Хотят светильник', 2500),
                                         ('Пока думают', 1500);

INSERT INTO user_contracts (user_id, contract_id) VALUES
                                                      (1, 1),
                                                      (1, 2),
                                                      (2, 2),
                                                      (3, 3);