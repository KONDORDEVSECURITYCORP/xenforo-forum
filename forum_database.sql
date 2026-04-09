-- ============================================================================
-- XENFORO-STYLE FORUM DATABASE SCHEMA
-- Complete MySQL Database Structure
-- Compatible with MySQL 5.7+ and MariaDB 10.2+
-- ============================================================================

-- Configuration
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- Create Database
CREATE DATABASE IF NOT EXISTS `xenforo_forum` 
  DEFAULT CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE `xenforo_forum`;

-- ============================================================================
-- SECTION 1: USER MANAGEMENT TABLES
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_user - Core user accounts
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `username_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `username_date_visible` INT UNSIGNED NOT NULL DEFAULT 0,
  `email` VARCHAR(120) NOT NULL,
  `custom_title` VARCHAR(50) NOT NULL DEFAULT '',
  `language_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `style_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `timezone` VARCHAR(50) NOT NULL DEFAULT 'UTC',
  `visible` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `activity_visible` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `user_group_id` INT UNSIGNED NOT NULL DEFAULT 2,
  `secondary_group_ids` VARBINARY(255) NOT NULL DEFAULT '',
  `display_style_group_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `permission_combination_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `question_solution_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `conversations_unread` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `register_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_activity` INT UNSIGNED NOT NULL DEFAULT 0,
  `trophy_points` INT UNSIGNED NOT NULL DEFAULT 0,
  `alerts_unviewed` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `alerts_unread` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `avatar_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `avatar_width` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `avatar_height` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `avatar_highdpi` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `gravatar` VARCHAR(120) NOT NULL DEFAULT '',
  `user_state` ENUM('valid','email_confirm','email_confirm_edit','moderated','email_bounce','rejected','disabled') NOT NULL DEFAULT 'valid',
  `security_lock` ENUM('','change','reset') NOT NULL DEFAULT '',
  `is_moderator` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_admin` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_staff` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_banned` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `vote_score` INT NOT NULL DEFAULT 0,
  `warning_points` INT UNSIGNED NOT NULL DEFAULT 0,
  `privacy_policy_accepted` INT UNSIGNED NOT NULL DEFAULT 0,
  `terms_accepted` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  KEY `email` (`email`),
  KEY `user_state` (`user_state`),
  KEY `last_activity` (`last_activity`),
  KEY `staff_username` (`is_staff`, `username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_authenticate - User authentication data
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_authenticate` (
  `user_id` INT UNSIGNED NOT NULL,
  `scheme_class` VARCHAR(100) NOT NULL,
  `data` BLOB NOT NULL,
  `remember_key` VARCHAR(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_profile - Extended user profile information
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_profile` (
  `user_id` INT UNSIGNED NOT NULL,
  `dob_day` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `dob_month` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `dob_year` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `signature` TEXT,
  `website` VARCHAR(200) NOT NULL DEFAULT '',
  `location` VARCHAR(100) NOT NULL DEFAULT '',
  `following` TEXT,
  `ignored` TEXT,
  `avatar_crop_x` INT UNSIGNED NOT NULL DEFAULT 0,
  `avatar_crop_y` INT UNSIGNED NOT NULL DEFAULT 0,
  `about` TEXT,
  `banner_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `banner_position_y` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_option - User preferences and options
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_option` (
  `user_id` INT UNSIGNED NOT NULL,
  `show_dob_year` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `show_dob_date` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `content_show_signature` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `receive_admin_email` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `email_on_conversation` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `push_on_conversation` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_discouraged` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `creation_watch_state` ENUM('','watch_no_email','watch_email') NOT NULL DEFAULT 'watch_email',
  `interaction_watch_state` ENUM('','watch_no_email','watch_email') NOT NULL DEFAULT '',
  `alert_optout` TEXT,
  `push_optout` TEXT,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_privacy - User privacy settings
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_privacy` (
  `user_id` INT UNSIGNED NOT NULL,
  `allow_view_profile` ENUM('everyone','members','followed','none') NOT NULL DEFAULT 'everyone',
  `allow_post_profile` ENUM('everyone','members','followed','none') NOT NULL DEFAULT 'members',
  `allow_send_personal_conversation` ENUM('everyone','members','followed','none') NOT NULL DEFAULT 'members',
  `allow_view_identities` ENUM('everyone','members','followed','none') NOT NULL DEFAULT 'everyone',
  `allow_receive_news_feed` ENUM('everyone','members','followed','none') NOT NULL DEFAULT 'everyone',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 2: USER GROUPS AND PERMISSIONS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_user_group - User groups definition
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_group` (
  `user_group_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(50) NOT NULL,
  `display_style_priority` INT UNSIGNED NOT NULL DEFAULT 0,
  `username_css` TEXT,
  `user_title` VARCHAR(100) NOT NULL DEFAULT '',
  `banner_css_class` VARCHAR(75) NOT NULL DEFAULT '',
  `banner_text` VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_group_change - Tracks group membership changes
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_group_change` (
  `user_id` INT UNSIGNED NOT NULL,
  `change_key` VARBINARY(50) NOT NULL,
  `group_ids` VARBINARY(255) NOT NULL,
  PRIMARY KEY (`user_id`, `change_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_group_promotion - Automatic group promotions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_group_promotion` (
  `promotion_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `user_criteria` MEDIUMBLOB NOT NULL,
  `extra_user_group_ids` VARBINARY(255) NOT NULL,
  PRIMARY KEY (`promotion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_group_promotion_log - Promotion history
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_group_promotion_log` (
  `promotion_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `promotion_date` INT UNSIGNED NOT NULL,
  `promotion_state` ENUM('automatic','manual','disabled') NOT NULL DEFAULT 'automatic',
  PRIMARY KEY (`promotion_id`, `user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_permission - Permission definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_permission` (
  `permission_id` VARCHAR(50) NOT NULL,
  `permission_group_id` VARCHAR(25) NOT NULL,
  `permission_type` ENUM('flag','integer') NOT NULL DEFAULT 'flag',
  `interface_group_id` VARCHAR(50) NOT NULL DEFAULT '',
  `depend_permission_id` VARCHAR(50) NOT NULL DEFAULT '',
  `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`permission_group_id`, `permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_permission_entry - Permission values per group/user
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_permission_entry` (
  `permission_entry_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_group_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `permission_group_id` VARCHAR(25) NOT NULL,
  `permission_id` VARCHAR(50) NOT NULL,
  `permission_value` ENUM('unset','allow','deny','use_int') NOT NULL DEFAULT 'unset',
  `permission_value_int` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`permission_entry_id`),
  UNIQUE KEY `user_group_id` (`user_group_id`, `user_id`, `permission_group_id`, `permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_permission_entry_content - Content-specific permissions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_permission_entry_content` (
  `permission_entry_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `user_group_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `permission_group_id` VARCHAR(25) NOT NULL,
  `permission_id` VARCHAR(50) NOT NULL,
  `permission_value` ENUM('unset','reset','content_allow','deny','use_int') NOT NULL DEFAULT 'unset',
  `permission_value_int` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`permission_entry_id`),
  KEY `content_type` (`content_type`, `content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_permission_combination - Cached permission combinations
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_permission_combination` (
  `permission_combination_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_group_list` VARBINARY(255) NOT NULL,
  `cache_value` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`permission_combination_id`),
  UNIQUE KEY `user_group_list` (`user_group_list`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 3: NODE STRUCTURE (FORUMS/CATEGORIES)
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_node - Hierarchical node structure
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_node` (
  `node_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `node_name` VARCHAR(50) DEFAULT NULL,
  `node_type_id` VARCHAR(25) NOT NULL,
  `parent_node_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `display_order` INT UNSIGNED NOT NULL DEFAULT 1,
  `display_in_list` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `lft` INT UNSIGNED NOT NULL DEFAULT 0,
  `rgt` INT UNSIGNED NOT NULL DEFAULT 0,
  `depth` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `style_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `effective_style_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `breadcrumb_data` BLOB NOT NULL,
  `navigation_id` VARBINARY(50) NOT NULL DEFAULT '',
  `effective_navigation_id` VARBINARY(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`node_id`),
  UNIQUE KEY `node_name` (`node_name`),
  KEY `parent_node_id` (`parent_node_id`),
  KEY `display_order` (`display_order`),
  KEY `lft` (`lft`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_forum - Forum node type
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_forum` (
  `node_id` INT UNSIGNED NOT NULL,
  `discussion_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_username` VARCHAR(50) NOT NULL DEFAULT '',
  `last_thread_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_thread_title` VARCHAR(150) NOT NULL DEFAULT '',
  `last_thread_prefix_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `forum_type_id` VARCHAR(50) NOT NULL DEFAULT 'discussion',
  `type_config` MEDIUMBLOB NOT NULL,
  `moderate_threads` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `moderate_replies` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `allow_posting` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `count_messages` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `find_new` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `allowed_watch_notifications` VARCHAR(50) NOT NULL DEFAULT 'all',
  `default_sort_order` VARCHAR(25) NOT NULL DEFAULT 'last_post_date',
  `default_sort_direction` VARCHAR(5) NOT NULL DEFAULT 'desc',
  `list_date_limit_days` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `default_prefix_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `require_prefix` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `min_tags` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `allow_index` ENUM('allow','deny','criteria') NOT NULL DEFAULT 'allow',
  `index_criteria` BLOB NOT NULL,
  PRIMARY KEY (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_category - Category node type
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_category` (
  `node_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_link_forum - Link node type
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_link_forum` (
  `node_id` INT UNSIGNED NOT NULL,
  `link_url` VARCHAR(150) NOT NULL DEFAULT '',
  PRIMARY KEY (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_page - Page node type
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_page` (
  `node_id` INT UNSIGNED NOT NULL,
  `publish_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `modified_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `log_visits` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `list_siblings` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `list_children` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `callback_class` VARCHAR(100) NOT NULL DEFAULT '',
  `callback_method` VARCHAR(75) NOT NULL DEFAULT '',
  `advanced_mode` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 4: THREADS AND POSTS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_thread - Discussion threads
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_thread` (
  `thread_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `node_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `reply_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `post_date` INT UNSIGNED NOT NULL,
  `sticky` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `discussion_state` ENUM('visible','moderated','deleted') NOT NULL DEFAULT 'visible',
  `discussion_open` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `discussion_type` VARCHAR(50) NOT NULL DEFAULT '',
  `type_data` MEDIUMBLOB NOT NULL,
  `first_post_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `first_post_reaction_score` INT NOT NULL DEFAULT 0,
  `first_post_reactions` BLOB,
  `last_post_date` INT UNSIGNED NOT NULL,
  `last_post_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_post_username` VARCHAR(50) NOT NULL DEFAULT '',
  `prefix_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `tags` MEDIUMBLOB NOT NULL,
  `custom_fields` MEDIUMBLOB NOT NULL,
  `vote_score` INT NOT NULL DEFAULT 0,
  `vote_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`thread_id`),
  KEY `node_id_sticky_state_last_post` (`node_id`, `sticky`, `discussion_state`, `last_post_date`),
  KEY `node_id_sticky_last_post` (`node_id`, `sticky`, `last_post_date`),
  KEY `node_id_last_post_date` (`node_id`, `last_post_date`),
  KEY `user_id_post_date` (`user_id`, `post_date`),
  KEY `post_date` (`post_date`),
  KEY `last_post_date` (`last_post_date`),
  KEY `prefix_id` (`prefix_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_post - Individual posts/messages
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_post` (
  `post_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `thread_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `post_date` INT UNSIGNED NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `ip_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_state` ENUM('visible','moderated','deleted') NOT NULL DEFAULT 'visible',
  `attach_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `warning_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `warning_message` VARCHAR(255) NOT NULL DEFAULT '',
  `position` INT UNSIGNED NOT NULL DEFAULT 0,
  `type_data` MEDIUMBLOB NOT NULL,
  `last_edit_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_edit_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `edit_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `embed_metadata` BLOB,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `reactions` BLOB,
  `reaction_users` BLOB,
  `vote_score` INT NOT NULL DEFAULT 0,
  `vote_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`post_id`),
  KEY `thread_id_post_date` (`thread_id`, `post_date`),
  KEY `thread_id_position` (`thread_id`, `position`),
  KEY `user_id_post_date` (`user_id`, `post_date`),
  KEY `post_date` (`post_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_post_edit_history - Post edit history
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_post_edit_history` (
  `edit_history_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `edit_user_id` INT UNSIGNED NOT NULL,
  `edit_date` INT UNSIGNED NOT NULL,
  `old_text` MEDIUMTEXT NOT NULL,
  PRIMARY KEY (`edit_history_id`),
  KEY `content_type_id_date` (`content_type`, `content_id`, `edit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_thread_prefix - Thread prefix definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_thread_prefix` (
  `prefix_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `prefix_group_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `materialized_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `css_class` VARCHAR(50) NOT NULL DEFAULT '',
  `allowed_user_group_ids` BLOB NOT NULL,
  PRIMARY KEY (`prefix_id`),
  KEY `materialized_order` (`materialized_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_thread_prefix_group - Prefix group definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_thread_prefix_group` (
  `prefix_group_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`prefix_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_forum_prefix - Forum-prefix associations
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_forum_prefix` (
  `node_id` INT UNSIGNED NOT NULL,
  `prefix_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`node_id`, `prefix_id`),
  KEY `prefix_id` (`prefix_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_thread_read - Thread read markers
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_thread_read` (
  `thread_read_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `thread_id` INT UNSIGNED NOT NULL,
  `thread_read_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`thread_read_id`),
  UNIQUE KEY `user_id_thread_id` (`user_id`, `thread_id`),
  KEY `thread_id` (`thread_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_forum_read - Forum read markers
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_forum_read` (
  `forum_read_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `node_id` INT UNSIGNED NOT NULL,
  `forum_read_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`forum_read_id`),
  UNIQUE KEY `user_id_node_id` (`user_id`, `node_id`),
  KEY `node_id` (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 5: REACTIONS SYSTEM
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_reaction - Reaction type definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_reaction` (
  `reaction_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `text_color` VARCHAR(100) NOT NULL DEFAULT '',
  `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `sprite_mode` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `sprite_params` BLOB NOT NULL,
  `image_url` VARCHAR(200) NOT NULL DEFAULT '',
  `image_url_2x` VARCHAR(200) NOT NULL DEFAULT '',
  PRIMARY KEY (`reaction_id`),
  KEY `display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_reaction_content - Reactions on content
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_reaction_content` (
  `reaction_content_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reaction_id` INT UNSIGNED NOT NULL,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `reaction_user_id` INT UNSIGNED NOT NULL,
  `reaction_date` INT UNSIGNED NOT NULL,
  `content_user_id` INT UNSIGNED NOT NULL,
  `is_counted` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`reaction_content_id`),
  UNIQUE KEY `content_type_id_user` (`content_type`, `content_id`, `reaction_user_id`),
  KEY `content_user_id_date` (`content_user_id`, `reaction_date`),
  KEY `reaction_user_id_date` (`reaction_user_id`, `reaction_date`),
  KEY `reaction_id` (`reaction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 6: PRIVATE CONVERSATIONS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_conversation_master - Conversation metadata
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_conversation_master` (
  `conversation_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `start_date` INT UNSIGNED NOT NULL,
  `open_invite` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `conversation_open` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `reply_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `recipient_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `first_message_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_date` INT UNSIGNED NOT NULL,
  `last_message_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_username` VARCHAR(50) NOT NULL DEFAULT '',
  `recipients` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`conversation_id`),
  KEY `user_id_start_date` (`user_id`, `start_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_conversation_recipient - Conversation participants
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_conversation_recipient` (
  `conversation_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `recipient_state` ENUM('active','deleted','deleted_ignored') NOT NULL DEFAULT 'active',
  `last_read_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_starred` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`conversation_id`, `user_id`),
  KEY `user_id_last_read` (`user_id`, `last_read_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_conversation_message - Conversation messages
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_conversation_message` (
  `message_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `conversation_id` INT UNSIGNED NOT NULL,
  `message_date` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `attach_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ip_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `embed_metadata` BLOB,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `reactions` BLOB,
  `reaction_users` BLOB,
  PRIMARY KEY (`message_id`),
  KEY `conversation_id_date` (`conversation_id`, `message_date`),
  KEY `user_id_date` (`user_id`, `message_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_conversation_user - User-specific conversation data
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_conversation_user` (
  `conversation_id` INT UNSIGNED NOT NULL,
  `owner_user_id` INT UNSIGNED NOT NULL,
  `is_unread` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `reply_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_date` INT UNSIGNED NOT NULL,
  `last_message_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_message_username` VARCHAR(50) NOT NULL DEFAULT '',
  `is_starred` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`conversation_id`, `owner_user_id`),
  KEY `owner_user_id_last_message` (`owner_user_id`, `last_message_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 7: ALERTS AND NOTIFICATIONS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_user_alert - User alerts/notifications
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_alert` (
  `alert_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `alerted_user_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `username` VARCHAR(50) NOT NULL DEFAULT '',
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `action` VARCHAR(30) NOT NULL,
  `event_date` INT UNSIGNED NOT NULL,
  `view_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `read_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `auto_read` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `extra_data` MEDIUMBLOB NOT NULL,
  `depends_on_addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`alert_id`),
  KEY `alerted_user_view_date` (`alerted_user_id`, `view_date`, `event_date`),
  KEY `alerted_user_read_date` (`alerted_user_id`, `read_date`, `event_date`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `event_date` (`event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_alert_optout - Alert opt-out preferences
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_alert_optout` (
  `user_id` INT UNSIGNED NOT NULL,
  `alert` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`user_id`, `alert`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 8: ATTACHMENTS AND MEDIA
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_attachment - Attachment associations
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_attachment` (
  `attachment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `data_id` INT UNSIGNED NOT NULL,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `attach_date` INT UNSIGNED NOT NULL,
  `temp_hash` VARCHAR(32) NOT NULL DEFAULT '',
  `unassociated` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`attachment_id`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `temp_hash` (`temp_hash`),
  KEY `data_id` (`data_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_attachment_data - Attachment file data
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_attachment_data` (
  `data_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `upload_date` INT UNSIGNED NOT NULL,
  `filename` VARCHAR(250) NOT NULL,
  `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `file_hash` VARCHAR(32) NOT NULL,
  `file_path` VARCHAR(250) NOT NULL DEFAULT '',
  `width` INT UNSIGNED NOT NULL DEFAULT 0,
  `height` INT UNSIGNED NOT NULL DEFAULT 0,
  `thumbnail_width` INT UNSIGNED NOT NULL DEFAULT 0,
  `thumbnail_height` INT UNSIGNED NOT NULL DEFAULT 0,
  `attach_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`data_id`),
  KEY `user_id_upload_date` (`user_id`, `upload_date`),
  KEY `attach_count` (`attach_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_attachment_view - Attachment view tracking
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_attachment_view` (
  `attachment_id` INT UNSIGNED NOT NULL,
  `total` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`attachment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 9: MODERATION SYSTEM
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_warning_definition - Warning type definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_warning_definition` (
  `warning_definition_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `points_default` INT UNSIGNED NOT NULL DEFAULT 1,
  `expiry_type` ENUM('never','days','weeks','months','years') NOT NULL DEFAULT 'never',
  `expiry_default` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `extra_user_group_ids` VARBINARY(255) NOT NULL DEFAULT '',
  `is_editable` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`warning_definition_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_warning_action - Warning action triggers
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_warning_action` (
  `warning_action_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `points` INT UNSIGNED NOT NULL,
  `action` ENUM('ban','discourage','groups') NOT NULL DEFAULT 'ban',
  `action_length_type` ENUM('points','permanent','days','weeks','months','years') NOT NULL DEFAULT 'points',
  `action_length` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `extra_user_group_ids` VARBINARY(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`warning_action_id`),
  UNIQUE KEY `points` (`points`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_warning - User warnings
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_warning` (
  `warning_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `content_title` VARCHAR(255) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `warning_user_id` INT UNSIGNED NOT NULL,
  `warning_date` INT UNSIGNED NOT NULL,
  `warning_definition_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `title` VARCHAR(255) NOT NULL,
  `notes` TEXT NOT NULL,
  `points` INT UNSIGNED NOT NULL DEFAULT 0,
  `expiry_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_expired` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `extra_user_group_ids` VARBINARY(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`warning_id`),
  KEY `user_id_warning_date` (`user_id`, `warning_date`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `expiry_date` (`expiry_date`),
  KEY `is_expired` (`is_expired`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_warning_action_trigger - Triggered warning actions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_warning_action_trigger` (
  `action_trigger_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `warning_action_id` INT UNSIGNED NOT NULL,
  `trigger_points` INT UNSIGNED NOT NULL,
  `action_date` INT UNSIGNED NOT NULL,
  `action` ENUM('ban','discourage','groups') NOT NULL DEFAULT 'ban',
  `min_unban_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`action_trigger_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_ban - User bans
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_ban` (
  `user_id` INT UNSIGNED NOT NULL,
  `ban_user_id` INT UNSIGNED NOT NULL,
  `ban_date` INT UNSIGNED NOT NULL,
  `end_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_reason` VARCHAR(255) NOT NULL DEFAULT '',
  `triggered` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`),
  KEY `end_date` (`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_ban_email - Email bans
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_ban_email` (
  `banned_email` VARCHAR(120) NOT NULL,
  `create_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `create_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `reason` VARCHAR(255) NOT NULL DEFAULT '',
  `last_triggered_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`banned_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_ip_ban - IP address bans
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_ip_ban` (
  `ip` VARCHAR(43) NOT NULL,
  `create_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `create_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `reason` VARCHAR(255) NOT NULL DEFAULT '',
  `last_triggered_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_approval_queue - Content awaiting approval
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_approval_queue` (
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `content_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`content_type`, `content_id`),
  KEY `content_date` (`content_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_deletion_log - Soft deletion log
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_deletion_log` (
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `delete_date` INT UNSIGNED NOT NULL,
  `delete_user_id` INT UNSIGNED NOT NULL,
  `delete_username` VARCHAR(50) NOT NULL,
  `delete_reason` VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`content_type`, `content_id`),
  KEY `delete_date` (`delete_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 10: SEARCH AND INDEXING
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_search_index - Full-text search index
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_search_index` (
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(250) NOT NULL DEFAULT '',
  `message` MEDIUMTEXT NOT NULL,
  `metadata` MEDIUMTEXT NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `item_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `discussion_id` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`content_type`, `content_id`),
  FULLTEXT KEY `title_message` (`title`, `message`),
  KEY `user_id` (`user_id`),
  KEY `item_date` (`item_date`),
  KEY `discussion_id` (`discussion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 11: USER ACTIVITY TRACKING
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_session - User sessions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_session` (
  `session_id` VARBINARY(32) NOT NULL,
  `session_data` MEDIUMBLOB NOT NULL,
  `expiry_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`session_id`),
  KEY `expiry_date` (`expiry_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_session_activity - Current user activity
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_session_activity` (
  `user_id` INT UNSIGNED NOT NULL,
  `unique_key` VARBINARY(16) NOT NULL,
  `ip` VARBINARY(16) NOT NULL DEFAULT '',
  `controller_name` VARCHAR(100) NOT NULL,
  `controller_action` VARCHAR(75) NOT NULL,
  `view_state` ENUM('valid','error') NOT NULL DEFAULT 'valid',
  `params` MEDIUMBLOB NOT NULL,
  `view_date` INT UNSIGNED NOT NULL,
  `robot_key` VARCHAR(25) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`, `unique_key`),
  KEY `view_date` (`view_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_ip - IP address log
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_ip` (
  `ip_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(25) NOT NULL DEFAULT '',
  `ip` VARBINARY(16) NOT NULL,
  `log_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`ip_id`),
  KEY `ip_log_date` (`ip`, `log_date`),
  KEY `user_id_log_date` (`user_id`, `log_date`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `log_date` (`log_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_follow - User following relationships
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_follow` (
  `user_id` INT UNSIGNED NOT NULL,
  `follow_user_id` INT UNSIGNED NOT NULL,
  `follow_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `follow_user_id`),
  KEY `follow_user_id` (`follow_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_ignored - User ignore list
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_ignored` (
  `user_id` INT UNSIGNED NOT NULL,
  `ignored_user_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`user_id`, `ignored_user_id`),
  KEY `ignored_user_id` (`ignored_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_thread_watch - Thread watch subscriptions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_thread_watch` (
  `user_id` INT UNSIGNED NOT NULL,
  `thread_id` INT UNSIGNED NOT NULL,
  `email_subscribe` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `thread_id`),
  KEY `thread_id` (`thread_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_forum_watch - Forum watch subscriptions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_forum_watch` (
  `user_id` INT UNSIGNED NOT NULL,
  `node_id` INT UNSIGNED NOT NULL,
  `notify_on` ENUM('','thread','message') NOT NULL DEFAULT '',
  `send_alert` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `send_email` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `include_children` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `node_id`),
  KEY `node_id` (`node_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 12: TROPHIES AND ACHIEVEMENTS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_trophy - Trophy definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_trophy` (
  `trophy_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trophy_points` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_criteria` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`trophy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_user_trophy - User trophy awards
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_user_trophy` (
  `user_id` INT UNSIGNED NOT NULL,
  `trophy_id` INT UNSIGNED NOT NULL,
  `award_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`user_id`, `trophy_id`),
  KEY `trophy_id` (`trophy_id`),
  KEY `award_date` (`award_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 13: POLLS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_poll - Poll definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_poll` (
  `poll_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `question` VARCHAR(100) NOT NULL,
  `responses` MEDIUMBLOB NOT NULL,
  `voter_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `public_votes` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `max_votes` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `close_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `change_vote` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `view_results_unvoted` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`poll_id`),
  UNIQUE KEY `content_type_id` (`content_type`, `content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_poll_response - Poll response options
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_poll_response` (
  `poll_response_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `poll_id` INT UNSIGNED NOT NULL,
  `response` VARCHAR(100) NOT NULL,
  `response_vote_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `voters` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`poll_response_id`),
  KEY `poll_id` (`poll_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_poll_vote - Individual poll votes
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_poll_vote` (
  `user_id` INT UNSIGNED NOT NULL,
  `poll_response_id` INT UNSIGNED NOT NULL,
  `poll_id` INT UNSIGNED NOT NULL,
  `vote_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`, `poll_response_id`),
  KEY `poll_id` (`poll_id`),
  KEY `poll_response_id` (`poll_response_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 14: TAGS AND BOOKMARKS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_tag - Tag definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_tag` (
  `tag_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tag` VARCHAR(100) NOT NULL,
  `tag_url` VARCHAR(100) NOT NULL,
  `use_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_use_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `permanent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`tag_id`),
  UNIQUE KEY `tag` (`tag`),
  KEY `tag_url` (`tag_url`),
  KEY `use_count` (`use_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_tag_content - Tag-content associations
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_tag_content` (
  `tag_content_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `tag_id` INT UNSIGNED NOT NULL,
  `add_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `add_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `visible` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `content_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`tag_content_id`),
  UNIQUE KEY `content_type_id_tag` (`content_type`, `content_id`, `tag_id`),
  KEY `tag_id_content_date` (`tag_id`, `content_date`),
  KEY `content_date` (`content_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_bookmark_item - User bookmarks
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_bookmark_item` (
  `bookmark_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `bookmark_date` INT UNSIGNED NOT NULL,
  `message` VARCHAR(140) NOT NULL DEFAULT '',
  `labels` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`bookmark_id`),
  UNIQUE KEY `user_content` (`user_id`, `content_type`, `content_id`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `bookmark_date` (`bookmark_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_bookmark_label - Bookmark label definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_bookmark_label` (
  `label_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `label` VARCHAR(50) NOT NULL,
  `use_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_use_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`label_id`),
  UNIQUE KEY `user_label` (`user_id`, `label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_bookmark_label_use - Bookmark-label associations
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_bookmark_label_use` (
  `bookmark_id` INT UNSIGNED NOT NULL,
  `label_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`bookmark_id`, `label_id`),
  KEY `label_id` (`label_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 15: REPORTS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_report - Content reports
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_report` (
  `report_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `content_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `content_info` MEDIUMBLOB NOT NULL,
  `first_report_date` INT UNSIGNED NOT NULL,
  `report_state` ENUM('open','assigned','resolved','rejected') NOT NULL DEFAULT 'open',
  `assigned_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `comment_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_modified_date` INT UNSIGNED NOT NULL,
  `last_modified_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_modified_username` VARCHAR(50) NOT NULL DEFAULT '',
  `report_count` INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`report_id`),
  UNIQUE KEY `content_type_id` (`content_type`, `content_id`),
  KEY `report_state_last_modified` (`report_state`, `last_modified_date`),
  KEY `assigned_user_id` (`assigned_user_id`),
  KEY `content_user_id` (`content_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_report_comment - Report comments
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_report_comment` (
  `report_comment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` INT UNSIGNED NOT NULL,
  `comment_date` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `state_change` VARCHAR(25) NOT NULL DEFAULT '',
  `is_report` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`report_comment_id`),
  KEY `report_id_date` (`report_id`, `comment_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 16: DRAFTS AND PROFILE POSTS
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_draft - Content drafts
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_draft` (
  `draft_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `draft_key` VARCHAR(75) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `last_update` INT UNSIGNED NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `extra_data` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`draft_id`),
  UNIQUE KEY `draft_key_user` (`draft_key`, `user_id`),
  KEY `last_update` (`last_update`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_profile_post - Profile wall posts
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_profile_post` (
  `profile_post_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `profile_user_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `post_date` INT UNSIGNED NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `ip_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_state` ENUM('visible','moderated','deleted') NOT NULL DEFAULT 'visible',
  `attach_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `warning_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `warning_message` VARCHAR(255) NOT NULL DEFAULT '',
  `comment_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `first_comment_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_comment_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `latest_comment_ids` BLOB NOT NULL,
  `embed_metadata` BLOB,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `reactions` BLOB,
  `reaction_users` BLOB,
  PRIMARY KEY (`profile_post_id`),
  KEY `profile_user_id_post_date` (`profile_user_id`, `post_date`),
  KEY `user_id_post_date` (`user_id`, `post_date`),
  KEY `post_date` (`post_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_profile_post_comment - Profile post comments
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_profile_post_comment` (
  `profile_post_comment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `profile_post_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `comment_date` INT UNSIGNED NOT NULL,
  `message` MEDIUMTEXT NOT NULL,
  `ip_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `message_state` ENUM('visible','moderated','deleted') NOT NULL DEFAULT 'visible',
  `attach_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `warning_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `warning_message` VARCHAR(255) NOT NULL DEFAULT '',
  `embed_metadata` BLOB,
  `reaction_score` INT NOT NULL DEFAULT 0,
  `reactions` BLOB,
  `reaction_users` BLOB,
  PRIMARY KEY (`profile_post_comment_id`),
  KEY `profile_post_id_date` (`profile_post_id`, `comment_date`),
  KEY `user_id_date` (`user_id`, `comment_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 17: ADMIN AND LOGGING
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_admin_log - Administrator action log
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_admin_log` (
  `admin_log_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `ip_address` VARBINARY(16) NOT NULL DEFAULT '',
  `request_date` INT UNSIGNED NOT NULL,
  `request_url` TEXT NOT NULL,
  `request_data` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`admin_log_id`),
  KEY `request_date` (`request_date`),
  KEY `user_id_date` (`user_id`, `request_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_moderator_log - Moderator action log
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_moderator_log` (
  `moderator_log_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_date` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `ip_address` VARBINARY(16) NOT NULL DEFAULT '',
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `content_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `content_username` VARCHAR(50) NOT NULL DEFAULT '',
  `content_title` VARCHAR(150) NOT NULL DEFAULT '',
  `content_url` TEXT NOT NULL,
  `discussion_content_type` VARCHAR(25) NOT NULL DEFAULT '',
  `discussion_content_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `action` VARCHAR(25) NOT NULL,
  `action_params` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`moderator_log_id`),
  KEY `log_date` (`log_date`),
  KEY `content_type_id` (`content_type`, `content_id`),
  KEY `user_id_date` (`user_id`, `log_date`),
  KEY `discussion_content` (`discussion_content_type`, `discussion_content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_login_attempt - Login attempt tracking
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_login_attempt` (
  `attempt_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(60) NOT NULL,
  `ip_address` VARBINARY(16) NOT NULL,
  `attempt_date` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`attempt_id`),
  KEY `login_ip_date` (`login`, `ip_address`, `attempt_date`),
  KEY `ip_date` (`ip_address`, `attempt_date`),
  KEY `attempt_date` (`attempt_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_spam_trigger_log - Spam detection log
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_spam_trigger_log` (
  `trigger_log_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` VARCHAR(25) NOT NULL,
  `content_id` INT UNSIGNED DEFAULT NULL,
  `log_date` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `ip_address` VARBINARY(16) NOT NULL DEFAULT '',
  `result` VARCHAR(25) NOT NULL,
  `details` MEDIUMBLOB NOT NULL,
  `request_state` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`trigger_log_id`),
  KEY `log_date` (`log_date`),
  KEY `content_type_id` (`content_type`, `content_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 18: SYSTEM TABLES
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Table: xf_option - System options/settings
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_option` (
  `option_id` VARBINARY(50) NOT NULL,
  `option_value` MEDIUMBLOB NOT NULL,
  `default_value` MEDIUMBLOB NOT NULL,
  `edit_format` VARCHAR(25) NOT NULL DEFAULT 'textbox',
  `edit_format_params` TEXT NOT NULL,
  `data_type` VARCHAR(25) NOT NULL DEFAULT 'string',
  `sub_options` TEXT NOT NULL,
  `validation_class` VARCHAR(100) NOT NULL DEFAULT '',
  `validation_method` VARCHAR(75) NOT NULL DEFAULT '',
  `advanced` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_language - Language definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_language` (
  `language_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `parent_list` VARBINARY(100) NOT NULL,
  `title` VARCHAR(50) NOT NULL,
  `date_format` VARCHAR(30) NOT NULL DEFAULT 'M j, Y',
  `time_format` VARCHAR(15) NOT NULL DEFAULT 'g:i A',
  `currency_format` VARCHAR(30) NOT NULL DEFAULT '{symbol}{value}',
  `decimal_point` VARCHAR(1) NOT NULL DEFAULT '.',
  `thousands_separator` VARCHAR(1) NOT NULL DEFAULT ',',
  `text_direction` VARCHAR(3) NOT NULL DEFAULT 'LTR',
  `language_code` VARCHAR(25) NOT NULL DEFAULT '',
  `user_selectable` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`language_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_phrase - Language phrases
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_phrase` (
  `phrase_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `language_id` INT UNSIGNED NOT NULL,
  `title` VARBINARY(100) NOT NULL,
  `phrase_text` MEDIUMTEXT NOT NULL,
  `global_cache` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  `version_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `version_string` VARCHAR(30) NOT NULL DEFAULT '',
  PRIMARY KEY (`phrase_id`),
  UNIQUE KEY `language_title` (`language_id`, `title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_style - Style/theme definitions
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_style` (
  `style_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `parent_list` VARBINARY(100) NOT NULL,
  `title` VARCHAR(50) NOT NULL,
  `description` VARCHAR(100) NOT NULL DEFAULT '',
  `properties` MEDIUMBLOB NOT NULL,
  `assets` MEDIUMBLOB NOT NULL,
  `effective_assets` MEDIUMBLOB NOT NULL,
  `last_modified_date` INT UNSIGNED NOT NULL DEFAULT 0,
  `user_selectable` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `designer_mode` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`style_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_template - Templates
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_template` (
  `template_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` VARBINARY(20) NOT NULL,
  `title` VARBINARY(100) NOT NULL,
  `style_id` INT UNSIGNED NOT NULL,
  `template` MEDIUMTEXT NOT NULL,
  `template_parsed` MEDIUMBLOB NOT NULL,
  `addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  `version_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `version_string` VARCHAR(30) NOT NULL DEFAULT '',
  `last_edit_date` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`template_id`),
  UNIQUE KEY `type_title_style` (`type`, `title`, `style_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_cron_entry - Scheduled tasks
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_cron_entry` (
  `entry_id` VARBINARY(50) NOT NULL,
  `cron_class` VARCHAR(100) NOT NULL,
  `cron_method` VARCHAR(75) NOT NULL,
  `run_rules` MEDIUMBLOB NOT NULL,
  `active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `next_run` INT UNSIGNED NOT NULL DEFAULT 0,
  `addon_id` VARBINARY(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`entry_id`),
  KEY `next_run` (`next_run`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_addon - Installed add-ons
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_addon` (
  `addon_id` VARBINARY(50) NOT NULL,
  `title` VARCHAR(75) NOT NULL,
  `version_string` VARCHAR(30) NOT NULL DEFAULT '',
  `version_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `json_hash` VARCHAR(64) NOT NULL DEFAULT '',
  `active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_legacy` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_processing` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `last_pending_action` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`addon_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_data_registry - Key-value data store
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_data_registry` (
  `data_key` VARBINARY(50) NOT NULL,
  `data_value` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`data_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: xf_file_check - File integrity checks
-- -----------------------------------------------------------------------------
CREATE TABLE `xf_file_check` (
  `check_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `check_date` INT UNSIGNED NOT NULL,
  `check_state` ENUM('pending','success','failure') NOT NULL DEFAULT 'pending',
  `check_hash` VARCHAR(64) NOT NULL DEFAULT '',
  `total_missing` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_inconsistent` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_checked` INT UNSIGNED NOT NULL DEFAULT 0,
  `results` MEDIUMBLOB NOT NULL,
  PRIMARY KEY (`check_id`),
  KEY `check_date` (`check_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SECTION 19: INITIAL DATA
-- ============================================================================

-- -----------------------------------------------------------------------------
-- Default User Groups
-- -----------------------------------------------------------------------------
INSERT INTO `xf_user_group` (`user_group_id`, `title`, `display_style_priority`, `username_css`, `user_title`, `banner_css_class`, `banner_text`) VALUES
(1, 'Unregistered / Unconfirmed', 0, '', '', '', ''),
(2, 'Registered', 0, '', '', '', ''),
(3, 'Administrative', 1000, 'color: #800000; font-weight: bold;', 'Administrator', 'userBanner userBanner--red', 'Staff'),
(4, 'Moderating', 900, 'color: #008000; font-weight: bold;', 'Moderator', 'userBanner userBanner--green', 'Staff');

-- -----------------------------------------------------------------------------
-- Default Reactions
-- -----------------------------------------------------------------------------
INSERT INTO `xf_reaction` (`reaction_id`, `text_color`, `display_order`, `reaction_score`, `active`, `sprite_mode`, `sprite_params`, `image_url`, `image_url_2x`) VALUES
(1, '', 10, 1, 1, 1, '', '', ''),
(2, '', 20, 1, 1, 1, '', '', ''),
(3, '', 30, 0, 1, 1, '', '', ''),
(4, '', 40, 0, 1, 1, '', '', ''),
(5, '', 50, 0, 1, 1, '', '', ''),
(6, '', 60, -1, 1, 1, '', '', '');

-- -----------------------------------------------------------------------------
-- Default Language
-- -----------------------------------------------------------------------------
INSERT INTO `xf_language` (`language_id`, `parent_id`, `parent_list`, `title`, `date_format`, `time_format`, `currency_format`, `decimal_point`, `thousands_separator`, `text_direction`, `language_code`, `user_selectable`) VALUES
(1, 0, '', 'English (US)', 'M j, Y', 'g:i A', '{symbol}{value}', '.', ',', 'LTR', 'en-US', 1);

-- -----------------------------------------------------------------------------
-- Default Style
-- -----------------------------------------------------------------------------
INSERT INTO `xf_style` (`style_id`, `parent_id`, `parent_list`, `title`, `description`, `properties`, `assets`, `effective_assets`, `last_modified_date`, `user_selectable`, `designer_mode`) VALUES
(1, 0, '', 'Default Style', 'The default forum style', '', '', '', UNIX_TIMESTAMP(), 1, 0);

-- -----------------------------------------------------------------------------
-- Default Permission Combination (for guests)
-- -----------------------------------------------------------------------------
INSERT INTO `xf_permission_combination` (`permission_combination_id`, `user_id`, `user_group_list`, `cache_value`) VALUES
(1, 0, '1', '');

-- -----------------------------------------------------------------------------
-- Default System Options
-- -----------------------------------------------------------------------------
INSERT INTO `xf_option` (`option_id`, `option_value`, `default_value`, `edit_format`, `edit_format_params`, `data_type`, `sub_options`, `validation_class`, `validation_method`, `advanced`, `addon_id`) VALUES
('boardTitle', 's:8:\"My Forum\";', 's:8:\"My Forum\";', 'textbox', '', 'string', '', '', '', 0, ''),
('boardDescription', 's:25:\"A XenForo-style community\";', 's:25:\"A XenForo-style community\";', 'textbox', '', 'string', '', '', '', 0, ''),
('boardUrl', 's:21:\"http://localhost/forum\";', 's:21:\"http://localhost/forum\";', 'textbox', '', 'string', '', '', '', 0, ''),
('contactEmailAddress', 's:17:\"admin@example.com\";', 's:17:\"admin@example.com\";', 'textbox', '', 'string', '', '', '', 0, ''),
('defaultLanguageId', 'i:1;', 'i:1;', 'spinbox', '', 'unsigned_integer', '', '', '', 0, ''),
('defaultStyleId', 'i:1;', 'i:1;', 'spinbox', '', 'unsigned_integer', '', '', '', 0, ''),
('registrationDefaults', 'a:0:{}', 'a:0:{}', 'callback', '', 'array', '', '', '', 0, ''),
('guestTimeZone', 's:3:\"UTC\";', 's:3:\"UTC\";', 'textbox', '', 'string', '', '', '', 0, ''),
('useFriendlyUrls', 'b:0;', 'b:0;', 'onoff', '', 'boolean', '', '', '', 0, ''),
('enableNewsFeed', 'b:1;', 'b:1;', 'onoff', '', 'boolean', '', '', '', 0, '');

-- -----------------------------------------------------------------------------
-- Default Forum Structure
-- -----------------------------------------------------------------------------
INSERT INTO `xf_node` (`node_id`, `title`, `description`, `node_name`, `node_type_id`, `parent_node_id`, `display_order`, `display_in_list`, `lft`, `rgt`, `depth`, `style_id`, `effective_style_id`, `breadcrumb_data`, `navigation_id`, `effective_navigation_id`) VALUES
(1, 'Main Category', 'This is the main category', 'main-category', 'Category', 0, 1, 1, 1, 4, 0, 0, 0, '', '', ''),
(2, 'General Discussion', 'Discuss anything and everything here', 'general-discussion', 'Forum', 1, 1, 1, 2, 3, 1, 0, 0, '', '', '');

INSERT INTO `xf_category` (`node_id`) VALUES (1);

INSERT INTO `xf_forum` (`node_id`, `discussion_count`, `message_count`, `last_post_id`, `last_post_date`, `last_post_user_id`, `last_post_username`, `last_thread_id`, `last_thread_title`, `last_thread_prefix_id`, `forum_type_id`, `type_config`, `moderate_threads`, `moderate_replies`, `allow_posting`, `count_messages`, `find_new`, `allowed_watch_notifications`, `default_sort_order`, `default_sort_direction`, `list_date_limit_days`, `default_prefix_id`, `require_prefix`, `min_tags`, `allow_index`, `index_criteria`) VALUES
(2, 0, 0, 0, 0, 0, '', 0, '', 0, 'discussion', '', 0, 0, 1, 1, 1, 'all', 'last_post_date', 'desc', 0, 0, 0, 0, 'allow', '');

-- ============================================================================
-- FINALIZATION
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 1;

-- End of XenForo-style Forum Database Schema
