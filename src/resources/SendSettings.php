<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * What sending the document by email will use, unless the send call overrides it.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class SendSettings extends BaseResource
{
    public function __construct(
        /**
         * Subject the email will carry, with the template variables resolved.
         */
        public ?string $default_mail_subject,
        /**
         * Body the email will carry, with the template variables resolved.
         */
        public ?string $default_mail_body,
        /**
         * Files your email template sends along by default.
         *
         * @var list<SendSettingsAttachment>
         */
        public array $default_attachments,
        /**
         * Whether the email will be copied to your own address: whether your company has the emails it sends copied to
         * itself.
         */
        public bool $default_send_copy_to_me,
        /**
         * MIME types accepted for an attachment.
         *
         * @var list<string>
         */
        public array $supported_attachment_types,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            default_mail_subject: $data['default_mail_subject'] ?? null,
            default_mail_body: $data['default_mail_body'] ?? null,
            default_attachments: SendSettingsAttachment::fromList($data['default_attachments'] ?? null),
            default_send_copy_to_me: $data['default_send_copy_to_me'] ?? null,
            supported_attachment_types: $data['supported_attachment_types'] ?? null,
        );
    }
}
