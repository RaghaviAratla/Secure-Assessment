CREATE DATABASE online_exam;
USE online_exam;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(255),
role ENUM('admin','student')
);

CREATE TABLE exams(
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(100)
);

CREATE TABLE questions(
id INT AUTO_INCREMENT PRIMARY KEY,
exam_id INT,
question TEXT,
option1 VARCHAR(255),
option2 VARCHAR(255),
option3 VARCHAR(255),
option4 VARCHAR(255),
answer VARCHAR(255)
);

CREATE TABLE results(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
exam_id INT,
score INT
);