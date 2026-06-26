-- Studious Library Management System
-- Database setup script

CREATE DATABASE IF NOT EXISTS studious_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE studious_db;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    name         VARCHAR(100)    NOT NULL,
    email        VARCHAR(150)    NOT NULL UNIQUE,
    password     VARCHAR(255)    NOT NULL,
    role         ENUM('admin','member') NOT NULL DEFAULT 'member',
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: books
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS books (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title            VARCHAR(255) NOT NULL,
    author           VARCHAR(150) NOT NULL,
    isbn             VARCHAR(20)  NOT NULL UNIQUE,
    category         VARCHAR(100) NOT NULL,
    total_copies     INT UNSIGNED NOT NULL DEFAULT 1,
    available_copies INT UNSIGNED NOT NULL DEFAULT 1,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: borrows
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS borrows (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    book_id     INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    borrow_date DATE         NOT NULL,
    due_date    DATE         NOT NULL,
    return_date DATE         NULL DEFAULT NULL,
    status      ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
    PRIMARY KEY (id),
    CONSTRAINT fk_borrows_book FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE,
    CONSTRAINT fk_borrows_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed: users
-- Passwords hashed with PHP password_hash() using PASSWORD_DEFAULT (bcrypt)
--   admin@studious.com  -> admin123
--   member@studious.com -> member123
-- --------------------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
(
    'Admin',
    'admin@studious.com',
    '$2y$10$t.KhjnZpm.lMVQwr5cRHduaY2Sx1RhmFCHMM4.nOuRTYgV8eTOe2u',
    'admin'
),
(
    'Member',
    'member@studious.com',
    '$2y$10$mGYcn/W.gMrAv/jFtD3M0OtPn/cAq/p5RdbdpkB.yJTxNH5hOhuE2',
    'member'
);

-- --------------------------------------------------------
-- Seed: books (5 sample books across different categories)
-- --------------------------------------------------------
INSERT INTO books (title, author, isbn, category, total_copies, available_copies) VALUES
(
    'Clean Code: A Handbook of Agile Software Craftsmanship',
    'Robert C. Martin',
    '978-0132350884',
    'Technology',
    3,
    3
),
(
    'To Kill a Mockingbird',
    'Harper Lee',
    '978-0061935466',
    'Fiction',
    5,
    5
),
(
    'A Brief History of Time',
    'Stephen Hawking',
    '978-0553380163',
    'Science',
    2,
    2
),
(
    'The Art of War',
    'Sun Tzu',
    '978-1590302255',
    'Philosophy',
    4,
    4
),
(
    'Introduction to Algorithms',
    'Thomas H. Cormen',
    '978-0262033848',
    'Technology',
    2,
    2
);
