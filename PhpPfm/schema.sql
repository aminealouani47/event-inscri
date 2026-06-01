CREATE DATABASE IF NOT EXISTS projet_evenements
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE projet_evenements;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  event_date DATE NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00
);

CREATE TABLE inscriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_id INT NOT NULL,
  proof_path VARCHAR(255) NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (event_id) REFERENCES events(id)
);

INSERT INTO users (name, email, password_hash, is_admin)
VALUES ('Admin', 'admin@example.com', '$2y$12$V.PC55mvb/.8g1wZcdvh0uNILaZWJzjK4FwG738QDmDyvFHgHV2By', 1);

INSERT INTO events (title, description, event_date, price) VALUES
  ('Community Meetup', 'A casual meetup for the local community.', '2026-06-15', 0.00),
  ('Tech Workshop', 'Hands-on workshop with beginner-friendly sessions.', '2026-06-22', 15.00),
  ('Summer Concert', 'Outdoor concert with local bands.', '2026-07-05', 25.00);
