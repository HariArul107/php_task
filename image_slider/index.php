<?php
$folder = 'images/';
$allFiles = scandir($folder);
$images = [];
foreach ($allFiles as $file) {
    if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
        $images[] = $folder . $file;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Slider</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="header">
        <h1>Image Slider</h1>
    </div>
    <div class="slider">
        <div class="slides">
            <img src="<?php echo $images[0]; ?>" class="slide active">
            <img src="<?php echo $images[1]; ?>" class="slide">
            <img src="<?php echo $images[2]; ?>" class="slide">
        </div>


        <span class="prev" onclick="prevSlide()">&#10094;</span>
        <span class="next" onclick="nextSlide()">&#10095;</span>

        <div class="dots">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>
    <div class="controls">
        <label>Auto Slide Time (seconds): </label>
        <input type="number" id="timeInput" value="3" min="1" style="width: 50px;">
        <button type="button" onclick="setAutoSlide()">Set</button>
    </div>


    <script src="script.js"></script>
</body>

</html>