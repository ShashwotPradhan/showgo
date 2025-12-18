// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Modal functionality
    const modal = document.getElementById('movieModal');
    const closeModalBtns = document.querySelectorAll('.close-modal');
    const addMovieBtn = document.getElementById('addMovieBtn');
    const movieForm = document.getElementById('movieForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');
    
    // Open modal for adding new movie
    if (addMovieBtn) {
        addMovieBtn.addEventListener('click', function() {
            modal.style.display = 'flex';
            modalTitle.textContent = 'Add New Movie';
            submitBtn.name = 'add_movie';
            submitBtn.textContent = 'Add Movie';
            movieForm.reset();
            document.getElementById('movieId').value = '';
        });
    }
    
    // Close modal
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Delete confirmation for movies
    document.querySelectorAll('button[name="delete_movie"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this movie? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Update booking status
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const bookingId = this.getAttribute('data-booking-id');
            const newStatus = this.value;
            
            fetch('update-booking-status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `booking_id=${bookingId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Booking status updated successfully!');
                } else {
                    alert('Error updating status: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating booking status');
            });
        });
    });
    
    // Set current date for showtime form
    const showDateInput = document.getElementById('show_date');
    if (showDateInput) {
        const today = new Date().toISOString().split('T')[0];
        showDateInput.value = today;
        showDateInput.min = today;
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.display = 'none';
        });
    }, 5000);
});

// Search functionality
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let showRow = false;
        
        for (let j = 0; j < cells.length; j++) {
            if (cells[j]) {
                const text = cells[j].textContent || cells[j].innerText;
                if (text.toLowerCase().indexOf(filter) > -1) {
                    showRow = true;
                    break;
                }
            }
        }
        
        rows[i].style.display = showRow ? '' : 'none';
    }
}