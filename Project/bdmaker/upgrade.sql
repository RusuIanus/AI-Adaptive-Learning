USE ai_learning;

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

ALTER TABLE results ADD COLUMN IF NOT EXISTS mode ENUM('test','practice') NOT NULL DEFAULT 'test';
ALTER TABLE results ADD COLUMN IF NOT EXISTS total_questions INT NOT NULL DEFAULT 0;
ALTER TABLE results ADD COLUMN IF NOT EXISTS correct_answers INT NOT NULL DEFAULT 0;
ALTER TABLE results ADD INDEX IF NOT EXISTS idx_results_subject(subject);

UPDATE users
SET name = 'Rusu Ciprian', role = 'teacher'
WHERE email = 'ianuszy@gmail.com';