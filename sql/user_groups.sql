-- Tabelle: user_groups
-- Gibt jedem Wert von users.user_account_type einen lesbaren Gruppennamen.
-- In phpMyAdmin ausführen (Datenbank "huge" -> Reiter "SQL").

USE `huge`;

CREATE TABLE IF NOT EXISTS `user_groups` (
  `group_id` tinyint(1) NOT NULL COMMENT 'entspricht users.user_account_type',
  `group_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Anzeigename der Gruppe',
  PRIMARY KEY (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Namen der Benutzergruppen';

-- 3 bis 6 sind für zukünftige Gruppen frei und werden bei Bedarf später eingefügt,
-- z. B.: INSERT INTO `user_groups` (`group_id`, `group_name`) VALUES (3, 'Moderator');
INSERT INTO `user_groups` (`group_id`, `group_name`) VALUES
  (1, 'Gast'),
  (2, 'normaler User'),
  (7, 'Admin');
