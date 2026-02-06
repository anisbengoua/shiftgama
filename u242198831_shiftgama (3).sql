-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 06 fév. 2026 à 23:20
-- Version du serveur : 11.8.3-MariaDB-log
-- Version de PHP : 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `u242198831_shiftgama`
--

-- --------------------------------------------------------

--
-- Structure de la table `annonce`
--

CREATE TABLE `annonce` (
  `id` int(111) NOT NULL,
  `titre` varchar(111) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `prix` varchar(111) NOT NULL,
  `typePrix` varchar(22) NOT NULL,
  `text` text NOT NULL,
  `meta_description` text DEFAULT NULL,
  `numeroTel` int(222) NOT NULL,
  `categorie` varchar(111) NOT NULL,
  `typeAnnonce` varchar(22) NOT NULL,
  `rankPoint` int(11) NOT NULL,
  `status` varchar(22) NOT NULL,
  `lifePointLeft` int(111) NOT NULL,
  `lifePointInitial` int(11) DEFAULT 5,
  `duration` int(11) DEFAULT 1440,
  `ipAdress` varchar(111) NOT NULL,
  `codeUser` int(11) NOT NULL,
  `dateCreation` datetime NOT NULL DEFAULT current_timestamp(),
  `location` varchar(255) NOT NULL DEFAULT '',
  `initialLifePoint` int(11) NOT NULL DEFAULT 0,
  `localisation` varchar(222) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gamaimg`
--

CREATE TABLE `gamaimg` (
  `id` int(111) NOT NULL,
  `idAnnonce` varchar(333) NOT NULL,
  `dateCreation` datetime NOT NULL,
  `path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `traffic_log`
--

CREATE TABLE `traffic_log` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_bot` tinyint(1) DEFAULT 0,
  `is_human` tinyint(1) DEFAULT 0,
  `wilaya` varchar(50) DEFAULT NULL,
  `first_seen` datetime DEFAULT NULL,
  `last_seen` datetime DEFAULT NULL,
  `pages` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `usability`
--

CREATE TABLE `usability` (
  `id` int(111) NOT NULL,
  `idUser` int(111) NOT NULL,
  `idAnnonce` int(111) NOT NULL,
  `date` datetime DEFAULT current_timestamp(),
  `status` varchar(22) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(111) NOT NULL,
  `ip` varchar(111) NOT NULL,
  `dateCreation` datetime NOT NULL,
  `gamaPoint` int(11) NOT NULL,
  `status` varchar(22) NOT NULL,
  `codeUser` int(11) NOT NULL,
  `lastLoggin` datetime NOT NULL,
  `dailyReconnects` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `annonce`
--
ALTER TABLE `annonce`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_slug` (`slug`);

--
-- Index pour la table `gamaimg`
--
ALTER TABLE `gamaimg`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `traffic_log`
--
ALTER TABLE `traffic_log`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `usability`
--
ALTER TABLE `usability`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `annonce`
--
ALTER TABLE `annonce`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `gamaimg`
--
ALTER TABLE `gamaimg`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `traffic_log`
--
ALTER TABLE `traffic_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `usability`
--
ALTER TABLE `usability`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
