<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Exceptions;

if (defined("\101\102\123\120\101\x54\x48")) {
    goto p_;
}
exit;
p_:
class Mo_License_Grace_Expired_Exception extends \Exception
{
    const MESSAGE = "\114\x49\x43\105\x4e\x53\105\137\x47\122\x41\x43\x45\x5f\x45\130\120\x49\x52\105\104";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
