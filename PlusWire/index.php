<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>PulseWire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navigation Bar -->

<nav class="navbar navbar-light py-3">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            PulseWire
        </a>

        <div>

            <a href="index.php" class="text-dark text-decoration-none me-3">
                Home
            </a>

            <?php if (isset($_SESSION["admin_name"])) { ?>

                <a href="admin.php" class="text-dark text-decoration-none me-3">
                    Admin Dashboard
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } elseif (isset($_SESSION["user_name"])) { ?>

                <a href="admin_login.php" class="text-dark text-decoration-none me-3">
                    Admin Login
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.php" class="text-dark text-decoration-none me-3">
                    Login
                </a>

                <a href="signup.php" class="text-dark text-decoration-none me-3">
                    Sign Up
                </a>

                <a href="admin_login.php" class="text-dark text-decoration-none">
                    Admin Login
                </a>

            <?php } ?>

        </div>

    </div>

</nav>

<!-- Main Content -->

<div class="container mt-5">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["user_name"])
             . "</p>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["admin_name"])
             . "</p>";
    }
    ?>

    <h1 class="text-center fw-bold">
        Trending Now
    </h1>

    <p class="text-center text-secondary">
        Simple updates on fitness, movement, and everyday wellness.
    </p>

    <div class="row justify-content-center mt-4">

        <!-- Morning Run News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/morning_jog.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover;"
                     alt="Morning Jog in the Park">

                <div class="card-body">

                    <h5 class="card-title">
                        Morning Runs Build Steady Daily Energy
                    </h5>

                    <p class="card-text">
                        Starting the day with twenty minutes of outdoor
                        movement helps clear your mind, boost circulation,
                        and build a simple fitness habit that is easy to keep.
                    </p>

                </div>

            </div>

        </div>

        <!-- Yoga & Hydration News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/yoga_wellness.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover; object-position: 50% 75%;"
                     alt="Yoga Mat and Water Bottle">

                <div class="card-body">

                    <h5 class="card-title">
                        Simple Stretching and Hydration Aid Recovery
                    </h5>

                    <p class="card-text">
                        Short home stretching sessions paired with steady
                        water intake ease muscle stiffness after long workdays
                        and leave you feeling calmer and better rested.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->

<footer class="bg-light text-center py-3 mt-4">

    <p class="mb-0">
        PulseWire
    </p>

</footer>

</body>

</html>