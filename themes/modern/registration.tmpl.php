<?php
require(AT_INCLUDE_PATH.'header.inc.php');
// Bring globals into template scope for the registration card.
global $_config, $languageManager, $moduleFactory;
?>

<script language="JavaScript" src="sha-1factory.js" type="text/javascript"></script>

<script type="text/javascript">
function encrypt_password()
{
	document.form.password_error.value = "";

	err = verify_password(document.form.form_password1.value, document.form.form_password2.value);

	if (err.length > 0)
	{
		document.form.password_error.value = err;
	}
	else
	{
		document.form.form_password_hidden.value = hex_sha1(document.form.form_password1.value);
		document.form.form_password1.value = "";
		/*document.form.form_password2.value = "";*/
	}
}
function encrypt_password_login()
{
    document.form1.form1_password_hidden.value = hex_sha1(hex_sha1(document.form1.form1_password.value) + "<?php echo $_SESSION['token']; ?>");
	document.form1.form1_password.value = "";
	return true;
}
function show_login_form()
{
    $("#login_form_div").toggle('slow');
    document.form1.form1_login.focus();
}
</script>

<div class="at-register-wrap mx-auto">

<?php if(!(isset($_SESSION['valid_user']) && $_SESSION['login'])) { ?>
	<div class="at-register-returning">
		<a href="#" title="<?php echo _AT('already_registered'); ?>" onclick="show_login_form();return false;" id="already_registered">
			<i class="bi bi-box-arrow-in-right"></i><?php echo _AT('already_registered'); ?>
		</a>
	</div>

	<div class="at-login-card at-login-card--primary card shadow border-0" id="login_form_div" style="display:none;">
		<div class="card-header at-login-card-header at-login-card-header--primary">
			<span class="at-login-card-icon"><i class="bi bi-box-arrow-in-right"></i></span>
			<h2 class="card-title h5 mb-0"><?php echo _AT('returning_user'); ?></h2>
		</div>
		<div class="card-body">
			<form action="<?php $getvars = ''; if (isset($_REQUEST["en_id"]) && $_REQUEST["en_id"] <> "") $getvars = '?en_id='. $_REQUEST["en_id"]; echo $_SERVER['PHP_SELF'] . $getvars; ?>" method="post" name="form1">
				<input type="hidden" name="form1_login_action" value="true" />
				<input type="hidden" name="form1_password_hidden" value="" />
				<input type="hidden" name="p" value="<?php if (isset($_GET['p'])) { echo urlencode($_GET['p']); } ?>" />

				<fieldset class="group_form">
					<p class="at-login-intro text-muted small mb-3"><?php echo _AT('login_text'); ?></p>
					<div class="mb-3">
						<label for="form1_login" class="form-label fw-semibold"><?php echo _AT('login_name_or_email'); ?></label>
						<div class="input-group">
							<span class="input-group-text at-input-icon"><i class="bi bi-person"></i></span>
							<input type="text" name="form1_login" id="form1_login" class="form-control" autocomplete="username" />
						</div>
					</div>
					<div class="mb-3">
						<label for="form1_password" class="form-label fw-semibold"><?php echo _AT('password'); ?></label>
						<div class="input-group">
							<span class="input-group-text at-input-icon"><i class="bi bi-lock"></i></span>
							<input type="password" name="form1_password" id="form1_password" class="formfield form-control" autocomplete="current-password" />
						</div>
					</div>
					<div class="d-grid">
						<input type="submit" name="submit1" value="<?php echo _AT('login'); ?>" class="btn btn-primary at-btn-login at-cta" onclick="return encrypt_password_login();" />
					</div>
				</fieldset>
			</form>
		</div>
	</div>
<?php } ?>

<form method="post" action="<?php $getvars = ''; if (isset($_REQUEST["en_id"]) && $_REQUEST["en_id"] <> "") $getvars = '?en_id='. $_REQUEST["en_id"]; echo $_SERVER['PHP_SELF'] . $getvars; ?>" name="form">
<input name="ml" type="hidden" value="<?php if(isset($this->ml)){ echo $this->ml; } ?>" />
<input name="password_error" type="hidden" />
<input type="hidden" name="form_password_hidden" value="" />
<input name="csrftoken" type="hidden" value="<?php echo $_SESSION['token']; ?>" />

