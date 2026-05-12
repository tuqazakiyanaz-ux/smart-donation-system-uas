CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','petugas') DEFAULT 'petugas'
);

CREATE TABLE recipients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20),
    name VARCHAR(100),
    address TEXT,
    phone VARCHAR(20),
    status ENUM('Layak','Tidak Layak') DEFAULT 'Layak'
);

CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100),
    donation_type VARCHAR(100),
    amount DECIMAL(12,2),
    donation_date DATE
);

CREATE TABLE distributions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT,
    donation_id INT,
    distribution_date DATE,
    notes TEXT,
    FOREIGN KEY (recipient_id) REFERENCES recipients(id),
    FOREIGN KEY (donation_id) REFERENCES donations(id)
);

INSERT INTO users(name,email,password,role)
VALUES(
    'Administrator',
    'admin@gmail.com',
    MD5('admin123'),
    'admin'
);