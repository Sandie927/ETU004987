PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT NOT NULL,
    note INTEGER NOT NULL CHECK (note BETWEEN 1 AND 5),
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT OR IGNORE INTO categorie (id, nom) VALUES
    (1, 'Men''s'),
    (2, 'Women''s'),
    (3, 'Kid''s');

INSERT OR IGNORE INTO produit (id, nom, prix, description, note, photo, categorie_id) VALUES
    (1, 'Classic Spring', 120, 'Une pièce classique pour la saison.', 5, 'men-01.jpg', 1),
    (2, 'Air Force 1 X', 90, 'Un modèle confortable au quotidien.', 4, 'men-02.jpg', 1),
    (3, 'Love Nana', 150, 'Une tenue élégante et moderne.', 5, 'men-03.jpg', 1),
    (4, 'New Green Jacket', 75, 'Une veste légère pour tous les jours.', 4, 'women-01.jpg', 2),
    (5, 'Classic Dress', 45, 'Une robe simple et élégante.', 5, 'women-02.jpg', 2),
    (6, 'Spring Collection', 130, 'Une sélection pour la nouvelle saison.', 4, 'women-03.jpg', 2),
    (7, 'School Collection', 80, 'Une tenue pratique pour les enfants.', 4, 'kid-01.jpg', 3),
    (8, 'Summer Cap', 12, 'Une casquette légère pour l’été.', 5, 'kid-02.jpg', 3),
    (9, 'Classic Kid', 30, 'Un essentiel confortable pour enfant.', 4, 'kid-03.jpg', 3);