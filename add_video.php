<?php
<?php
// require_once(__DIR__ . '/../../config.php');
//
// require_login(); // если страница только для авторизованных
//
// $PAGE->set_url('/local/videoserver_php/add_video.php');
// $PAGE->set_context(context_system::instance());
// $PAGE->set_title(get_string('pluginname', 'local_videoserver_php'));
// $PAGE->set_heading(get_string('pluginname', 'local_videoserver_php'));



$response_success = null;
$response_error   = null;

$lessons = [];
$categories = [];

$meta_url = "http://127.0.0.1:8000/api/get_lessons_categories/";
$ch = curl_init($meta_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $json = json_decode($response, true);
    $lessons = $json["lessons"] ?? [];
    $categories = $json["categories"] ?? [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$current_user = $_GET['teacher_name'] ?? null;
// $current_user=required_param('teacher_name', PARAM_INT)
if (!$current_user) {
    print_error('Mugallym tapylmady!');
}

    $upload_dir = "/home/grandmc/Видео/uploads/";

    if (!isset($_FILES['video']) || $_FILES['video']['error'] !== 0) {
        $response_error = "Wideo şekil alynmady!";
    } else {

        $video_tmp  = $_FILES['video']['tmp_name'];
        $video_name = time() . "_" . basename($_FILES['video']['name']);

        // 🔹 URL с IP и портом (как ты хотел)
        $video_url = "http://127.0.0.1:8000/uploads/" . $video_name;

        $django_url = "http://127.0.0.1:8000/api/add_video/";

        $postfields = [
            "teacher_name"         => $current_user,
            "video_name"           => $_POST["video_name"] ?? "",
            "lesson_name"          => $_POST["lesson_name"] ?? "",
            "lesson_category_name" => $_POST["lesson_category_name"] ?? "",
            "file_path"            => $video_url
        ];

        $ch = curl_init($django_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);

        $result = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($result, true);

        if (!empty($json["success"])) {
            $video_path = $upload_dir . $video_name;

            if (move_uploaded_file($video_tmp, $video_path)) {
                $response_success = true;
            } else {
                $response_error = "Ýalňyşlyk wideo şekili ýatda saklap bolmady!";
            }
        } else {
            $response_success = false;
        }
    }
}
// echo $OUTPUT->header();
?>


<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Wideo şekil goşmak</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
    display: flex;
    justify-content: center;
    padding: 40px;
}

.form-box {
    width: 420px;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,.08);
    animation: fade .5s ease;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1e90ff;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

input:focus {
    border-color: #1e90ff;
    outline: none;
    box-shadow: 0 0 0 2px rgba(30,144,255,.15);
}

button {
    width: 100%;
    padding: 12px;
    background: #1e90ff;
    border: none;
    border-radius: 10px;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1873cc;
}

.success {
    background: #e6fffa;
    color: #065f46;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

@keyframes fade {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
.video-btn {
    display: block;
    margin-top: 15px;
    padding: 12px;
    text-align: center;
    background: #1e90ff;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.video-btn:hover {
    background: #1873cc;
}
.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}
select {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    background: #fff;
}

select:focus {
    border-color: #1e90ff;
    outline: none;
    box-shadow: 0 0 0 2px rgba(30,144,255,.15);
}


</style>
</head>

<body>

<div class="form-box">
    <h2>Wideo şekil goşmak</h2>

    <?php if ($response_success === true): ?>
        <div class="success">✅ Wideo şekil goşuldy!</div>
    <?php elseif ($response_success === false): ?>
        <div class="error">❌ Wideo şekil goşulmady, täzeden synanyşyň!</div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input name="video_name" placeholder="Wideo şekiliň ady" required>
<select name="lesson_name" required>
    <option value="">— Sapagy saýlaň —</option>
    <?php foreach ($lessons as $lesson): ?>
        <option value="<?= htmlspecialchars($lesson) ?>">
            <?= htmlspecialchars($lesson) ?>
        </option>
    <?php endforeach; ?>
</select>

<select name="lesson_category_name" required>
    <option value="">— Sapagyň görnüşini saýlaň —</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>">
            <?= htmlspecialchars($cat) ?>
        </option>
    <?php endforeach; ?>
</select>

        <input type="file" name="video" accept="video/*" required >

        <button type="submit">Wideo şekili ýüklemek</button>
    </form>

    <!-- 🔹 КНОПКА ВСЕГДА -->
    <!-- ССЫЛКУ ТЫ ДОБАВИШЬ САМ -->
    <a href="get_videos_for_view.php" class="video-btn">Wideo şekilleriň sanawyna geçmek-></a>
</div>

</body>
// </html>
// <?php
// echo $OUTPUT->footer();