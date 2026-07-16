



CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('admin', 'admin123');


CREATE TABLE assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    purchase_date DATE,
    expiry_date DATE,
    amount DECIMAL(10,2),
    description TEXT
);


CREATE TABLE maintenance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asset_id INT NOT NULL,
    service_date DATE,
    service_details TEXT,
    cost DECIMAL(10,2),

    FOREIGN KEY (asset_id)
    REFERENCES assets(id)
    ON DELETE CASCADE
);