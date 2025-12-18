<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login
    $_SESSION['login_error'] = 'Please login to access dashboard';
    header('Location: admin-login.php');
    exit();
}

require_once 'db.php';
$conn = getDB();
// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_movie'])) {
        $title = $conn->real_escape_string($_POST['title']);
        $description = $conn->real_escape_string($_POST['description']);
        $duration = (int)$_POST['duration'];
        $poster_url = $conn->real_escape_string($_POST['poster_url']);
        $release_date = $conn->real_escape_string($_POST['release_date']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $sql = "INSERT INTO movies (title, description, duration, poster_url, release_date, status) 
                VALUES ('$title', '$description', $duration, '$poster_url', '$release_date', '$status')";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Movie added successfully!";
        } else {
            $_SESSION['error'] = "Error adding movie: " . $conn->error;
        }
        header("Location: admin_dashboard.php");
        exit();
    }
    
    if (isset($_POST['update_movie'])) {
        $id = (int)$_POST['id'];
        $title = $conn->real_escape_string($_POST['title']);
        $description = $conn->real_escape_string($_POST['description']);
        $duration = (int)$_POST['duration'];
        $poster_url = $conn->real_escape_string($_POST['poster_url']);
        $release_date = $conn->real_escape_string($_POST['release_date']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $sql = "UPDATE movies SET 
                title='$title', 
                description='$description', 
                duration=$duration, 
                poster_url='$poster_url', 
                release_date='$release_date', 
                status='$status' 
                WHERE id=$id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Movie updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating movie: " . $conn->error;
        }
        header("Location: admin_dashboard.php");
        exit();
    }
    
    if (isset($_POST['delete_movie'])) {
        $id = (int)$_POST['id'];
        $sql = "DELETE FROM movies WHERE id=$id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Movie deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting movie: " . $conn->error;
        }
        header("Location: admin_dashboard.php");
        exit();
    }
    
    if (isset($_POST['add_showtime'])) {
        $movie_id = (int)$_POST['movie_id'];
        $show_time = $conn->real_escape_string($_POST['show_time']);
        $show_date = $conn->real_escape_string($_POST['show_date']);
        $theater = $conn->real_escape_string($_POST['theater']);
        $price = (float)$_POST['price'];
        $available_seats = (int)$_POST['available_seats'];
        
        $sql = "INSERT INTO showtimes (movie_id, show_time, show_date, theater, price, available_seats) 
                VALUES ($movie_id, '$show_time', '$show_date', '$theater', $price, $available_seats)";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Showtime added successfully!";
        } else {
            $_SESSION['error'] = "Error adding showtime: " . $conn->error;
        }
        header("Location: admin_dashboard.php?tab=showtimes");
        exit();
    }
}

// Get current tab
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ShowGo</title>
    <link rel="stylesheet" href="css/admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo">
                <h2>ShowGo Admin</h2>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></p>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="admin_dashboard.php" class="<?php echo $tab == 'dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="admin_dashboard.php?tab=movies" class="<?php echo $tab == 'movies' ? 'active' : ''; ?>">
                        <i class="fas fa-film"></i> Movies</a></li>
                    <li><a href="admin_dashboard.php?tab=showtimes" class="<?php echo $tab == 'showtimes' ? 'active' : ''; ?>">
                        <i class="fas fa-clock"></i> Showtimes</a></li>
                    <li><a href="admin_dashboard.php?tab=bookings" class="<?php echo $tab == 'bookings' ? 'active' : ''; ?>">
                        <i class="fas fa-ticket-alt"></i> Bookings</a></li>
                    <li><a href="admin_dashboard.php?tab=users" class="<?php echo $tab == 'users' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Users</a></li>
                    <li><a href="index.php" target="_blank"><i class="fas fa-eye"></i> View Site</a></li>
                    <li><a href="admin-logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <h1>Admin Dashboard</h1>
                <div class="header-actions">
                    <div class="admin-profile">
                        <img src="images/admin.jpeg<?php echo urlencode($_SESSION['admin_username'] ?? 'Admin'); ?>&background=4A90E2&color=fff" alt="Admin">
                    </div>
                </div>
            </header>

            <!-- Message Display -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <!-- Content Area -->
            <div class="content-area">
                <?php
                switch($tab) {
                    case 'movies':
                        include 'admin-sections/movies.php';
                        break;
                    case 'showtimes':
                        include 'admin-sections/showtimes.php';
                        break;
                    case 'bookings':
                        include 'admin-sections/bookings.php';
                        break;
                    case 'users':
                        include 'admin-sections/users.php';
                        break;
                    default:
                        include 'admin-sections/dashboard.php';
                }
                ?>
            </div>
        </main>
    </div>

    <!-- Movie Modal -->
    <div id="movieModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h3 id="modalTitle">Add New Movie</h3>
            <form id="movieForm" method="POST">
                <input type="hidden" id="movieId" name="id">
                
                <div class="form-group">
                    <label for="title">Movie Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="duration">Duration (minutes) *</label>
                        <input type="number" id="duration" name="duration" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="release_date">Release Date</label>
                        <input type="date" id="release_date" name="release_date">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="poster_url">Poster</label>
                    <input type="url" id="poster_url" name="poster_url" placeholder="poster.jpg">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="now_showing">Now Showing</option>
                        <option value="coming_soon">Coming Soon</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel close-modal">Cancel</button>
                    <button type="submit" name="add_movie" id="submitBtn" class="btn-primary">Add Movie</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/admin-script.js"></script>
</body>
</html>