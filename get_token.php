<?php
//    ВРЕМЕННО ОТКЛЮЧЕНО (MOODLE)
// ================================
// require_once(__DIR__ . '/../../config.php');
// require_login(); // если страница только для авторизованных
//
// $PAGE->set_url('/local/videoserver_php/get_token.php');
// $PAGE->set_context(context_system::instance());
// $PAGE->set_title(get_string('pluginname', 'local_videoserver_php'));
// $PAGE->set_heading(get_string('pluginname', 'local_videoserver_php'));




$video_id = $_GET['video_id'];
// $video_id = required_param('video_id', PARAM_INT);

$username = $_GET['username'];
// $username = raequired_param('username', PARAM_INT);

$ch = curl_init("http://127.0.0.1:8000/api/stream-token/");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => http_build_query([
        "video_id" => $video_id,
        "user" => $username
    ])
]);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
