CREATE TABLE categorie (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL
);

CREATE TABLE produit (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  prix REAL NOT NULL,
  description TEXT,
  note INTEGER NOT NULL DEFAULT 5 CHECK (note BETWEEN 1 AND 5),
  photo TEXT,
  categorie_id INTEGER NOT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

CREATE TABLE photo_produit (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  produit_id INTEGER NOT NULL,
  fichier TEXT NOT NULL,
  FOREIGN KEY (produit_id) REFERENCES produit(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
 ('Classic Spring', 120, 'Veste légère pour le printemps, coupe droite et tissu respirant.', 5, 'men-01.jpg', 1),
 ('Air Force 1 X', 90, 'Baskets montantes confortables pour tous les jours.', 4, 'men-02.jpg', 1),
 ('Love Nana', 60, 'Chemise en coton à manches longues.', 3, 'men-03.jpg', 1),
 ('New Green Jacket', 75, 'Veste verte pour femme, doublure douce.', 5, 'women-01.jpg', 2),
 ('Robe d''été', 55, 'Robe légère à porter en été.', 4, 'women-02.jpg', 2),
 ('Sac à main', 80, 'Sac à main en cuir avec bandoulière.', 4, 'women-03.jpg', 2),
 ('T-shirt enfant', 25, 'T-shirt coloré en coton pour enfant.', 4, 'kid-01.jpg', 3),
 ('Short enfant', 30, 'Short confortable pour l''été.', 3, 'kid-02.jpg', 3),
 ('Pull enfant', 40, 'Pull chaud pour l''hiver.', 5, 'kid-03.jpg', 3);

INSERT INTO photo_produit (produit_id, fichier) SELECT id, photo FROM produit;
INSERT INTO photo_produit (produit_id, fichier) SELECT id, 'single-product-01.jpg' FROM produit;
