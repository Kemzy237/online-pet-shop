create database sales_system;
create table users(
    id int auto_increment primary key,
    username varchar(30) not null,
    password varchar(100) not null,
    email varchar(100) not null,
    img text
);
create table category(
    id int auto_increment PRIMARY KEY,
    category_name VARCHAR(30) NOT NULL,
    img text
);
INSERT INTO `users` (`id`, `username`, `password`, `email`, `img`) VALUES (NULL, 'kemzy', '$2y$10$LDs.3yxfrraMqxpkMg2zSevx6iLsmQyisxvTz1tOh0Tjf68ojd0du', 'kemzywil@gmail.com', NULL);
create table articles(
    id int auto_increment primary key,
    article_name varchar(30) not null,
    description text not null,
    price int not null,
    img text,
    category int NOT NULL,
    FOREIGN KEY (category) REFERENCES category(id)
);
-- Fix the customers table (referencing pets table instead of articles)
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    pet_id INT NOT NULL,
    pet_name VARCHAR(100),
    pet_price INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);