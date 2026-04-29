CREATE DATABASE baeckerei_app;

USE baeckerei_app;

-- Table des ingrédients
CREATE TABLE zutaten (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    einheit VARCHAR(20) DEFAULT 'g' -- g, kg, ml
);

-- Table des recettes (Grundrezept)
CREATE TABLE rezepte (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    erstellt_am TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Relation recette <-> ingrédients
CREATE TABLE rezept_zutaten (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rezept_id INT,
    zutat_id INT,
    prozent FLOAT NOT NULL,

    FOREIGN KEY (rezept_id) REFERENCES rezepte(id) ON DELETE CASCADE,
    FOREIGN KEY (zutat_id) REFERENCES zutaten(id) ON DELETE CASCADE
);

-- Quellestücke 
CREATE TABLE quellestuecke (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rezept_id INT,
    zutat_id INT,
    prozent FLOAT NOT NULL,

    FOREIGN KEY (rezept_id) REFERENCES rezepte(id) ON DELETE CASCADE,
    FOREIGN KEY (zutat_id) REFERENCES zutaten(id) ON DELETE CASCADE
);
