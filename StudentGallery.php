
<?php
include "connection.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST["student_name"];
    $student_age = $_POST["student_age"];

    if (!empty($student_name) && !empty($student_age) && isset($_FILES["student_image"])) {

        $image = $_FILES["student_image"];

        $allowedTypes = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $fileType = $fileInfo->file($image["tmp_name"]);

        if (
            $image["error"] == 0 &&
            $image["size"] <= 2 * 1024 * 1024 &&
            isset($allowedTypes[$fileType])
        ) {

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $extension = $allowedTypes[$fileType];
            $imageName = uniqid("student_") . "." . $extension;
            $imagePath = "uploads/" . $imageName;

            if (move_uploaded_file($image["tmp_name"], $imagePath)) {

                $stmt = $conn->prepare(
                    "INSERT INTO students (student_name, student_age, student_image)
                     VALUES (?, ?, ?)"
                );

                $stmt->bind_param("sis", $student_name, $student_age, $imagePath);

                if ($stmt->execute()) {
                    header("Location: StudentGallery.php");
                    exit;
                }
            }

        } else {
            $message = "الصورة غير صالحة أو حجمها أكبر من 2MB";
        }
    }
}

$sql = "SELECT * FROM students ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>Student Gallery</title>

    <style>
        body {
            background: #f2f4f8;
            font-family: Arial;
            margin: 30px;
        }

        h2 {
            text-align: center;
            color: #34495e;
        }

        form {
            background: white;
            padding: 20px;
            width: 320px;
            margin: 20px auto;
            border-radius: 10px;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #34495e;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 85%;
            margin: auto;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #34495e;
            color: white;
        }

        img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>

    <h2>Student Management System</h2>

    <form method="POST" enctype="multipart/form-data">

        <h3>إضافة طالب جديد</h3>

        <input type="text" name="student_name"
               placeholder="اسم الطالب" required>

        <input type="number" name="student_age"
               placeholder="عمر الطالب" min="1" max="120" required>

        <input type="file" name="student_image"
               accept="image/jpeg,image/png,image/webp" required>

        <button type="submit">إضافة الطالب</button>

        <p><?php echo htmlspecialchars($message); ?></p>

    </form>

    <h2>قائمة الطلاب</h2>

    <table>
        <tr>
            <th>رقم الطالب</th>
            <th>الصورة</th>
            <th>اسم الطالب</th>
            <th>العمر</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $row["id"]; ?></td>

            <td>
                <img src="<?php echo htmlspecialchars($row["student_image"]); ?>">
            </td>

            <td><?php echo htmlspecialchars($row["student_name"]); ?></td>

            <td><?php echo $row["student_age"]; ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
