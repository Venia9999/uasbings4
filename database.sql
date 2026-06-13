-- =============================================
-- TOEFL ONLINE - DATABASE SETUP
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS toefl_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toefl_online;

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','peserta') DEFAULT 'peserta',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- LISTENING QUESTIONS
-- =============================================
CREATE TABLE IF NOT EXISTS listening_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    audio_file VARCHAR(255),
    question TEXT,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_answer CHAR(1)
);

-- =============================================
-- STRUCTURE QUESTIONS
-- =============================================
CREATE TABLE IF NOT EXISTS structure_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_answer CHAR(1)
);

-- =============================================
-- READING PASSAGES
-- =============================================
CREATE TABLE IF NOT EXISTS reading_passages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    passage LONGTEXT
);

-- =============================================
-- READING QUESTIONS
-- =============================================
CREATE TABLE IF NOT EXISTS reading_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    passage_id INT,
    question TEXT,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_answer CHAR(1),
    FOREIGN KEY (passage_id)
        REFERENCES reading_passages(id)
        ON DELETE CASCADE
);

-- =============================================
-- EXAM RESULTS
-- =============================================
CREATE TABLE IF NOT EXISTS exam_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    listening_score INT,
    structure_score INT,
    reading_score INT,
    total_score INT,
    exam_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)
        REFERENCES users(id)
);

-- =============================================
-- SAMPLE ADMIN USER
-- Password: admin123
-- =============================================
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@toefl.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =============================================
-- SAMPLE DATA - LISTENING
-- =============================================
INSERT INTO listening_questions (audio_file, question, option_a, option_b, option_c, option_d, correct_answer) VALUES
('sample1.mp3', 'What does the woman suggest the man do?', 'Go to the library', 'Study at home', 'Ask the professor', 'Join a study group', 'D'),
('sample2.mp3', 'Where does this conversation most likely take place?', 'In a restaurant', 'In a classroom', 'In a library', 'In an office', 'C');

-- =============================================
-- SAMPLE DATA - STRUCTURE
-- =============================================
INSERT INTO structure_questions (question, option_a, option_b, option_c, option_d, correct_answer) VALUES
('The students _____ studying for the exam when the teacher arrived.', 'is', 'was', 'were', 'are', 'C'),
('Neither the students nor the teacher _____ aware of the change.', 'were', 'was', 'are', 'have been', 'B'),
('The book _____ on the table belongs to Mary.', 'lay', 'lying', 'laid', 'lain', 'B');

-- =============================================
-- SAMPLE DATA - READING
-- =============================================
INSERT INTO reading_passages (title, passage) VALUES
('The History of the Internet',
'The Internet, as we know it today, evolved from a project called ARPANET, which was developed in the late 1960s by the United States Department of Defense. Initially, it connected only a few universities and research institutions, allowing them to share data and resources. Over the decades, the network expanded dramatically, and with the invention of the World Wide Web by Tim Berners-Lee in 1989, it became accessible to the general public. Today, billions of people around the world use the Internet for communication, commerce, education, and entertainment. The rapid growth of mobile devices has further accelerated Internet adoption, making it an indispensable part of modern life.');

INSERT INTO reading_questions (passage_id, question, option_a, option_b, option_c, option_d, correct_answer) VALUES
(1, 'What was the original purpose of ARPANET?', 
 'Commercial use', 'Military communication', 'Connecting universities and research institutions', 'Public entertainment', 'C'),
(1, 'Who invented the World Wide Web?', 
 'Bill Gates', 'Steve Jobs', 'Tim Berners-Lee', 'Mark Zuckerberg', 'C'),
(1, 'According to the passage, what has accelerated Internet adoption?', 
 'Social media', 'Mobile devices', 'Government programs', 'Lower costs', 'B');
