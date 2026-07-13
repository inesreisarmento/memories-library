CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       username VARCHAR(50) UNIQUE NOT NULL,
                       password TEXT NOT NULL,
                       avatar TEXT
);

CREATE TABLE memories (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          user_id INT,
                          title VARCHAR(100) NOT NULL,
                          description TEXT NOT NULL,
                          type ENUM('joy', 'sadness', 'anger', 'disgust', 'fear') NOT NULL,
                          media_path TEXT,
                          FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);






