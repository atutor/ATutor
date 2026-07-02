<?php
/************************************************************************/
/* ATutor																*/
/************************************************************************/
/* Copyright (c) 2002-2010                                              */
/* http://atutor.ca                                                     */
/* This program is free software. You can redistribute it and/or        */
/* modify it under the terms of the GNU General Public License          */
/* as published by the Free Software Foundation.                        */
/************************************************************************/
// $Id$

// Be careful at modifying AT_INSTALLER_INCLUDE_PATH constant which is used by 
// get_atutor_installation_path() @ common.inc.php. Must make sure the 
// function doesn't get broken at its modification.
define('AT_INSTALLER_INCLUDE_PATH', 'include/');
define('AT_INCLUDE_PATH', '../include/');

require(AT_INSTALLER_INCLUDE_PATH.'common.inc.php');
require_once(AT_INCLUDE_PATH.'lib/mysql_connect.inc.php');

if (isset($_POST['new_version']) && $_POST['new_version']) {
	$new_version = $_POST['new_version'];
} else if (isset($_POST['step2']['new_version'])) {
	$new_version = $_POST['step2']['new_version'];
} else {
	$new_version = '';
}

error_log('[ATUTOR-DIAG] install.php start step='.$_POST['step'] ?? 'none');
$step = isset($_POST['step']) ? intval($_POST['step']) : 0;

if ($step == 0) {
	$step = 1;
}

if (isset($_POST['submit']) && $_POST['submit'] == 'I Disagree'){
	Header ("Location: index.php");
}

require(AT_INSTALLER_INCLUDE_PATH.'header.php');

/* agree to terms of use */
if ($step == 1) {
	error_log('[ATUTOR-DIAG] install.php including step1');
	require(AT_INSTALLER_INCLUDE_PATH.'step1.php');
}

/* db */
if ($step == 2) {
	error_log('[ATUTOR-DIAG] install.php including step2');
	require(AT_INSTALLER_INCLUDE_PATH.'step2.php');
}

/* preferences */
if ($step == 3) {
	error_log('[ATUTOR-DIAG] install.php including step3');
	require(AT_INSTALLER_INCLUDE_PATH.'step3.php');
	error_log('[ATUTOR-DIAG] install.php back from step3, step='.$step);
}

/* content directory */
if ($step == 4) {
	error_log('[ATUTOR-DIAG] install.php including step4');
	require(AT_INSTALLER_INCLUDE_PATH.'step4.php');
}

/* directory permissions and generating the config.inc.php file */
if ($step == 5) {
	error_log('[ATUTOR-DIAG] install.php including step5');
	require(AT_INSTALLER_INCLUDE_PATH.'step5.php');
}

/* anonymous data collection */
if ($step == 6) {
	error_log('[ATUTOR-DIAG] install.php including step6');
	require(AT_INSTALLER_INCLUDE_PATH.'step6.php');
}

/* done! */
if ($step == 7) {
	error_log('[ATUTOR-DIAG] install.php including step7');
	require(AT_INSTALLER_INCLUDE_PATH.'step7.php');
}

require(AT_INSTALLER_INCLUDE_PATH.'footer.php');
error_log('[ATUTOR-DIAG] install.php done');
?>