<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\101\102\123\x50\101\x54\110")) {
    goto I1;
}
exit;
I1:
class Mo_License_Missing_Or_Invalid_Customer_Key_Exception extends \Exception
{
    const MESSAGE = "\x4d\111\123\123\x49\116\107\x5f\x4f\122\137\111\116\x56\101\x4c\111\104\137\103\125\123\124\x4f\x4d\105\122\137\113\105\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
