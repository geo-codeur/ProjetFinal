CREATE DATABASE IF NOT EXISTS `bibliotheque` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bibliotheque`;

DROP TABLE IF EXISTS `liste_lecture`;
DROP TABLE IF EXISTS `livres`;
DROP TABLE IF EXISTS `lecteurs`;

CREATE TABLE `lecteurs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `mail` VARCHAR(255) NOT NULL UNIQUE,
  `mot_de_passe` CHAR(64) NOT NULL,
  `date_creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `livres` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(255) NOT NULL,
  `auteur` VARCHAR(255) NOT NULL,
  `annee` SMALLINT UNSIGNED NOT NULL,
  `genre` VARCHAR(100) NOT NULL,
  `nombre_pages` SMALLINT UNSIGNED NOT NULL,
  `description` TEXT NOT NULL,
  `couleur_couverture` VARCHAR(7) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `liste_lecture` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lecteur_id` INT UNSIGNED NOT NULL,
  `livre_id` INT UNSIGNED NOT NULL,
  `date_creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lecteur_livre_unique` (`lecteur_id`,`livre_id`),
  CONSTRAINT `liste_lecture_lecteur_fk` FOREIGN KEY (`lecteur_id`) REFERENCES `lecteurs`(`id`) ON DELETE CASCADE,
  CONSTRAINT `liste_lecture_livre_fk` FOREIGN KEY (`livre_id`) REFERENCES `livres`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `lecteurs` (`nom`, `prenom`, `mail`, `mot_de_passe`) VALUES
('Admin', 'Utilisateur', 'admin@example.com', '2ed06766795d58a4f22d511a672f20a6b096d3fe5b56af3a744678a9a356fd82'),
('Doe', 'Jean', 'jean.doe@example.com', 'ec6df9ef6379ab732be13b72c79b5b7c6a106d7b478484bc2fe1843f21f1f38f'),
('Seydi', 'Camara', 'camaraseydi128@gmail.com', 'a5b2f6f3401889c0e32411aff0e9372ece4df07d64de5b3ad8a113aa728a070a');

INSERT INTO `livres` (`titre`, `auteur`, `annee`, `genre`, `nombre_pages`, `description`, `couleur_couverture`) VALUES
('Les Misérables', 'Victor Hugo', 1862, 'Roman historique', 1488, 'Une fresque monumentale de la société française du XIXe siècle, à travers le destin de Jean Valjean, ancien forçat en quête de rédemption, et d\'Inspecteur Javert, incarnation d\'une justice aveugle.', '#8B5E3C'),
('Madame Bovary', 'Gustave Flaubert', 1857, 'Roman réaliste', 464, 'Emma Bovary, femme d\'un médecin de province, rêve d\'une vie romanesque et passionnée que sa condition ne lui permet pas d\'atteindre.', '#4A6352'),
('L\'Étranger', 'Albert Camus', 1942, 'Roman philosophique', 186, 'Meursault, employé de bureau à Alger, vit dans une indifférence absolue au monde qui l\'entoure.', '#C9913A'),
('Le Père Goriot', 'Honoré de Balzac', 1835, 'Roman réaliste', 380, 'Dans une pension parisienne de la Restauration, le père Goriot sacrifie tout pour ses filles ingrates.', '#6B3A2A'),
('Germinal', 'Émile Zola', 1885, 'Roman naturaliste', 592, 'Étienne Lantier arrive dans une mine du Nord de la France et découvre la misère des mineurs.', '#2C3E50'),
('Voyage au bout de la nuit', 'Louis-Ferdinand Céline', 1932, 'Roman', 505, 'Ferdinand Bardamu traverse la guerre, la colonisation et la misère sociale dans ce roman révolutionnaire.', '#1C3124'),
('La Princesse de Clèves', 'Madame de La Fayette', 1678, 'Roman psychologique', 224, 'Considéré comme le premier roman psychologique français, cette œuvre retrace la passion inavouable d\'une jeune femme mariée.', '#7B6C8A'),
('À la recherche du temps perdu', 'Marcel Proust', 1913, 'Roman', 3031, 'En sept volumes, Proust déploie une méditation sur la mémoire, le temps, l\'art et la société.', '#3D5A6A');
