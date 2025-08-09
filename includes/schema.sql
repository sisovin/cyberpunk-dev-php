CREATE DATABASE IF NOT EXISTS portfoliopunk_db;
USE portfoliopunk_db;

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    technologies JSON NOT NULL,
    image VARCHAR(255) NOT NULL,
    live_url VARCHAR(255) NOT NULL,
    github_url VARCHAR(255) NOT NULL
);

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    level INT NOT NULL,
    icon VARCHAR(10) NOT NULL
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, description, technologies, image, live_url, github_url) VALUES
('Neural Network Interface', 'Advanced AI-powered interface using deep learning algorithms for real-time data processing and pattern recognition.', '["React", "TensorFlow", "Node.js", "MongoDB"]', 'https://placehold.co/400x250/0f172a/1e293b?text=Neural+Interface', '#', '#'),
('Quantum Database System', 'High-performance distributed database system with quantum encryption and real-time synchronization capabilities.', '["MySQL", "GraphQL", "Redis", "Docker"]', 'https://placehold.co/400x250/0f172a/1e293b?text=Quantum+DB', '#', '#'),
('Cybernetic Security Suite', 'Comprehensive security platform with biometric authentication, intrusion detection, and automated threat response.', '["Python", "Flask", "PostgreSQL", "AWS"]', 'https://placehold.co/400x250/0f172a/1e293b?text=Security+Suite', '#', '#');

INSERT INTO skills (name, level, icon) VALUES
('React', 95, '⚛️'),
('Node.js', 90, '🟢'),
('MySQL', 85, '📊'),
('Python', 88, '🐍'),
('GraphQL', 82, '⚡'),
('Docker', 78, '🐳'),
('AWS', 80, '☁️'),
('TensorFlow', 75, '🧠');