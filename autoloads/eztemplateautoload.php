<?php
$eZTemplateOperatorArray[] = array(
    'script' => 'extension/openpa_newsletter/autoloads/openpanewsletteroperator.php',
    'class' => 'OpenPANewsletterOperator',
    'operator_names' => array(
        'can_add_to_newsletter',
        'newsletter_edition_hash',
        'has_newsletter',
        'is_sendy_enabled',
        'sendy_url',
        'sendy_brand_id',
        'sendy_default_list_id',
        'sendy_lists',
        'sendy_use_gdpr',
        'sendy_recaptcha_public_key',
        'can_create_sendy_campaign',
    )
);
