CREATE DATABASE monitoring;
USE monitoring;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

INSERT INTO users (username,password)
VALUES ('admin', MD5('admin123'));

CREATE TABLE pzem (
  id INT AUTO_INCREMENT PRIMARY KEY,
  voltage FLOAT,
  current FLOAT,
  power FLOAT,
  energy FLOAT,
  pf FLOAT,
  time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
