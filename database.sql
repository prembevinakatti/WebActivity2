CREATE DATABASE IF NOT EXISTS registration_db;
USE registration_db;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    fullname VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    alt_phone VARCHAR(15),
    nationality VARCHAR(50),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    postalcode VARCHAR(20),
    country VARCHAR(50),

    qualification VARCHAR(100),
    institution VARCHAR(150),
    graduation_year YEAR,
    field VARCHAR(100),

    course VARCHAR(100) NOT NULL,
    mode ENUM('Online', 'On-Campus', 'Hybrid') NOT NULL,
    start_date DATE,
    
    experience INT,
    employer VARCHAR(100),
    position VARCHAR(100),
    skills TEXT,
    reason TEXT,
    referral VARCHAR(50),

    contact_time TIME,
    resume_path VARCHAR(255),
    portfolio VARCHAR(255),
    password_hash VARCHAR(255),
    updates JSON,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


