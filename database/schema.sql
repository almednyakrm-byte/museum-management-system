CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE museums (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE exhibitions (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  museum_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (museum_id) REFERENCES museums(id)
);

CREATE TABLE volunteers (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE visitors (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE user_museums (
  user_id INT,
  museum_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, museum_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (museum_id) REFERENCES museums(id)
);

CREATE TABLE user_exhibitions (
  user_id INT,
  exhibition_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, exhibition_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (exhibition_id) REFERENCES exhibitions(id)
);

CREATE TABLE user_volunteers (
  user_id INT,
  volunteer_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, volunteer_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (volunteer_id) REFERENCES volunteers(id)
);

CREATE TABLE user_visitors (
  user_id INT,
  visitor_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, visitor_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (visitor_id) REFERENCES visitors(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO museums (name, description)
VALUES ('مuseum 1', 'This is museum 1'),
       ('مuseum 2', 'This is museum 2');

INSERT INTO exhibitions (name, description, museum_id)
VALUES ('Exhibition 1', 'This is exhibition 1', 1),
       ('Exhibition 2', 'This is exhibition 2', 2);

INSERT INTO volunteers (name, email, phone)
VALUES ('Volunteer 1', 'volunteer1@example.com', '0123456789'),
       ('Volunteer 2', 'volunteer2@example.com', '0987654321');

INSERT INTO visitors (name, email, phone)
VALUES ('Visitor 1', 'visitor1@example.com', '0123456789'),
       ('Visitor 2', 'visitor2@example.com', '0987654321');