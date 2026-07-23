CREATE DATABASE IF NOT EXISTS voyatur_cms
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE voyatur_cms;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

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
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    icon VARCHAR(80) NOT NULL DEFAULT 'circle',
    description TEXT NOT NULL,
    link VARCHAR(255) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    target ENUM('_self','_blank') NOT NULL DEFAULT '_self',
    sort_order INT NOT NULL DEFAULT 0,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (title, icon, description, link, sort_order, is_published)
SELECT * FROM (
    SELECT 'Passagens aéreas','plane','Busca das melhores opções de voos, horários e conexões para o seu roteiro.','',10,1 UNION ALL
    SELECT 'Hospedagens','hotel','Hotéis, resorts e pousadas selecionados de acordo com o perfil da viagem.','',20,1 UNION ALL
    SELECT 'Pacotes completos','luggage','Viagens com aéreo, hospedagem, transfer, passeios e assistência.','',30,1 UNION ALL
    SELECT 'Seguro viagem','shield-check','Mais tranquilidade para viajar com proteção e suporte quando precisar.','',40,1 UNION ALL
    SELECT 'Transfers','car-taxi-front','Deslocamentos organizados para facilitar sua chegada e saída do destino.','',50,1 UNION ALL
    SELECT 'Viagens internacionais','globe','Roteiros para Europa, América do Sul, Caribe, Estados Unidos e muito mais.','',60,1 UNION ALL
    SELECT 'Passeios e ingressos','ticket','Experiências selecionadas para você aproveitar melhor cada destino.','',70,1 UNION ALL
    SELECT 'Consultoria personalizada','messages-square','Orientação para escolher a viagem que combina com você, sua família ou grupo.','',80,1
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM services LIMIT 1);

INSERT INTO menu_items (label, url, target, sort_order, is_visible)
SELECT * FROM (
    SELECT 'Sobre','#sobre','_self',10,1 UNION ALL
    SELECT 'Destinos','#destinos','_self',20,1 UNION ALL
    SELECT 'Serviços','#servicos','_self',30,1 UNION ALL
    SELECT 'Grupos de Viagens','https://viajecomelas.com.br/','_blank',40,1 UNION ALL
    SELECT 'Social','#instagram','_self',50,1 UNION ALL
    SELECT 'Blog','blog.html','_self',60,1 UNION ALL
    SELECT 'Contato','#contato','_self',70,1
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM menu_items LIMIT 1);

INSERT INTO settings (setting_key, setting_value) VALUES
('about_eyebrow','Sobre a Voyatur'),
('about_title','Cuidamos da sua viagem do início ao fim.'),
('about_text_1','A Voyatur Turismo é uma agência feita para quem busca segurança, praticidade e uma experiência mais leve na hora de viajar.'),
('about_text_2','Nosso trabalho é entender o seu perfil, indicar as melhores opções e organizar cada detalhe para que você aproveite o destino sem preocupações.'),
('about_item_1','Atendimento humano, próximo e personalizado.'),
('about_item_2','Pacotes completos para viagens nacionais e internacionais.'),
('about_item_3','Suporte antes, durante e depois da viagem.'),
('destinations_eyebrow','Inspire-se'),
('destinations_title','Destinos que combinam com o seu momento.'),
('destinations_text','Praia, neve, natureza, cultura, descanso ou aventura. A Voyatur te ajuda a escolher o roteiro ideal.'),
('services_eyebrow','O que fazemos'),
('services_title','Tudo que sua viagem precisa em um só lugar.'),
('services_text','Da escolha do destino ao embarque, reunimos as principais soluções para deixar sua experiência mais simples e segura.'),
('steps_eyebrow','Como funciona'),
('steps_title','Seu roteiro em poucos passos.'),
('steps_text','Um processo simples, elegante e pensado para deixar tudo mais leve.'),
('step_1_title','Você conta seu desejo'),
('step_1_text','Destino, datas, quantidade de pessoas, estilo de viagem e orçamento aproximado.'),
('step_2_title','Nós montamos as opções'),
('step_2_text','Selecionamos alternativas com boa logística, hospedagens adequadas e valores claros.'),
('step_3_title','Você viaja com suporte'),
('step_3_text','Após a contratação, seguimos acompanhando tudo para que sua experiência seja tranquila.'),
('social_eyebrow','Instagram'),
('social_title','Veja a Voyatur em movimento.'),
('social_text','Destinos, experiências, dicas e inspirações direto do nosso Instagram.'),
('lightwidget_url','//lightwidget.com/widgets/343f7e0203f9518e84004fc584b8a8ed.html'),
('cta_title','Pronto para tirar sua próxima viagem do papel?'),
('cta_text','Fale com a Voyatur Turismo e receba um atendimento personalizado para encontrar a melhor experiência para você.'),
('footer_title','Vamos planejar sua próxima viagem?'),
('footer_text','Viagens nacionais e internacionais com atendimento próximo, experiências personalizadas e suporte em cada etapa.'),
('footer_button_text','Fale com a gente'),
('instagram_handle','@voyaturturismooficial'),
('maps_embed_url','https://www.google.com/maps?q=Agrega%20Coworking%20Uberaba&output=embed'),
('copyright_text','Todos os direitos reservados.')
ON DUPLICATE KEY UPDATE setting_value = setting_value;
