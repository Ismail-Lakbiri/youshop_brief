CREATE DATABASE IF NOT EXISTS you_shop;
use you_shop;

CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference INT NOT NULL,
    nom VARCHAR(50) NOT NULL,
    description VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL, 
    prix_unitaire DECIMAL(10, 2) NOT NULL, 
    quantite INT NOT NULL,
    id_categorie INT NOT NULL, 
	FOREIGN KEY (id_categorie) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE);

CREATE TABLE IF NOT EXISTS tag (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference INT NOT NULL
    nom VARCHAR(50) NOT NULL,
    description VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS appartenance (
    id_tag INT,
    id_produits INT,
    PRIMARY KEY (id_tag, id_produits),
    FOREIGN KEY (id_tag) REFERENCES tag(id),
    FOREIGN KEY (id_produits) REFERENCES produits(id) ON DELETE CASCADE ON UPDATE CASCADE);

INSERT INTO categories (reference, nom, description) VALUES
(1, 'Électronique', 'Appareils et accessoires high-tech : smartphones, audio, objets connectés et équipements numériques du quotidien.'),
(2, 'Vêtements', "Articles d'habillement pour homme et femme : t-shirts, jeans, accessoires textiles et mode saisonnière."),
(3, 'Alimentation', 'Produits alimentaires du quotidien : café, chocolat, épicerie fine et denrées non périssables.'),
(4, 'Livres', 'Ouvrages imprimés : romans, guides pratiques, essais et livres spécialisés pour tous les publics.'),
(5, 'Maison', "Articles de décoration et d'ameublement : luminaires, coussins et accessoires pour embellir l'intérieur.");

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

INSERT INTO tag (reference, nom, description) VALUES
(1, 'Promotion', "Produits bénéficiant d'une réduction de prix temporaire ou d'une offre spéciale."),
(2, 'Nouveauté', "Articles récemment ajoutés au catalogue, disponibles depuis peu."),
(3, 'Best-Seller', "Produits les plus vendus, plébiscités par les clients."),
(4, 'Éco-responsable', "Articles fabriqués de manière durable ou issus de matériaux recyclés."),
(5, 'Importé', "Produits provenant de l'étranger, souvent d'origine artisanale ou spécialisée.");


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