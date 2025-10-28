-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 18 déc. 2024 à 14:26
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
-- Base de données : `mybook_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `content_i_follow`
--

CREATE TABLE `content_i_follow` (
  `id` bigint(20) NOT NULL,
  `userid` bigint(20) NOT NULL,
  `contentid` bigint(20) NOT NULL,
  `content_type` varchar(10) NOT NULL,
  `disable` tinyint(1) NOT NULL DEFAULT 0,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `content_i_follow`
--

INSERT INTO `content_i_follow` (`id`, `userid`, `contentid`, `content_type`, `disable`, `date`) VALUES
(1, 2147483647, 2131, 'post', 0, '2024-11-26 10:53:00'),
(2, 29597419, 2147483647, 'post', 0, '2024-11-26 11:07:00'),
(3, 29597419, 429528907, 'post', 0, '2024-12-03 15:12:00'),
(4, 29597419, 429528907, 'post', 0, '2024-12-03 15:12:00'),
(5, 29597419, 429528907, 'post', 0, '2024-12-03 15:13:00'),
(6, 29597419, 429528907, 'post', 0, '2024-12-03 15:13:00'),
(7, 29597419, 429528907, 'post', 0, '2024-12-03 16:33:00'),
(8, 29597419, 429528907, 'post', 0, '2024-12-03 16:33:00');

-- --------------------------------------------------------

--
-- Structure de la table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `type` varchar(25) DEFAULT NULL,
  `contentid` int(19) DEFAULT NULL,
  `likes` text DEFAULT NULL,
  `following` text DEFAULT '[]'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `likes`
--

INSERT INTO `likes` (`id`, `type`, `contentid`, `likes`, `following`) VALUES
(1, 'user', 2147483647, '[{\"userid\":\"2147483647\",\"date\":\"24-12-11 15:50:th\"}]', '[{\"userid\":\"29597419\",\"date\":\"24-11-22 16:21:nd\"},{\"userid\":\"2147483647\",\"date\":\"24-12-11 15:50:th\"}]'),
(2, 'user', 29597419, NULL, '{\"2\":{\"userid\":\"2147483647\",\"date\":\"24-11-22 16:12:nd\"}}'),
(19, 'user', 29597419, '[{\"userid\":\"29597419\",\"date\":\"24-11-22 15:53:nd\"}]', '[]'),
(20, 'user', 29597419, '[{\"userid\":\"2147483647\",\"date\":\"24-11-22 16:09:nd\"}]', '[]'),
(24, 'user', 29597419, '[{\"userid\":\"2147483647\",\"date\":\"24-11-22 16:21:nd\"}]', '[]'),
(25, 'post', 39555103, '[{\"userid\":\"29597419\",\"date\":\"24-11-22 17:07:nd\"}]', '[]'),
(26, 'post', 248883, '[{\"userid\":\"2147483647\",\"date\":\"24-12-10 17:08:th\"}]', '[]'),
(27, 'post', 2147483647, '[{\"userid\":\"2147483647\",\"date\":\"24-12-10 17:16:th\"}]', '[]'),
(28, 'post', 50935, '[{\"userid\":\"2147483647\",\"date\":\"24-12-11 14:55:th\"}]', '[]'),
(29, 'post', 2299, '[{\"userid\":\"2147483647\",\"date\":\"24-12-11 15:06:th\"}]', '[]');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `msgid` varchar(60) NOT NULL,
  `sender` bigint(20) NOT NULL,
  `receiver` bigint(20) NOT NULL,
  `message` text DEFAULT NULL,
  `file` varchar(500) DEFAULT NULL,
  `received` tinyint(1) NOT NULL DEFAULT 0,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_sender` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_receiver` smallint(1) NOT NULL DEFAULT 0,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `tags` varchar(254) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) NOT NULL,
  `userid` bigint(20) NOT NULL,
  `activity` varchar(10) NOT NULL,
  `contentid` bigint(20) NOT NULL,
  `content_owner` bigint(20) NOT NULL,
  `content_type` varchar(10) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `userid`, `activity`, `contentid`, `content_owner`, `content_type`, `date`) VALUES
(1, 29597419, 'like', 2147483647, 2147483647, 'post', '2024-11-22 14:36:00'),
(7, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-11-22 14:46:00'),
(8, 2147483647, 'like', 2131, 29597419, 'post', '2024-11-22 15:16:00'),
(44, 2147483647, 'follow', 2147483647, 2147483647, 'profile', '2024-11-22 16:20:00'),
(45, 2147483647, 'follow', 29597419, 29597419, 'profile', '2024-11-22 16:21:00'),
(46, 29597419, 'like', 39555103, 2147483647, 'comment', '2024-11-22 17:07:00'),
(48, 2147483647, 'tag', 429528907, 29597419, 'post', '2024-12-03 14:56:28'),
(49, 29597419, 'comment', 429528907, 2147483647, 'post', '2024-12-03 15:12:44'),
(53, 29597419, 'tag', 5977, 2147483647, 'comment', '2024-12-03 15:13:21'),
(54, 29597419, 'tag', 5977, 29597419, 'comment', '2024-12-03 16:32:00'),
(55, 29597419, 'comment', 429528907, 2147483647, 'post', '2024-12-03 16:33:45'),
(56, 29597419, 'comment', 429528907, 2147483647, 'post', '2024-12-03 16:33:55'),
(57, 29597419, 'tag', 1035, 29597419, 'comment', '2024-12-03 16:33:55'),
(58, 29597419, 'tag', 1035, 2147483647, 'comment', '2024-12-03 16:34:34'),
(59, 2147483647, 'tag', 3118105, 401897, 'post', '2024-12-04 14:29:35'),
(60, 2147483647, 'like', 248883, 2147483647, 'post', '2024-12-10 04:52:10'),
(61, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(62, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(63, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(64, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(65, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(66, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(67, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(68, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(69, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(70, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:00'),
(71, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 05:56:01'),
(72, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 06:05:58'),
(73, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 06:06:05'),
(74, 2147483647, 'like', 248883, 2147483647, 'post', '2024-12-10 17:08:08'),
(75, 2147483647, 'like', 2147483647, 2147483647, 'post', '2024-12-10 17:16:41'),
(76, 2147483647, 'like', 50935, 2147483647, 'comment', '2024-12-11 14:55:00'),
(77, 2147483647, 'like', 2299, 2147483647, 'post', '2024-12-11 15:06:29'),
(78, 2147483647, 'follow', 2147483647, 2147483647, 'profile', '2024-12-11 15:50:08');

-- --------------------------------------------------------

--
-- Structure de la table `notification_seen`
--

CREATE TABLE `notification_seen` (
  `id` bigint(20) NOT NULL,
  `userid` bigint(20) NOT NULL,
  `notification_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notification_seen`
--

INSERT INTO `notification_seen` (`id`, `userid`, `notification_id`) VALUES
(7, 2147483647, 46),
(8, 2147483647, 1),
(9, 29597419, 47),
(10, 29597419, 8),
(11, 29597419, 45),
(12, 29597419, 7),
(13, 29597419, 44),
(14, 29597419, 1),
(15, 2147483647, 8),
(16, 2147483647, 47),
(17, 29597419, 48),
(18, 2147483647, 49),
(19, 2147483647, 53),
(20, 29597419, 49),
(21, 29597419, 56),
(22, 2147483647, 58),
(23, 2147483647, 0),
(24, 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `postid` int(19) NOT NULL,
  `userid` int(19) NOT NULL,
  `post` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `likes` int(20) NOT NULL DEFAULT 0,
  `comments` int(20) NOT NULL DEFAULT 0,
  `has_image` int(11) NOT NULL,
  `is_profile_image` int(11) DEFAULT NULL,
  `is_cover_image` int(11) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent` bigint(20) NOT NULL DEFAULT 0,
  `tags` varchar(2048) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `posts`
