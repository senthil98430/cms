<?php
include('../config/db.php');
include('../includes/header.php');

if (!isset($_GET['id'])) die("Invalid");

$id = intval($_GET['id']);
$data = $conn->query("SELECT * FROM lab_360 WHERE id=$id")->fetch_assoc();

if (!$data) die("Not found");
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $data['lab_name'] ?></title>

<link rel="stylesheet" href="https://cdn.pannellum.org/2.5/pannellum.css"/>
<script src="https://cdn.pannellum.org/2.5/pannellum.js"></script>

<style>
html, body {
    margin: 0;
    height: 100%;
    overflow: hidden;
}

/* Fullscreen viewer */
#panorama {
    width: 100%;
    height: 100vh;
}

/* Gyro button */
#gyroBtn {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 9999;
    background: rgba(0,0,0,0.7);
    color: #fff;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
}
</style>
</head>

<body>

<button id="gyroBtn">📱 Enable Motion</button>

<div id="panorama"></div>

<script>
const viewer = pannellum.viewer('panorama', {
    type: "equirectangular",
    panorama: "../<?= $data['image_path'] ?>",
    autoLoad: true,
    showFullscreenCtrl: true,
    compass: true
});

const btn = document.getElementById("gyroBtn");

btn.addEventListener("click", async function () {

    try {

        // ✅ Check support first
        if (!window.DeviceOrientationEvent) {
            alert("Gyroscope not supported on this device");
            return;
        }

        // ✅ iOS Safari permission
        if (typeof DeviceOrientationEvent.requestPermission === "function") {

            const permission = await DeviceOrientationEvent.requestPermission();

            if (permission !== "granted") {
                alert("Permission denied. Enable in settings.");
                return;
            }
        }

        // ✅ IMPORTANT: Delay before enabling
        setTimeout(() => {
            viewer.startOrientation();
            btn.innerText = "✅ Motion Enabled";
        }, 500);

    } catch (err) {
        console.error(err);
        alert("Error enabling motion");
    }
});
</script>

</body>
</html>