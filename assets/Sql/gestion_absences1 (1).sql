-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 28 avr. 2025 à 17:08
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_absences1`
--

-- --------------------------------------------------------

--
-- Structure de la table `absence`
--

CREATE TABLE `absence` (
  `id` int(11) NOT NULL,
  `id_etudiant` int(11) NOT NULL,
  `crn_horaire` varchar(255) NOT NULL,
  `type_absence` enum('justifiée','non justifiée') NOT NULL,
  `module_id` int(11) DEFAULT NULL,
  `professeur_id` int(11) DEFAULT NULL,
  `date_absence` date NOT NULL,
  `motif_justification` text DEFAULT NULL,
  `statut_justification` enum('non soumis','en attente','validé','refusé') DEFAULT 'non soumis'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `absence`
--

INSERT INTO `absence` (`id`, `id_etudiant`, `crn_horaire`, `type_absence`, `module_id`, `professeur_id`, `date_absence`, `motif_justification`, `statut_justification`) VALUES
(72, 4, '21:46', 'non justifiée', 3, 5, '2025-04-15', 'décès', 'refusé'),
(73, 4, '21:53', 'justifiée', 3, 5, '2025-04-24', 'voyage', 'validé'),
(74, 4, '21:53', 'justifiée', 1, 5, '2025-04-26', 'maladie', 'validé'),
(75, 4, '14:45', 'non justifiée', 3, 5, '2025-04-30', NULL, 'non soumis');

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `administrateur`
--

INSERT INTO `administrateur` (`id`, `id_user`, `nom`, `prenom`, `email`, `telephone`) VALUES
(3, 16, 'baz', 'mohamed', 'baz@gmail.com', '0699875566');

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `cin` varchar(255) NOT NULL,
  `cne` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `date_naissance` date NOT NULL,
  `adresse` text NOT NULL,
  `lieu_naissance` varchar(255) NOT NULL,
  `telephone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `filiere` varchar(255) NOT NULL,
  `groupe` varchar(50) NOT NULL,
  `annee` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`id`, `id_user`, `cin`, `cne`, `nom`, `prenom`, `date_naissance`, `adresse`, `lieu_naissance`, `telephone`, `email`, `filiere`, `groupe`, `annee`) VALUES
(4, 10, 'aa55654', '1235468', 'Taoussii', 'Amine', '2000-01-04', 'Hassan Rabat', 'Rabat', '0660003366', 'aminetaoussi@gmail.com', '1', '1', 1),
(5, 11, 'aa6589', '1234566', 'Ghali', 'Ahmed', '1999-06-23', 'Youssoufia Rabat', 'Rabat', '0658965699', 'ahmedghali@gmail.com', '1', '2', 1),
(6, 12, 'aa45236', '1234567', 'Benssi', 'Rachid', '2002-02-13', 'Hay Salam Sale', 'Sale', '0668796644', 'rachid@gmail.com', '1', '1', 1),
(7, 18, 'aa45223', '8523697', 'Mansouri', 'Mohamed', '2000-03-16', 'rabat', 'rabat', '0660028966', 'mohamed@gmail.com', '1', '1', 2);

-- --------------------------------------------------------

--
-- Structure de la table `filiere`
--

CREATE TABLE `filiere` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `filiere`
--

INSERT INTO `filiere` (`id`, `nom`) VALUES
(1, 'Technicien Specialisé en Developpement informatique'),
(3, 'Technicien Specialisé en Gestion Entreprise'),
(2, 'Technicien Specialisé en Système et Réseaux Informatique');

-- --------------------------------------------------------

--
-- Structure de la table `groupe`
--

CREATE TABLE `groupe` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `groupe`
--

INSERT INTO `groupe` (`id`, `nom`) VALUES
(1, 'Groupe 1'),
(2, 'Groupe 2'),
(3, 'Groupe 3');

-- --------------------------------------------------------

--
-- Structure de la table `module`
--

