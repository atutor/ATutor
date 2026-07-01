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


</script>

<div class="at-login-wrap mx-auto" style="max-width: 920px;">
	<div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-stretch">

		<div class="at-login-card card shadow-sm flex-fill" style="min-width:0;">
			<div class="card-header bg-primary text-white">
				<h2 class="card-title h5 mb-0"><i class="bi bi-box-arrow-in-right me-1"></i><?php echo _AT('returning_user'); ?></h2>
			</div>
			<div class="card-body">
				<form action="<?php echo AT_print($_SERVER['PHP_SELF'], 'url.self'); ?>" method="post" name="form">
				<input type="hidden" name="form_login_action" value="true" />
				<input type="hidden" name="form_course_id" value="<?php echo $this->form_course_id; ?>" />
				<input type="hidden" name="form_password_hidden" value="" />
				<input type="hidden" name="p" value="<?php if(isset($_GET['p'])){echo urlencode($_GET['p']);}?>" />

					<fieldset class="group_form">
					<?php if (isset($_GET['course']) && $_GET['course']): ?>
						<div class="row">
							<h3><?php echo _AT('login'). ' ' . $this->title; ?></h3>
						</div>
					<?php endif;?>
					<p class="text-muted small"><?php echo _AT('login_text'); ?></p>

					<div class="mb-3">
						<label for="login" class="form-label"><?php echo _AT('login_name_or_email'); ?></label>
						<input type="text" name="form_login" id="login" class="form-control" />
					</div>

					<div class="mb-3">
						<label for="pass" class="form-label"><?php echo _AT('password'); ?></label>
						<input type="password" name="form_password" id="pass" class="formfield form-control" />
					</div>

					<div class="d-grid">
						<input type="submit" name="submit" value="<?php echo _AT('login'); ?>" class="btn btn-primary" onclick="return encrypt_password();" />
					</div>
					</fieldset>
				</form>
			</div>
		</div>

<?php
if($_config['allow_registration'] ==1){
?>
		<div class="at-login-card card shadow-sm flex-fill" style="min-width:0;">
			<div class="card-header bg-light">
				<h2 class="card-title h5 mb-0"><i class="bi bi-person-plus me-1"></i><?php echo _AT('new_user'); ?></h2>
			</div>
			<div class="card-body">
				<form action="registration.php" method="post">
					<fieldset class="group_form">
					<p class="text-muted small"><?php echo _AT('registration_text'); ?></p>

					<?php if (defined('AT_EMAIL_CONFIRMATION') && AT_EMAIL_CONFIRMATION): ?>
						<div class="alert alert-info small"><?php echo _AT('confirm_account_text'); ?></div>
					<?php endif; ?>

					<div class="d-grid">
						<input type="submit" name="register" value="<?php echo _AT('register'); ?>" class="btn btn-outline-primary" />
					</div>
					</fieldset>
				</form>
			</div>
		</div>
<?php } ?>

	</div>
</div>
<?php require(AT_INCLUDE_PATH.'footer.inc.php'); ?>