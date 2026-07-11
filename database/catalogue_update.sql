USE admiral_motors_db;

UPDATE cars SET image_path = 'assets/images/admiral-veloce.png' WHERE car_name = 'Admiral Veloce';
UPDATE cars SET image_path = 'assets/images/apex-gtr.png' WHERE car_name = 'Apex GT-R';
UPDATE cars SET image_path = 'assets/images/northline-rs.png' WHERE car_name = 'Northline RS';
UPDATE cars SET image_path = 'assets/images/mirage-s.png' WHERE car_name = 'Mirage S';
UPDATE cars SET image_path = 'assets/images/azure-grand.png' WHERE car_name = 'Azure Grand';
UPDATE cars SET image_path = 'assets/images/velocity-8.png' WHERE car_name = 'Velocity 8';
UPDATE cars SET image_path = 'assets/images/pulse-r.png' WHERE car_name = 'Pulse R';

INSERT INTO cars (category_id, car_name, model_year, color, transmission, fuel_type, price, stock_quantity, description, image_path) VALUES
(1, 'Orion Black', 2024, 'Midnight Black', 'Automatic', 'Petrol', 7920000.00, 3, 'A dark, powerful performance coupe.', 'assets/images/orion-black.png'),
(1, 'Nova Sprint', 2023, 'Pearl White', 'Automatic', 'Petrol', 6340000.00, 2, 'A lightweight sports coupe with sharp handling.', 'assets/images/nova-sprint.png'),
(1, 'Titan Track', 2025, 'Racing Orange', 'Automatic', 'Petrol', 9720000.00, 1, 'A track-focused coupe with active aerodynamics.', 'assets/images/titan-track.png'),
(2, 'Azure Grand', 2025, 'Ocean Blue', 'Automatic', 'Hybrid', 8850000.00, 2, 'A refined grand tourer for long-distance performance.', 'assets/images/azure-grand.png'),
(2, 'Velocity 8', 2024, 'Steel Grey', 'Automatic', 'Petrol', 7290000.00, 3, 'A confident V8 grand touring coupe.', 'assets/images/velocity-8.png'),
(1, 'Pulse R', 2023, 'Arctic Silver', 'Manual', 'Petrol', 5890000.00, 2, 'A driver-focused manual sports car.', 'assets/images/pulse-r.png');
