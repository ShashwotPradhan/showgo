CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  movie_id INT,
  show_id INT,
  seat_number VARCHAR(10),
  price DECIMAL(8,2),
  ticket_id VARCHAR(60) UNIQUE,
  booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
  FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE
);
-- Add unique index to prevent same seat on same show being inserted twice
ALTER TABLE bookings
ADD UNIQUE KEY unique_show_seat (show_id, seat_number);