<div class="at-login-card at-register-card at-login-card--secondary card shadow border-0">
	<div class="card-header at-login-card-header at-login-card-header--secondary">
		<span class="at-login-card-icon"><i class="bi bi-person-plus"></i></span>
		<div>
			<h2 class="card-title h5 mb-0"><?php echo _AT('new_user'); ?></h2>
			<p class="at-login-intro small mb-0 opacity-75"><?php echo _AT('registration_text'); ?></p>
		</div>
	</div>
	<div class="card-body">

		<p class="at-register-required-hint"><span class="required"></span><?php echo _AT('required_field'); ?></p>

<?php
	/* ---- Account authorization (master list) ---- */
	if (!isset($_POST['member_id']) && defined('AT_MASTER_LIST') && AT_MASTER_LIST && !admin_authenticate(AT_ADMIN_PRIV_USERS, TRUE)): ?>
		<fieldset class="group_form">
			<legend class="group_form"><?php echo _AT('account_authorization'); ?></legend>
			<div class="mb-3">
				<label for="student_id" class="form-label"><span class="required"></span><?php echo _AT('student_id'); ?></label>
				<input id="student_id" name="student_id" type="text" class="form-control" maxlength="15" value="<?php if(isset($_POST['student_id'])){echo intval($_POST['student_id']);} ?>" />
			</div>
			<div class="mb-3">
				<label for="student_pin" class="form-label"><span class="required"></span><?php echo _AT('student_pin'); ?></label>
				<input id="student_pin" name="student_pin" type="password" class="form-control" maxlength="15" value="<?php echo stripslashes(htmlspecialchars($_POST['student_pin'])); ?>" />
			</div>
		</fieldset>
<?php endif; ?>

<?php
	/* ---- Auto-enroll courses (when registering from a course context) ---- */
	$table_title="
		<div class=\"row\">
			<h3>" . _AT('course_to_auto_enroll'). "</h3>
			<small>&middot; " ._AT('auto_enroll_msg')."</small>
		</div>";

	require(AT_INCLUDE_PATH.'html/auto_enroll_list_courses.inc.php');
	if (isset($_SESSION['member_id']) && $_SESSION['member_id'] > 0 &&  $_SESSION['login']  ) {
		require_once(AT_INCLUDE_PATH.'header.inc.php');
		?>
		<div class="at-register-actions">
			<input type="submit" name="submit" value="<?php echo _AT('confirm'); ?>" accesskey="c" class="button at-cta"/>
			<input type="submit" name="cancel" value="<?php echo _AT('cancel'); ?>" class="button cancel" />
		</div>
		<?php
		require_once(AT_INCLUDE_PATH.'footer.inc.php');
		exit;
	}
