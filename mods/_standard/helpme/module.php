<?php
/*******
 * doesn't allow this file to be loaded with a browser.
 */
if (!defined('AT_INCLUDE_PATH')) { exit; }

/******
 * this file must only be included within a Module obj
 */
if (!isset($this) || (isset($this) && (strtolower(get_class($this)) != 'module'))) { exit(__FILE__ . ' is not a Module'); }
global $_base_href;

/*******
 * assign the instructor and admin privileges to the constants.
 */
//define('AT_PRIV_HELPME',       $this->getPrivilege());
define('AT_ADMIN_PRIV_HELPME', $this->getAdminPrivilege());

$helpme_total = 0;
/*******
 * add the admin pages when needed.
 */
if (admin_authenticate(AT_ADMIN_PRIV_HELPME, TRUE) || admin_authenticate(AT_ADMIN_PRIV_ADMIN, TRUE)) {
    $this->_pages[AT_NAV_ADMIN] = array('mods/_standard/helpme/index_admin.php');
    $this->_pages['mods/_standard/helpme/index_admin.php']['title_var'] = 'helpme';
    $this->_pages['mods/_standard/helpme/index_admin.php']['parent']    = AT_NAV_ADMIN;
}
if(!isset($_SESSION['valid_user']) || !$_SESSION['valid_user']){
	setcookie('nexthelp_cookie', null, -1, '/');
}
if(isset($_SESSION['course_id']) && $_SESSION['course_id'] == 0){
	//setcookie('nexthelp_cookie', null, -1, '/');
}
if (admin_authenticate(AT_ADMIN_PRIV_ADMIN, TRUE)) {
	global $helpme_total;
	$helpme_total = '10';
}
if((isset($_SESSION['member_id']) && $_SESSION['member_id']) || (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])){
    $member_id = $_SESSION['member_id'];
}else if(isset($_SESSION['course_id']) && $_SESSION['course_id'] == '-1'){
    $member_id = '-1';
}
$is_instructor = queryDB("SELECT status FROM %smembers WHERE member_id='%d' AND status='3'", array(TABLE_PREFIX, $_SESSION['member_id'] ?? 0), true);

if(!empty($is_instructor)){

	if(isset($_SESSION['course_id']) && $_SESSION['course_id'] == 0){
		$helpme_total = 1;
	} else if (isset($_SESSION['course_id']) && $_SESSION['course_id'] > 0){
		$helpme_total = 7;
	}
}
global $_config, $_custom_head;
$helpme_enabled = queryDB("SELECT dir_name from %smodules WHERE dir_name='_standard/helpme' && status='2'", array(TABLE_PREFIX), TRUE);
if(!isset($_SESSION['valid_user']) || !$_SESSION['valid_user']){
	$_COOKIE["nexthelp_cookie"] = 0;
}

if(!empty($helpme_enabled)){
	global $member_id;
	$current_help = queryDB("SELECT help_id FROM %shelpme_user WHERE user_id ='%d'", array(TABLE_PREFIX, $member_id), true);
	$next_help = $current_help['help_id'] ?? 0;
	if(!isset($_config['disable_helpme'])){
		require("helpme_js.php");
		if(isset($_SESSION['course_id']) && $_SESSION['course_id'] == '-1' && $helpme_total >= $next_help){
			//Admin
			require("admin_helpme2.php");
		} else if(isset($_SESSION['member_id']) && $_SESSION['member_id'] && $helpme_total >= $next_help) {
			//Instructor
			$is_instructor = queryDB("SELECT status FROM %smembers WHERE member_id='%d' AND status='3'", array(TABLE_PREFIX, $_SESSION['member_id'] ?? 0), true);
			if(!empty($is_instructor)){
			   require("instructor_helpme2.php");
			} else{
			// student
			}
		}
	}
}
function helpme_msg($helpmsg, $help_url){
    global $msg;
    if(isset($_SESSION['valid_user']) && $_SESSION['valid_user']){
		if(is_array($helpmsg)){
			$msg->addHelp($helpmsg);

		}else{
			$msg->addHelp(array($helpmsg, $help_url));
		}
    }
}
?>