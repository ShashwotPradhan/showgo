<?php
// Handle edit mode
$edit_movie = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM movies WHERE id=$id");
    $edit_movie = $result->fetch_assoc();
}

// Search functionality
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT * FROM movies";
if ($search) {
    $query .= " WHERE title LIKE '%$search%' OR description LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$movies = $conn->query($query);
?>

<div class="section-header">
    <h2>Movies Management</h2>
    <div class="header-actions">
        <form method="GET" class="search-form">
            <input type="hidden" name="tab" value="movies">
            <div class="search-box">
                <input type="text" name="search" placeholder="Search movies..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <button class="btn btn-primary" id="addMovieBtn">
            <i class="fas fa-plus"></i> Add New Movie
        </button>
    </div>
</div>

<!-- Movie Form (Inline for Edit Mode) -->
<?php if ($edit_movie): ?>
<div class="card form-card">
    <h3>Edit Movie</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $edit_movie['id']; ?>">
        
        <div class="form-group">
            <label for="edit_title">Movie Title *</label>
            <input type="text" id="edit_title" name="title" value="<?php echo htmlspecialchars($edit_movie['title']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="edit_description">Description</label>
            <textarea id="edit_description" name="description" rows="4"><?php echo htmlspecialchars($edit_movie['description']); ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="edit_duration">Duration (minutes) *</label>
                <input type="number" id="edit_duration" name="duration" value="<?php echo $edit_movie['duration_minutes']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="edit_release_date">Release Date</label>
                <input type="date" id="edit_release_date" name="release_date" value="<?php echo $edit_movie['release_date']; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="edit_poster_url">Poster URL</label>
            <input type="url" id="edit_poster_url" name="poster_url" value="<?php echo htmlspecialchars($edit_movie['poster_url']); ?>" placeholder="https://example.com/poster.jpg">
        </div>
        
        <div class="form-group">
            <label for="edit_status">Status</label>
            <select id="edit_status" name="status">
                <option value="now_showing" <?php echo $edit_movie['status'] == 'now_showing' ? 'selected' : ''; ?>>Now Showing</option>
                <option value="coming_soon" <?php echo $edit_movie['status'] == 'coming_soon' ? 'selected' : ''; ?>>Coming Soon</option>
                <option value="archived" <?php echo $edit_movie['status'] == 'archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
        </div>
        
        <div class="form-actions">
            <a href="admin_dashboard.php?tab=movies" class="btn-cancel">Cancel</a>
            <button type="submit" name="update_movie" class="btn-primary">Update Movie</button>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Movies Table -->
<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Poster</th>
                <th>Title</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Release Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($movie = $movies->fetch_assoc()): ?>
            <tr>
                <td><?php echo $movie['id']; ?></td>
                <td>
                    <?php if($movie['poster_url']): ?>
                        <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" 
                             alt="<?php echo htmlspecialchars($movie['title']); ?>"
                             class="table-poster">
                    <?php else: ?>
                        <div class="no-poster">No Image</div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?php echo htmlspecialchars($movie['title']); ?></strong><br>
                    <small class="text-muted"><?php echo substr($movie['description'], 0, 100); ?>...</small>
                </td>
                <td><?php echo $movie['duration_minutes']; ?> min</td>
                <td>
                    <span class="status-badge status-<?php echo $movie['status']; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $movie['status'])); ?>
                    </span>
                </td>
                <td><?php echo $movie['release_date']; ?></td>
                <td>
                    <a href="admin_dashboard.php?tab=movies&edit=<?php echo $movie['id']; ?>" 
                       class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">
                        <button type="submit" name="delete_movie" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this movie?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if($movies->num_rows == 0): ?>
            <tr>
                <td colspan="7" class="text-center">No movies found. Add your first movie!</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>