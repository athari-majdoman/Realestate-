<?php
// Database credentials for all 3 DBs
$dbConfigs = [
    [
        "host" => "localhost",
        "username" => "u650051974_Jopapplicant25",
        "password" => "Jopapplicant25",
        "dbname" => "u650051974_Jopapplicant25",
    ],
    [
        "host" => "localhost",
        "username" => "u650051974_Jopapplicant26",
        "password" => "Jopapplicant26",
        "dbname" => "u650051974_Jopapplicant26",
    ],
    [
        "host" => "localhost",
        "username" => "u650051974_Jopapplicant27",
        "password" => "Jopapplicant27",
        "dbname" => "u650051974_Jopapplicant27",
    ],
];

// Function to insert data into one DB connection
function insertApplication($conn, $data) {
    $stmt = $conn->prepare("INSERT INTO job_applications
        (position, full_name, phone, email, city, nationality, experience_years, expected_salary, experience, degree, major, certificates, skills, arabic_level, english_level, other_languages, why_fit, cv_link, cv_file)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssssssissssssssssss",
        $data['position'],
        $data['full_name'],
        $data['phone'],
        $data['email'],
        $data['city'],
        $data['nationality'],
        $data['experience_years'],
        $data['expected_salary'],
        $data['experience'],
        $data['degree'],
        $data['major'],
        $data['certificates'],
        $data['skills'],
        $data['arabic_level'],
        $data['english_level'],
        $data['other_languages'],
        $data['why_fit'],
        $data['cv_link'],
        $data['cv_file']
    );

    return $stmt->execute();
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $data = [
        'position' => htmlspecialchars($_POST['position']),
        'full_name' => htmlspecialchars($_POST['full_name']),
        'phone' => htmlspecialchars($_POST['phone']),
        'email' => htmlspecialchars($_POST['email']),
        'city' => htmlspecialchars($_POST['city']),
        'nationality' => htmlspecialchars($_POST['nationality']),
        'experience_years' => isset($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0,
        'expected_salary' => htmlspecialchars($_POST['expected_salary']),
        'experience' => htmlspecialchars($_POST['experience']),
        'degree' => htmlspecialchars($_POST['degree']),
        'major' => htmlspecialchars($_POST['major']),
        'certificates' => htmlspecialchars($_POST['certificates']),
        'skills' => htmlspecialchars($_POST['skills']),
        'arabic_level' => htmlspecialchars($_POST['arabic_level']),
        'english_level' => htmlspecialchars($_POST['english_level']),
        'other_languages' => htmlspecialchars($_POST['other_languages']),
        'why_fit' => htmlspecialchars($_POST['why_fit']),
        'cv_link' => htmlspecialchars($_POST['cv_link']),
        'cv_file' => null,
    ];

    // Handle file upload (once)
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $upload_dir = __DIR__ . "/uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $tmp_name = $_FILES['cv_file']['tmp_name'];
        $basename = basename($_FILES['cv_file']['name']);
        $safe_name = time() . "_" . preg_replace("/[^A-Za-z0-9\.\-_]/", '', $basename);
        $target = $upload_dir . $safe_name;
        if (move_uploaded_file($tmp_name, $target)) {
            $data['cv_file'] = $safe_name;
        }
    }

    $allSuccess = true;
    // Connect to each DB and insert
    foreach ($dbConfigs as $db) {
        $conn = new mysqli($db['host'], $db['username'], $db['password'], $db['dbname']);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $success = insertApplication($conn, $data);
        if (!$success) {
            $allSuccess = false;
            error_log("Insert failed on DB " . $db['dbname'] . ": " . $conn->error);
        }
        $conn->close();
    }

    if ($allSuccess) {
        header("Location: success.html");
        exit();
    } else {
        echo "حدث خطأ أثناء حفظ البيانات في إحدى قواعد البيانات.";
    }
}
?>
