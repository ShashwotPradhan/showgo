DROP TABLE IF EXISTS booking;
CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    seat_number VARCHAR(10) NOT NULL,
    booked_at DATETIME NOT NULL,
    movie_id INT DEFAULT NULL,
    show_time VARCHAR(50) DEFAULT NULL,

    UNIQUE (seat_number),               -- prevents double booking
    INDEX (user_id)
);