?>

		<fieldset class="group_form">
			<legend class="group_form"><?php echo _AT('required_information'); ?></legend>

			<!-- Login name -->
			<div class="mb-3">
				<label for="login" class="form-label"><span class="required"></span><?php echo _AT('login_name'); ?></label>
				<?php if (isset($_POST['member_id'])) : ?>
					<span id="login" class="form-control-plaintext fw-semibold"><?php echo stripslashes(htmlspecialchars($_POST['login'])); ?></span>
					<input name="member_id" type="hidden" value="<?php echo intval($_POST['member_id']); ?>" />
					<input name="login" type="hidden" value="<?php if(isset($_POST['login'])){ echo stripslashes(htmlspecialchars($_POST['login'])); } ?>" />
				<?php else: ?>
					<input id="login" name="login" type="text" class="form-control" maxlength="20" value="<?php if(isset($_POST['login'])){echo stripslashes(htmlspecialchars($_POST['login']));} ?>" title="<?php echo _AT('login_name').':'._AT('contain_only'); ?>" autocomplete="username" />
					<p class="at-register-help">&middot; <?php echo _AT('contain_only'); ?><br />&middot; <?php echo _AT('20_max_chars'); ?></p>
				<?php endif; ?>
			</div>

			<?php if (!admin_authenticate(AT_ADMIN_PRIV_USERS, TRUE) || !$_POST['member_id']): ?>
				<div class="at-register-grid">
					<div>
						<label for="form_password1" class="form-label"><span class="required"></span><?php echo _AT('password'); ?></label>
						<input id="form_password1" name="form_password1" type="password" class="form-control" maxlength="15" title="<?php echo _AT('password').':'._AT('combination'); ?>" autocomplete="new-password" />
						<p class="at-register-help">&middot; <?php echo _AT('combination'); ?><br />&middot; <?php echo _AT('15_max_chars'); ?></p>
					</div>
					<div>
						<label for="form_password2" class="form-label"><span class="required"></span><?php echo _AT('password_again'); ?></label>
						<input id="form_password2" name="form_password2" type="password" class="form-control" maxlength="15" autocomplete="new-password" />
					</div>
				</div>
			<?php endif; ?>

			<?php if (isset($_config['use_captcha']) && $_config['use_captcha']==1 && !$this->no_captcha): ?>
			<div class="at-register-captcha mb-3">
				<div class="d-flex align-items-center gap-2 mb-2">
					<img src="<?php echo AT_INCLUDE_PATH; ?>securimage/securimage_show.php?sid=<?php echo md5(uniqid(time())); ?>" id="simage" alt="<?php echo _AT('image_validation_text'); ?>" />
					<span class="at-register-captcha-tools d-flex flex-column">
						<a href="<?php echo AT_INCLUDE_PATH; ?>securimage/securimage_play.php" title="<?php echo _AT('audible_captcha'); ?>" onclick="this.blur()"><i class="bi bi-volume-up"></i><?php echo _AT('audible_captcha'); ?></a>
						<a href="#" title="<?php echo _AT('refresh_image'); ?>" onclick="document.getElementById('simage').src = '<?php echo AT_INCLUDE_PATH; ?>securimage/securimage_show.php?sid=' + Math.random(); return false"><i class="bi bi-arrow-repeat"></i><?php echo _AT('refresh_image'); ?></a>
					</span>
				</div>
				<label for="secret" class="form-label"><span class="required"></span><?php echo _AT('image_validation_text'); ?></label>
				<input id="secret" name="secret" type="text" class="form-control" style="max-width:8rem;" maxlength="6" value="" autocomplete="off" />
				<p class="at-register-help"><?php echo _AT('image_validation_text2'); ?></p>
			</div>
			<?php endif; ?>

			<!-- Email -->
			<div class="mb-3">
				<label for="email" class="form-label"><span class="required"></span><?php echo _AT('email_address'); ?></label>
				<input id="email" name="email" type="email" class="form-control" maxlength="50" value="<?php if(isset($_POST['email'])){ echo stripslashes(htmlspecialchars($_POST['email']));} ?>" autocomplete="email" />
				<div class="at-register-check">
					<input type="checkbox" id="priv" name="private_email" value="1" <?php if (isset($_POST['private_email']) || !isset($_POST['submit'])) { echo 'checked="checked"'; } ?> />
					<label for="priv"><?php echo _AT('keep_email_private');?></label>
				</div>
			</div>

			<div class="mb-3">
				<label for="email2" class="form-label"><span class="required"></span><?php echo _AT('email_again'); ?></label>
				<input id="email2" name="email2" type="email" class="form-control" maxlength="60" value="<?php if(isset($_POST['email2'])){  echo stripslashes(htmlspecialchars($_POST['email2']));} ?>" autocomplete="email" />
			</div>

			<!-- Names -->
			<div class="at-register-grid">
				<div>
					<label for="first_name" class="form-label"><span class="required"></span><?php echo _AT('first_name'); ?></label>
					<input id="first_name" name="first_name" type="text" class="form-control" value="<?php if(isset($_POST['first_name'])){ echo stripslashes(htmlspecialchars($_POST['first_name']));} ?>" autocomplete="given-name" />
				</div>
				<div>
					<label for="second_name" class="form-label"><?php echo _AT('second_name'); ?></label>
					<input id="second_name" name="second_name" type="text" class="form-control" value="<?php if(isset($_POST['second_name'])){ echo stripslashes(htmlspecialchars($_POST['second_name'])); } ?>" autocomplete="additional-name" />
				</div>
				<div class="at-register-span-2">
					<label for="last_name" class="form-label"><span class="required"></span><?php echo _AT('last_name'); ?></label>
					<input id="last_name" name="last_name" type="text" class="form-control" value="<?php if(isset($_POST['last_name'])){ echo stripslashes(htmlspecialchars($_POST['last_name']));} ?>" autocomplete="family-name" />
				</div>
			</div>

			<?php if (admin_authenticate(AT_ADMIN_PRIV_USERS, TRUE)):
				if ($_POST['status'] == AT_STATUS_INSTRUCTOR) {
					$inst = ' checked="checked"';
				} else if ($_POST['status'] == AT_STATUS_STUDENT) {
					$stud = ' checked="checked"';
				}  else if ($_POST['status'] == AT_STATUS_DISABLED) {
					$disa = ' checked="checked"';
				} else {
					$uncon = ' checked="checked"';
				}?>
				<input type="hidden" name="id" value="<?php echo intval($_POST['member_id']); ?>" />
				<div class="mb-3">
					<span class="form-label d-block"><span class="required"></span><?php echo _AT('account_status'); ?></span>
					<div class="at-register-radios">
						<span><input type="radio" name="status" value="0" id="disa" <?php echo $disa; ?> /><label for="disa"><?php echo _AT('disabled'); ?></label></span>
						<?php if (defined('AT_EMAIL_CONFIRMATION') && AT_EMAIL_CONFIRMATION): ?>
							<span><input type="radio" name="status" value="1" id="uncon" <?php echo $uncon; ?> /><label for="uncon"><?php echo _AT('unconfirmed'); ?></label></span>
						<?php endif; ?>
						<span><input type="radio" name="status" value="2" id="stud" <?php echo $stud; ?> /><label for="stud"><?php echo _AT('student'); ?></label></span>
						<span><input type="radio" name="status" value="3" id="inst" <?php echo $inst; ?> /><label for="inst"><?php echo _AT('instructor'); ?></label></span>
					</div>
					<input type="hidden" name="old_status" value="<?php echo intval($_POST['old_status']); ?>" />
				</div>
			<?php endif; ?>
		</fieldset>

		<fieldset class="group_form">
			<legend class="group_form"><?php echo _AT('personal_information').' ('._AT('optional').')'; ?></legend>

			<?php
			$mod = $moduleFactory->getModule('_standard/profile_pictures');
			if (admin_authenticate(AT_ADMIN_PRIV_USERS, TRUE) && $_POST['member_id'] && $mod->isEnabled() === TRUE): ?>
				<div class="mb-3">
					<span class="form-label d-block"><?php echo _AT('picture'); ?></span>
					<?php if (profile_image_exists($_POST['member_id'])): ?>
						<a href="get_profile_img.php?id=<?php echo intval($_POST['member_id']).SEP.'size=o'; ?>"><?php print_profile_img($_POST['member_id']); ?></a>
						<div class="at-register-check">
							<input type="checkbox" name="profile_pic_delete" value="1" id="profile_pic_delete" />
							<label for="profile_pic_delete"><?php echo _AT('delete'); ?></label>
						</div>
					<?php else: ?>
						<span class="at-register-help"><?php echo _AT('none'); ?> <a href="mods/_standard/profile_pictures/admin/profile_picture.php?member_id=<?php echo intval($_POST['member_id']); ?>"><?php echo _AT('add'); ?></a></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if (admin_authenticate(AT_ADMIN_PRIV_USERS, TRUE) && defined('AT_MASTER_LIST') && AT_MASTER_LIST): ?>
				<input type="hidden" name="old_student_id" value="<?php echo intval($_POST['old_student_id']); ?>" />
				<div class="mb-3">
					<label for="student_id" class="form-label"><?php echo _AT('student_id'); ?></label>
					<input type="text" id="student_id" name="student_id" class="form-control" value="<?php echo intval($_POST['student_id']); ?>" />
				</div>
				<div class="at-register-check">
					<input type="checkbox" id="overwrite" name="overwrite" value="1" <?php if ($_POST['overwrite']) { echo 'checked="checked"'; } ?> />
					<label for="overwrite"><?php echo _AT('overwrite_master');?></label>
				</div>
			<?php endif; ?>

			<!-- Date of birth -->
			<div class="mb-3">
				<span class="form-label d-block"><?php echo _AT('date_of_birth'); ?></span>
				<div class="at-register-dob">
					<label for="year"><?php echo _AT('year'); ?></label>
					<input id="year" class="formfield form-control" name="year" type="text" maxlength="4" value="<?php if(isset($_POST['year'])){ echo htmlspecialchars($_POST['year'], ENT_QUOTES);} ?>" />
					<label for="month"><?php echo _AT('month'); ?></label>
					<input id="month" class="formfield form-control" name="month" type="text" maxlength="2" value="<?php if(isset($_POST['month'])){echo intval($_POST['month']);} ?>" />
					<label for="day"><?php echo _AT('day'); ?></label>
					<input id="day" class="formfield form-control" name="day" type="text" maxlength="2" value="<?php if(isset($_POST['day'])){ echo intval($_POST['day']);} ?>" />
				</div>
			</div>

			<!-- Gender -->
			<div class="mb-3">
				<span class="form-label d-block"><?php echo _AT('gender'); ?></span>
				<div class="at-register-radios">
					<span><input type="radio" name="gender" id="m" value="m" <?php if (isset($_POST['gender']) && $_POST['gender'] == 'm') { echo 'checked="checked"'; } ?> /><label for="m"><?php echo _AT('male'); ?></label></span>
					<span><input type="radio" value="f" name="gender" id="f" <?php if (isset($_POST['gender']) && $_POST['gender'] == 'f') { echo 'checked="checked"'; } ?> /><label for="f"><?php echo _AT('female'); ?></label></span>
					<span><input type="radio" value="n" name="gender" id="ns" <?php if (isset($_POST['gender']) && ($_POST['gender'] == 'n' || $_POST['gender'] == '')) { echo 'checked="checked"'; } ?> /><label for="ns"><?php echo _AT('not_specified'); ?></label></span>
				</div>
			</div>

			<!-- Contact / location -->
			<div class="at-register-grid">
				<div class="at-register-span-2">
					<label for="address" class="form-label"><?php echo _AT('street_address'); ?></label>
					<input id="address" name="address" class="form-control" type="text" value="<?php if (isset($_POST['address'])){ echo stripslashes(htmlspecialchars($_POST['address']));} ?>" />
				</div>
				<div>
					<label for="postal" class="form-label"><?php echo _AT('postal_code'); ?></label>
					<input id="postal" name="postal" class="form-control" type="text" value="<?php if (isset($_POST['postal'])){ echo stripslashes(htmlspecialchars($_POST['postal']));} ?>" />
				</div>
				<div>
					<label for="city" class="form-label"><?php echo _AT('city'); ?></label>
					<input id="city" name="city" class="form-control" type="text" value="<?php if (isset($_POST['city'])){ echo stripslashes(htmlspecialchars($_POST['city']));} ?>" />
				</div>
				<div>
					<label for="province" class="form-label"><?php echo _AT('province'); ?></label>
					<input id="province" name="province" class="form-control" type="text" value="<?php if (isset($_POST['province'])){ echo stripslashes(htmlspecialchars($_POST['province']));} ?>" />
				</div>
				<div>
					<label for="country" class="form-label"><?php echo _AT('country'); ?></label>
					<input id="country" name="country" class="form-control" type="text" value="<?php if (isset($_POST['country'])){ echo stripslashes(htmlspecialchars($_POST['country']));} ?>" />
				</div>
				<div>
					<label for="phone" class="form-label"><?php echo _AT('phone'); ?></label>
					<input name="phone" class="form-control" type="tel" value="<?php if (isset($_POST['phone'])){ echo stripslashes(htmlspecialchars($_POST['phone']));} ?>" id="phone" />
				</div>
				<div class="at-register-span-2">
					<label for="website" class="form-label"><?php echo _AT('web_site'); ?></label>
					<input id="website" name="website" class="form-control" type="url" value="<?php if (isset($_POST['website']) && $_POST['website'] == '') { echo 'http://'; } else { if (isset($_POST['website'])) { echo stripslashes(htmlspecialchars($_POST['website'])); }} ?>" />
				</div>
			</div>
		</fieldset>

		<div class="at-register-actions">
			<input type="submit" name="cancel" value="<?php echo _AT('cancel'); ?>" class="button cancel" />
			<input type="submit" name="submit" value="<?php echo _AT('save'); ?>" accesskey="s" onclick="encrypt_password()" class="button at-cta"/>
		</div>

	</div>
</div>
</form>

<p class="at-login-footnote text-center text-muted small mt-3 mb-0">
	<i class="bi bi-shield-lock me-1"></i><?php echo htmlspecialchars(stripslashes(SITE_NAME), ENT_QUOTES, 'UTF-8'); ?>
</p>
</div>

<?php require(AT_INCLUDE_PATH.'footer.inc.php'); ?>