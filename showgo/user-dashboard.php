<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['users_logged_in']) || !$_SESSION['users_logged_in']) {
    header("Location: user-login.php");
    exit();
}

$conn = getDB();
$user_id = $_SESSION['users_id'];

// Check for success message
$success_message = '';
if (isset($_SESSION['booking_success'])) {
    $success_message = $_SESSION['booking_success']['message'];
    unset($_SESSION['booking_success']);
}

// Get user's bookings
$stmt = $conn->prepare("
    SELECT b.*, 
           CASE 
               WHEN b.movie_id = 1 THEN 'Avengers: EndGame'
               WHEN b.movie_id = 2 THEN 'Avatar: Fire and Ash'
               WHEN b.movie_id = 3 THEN 'Bhool Bhulaiyaa 3'
               ELSE 'Unknown Movie'
           END as movie_title
    FROM bookings b
    WHERE b.user_id = ?
    ORDER BY b.booked_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Group bookings by ticket base ID
$grouped_bookings = [];
foreach ($bookings as $booking) {
    $ticket_base = explode('-', $booking['ticket_id'])[0];
    if (!isset($grouped_bookings[$ticket_base])) {
        $grouped_bookings[$ticket_base] = [
            'ticket_id' => $ticket_base,
            'movie_title' => $booking['movie_title'],
            'show_id' => $booking['show_id'],
            'seats' => [],
            'total_amount' => 0,
            'booked_at' => $booking['booked_at']
        ];
    }
    $grouped_bookings[$ticket_base]['seats'][] = $booking['seat_number'];
    $grouped_bookings[$ticket_base]['total_amount'] += $booking['price'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - ShowGO</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .bookings-grid {
            display: grid;
            gap: 20px;
        }
        
        .booking-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .booking-card:hover {
            transform: translateY(-5px);
        }
        
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f8f9fa;
        }
        
        .booking-id {
            background: #e9ecef;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
        }
        
        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .detail-item h4 {
            color: #666;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .detail-item p {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }
        
        .seats-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .amount-section {
            text-align: right;
            padding-top: 15px;
            border-top: 2px solid #f8f9fa;
        }
        
        .total-amount {
            font-size: 24px;
            color: #198754;
            font-weight: bold;
        }
        
        .no-bookings {
            text-align: center;
            padding: 50px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #666;
        }
        
        .no-bookings h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .btn-book-now {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
        }
        
        .btn-book-now:hover {
            background: #157347;
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="logo-link">
            <div class="logo"><strong>ShowGO</strong></div>
        </a>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="booking.php">Movies</a></li>
                <li><a href="ticket_rates.php">Ticket Rate</a></li>
                <li><a href="user-dashboard.php">Dashboard</a></li>
                <li><a href="user-logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-container">
        <?php if ($success_message): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['users_name']); ?>!</h1>
            <p>Here's your booking history and statistics</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($grouped_bookings); ?></div>
                <p>Total Bookings</p>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($bookings); ?></div>
                <p>Total Tickets</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    Rs.<?php echo array_sum(array_column($bookings, 'price')); ?>
                </div>
                <p>Total Spent</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php echo count(array_unique(array_column($bookings, 'movie_id'))); ?>
                </div>
                <p>Movies Watched</p>
            </div>
        </div>

        <!-- Bookings List -->
        <h2>My Bookings</h2>
        
        <?php if(empty($grouped_bookings)): ?>
            <div class="no-bookings">
                <h3>No bookings yet!</h3>
                <p>You haven't made any bookings yet.</p>
                <a href="index.php" class="btn-book-now">Book Your First Movie</a>
            </div>
        <?php else: ?>
            <div class="bookings-grid">
                <?php foreach($grouped_bookings as $booking): ?>
                <div class="booking-card">
                    <div class="booking-header">
                        <h3><?php echo htmlspecialchars($booking['movie_title']); ?></h3>
                        <span class="booking-id">Booking ID: <?php echo $booking['ticket_id']; ?></span>
                    </div>
                    
                    <div class="booking-details">
                        <div class="detail-item">
                            <h4>Booked On</h4>
                            <p><?php echo date('M d, Y h:i A', strtotime($booking['booked_at'])); ?></p>
                        </div>
                        <div class="detail-item">
                            <h4>Show Time</h4>
                            <p>
                                <?php 
                                // Convert show_id to readable time
                                $show_id = $booking['show_id'];
                                $movie_id = substr($show_id, 0, 1);
                                $time_part = substr($show_id, 1);
                                if (strlen($time_part) == 4) {
                                    echo substr($time_part, 0, 2) . ':' . substr($time_part, 2);
                                } else {
                                    echo 'Evening Show';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="detail-item">
                            <h4>Number of Seats</h4>
                            <p><?php echo count($booking['seats']); ?></p>
                        </div>
                    </div>
                    
                    <div class="seats-list">
                        <strong>Seats:</strong> <?php echo implode(', ', $booking['seats']); ?>
                    </div>
                    
                    <div class="amount-section">
                        <span class="total-amount">Rs.<?php echo $booking['total_amount']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>