-- ksf_FA_Quote: quote table

CREATE TABLE IF NOT EXISTS `0_ksf_crm_quotes` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `quote_number` VARCHAR(50)  NOT NULL DEFAULT '',
  `quote_status` VARCHAR(30)  NOT NULL DEFAULT 'draft',
  `amount`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  `valid_until`  DATE         NULL,
  `customer_id`  INT(11)      NOT NULL DEFAULT 0,
  `contact_id`   INT(11)      NOT NULL DEFAULT 0,
  `description`  TEXT,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quote_status` (`quote_status`),
  KEY `idx_customer_id` (`customer_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
