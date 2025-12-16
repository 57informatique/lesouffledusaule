CREATE TABLE base_modules (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  technical_name VARCHAR(100) NOT NULL,
  label VARCHAR(150) NOT NULL,
  type ENUM('header','hero','section','block','ecommerce') NOT NULL DEFAULT 'section',
  description TEXT NULL,
  file_path VARCHAR(255) NOT NULL,
  edit_file_path VARCHAR(255) DEFAULT NULL,
  default_json LONGTEXT NULL,
  is_default TINYINT(1) NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO base_modules (technical_name,label,type,file_path,description) VALUES
('module_header_topbar','Header topbar','header','/master/modules/module_header_topbar.php','Menu fin en haut, logo à gauche'),
('module_hero_slideshow','Hero slideshow','hero','/master/modules/module_hero_slideshow.php','Diaporama fullscreen'),
('module_section_2cols','Section 2 colonnes','section','/master/modules/module_section_2cols.php','Bloc texte + média.'),
('module_pricing','Section tarifs','section','/master/modules/module_pricing.php','3 colonnes de prix.');
