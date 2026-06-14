CREATE DATABASE IF NOT EXISTS aidconnect_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aidconnect_final;

DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS opportunities;
DROP TABLE IF EXISTS guides;
DROP TABLE IF EXISTS organizations;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(80) DEFAULT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    type VARCHAR(80) NOT NULL,
    country VARCHAR(100) NOT NULL,
    website VARCHAR(200) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category_id INT NOT NULL,
    organization_id INT DEFAULT NULL,
    type VARCHAR(80) NOT NULL,
    region VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    deadline DATE DEFAULT NULL,
    budget VARCHAR(100) DEFAULT NULL,
    description TEXT NOT NULL,
    requirements TEXT DEFAULT NULL,
    status ENUM('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    user_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new','read','closed') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    opportunity_id INT NOT NULL,
    message TEXT NOT NULL,
    status ENUM('sent','reviewed','accepted','rejected') NOT NULL DEFAULT 'sent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_application (user_id, opportunity_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
);

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    opportunity_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (user_id, opportunity_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, username, password, role, status) VALUES
('Administrator AidConnect', 'admin@aidconnect.local', 'admin', '$2y$12$kajNiOV9/aAtRF3uQ0fA7uugf5Wom.YX8TjFAryIB0kkwEEhZma1O', 'admin', 'active'),
('Utilizator Demo', 'demo@aidconnect.local', NULL, '$2y$12$XQ2Y3ouNTYlBVOzXOgJqCuiYXW1oqy28paJz7p/HnaQZnFFTnTAaS', 'user', 'active');

INSERT INTO categories (name, slug) VALUES
('Grant', 'grant'),
('Voluntariat', 'voluntariat'),
('Internship', 'internship'),
('Proiect', 'proiect'),
('Training', 'training');

INSERT INTO organizations (name, type, country, website, email, description) VALUES
('European Green Fund', 'Finanțator internațional', 'Belgia', 'https://example.com', 'info@example.com', 'Organizație care susține proiecte verzi și inițiative de dezvoltare durabilă.'),
('Global Education Network', 'ONG internațional', 'Germania', 'https://example.com', 'contact@example.com', 'Rețea internațională orientată spre educație, stagii și colaborări academice.'),
('Community Health Alliance', 'Fundație', 'Moldova', 'https://example.com', 'office@example.com', 'Fundație care oferă sprijin pentru proiecte sociale și sănătate publică.'),
('Youth Volunteer Hub', 'ONG', 'România', 'https://example.com', 'volunteer@example.com', 'Platformă regională pentru programe de voluntariat și schimburi de experiență.');

INSERT INTO guides (title, category, content) VALUES
('Cum alegi oportunitatea potrivită', 'Aplicare', 'Înainte de aplicare este important să verifici domeniul, eligibilitatea, deadline-ul și documentele solicitate. Alege oportunități compatibile cu experiența ta.'),
('Structura unei propuneri de proiect', 'Proiecte', 'O propunere bună include problema, scopul, obiectivele, activitățile, bugetul, echipa și rezultatele așteptate.'),
('Pregătirea pentru un internship internațional', 'Carieră', 'Pentru un internship trebuie să ai CV actualizat, scrisoare de motivație clară și exemple de activități relevante.'),
('Greșeli frecvente în formularele de grant', 'Granturi', 'Cele mai frecvente greșeli sunt lipsa bugetului clar, obiective neconcrete și necorelarea activităților cu rezultatele.');

INSERT INTO opportunities (title, category_id, organization_id, type, region, country, deadline, budget, description, requirements, status, featured, user_id) VALUES
('Grant pentru proiecte de mediu și eficiență energetică', 1, 1, 'Grant', 'Europa', 'Belgia', '2026-09-15', 'până la 50 000 EUR', 'Finanțare pentru proiecte care reduc consumul de energie și promovează soluții ecologice.', 'ONG-uri, instituții educaționale sau echipe de proiect cu experiență minimă.', 'approved', 1, NULL),
('Internship în domeniul dezvoltării educaționale', 3, 2, 'Internship', 'Europa', 'Germania', '2026-08-20', 'Bursă lunară', 'Program de internship pentru tineri interesați de educație, comunicare și proiecte internaționale.', 'CV, scrisoare de motivație și cunoașterea limbii engleze.', 'approved', 1, NULL),
('Voluntariat pentru campanii sociale locale', 2, 4, 'Voluntariat', 'Europa de Est', 'România', '2026-12-01', 'Cazare și masă', 'Oportunitate de voluntariat în campanii sociale dedicate tinerilor și comunităților locale.', 'Disponibilitate minim 2 săptămâni și interes pentru activități sociale.', 'approved', 0, NULL),
('Proiect de sănătate publică pentru comunități rurale', 4, 3, 'Proiect', 'Moldova', 'Moldova', '2026-10-10', '100 000 MDL', 'Apel pentru parteneri în proiecte de sănătate publică, informare și prevenție.', 'Experiență în domeniul sănătății sau lucrul cu comunități rurale.', 'approved', 1, NULL),
('Training online pentru scrierea proiectelor', 5, 2, 'Training', 'Global', 'Online', '2026-07-30', 'Gratuit', 'Training online despre scrierea propunerilor, planificare și bugetare.', 'Cont activ și interes pentru proiecte internaționale.', 'approved', 0, NULL),
('Inițiativă utilizator: proiect local pentru tineri', 4, NULL, 'Proiect', 'Moldova', 'Moldova', '2026-09-01', 'Voluntar', 'Exemplu de oportunitate încărcată de un utilizator și aprobată de administrator.', 'Participare locală și interes pentru educație non-formală.', 'approved', 0, 2);