--

INSERT INTO `posts` (`id`, `postid`, `userid`, `post`, `image`, `likes`, `comments`, `has_image`, `is_profile_image`, `is_cover_image`, `date`, `parent`, `tags`) VALUES
(2, 2131, 29597419, '', 'uploads/29597419/Sht3DmNvvio3QnF.jpg', 1, 0, 1, 0, 0, '2024-11-22 14:15:35', 0, NULL),
(15, 248883, 2147483647, '@mc how are you ', '', 1, 0, 0, 0, 0, '2024-12-03 13:51:45', 0, '[\"mc\"]'),
(25, 50935, 2147483647, 'YES BRO ', '', 1, 0, 0, 0, 0, '2024-12-11 13:25:34', 2147483647, '[]'),
(26, 2299, 2147483647, 'les hokages du ville cahe de konoah', 'uploads/2147483647/Euj6tTwQuyIozUo.jpg', 1, 0, 1, 0, 0, '2024-12-11 14:06:19', 0, '[]'),
(42, 81026940, 2147483647, '', 'uploads/2147483647/qEyq38gZeyeiU27.jpg', 0, 0, 1, 0, 1, '2024-12-17 14:44:34', 0, '[]');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `userid` int(19) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `url_address` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `online` int(11) NOT NULL DEFAULT 0,
  `profile_image` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `likes` int(11) NOT NULL DEFAULT 0,
  `about` varchar(1024) DEFAULT NULL,
  `tag_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `userid`, `first_name`, `last_name`, `gender`, `email`, `password`, `url_address`, `date`, `online`, `profile_image`, `cover_image`, `likes`, `about`, `tag_name`) VALUES
(3, 2147483647, 'Tokyo', 'Authentic', 'Female', 'mctokyo12@gmail.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'tokyo.authentic', '2024-11-22 11:28:48', 1734527522, 'uploads/2147483647/EnS1jpWr1D6QYsp.jpg', 'uploads/2147483647/qEyq38gZeyeiU27.jpg', 1, NULL, 'tokyo'),
(4, 29597419, 'Mc', 'Tokyo', 'Male', 'ngtokyo7@gmail.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'mc.tokyo', '2024-11-22 11:29:49', 1733328463, 'uploads/29597419/KchkfGIXsTPJJ2K.jpg', '', 6, NULL, 'mc'),
(5, 401897, 'Tchio', 'Ronel', 'Male', 'mctokyo9@gmail.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 'tchio.ronel', '2024-12-04 13:25:56', 1733324630, '', '', 0, NULL, 'tchioronel');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `content_i_follow`
--
ALTER TABLE `content_i_follow`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `contentid` (`contentid`),
  ADD KEY `disable` (`disable`),
  ADD KEY `date` (`date`);

--
-- Index pour la table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `msgid` (`msgid`),
  ADD KEY `sender` (`sender`),
  ADD KEY `receiver` (`receiver`),
  ADD KEY `received` (`received`),
  ADD KEY `seen` (`seen`),
  ADD KEY `deleted_sender` (`deleted_sender`),
  ADD KEY `deleted_receiver` (`deleted_receiver`),
  ADD KEY `date` (`date`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `contentid` (`contentid`),
  ADD KEY `content_owner` (`content_owner`),
  ADD KEY `date` (`date`);

--
-- Index pour la table `notification_seen`
--
ALTER TABLE `notification_seen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `notification_id` (`notification_id`);

--
-- Index pour la table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `postid` (`postid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `image` (`image`),
  ADD KEY `date` (`date`),
  ADD KEY `likes` (`likes`),
  ADD KEY `comments` (`comments`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `first_name` (`first_name`),
  ADD KEY `last_name` (`last_name`),
  ADD KEY `gender` (`gender`),
  ADD KEY `email` (`email`),
  ADD KEY `password` (`password`),
  ADD KEY `url_address` (`url_address`),
  ADD KEY `date` (`date`),
  ADD KEY `profile_image` (`profile_image`),
  ADD KEY `cover_image` (`cover_image`),
  ADD KEY `tag_name` (`tag_name`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `content_i_follow`
--
ALTER TABLE `content_i_follow`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT pour la table `notification_seen`
--
ALTER TABLE `notification_seen`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
