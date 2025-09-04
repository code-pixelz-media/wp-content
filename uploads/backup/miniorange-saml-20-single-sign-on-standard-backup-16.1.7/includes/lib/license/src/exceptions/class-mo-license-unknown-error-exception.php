<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\x41\102\x53\x50\101\124\x48")) {
    goto Rp;
}
exit;
Rp:
class Mo_License_Unknown_Error_Exception extends \Exception
{
    const MESSAGE = "\x55\116\x4b\116\117\x57\116\137\105\122\x52\x4f\x52";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
