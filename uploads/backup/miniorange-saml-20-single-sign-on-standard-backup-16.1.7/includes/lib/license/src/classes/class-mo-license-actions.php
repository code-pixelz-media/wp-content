<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Classes;

use MOSAML\LicenseLibrary\Handlers\Mo_License_Actions_Handler;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\x41\x42\123\x50\x41\124\x48")) {
    goto jv;
}
exit;
jv:
class Mo_License_Actions
{
    private $license_action_handler;
    public function __construct($hV)
    {
        $this->license_action_handler = $hV;
        $this->add_license_actions();
    }
    public function add_license_actions()
    {
        add_action("\x69\156\151\x74", array($this->license_action_handler, "\x72\165\x6e\137\x6c\x69\143\145\156\163\x65\x5f\x63\x72\157\x6e"));
        add_action("\x61\144\155\x69\156\137\151\156\151\164", array($this->license_action_handler, "\x64\x69\163\155\151\x73\x73\x5f\x61\x64\x6d\x69\156\137\154\151\x63\x65\x6e\163\145\137\x6e\157\164\151\x63\x65"));
        add_action("\141\144\155\151\x6e\137\151\x6e\151\164", array($this->license_action_handler, "\x72\145\x66\162\145\x73\150\137\x61\x64\155\151\x6e\137\x77\x69\x64\x67\x65\x74\x5f\x65\x78\x70\x69\x72\171"));
    }
}
