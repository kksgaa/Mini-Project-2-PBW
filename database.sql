-- ============================================================
--  DATABASE: portofolio_db
--  Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS portofolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portofolio_db;

-- ── Tabel: profile (data hero & about me) ──────────────────
CREATE TABLE IF NOT EXISTS profile (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100)  NOT NULL,
    tagline     TEXT          NOT NULL,
    deskripsi   TEXT          NOT NULL,
    foto        VARCHAR(255)  DEFAULT 'poto.jpeg'
);

INSERT INTO profile (nama, tagline, deskripsi, foto) VALUES (
    'Muhammad Fakhri Al-Kautsar',
    'Saya seorang Web Developer pemula yang antusias membangun antarmuka web yang menarik dan responsif.',
    'Saya memiliki minat besar dalam dunia teknologi, khususnya pengembangan website. Saat ini saya sedang fokus mempelajari HTML, CSS, dan framework modern.',
    'poto.jpeg'
);

-- ── Tabel: pengalaman ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS pengalaman (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(200) NOT NULL,
    urutan      INT          DEFAULT 0
);

INSERT INTO pengalaman (judul, urutan) VALUES
    ('Project Akhir Kampus: Membuat website portofolio statis.', 1),
    ('Studi Independen: Belajar dasar-dasar UI/UX dan web responsif.', 2);

-- ── Tabel: skills ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS skills (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama_skill  VARCHAR(100) NOT NULL,
    persentase  INT          NOT NULL CHECK (persentase BETWEEN 0 AND 100),
    urutan      INT          DEFAULT 0
);

INSERT INTO skills (nama_skill, persentase, urutan) VALUES
    ('HTML',        25, 1),
    ('CSS',         20, 2),
    ('JavaScript',  10, 3);

-- ── Tabel: certificates ────────────────────────────────────
CREATE TABLE IF NOT EXISTS certificates (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(200) NOT NULL,
    deskripsi   TEXT         NOT NULL,
    gambar      VARCHAR(255) DEFAULT '',
    urutan      INT          DEFAULT 0
);

INSERT INTO certificates (judul, deskripsi, gambar, urutan) VALUES
    ('Lorem Ipsum', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam vel tempus erat, vitae euismod ex. Curabitur at aliquam massa.', '', 1),
    ('Lorem Ipsum', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam vel tempus erat, vitae euismod ex. Curabitur at aliquam massa.', '', 2),
    ('Lorem Ipsum', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam vel tempus erat, vitae euismod ex. Curabitur at aliquam massa.', '', 3);
