<?php
declare(strict_types=1);

$prefillProduct = isset($_GET['product']) ? trim((string)$_GET['product']) : '';
$prefillComment = $prefillProduct !== '' ? "I would like wholesale pricing and MOQ details for: {$prefillProduct}\n" : '';

$flashSuccess = $_SESSION['form_success'] ?? null;
$flashError   = $_SESSION['form_error'] ?? null;
$oldInput     = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_success'], $_SESSION['form_error'], $_SESSION['form_old']);

$val = static function (string $key, string $fallback = '') use ($oldInput): string {
    return isset($oldInput[$key]) ? (string)$oldInput[$key] : $fallback;
};
?>
<form action="send_form_email.php" method="post" data-enquiry-form novalidate>
  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="return_to" value="<?= e(basename($_SERVER['PHP_SELF'] ?? 'enquiry.php')) ?>">
  <div class="hp-field" aria-hidden="true">
    <label for="website_url">Leave this field blank</label>
    <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
  </div>

  <?php if ($flashSuccess): ?>
    <div class="alert alert--success" role="status"><?= e($flashSuccess) ?></div>
  <?php elseif ($flashError): ?>
    <div class="alert alert--error" role="alert"><?= e($flashError) ?></div>
  <?php endif; ?>

  <div class="alert" data-form-status role="status" hidden></div>

  <div class="form-grid">
    <div class="form-field">
      <label for="first_name">Full Name <span>*</span></label>
      <input type="text" id="first_name" name="first_name" maxlength="80" required autocomplete="name"
             placeholder="Your full name" value="<?= e($val('first_name')) ?>">
    </div>

    <div class="form-field">
      <label for="company_name">Company Name <span>*</span></label>
      <input type="text" id="company_name" name="company_name" maxlength="100" required autocomplete="organization"
             placeholder="Company or boutique name" value="<?= e($val('company_name')) ?>">
    </div>

    <div class="form-field form-field--full">
      <label for="company_add">Company Address <span>*</span></label>
      <input type="text" id="company_add" name="company_add" maxlength="180" required autocomplete="street-address"
             placeholder="City, Country / Street address" value="<?= e($val('company_add')) ?>">
    </div>

    <div class="form-field">
      <label for="telephone">Phone / WhatsApp <span>*</span></label>
      <input type="tel" id="telephone" name="telephone" maxlength="30" required autocomplete="tel"
             placeholder="+44 / +91 ..." value="<?= e($val('telephone')) ?>">
    </div>

    <div class="form-field">
      <label for="email">Email Address <span>*</span></label>
      <input type="email" id="email" name="email" maxlength="100" required autocomplete="email"
             placeholder="name@company.com" value="<?= e($val('email')) ?>">
    </div>

    <div class="form-field form-field--full">
      <label for="comments">Enquiry Details / Style Codes <span>*</span></label>
      <textarea id="comments" name="comments" maxlength="4000" required
                placeholder="Tell us about your required products, quantities, or custom specifications..."><?= e($val('comments', $prefillComment)) ?></textarea>
    </div>

    <div class="form-field form-field--full" style="margin-top:0.25rem;">
      <button type="submit" class="btn btn--primary" style="width:fit-content;">Send Wholesale Enquiry</button>
    </div>
  </div>
</form>
