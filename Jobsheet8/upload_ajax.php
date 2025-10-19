<?php

if(isset($_FILES['file'])) {
    $errors = array();
    $file_name = $_FILES['file']['name'];
    $file_name = $_FILES['file']['size'];
    $file_name = $_FILES['file']['tmp_name'];
    $file_name = $_FILES['file']['type'];
    @$file_ext = array("pdf", "doc", "docx", "txt");
    $extensions = array("pdf", "doc", "docx", "txt");

    if(in_array($file_ext, $extensions) === false) {
        $errors[] = "Ekstensi file yang dilakukan adalah PDF, DOC, DOCX, atau TXT";
    }
    if($file_size > 209715) {
        $errors[] = 'Ukuran file tidak boleh lebih dari 2 MB';
    }

    if(empty($errors) == true) {
        move_uploaded_file($file_tmp, "documents/" . $file_name);
        echo "File berhasil diunggah";
    } else {
        echo implode(" ", $errors);
    }
}


?>