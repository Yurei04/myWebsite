<?php
$name       = "James Yuri R. Avila";
$title      = "Aspiring Full Stack Developer";
$dob        = "December 04, 2024";
$email      = "jamesavila540@gmail.com";
$address    = "Poliwes, Baguio City";

$education = [
    ["degree" => "Bachelor of Science in Information Technology ", "school" => "University of the Cordilleras", "year" => "2024–2026"],
];

$hobbies = [ "Playing Games", "Watching Anime", "Coding", "Joining Hackathons" ];

$skills = ["HTML", "CSS", "Node", "AI/ML", "Prompt Engineering", "JavaScript", "Problem Solving", "Etc"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $name; ?> - Biodata</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">

    <?php
    // Header
    echo "<header>";
    echo "  <h1>$name</h1>";
    echo "  <p>$title</p>";
    echo "</header>";
    ?>

    <?php
    // Personal Info
    echo "<section class='biodata'>";
    echo "  <h2>Personal Information</h2>";
    echo "  <ul>";
    echo "    <li><strong>Name:</strong> $name</li>";
    echo "    <li><strong>Date of Birth:</strong> $dob</li>";
    echo "    <li><strong>Email:</strong> $email</li>";
    echo "    <li><strong>Address:</strong> $address</li>";
    echo "  </ul>";
    echo "</section>";
    ?>

    <?php
    // Education
    echo "<section class='education'>";
    echo "  <h2>Education</h2>";
    echo "  <ul>";
    foreach ($education as $edu) {
        echo "<li><strong>{$edu['degree']}</strong> – {$edu['school']} ({$edu['year']})</li>";
    }
    echo "  </ul>";
    echo "</section>";
    ?>

    <?php
    // Skills
    echo "<section class='skills'>";
    echo "  <h2>Skills</h2>";
    echo "  <ul>";
    foreach ($skills as $skill) {
        echo "<li>$skill</li>";
    }
    echo "  </ul>";
    echo "</section>";
    ?>

    <?php
    // Skills
    echo "<section class='hobbies'>";
    echo "  <h2>Hobbies</h2>";
    echo "  <ul>";
    foreach ($hobbies as $hobby) {
        echo "<li>$hobby</li>";
    }
    echo "  </ul>";
    echo "</section>";
    ?>

  </div>
</body>
</html>
