CREATE DATABASE community;
USE community;

CREATE TABLE userMember ( 
    userId VARCHAR(50) PRIMARY KEY,
    userPass VARCHAR(100) NOT NULL,
    userName VARCHAR(50) NOT NULL,
    userEmailFirst VARCHAR(100) NOT NULL,
    userEmailLast VARCHAR(50) NOT NULL
);

INSERT INTO community.userMember (userId, userPass, userName, userEmailFirst, userEmailLast) VALUES
('admin', 'adminpassword', '어드민', 'example', 'email.com');