CREATE DATABASE IF NOT EXISTS youshop;
use youshop;

CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL, 
    prix_unitaire DECIMAL(10, 2) NOT NULL, 
    quantite INT NOT NULL,
    id_categorie INT NOT NULL, 
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS tag (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS appartenance (
    id_tag INT,
    id_produits INT,
    PRIMARY KEY (id_tag, id_produits),
    FOREIGN KEY (id_tag) REFERENCES tag(id),
    FOREIGN KEY (id_produits) REFERENCES produits(id)
);

INSERT INTO categories (nom) VALUES
('Électronique'),
('Vêtements'),
('Alimentation'),
('Livres'),
('Maison');

INSERT INTO produits (nom, prix_unitaire, quantite, id_categorie) VALUES
('Smartphone X', 599.99, 25, 1),
('Casque Bluetooth', 89.50, 60, 1),
('T-shirt Coton', 15.99, 120, 2),
('Jean Slim', 45.00, 80, 2),
('Café Moulu 500g', 7.99, 200, 3),
('Chocolat Noir', 3.50, 350, 3),
('Roman Policier', 12.99, 45, 4),
('Guide de Cuisine', 24.90, 30, 4),
('Lampe de Chevet', 29.99, 55, 5),
('Coussin Décoratif', 18.50, 90, 5);

INSERT INTO tag (nom) VALUES
('Promotion'),
('Nouveauté'),
('Best-Seller'),
('Éco-responsable'),
('Importé');


INSERT INTO appartenance (id_tag, id_produits) VALUES
(1, 1),
(2, 1),
(3, 1),
(1, 2),
(3, 2),
(4, 3),
(1, 4),
(5, 5),
(3, 5),
(4, 6),
(2, 7),
(4, 8),
(2, 9),
(5, 9),
(1, 10),
(4, 10);