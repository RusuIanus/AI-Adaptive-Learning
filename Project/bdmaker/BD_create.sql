CREATE DATABASE IF NOT EXISTS ai_learning
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ai_learning;

CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('student','teacher') NOT NULL DEFAULT 'student',
 email_verified TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS subjects(
 id INT AUTO_INCREMENT PRIMARY KEY,
 slug VARCHAR(50) NOT NULL UNIQUE,
 title VARCHAR(100) NOT NULL,
 code VARCHAR(10) NOT NULL,
 description TEXT,
 created_by INT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(slug),
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS knowledge_modules(
 id INT AUTO_INCREMENT PRIMARY KEY,
 subject_id INT NOT NULL,
 title VARCHAR(150) NOT NULL,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(subject_id),
 FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS knowledge_submodules(
 id INT AUTO_INCREMENT PRIMARY KEY,
 module_id INT NOT NULL,
 title VARCHAR(150) NOT NULL,
 content TEXT NOT NULL,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(module_id),
 FOREIGN KEY(module_id) REFERENCES knowledge_modules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS questions(
 id INT AUTO_INCREMENT PRIMARY KEY,
 subject VARCHAR(50) NOT NULL,
 difficulty VARCHAR(20) NOT NULL,
 question TEXT NOT NULL,
 a1 TEXT NOT NULL,
 a2 TEXT NOT NULL,
 a3 TEXT NOT NULL,
 correct INT NOT NULL,
 explanation TEXT,
 topic VARCHAR(100),
 question_type ENUM('single','true_false','short') NOT NULL DEFAULT 'single',
 acceptable_answers TEXT NULL,
 points INT NOT NULL DEFAULT 1,
 INDEX(subject),
 INDEX(topic)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS email_verifications(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 email VARCHAR(100) NOT NULL,
 code VARCHAR(10) NOT NULL,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id),
 INDEX(email),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS password_resets(
 id INT AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(100) NOT NULL,
 code VARCHAR(10) NOT NULL,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS class_groups(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 description TEXT NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(created_by),
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS group_students(
 id INT AUTO_INCREMENT PRIMARY KEY,
 group_id INT NOT NULL,
 user_id INT NOT NULL,
 added_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_group_student(group_id, user_id),
 INDEX(user_id),
 FOREIGN KEY(group_id) REFERENCES class_groups(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS assigned_tests(
 id INT AUTO_INCREMENT PRIMARY KEY,
 teacher_id INT NOT NULL,
 group_id INT NOT NULL,
 subject VARCHAR(50) NOT NULL,
 title VARCHAR(160) NOT NULL,
 due_at DATETIME NULL,
 time_limit INT NOT NULL DEFAULT 120,
 question_count INT NOT NULL DEFAULT 10,
 status ENUM('draft','published','closed') NOT NULL DEFAULT 'published',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(teacher_id),
 INDEX(group_id),
 INDEX(subject),
 FOREIGN KEY(teacher_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(group_id) REFERENCES class_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS results(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 subject VARCHAR(50) NOT NULL,
 theta FLOAT NOT NULL,
 score FLOAT NOT NULL,
 mode ENUM('test','practice') NOT NULL DEFAULT 'test',
 total_questions INT NOT NULL DEFAULT 0,
 correct_answers INT NOT NULL DEFAULT 0,
 assignment_id INT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id),
 INDEX(subject),
 INDEX idx_results_assignment(assignment_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mistakes(
 id INT AUTO_INCREMENT PRIMARY KEY,
 result_id INT NOT NULL,
 user_id INT NOT NULL,
 subject VARCHAR(50) NOT NULL,
 topic VARCHAR(100) NOT NULL,
 question TEXT,
 correct_answer TEXT,
 explanation TEXT,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id),
 INDEX(subject),
 INDEX(topic),
 FOREIGN KEY(result_id) REFERENCES results(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS question_attempts(
 id INT AUTO_INCREMENT PRIMARY KEY,
 result_id INT NOT NULL,
 question_id INT NULL,
 user_id INT NOT NULL,
 subject VARCHAR(50) NOT NULL,
 selected_answer TEXT NULL,
 is_correct TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(result_id),
 INDEX(question_id),
 INDEX(user_id),
 INDEX(subject),
 FOREIGN KEY(result_id) REFERENCES results(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE SET NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS certificates(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 subject VARCHAR(50) NOT NULL,
 certificate_code VARCHAR(40) NOT NULL UNIQUE,
 issued_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_certificate_subject(user_id, subject),
 INDEX(user_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO subjects(slug, title, code, description) VALUES
('frontend', 'Frontend', 'FE', 'HTML, CSS, DOM si JavaScript pentru interfete web.'),
('backend', 'Backend', 'BE', 'HTTP, API, securitate si arhitectura server-side.'),
('java', 'Java', 'JV', 'OOP, JVM si concepte de programare Java.'),
('c', 'C', 'C', 'Memorie, pointeri si concepte de sistem in limbajul C.'),
('cpp', 'C++', 'C+', 'OOP, modern C++ si gestionarea resurselor.'),
('sql', 'SQL', 'DB', 'Interogari, design de baze de date si tranzactii.');

INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'HTML si DOM', 1 FROM subjects s
WHERE s.slug='frontend' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='HTML si DOM'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'CSS Layout', 2 FROM subjects s
WHERE s.slug='frontend' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='CSS Layout'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'JavaScript Core', 3 FROM subjects s
WHERE s.slug='frontend' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='JavaScript Core'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'HTTP si API', 1 FROM subjects s
WHERE s.slug='backend' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='HTTP si API'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'Security', 2 FROM subjects s
WHERE s.slug='backend' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='Security'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'OOP', 1 FROM subjects s
WHERE s.slug='java' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='OOP'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'JVM', 2 FROM subjects s
WHERE s.slug='java' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='JVM'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'Memory', 1 FROM subjects s
WHERE s.slug='c' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='Memory'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'System Concepts', 2 FROM subjects s
WHERE s.slug='c' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='System Concepts'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'OOP in C++', 1 FROM subjects s
WHERE s.slug='cpp' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='OOP in C++'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'Modern C++', 2 FROM subjects s
WHERE s.slug='cpp' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='Modern C++'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'Query Basics', 1 FROM subjects s
WHERE s.slug='sql' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='Query Basics'
);
INSERT INTO knowledge_modules(subject_id, title, sort_order)
SELECT s.id, 'Database Design', 2 FROM subjects s
WHERE s.slug='sql' AND NOT EXISTS (
 SELECT 1 FROM knowledge_modules km WHERE km.subject_id=s.id AND km.title='Database Design'
);

INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'HTML Fundamentals', 'HTML defineste structura unei pagini web. Elementele HTML formeaza arborele DOM, iar browserul foloseste acest arbore pentru a afisa continutul.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='frontend' AND km.title='HTML si DOM'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='HTML Fundamentals');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'DOM Model', 'DOM este modelul obiectual al documentului. Prin JavaScript poti selecta elemente, modifica text, schimba clase si reactiona la actiunile utilizatorului.', 2
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='frontend' AND km.title='HTML si DOM'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='DOM Model');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Flexbox', 'Flexbox ajuta la alinierea elementelor pe o axa. Este util pentru meniuri, butoane, carduri si layout-uri responsive simple.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='frontend' AND km.title='CSS Layout'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Flexbox');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Async Programming', 'JavaScript foloseste Promise si async/await pentru operatii care dureaza, cum ar fi fetch catre API. Astfel interfata nu se blocheaza.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='frontend' AND km.title='JavaScript Core'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Async Programming');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'HTTP Protocol', 'HTTP este protocolul prin care browserul comunica cu serverul. Metodele cele mai folosite sunt GET pentru citire si POST pentru trimitere de date.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='backend' AND km.title='HTTP si API'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='HTTP Protocol');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'SQL Injection', 'SQL Injection apare cand datele utilizatorului sunt puse direct in query. Prepared statements protejeaza baza de date.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='backend' AND km.title='Security'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='SQL Injection');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Classes & Objects', 'O clasa descrie structura si comportamentul, iar obiectul este o instanta concreta a clasei.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='java' AND km.title='OOP'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Classes & Objects');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Bytecode', 'Codul Java este compilat in bytecode, iar JVM il executa pe sisteme diferite.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='java' AND km.title='JVM'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Bytecode');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Pointers', 'Un pointer stocheaza adresa unei variabile. Pointerii sunt importanti pentru memorie dinamica si structuri de date.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='c' AND km.title='Memory'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Pointers');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Bitwise Operations', 'Operatiile pe biti lucreaza direct cu reprezentarea binara: &, |, ^ si shift-uri.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='c' AND km.title='System Concepts'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Bitwise Operations');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Constructors', 'Constructorii initializeaza obiectele automat la creare.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='cpp' AND km.title='OOP in C++'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Constructors');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Smart Pointers', 'Smart pointers ajuta la gestionarea automata a memoriei si reduc riscul de memory leaks.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='cpp' AND km.title='Modern C++'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Smart Pointers');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'SELECT', 'SELECT extrage date din tabele. Poti filtra cu WHERE si sorta cu ORDER BY.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='sql' AND km.title='Query Basics'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='SELECT');
INSERT INTO knowledge_submodules(module_id, title, content, sort_order)
SELECT km.id, 'Transactions', 'Tranzactiile grupeaza operatii astfel incat toate reusesc sau toate sunt anulate.', 1
FROM knowledge_modules km JOIN subjects s ON s.id=km.subject_id
WHERE s.slug='sql' AND km.title='Database Design'
AND NOT EXISTS (SELECT 1 FROM knowledge_submodules ks WHERE ks.module_id=km.id AND ks.title='Transactions');

UPDATE users
SET name = 'Rusu Ciprian', role = 'teacher', email_verified = 1
WHERE email = 'ianuszy@gmail.com';