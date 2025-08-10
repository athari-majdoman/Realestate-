<?php
// DB Config
$dbConfigs = [
     [
        "host" => "localhost",
        "username" => "u650051974_Realestatejob2",
        "dbname" =>   "u650051974_Realestatejob2",
        "password" => "Realestatejob_2025",
    ],
];

// Insert function
function insertApplication($conn, $data) {
    $stmt = $conn->prepare("INSERT INTO job_applications
        (position, full_name, phone, email, country, city, nationality, experience_years, expected_salary, experience, degree, other_degree, major, certificates, skills, arabic_level, english_level, other_languages, other_language_level, why_fit, reason_leaving, ref1_name, ref1_position, ref1_phone, ref1_email, ref2_name, ref2_position, ref2_phone, ref2_email, cv_link, cv_file)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // 31 placeholders = 31 parameters →  s = string, i = int
    $stmt->bind_param("sssssssisssssssssssssssssssssss",
        $data['position'],
        $data['full_name'],
        $data['phone'],
        $data['email'],
        $data['country'],
        $data['city'],
        $data['nationality'],
        $data['experience_years'],
        $data['expected_salary'],
        $data['experience'],
        $data['degree'],
        $data['other_degree'],
        $data['major'],
        $data['certificates'],
        $data['skills'],
        $data['arabic_level'],
        $data['english_level'],
        $data['other_languages'],
        $data['other_language_level'],
        $data['why_fit'],
        $data['reason_leaving'],
        $data['ref1_name'],
        $data['ref1_position'],
        $data['ref1_phone'],
        $data['ref1_email'],
        $data['ref2_name'],
        $data['ref2_position'],
        $data['ref2_phone'],
        $data['ref2_email'],
        $data['cv_link'],
        $data['cv_file']
    );

    return $stmt->execute();
}

// On form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        'position' => $_POST['position'] ?? '',
        'full_name' => $_POST['full_name'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'country' => $_POST['country'] ?? '',
        'city' => $_POST['city'] ?? '',
        'nationality' => $_POST['nationality'] ?? '',
        'experience_years' => $_POST['experience_years'] ?? 0,
        'expected_salary' => $_POST['expected_salary'] ?? '',
        'experience' => $_POST['experience'] ?? '',
        'degree' => $_POST['degree'] ?? '',
        'other_degree' => $_POST['other_degree'] ?? '',
        'major' => $_POST['major'] ?? '',
        'certificates' => $_POST['certificates'] ?? '',
        'skills' => $_POST['skills'] ?? '',
        'arabic_level' => $_POST['arabic_level'] ?? '',
        'english_level' => $_POST['english_level'] ?? '',
        'other_languages' => $_POST['other_language_name'] ?? '',
        'other_language_level' => $_POST['other_language_level'] ?? '',
        'why_fit' => $_POST['why_fit'] ?? '',
        'reason_leaving' => $_POST['reason_leaving'] ?? '',
        'ref1_name' => $_POST['ref1_name'] ?? '',
        'ref1_position' => $_POST['ref1_position'] ?? '',
        'ref1_phone' => $_POST['ref1_phone'] ?? '',
        'ref1_email' => $_POST['ref1_email'] ?? '',
        'ref2_name' => $_POST['ref2_name'] ?? '',
        'ref2_position' => $_POST['ref2_position'] ?? '',
        'ref2_phone' => $_POST['ref2_phone'] ?? '',
        'ref2_email' => $_POST['ref2_email'] ?? '',
        'cv_link' => $_POST['cv_link'] ?? '',
        'cv_file' => null,
    ];

    // Upload CV file
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $upload_dir = __DIR__ . "/uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $tmp_name = $_FILES['cv_file']['tmp_name'];
        $basename = basename($_FILES['cv_file']['name']);
        $safe_name = time() . "_" . preg_replace("/[^A-Za-z0-9\.\-_]/", '', $basename);
        $target = $upload_dir . $safe_name;

        if (move_uploaded_file($tmp_name, $target)) {
            $data['cv_file'] = $safe_name;
        }
    }

    // Insert into all databases
    $allSuccess = true;
    foreach ($dbConfigs as $db) {
        $conn = new mysqli($db['host'], $db['username'], $db['password'], $db['dbname']);
        if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

        $success = insertApplication($conn, $data);
        if (!$success) {
            $allSuccess = false;
            error_log("Insert failed on DB: " . $conn->error);
        }
        $conn->close();
    }

    if ($allSuccess) {
        header("Location: success.html");
        exit();
    } else {
        echo "حدث خطأ أثناء حفظ البيانات.";
    }
}
?>
