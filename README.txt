Tsukikage - Local deployment instructions

1) Create MySQL database 'tsukikage' and run the following SQL:

CREATE DATABASE tsukikage;
USE tsukikage;
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  plan VARCHAR(50),
  status ENUM('pending','approved','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

2) Put the tsukikage folder into your webserver root (e.g., XAMPP htdocs/).
3) Ensure PHP mail() is configured if you want email notifications (or replace with SMTP).
4) Open http://localhost/tsukikage/index.php
Admin login: /admin/login.php (admin / 12345)
