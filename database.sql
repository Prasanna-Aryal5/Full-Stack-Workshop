CREATE TABLE exam_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50)
);

CREATE TABLE exam_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price INT,
    category_id INT
);

INSERT INTO exam_categories (category_name) VALUES ('Food'), ('Toys'), ('Books');

INSERT INTO exam_items (name, price, category_id) VALUES
('Bread', 80, 1),
('Ball', 300, 2),
('Notebook', 120, 3);
