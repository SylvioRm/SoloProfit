-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 26 fév. 2026 à 17:23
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
-- Base de données : `gestion_profit`
--

-- --------------------------------------------------------

--
-- Structure de la table `achat`
--

CREATE TABLE `achat` (
  `id_achat` int(11) NOT NULL,
  `date_achat` datetime NOT NULL DEFAULT current_timestamp(),
  `quantite` int(11) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `id_ressource` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `achat`
--

INSERT INTO `achat` (`id_achat`, `date_achat`, `quantite`, `prix`, `id_ressource`) VALUES
(1, '2026-02-17 18:10:00', 2, 2000.00, 1),
(2, '2026-02-18 14:51:49', 7, 7000.00, 1),
(3, '2026-02-18 14:51:49', 2, 50000.00, 2),
(4, '2026-02-18 14:59:02', 2, 2000.00, 1),
(5, '2026-02-18 15:20:58', 5, 5000.00, 1),
(6, '2026-02-18 15:20:58', 2, 50000.00, 2),
(8, '2026-02-18 19:58:19', 5, 5000.00, 1),
(10, '2026-02-24 08:19:29', 2, 50000.00, 2),
(11, '2026-02-24 13:20:39', 10, 10000.00, 1),
(12, '2026-02-24 17:01:36', 10, 10000.00, 1),
(13, '2026-02-25 15:38:25', 5, 125000.00, 2),
(14, '2026-02-25 15:38:25', 9, 9000.00, 1),
(16, '2026-02-25 17:27:39', 2, 50000.00, 2);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `nom_categorie` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `nom_categorie`, `description`) VALUES
(1, 'Développement web', 'Développement d\'application web et des sites web'),
(2, 'Design graphique', 'Conception des design comme les brochures, carte de visite, ...'),
(3, 'Maintenance', 'Maintenance de serveur et des sites ');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `pays` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `pays`, `telephone`, `adresse`, `email`) VALUES
(1, 'RAMIANDRISOA', 'Sylvio ', 'Madagascar', '+261389927679', 'Itaosy', 'sylvio@gmail.com'),
(4, 'RANDRIANARISOA', 'Alicia Karen', 'France', '+33254697520', 'Paris', 'karen@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

CREATE TABLE `notification` (
  `id_notif` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `date_notif` datetime DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notification`
--

INSERT INTO `notification` (`id_notif`, `message`, `type`, `date_notif`, `lu`) VALUES
(5, 'STOCK CRITIQUE : La ressource \'Hébergement \' est descendue à 3 unités.', 'danger', '2026-02-25 16:37:30', 1),
(10, 'La mission #4 a été réactivée ! Vous pouvez maintenant redéterminer les ressources nécessaires.', 'success', '2026-02-25 17:12:02', 1),
(16, 'La mission #4 a été a été annulée ! ', 'alert', '2026-02-25 17:26:19', 1),
(17, 'Achat validé : 7 x \'Connexion\' ajouté au stock.', 'success', '2026-02-25 17:27:39', 1),
(18, 'Achat validé : 2 x \'Hébergement \' ajouté au stock.', 'success', '2026-02-25 17:27:39', 1),
(19, 'Statut modifié : \'Maintenance de serveur \' est maintenant \'Terminé\'.', 'info', '2026-02-25 17:34:29', 1),
(20, 'Les détails de la mission \'Design grphique\' ont été mis à jour.', 'info', '2026-02-25 18:27:37', 1),
(21, 'Rappel : La tâche \'Création de site web\' arrive à échéance dans 8 jour(s).', 'warning', '2026-02-25 19:04:49', 1),
(22, 'Rappel : La tâche \'Design grphique\' arrive à échéance dans 10 jour(s).', 'warning', '2026-02-25 19:04:49', 1),
(23, 'La mission #4 a été réactivée ! Vous pouvez maintenant redéterminer les ressources nécessaires.', 'success', '2026-02-25 19:34:28', 1),
(24, 'STOCK CRITIQUE : La ressource \'Hébergement \' est descendue à 4 unités.', 'danger', '2026-02-25 19:56:58', 1),
(25, 'Rappel : La tâche \'Maintenance de serveur web\' arrive à échéance dans 8 jour(s).', 'warning', '2026-02-25 20:20:33', 1),
(26, 'Rappel : La tâche \'Création de site web\' arrive à échéance dans 7 jour(s).', 'warning', '2026-02-26 05:34:53', 1),
(27, 'Rappel : La tâche \'Design grphique\' arrive à échéance dans 9 jour(s).', 'warning', '2026-02-26 05:34:54', 1),
(28, 'Rappel : La tâche \'Maintenance de serveur web\' arrive à échéance dans 7 jour(s).', 'warning', '2026-02-26 05:34:54', 1);

-- --------------------------------------------------------

--
-- Structure de la table `parametres`
--

CREATE TABLE `parametres` (
  `id_param` int(11) NOT NULL,
  `cle` varchar(50) DEFAULT NULL,
  `valeur` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parametres`
--

INSERT INTO `parametres` (`id_param`, `cle`, `valeur`) VALUES
(1, 'theme', 'light'),
(2, 'devise_code', 'Ar'),
(3, 'taux_euro', '5000'),
(4, 'format_impression', 'A4'),
(5, 'pays', 'Madagascar'),
(6, 'email', 'example@gmail.com'),
(7, 'adresse', 'adresse'),
(8, 'telephone', '+2610000000');

-- --------------------------------------------------------

--
-- Structure de la table `ressource`
--

CREATE TABLE `ressource` (
  `id_ressource` int(11) NOT NULL,
  `nom_ressource` varchar(150) NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `periode` varchar(50) DEFAULT NULL,
  `unite` varchar(50) DEFAULT NULL,
  `prix_unitaire` decimal(10,2) DEFAULT 0.00,
  `quantite` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ressource`
--

INSERT INTO `ressource` (`id_ressource`, `nom_ressource`, `duration`, `periode`, `unite`, `prix_unitaire`, `quantite`) VALUES
(1, 'Connexion', 0, '...', 'Go', 1000.00, 13),
(2, 'Hébergement ', 4, 'Mois', 'piece', 25000.00, 4);

-- --------------------------------------------------------

--
-- Structure de la table `tache`
--

CREATE TABLE `tache` (
  `id_tache` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `duree` int(11) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `prix_prestation` decimal(10,2) NOT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `etat` enum('0','1') DEFAULT '0',
  `id_client` int(11) DEFAULT NULL,
  `id_categorie` int(11) DEFAULT NULL,
  `id_ressource` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tache`
--

INSERT INTO `tache` (`id_tache`, `titre`, `duree`, `date_debut`, `date_fin`, `prix_prestation`, `statut`, `etat`, `id_client`, `id_categorie`, `id_ressource`) VALUES
(1, 'Création de site web', 15, '2026-02-19', '2026-03-06', 900000.00, 'En cours', '', 1, 1, NULL),
(2, 'Design grphique', 12, '2026-02-24', '2026-03-08', 800000.00, 'En cours', '', 4, 2, NULL),
(3, 'Maintenance de serveur ', 10, '2026-02-24', '2026-03-06', 50000.00, 'Terminé', '', 4, 3, NULL),
(4, 'Maintenance de serveur web', 9, '2026-02-25', '2026-03-06', 850000.00, 'En cours', '', 1, 3, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom_utilisateur` varchar(100) NOT NULL,
  `mdp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom_utilisateur`, `mdp`) VALUES
(1, 'Sylvio', '7c222fb2927d828af22f592134e8932480637c0d'),
(3, 'Shad', 'bfe54caa6d483cc3887dce9d1b8eb91408f1ea7a');

-- --------------------------------------------------------

--
-- Structure de la table `utilisation_ressource`
--

CREATE TABLE `utilisation_ressource` (
  `id` int(11) NOT NULL,
  `id_tache` int(11) NOT NULL,
  `id_ressource` int(11) NOT NULL,
  `quantite_utilisee` int(11) NOT NULL,
  `date_utilisation` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisation_ressource`
--

INSERT INTO `utilisation_ressource` (`id`, `id_tache`, `id_ressource`, `quantite_utilisee`, `date_utilisation`) VALUES
(9, 2, 1, 9, '2026-02-24 15:04:56'),
(10, 2, 2, 4, '2026-02-24 15:04:56'),
(14, 3, 1, 5, '2026-02-24 17:14:45'),
(15, 3, 2, 1, '2026-02-24 17:14:45'),
(17, 1, 1, 5, '2026-02-24 19:04:40'),
(19, 1, 2, 2, '2026-02-25 14:50:18'),
(21, 4, 1, 8, '2026-02-25 19:35:20'),
(22, 4, 2, 3, '2026-02-25 19:35:20');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `achat`
--
ALTER TABLE `achat`
  ADD PRIMARY KEY (`id_achat`),
  ADD KEY `id_ressource` (`id_ressource`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `telephone` (`telephone`);

--
-- Index pour la table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id_notif`);

--
-- Index pour la table `parametres`
--
ALTER TABLE `parametres`
  ADD PRIMARY KEY (`id_param`),
  ADD UNIQUE KEY `cle` (`cle`);

--
-- Index pour la table `ressource`
--
ALTER TABLE `ressource`
  ADD PRIMARY KEY (`id_ressource`);

--
-- Index pour la table `tache`
--
ALTER TABLE `tache`
  ADD PRIMARY KEY (`id_tache`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_categorie` (`id_categorie`),
  ADD KEY `id_ressource` (`id_ressource`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`);

--
-- Index pour la table `utilisation_ressource`
--
ALTER TABLE `utilisation_ressource`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `achat`
--
ALTER TABLE `achat`
  MODIFY `id_achat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `notification`
--
ALTER TABLE `notification`
  MODIFY `id_notif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `parametres`
--
ALTER TABLE `parametres`
  MODIFY `id_param` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `ressource`
--
ALTER TABLE `ressource`
  MODIFY `id_ressource` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `tache`
--
ALTER TABLE `tache`
  MODIFY `id_tache` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisation_ressource`
--
ALTER TABLE `utilisation_ressource`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `achat`
--
ALTER TABLE `achat`
  ADD CONSTRAINT `achat_ibfk_1` FOREIGN KEY (`id_ressource`) REFERENCES `ressource` (`id_ressource`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tache`
--
ALTER TABLE `tache`
  ADD CONSTRAINT `tache_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE SET NULL,
  ADD CONSTRAINT `tache_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`) ON DELETE SET NULL,
  ADD CONSTRAINT `tache_ibfk_3` FOREIGN KEY (`id_ressource`) REFERENCES `ressource` (`id_ressource`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
