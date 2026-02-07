-- CREATE DATABASE IF NOT EXISTS tp_validation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE tp_validation;

-- CREATE TABLE IF NOT EXISTS users (
--   id INT AUTO_INCREMENT PRIMARY KEY,
--   nom VARCHAR(100) NOT NULL,
--   prenom VARCHAR(100) NOT NULL,
--   email VARCHAR(150) NOT NULL UNIQUE,
--   password_hash VARCHAR(255) NOT NULL,
--   telephone VARCHAR(20) NOT NULL,
--   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );

CREATE DATABASE IF NOT EXISTS tp_validation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_validation;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE conversations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_1 INT NOT NULL,
  user_2 INT NOT NULL,
  etat TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_1) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (user_2) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conversation_id INT NOT NULL,
  sender_id INT NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (nom, prenom, email) VALUES
('Doe', 'John', 'john@example.com'),
('Smith', 'Anna', 'anna@example.com');


INSERT INTO conversations (user_1, user_2)
VALUES (1, 5);

SELECT id FROM conversations WHERE user_1 = 1 AND user_2 = 5;

INSERT INTO messages (conversation_id, sender_id, content) VALUES
(4, 1, 'Salut 👋'),
(4, 5, 'Hey ! Ça va ?'),
(4, 1, 'Oui tranquille et toi ?');
