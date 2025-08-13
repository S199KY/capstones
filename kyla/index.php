<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gonzaga Riverview</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('bc.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        /* Dark overlay for better readability */
        .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            min-height: 100vh;
        }
        /* White box for about section */
        .about-box {
            background-color: rgba(255, 255, 255, 0.85);
            color: black;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="overlay">
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <section class="text-center p-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Welcome to Gonzaga Riverview</h1>
            <p class="lead mt-3">
                Experience the perfect venue for your special occasions. Whether it's a wedding, birthday,
                corporate event, or any celebration, Gonzaga Riverview offers stunning views and exceptional service.
            </p>
            <a href="book_now.php" class="btn btn-success btn-lg mt-4">Book Your Event Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="container my-5">
        <div class="row align-items-center about-box">
            <div class="col-md-6">
                <img src="venue.jpg" alt="Venue" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6 mt-4 mt-md-0">
                <h2 class="fw-bold">Why Choose Us?</h2>
                <p>
                    At Gonzaga Riverview, we provide a beautiful riverside venue that is perfect for your most memorable events.
                    Our dedicated team ensures every detail is taken care of, making your celebration stress-free and unforgettable.
                </p>
                <ul>
                    <li>✅ Stunning riverside view</li>
                    <li>✅ Spacious and elegant venue</li>
                    <li>✅ Friendly and professional staff</li>
                    <li>✅ Customizable packages</li>
                </ul>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
