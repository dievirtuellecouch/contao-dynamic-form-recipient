<?php

declare(strict_types=1);

namespace Dvc\DynamicFormRecipientBundle\EventListener;

use Contao\Config;
use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\Form;
use Contao\StringUtil;

class DynamicRecipientListener
{
    public function __construct(
        private readonly ContaoFramework $framework,
    ) {
    }

    /**
     * @param array<string, mixed> $submittedData
     * @param array<string, mixed> $labels
     * @param array<string, mixed> $fields
     */
    #[AsHook('prepareFormData', priority: -100)]
    public function onPrepareFormData(array &$submittedData, array $labels, array $fields, Form $form, mixed $files = null): void
    {
        $formModel = $form->getModel();

        if (null === $formModel) {
            return;
        }

        $this->resolveRecipient($submittedData, $formModel->row());
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $form
     */
    private function resolveRecipient(array &$data, array $form): void
    {
        $fieldName = (string) ($form['dynamicRecipientField'] ?? '');

        // Forms without a dynamic recipient field stay untouched. Otherwise Contao would
        // list a "recipient" row (admin e-mail) in every form e-mail.
        if ('' === $fieldName) {
            return;
        }

        if (!isset($data['recipient']) || '' === (string) $data['recipient']) {
            $data['recipient'] = $this->getAdminEmail();
        }

        if (!isset($data[$fieldName]) || '' === (string) $data[$fieldName]) {
            return;
        }

        $recipientList = $this->framework
            ->getAdapter(StringUtil::class)
            ->deserialize($form['dynamicRecipientList'] ?? null, true)
        ;

        if (!\is_array($recipientList) || [] === $recipientList) {
            return;
        }

        foreach ($recipientList as $recipient) {
            if (!\is_array($recipient)) {
                continue;
            }

            if ((string) ($recipient['key'] ?? '') !== (string) $data[$fieldName]) {
                continue;
            }

            $data['recipient'] = (string) ($recipient['value'] ?? '');

            return;
        }
    }

    private function getAdminEmail(): string
    {
        return (string) (($GLOBALS['TL_ADMIN_EMAIL'] ?? null) ?: $this->framework->getAdapter(Config::class)->get('adminEmail') ?: '');
    }
}
