<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\101\x42\x53\120\101\124\x48")) {
    goto nb;
}
exit;
nb:
class Mo_License_Invalid_Expiry_Date_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\123\x49\x4e\x47\137\x4f\x52\137\x49\116\x56\x41\114\x49\x44\137\x45\130\120\111\x52\x59\x5f\x44\101\124\105";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
