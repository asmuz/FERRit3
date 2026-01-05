CREATE TABLE `#__ferrit_campaign_levels` (
  `campaign_id` int(11) NOT NULL,
  `level` tinyint(4) NOT NULL,
  `usergroup_id` int(11) NOT NULL,
  `premium` float NOT NULL,
  UNIQUE KEY `campaign_id` (`campaign_id`,`level`,`usergroup_id`),
  KEY `level` (`level`),
  KEY `usergroup_id` (`usergroup_id`),
  KEY `premium` (`premium`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_campaigns` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `approved` tinyint(1) NOT NULL DEFAULT '0',
  `payment_type` varchar(32) NOT NULL,
  `levels` text NOT NULL,
  `recipient_user_id` int(11) NOT NULL,
  `publish_down` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `publish_up` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  `notifications` text NOT NULL,
  `first_last` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `recipient_user_id` (`recipient_user_id`),
  KEY `payment_type` (`payment_type`),
  KEY `publish_up` (`publish_up`),
  KEY `publish_down` (`publish_down`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_campaigns_to_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `plugin` varchar(255) CHARACTER SET utf8 NOT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_id` (`campaign_id`,`item_id`,`plugin`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;
CREATE TABLE `#__ferrit_payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `campaign_id` int(11) NOT NULL,
  `referrer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level` tinyint(4) NOT NULL,
  `sum` decimal(12,4) NOT NULL,
  `registration_bonus` decimal(12,2) NOT NULL,
  `registration_user_id` int(11) NOT NULL,
  `purchase_sum` decimal(12,4) NOT NULL DEFAULT '0.0000',
  `purchase_id` int(11) NOT NULL,
  `payed_user_id` int(11) NOT NULL,
  `plugin` varchar(255) NOT NULL,
  `note` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `referrer_id` (`referrer_id`),
  KEY `user_id` (`user_id`,`level`),
  KEY `campaign_id` (`campaign_id`),
  KEY `purchase_id` (`purchase_id`,`plugin`),
  KEY `unique_level_per_item` (`purchase_id`,`plugin`,`user_id`,`level`),
  KEY `payed_user_id` (`payed_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_paymentsystems` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_sales` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_usergroups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8 NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `state` tinyint(2) NOT NULL DEFAULT '1',
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `min_sum` float NOT NULL,
  `min_quantity` int(11) NOT NULL,
  `logic` varchar(255) CHARACTER SET utf8 NOT NULL DEFAULT 'or',
  `count_mode` varchar(32) CHARACTER SET utf8 NOT NULL,
  `ordering` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `checked_out` (`checked_out`),
  KEY `is_default` (`is_default`),
  KEY `ordering` (`ordering`),
  KEY `count_mode` (`count_mode`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
CREATE TABLE `#__ferrit_users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `usergroup_id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `lft` int(11) NOT NULL,
  `rgt` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `path` varchar(255) NOT NULL,
  `ordering` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  `hash` varchar(32) DEFAULT NULL,
  `alias` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `hash` (`hash`),
  KEY `lft` (`lft`),
  KEY `rgt` (`rgt`),
  KEY `parent_id` (`parent_id`),
  KEY `path` (`path`),
  KEY `alias` (`alias`),
  KEY `usergroup_id` (`usergroup_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_users_paymentsystems` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `paymentsystem_id` int(11) NOT NULL,
  `value` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`,`paymentsystem_id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8;
CREATE TABLE `#__ferrit_withdraws` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `state` tinyint(1) NOT NULL,
  `checked_out` int(11) NOT NULL,
  `checked_out_time` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `created_by` int(11) NOT NULL,
  `sum` decimal(12,4) NOT NULL,
  `virtual_sum` decimal(12,4) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payed` varchar(255) NOT NULL,
  `account_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
INSERT IGNORE INTO `#__ferrit_users` (`id`, `user_id`, `usergroup_id`, `parent_id`, `lft`, `rgt`, `level`, `path`, `ordering`, `state`, `checked_out`, `checked_out_time`, `created_by`, `hash`, `alias`) VALUES
(1, 0, 1, 0, 0, 17, 0, '', 0, 0, 0, '0000-00-00 00:00:00', 0, NULL, '');
INSERT IGNORE INTO `#__ferrit_usergroups` (`id`, `title`, `is_default`, `state`, `checked_out`, `checked_out_time`, `min_sum`, `min_quantity`, `logic`, `count_mode`, `ordering`) VALUES
(5, 'Default', 1, 1, 0, '0000-00-00 00:00:00', 0, 0, 'or', 'children', 1);