-- ============================================================
-- Club de Lecture - Base de données
-- Version : 1.0 | Date : 2026-03-10
-- ============================================================

CREATE DATABASE IF NOT EXISTS club_lecture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE club_lecture;

-- ============================================================
-- TABLE : users
-- ============================================================
CREATE TABLE users (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role         ENUM('admin','moderateur','membre') NOT NULL DEFAULT 'membre',
    statut       ENUM('actif','banni')               NOT NULL DEFAULT 'actif',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : books
-- ============================================================
CREATE TABLE books (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(200) NOT NULL,
    auteur      VARCHAR(150) NOT NULL,
    description TEXT,
    cover_path  VARCHAR(300),
    date_debut  DATE,
    date_fin    DATE,
    created_by  INT UNSIGNED NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_titre (titre)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : documents
-- ============================================================
CREATE TABLE documents (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id     INT UNSIGNED NOT NULL,
    filename    VARCHAR(200) NOT NULL,
    filepath    VARCHAR(300) NOT NULL,
    mime        VARCHAR(100) NOT NULL,
    size        INT UNSIGNED NOT NULL,
    uploaded_by INT UNSIGNED NOT NULL,
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_docs_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_docs_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : reviews
-- ============================================================
CREATE TABLE reviews (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id     INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    note        TINYINT UNSIGNED NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    visible     TINYINT(1) NOT NULL DEFAULT 1,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_rev_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_rev_user FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_review (book_id, user_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : progress
-- ============================================================
CREATE TABLE progress (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id     INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    pourcentage TINYINT UNSIGNED NOT NULL DEFAULT 0 CHECK (pourcentage <= 100),
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_prog_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_prog_user FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_progress (book_id, user_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : sessions
-- ============================================================
CREATE TABLE sessions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id     INT UNSIGNED NOT NULL,
    titre       VARCHAR(200) NOT NULL,
    date_heure  DATETIME NOT NULL,
    lien        VARCHAR(300),
    lieu        VARCHAR(200),
    description TEXT,
    created_by  INT UNSIGNED NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sess_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT fk_sess_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : session_attendance
-- ============================================================
CREATE TABLE session_attendance (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    statut     ENUM('inscrit','present','absent') NOT NULL DEFAULT 'inscrit',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_att_session FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    CONSTRAINT fk_att_user    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_attendance (session_id, user_id)
) ENGINE=InnoDB;

-- ============================================================
-- Données initiales : compte admin
-- password = "admin123" (à changer en prod)
-- ============================================================
INSERT INTO users (nom, email, password_hash, role) VALUES
('Administrateur', 'admin@clublecture.fr', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
