CREATE TABLE professionals (
    id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL COMMENT 'M/F/Other',
    specialty VARCHAR(50) NOT NULL COMMENT 'e.g., Data Analyst',
    experience INT(3) NOT NULL COMMENT 'Years of experience',
    email VARCHAR(100) NOT NULL UNIQUE,
    date_of_birth DATE NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
    COMMENT 'Date added column'
);