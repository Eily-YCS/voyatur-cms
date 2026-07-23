CREATE TABLE IF NOT EXISTS destinations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(190) NOT NULL UNIQUE,
    category VARCHAR(100) DEFAULT '',
    short_description TEXT NOT NULL,
    description LONGTEXT NULL,
    price VARCHAR(100) DEFAULT '',
    image VARCHAR(255) NOT NULL,
    button_text VARCHAR(100) DEFAULT 'Solicitar orçamento',
    button_link VARCHAR(255) DEFAULT '',
    is_featured TINYINT(1) NOT NULL DEFAULT 1,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_destinations_public (is_published, is_featured, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO destinations
(title, slug, category, short_description, description, price, image, button_text, button_link, is_featured, is_published, sort_order)
VALUES
('Paris', 'paris', 'Internacional', 'Clássica, romântica e cheia de experiências inesquecíveis.', '', '', 'img/paris.jpg', 'Solicitar orçamento', '', 1, 1, 10),
('Bariloche', 'bariloche', 'Neve e paisagens', 'Perfeito para viver dias charmosos entre montanhas e lagos.', '', '', 'img/bariloche.jpg', 'Solicitar orçamento', '', 1, 1, 20),
('Nordeste', 'nordeste', 'Brasil', 'Sol, mar, descanso e cenários que parecem cartão-postal.', '', '', 'img/nordeste.jpg', 'Solicitar orçamento', '', 1, 1, 30),
('Bonito', 'bonito', 'Ecoturismo', 'Natureza preservada, águas cristalinas e experiências únicas.', '', '', 'img/bonito.jpg', 'Solicitar orçamento', '', 1, 1, 40),
('Europa', 'europa', 'Roteiros especiais', 'Cidades históricas, gastronomia e viagens sob medida.', '', '', 'img/londres.jpg', 'Solicitar orçamento', '', 1, 1, 50),
('Gramado', 'gramado', 'Serra Gaúcha', 'Clima aconchegante, gastronomia e experiências perfeitas para famílias e casais.', '', '', 'img/gramado.png', 'Solicitar orçamento', '', 1, 1, 60),
('Maldivas', 'maldivas', 'Viagem luxuosa', 'Águas cristalinas, resorts exclusivos e cenários que parecem irreais.', '', '', 'img/maldivas.jpg', 'Solicitar orçamento', '', 1, 1, 70);
