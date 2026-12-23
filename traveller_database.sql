USE bhromon_sathi;

CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    location VARCHAR(100) NOT NULL,
    category VARCHAR(20) NOT NULL,
    price INT NOT NULL,
    image VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    place VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    booked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO destinations (name, location, category, price, image) VALUES
('Sajek Valley', 'Rangamati - Chattogram', 'Hills', 7800, 'sajek.png'),
('Ratargul Swamp Forest', 'Sylhet Division', 'Forests', 6500, 'Ratargul.jpg'),
('Sundarbans', 'Khulna Division', 'Forests', 9200, 'shundorban.jpg'),
('Inani Beach', 'Cox''s Bazar - Chattogram', 'Beaches', 5000, 'inani.jpeg'),
('Cox''s Bazar', 'Chattogram Division', 'Beaches', 4500, 'Coxbazar.jpg'),
('Sreemangal', 'Sylhet Division', 'Hills', 5500, 'sreemangal.jpg');
