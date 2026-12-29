<?php
function upload_foto($File) {
    $uploadOk = 1;
    $hasil = array();
    $message = '';

    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];

    $FileExt = explode('.', $FileName);
    $FileExt = strtolower(end($FileExt));

    $Allowed = array('jpg', 'png', 'gif', 'jpeg', 'webp');

    if ($FileSize > 500000) {
        $message .= "Sorry, your file is too large, max 500KB. ";
        $uploadOk = 0;
    }

    if (!in_array($FileExt, $Allowed)) {
        $message .= "Sorry, only JPG, JPEG, PNG, WEBP & GIF files are allowed. ";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $message .= "Sorry, your file was not uploaded. ";
        $hasil['status'] = false;
    } else {
        if (!is_dir("img")) {
            mkdir("img", 0777, true);
        }
        $NewName = date("YmdHis") . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $message .= $NewName;
            $hasil['status'] = true;
        } else {
            $message .= "Sorry, there was an error uploading your file. ";
            $hasil['status'] = false;
        }
    }

    $hasil['message'] = $message;
    return $hasil;
}
?>