<?php
// C:\xampp\htdocs\ResearchProject\lms\index.php (Upgraded)

require_once 'core/functions.php';
require_once 'config/db_connect.php';

// --- Dashboard Data Fetching ---

// 1. Stat Cards Data
$total_books_res = $conn->query("SELECT COUNT(id) AS total FROM books");
$total_books = $total_books_res->fetch_assoc()['total'];

$total_members_res = $conn->query("SELECT COUNT(id) AS total FROM members");
$total_members = $total_members_res->fetch_assoc()['total'];

$borrowed_books_res = $conn->query("SELECT COUNT(id) AS total FROM borrows WHERE status = 'borrowed'");
$borrowed_books = $borrowed_books_res->fetch_assoc()['total'];

$overdue_books_res = $conn->query("SELECT COUNT(id) AS total FROM borrows WHERE status = 'borrowed' AND due_date < CURDATE()");
$overdue_books = $overdue_books_res->fetch_assoc()['total'];

// 2. Chart Data: Books Borrowed vs Returned
$borrowed_chart_res = $conn->query("SELECT COUNT(id) AS total FROM borrows WHERE status = 'borrowed'");
$borrowed_chart_count = $borrowed_chart_res->fetch_assoc()['total'];

$returned_chart_res = $conn->query("SELECT COUNT(id) AS total FROM borrows WHERE status = 'returned'");
$returned_chart_count = $returned_chart_res->fetch_assoc()['total'];

include_once 'includes/header.php';
?>

<!-- Page Header -->
<h2><?php echo t('dashboard'); ?></h2>

<!-- Stat Cards Grid -->
<div class="dashboard-grid">
    <div class="card stat-card">
        <div class="stat-card-icon icon-books">
            <i class="fa-solid fa-book"></i>
        </div>
        <div class="stat-card-info">
            <h3><?php echo t('total_books'); ?></h3>
            <p><?php echo $total_books; ?></p>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-card-icon icon-members">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-card-info">
            <h3><?php echo t('total_members'); ?></h3>
            <p><?php echo $total_members; ?></p>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-card-icon icon-borrows">
            <i class="fa-solid fa-right-left"></i>
        </div>
        <div class="stat-card-info">
            <h3><?php echo t('books_borrowed'); ?></h3>
            <p><?php echo $borrowed_books; ?></p>
        </div>
    </div>
    <div class="card stat-card">
        <div class="stat-card-icon icon-overdue">
            <i class="fa-solid fa-calendar-times"></i>
        </div>
        <div class="stat-card-info">
            <h3><?php echo t('books_overdue'); ?></h3>
            <p><?php echo $overdue_books; ?></p>
        </div>
    </div>
</div>

<!-- Chart Section -->
<!-- Chart Section -->
<div class="card">
    <h3><?php echo t('borrow_return_overview'); ?></h3>
    <div class="chart-container">
        <canvas id="borrowReturnChart"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('borrowReturnChart').getContext('2d');

        // Pass data from PHP to JavaScript
        const borrowedCount = <?php echo $borrowed_chart_count; ?>;
        const returnedCount = <?php echo $returned_chart_count; ?>;

        const isDarkMode = document.documentElement.classList.contains('dark-theme');
        const textColor = isDarkMode ? '#e4e6eb' : '#6c757d';
        const gridColor = isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)';

        const borrowReturnChart = new Chart(ctx, {
            type: 'bar', // Type of chart: bar, line, pie, doughnut
            data: {
                labels: ['<?php echo t("books_borrowed"); ?>', '<?php echo t("borrow_status_returned"); ?>'],
                datasets: [{
                    label: '<?php echo t("chart_label_count"); ?>',
                    data: [borrowedCount, returnedCount],
                    backgroundColor: [
                        'rgba(255, 193, 7, 0.5)', // Warning color
                        'rgba(25, 135, 84, 0.5)' // Success color
                    ],
                    borderColor: [
                        'rgba(255, 193, 7, 1)',
                        'rgba(25, 135, 84, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            precision: 0 // Show only whole numbers
                        },
                        grid: {
                            color: gridColor
                        }
                    },
                    x: {
                        ticks: {
                            color: textColor
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Hide the legend box
                    }
                }
            }
        });
    });
</script>

<?php
$conn->close();
include_once 'includes/footer.php';
?>