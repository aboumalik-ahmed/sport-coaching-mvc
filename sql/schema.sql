-- ============================================
-- SCHÉMA POSTGRESQL - Sport & Coaching
-- ============================================

DROP DATABASE IF EXISTS sport_coaching;
CREATE DATABASE sport_coaching;

\c sport_coaching;

-- Table users (parent pour sportifs et coachs)
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    user_type VARCHAR(20) NOT NULL CHECK (user_type IN ('sportif', 'coach')),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Index sur email pour optimiser les recherches
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_type ON users(user_type);

-- Table coachs (informations spécifiques)
CREATE TABLE coachs (
    id SERIAL PRIMARY KEY,
    user_id INTEGER UNIQUE NOT NULL,
    speciality VARCHAR(100) NOT NULL,
    experience_years INTEGER,
    description TEXT,
    hourly_rate DECIMAL(10, 2),
    availability VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table sessions sportives
CREATE TABLE sessions (
    id SERIAL PRIMARY KEY,
    coach_id INTEGER NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    sport_type VARCHAR(100) NOT NULL,
    level VARCHAR(50) CHECK (level IN ('débutant', 'intermédiaire', 'avancé')),
    duration INTEGER NOT NULL, -- en minutes
    price DECIMAL(10, 2) NOT NULL,
    max_participants INTEGER DEFAULT 1,
    session_date TIMESTAMP NOT NULL,
    location VARCHAR(255),
    status VARCHAR(50) DEFAULT 'disponible' CHECK (status IN ('disponible', 'complet', 'annulé')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coach_id) REFERENCES coachs(id) ON DELETE CASCADE
);

CREATE INDEX idx_sessions_coach ON sessions(coach_id);
CREATE INDEX idx_sessions_date ON sessions(session_date);
CREATE INDEX idx_sessions_status ON sessions(status);

-- Table réservations
CREATE TABLE reservations (
    id SERIAL PRIMARY KEY,
    session_id INTEGER NOT NULL,
    sportif_id INTEGER NOT NULL,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'confirmée' CHECK (status IN ('confirmée', 'annulée', 'complétée')),
    notes TEXT,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (sportif_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE(session_id, sportif_id)
);

CREATE INDEX idx_reservations_session ON reservations(session_id);
CREATE INDEX idx_reservations_sportif ON reservations(sportif_id);

-- Vue : Sessions avec informations coach
CREATE VIEW sessions_with_coach AS
SELECT 
    s.id,
    s.title,
    s.description,
    s.sport_type,
    s.level,
    s.duration,
    s.price,
    s.max_participants,
    s.session_date,
    s.location,
    s.status,
    u.first_name || ' ' || u.last_name AS coach_name,
    c.speciality AS coach_speciality,
    COUNT(r.id) AS participants_count,
    s.max_participants - COUNT(r.id) AS places_remaining
FROM sessions s
JOIN coachs co ON s.coach_id = co.id
JOIN users u ON co.user_id = u.id
LEFT JOIN reservations r ON s.id = r.session_id AND r.status = 'confirmée'
GROUP BY s.id, u.first_name, u.last_name, co.speciality;

-- Fonction : Vérifier disponibilité session
CREATE OR REPLACE FUNCTION check_session_availability(p_session_id INTEGER)
RETURNS BOOLEAN AS $$
DECLARE
    v_max_participants INTEGER;
    v_current_count INTEGER;
BEGIN
    SELECT max_participants INTO v_max_participants
    FROM sessions WHERE id = p_session_id;
    
    SELECT COUNT(*) INTO v_current_count
    FROM reservations 
    WHERE session_id = p_session_id AND status = 'confirmée';
    
    RETURN v_current_count < v_max_participants;
END;
$$ LANGUAGE plpgsql;

-- Trigger : Mettre à jour le statut de la session
CREATE OR REPLACE FUNCTION update_session_status()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE sessions s
    SET status = CASE 
        WHEN (SELECT COUNT(*) FROM reservations 
              WHERE session_id = s.id AND status = 'confirmée') >= s.max_participants 
        THEN 'complet'
        ELSE 'disponible'
    END
    WHERE s.id = NEW.session_id;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_update_session_status
AFTER INSERT OR UPDATE OR DELETE ON reservations
FOR EACH ROW
EXECUTE FUNCTION update_session_status();

-- Données de test
INSERT INTO users (email, password, first_name, last_name, phone, user_type) VALUES
('coach1@sport.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmed', 'Alaoui', '+212661234567', 'coach'),
('coach2@sport.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fatima', 'Benali', '+212662345678', 'coach'),
('sportif1@sport.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mohammed', 'Tazi', '+212663456789', 'sportif');

INSERT INTO coachs (user_id, speciality, experience_years, description, hourly_rate, availability) VALUES
(1, 'Fitness & Musculation', 5, 'Coach certifié en fitness et musculation', 250.00, 'Lun-Ven 9h-18h'),
(2, 'Yoga & Pilates', 8, 'Instructrice de yoga et pilates', 200.00, 'Mar-Sam 10h-19h');

INSERT INTO sessions (coach_id, title, description, sport_type, level, duration, price, max_participants, session_date, location, status) VALUES
(1, 'Séance Fitness débutant', 'Initiation au fitness', 'Fitness', 'débutant', 60, 150.00, 5, '2026-02-20 10:00:00', 'Salle City Gym, Casablanca', 'disponible'),
(2, 'Yoga matinal', 'Séance de yoga relaxante', 'Yoga', 'intermédiaire', 90, 180.00, 8, '2026-02-21 08:00:00', 'Studio Zen, Rabat', 'disponible');