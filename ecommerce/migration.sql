-- Run this ONCE in phpMyAdmin (select ecommerce_db first, then SQL tab)
USE ecommerce_db;

ALTER TABLE products ADD COLUMN mrp DECIMAL(10,2) NULL AFTER price;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_review_per_user (product_id, user_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- OPTIONAL demo: give every product a 25% higher "original price" so discount badges appear
-- UPDATE products SET mrp = ROUND(price * 1.25, 2) WHERE mrp IS NULL;
