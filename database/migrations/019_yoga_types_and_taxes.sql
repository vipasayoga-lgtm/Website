-- ============================================================================
-- Migration 019: Yoga Types (with pricing & full class details) and Taxes
-- ============================================================================

CREATE TABLE IF NOT EXISTS yoga_types (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NULL,
    description TEXT NULL,
    details TEXT NULL,
    duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
    level VARCHAR(60) NOT NULL DEFAULT 'All Levels',
    session_format VARCHAR(80) NOT NULL DEFAULT 'Live 1:1 / Group',
    price DECIMAL(10,2) NOT NULL DEFAULT 1000.00,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    image_path VARCHAR(255) NULL,
    image_position VARCHAR(40) NOT NULL DEFAULT 'center 25%',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_yoga_types_active (is_active, sort_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS taxes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    tax_type ENUM('percent','flat') NOT NULL DEFAULT 'percent',
    rate DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_taxes_active (is_active, sort_order)
) ENGINE=InnoDB;

INSERT IGNORE INTO yoga_types (slug, name, tagline, description, details, duration_minutes, level, session_format, price, currency, image_path, image_position, is_active, sort_order) VALUES
('regular-yoga', 'Regular Yoga', 'Foundation - Strength & Breath', 'A well-rounded practice combining strength, flexibility and breath - the foundation for everything else.', 'Includes guided pranayama, foundational asanas, posture alignment, and mindful relaxation suitable for daily consistency.', 60, 'All Levels', 'Live 1:1 / Group', 1000.00, 'INR', '/assets/img/client/pose-side-stretch.webp', 'center 20%', 1, 1),
('womens-wellness', 'Women''s Wellness', 'Hormonal Balance & Vitality', 'Practice tailored to the rhythms of a woman''s body - hormonal balance, energy, and stress relief.', 'Focused on pelvic health, endocrine support, cyclical energy alignment, and gentle restorative breathwork.', 60, 'All Levels', 'Live 1:1 / Group', 1200.00, 'INR', '/assets/img/client/about-journey.webp', 'center 20%', 1, 2),
('mat-pilates', 'Mat Pilates', 'Core Strength & Control', 'Core-focused, controlled movement on the mat - building real strength with no special equipment.', 'Targets deep core stabilizers, spinal mobility, posture endurance, and controlled breath synchronization.', 60, 'Beginner to Intermediate', 'Live 1:1 / Group', 1200.00, 'INR', '/assets/img/client/pose-boat-balcony.webp', 'center 30%', 1, 3),
('private-session', 'Private Session', '1:1 Personalized Guidance', 'One-on-one attention, fully tailored to your goals, pace, and comfort level.', 'Custom-built class sequence adapted in real time to your body, health assessment, and personal practice goals.', 60, 'Personalized', 'Live 1:1 Private', 1500.00, 'INR', '/assets/img/client/philosophy-meditation.webp', 'center 20%', 1, 4),
('face-yoga', 'Face Yoga', 'Natural Lift & Tension Release', 'Gentle facial exercises and massage techniques to relax tension and support natural radiance.', 'Combines facial muscle toning, lymphatic drainage massage, jaw tension release, and mindful breathing.', 45, 'All Levels', 'Live 1:1 / Group', 800.00, 'INR', '/assets/img/programs/face-yoga.webp', 'center 15%', 1, 5),
('prenatal-yoga', 'Prenatal Yoga', 'Safe Pregnancy Practice', 'Safe, trimester-aware sequences that keep you strong and comfortable through pregnancy.', 'Gentle hip openers, pelvic floor awareness, back-pain relief, and calming labor-preparation breathwork.', 60, 'Expecting Mothers', 'Live 1:1 / Group', 1400.00, 'INR', '/assets/img/programs/prenatal-yoga.webp', 'center 20%', 1, 6),
('preconception-yoga', 'Preconception Yoga', 'Fertility & Nervous System Calm', 'Calming, fertility-supportive practice for those preparing for the journey ahead.', 'Restorative postures, stress-hormone reduction, pelvic circulation, and deep guided pranayama.', 60, 'All Levels', 'Live 1:1 / Group', 1300.00, 'INR', '/assets/img/programs/preconception-yoga.webp', 'center 15%', 1, 7),
('kids-yoga', 'Kids Yoga', 'Playful Movement & Focus', 'Playful, imaginative sessions that introduce children to movement, focus, and calm.', 'Age-friendly poses, balance games, breathing stories, and concentration exercises designed for children.', 45, 'Kids (Ages 5-14)', 'Live 1:1 / Group', 700.00, 'INR', '/assets/img/programs/kids-yoga.webp', 'center 20%', 1, 8),
('postnatal-yoga', 'Postnatal Yoga', 'Gentle Postpartum Recovery', 'Gentle, recovery-focused practice to rebuild strength and ease back into movement after birth.', 'Safe core reconnection, diastasis-aware movement, shoulder/neck relief, and restorative relaxation.', 60, 'New Mothers', 'Live 1:1 / Group', 1400.00, 'INR', '/assets/img/programs/postnatal-yoga.webp', 'center 20%', 1, 9),
('yoga-therapy', 'Yoga Therapy', 'Targeted Therapeutic Recovery', 'Gentle, therapeutic sequences shaped around specific injuries, conditions, or recovery goals.', 'Individualized therapeutic protocol addressing chronic pain, stiffness, stress recovery, or rehabilitation.', 60, 'Therapeutic / All Levels', 'Live 1:1 Guided', 1600.00, 'INR', '/assets/img/programs/yoga-therapy.webp', 'center 20%', 1, 10);

INSERT INTO taxes (name, tax_type, rate, description, is_active, sort_order)
SELECT 'Platform Tax (GST)', 'percent', COALESCE((SELECT CAST(setting_value AS DECIMAL(10,2)) FROM settings WHERE setting_key = 'tax_percent' LIMIT 1), 5.00), 'Standard platform GST applied to session bookings', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM taxes);

ALTER TABLE bookings
    ADD COLUMN yoga_type_id BIGINT UNSIGNED NULL AFTER package_id,
    ADD COLUMN yoga_type_name VARCHAR(150) NULL AFTER yoga_type_id,
    ADD COLUMN yoga_type_price DECIMAL(10,2) NULL AFTER yoga_type_name,
    ADD COLUMN tax_breakdown JSON NULL AFTER tax_amount;
