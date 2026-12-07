
<?php
require_once 'db.php';

// Retrieve all event records.
try {
    $sql = "SELECT * FROM events ORDER BY event_date DESC, start_time ASC";
    $stmt = $pdo->query($sql);
    $events = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Unable to retrieve event records. Please try again later.");
}

// Get success message.
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Event Management System</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="navbar">

    <div class="nav-container">

        <a href="index.php" class="brand">Event Manager</a>

        <nav>
            <a href="index.php" class="active">Events List</a>
            <a href="create.php">Add Event</a>
        </nav>

    </div>

</header>

<main class="container">

    <section class="page-heading heading-flex">

        <div>
            <h1>Event Management System</h1>
            <p>View and organize all registered events.</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            + Add New Event
        </a>

    </section>

    <?php if ($success): ?>
        <div class="alert success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <section class="stats-container">

        <div class="stat-card">
            <span>Total Events</span>
            <h2><?= count($events) ?></h2>
        </div>

        <div class="stat-card">
            <span>Upcoming Events</span>
            <h2>
                <?= count(array_filter($events, function($event) {
                    return $event['status'] === 'Upcoming';
                })) ?>
            </h2>
        </div>

        <div class="stat-card">
            <span>Completed Events</span>
            <h2>
                <?= count(array_filter($events, function($event) {
                    return $event['status'] === 'Completed';
                })) ?>
            </h2>
        </div>

    </section>

    <section class="table-card">

        <div class="table-heading">
            <div>
                <h2>Saved Events</h2>
                <p>List of events stored in the database.</p>
            </div>
        </div>

        <?php if (count($events) > 0): ?>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event Title</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Organizer Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($events as $event): ?>

                            <tr>

                                <td><?= e($event['id']) ?></td>

                                <td class="event-title">
                                    <?= e($event['event_title']) ?>
                                </td>

                                <td>
                                    <?= e($event['description']) ?>
                                </td>

                                <td>
                                    <?= e(date(
                                        'M d, Y',
                                        strtotime($event['event_date'])
                                    )) ?>
                                </td>

                                <td>
                                    <?= e(date(
                                        'h:i A',
                                        strtotime($event['start_time'])
                                    )) ?>
                                </td>

                                <td><?= e($event['location']) ?></td>

                                <td><?= e($event['organizer_email']) ?></td>

                                <td>
                                    <span class="status status-<?= strtolower(e($event['status'])) ?>">
                                        <?= e($event['status']) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">
                <h3>No records found</h3>
                <p>There are currently no saved events.</p>

                <a href="create.php" class="btn btn-primary">
                    Add Your First Event
                </a>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>Group 2 - Event Management System &copy; <?= date('Y') ?></p>
</footer>

</body>
</html>
