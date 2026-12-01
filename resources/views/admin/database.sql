CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2),
    rating DECIMAL(2, 1),
    reviews_count INT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




-- បញ្ចូលទិន្នន័យគំរូ
INSERT INTO products (name, price, old_price, rating, reviews_count, image_url) VALUES
('Floral Maxi Dress', 39.99, 49.99, 4.5, 124, 'https://via.placeholder.com/150'),
('Basic White Top', 22.99, NULL, 4.8, 96, 'https://via.placeholder.com/150'),
('Tailored Blazer', 79.99, NULL, 4.2, 76, 'https://via.placeholder.com/150'),
('Wide Leg Pants', 44.99, NULL, 4.6, 62, 'https://via.placeholder.com/150');