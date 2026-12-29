SET NAMES utf8mb4;

INSERT INTO activity_types (name) VALUES
    ('Découverte de la Lune'),
    ('Observation des planètes'),
    ('Astrophotographie'),
    ('Atelier enfants');

INSERT INTO tags (name) VALUES
    ('Famille'),
    ('Débutant'),
    ('Soirée'),
    ('Photo'),
    ('Enfants'),
    ('Planètes'),
    ('Lune');

INSERT INTO sessions (title, description, session_date, start_time, duration, capacity, price, level, minimum_age, equipment, visual, type_id) VALUES
    ('La Lune en gros plan', 'Observation des cratères et des mers lunaires au télescope.', '2027-01-10', '20:30:00', 90, 20, 12.00, 'beginner', 8, 'Télescope et cartes du ciel', '🌙', 1),
    ('Saturne et ses anneaux', 'Repérage de Saturne et de ses anneaux avec un télescope.', '2027-01-17', '21:00:00', 120, 16, 15.00, 'intermediate', 10, 'Télescope et laser de pointage', '🪐', 2),
    ('Photographier la Lune', 'Atelier pour photographier la Lune avec un smartphone ou un appareil.', '2027-01-24', '20:00:00', 150, 10, 25.00, 'advanced', 14, 'Adaptateur photo et trépied', '📷', 3),
    ('Le ciel des petits', 'Atelier ludique pour découvrir les constellations.', '2027-01-31', '18:30:00', 60, 12, 8.00, 'beginner', 6, 'Lampes rouges et cartes illustrées', '🧒', 4),
    ('Jupiter et ses lunes', 'Observation de Jupiter et de ses quatre lunes galiléennes.', '2027-02-07', '21:15:00', 100, 2, 15.00, 'beginner', 8, 'Télescope', '🪐', 2),
    ('Nuit des étoiles filantes', 'Observation guidée du ciel profond et des constellations.', '2027-02-14', '22:00:00', 120, 18, 10.00, 'beginner', 8, 'Couvertures et cartes du ciel', '✨', 1);

INSERT INTO session_tag (session_id, tag_id) VALUES
    (1, 1), (1, 2), (1, 3), (1, 7),
    (2, 3), (2, 6),
    (3, 4), (3, 7),
    (4, 1), (4, 5),
    (5, 2), (5, 6),
    (6, 2), (6, 3);

INSERT INTO users (name, email, password, role, is_active) VALUES
    ('Admin AstroNight', 'zoe.m@example.net', '$2y$10$eYHL46404qw412f4kutWie1ftSXYV/JyeliUyVnRkhoxkvK5p3lve', 'admin', 1),
    ('Léa Martin', 'zara.m@example.net', '$2y$10$tysAykUuW10jmgqYzCPoiOG3kTxRT8yifXS0yIBPfHRoGXD0G8D.m', 'visitor', 1);
