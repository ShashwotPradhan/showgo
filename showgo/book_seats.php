<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ShowGo - Book Movie Tickets</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Booking-specific styles */
    .booking-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .booking-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .booking-header h1 {
      color: #ff6b6b;
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    
    .booking-header p {
      color: #ccc;
      font-size: 1.1rem;
    }
    
    .movies-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 30px;
      margin-bottom: 50px;
    }
    
    .movie-booking-card {
      background: linear-gradient(145deg, #1a1a2e, #16213e);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .movie-booking-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    }
    
    .movie-booking-poster {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }
    
    .movie-booking-info {
      padding: 20px;
    }
    
    .movie-booking-info h3 {
      color: #ffd166;
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
    
    .movie-booking-info p {
      color: #ccc;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }
    
    .price-tag {
      background-color: #ff6b6b;
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: bold;
      display: inline-block;
      margin-bottom: 15px;
    }
    
    /* Time slots styles */
    .time-slots {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 15px;
    }
    
    .time-slot {
      background-color: #4cc9f0;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s;
      flex: 1;
      min-width: 100px;
      text-align: center;
    }
    
    .time-slot:hover {
      background-color: #3aa8d0;
      transform: scale(1.05);
    }
    
    .time-slot.selected {
      background-color: #06d6a0;
      box-shadow: 0 0 0 2px white;
    }
    
    /* Modal styles */
    .booking-modal {
      display:block;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.9);
      z-index: 1000;
      overflow-y: auto;
    }
    
    .modal-content {
      background-color: #1a1a2e;
      margin: 50px auto;
      padding: 30px;
      border-radius: 15px;
      width: 90%;
      max-width: 1000px;
      position: relative;
      border: 2px solid #4cc9f0;
    }
    
    .close-modal {
      position: absolute;
      top: 20px;
      right: 25px;
      font-size: 30px;
      color: #ff6b6b;
      cursor: pointer;
      background: none;
      border: none;
      z-index: 2;
    }
    
    .modal-header {
      text-align: center;
      margin-bottom: 30px;
      position: relative;
    }
    
    .modal-header h2 {
      color: #ffd166;
      font-size: 2rem;
      margin-bottom: 10px;
    }
    
    .modal-header p {
      color: #ccc;
    }
    
    .selected-time-display {
      display: inline-block;
      background-color: #06d6a0;
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      font-weight: bold;
      margin-top: 10px;
    }
    
    .booking-summary {
      background-color: #0f3460;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      color: #fff;
    }
    
    .total-price {
      font-size: 1.5rem;
      font-weight: bold;
      color: #ffd166;
      border-top: 2px solid #4cc9f0;
      padding-top: 15px;
      margin-top: 15px;
    }
    
    .seats-container {
      margin-bottom: 40px;
    }
    
    .screen-label {
      text-align: center;
      color: #ffd166;
      font-size: 1.2rem;
      margin-bottom: 20px;
      padding: 10px;
      background-color: rgba(0, 0, 0, 0.3);
      border-radius: 5px;
      position: relative;
    }
    
    .screen-label:before {
      content: "";
      position: absolute;
      top: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80%;
      height: 5px;
      background-color: #ffd166;
      border-radius: 5px 5px 0 0;
    }
    
    .seats-grid {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }
    
    .seat-row {
      display: flex;
      gap: 15px;
      justify-content: center;
    }
    
    .seat {
      width: 40px;
      height: 40px;
      background-color: #2d3047;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s;
      color: white;
      font-weight: bold;
      position: relative;
    }
    
    .seat:hover {
      background-color: #3d4067;
      transform: scale(1.1);
    }
    
    .seat.selected {
      background-color: #4cc9f0;
      transform: scale(1.1);
      box-shadow: 0 0 10px rgba(76, 201, 240, 0.7);
    }
    
    .seat.occupied {
      background-color: #ff6b6b;
      cursor: not-allowed;
      transform: none;
    }
    
    .seat.occupied:hover {
      background-color: #ff6b6b;
      transform: none;
    }
    
    .seat-legend {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
    
    .legend-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #ccc;
    }
    
    .legend-color {
      width: 20px;
      height: 20px;
      border-radius: 4px;
    }
    
    .legend-available {
      background-color: #2d3047;
    }
    
    .legend-selected {
      background-color: #4cc9f0;
    }
    
    .legend-occupied {
      background-color: #ff6b6b;
    }
    
    .booking-actions {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }
    
    .cancel-btn {
      background-color: #6c757d;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .confirm-btn {
      background-color: #06d6a0;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .cancel-btn:hover {
      background-color: #5a6268;
    }
    
    .confirm-btn:hover {
      background-color: #05b387;
    }
    
    /* Dashboard button */
    .dashboard-link {
      display: inline-block;
      background-color: #7209b7;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s;
      margin-left: 20px;
    }
    
    .dashboard-link:hover {
      background-color: #5a08a3;
    }
    
    /* Confirmation dialog */
    .confirmation-dialog {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.95);
      z-index: 1100;
      align-items: center;
      justify-content: center;
    }
    
    .dialog-content {
      background-color: #1a1a2e;
      padding: 40px;
      border-radius: 15px;
      width: 90%;
      max-width: 500px;
      text-align: center;
      border: 2px solid #06d6a0;
      box-shadow: 0 0 30px rgba(6, 214, 160, 0.3);
    }
    
    .dialog-content h3 {
      color: #06d6a0;
      font-size: 1.8rem;
      margin-bottom: 20px;
    }
    
    .dialog-content p {
      color: #ccc;
      margin-bottom: 15px;
    }
    
    .booking-details {
      background-color: #0f3460;
      padding: 20px;
      border-radius: 10px;
      margin: 20px 0;
      text-align: left;
    }
    
    .booking-detail-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      color: #fff;
    }
    
    .booking-detail-row:last-child {
      margin-bottom: 0;
    }
    
    .booking-id {
      font-size: 1.5rem;
      color: #ffd166;
      font-weight: bold;
      margin: 20px 0;
      padding: 10px;
      background-color: rgba(255, 209, 102, 0.1);
      border-radius: 8px;
    }
    
    .dialog-actions {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    
    .dialog-btn {
      background-color: #4cc9f0;
      color: white;
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    .dialog-btn:hover {
      background-color: #3aa8d0;
    }
    
    .dialog-btn.print {
      background-color: #ff6b6b;
    }
    
    .dialog-btn.print:hover {
      background-color: #ff5252;
    }
    
    /* Back to movies button */
    .back-to-movies {
      text-align: center;
      margin-top: 30px;
    }
    
    .back-btn {
      background-color: #7209b7;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .back-btn:hover {
      background-color: #5a08a3;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .movies-grid {
        grid-template-columns: 1fr;
      }
      
      .seat {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
      }
      
      .seat-row {
        gap: 8px;
      }
      
      .booking-actions {
        flex-direction: column;
        gap: 15px;
      }
      
      .booking-actions button {
        width: 100%;
      }
      
      .time-slots {
        flex-direction: column;
      }
      
      .time-slot {
        width: 100%;
      }
      
      .dialog-actions {
        flex-direction: column;
      }
      
      .dialog-btn {
        width: 100%;
      }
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
        <!-- <li><a href="user-login.php">Login</a></li> -->
        <li><a href="admin-login.php">Admin</a></li>
        <li><a href="user-dashboard.php" class="dashboard-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      </ul>
    </nav>
  </header>
  <div class="booking-container">
    <div class="booking-header">
      <h1>Book Your Movie Tickets</h1>
      <p>Select a movie and time slot, then choose your seats!</p>
    </div>
    
    <div class="movies-grid">    
    <div class="back-to-movies">
      <button class="back-btn" onclick="window.location.href='index.php'">
        <i class="fas fa-arrow-left"></i> Back to Home
      </button>
    </div>
  </div>
  
  <!-- Booking Modal (Opens directly when time slot is clicked) -->
  <div id="bookingModal" class="booking-modal">
    <div class="modal-content">
      <button class="close-modal" onclick="closeBookingModal()">&times;</button>
      
      <div class="modal-header">
        <h2 id="modalMovieTitle">Avengers: EndGame</h2>
        <div class="selected-time-display" id="selectedTimeDisplay">10:00 PM</div>
      </div>
      
      <div class="booking-summary">
        <div class="summary-row">
          <span>Selected Seats:</span>
          <span id="selectedSeatsList">None</span>
        </div>
        <div class="summary-row">
          <span>Seat Price (per seat):</span>
          <span id="seatPrice">Rs.400</span>
        </div>
        <div class="summary-row">
          <span>Number of Seats:</span>
          <span id="seatCount">0</span>
        </div>
        <div class="summary-row total-price">
          <span>Total Amount:</span>
          <span id="totalAmount">Rs.0</span>
        </div>
      </div>
      
      <div class="seats-container">
        <div class="screen-label">SCREEN THIS WAY</div>
        
        <div class="seats-grid" id="seatsGrid">
          <!-- Seats will be generated by JavaScript -->
        </div>
        
        <div class="seat-legend">
          <div class="legend-item">
            <div class="legend-color legend-available"></div>
            <span>Available</span>
          </div>
          <div class="legend-item">
            <div class="legend-color legend-selected"></div>
            <span>Selected</span>
          </div>
          <div class="legend-item">
            <div class="legend-color legend-occupied"></div>
            <span>Occupied</span>
          </div>
        </div>
      </div>
      
      <div class="booking-actions">
        <button class="cancel-btn" onclick="closeBookingModal()">
          <i class="fas fa-times"></i> Cancel & Return
        </button>
        <button class="confirm-btn" onclick="confirmBooking()">
          <i class="fas fa-check"></i> Confirm Booking
        </button>
      </div>
    </div>
  </div>
  
  <!-- Confirmation Dialog -->
  <div id="confirmationDialog" class="confirmation-dialog">
    <div class="dialog-content">
      <h3>🎉 Booking Confirmed! 🎉</h3>
      <p>Your tickets have been successfully booked.</p>
      
      <div class="booking-details" id="bookingDetails">
        <!-- Booking details will be inserted here -->
      </div>
      
      <div class="booking-id">Booking ID: <span id="bookingId">SHOWGO-<?php echo rand(10000, 99999); ?></span></div>
      
      <p><i class="fas fa-info-circle"></i> Please show this confirmation at the ticket counter.</p>
      
      <div class="dialog-actions">
        <button class="dialog-btn print" onclick="printConfirmation()">
          <i class="fas fa-print"></i> Print / Screenshot
        </button>
        <button class="dialog-btn" onclick="goToDashboard()">
          <i class="fas fa-tachometer-alt"></i> Go to Dashboard
        </button>
        <button class="dialog-btn" onclick="closeConfirmationDialog()">
          <i class="fas fa-home"></i> Back to Home
        </button>
      </div>
    </div>
  </div>
  
  <footer>Copyright ©2025 ShowGo</footer>
  
  <script>
    // Movies database
    const movies = {
      1: {
        title: "Avengers: EndGame",
        basePrice: 400,
        timeSlots: {
          "8:00 AM": { price: 400, occupiedSeats: ['A1', 'A2', 'B5', 'C3'] },
          "3:30 PM": { price: 400, occupiedSeats: ['D7', 'E4', 'F6', 'B3'] },
          "10:00 PM": { price: 450, occupiedSeats: ['A5', 'B2', 'C8', 'D4', 'E1'] }
        }
      },
      2: {
        title: "Avatar: Fire and Ash",
        basePrice: 450,
        timeSlots: {
          "10:00 AM": { price: 450, occupiedSeats: ['A3', 'B2', 'C6'] },
          "1:00 PM": { price: 450, occupiedSeats: ['D4', 'E5', 'F1', 'F2'] },
          "4:00 PM": { price: 450, occupiedSeats: ['A1', 'B3', 'C4', 'D2'] }
        }
      },
      3: {
        title: "Bhool Bhulaiyaa 3",
        basePrice: 350,
        timeSlots: {
          "11:45 AM": { price: 350, occupiedSeats: ['A4', 'B3', 'C2'] },
          "2:00 PM": { price: 350, occupiedSeats: ['D5', 'E1', 'E2', 'F3'] },
          "7:30 PM": { price: 400, occupiedSeats: ['A6', 'B1', 'C5', 'D3', 'E4'] }
        }
      }
    };
    
    // Current booking state
    let currentBooking = {
      movieId: null,
      movieTitle: "",
      timeSlot: "",
      seatPrice: 0,
      selectedSeats: [],
      totalPrice: 0
    };
    
    // Time slot selection
    function selectTimeSlot(movieId, time, price) {
      const movie = movies[movieId];
      if (!movie) return;
      
      // Reset current booking
      currentBooking = {
        movieId: movieId,
        movieTitle: movie.title,
        timeSlot: time,
        seatPrice: price,
        selectedSeats: [],
        totalPrice: 0
      };
      
      // Update modal content
      document.getElementById('modalMovieTitle').textContent = movie.title;
      document.getElementById('selectedTimeDisplay').textContent = time;
      document.getElementById('seatPrice').textContent = `Rs.${price}`;
      updateBookingSummary();
      
      // Generate seats for this time slot
      const occupiedSeats = movie.timeSlots[time]?.occupiedSeats || [];
      generateSeats(occupiedSeats);
      
      // Show modal directly (no need for separate seat selection button)
      document.getElementById('bookingModal').style.display = 'block';
      
      // Scroll to top of modal
      window.scrollTo(0, 0);
    }
    
    // Close booking modal
    function closeBookingModal() {
      document.getElementById('bookingModal').style.display = 'none';
      // Reset time slot selections
      document.querySelectorAll('.time-slot').forEach(btn => {
        btn.classList.remove('selected');
      });
    }
    
    // Generate seats layout
    function generateSeats(occupiedSeats) {
      const seatsGrid = document.getElementById('seatsGrid');
      seatsGrid.innerHTML = '';
      
      const rows = ['A', 'B', 'C', 'D', 'E', 'F'];
      const seatsPerRow = 10;
      
      rows.forEach(row => {
        const rowDiv = document.createElement('div');
        rowDiv.className = 'seat-row';
        
        for (let i = 1; i <= seatsPerRow; i++) {
          const seatId = `${row}${i}`;
          const seatDiv = document.createElement('div');
          seatDiv.className = 'seat';
          seatDiv.id = `seat-${seatId}`;
          seatDiv.textContent = seatId;
          
          // Check if seat is occupied
          if (occupiedSeats.includes(seatId)) {
            seatDiv.classList.add('occupied');
            seatDiv.onclick = null;
          } else {
            seatDiv.onclick = () => toggleSeatSelection(seatId);
          }
          
          // Check if seat is already selected
          if (currentBooking.selectedSeats.includes(seatId)) {
            seatDiv.classList.add('selected');
          }
          
          rowDiv.appendChild(seatDiv);
        }
        
        seatsGrid.appendChild(rowDiv);
      });
    }
    
    // Toggle seat selection
    function toggleSeatSelection(seatId) {
      const seatIndex = currentBooking.selectedSeats.indexOf(seatId);
      const seatElement = document.getElementById(`seat-${seatId}`);
      
      if (seatIndex === -1) {
        // Add seat to selection
        currentBooking.selectedSeats.push(seatId);
        seatElement.classList.add('selected');
      } else {
        // Remove seat from selection
        currentBooking.selectedSeats.splice(seatIndex, 1);
        seatElement.classList.remove('selected');
      }
      
      updateBookingSummary();
    }
    
    // Update booking summary
    function updateBookingSummary() {
      const seatCount = currentBooking.selectedSeats.length;
      const totalPrice = seatCount * currentBooking.seatPrice;
      
      document.getElementById('selectedSeatsList').textContent = 
        currentBooking.selectedSeats.length > 0 ? 
        currentBooking.selectedSeats.join(', ') : 'None';
      
      document.getElementById('seatCount').textContent = seatCount;
      document.getElementById('totalAmount').textContent = `Rs.${totalPrice}`;
      
      currentBooking.totalPrice = totalPrice;
    }
    
    // Confirm booking
    function confirmBooking() {
      if (currentBooking.selectedSeats.length === 0) {
        alert('Please select at least one seat.');
        return;
      }
      
      // Generate booking details for confirmation dialog
      const bookingDetails = document.getElementById('bookingDetails');
      bookingDetails.innerHTML = `
        <div class="booking-detail-row">
          <span><strong>Movie:</strong></span>
          <span>${currentBooking.movieTitle}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Time:</strong></span>
          <span>${currentBooking.timeSlot}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Seats:</strong></span>
          <span>${currentBooking.selectedSeats.join(', ')}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Total Seats:</strong></span>
          <span>${currentBooking.selectedSeats.length}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Price per seat:</strong></span>
          <span>Rs.${currentBooking.seatPrice}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Total Amount:</strong></span>
          <span>Rs.${currentBooking.totalPrice}</span>
        </div>
        <div class="booking-detail-row">
          <span><strong>Date:</strong></span>
          <span>${new Date().toLocaleDateString()}</span>
        </div>
      `;
      
      // Generate a new booking ID
      document.getElementById('bookingId').textContent = `SHOWGO-${Math.floor(10000 + Math.random() * 90000)}`;
      
      // Hide booking modal and show confirmation dialog
      closeBookingModal();
      document.getElementById('confirmationDialog').style.display = 'flex';
      
      // Save booking to localStorage
      saveBookingToStorage();
      
      // Update the time slot to show it's partially booked
      updateTimeSlotOccupancy();
    }
    
    // Save booking to localStorage
    function saveBookingToStorage() {
      let bookings = JSON.parse(localStorage.getItem('showgoBookings')) || [];
      
      const bookingRecord = {
        id: document.getElementById('bookingId').textContent,
        movieId: currentBooking.movieId,
        movieTitle: currentBooking.movieTitle,
        timeSlot: currentBooking.timeSlot,
        seats: currentBooking.selectedSeats,
        seatPrice: currentBooking.seatPrice,
        totalPrice: currentBooking.totalPrice,
        date: new Date().toISOString(),
        status: 'confirmed'
      };
      
      bookings.push(bookingRecord);
      localStorage.setItem('showgoBookings', JSON.stringify(bookings));
    }
    
    // Update time slot occupancy in the movies object
    function updateTimeSlotOccupancy() {
      if (movies[currentBooking.movieId] && movies[currentBooking.movieId].timeSlots[currentBooking.timeSlot]) {
        // Add newly booked seats to occupied seats for that time slot
        movies[currentBooking.movieId].timeSlots[currentBooking.timeSlot].occupiedSeats = 
          movies[currentBooking.movieId].timeSlots[currentBooking.timeSlot].occupiedSeats.concat(currentBooking.selectedSeats);
      }
    }
    
    // Print confirmation
    function printConfirmation() {
      const printContent = document.getElementById('confirmationDialog').innerHTML;
      const originalContent = document.body.innerHTML;
      
      document.body.innerHTML = `
        <html>
          <head>
            <title>ShowGo Booking Confirmation</title>
            <style>
              body { font-family: Arial, sans-serif; padding: 20px; }
              .print-header { text-align: center; margin-bottom: 30px; }
              .print-header h1 { color: #06d6a0; }
              .booking-info { background: #f5f5f5; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
              .booking-id { font-size: 24px; font-weight: bold; text-align: center; margin: 20px 0; }
              .note { text-align: center; margin-top: 30px; font-style: italic; }
            </style>
          </head>
          <body>
            <div class="print-header">
              <h1>ShowGo Ticket Confirmation</h1>
              <p>${new Date().toLocaleString()}</p>
            </div>
            ${document.getElementById('bookingDetails').outerHTML}
            <div class="booking-id">${document.getElementById('bookingId').outerHTML}</div>
            <div class="note">Please show this confirmation at the ticket counter.</div>
            <script>
              window.onload = function() {
                window.print();
                setTimeout(function() {
                  document.body.innerHTML = originalContent;
                  window.location.reload();
                }, 1000);
              };
            <\/script>
          </body>
        </html>
      `;
      
      window.print();
    }
    
    // Close confirmation dialog
    function closeConfirmationDialog() {
      document.getElementById('confirmationDialog').style.display = 'none';
      // Redirect to home page
      window.location.href = 'index.php';
    }
    
    // Go to dashboard
    function goToDashboard() {
      window.location.href = 'user-dashboard.php';
    }
    
    // Close modals when clicking outside
    window.onclick = function(event) {
      const bookingModal = document.getElementById('bookingModal');
      const confirmationDialog = document.getElementById('confirmationDialog');
      
      if (event.target === bookingModal) {
        closeBookingModal();
      }
      
      if (event.target === confirmationDialog) {
        closeConfirmationDialog();
      }
    }
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(event) {
      // ESC key closes modals
      if (event.key === 'Escape') {
        if (document.getElementById('bookingModal').style.display === 'block') {
          closeBookingModal();
        }
        if (document.getElementById('confirmationDialog').style.display === 'flex') {
          closeConfirmationDialog();
        }
      }
    });
    
    // Initialize with some demo bookings in localStorage if empty
    window.onload = function() {
      if (!localStorage.getItem('showgoBookings')) {
        const demoBookings = [
          {
            id: 'SHOWGO-12345',
            movieId: 1,
            movieTitle: 'Avengers: EndGame',
            timeSlot: '10:00 PM',
            seats: ['C5', 'C6'],
            seatPrice: 450,
            totalPrice: 900,
            date: new Date(Date.now() - 3*24*60*60*1000).toISOString(),
            status: 'confirmed'
          },
          {
            id: 'SHOWGO-67890',
            movieId: 3,
            movieTitle: 'Bhool Bhulaiyaa 3',
            timeSlot: '7:30 PM',
            seats: ['D3', 'D4', 'D5'],
            seatPrice: 400,
            totalPrice: 1200,
            date: new Date(Date.now() - 1*24*60*60*1000).toISOString(),
            status: 'confirmed'
          }
        ];
        localStorage.setItem('showgoBookings', JSON.stringify(demoBookings));
      }
      
      // Highlight time slots that have bookings
      highlightBookedTimeSlots();
    };
    
    // Highlight time slots that have existing bookings
    function highlightBookedTimeSlots() {
      const bookings = JSON.parse(localStorage.getItem('showgoBookings')) || [];
      
      bookings.forEach(booking => {
        // This function would be expanded to show which time slots have limited availability
        console.log(`Time slot ${booking.timeSlot} for ${booking.movieTitle} has bookings`);
      });
    }
  </script>
</body>
</html>