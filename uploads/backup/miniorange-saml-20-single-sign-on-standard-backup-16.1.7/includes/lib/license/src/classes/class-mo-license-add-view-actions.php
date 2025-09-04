<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Classes;

use MOSAML\LicenseLibrary\Handlers\Mo_License_Add_View_Handler;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\x42\123\120\101\124\110")) {
    goto Xh;
}
exit;
Xh:
class Mo_License_Add_View_Actions
{
    private $license_add_view_handler;
    public function __construct($oS)
    {
        $this->license_add_view_handler = $oS;
        $this->add_license_views();
    }
    public function add_license_views()
    {
        add_action("\x61\144\155\x69\156\x5f\x65\156\x71\x75\x65\165\x65\137\x73\x63\162\151\x70\164\x73", array($this->license_add_view_handler, "\x61\x64\144\x5f\x70\x6c\165\147\151\x6e\x5f\x6c\151\x63\x65\156\163\145\137\x73\143\x72\151\160\164\x73"));
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\141\144\155\151\x6e\137\156\157\x74\151\143\145"), array($this->license_add_view_handler, "\141\144\144\137\141\144\155\151\x6e\x5f\x6c\151\x63\x65\156\x73\145\x5f\156\x6f\x74\x69\143\x65"));
        if (!Mo_License_Config::ADD_DASHBOARD_WIDGET) {
            goto s0;
        }
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\144\x61\163\150\142\x6f\x61\162\144\137\167\x69\x64\147\145\164"), array($this->license_add_view_handler, "\x61\144\x64\x5f\144\141\x73\150\142\x6f\x61\162\144\137\x6c\x69\x63\145\156\x73\x65\137\167\x69\x64\147\x65\164"));
        s0:
    }
}
