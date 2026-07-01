<?php require(AT_INCLUDE_PATH.'header.inc.php');
// Bring the global $_config (populated by vitals.inc.php) into template
// scope so the registration card below renders when registration is allowed.
global $_config;
?>

<script language="JavaScript" src="sha-1factory.js" type="text/javascript"></script>

<script type="text/javascript">
/*
 * Encrypt login password with sha1
 */
function encrypt_password() {
	document.form.form_password_hidden.value = hex_sha1(hex_sha1(document.form.form_password.value) + "<?php echo $_SESSION['token']; ?>");
	document.form.form_password.value = "";
	return true;
}

/*
 * Toggle password visibility. Uses a button (type="button") so it never
 * submits the form. Swaps the input type and the icon/aria-label to match.
 */
function toggle_password() {
	var input = document.getElementById('pass');
	var icon  = document.getElementById('pass-toggle-icon');
	var btn   = document.getElementById('pass-toggle');
	if (!input) { return; }
	if (input.type === 'password') {
		input.type = 'text';
		if (icon) { icon.className = 'bi bi-eye-slash'; }
		if (btn)  { btn.setAttribute('aria-label', '<?php echo _AT('close'); ?>'); btn.setAttribute('title', '<?php echo addslashes(_AT('password')); ?>'); }
	} else {
		input.type = 'password';
		if (icon) { icon.className = 'bi bi-eye'; }
		if (btn)  { btn.setAttribute('aria-label', '<?php echo _AT('password'); ?>'); }
	}
	input.focus();
}
</script>

<div class="at-login-wrap mx-auto" style="max-width: 940px;">
	<?php if (isset($_GET['course']) && $_GET['course']): ?>
		<div class="at-login-course alert alert-light border d-flex align-items-center shadow-sm mb-3">
			<i class="bi bi-journal-bookmark-fill fs-4 me-2 text-primary"></i>
			<span class="fw-semibold"><?php echo _AT('login') . ' ' . _AT('to1') . ' ' . $this->title; ?></span>
		</div>
	<?php endif; ?>

	<div class="at-login-grid d-grid gap-3 gap-md-4">

		<!-- Returning user / login card -->
		<div class="at-login-card at-login-card--primary card shadow border-0">
			<div class="card-header at-login-card-header at-login-card-header--primary">
				<span class="at-login-card-icon"><i class="bi bi-box-arrow-in-right"></i></span>
				<h2 class="card-title h5 mb-0"><?php echo _AT('returning_user'); ?></h2>
			</div>
			<div class="card-body">
				<form action="<?php echo AT_print($_SERVER['PHP_SELF'], 'url.self'); ?>" method="post" name="form">
				<input type="hidden" name="form_login_action" value="true" />
				<input type="hidden" name="form_course_id" value="<?php echo $this->form_course_id; ?>" />
				<input type="hidden" name="form_password_hidden" value="" />
				<input type="hidden" name="p" value="<?php if(isset($_GET['p'])){echo urlencode($_GET['p']);}?>" />

					<fieldset class="group_form">
					<p class="at-login-intro text-muted small mb-3"><?php echo _AT('login_text'); ?></p>

					<div class="mb-3">
						<label for="login" class="form-label fw-semibold"><?php echo _AT('login_name_or_email'); ?></label>
						<div class="input-group">
							<span class="input-group-text at-input-icon"><i class="bi bi-person"></i></span>
							<input type="text" name="form_login" id="login" class="form-control" autocomplete="username" />
						</div>
					</div>

					<div class="mb-3">
						<div class="d-flex justify-content-between align-items-baseline">
							<label for="pass" class="form-label fw-semibold"><?php echo _AT('password'); ?></label>
							<a class="at-forgot-link small" href="<?php echo $this->base_path; ?>password_reminder.php"><?php echo _AT('password_reminder'); ?></a>
						</div>
						<div class="input-group">
							<span class="input-group-text at-input-icon"><i class="bi bi-lock"></i></span>
							<input type="password" name="form_password" id="pass" class="formfield form-control" autocomplete="current-password" />
							<button type="button" id="pass-toggle" class="btn btn-outline-secondary at-pass-toggle" onclick="toggle_password();" aria-label="<?php echo _AT('password'); ?>" title="<?php echo _AT('password'); ?>">
								<i class="bi bi-eye" id="pass-toggle-icon"></i>
							</button>
						</div>
					</div>

					<div class="d-grid">
						<input type="submit" name="submit" value="<?php echo _AT('login'); ?>" class="btn btn-primary at-btn-login at-cta" onclick="return encrypt_password();" />
					</div>
					</fieldset>
				</form>
			</div>
		</div>

<?php
if($_config['allow_registration'] ==1){
?>
		<!-- New user / registration card -->
		<div class="at-login-card at-login-card--secondary card shadow border-0">
			<div class="card-header at-login-card-header at-login-card-header--secondary">
				<span class="at-login-card-icon"><i class="bi bi-person-plus"></i></span>
				<h2 class="card-title h5 mb-0"><?php echo _AT('new_user'); ?></h2>
			</div>
			<div class="card-body d-flex flex-column">
				<form action="registration.php" method="post">
					<fieldset class="group_form">
					<p class="at-login-intro text-muted small mb-3"><?php echo _AT('registration_text'); ?></p>

					<?php if (defined('AT_EMAIL_CONFIRMATION') && AT_EMAIL_CONFIRMATION): ?>
						<div class="alert alert-info small d-flex align-items-start gap-2 mb-3">
							<i class="bi bi-info-circle-fill mt-1"></i>
							<span><?php echo _AT('confirm_account_text'); ?></span>
						</div>
					<?php endif; ?>

					<div class="d-grid mt-auto">
						<input type="submit" name="register" value="<?php echo _AT('register'); ?>" class="btn btn-outline-primary at-btn-register" />
					</div>
					</fieldset>
				</form>
			</div>
		</div>
<?php } ?>

	</div>

	<p class="at-login-footnote text-center text-muted small mt-3 mb-0">
		<i class="bi bi-shield-lock me-1"></i><?php echo htmlspecialchars(stripslashes(SITE_NAME), ENT_QUOTES, 'UTF-8'); ?>
	</p>
</div>
<?php require(AT_INCLUDE_PATH.'footer.inc.php'); ?>