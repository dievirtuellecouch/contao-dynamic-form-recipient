# DVC Dynamic Form Recipient Bundle

This bundle is a Contao 5.7 compatible fork of `codefog/contao-dynamic-form-recipient`.

It extends Contao forms using Notification Center with two additional `tl_form`
fields:

- `dynamicRecipientField`: the submitted form field used as selector
- `dynamicRecipientList`: a key/value mapping from submitted value to recipient

The selected recipient is written to the submitted form data as `recipient`.
Notification Center then exposes it as the `##form_recipient##` token.
If the submitted value has no match in the list, `recipient` falls back to the
administrator e-mail address.

Forms without a `dynamicRecipientField` are not touched (since 5.7.1). Before,
every form got a `recipient` entry, which Contao printed as an extra
"recipient: …" line in each form e-mail.

The bundle uses Contao's `prepareFormData` hook and leaves the original
Notification Center `processFormData` hook responsible for sending the
notification. This avoids duplicate sends and keeps file handling/stamps in
Notification Center intact.

## Package

```bash
composer require dvc/contao-dynamic-form-recipient:^5.7.1
```

In this project the package is wired as a local path repository from
`bundles/contao-dynamic-form-recipient`.
