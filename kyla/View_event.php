<?php
include 'db_connect.php';

if (isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']);
    
    // Fetch event details from the events table
    $stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();
    $stmt->close();
    
    // Fetch event images from event_images table
    $stmt_imgs = $conn->prepare("SELECT image FROM event_images WHERE event_id = ?");
    $stmt_imgs->bind_param("i", $event_id);
    $stmt_imgs->execute();
    $result_imgs = $stmt_imgs->get_result();
    
    $images = [];
    while ($row = $result_imgs->fetch_assoc()) {
        if (!empty($row['image'])) {
            $images[] = $row['image'];
        }
    }
    $stmt_imgs->close();
} else {
    // Show all events from events table
    $events = $conn->query("SELECT * FROM events ORDER BY event_id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: url('bc.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #3e2e1e;
        }
        .main-container {
            background: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin: 80px auto 60px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #3e2e1e;
            font-weight: 700;
        }
        .event-description {
            font-size: 1.1rem;
            line-height: 1.5;
            white-space: pre-wrap;
            margin-bottom: 30px;
            text-align: center;
        }
        img[alt="Event Image"],
        .carousel-item img {
            display: block;
            margin: 0 auto 25px auto;
            max-width: 100%;
            max-height: 350px;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .btn-primary {
            display: block;
            margin: 0 auto 10px auto;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 60px;
            background-color: #007bff;
            border: none;
            width: fit-content;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        /* Event List Styles */
        .event-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 900px;
            margin: 0 auto;
        }
        .event-list .col-md-4 {
            max-width: 280px;
        }
        .event-list .card {
            background: rgba(255,255,255,0.9);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .event-list .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        .event-list .card img {
            height: 160px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .card-body {
            color: #3e2e1e;
            padding: 15px 10px;
            text-align: center;
        }
        .card-title {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        .card-text {
            font-size: 0.95rem;
            margin-bottom: 15px;
        }
        .btn-outline-primary {
            padding: 6px 18px;
            border-radius: 25px;
            font-weight: 600;
            color: #007bff;
            border: 1.5px solid #007bff;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background-color: #007bff;
            color: white;
        }
        /* Carousel controls subtle */
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: invert(30%) brightness(120%);
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main-container">
    <?php if (isset($event_id) && $event): ?>
        <h2><?= htmlspecialchars($event['event_name']) ?></h2>

        <?php if (count($images) > 0): ?>
        <!-- Carousel for multiple images -->
        <div id="eventCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner rounded-3 shadow-sm">
                <?php foreach ($images as $index => $img): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <img src="uploads/events/<?= htmlspecialchars($img) ?>" alt="Event Image <?= $index + 1 ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <?php elseif ($event['image']): ?>
            <!-- Show single main image -->
            <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" alt="Event Image" style="max-width:50%; border-radius:4px; margin-bottom: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        <?php else: ?>
            <p class="text-center"><em>No images available for this event.</em></p>
        <?php endif; ?>

        <p class="event-description"><?= nl2br(htmlspecialchars($event['description'])) ?></p>

        <a href="View_event.php" class="btn btn-primary">Back to Events List</a>

    <?php else: ?>

        <h2>All Events</h2>
        <div class="row event-list">
            <?php if ($events->num_rows > 0): ?>
                <?php while ($e = $events->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card" onclick="location.href='View_event.php?event_id=<?= $e['event_id'] ?>'">
                            <?php if ($e['image']): ?>
                                <img src="uploads/events/<?= htmlspecialchars($e['image']) ?>" alt="<?= htmlspecialchars($e['event_name']) ?>" class="card-img-top">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x180?text=No+Image" alt="No Image" class="card-img-top">
                            <?php endif; ?>
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= htmlspecialchars($e['event_name']) ?></h5>
                                <p class="card-text"><?= nl2br(htmlspecialchars(substr($e['description'], 0, 100))) ?>...</p>
                                <a href="View_event.php?event_id=<?= $e['event_id'] ?>" class="btn btn-outline-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No events available.</p>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
