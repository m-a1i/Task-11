USE salon_cms;

CREATE TABLE IF NOT EXISTS `services` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `image_url` TEXT NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed the database with the core operational services requested in the documentation
INSERT INTO `services` (`title`, `description`, `image_url`, `category`) VALUES
('Luxury Hair Sculpting', 'Expert precision cuts, customized coloring treatments, and signature structural styling tailored for your personal identity.', 'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=600&q=80', 'Hair'),
('Elite Rejuvenation Facial', 'Dermatological skin treatments utilizing therapeutic premium products to restore deep cellular hydration and natural glow.', 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=600&q=80', 'Skin'),
('Spa Manicure & Nail Art', 'Complete structural nail shaping, advanced cuticle care, and custom creative aesthetic polish art designs.', 'https://images.unsplash.com/photo-1604654894610-df490651e56c?auto=format&fit=crop&w=600&q=80', 'Nails'),
('Premium Pedicure Therapy', 'Relaxing mineral foot bath, rigorous massage treatments, exfoliation procedures, and premium aesthetic maintenance.', 'https://images.unsplash.com/photo-1519415510236-8a51690434b8?auto=format&fit=crop&w=600&q=80', 'Nails');
