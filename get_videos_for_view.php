<?php

/* ===============================
   ВРЕМЕННО ОТКЛЮЧЕНО (MOODLE)
================================
require_once(__DIR__ . '/../../config.php');

global $DB;

// require_login(); // если страница только для авторизованных
//
// $PAGE->set_url('/local/videoserver_php/get_videos_for_view.php');
// $PAGE->set_context(context_system::instance());
// $PAGE->set_title(get_string('pluginname', 'local_videoserver_php'));
// $PAGE->set_heading(get_string('pluginname', 'local_videoserver_php'));
// $userid=required_param('userid', PARAM_INT);
$user = $DB->get_record('user', ['id' => $userid], 'id, username', MUST_EXIST);

$teacher_name = $user->username;
$is_teacher = false;

if (isloggedin() && !isguestuser()) {
    $context = context_system::instance();
    $is_teacher = has_capability('moodle/course:update', $context);
}

================================ */

$teacher_name = "mugallym3";
$is_teacher = true;

$url = "http://127.0.0.1:8000/api/get_video/";

$post = http_build_query([
    "teacher_name" => $teacher_name
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => $post,
    CURLOPT_TIMEOUT => 10,
]);

$response = curl_exec($ch);
curl_close($ch);

$videoData = $response ? json_decode($response, true) : ["lessons_dict" => []];
?>
<!DOCTYPE html>
<html lang="tk">
<head>
<meta charset="UTF-8">
<title>Wideo şekiller</title>

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #f5f7fa, #e4e9f0);
}

.video-portal-container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 0 15px;
}

.lesson-section {
    background: #fff;
    border-radius: 10px;
    margin-bottom: 18px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.lesson-header {
    padding: 16px 22px;
    background: #f1f4f8;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.lesson-header.active .lesson-arrow {
    transform: rotate(180deg);
}

.lesson-arrow {
    transition: .3s;
}

.videos-content {
    max-height: 0;
    overflow: hidden;
    transition: .3s;
    opacity: 0;
}

.videos-content.active {
    max-height: 3000px;
    opacity: 1;
}

.lesson-type {
    padding: 14px 24px;
    border-top: 1px dashed #ddd;
}

.lesson-type-title {
    font-weight: 600;
    margin-bottom: 10px;
}

.video-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 0;
}

.video-link {
    color: #1a73e8;
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 6px;
}

.video-link:hover {
    background: rgba(26,115,232,.1);
}

.delete-checkbox {
    display: none;
}

.top-buttons {
    max-width: 1000px;
    margin: 20px auto;
    padding: 0 15px;
    display: flex;
    gap: 10px;
}

.btn {
    padding: 12px 18px;
    border-radius: 10px;
    font-weight: 600;
    color: #fff;
    text-decoration: none;
    cursor: pointer;
    border: none;
}

.btn-add { background: #1e90ff; }
.btn-del { background: #f59e0b; }
.btn-confirm { background: #dc2626; display: none; }
</style>
</head>

<body>

<?php if ($is_teacher): ?>
<div class="top-buttons">
    <a href="add_video.php?teacher_name=<?= urlencode($teacher_name) ?>" class="btn btn-add">
        ➕ Wideo goşmak
    </a>

    <button class="btn btn-del" onclick="toggleDeleteMode()">🗑 Wideo pozmak</button>
    <button class="btn btn-confirm" id="confirmDeleteBtn" onclick="sendDelete()">❌ Öçürmek</button>
</div>
<?php endif; ?>

<div class="video-portal-container">
    <div id="lessonsContainer"></div>
</div>

<script>
const DATA = <?= json_encode($videoData, JSON_UNESCAPED_UNICODE) ?>;
let deleteMode = false;

function renderLessons(lessons) {
    const container = document.getElementById('lessonsContainer');
    container.innerHTML = '';

    for (const [lesson, types] of Object.entries(lessons)) {
        let typesHtml = '';

        for (const [type, videos] of Object.entries(types)) {
            typesHtml += `
                <div class="lesson-type">
                    <div class="lesson-type-title">${type}</div>
                    ${videos.map(v => `
                        <div class="video-item">
                            <?php if ($is_teacher): ?>
                            <input type="checkbox" class="delete-checkbox" value="${v.id}">
                            <?php endif; ?>
                            <a href="javascript:void(0)"
                                class="video-link"
                                onclick="openStream(${v.id})">
                                ▶ ${v.video_name}
                            </a>

                        </div>
                    `).join('')}
                </div>
            `;
        }

        const section = document.createElement('div');
        section.className = 'lesson-section';
        section.innerHTML = `
            <div class="lesson-header" onclick="toggleLesson(this)">
                <span>${lesson}</span>
                <span class="lesson-arrow">▼</span>
            </div>
            <div class="videos-content">${typesHtml}</div>
        `;

        container.appendChild(section);
    }
}

function toggleLesson(header) {
    header.classList.toggle('active');
    header.nextElementSibling.classList.toggle('active');
}

function toggleDeleteMode() {
    deleteMode = !deleteMode;
    document.querySelectorAll('.delete-checkbox').forEach(cb => {
        cb.style.display = deleteMode ? 'inline-block' : 'none';
        cb.checked = false;
    });
    document.getElementById('confirmDeleteBtn').style.display =
        deleteMode ? 'inline-block' : 'none';
}

function sendDelete() {
    const ids = [...document.querySelectorAll('.delete-checkbox:checked')]
        .map(cb => cb.value);

    if (!ids.length) {
        alert('Wideo saýla');
        return;
    }

    fetch('http://127.0.0.1:8000/api/delete_video/', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ video_ids: ids })
    })
    .then(r => r.json())
    .then(d => d.success ? location.reload() : alert('Ошибка'));
}

renderLessons(DATA.lessons_dict);
function openStream(videoId) {
    fetch(`get_token.php?video_id=${videoId}&username=<?= urlencode($teacher_name) ?>`)
        .then(r => r.json())
        .then(d => {
            if (!d.token) {
                alert("Token error");
                return;
            }

            const url = `http://127.0.0.1:8000/stream/${videoId}/?token=${d.token}`;
            window.open(url, "_blank"); // 🚀 НОВАЯ ВКЛАДКА
        });
}
</script>

</body>
</html>