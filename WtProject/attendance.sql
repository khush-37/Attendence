CREATE TABLE attendance (

id INT AUTO_INCREMENT PRIMARY KEY,
roll_no INT,
name VARCHAR(50),
course VARCHAR(50),
date DATE,
status VARCHAR(10),

UNIQUE(roll_no,date)

);