<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\x41\x42\x53\x50\101\124\110")) {
    goto WF;
}
exit;
WF:
class Mo_License_Missing_Customer_Email_Exception extends \Exception
{
    const MESSAGE = "\115\x49\x53\x53\x49\116\x47\137\103\x55\x53\124\117\115\105\x52\x5f\x45\115\101\111\x4c";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
