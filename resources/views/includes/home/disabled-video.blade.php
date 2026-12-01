<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup Example</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    /* Popup container */
    .popup {
        position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 3px 0px 8px -3px;
    padding: 19px;
    width: 350px;
    display: none;
    z-index: 10;
    max-height: 80vh;
    overflow: auto;
    }

    /* Popup content */
    .popup-content {
        position: relative;
    }

    /* Close button */
    .close-btn {
    font-size: 23px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    bottom: 98%;
    color: #c30000;
    }

    .close-btn:hover,
    .close-btn:focus {
        color: black;
        transition: 0.3s;
        text-decoration: none;
    }
    .video-custom-height {
        height: 231px;
        width: 100%;
        object-fit: cover;
    }



</style>
<body>
<div class="popup" id="popup">
    <div class="popup-content">
        <span class="close-btn" id="close-btn">&times;</span>
        <video controls autoplay muted class="video-custom-height">
            <source src="{{asset('storage/uploads/mediacenter/2024/disabled.mp4')}}" type="video/mp4">
            <source src="{{asset('storage/uploads/mediacenter/2024/disabled.webm')}}" type="video/webm">
            Your browser does not support the video tag.
        </video>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>

<script>
    window.onload = function() {
        document.getElementById('popup').style.display = 'block';
    };

    document.getElementById('close-btn').onclick = function() {
        document.getElementById('popup').style.display = 'none';
    };


</script>
