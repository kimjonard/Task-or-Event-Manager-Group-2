
<?php
require_once 'db.php';

$errors = [];

$event_title = "";
$description = "";
$event_date = "";
$start_time = "";
$location = "";
$organizer_email = "";
$status = "Upcoming";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Check CSRF token.
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {
        $errors[] = "Invalid form submission. Please try again.";
    }

    // Collect and trim submitted values.
    $event_title = trim($_POST['event_title'] ?? "");
    $description = trim($_POST['description'] ?? "");
    $event_date = trim($_POST['event_date'] ?? "");
    $start_time = trim($_POST['start_time'] ?? "");
    $location = trim($_POST['location'] ?? "");
    $organizer_email = trim($_POST['organizer_email'] ?? "");
    $status = trim($_POST['status'] ?? "");

    // Required field validation.
    if ($event_title === "") {
        $errors[] = "Event title is required.";
    } elseif (strlen($event_title) > 150) {
        $errors[] = "Event title must not exceed 150 characters.";
    }

    if ($description === "") {
        $errors[] = "Event description is required.";
    }

    if ($event_date === "") {
        $errors[] = "Event date is required.";
    } else {
        $date = DateTime::createFromFormat('!Y-m-d', $event_date);

        if (!$date || $date->format('Y-m-d') !== $event_date) {
            $errors[] = "Please enter a valid event date.";
        }
    }

    if ($start_time === "") {
        $errors[] = "Event starting time is required.";
    } elseif (
        !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $start_time)
    ) {
        $errors[] = "Please enter a valid starting time.";
    }

    if ($location === "") {
        $errors[] = "Event location is required.";
    } elseif (strlen($location) > 150) {
        $errors[] = "Location must not exceed 150 characters.";
    }

    if ($organizer_email === "") {
        $errors[] = "Organizer email is required.";
    } elseif (
        !filter_var($organizer_email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = "Please enter a valid email address.";
    } elseif (strlen($organizer_email) > 150) {
        $errors[] = "Email must not exceed 150 characters.";
    }

    $allowed_statuses = [
        "Upcoming",
        "Ongoing",
        "Completed",
        "Cancelled"
    ];

    if (!in_array($status, $allowed_statuses, true)) {
        $errors[] = "Please select a valid event status.";
    }

    // Insert record if there are no validation errors.
    if (empty($errors)) {

        try {
            $sql = "INSERT INTO events
                    (event_title, description, event_date,
                     start_time, location, organizer_email, status)
                    VALUES
                    (:event_title, :description, :event_date,
                     :start_time, :location, :organizer_email, :status)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':event_title' => $event_title,
                ':description' => $description,
                ':event_date' => $event_date,
                ':start_time' => $start_time,
                ':location' => $location,
                ':organizer_email' => $organizer_email,
                ':status' => $status
            ]);

            $_SESSION['success'] = "Event successfully added!";

            // Redirect to READ page.
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Unable to save the event. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Event | Event Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="brand">Event Manager</a>

        <nav>
            <a href="index.php">Events List</a>
            <a href="create.php" class="active">Add Event</a>
        </nav>
    </div>
</header>

<main class="container">

    <div class="page-heading">
        <h1>Add New Event</h1>
        <p>Enter the event information below to create a new record.</p>
    </div>

    <section class="form-card">

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <strong>Please correct the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="create.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">
                <label for="event_title">Event Title *</label>
                <input
                    type="text"
                    id="event_title"
                    name="event_title"
                    maxlength="150"
                    value="<?= e($event_title) ?>"
                    placeholder="Enter event title"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Event Description *</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe your event"
                    required
                ><?= e($description) ?></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="event_date">Event Date *</label>
                    <input
                        type="date"
                        id="event_date"
                        name="event_date"
                        value="<?= e($event_date) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="start_time">Starting Time *</label>
                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="<?= e($start_time) ?>"
                        required
                    >
                </div>

            </div>

            <div class="form-group">
                <label for="location">Event Location *</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    maxlength="150"
                    value="<?= e($location) ?>"
                    placeholder="Enter event venue"
                    required
                >
            </div>

            <div class="form-group">
                <label for="organizer_email">Organizer Email *</label>
                <input
                    type="email"
                    id="organizer_email"
                    name="organizer_email"
                    maxlength="150"
                    value="<?= e($organizer_email) ?>"
                    placeholder="example@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="status">Event Status *</label>
                <select id="status" name="status" required>
                    <?php
                    $statuses = [
                        "Upcoming",
                        "Ongoing",
                        "Completed",
                        "Cancelled"
                    ];

                    foreach ($statuses as $option):
                    ?>
                        <option
                            value="<?= e($option) ?>"
                            <?= $status === $option ? 'selected' : '' ?>
                        >
                            <?= e($option) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <p class="required-note">* Required fields</p>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Event
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>
    </section>

</main>

<footer>
    <p>Event Management System &copy; <?= date('Y') ?></p>
</footer>

</body>
</html>
