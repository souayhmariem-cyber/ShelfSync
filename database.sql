CREATE DATABASE IF NOT EXISTS books_manager;
USE books_manager;

CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL
);

CREATE TABLE book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    id_category INT NOT NULL,
    FOREIGN KEY (id_category) REFERENCES category(id) ON DELETE CASCADE
);

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE book_author (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES book(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE CASCADE
);

INSERT INTO user (name, username, password) VALUES 
('Administrator', 'admin', '$2y$10$8K1p/a0dR1xFc0aG9cKJUOtW7G5MQ0BFgRpNk1jHzKyTqDBW7yFi2');

INSERT INTO category (title) VALUES
('Science Fiction'),
('Romance'),
('Fantasy'),
('Horror'),
('Thriller'),
('Historical Fiction'),
('Mystery');


INSERT INTO authors (name) VALUES
('Jane Austen'),
('Frank Herbert'),
('William Gibson'),
('Isaac Asimov'),
('J.R.R. Tolkien'),
('Bram Stoker'),
('Robert Louis Stevenson'),
('Mary Shelley'),
('Stieg Larsson'),
('Anthony Doerr'),
('Markus Zusak'),
('Leo Tolstoy'),
('Arthur Conan Doyle'),
('J.K Rowling');

INSERT INTO book (title, quantity, id_category,id_author) VALUES 
('Pride and Prejudice', 5, 2,1),
('Sense and Sensibility', 10, 2,1),
('Emma', 3, 2,1),
('Dune', 7, 1,2),
('Neuromancer', 4, 1,3),
('Foundation', 8, 1,4),
('The Hobbit', 6, 3,5),
('The Lord of the Rings', 2, 3,5),
('The Silmarillion', 3, 3,5),
('Dracula', 5, 4,6),
('The Strange Case of Dr Jekyll and Mr Hyde', 4, 4,7),
('Frankenstein', 6, 4,8),
('The Girl with the Dragon Tattoo', 7, 5,9),
('The Girl Who Played with Fire', 5, 5,9),
('The Girl Who Kicked the Hornet''s Nest', 3, 5,9),
('All the Light We Cannot See', 4, 6,10),
('The Book Thief', 6, 6,11),
('War and Peace', 2, 6,12),
('The Hound of the Baskervilles', 5, 7,13),
('A Study in Scarlet', 4, 7,13),
('The Sign of the Four', 3, 7,13);
