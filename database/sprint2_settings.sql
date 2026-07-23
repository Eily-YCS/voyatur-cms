USE voyatur_cms;

CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Voyatur Turismo'),
('hero_title', 'Explore o mundo com a Voyatur!'),
('hero_subtitle', 'Roteiros personalizados, atendimento exclusivo e experiências cuidadosamente planejadas para você.'),
('hero_button_text', 'Solicitar orçamento'),
('hero_button_link', 'https://wa.me/553492654284'),
('instagram_url', 'https://www.instagram.com/voyaturturismooficial/'),
('whatsapp_number', '553492654284'),
('contact_email', 'atendimentovoyatur@gmail.com'),
('contact_phone', '(34) 9265-4284'),
('address', 'Av. Santos Dumont, 2924 — Uberaba, Minas Gerais'),
('viaje_com_elas_url', 'https://viajecomelas.com.br/')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
