<?php
/************************************************************************/
/* ATutor                                                               */
/************************************************************************/
/* Copyright (c) 2012 to 2017                                           */
/* ATutorSpaces                                                         */
/*                                                                      */
/* This program is free software. You can redistribute it and/or      */
/* modify it under the terms of the GNU General Public License         */
/* as published by the Free Software Foundation.                       */
/************************************************************************/
// $Id$

define('AT_INCLUDE_PATH', '../../../include/');
require (AT_INCLUDE_PATH.'vitals.inc.php');

authenticate(AT_PRIV_GAMEME);

$max_badge_size = 15000;  // maximum file size for badge in bytes
$max_height = 95;
$max_width = 95;
$ds = DIRECTORY_SEPARATOR;

if ($_SESSION['course_id'] == -1) {
    $course_id = "0";
} else {
    $course_id = $_SESSION['course_id'];
}

$base_gameme_dir = AT_CONTENT_DIR.$course_id;
$gameme_course_dir = $base_gameme_dir.'/gameme';
$storeFolder = $gameme_course_dir.'/badges';
$base_store_folder = "content/".$course_id."/gameme/badges";

if (!is_dir($base_gameme_dir)) {
    mkdir($base_gameme_dir);
}
if (!is_dir($gameme_course_dir)) {
    mkdir($gameme_course_dir);
}
if (!is_dir($storeFolder)) {
    mkdir($storeFolder);
}

if (!empty($_FILES)) {
    $badge_id = intval($_POST['badge_id']);
    if ($badge_id <= 0) {
        $msg->addError('GM_INVALID_BADGE');
        return false;
    }

    $allowed_ext = array('jpg', 'jpeg', 'gif', 'png');
    $file_name = basename($_FILES['file']['name']);
    $file_name = preg_replace('/[^a-zA-Z0-9._-]/', '', $file_name);
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $msg->addError('GM_INVALID_IMAGE_TYPE');
        return false;
    }

    // Validate it's an actual image
    $img_info = getimagesize($_FILES['file']['tmp_name']);
    if ($img_info === false) {
        $msg->addError('GM_INVALID_IMAGE');
        return false;
    }

    // Generate safe filename to prevent path traversal and overwrite
    $safe_name = uniqid('badge_') . '.' . $ext;
    $targetPath = $storeFolder . $ds;
    $targetFile = $targetPath . $safe_name;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        $msg->addError('GM_UPLOAD_FAILED');
        return false;
    }
} else {
    return false;
}

list($width, $height) = getimagesize($targetFile);

if ($height > $max_height || $width > $max_width) {
    unset($targetFile);
    $msg->addError('GM_MAX_DIMENSION', $max_height, $max_width);
    return false;
} else {
    if ($_FILES['file']['size'] < $max_badge_size) {
        $sql ="UPDATE %sgm_badges set image_url ='%s' WHERE id = %d AND course_id=%d";
        queryDB($sql, array(TABLE_PREFIX, $base_store_folder.'/'.$safe_name, $badge_id, $course_id));
    } else {
        $msg->addError('GM_MAX_FILESESIZE', ($max_badge_size/1000));
        return false;
    }
}
return true;
?>
