# TODO

## Payslip customization + portal consistency
- [ ] Replace `resources/views/portal/payslip-view.blade.php` hardcoded markup with shared partial `payslip-manager.preview`.
- [ ] Ensure `portal/payslip-view` provides the same `$payslip` object structure (including `$payslip->template->settings`).

## Upload persistence (company logo + user photo)
- [ ] Inspect controller behind `profile.account.update` (company logo upload) and fix storage path + DB field update.
- [ ] Inspect controller behind `profile.update` (user photo upload) and fix storage path + DB field update.
- [ ] Verify `storage:link` expectation if missing.

## Verification
- [ ] Confirm admin header shows updated company logo and user photo after upload.
- [ ] Confirm portal header shows updated company logo and user photo after upload.
- [ ] Confirm portal payslip reflects template color/layout changes.

