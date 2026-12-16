USE gestion_poi;

-- 1. Utilisateurs
INSERT INTO UTILISATEUR (nom, prenom, username, password_hash, mail, telephone, role) VALUES
('admin', ' admin', 'admin', 'admin', 'admin@exemple.fr', '0612345678', 'admin'),
('Martin', 'Lucas', 'lmartin', '$2y$10$ExempleHashSecurise0987654321fedcba', 'lucas.martin@exemple.fr', '0623456789', 'utilisateur'),
('Bernard', 'Emma', 'ebernard', '$2y$10$ExempleHashSecuriseabcdef1234567890', 'emma.bernard@exemple.fr', NULL, 'utilisateur');


-- 2. Catégories
INSERT INTO CATEGORIE (libelle, id_utilisateur) VALUES
('Restaurants & Cafés', 1),
('Patrimoine & Culture', 1),
('Randonnées & Nature', 2);

-- 3. Points d'intérêt
INSERT INTO POINT_INTERET (id_createur, id_categorie, nom, descriptif, adresse, longitude, latitude, date_debut, date_fin) VALUES
(1, 2, 'Palais des Ducs et des États de Bourgogne', 'Ensemble monumental historique au cœur de Dijon avec la tour Philippe le Bon.', 'Place de la Libération, 21000 Dijon', 5.041450, 47.321580, NULL, NULL),
(1, 1, 'Café de la Place', 'Bistrot convivial pour pause déjeuner et café.', '14 Rue de la Liberté, 21000 Dijon', 5.039800, 47.322100, '2026-01-01 08:00:00', '2026-12-31 22:00:00'),
(2, 3, 'Sentier du Lac Kir', 'Promenade facile autour du lac et des espaces boisés.', 'Allée du Lac Kir, 21000 Dijon', 5.008200, 47.326400, NULL, NULL);

-- 4. Groupes
INSERT INTO GROUPE (nom, description, id_createur) VALUES
('Week-end Bourgogne', 'Sorties culturelles et bonnes adresses entre amis', 1),
('Balades du dimanche', 'Idées de marches et nature à proximité', 2);

-- 5. Association GROUPE_POI
INSERT INTO GROUPE_POI (id_groupe, id_poi) VALUES
(1, 1),
(1, 2),
(2, 3);


-- 6. Association GROUPE_UTILISATEUR
INSERT INTO GROUPE_UTILISATEUR (id_groupe, id_utilisateur, role_groupe) VALUES
(1, 1, 'admin'),
(1, 2, 'membre'),
(1, 3, 'membre'),
(2, 2, 'admin'),
(2, 3, 'membre');

-- 7. Événements
INSERT INTO EVENEMENT (id_poi, id_utilisateur, titre, date_debut, date_fin, note_perso, priorite, statut) VALUES
(1, 1, 'Visite guidée du palais', '2026-12-20 10:00:00', '2026-12-20 12:00:00', 'Réserver les billets en ligne avant vendredi', 2, FALSE),
(2, 2, 'Déjeuner avec Emma', '2026-12-20 12:30:00', '2026-12-20 14:00:00', 'Penser à réserver une table près de la fenêtre', 1, FALSE),
(3, 3, 'Marche matinale au lac', '2026-12-14 09:00:00', '2026-12-14 10:30:00', 'Chaussures de marche recommandées', 0, TRUE);