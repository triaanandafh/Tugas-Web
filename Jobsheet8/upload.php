<?php

if(isset($_POST["submit"])){
    $targetdir = "uploads/";
    $targetfile = $targetdir . basename($_FILES["myfile"]["name"]);
    $fileType = strtolower(pathinfo($targetfile, PATHINFO_EXTENSION));

    $allowedExtensions = array("txt", "pdf", "doc", "docx");
    $maxsize = 3*1024*1024;

    if (in_array($fileType, $allowedExtensions) && $_FILES["myfile"]["size"] <= $maxsize){
        if(move_uploaded_file($_FILES["myfile"]["tmp_name"], $targetfile)){
            echo "File berhasil diunggah.";

            // $newWidth = 200;
            // list($originalWidth, $originalHeight) = getimagesize($targetfile);
            // $newHeight = round($originalHeight *  ($newWidth/ $originalWidth));
            // if ($fileType == 'jpeg' || $fileType == 'jpg') {
            //     $sourceImage = imagecreatefromjpeg($targetfile);
            // } elseif ($fileType == 'png') {
            //     $sourceImage = imagecreatefrompng($targetfile);
            // } elseif ($fileType == 'gif') {
            //     $sourceImage = imagecreatefromgif($targetfile);
            // } 

            // $thumbImage = imagecreatetruecolor($newWidth, $newHeight);
            // imagecopyresampled($thumbImage, $sourceImage, 
            //                    0, 0, 0, 0, 
            //                    $newWidth, $newHeight, 
            //                    $originalWidth, $originalHeight);
            // $filename = basename($_FILES["myfile"]["name"]);
            // $pathInfo = pathinfo($filename);
            // $thumbnailFile = $targetdir . "thumb_" . $pathInfo['filename'] . "." . $pathInfo['extension'];

            // if ($fileType == 'jpeg' || $fileType == 'jpg') {
            //     imagejpeg($thumbImage, $thumbnailFile, 90); 
            // } elseif ($fileType == 'png') {
            //     imagepng($thumbImage, $thumbnailFile);
            // } elseif ($fileType == 'gif') {
            //     imagegif($thumbImage, $thumbnailFile);
            // }

            // imagedestroy($sourceImage);
            // imagedestroy($thumbImage);

            // echo "<p>Thumbnail berhasil dibuat:</p>";
            // echo "<img src='{$thumbnailFile}' alt='Thumbnail' style='border: 1px solid #ccc;'>";
        } else {
            echo "Gagal mengunggah file.";
        }
    } else {
        echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan.";
    }

}
?>