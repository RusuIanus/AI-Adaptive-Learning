USE ai_learning;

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