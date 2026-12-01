
<?php
// Catherine Roby
// November 21, 2026

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clinicalguide";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$test = $_GET['test'] ?? '';

$stmt = $conn->prepare(
    "SELECT * FROM test_details WHERE test_name = ?"
);

$stmt->bind_param("s", $test);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
    <head>    
<!-- Author: Catherine Roby -->
<!-- Course: Intro to Web Systems ITEC 362-->
<!-- Assignment: Static Website for GitHub Pages-->
<!-- Date: November 30 2026-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Clinical Decision Guide for selecting symptoms and diagnostic test pathways.">
    <meta name="keywords" content="clinical decision guide, diagnostic testing, symptoms, healthcare">
    <meta name="author" content="Catherine Roby">
        <title>Clinical Decision Guide- Test Details</title>

        <link rel="stylesheet" href="styles.css">    
    </head>

    <body>
        <header>
            <div class="logo">
                <img src="images/Logo2.png" alt="Site Logo">
            </div>
            <h1>Clinical Decision Guide</h1>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="symptoms.html">Symptoms</a></li>
                <li><a href="tests.html">Test Selector</a></li>                
                <li><a href="feedback.html">Provider Feedback</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="details-heading">Test Details</h2>
            
            <p class="details-subtitle">Review the details for the selected diagnostic test.</p>

                <div class="details-layout">
                
                    <h3 id="test-name"><?php echo $row['test_name']; ?></h3>
                    <hr class="details-divider">

                    <section class="detail-section light">
                        <h4>Purpose:</h4>
                        <p><?php echo $row['purpose'];?></p>
                    </section>

                    <section class="detail-section gray">
                        <h4>Indications:</h4>
                        <p><?php echo $row['indications'];?></p>
                    </section>

                    <section class="detail-section light">
                        <h4>Procedure Time:</h4>
                        <p><?php echo $row['procedure_time'];?></p>
                    </section>

                    <section class="detail-section gray">
                        <h4>Contraindications:</h4>
                        <p><?php echo $row['contraindications'];?></p>
                    </section>

                    <section class="detail-section light">
                        <h4>Risks:</h4>
                        <p><?php echo $row['risks'];?></p>
                    </section>

                    <section class="detail-section gray">
                        <h4>Preparation:</h4>
                        <p><?php echo $row['preparation'];?></p>
                    </section>
                </div>
        </main>


    <footer>
        <p class="footer-text">
          &copy; 2026 Clinical Test Decision Guide - Supporting evidence-based diagnostic workflows  
        </p>
    </footer>

    </body>
</html>
