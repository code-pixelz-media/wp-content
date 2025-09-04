<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\101\102\123\120\x41\124\x48")) {
    goto i3;
}
exit;
i3:
class Mo_License_Missing_License_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\x53\x49\116\107\x5f\114\x49\x43\x45\116\123\x45\137\x4b\105\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
