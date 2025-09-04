<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Handlers;

use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Mo_License_Service;
use MOSAML\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MOSAML\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\102\123\120\101\x54\x48")) {
    goto lK;
}
exit;
lK:
class Mo_License_Actions_Handler
{
    private $license_expiry_date;
    public function __construct($l3)
    {
        $this->license_expiry_date = $l3;
    }
    public function run_license_cron()
    {
        if (Mo_License_Service::is_customer_license_verified()) {
            goto vp;
        }
        return;
        vp:
        $hG = Mo_License_Dao::mo_get_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION);
        if (!$hG) {
            goto Vo;
        }
        $hG = intval($hG);
        if (!(time() - $hG < 3600 * 24 * Mo_License_Config::LICENSE_CRON_INTERVAL)) {
            goto jC;
        }
        return;
        jC:
        Vo:
        $C2 = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$C2) {
            goto Fp;
        }
        Mo_License_Service::update_license_expiry($C2);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION, time());
        Fp:
    }
    public function dismiss_admin_license_notice()
    {
        if (!(current_user_can("\155\x61\x6e\141\147\x65\x5f\x6f\x70\164\x69\x6f\x6e\163") && !empty($_POST["\x6f\160\x74\151\x6f\156"]) && Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID === $_POST["\x6f\160\x74\151\x6f\156"] && check_admin_referer(Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID))) {
            goto Rf;
        }
        $r9 = Mo_License_Service::get_expiry_remaining_days($this->license_expiry_date);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION, $r9);
        Rf:
    }
    public function refresh_admin_widget_expiry()
    {
        if (!(current_user_can("\x6d\x61\x6e\141\x67\x65\137\x6f\x70\x74\151\x6f\x6e\x73") && !empty($_POST["\x6f\x70\x74\151\157\x6e"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\157\160\x74\151\157\156"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto AN;
        }
        Mo_License_Service::refresh_license_expiry();
        AN:
    }
}
