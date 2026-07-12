
drop table users;
drop table orders;
drop table food_items;
CREATE DATABASE canteen_db;

USE canteen_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    
    user_name VARCHAR(100) NOT NULL,
    
    user_email VARCHAR(100) UNIQUE NOT NULL,
    
    user_password VARCHAR(100) NOT NULL,
    
    user_phone VARCHAR(15)
);

ALTER TABLE users
ADD prn_number VARCHAR(20) UNIQUE NOT NULL;
select * from users;
delete from users where user_id=2; 
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE users;

SET FOREIGN_KEY_CHECKS = 1;




CREATE TABLE food_items (
    food_id INT AUTO_INCREMENT PRIMARY KEY,
    
    item_name VARCHAR(100) NOT NULL,
    
    item_category VARCHAR(50),
    
    item_price DECIMAL(10,2) NOT NULL,
    
    item_image VARCHAR(255),
    
    item_availability VARCHAR(20) DEFAULT 'Available'
);

INSERT INTO food_items 
(item_name, item_category, item_price, item_image)
VALUES

-- BREAKFAST
('Poha','Breakfast',30,'poha.jpeg'),
('Upma','Breakfast',30,'upma.jpeg'),
('Idli','Breakfast',40,'idli.jpeg'),
('Medu Vada','Breakfast',40,'Medu.jpeg'),
('Misal Pav','Breakfast',50,'misal.webp'),

-- SOUTH INDIAN
('Masala Dosa','South Indian',60,'masala.jpg'),
('Plain Dosa','South Indian',50,'plain.jpg'),
('Uttapam','South Indian',50,'uttapam.jpeg'),
('Idli Sambar','South Indian',60,'idli.jpeg'),
('Vada Sambar','South Indian',60,'Medu.jpeg'),

-- PUNJABI
('Paneer Butter Masala','Punjabi',120,'paneer.jpeg'),
('Chole Bhature','Punjabi',80,'chole.jpg'),
('Dal Fry','Punjabi',70,'dal.jpeg'),
('Veg Kolhapuri','Punjabi',100,'curry.jpeg'),
('Jeera Rice','Punjabi',60,'jeera.jpeg'),

-- MAHARASHTRIAN
('Vada Pav','Maharashtrian',20,'vada.jpeg'),
('Pav Bhaji','Maharashtrian',60,'pavbhaji.jpeg'),
('Sabudana Khichdi','Maharashtrian',50,'khichdi.jpeg'),
('Pithla Bhakri','Maharashtrian',70,'bhakri.jpeg'),
('Misal Pav','Maharashtrian',50,'misal.webp'),

-- THALIS
('Veg Thali','Thalis',100,'vejthali.jpeg'),
('Mini Thali','Thalis',80,'minithali.jpeg'),
('Special Thali','Thalis',150,'specialthali.jpeg'),

-- RICE ITEMS
('Fried Rice','Rice Items',70,'friedrice.jpeg'),
('Plain Rice','Rice Items',40,'plainrice.jpeg'),
('Jeera Rice','Rice Items',60,'jeera.jpeg'),
('Veg Biryani','Rice Items',90,'vejbiryani.jpeg'),
('Pulav','Rice Items',70,'pulau.jpeg'),

-- ROTIS & PARATHAS
('Butter Roti','Rotis & Parathas',15,'butterroti.webp'),
('Chapati','Rotis & Parathas',10,'chapati.jpeg'),
('Aloo Paratha','Rotis & Parathas',40,'alooparatha.jpeg'),
('Paneer Paratha','Rotis & Parathas',60,'paneerparatha.jpeg'),

-- SNACKS
('Samosa','Snacks',20,'samosa.jpg'),
('Vada Pav','Snacks',20,'vada.jpeg'),
('Sandwich','Snacks',40,'sandwich.jpeg'),
('Maggi','Snacks',40,'maggie.jpg'),
('French Fries','Snacks',50,'fries.jpeg'),
('Spring Roll','Snacks',60,'springroll.jpeg'),

-- DRINKS
('Mango Shake','Drinks',50,'mango.jpeg'),
('Banana Shake','Drinks',40,'banana.jpg'),
('Cold Coffee','Drinks',50,'coffee.jpg'),
('Orange Juice','Drinks',40,'orange.jpeg'),
('Watermelon Juice','Drinks',40,'watermelon.webp');
select * from food_items;

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    
    user_id INT NOT NULL,
    
    token_number INT UNIQUE,
    
    total_price DECIMAL(10,2),
    
    order_status VARCHAR(50) DEFAULT 'Preparing',
    
    payment_method VARCHAR(50),
    
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

ALTER TABLE orders
ADD COLUMN pickup_time VARCHAR(20);

select * from orders;

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,

    food_id INT NOT NULL,

    quantity INT NOT NULL,

    subtotal DECIMAL(10,2),

    FOREIGN KEY (order_id) REFERENCES orders(order_id),

    FOREIGN KEY (food_id) REFERENCES food_items(food_id)
);

select * from order_items;
select * from orders;
DELETE FROM order_items where order_id=3;
DELETE FROM orders where order_id=3; 
ALTER TABLE orders AUTO_INCREMENT = 1;
ALTER TABLE order_items AUTO_INCREMENT = 1;

CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    
    admin_username VARCHAR(100) NOT NULL,
    
    admin_password VARCHAR(100) NOT NULL,
    
    admin_email VARCHAR(100)
);

INSERT INTO admin (admin_username, admin_password, admin_email)
VALUES ('admin', 'admin123', 'admin@canteen.local');

select * from admin;