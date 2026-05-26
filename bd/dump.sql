CREATE DATABASE IF NOT EXISTS sbmagazine;
USE sbmagazine;

CREATE TABLE IF NOT EXISTS client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    mdp VARCHAR(255)
    );

CREATE TABLE IF NOT EXISTS produit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150),
    description TEXT,
    prix FLOAT,
    categorie VARCHAR(100)
    );

CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_produit INT,
    id_client INT,
    note INT,
    commentaire TEXT,
    FOREIGN KEY (id_produit) REFERENCES produit(id),
    FOREIGN KEY (id_client) REFERENCES client(id)
    );

INSERT INTO client (nom, prenom, email, mdp) VALUES
    ('Dupont', 'Julien', 'julien@mail.com', '1234'),
    ('Martin', 'Florian', 'florian@mail.com', '1234');

INSERT INTO produit (nom, description, prix, categorie) VALUES
    ('Le Monde', 'Journal quotidien national', 3.50, 'Presse'),
    ('Science & Vie', 'Magazine scientifique mensuel', 5.90, 'Science'),
    ('Capital', 'Magazine économique mensuel', 4.50, 'Economie'),
    ('Equipe', 'Journal sportif quotidien', 2.80, 'Sport'),
    ('National Geographic', 'Magazine nature et découverte', 6.50, 'Nature');

INSERT INTO avis (id_produit, id_client, note, commentaire) VALUES
    (1, 1, 4, 'Très bon journal, complet et bien rédigé'),
    (2, 2, 5, 'Excellent magazine, je recommande !'),
    (3, 1, 3, 'Correct mais un peu trop technique');