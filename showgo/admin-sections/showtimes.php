<?php
// Get movies for dropdown
$movies = $conn->query("SELECT id, title FROM movies ORDER BY title");

// Get showtimes
$showtimes = $conn->query("SELECT s.*, m.title as movie_title FROM shows s 
                          JOIN movies m ON s.movie_id = m.id 
                          ORDER BY s.show_date DESC, s.show_time");
?>

<div class="section-header">
    <h2>Showtimes Management</h2>
</div>

<!-- Add Showtime Form -->
<div class="card form-card">
    <h3>Add New Showtime</h3>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="movie_id">Movie *</label>
                <select id="movie_id" name="movie_id" required>
                    <option value="">Select a movie</option>
                    <?php while($movie = $movies->fetch_assoc()): ?>
                        <option value="<?php echo $movie['id']; ?>"><?php echo htmlspecialchars($movie['title']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="show_date">Date *</label>
                <input type="date" id="show_date" name="show_date" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="show_time">Time *</label>
                <input type="time" id="show_time" name="show_time" required>
            </div>
        
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="price">Price (Rs.) *</label>
                <input type="number" step="0.01" id="price" name="price" required>
            </div>
            
            <div class="form-group">
                <label for="available_seats">Seats </label>
                <input type="number" id="available_seats" name="available_seats" value="25" required>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="add_showtime" class="btn-primary">Add Showtime</button>
        </div>
    </form>
</div>

<!-- Showtimes Table -->
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Movie</th>
                <th>Date</th>
                <th>Time</th>
                <th>Price</th>
                <th>Seats</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($showtime = $showtimes->fetch_assoc()): ?>
            <tr>
                <td><?php echo $showtime['id']; ?></td>
                <td><?php echo htmlspecialchars($showtime['movie_title']); ?></td>
                <td><?php echo $showtime['show_date']; ?></td>
                <td><?php echo date('h:i A', strtotime($showtime['show_time'])); ?></td>
                <td>Rs.<?php echo number_format($showtime['price_per_seat'], 2); ?></td>
                <td><?php echo $showtime['available_seats']; ?></td>
                <td>
                    <button class="btn btn-sm btn-warning edit-showtime" 
                            data-id="<?php echo $showtime['id']; ?>">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger delete-showtime" 
                            data-id="<?php echo $showtime['id']; ?>">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>