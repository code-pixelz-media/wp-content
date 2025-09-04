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
use MOSAML\LicenseLibrary\Classes\Mo_License_Library;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Mo_License_Service;
use MOSAML\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\101\102\123\120\x41\x54\x48")) {
    goto C6;
}
exit;
C6:
class Mo_License_Add_View_Handler
{
    private $license_views;
    public function __construct($ca)
    {
        $this->license_views = $ca;
    }
    public function add_admin_license_notice()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\155\x61\x6e\141\x67\145\137\x6f\x70\x74\x69\x6f\x6e\x73"))) {
            goto dx;
        }
        $Mp = $this->license_views->get_license_notice();
        echo $Mp;
        dx:
    }
    public function add_dashboard_license_widget()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\155\141\156\x61\147\x65\137\157\160\164\151\157\156\x73"))) {
            goto z1;
        }
        global $wp_meta_boxes;
        wp_add_dashboard_widget(Mo_License_Constants::DASHBOARD_WIDGET_ID, Mo_License_Config::PLUGIN_NAME, array($this->license_views, "\144\x69\x73\160\x6c\141\x79\x5f\x64\x61\163\x68\142\157\x61\x72\144\x5f\x77\x69\144\147\x65\x74"));
        $a3 = "\144\x61\x73\150\x62\x6f\x61\162\x64";
        if (!("\156\145\164\167\x6f\x72\153" === Mo_License_Library::$environment_type)) {
            goto yG;
        }
        $a3 = "\x64\141\163\150\142\x6f\x61\x72\144\55\156\145\164\x77\157\x72\x6b";
        yG:
        $QI = $wp_meta_boxes[$a3]["\156\x6f\x72\x6d\x61\154"]["\143\x6f\x72\145"];
        $ll = array(Mo_License_Constants::DASHBOARD_WIDGET_ID => $QI[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        unset($QI[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        $QI = !empty($QI) ? $QI : array();
        $Vj = array_merge($ll, $QI);
        $wp_meta_boxes[$a3]["\x6e\x6f\x72\155\141\154"]["\143\x6f\x72\145"] = $Vj;
        z1:
    }
    public function add_plugin_license_scripts()
    {
        wp_enqueue_style("\155\x6f\x5f\x73\x61\x6d\154\x5f\x6c\x69\143\145\x6e\163\x65\137\166\x69\145\x77\137\x73\164\171\154\145", MO_LICENSE_LIBRARY_PATH . "\x76\x69\x65\x77\x73\57\151\x6e\x63\x6c\165\144\x65\x73\x2f\x63\163\163\57\x6c\x69\x63\x65\x6e\163\145\55\166\x69\x65\x77\163\x2d\163\x74\x79\x6c\x65\56\x63\x73\x73", array(), Mo_License_Constants::VERSION);
    }
}
