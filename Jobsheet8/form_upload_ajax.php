<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah File Dokumen</title>
</head>
<body>
    <div class="upload-form-container">
        <h2>Unggah File Dokumen</h2>
        <form action="upload.php" id="upload-form" method="post" enctype="multipart/form-data">
            <div class="file-input-container">
                <input type="file" name="file" id="file" class="file-input">
                <label for="file" class="submit" class="file-label">Pilih file</label>
            </div>
            <button type="submit" name="submit" class="upload-button" disabled>Unggah</button>
        </form>
        <div class="upload-status" id="status"></div>
    </div>

    <script src="jquery-ui-1.14.1.custom/jquery-ui.min.js"></script>
    <script src="upload.js"></script>
</body>
</html>