CREATE TABLE `module` (
  `id` int(11) NOT NULL,
  `nom_module` varchar(255) NOT NULL,
  `nature` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `module`
--

INSERT INTO `module` (`id`, `nom_module`, `nature`) VALUES
(1, 'Programmation orientée objet', 'Théorique et Pratique '),
(2, 'Programmation Client/Serveur', 'Théorique et Pratique '),
(3, 'Analyse et conception O.O', 'Théorique'),
(4, 'Programmation de sites web dynamiques', 'Théorique et Pratique '),
(5, 'Recherche Emploi', 'Théorique et Pratique ');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `id_etudiant` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_notification` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('non_lu','lu') DEFAULT 'non_lu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notification`
--

INSERT INTO `notification` (`id`, `id_etudiant`, `message`, `date_notification`, `statut`) VALUES
(1, 4, 'L\'étudiant Amine Taoussi a dépassé 2 absences non justifiées. Une justification est requise.', '2025-04-17 21:04:11', 'lu'),
(2, 4, 'L\'étudiant Amine Taoussi a dépassé 2 absences non justifiées. Une justification est requise.', '2025-04-19 20:53:43', 'lu'),
(3, 4, 'L\'étudiant Amine Taoussi a soumis une justification pour une absence.', '2025-04-19 20:56:12', 'lu'),
(4, 4, 'L\'étudiant Amine Taoussi a soumis une justification pour une absence.', '2025-04-19 21:12:11', 'lu'),
(5, 4, 'L\'étudiant Amine Taoussi a soumis une justification pour une absence.', '2025-04-19 21:12:16', 'lu');

-- --------------------------------------------------------

--
-- Structure de la table `professeur`
--

CREATE TABLE `professeur` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `professeur`
--

INSERT INTO `professeur` (`id`, `id_user`, `nom`, `prenom`, `email`, `telephone`) VALUES
(5, 9, 'izend', 'hamza', 'izend@gmail.com', '0668796644'),
(6, 17, 'bakkali', 'mohamed', 'bakali@gmail.com', '0666332211');

-- --------------------------------------------------------

--
-- Structure de la table `professeur_module`
--

CREATE TABLE `professeur_module` (
  `id` int(11) NOT NULL,
  `professeur_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `professeur_module`
--

INSERT INTO `professeur_module` (`id`, `professeur_id`, `module_id`) VALUES
(1, 5, 3),
(2, 5, 1),
(3, 6, 2),
(4, 6, 4);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` enum('etudiant','professeur','admin') DEFAULT 'etudiant'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `login`, `password`, `type`) VALUES
(1, 'admin', '$2y$10$P7bUu3hDYA5S9Hv/B/nwieuXHrsz/pJ4PrFI5gPzNZPJ18i9v.sKS', 'admin'),
(9, 'izend', '$2y$10$srjjRoOr8smNS0JOQ8N.AeaRRwHfpGY2.OJ1zLYIA2UNwY7EYb71y', 'professeur'),
(10, 'aminetaoussi@gmail.com', '$2y$10$66f1ZPG28VVKMR9Uqo4ygO3ti6Pm25L0pAgGaQgBbDQJ5kOnMejJS', 'etudiant'),
(11, 'ahmedghali@gmail.com', '$2y$10$V5xPMHJE11r3xuCq8iQM8ee2MqkMM4AKuuj3mEwJR5UebF9RlM4vO', 'etudiant'),
(12, 'rachid@gmail.com', '$2y$10$xXWuELhf36tgxsCHRkqKbOP5bZaWkIqMwuAMF1sCrLgjpfoOUNtO6', 'etudiant'),
(16, 'baz', '$2y$10$C6CajuNx1ZQQHQgfhjDs9.b5zsZOtH0DNcBi4xe2W2fo33WHrzUEC', 'admin'),
(17, 'bakali', '$2y$10$LkpmzBfLw1N.K2eg8wQ5muGSuYO5zNAVObevzXP18FYJg2tDWWFMi', 'professeur'),
(18, 'mohamed@gmail.com', '$2y$10$LvRZmGDh.VPESzSPucMJwuckzXzNA.A2qmjSIGaKA96shw3bXlElS', 'etudiant');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absence`
--
ALTER TABLE `absence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_etudiant` (`id_etudiant`),
  ADD KEY `module_id` (`module_id`),
  ADD KEY `professeur_id` (`professeur_id`);

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `cin` (`cin`),
  ADD UNIQUE KEY `cne` (`cne`),
  ADD UNIQUE KEY `telephone` (`telephone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_cin` (`cin`),
  ADD UNIQUE KEY `unique_cne` (`cne`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD UNIQUE KEY `unique_telephone` (`telephone`);

--
-- Index pour la table `filiere`
--
ALTER TABLE `filiere`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `groupe`
--
ALTER TABLE `groupe`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom_module` (`nom_module`);

--
-- Index pour la table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_etudiant` (`id_etudiant`);

--
-- Index pour la table `professeur`
--
ALTER TABLE `professeur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `telephone` (`telephone`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD UNIQUE KEY `unique_telephone` (`telephone`);

--
-- Index pour la table `professeur_module`
--
ALTER TABLE `professeur_module`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professeur_id` (`professeur_id`),
  ADD KEY `module_id` (`module_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absence`
--
ALTER TABLE `absence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT pour la table `administrateur`
--
ALTER TABLE `administrateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `filiere`
--
ALTER TABLE `filiere`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `groupe`
--
ALTER TABLE `groupe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `module`
--
ALTER TABLE `module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `professeur`
--
ALTER TABLE `professeur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `professeur_module`
--
ALTER TABLE `professeur_module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `absence`
--
ALTER TABLE `absence`
  ADD CONSTRAINT `absence_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absence_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `module` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `absence_ibfk_3` FOREIGN KEY (`professeur_id`) REFERENCES `professeur` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD CONSTRAINT `administrateur_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD CONSTRAINT `etudiant_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `notification_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `etudiant` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `professeur`
--
ALTER TABLE `professeur`
  ADD CONSTRAINT `professeur_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `professeur_module`
--
ALTER TABLE `professeur_module`
  ADD CONSTRAINT `professeur_module_ibfk_1` FOREIGN KEY (`professeur_id`) REFERENCES `professeur` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `professeur_module_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `module` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
