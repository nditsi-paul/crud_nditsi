CREATE DATABASE student;

USE student;

CREATE TABLE user(id INT AUTO_INCREMENT PRIMARY KEY NOT NULL, name VARCHAR(120) NOT NULL, email VARCHAR(170) UNIQUE NOT NULL, mobile VARCHAR(13) UNIQUE NULL, password VARCHAR(255) NOT NULL); 

INSERT INTO user(id, name, email, mobile, password) VALUES(1,'John Doe', 'john.doe@example.com', '1234567890', 'password123');