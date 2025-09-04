<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */

/**
 *  Plugin Name: miniOrange SSO using SAML 2.0
 * Plugin URI: https://miniorange.com/
 * Description: (Standard)miniOrange SAML 2.0 SSO enables user to perform Single Sign On with any SAML 2.0 enabled Identity Provider.
 * Version: 16.1.8
 * Author: miniOrange
 * Author URI: https://miniorange.com/
 */


define("\x4d\117\x5f\x53\x41\x4d\x4c\137\120\114\125\107\111\116\x5f\x44\x49\122", __DIR__);
define("\x4d\117\137\x53\x41\x4d\114\x5f\x4f\x50\124\x49\117\x4e\123\137\x45\x4e\125\115", "\x2f\x69\156\x63\154\x75\x64\x65\163\x2f\x6c\x69\142\x2f\155\x6f\55\x6f\160\x74\x69\157\x6e\x73\x2d\145\x6e\x75\x6d\56\160\x68\x70");
require_once MO_SAML_PLUGIN_DIR . MO_SAML_OPTIONS_ENUM;
require_once Mo_Saml_Plugin_Files::MO_SAML_SSO_WIDGET;
require_once Mo_Saml_Plugin_Files::MO_SAML_LICENSE_LIB_AUTOLOADER;
require_once Mo_Saml_Plugin_Files::MO_SAML_XML_SEC_LIBS;
use MOSAML\LicenseLibrary\Classes\Mo_License_Library;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use MOSAML\LicenseLibrary\Mo_License_Service;
use RobRichards\XMLSecLibs\XMLSecEnc;
require_once Mo_Saml_Plugin_Files::MO_SAML_CLASS_CUSTOMER;
require_once Mo_Saml_Plugin_Files::MO_SAML_SETTINGS_PAGE;
require_once Mo_Saml_Plugin_Files::MO_SAML_METADATA_READER;
require_once Mo_Saml_Plugin_Files::MO_SAML_CERTIFICATE_UTILITY;
require_once Mo_Saml_Plugin_Files::MO_SAML_IMPORT_EXPORT;
require_once Mo_Saml_Plugin_Files::MO_SAML_PLUGIN_VERSION_UPDATE;
class saml_mo_login
{
    function __construct()
    {
        new Mo_License_Library();
        add_action("\141\x64\155\x69\156\137\155\145\x6e\x75", array($this, "\155\151\156\x69\x6f\162\x61\156\x67\x65\137\163\x73\x6f\137\x6d\145\x6e\165"));
        add_action("\141\144\155\151\156\x5f\x69\x6e\x69\164", array($this, "\155\x69\x6e\151\x6f\x72\x61\x6e\x67\x65\x5f\x6c\157\x67\151\156\137\167\x69\144\x67\x65\164\137\x73\x61\x6d\x6c\137\163\x61\x76\145\x5f\x73\145\164\x74\x69\156\147\163"));
        add_action("\141\x64\155\151\156\137\145\x6e\x71\x75\x65\x75\145\137\163\143\x72\151\x70\164\x73", array($this, "\x70\x6c\x75\x67\x69\x6e\137\163\x65\x74\164\x69\x6e\x67\163\137\163\164\171\154\145"));
        register_deactivation_hook(__FILE__, array($this, "\155\x6f\x5f\163\x73\x6f\137\163\x61\x6d\154\137\144\x65\141\143\164\x69\166\141\164\x65"));
        add_action("\x61\x64\155\x69\156\137\x65\x6e\x71\165\145\x75\x65\x5f\x73\x63\x72\x69\160\164\163", array($this, "\160\x6c\165\147\151\x6e\137\163\145\x74\164\x69\156\147\x73\x5f\163\143\x72\x69\x70\x74"));
        remove_action("\x61\144\x6d\151\x6e\x5f\156\x6f\164\x69\x63\x65\163", array($this, "\155\x6f\x5f\x73\141\x6d\154\137\163\165\x63\143\x65\163\163\x5f\x6d\x65\x73\163\x61\x67\x65"));
        remove_action("\141\144\155\x69\x6e\x5f\156\157\x74\151\143\x65\163", array($this, "\155\157\137\x73\141\x6d\154\137\x65\162\x72\x6f\x72\x5f\x6d\145\x73\163\141\147\x65"));
        add_action("\x77\160\x5f\141\165\x74\150\x65\156\164\x69\x63\x61\x74\145", array($this, "\x6d\157\x5f\163\141\x6d\x6c\137\141\165\x74\150\145\156\164\151\143\x61\x74\x65"));
        add_action("\167\160", array($this, "\x6d\157\x5f\163\141\x6d\x6c\137\x61\165\164\157\x5f\x72\145\x64\151\x72\145\x63\x74"));
        add_action("\x61\144\155\x69\156\x5f\x69\x6e\x69\164", "\x6d\x6f\x5f\x73\141\155\154\137\x64\x6f\167\x6e\x6c\x6f\141\x64");
        add_action("\x6c\157\x67\151\156\x5f\146\157\x72\155", array($this, "\x6d\x6f\137\x73\x61\x6d\x6c\x5f\155\x6f\144\151\146\x79\x5f\154\157\x67\151\x6e\137\146\157\162\155"));
        add_shortcode("\x4d\117\x5f\x53\101\115\x4c\x5f\106\117\x52\x4d", array($this, "\155\157\137\147\145\164\137\163\x61\x6d\154\137\x73\x68\x6f\162\x74\x63\157\x64\x65"));
        add_action("\x61\x64\155\151\156\137\x69\156\151\164", array($this, "\x64\x65\x66\141\165\x6c\164\137\143\145\x72\x74\x69\x66\x69\143\x61\x74\x65"));
        register_activation_hook(__FILE__, array($this, "\155\157\x5f\x73\141\155\154\137\160\x6c\x75\147\151\156\137\141\x63\x74\x69\x76\141\164\145\137\141\143\x74\151\157\x6e\163"));
        add_action("\x70\154\x75\147\151\x6e\x5f\x61\x63\164\x69\x6f\156\x5f\154\151\x6e\x6b\163\x5f" . plugin_basename(__FILE__), array($this, "\155\157\x5f\x73\x61\155\x6c\x5f\x70\154\x75\147\151\x6e\x5f\x61\143\164\151\x6f\x6e\x5f\154\x69\156\x6b\163"));
        if (!Mo_License_Service::is_customer_license_valid(false, false)) {
            goto YF;
        }
        add_action("\167\151\x64\x67\145\x74\163\x5f\x69\156\151\x74", "\x6d\157\137\x73\x61\155\154\x5f\x72\145\x67\x69\x73\164\x65\x72\x5f\x77\x69\x64\x67\x65\164");
        YF:
    }
    function default_certificate()
    {
        $Lg = file_get_contents(plugin_dir_path(__FILE__) . "\x72\x65\x73\x6f\x75\162\143\145\163" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Public_Certificate);
        $uH = file_get_contents(plugin_dir_path(__FILE__) . "\x72\145\163\x6f\x75\162\143\145\163" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Private_Key);
        if (!(!get_option("\155\x6f\x5f\x73\141\x6d\154\137\143\x75\x72\x72\145\156\164\137\x63\145\x72\164") && !get_option("\x6d\157\137\x73\141\155\x6c\x5f\143\165\x72\x72\145\156\164\x5f\143\x65\162\x74\x5f\x70\162\x69\166\x61\164\145\137\x6b\145\171"))) {
            goto uT;
        }
        if (get_option("\155\157\x5f\163\141\x6d\154\137\143\145\162\164") && get_option("\155\157\137\163\x61\155\x6c\137\x63\145\x72\164\x5f\160\x72\151\x76\x61\164\x65\137\x6b\x65\x79")) {
            goto Lw;
        }
        update_option("\155\157\137\163\141\155\x6c\x5f\143\165\x72\162\145\x6e\x74\137\143\145\162\164", $Lg);
        update_option("\x6d\x6f\x5f\163\141\x6d\x6c\137\x63\165\162\x72\145\156\164\x5f\x63\x65\x72\x74\137\160\x72\151\x76\141\164\x65\137\x6b\x65\x79", $uH);
        goto FR;
        Lw:
        update_option("\155\157\137\163\141\x6d\154\137\143\165\162\x72\x65\x6e\164\137\143\x65\x72\x74", get_option("\x6d\157\137\x73\x61\x6d\x6c\137\143\x65\x72\164"));
        update_option("\155\157\x5f\163\141\155\x6c\137\x63\x75\162\162\x65\156\x74\137\143\145\162\164\x5f\160\162\151\x76\x61\x74\145\x5f\x6b\x65\x79", get_option("\155\157\x5f\163\x61\x6d\x6c\x5f\x63\x65\162\x74\x5f\160\x72\x69\x76\141\x74\145\x5f\153\145\171"));
        FR:
        uT:
    }
    function mo_login_widget_saml_options()
    {
        global $wpdb;
        update_option("\155\157\x5f\163\141\155\154\x5f\x68\x6f\x73\164\x5f\156\141\155\145", "\x68\164\164\160\163\72\x2f\57\x6c\157\147\151\156\56\x78\145\x63\x75\162\x69\x66\171\x2e\143\x6f\155");
        $h4 = get_option("\155\157\x5f\x73\141\x6d\x6c\137\x68\x6f\x73\164\137\156\141\x6d\x65");
        mo_register_saml_sso();
    }
    function mo_saml_plugin_activate_actions()
    {
        $this->keep_settings_intact();
        $this->mo_saml_check_openssl();
    }
    function keep_settings_intact()
    {
        if (!("\x74\162\165\x65" !== get_option(mo_options_enum_sso_login::KEEP_CONFIGURATION_INTACT))) {
            goto a2;
        }
        update_option(mo_options_enum_sso_login::KEEP_CONFIGURATION_INTACT, "\164\162\165\x65");
        a2:
    }
    function mo_saml_check_openssl()
    {
        if (mo_saml_is_extension_installed("\x6f\160\x65\x6e\163\x73\x6c")) {
            goto Tb;
        }
        wp_die("\x50\110\120\40\157\x70\145\x6e\x73\163\154\40\145\x78\x74\x65\156\163\x69\x6f\x6e\x20\151\x73\40\x6e\x6f\164\x20\151\x6e\163\x74\x61\x6c\x6c\x65\144\40\157\162\x20\x64\x69\163\141\142\x6c\x65\144\54\160\x6c\145\141\x73\x65\40\145\x6e\141\x62\x6c\x65\40\x69\x74\x20\x74\157\x20\141\x63\x74\x69\166\x61\164\145\x20\164\x68\145\40\x70\x6c\165\x67\151\156\56");
        Tb:
        add_option("\101\143\164\151\x76\x61\164\145\144\x5f\120\x6c\165\x67\151\156", "\x50\154\x75\x67\151\156\55\x53\154\x75\147");
    }
    public function mo_sso_saml_deactivate()
    {
        Mo_License_Service::reset_license_values();
        if (!is_multisite()) {
            goto ks;
        }
        $ZM = get_sites(array("\146\x69\145\x6c\144\163" => "\151\x64\x73"));
        $U8 = get_current_blog_id();
        do_action("\155\157\x5f\163\141\155\154\x5f\x66\154\x75\163\x68\x5f\143\141\x63\150\x65");
        foreach ($ZM as $blog_id) {
            switch_to_blog($blog_id);
            delete_option("\x6d\x6f\137\163\141\x6d\154\137\150\157\163\x74\137\156\x61\155\x65");
            delete_option("\x6d\157\137\x73\x61\x6d\x6c\x5f\156\145\x77\x5f\162\145\147\151\163\164\162\x61\x74\x69\x6f\156");
            delete_option("\x6d\x6f\137\163\x61\x6d\x6c\x5f\141\x64\155\x69\156\137\160\x68\157\156\145");
            delete_option("\x6d\x6f\x5f\163\x61\x6d\x6c\137\141\x64\x6d\x69\156\137\x70\x61\163\163\167\157\x72\144");
            delete_option("\x6d\157\137\x73\141\155\x6c\137\x76\x65\x72\x69\146\171\137\x63\x75\163\x74\157\x6d\145\x72");
            delete_option("\x6d\x6f\137\x73\x61\155\154\x5f\141\144\155\x69\156\x5f\x63\x75\163\x74\157\155\x65\162\x5f\x6b\145\171");
            delete_option("\155\x6f\x5f\x73\x61\x6d\x6c\x5f\141\x64\155\x69\x6e\137\x61\160\x69\137\x6b\x65\171");
            delete_option("\155\157\x5f\163\141\155\154\137\143\x75\163\164\x6f\155\145\162\137\164\157\153\145\x6e");
            delete_option("\x6d\x6f\x5f\x73\141\155\x6c\137\x6d\x65\x73\163\141\x67\145");
            delete_option("\x6d\157\x5f\x73\141\155\154\137\162\x65\147\x69\163\x74\x72\141\x74\x69\x6f\x6e\137\x73\x74\x61\164\x75\163");
            delete_option("\155\x6f\137\x73\x61\155\154\137\151\144\160\137\x63\157\156\146\151\147\137\143\157\x6d\160\x6c\x65\164\145");
            delete_option("\155\x6f\137\x73\x61\x6d\x6c\137\164\162\141\156\x73\x61\x63\164\x69\157\x6e\x49\x64");
            delete_option("\166\x6c\x5f\x63\x68\x65\143\153\137\x74");
            delete_option("\166\x6c\137\x63\150\145\x63\153\137\163");
            delete_option("\155\x6f\137\x73\x61\x6d\x6c\137\x63\x65\162\164");
            delete_option("\x73\x6d\154\x5f\154\153");
            delete_option("\155\x6f\x5f\163\x61\155\x6c\x5f\x63\145\162\164\137\x70\162\x69\x76\x61\164\x65\x5f\153\x65\x79");
            delete_option("\x6d\x6f\x5f\x73\x61\155\x6c\x5f\145\x6e\141\142\x6c\x65\x5f\143\x6c\157\x75\x64\137\142\x72\157\153\x65\x72");
            Uy:
        }
        c4:
        switch_to_blog($U8);
        goto Bw;
        ks:
        do_action("\155\157\137\x73\141\155\x6c\x5f\146\154\x75\163\150\137\143\141\143\x68\145");
        delete_option("\x6d\x6f\x5f\163\141\155\154\x5f\x68\157\163\x74\x5f\x6e\x61\x6d\x65");
        delete_option("\x6d\x6f\137\x73\141\x6d\154\137\156\x65\167\137\x72\145\x67\151\163\164\162\x61\x74\151\x6f\x6e");
        delete_option("\x6d\157\x5f\x73\141\155\x6c\137\141\144\x6d\x69\156\x5f\x70\150\x6f\x6e\145");
        delete_option("\155\x6f\137\x73\x61\x6d\154\x5f\141\x64\x6d\151\x6e\137\x70\x61\163\x73\167\x6f\x72\144");
        delete_option("\155\x6f\x5f\163\x61\x6d\x6c\137\166\145\x72\x69\146\171\137\x63\165\x73\x74\x6f\155\145\162");
        delete_option("\x6d\157\x5f\x73\x61\155\x6c\137\x61\144\155\151\x6e\137\x63\165\163\x74\x6f\x6d\x65\x72\x5f\153\x65\x79");
        delete_option("\x6d\x6f\137\163\x61\155\154\x5f\141\x64\155\151\156\137\x61\x70\x69\x5f\153\145\x79");
        delete_option("\155\157\137\x73\141\155\x6c\x5f\x63\x75\163\164\x6f\155\x65\162\137\164\x6f\x6b\145\156");
        delete_option("\x6d\x6f\x5f\x73\x61\x6d\x6c\x5f\155\x65\163\163\141\x67\x65");
        delete_option("\x6d\x6f\x5f\x73\x61\155\154\x5f\162\145\x67\151\x73\164\162\x61\x74\151\x6f\x6e\137\x73\x74\141\164\x75\163");
        delete_option("\x6d\157\x5f\x73\x61\155\154\137\151\144\x70\x5f\143\x6f\x6e\146\151\147\x5f\x63\x6f\155\160\x6c\145\164\x65");
        delete_option("\x6d\157\x5f\163\141\x6d\154\137\x74\x72\x61\x6e\163\141\143\x74\x69\x6f\156\111\144");
        delete_option("\166\154\137\143\x68\145\x63\x6b\137\x74");
        delete_option("\x76\x6c\137\143\x68\x65\x63\x6b\x5f\163");
        delete_option("\155\157\137\163\141\x6d\x6c\137\x63\x65\x72\164");
        delete_option("\x73\155\154\137\154\153");
        delete_option("\x6d\x6f\137\163\x61\x6d\x6c\137\x63\145\x72\x74\137\160\162\x69\166\141\x74\145\137\153\x65\171");
        delete_option("\155\x6f\x5f\163\x61\155\154\x5f\x65\156\x61\142\x6c\x65\x5f\143\x6c\157\165\144\137\x62\162\157\x6b\145\162");
        Bw:
    }
    function plugin_settings_style($Bx)
    {
        if (!("\x74\x6f\x70\x6c\145\166\145\x6c\x5f\x70\141\147\x65\137\x6d\157\x5f\x73\141\x6d\154\137\x73\145\x74\164\151\x6e\147\163" != $Bx)) {
            goto j3;
        }
        return;
        j3:
        wp_enqueue_style("\x6d\x6f\x5f\163\141\x6d\154\137\141\x64\155\151\156\x5f\x73\x65\164\164\x69\156\x67\x73\137\x73\164\x79\x6c\x65\x5f\164\x72\x61\x63\x6b\145\162", plugins_url("\x69\x6e\143\x6c\165\x64\x65\163\57\x63\163\x73\57\160\x72\157\147\162\x65\163\163\55\164\162\x61\143\153\145\162\x2e\x63\x73\x73", __FILE__), array(), mo_options_plugin_constants::Version, "\141\x6c\154");
        wp_enqueue_style("\155\x6f\x5f\x73\x61\155\x6c\137\141\x64\x6d\x69\x6e\137\163\x65\x74\x74\151\156\x67\x73\x5f\x73\164\171\x6c\x65", plugins_url("\151\156\143\154\165\144\145\163\x2f\x63\x73\163\57\163\164\x79\x6c\x65\137\x73\145\x74\164\151\x6e\x67\163\x2e\155\151\x6e\56\143\x73\x73", __FILE__), array(), mo_options_plugin_constants::Version, "\141\154\x6c");
        wp_enqueue_style("\155\157\137\163\141\x6d\x6c\x5f\x61\x64\155\151\156\137\x73\145\164\x74\151\x6e\147\x73\x5f\x70\150\157\x6e\145\x5f\x73\x74\171\154\145", plugins_url("\151\x6e\143\154\x75\x64\x65\163\57\x63\x73\x73\x2f\160\150\157\x6e\x65\x2e\x6d\151\156\x2e\143\x73\163", __FILE__), array(), mo_options_plugin_constants::Version, "\141\x6c\x6c");
        wp_enqueue_style("\155\157\x5f\163\x61\x6d\154\137\x77\160\x62\55\x66\141", plugins_url("\151\156\143\154\x75\x64\x65\163\x2f\143\163\x73\57\x66\157\x6e\164\55\x61\x77\x65\163\x6f\x6d\145\56\x6d\x69\156\56\x63\163\x73", __FILE__), array(), mo_options_plugin_constants::Version, "\x61\x6c\154");
    }
    function plugin_settings_script($Bx)
    {
        if (!("\x74\157\160\154\x65\x76\145\154\137\x70\x61\147\145\x5f\155\157\137\x73\x61\x6d\154\137\x73\x65\164\x74\x69\156\x67\x73" != $Bx)) {
            goto BZ;
        }
        return;
        BZ:
        wp_enqueue_script("\x6a\x71\x75\145\162\x79");
        wp_enqueue_script("\x6d\157\x5f\163\141\x6d\x6c\137\141\144\x6d\x69\156\137\142\x6f\157\x74\163\164\162\x61\160\x5f\x73\143\162\x69\x70\x74", plugins_url("\x69\x6e\x63\x6c\165\144\145\163\57\x6a\x73\57\142\157\x6f\164\163\x74\x72\141\x70\x2e\x6a\163", __FILE__), array(), mo_options_plugin_constants::Version, false);
        wp_enqueue_script("\x6d\157\137\x73\x61\155\x6c\x5f\141\144\x6d\151\x6e\137\163\145\x74\x74\x69\x6e\147\x73\137\x73\143\x72\151\160\x74", plugins_url("\x69\156\x63\154\x75\144\x65\x73\57\x6a\x73\x2f\163\x65\x74\164\x69\156\147\x73\x2e\x6d\151\156\x2e\152\x73", __FILE__), array(), mo_options_plugin_constants::Version, false);
        wp_enqueue_script("\x6d\x6f\137\x73\141\x6d\154\x5f\x61\x64\155\x69\x6e\x5f\x73\145\x74\x74\151\x6e\x67\x73\137\x70\150\x6f\x6e\145\137\x73\143\162\151\160\164", plugins_url("\x69\156\143\x6c\x75\144\x65\x73\x2f\152\163\57\x70\150\157\x6e\x65\56\x6d\151\x6e\56\x6a\163", __FILE__), array(), mo_options_plugin_constants::Version, false);
    }
    function mo_saml_activation_message()
    {
        $g6 = "\x75\160\x64\x61\164\145\144";
        $bt = get_option("\x6d\x6f\137\163\x61\x6d\x6c\x5f\155\x65\163\x73\141\147\145");
        echo "\74\144\x69\x76\40\x63\x6c\141\x73\163\x3d\x27" . esc_attr($g6) . "\47\76\40\74\160\x3e" . SAMLSPUtilities::mo_saml_kses_esc_message($bt) . "\74\x2f\x70\76\74\x2f\144\x69\x76\x3e";
    }
    static function mo_check_option_admin_referer($ed)
    {
        return isset($_POST["\x6f\x70\164\151\157\156"]) and $_POST["\x6f\x70\164\151\x6f\156"] == $ed and check_admin_referer($ed);
    }
    function miniorange_login_widget_saml_save_settings()
    {
        if (!current_user_can("\x6d\x61\x6e\141\x67\x65\x5f\157\x70\x74\x69\x6f\156\x73")) {
            goto X4;
        }
        if (!(is_admin() && get_option("\101\x63\x74\151\x76\141\164\x65\x64\137\120\154\165\x67\x69\156") == "\x50\x6c\165\x67\x69\156\55\123\154\165\147")) {
            goto B0;
        }
        delete_option("\101\x63\x74\x69\166\x61\164\x65\x64\x5f\120\154\x75\x67\x69\156");
        update_option("\155\x6f\137\163\141\155\154\x5f\155\x65\x73\163\141\x67\145", "\107\157\40\164\157\x20\x70\x6c\165\x67\x69\156\40\74\x62\x3e\74\141\x20\150\x72\145\x66\x3d\42\x61\x64\155\x69\x6e\56\160\x68\160\x3f\x70\141\x67\x65\75\x6d\157\137\x73\x61\x6d\154\137\163\145\164\x74\151\156\x67\163\42\76\163\x65\164\164\x69\156\x67\163\x3c\x2f\x61\76\x3c\57\142\76\40\x74\157\x20\143\157\x6e\x66\151\x67\165\x72\x65\40\x53\x41\x4d\114\40\123\x69\x6e\x67\x6c\145\x20\123\x69\x67\x6e\40\x4f\x6e\x20\x62\171\40\155\x69\x6e\151\117\162\141\x6e\x67\x65\x2e");
        add_action("\141\x64\x6d\x69\x6e\137\156\x6f\x74\x69\x63\x65\x73", array($this, "\155\x6f\x5f\x73\x61\155\x6c\x5f\141\x63\x74\x69\x76\141\164\151\x6f\x6e\137\x6d\145\163\163\x61\147\145"));
        B0:
        if (!(self::mo_check_option_admin_referer("\154\157\x67\x69\x6e\x5f\167\151\144\x67\145\x74\x5f\x73\141\x6d\154\x5f\163\x61\x76\x65\137\163\145\x74\x74\151\x6e\147\x73") && Mo_License_Service::is_customer_license_valid())) {
            goto Rl;
        }
        if (mo_saml_is_extension_installed("\x63\165\x72\x6c")) {
            goto ZK;
        }
        update_option("\155\157\137\x73\x61\x6d\x6c\x5f\x6d\145\x73\163\x61\147\145", "\105\122\122\117\x52\72\120\x48\120\x20\143\x55\x52\114\x20\x65\170\x74\x65\x6e\x73\x69\157\x6e\x20\x69\x73\40\x6e\x6f\164\x20\x69\156\x73\x74\141\154\x6c\x65\x64\x20\157\x72\x20\x64\151\163\x61\x62\x6c\x65\x64\56\40\123\x61\166\x65\40\111\x64\x65\x6e\x74\x69\164\x79\40\x50\x72\157\x76\x69\x64\145\162\x20\103\x6f\156\146\151\x67\165\x72\141\164\151\157\x6e\x20\x66\x61\x69\x6c\x65\x64\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        ZK:
        $rL = '';
        $wf = '';
        $Ta = '';
        $WO = '';
        $L2 = '';
        $tS = '';
        $MR = '';
        $xU = '';
        if ($this->mo_saml_check_empty_or_null($_POST["\163\x61\x6d\x6c\x5f\x69\144\x65\156\164\151\164\x79\137\156\141\155\145"]) || $this->mo_saml_check_empty_or_null($_POST["\163\x61\155\x6c\x5f\154\157\x67\151\x6e\137\165\x72\154"]) || $this->mo_saml_check_empty_or_null($_POST["\163\141\155\154\x5f\x69\x73\x73\x75\145\x72"]) || $this->mo_saml_check_empty_or_null($_POST["\163\x61\155\154\137\156\141\x6d\x65\x69\144\137\146\x6f\162\x6d\141\x74"])) {
            goto Ly;
        }
        if (!preg_match("\x2f\136\x5c\x77\x2a\x24\x2f", $_POST["\163\141\x6d\154\137\151\x64\145\x6e\164\x69\x74\x79\137\156\x61\155\145"])) {
            goto oQ;
        }
        $rL = sanitize_text_field(trim($_POST["\163\141\155\x6c\x5f\151\x64\145\x6e\164\151\x74\171\137\x6e\x61\x6d\145"]));
        $Ta = SAMLSPUtilities::mo_saml_sanitize_url(trim($_POST["\163\x61\x6d\154\x5f\154\x6f\147\151\x6e\x5f\165\x72\x6c"]));
        if (!isset($_POST["\163\x61\155\x6c\x5f\154\157\x67\x69\156\137\x62\151\156\x64\x69\x6e\147\x5f\x74\x79\x70\x65"])) {
            goto zW;
        }
        $wf = sanitize_text_field($_POST["\x73\141\155\x6c\137\x6c\x6f\147\x69\x6e\137\142\151\156\144\151\156\x67\x5f\164\171\160\x65"]);
        zW:
        $tS = sanitize_text_field(trim($_POST["\163\x61\155\154\x5f\x69\x73\163\165\x65\162"]));
        $RN = sanitize_text_field(trim($_POST["\x73\x61\x6d\x6c\137\151\x64\145\156\x74\x69\164\171\137\x70\x72\157\166\x69\144\145\x72\x5f\x67\165\x69\x64\145\137\156\x61\x6d\x65"]));
        $MR = $_POST["\x73\x61\x6d\154\137\170\x35\60\x39\x5f\143\x65\162\164\x69\x66\151\x63\x61\164\x65"];
        $L2 = sanitize_text_field($_POST["\163\141\155\x6c\x5f\x6e\x61\x6d\x65\151\144\137\x66\157\x72\155\141\x74"]);
        goto Ia;
        Ly:
        update_option("\155\157\137\x73\141\x6d\x6c\137\155\x65\x73\x73\x61\x67\x65", "\101\154\x6c\40\164\x68\145\x20\x66\x69\145\x6c\x64\x73\x20\x61\162\145\40\162\x65\x71\x75\151\162\145\144\56\40\x50\x6c\x65\x61\163\x65\40\145\156\x74\x65\x72\x20\x76\x61\154\x69\144\40\145\156\x74\x72\x69\145\x73\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto Ia;
        oQ:
        update_option("\155\x6f\x5f\163\x61\x6d\x6c\137\155\x65\163\x73\141\x67\x65", "\x50\154\145\x61\x73\145\x20\x6d\x61\164\x63\150\x20\x74\x68\145\40\162\145\x71\x75\x65\163\164\x65\x64\x20\146\x6f\162\x6d\x61\x74\40\146\157\162\40\x49\144\x65\156\164\x69\164\x79\x20\120\x72\x6f\x76\x69\144\145\162\40\x4e\x61\x6d\x65\56\40\117\x6e\154\171\40\141\154\160\x68\141\142\145\x74\x73\54\40\156\x75\x6d\142\x65\162\163\40\141\x6e\x64\40\x75\156\x64\145\162\x73\143\x6f\162\145\x20\151\163\x20\141\x6c\154\x6f\167\145\144\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        Ia:
        update_option("\x73\141\x6d\x6c\x5f\x69\144\x65\x6e\x74\x69\164\171\x5f\x6e\x61\155\145", $rL);
        update_option("\163\141\x6d\154\x5f\x6c\x6f\147\151\156\x5f\142\151\x6e\x64\x69\156\x67\x5f\164\171\160\x65", $wf);
        update_option("\163\x61\155\154\137\154\157\x67\x69\156\137\165\x72\x6c", $Ta);
        update_option("\x73\141\x6d\x6c\x5f\x6c\157\147\157\165\x74\137\142\x69\156\x64\151\x6e\x67\137\164\171\160\145", $WO);
        update_option("\x73\141\x6d\154\x5f\x69\x73\x73\x75\x65\x72", $tS);
        update_option("\x73\x61\155\154\x5f\156\x61\x6d\145\151\144\137\146\157\x72\155\141\x74", $L2);
        update_option("\163\x61\x6d\154\x5f\151\144\145\x6e\164\x69\x74\171\x5f\x70\x72\157\166\151\x64\x65\x72\137\147\165\x69\144\145\x5f\x6e\141\155\x65", $RN);
        if (isset($_POST["\163\141\x6d\x6c\137\x72\145\x71\x75\145\x73\x74\137\x73\x69\147\x6e\x65\x64"])) {
            goto aW;
        }
        update_option("\x73\x61\155\154\x5f\162\145\x71\165\x65\x73\x74\x5f\163\x69\x67\156\x65\144", "\x75\x6e\143\150\x65\x63\153\145\144");
        goto Q1;
        aW:
        update_option("\163\x61\155\154\x5f\x72\145\x71\165\x65\x73\164\x5f\163\151\x67\x6e\145\144", "\143\x68\145\x63\x6b\145\x64");
        Q1:
        foreach ($MR as $CD => $OP) {
            if (empty($OP)) {
                goto jE;
            }
            $MR[$CD] = SAMLSPUtilities::sanitize_certificate($OP);
            if (@openssl_x509_read($MR[$CD])) {
                goto gg;
            }
            update_option("\x6d\157\137\x73\141\x6d\154\137\x6d\x65\x73\163\141\x67\x65", "\x49\156\x76\141\154\151\144\40\x63\145\x72\164\151\146\x69\143\x61\x74\x65\72\x20\x50\x6c\x65\141\163\145\40\x70\162\x6f\166\x69\144\x65\40\x61\40\166\141\x6c\151\144\x20\143\145\162\x74\151\x66\x69\x63\141\x74\145\56");
            SAMLSPUtilities::mo_saml_show_error_message();
            delete_option("\163\141\155\x6c\137\170\65\60\71\137\143\x65\162\164\x69\146\x69\143\x61\x74\145");
            return;
            gg:
            goto NW;
            jE:
            unset($MR[$CD]);
            NW:
            rY:
        }
        m9:
        if (!empty($MR)) {
            goto r_;
        }
        update_option("\155\x6f\x5f\163\x61\155\x6c\x5f\x6d\x65\x73\x73\141\x67\x65", "\x49\x6e\166\141\x6c\151\144\x20\x43\145\162\x74\151\146\151\x63\x61\x74\145\x3a\120\154\x65\141\x73\x65\x20\x70\x72\x6f\166\151\x64\x65\40\141\x20\x63\145\162\x74\151\146\151\143\x61\164\x65");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        r_:
        update_option("\x73\x61\x6d\154\137\x78\x35\60\x39\137\143\x65\x72\164\151\x66\151\x63\x61\164\145", maybe_serialize($MR));
        if (isset($_POST["\163\141\x6d\154\x5f\x72\x65\x73\x70\x6f\x6e\163\145\x5f\163\x69\147\156\145\x64"])) {
            goto BP;
        }
        update_option("\x73\x61\x6d\x6c\137\x72\145\x73\160\157\x6e\x73\x65\x5f\163\151\x67\156\145\x64", "\131\x65\163");
        goto ea;
        BP:
        update_option("\163\141\155\x6c\x5f\162\145\163\160\x6f\x6e\163\145\137\163\x69\147\156\x65\x64", "\x63\150\145\143\x6b\x65\144");
        ea:
        if (isset($_POST["\163\x61\155\x6c\137\141\x73\x73\x65\162\x74\x69\x6f\x6e\x5f\163\x69\147\156\145\144"])) {
            goto PI;
        }
        update_option("\x73\x61\x6d\x6c\x5f\x61\163\x73\x65\162\x74\x69\157\x6e\137\163\151\x67\156\x65\144", "\131\145\163");
        goto Af;
        PI:
        update_option("\163\x61\x6d\154\x5f\141\x73\163\145\162\164\x69\157\x6e\137\163\151\x67\156\145\144", "\x63\150\145\143\153\x65\144");
        Af:
        if (isset($_POST["\145\156\x61\x62\154\x65\137\x69\143\157\x6e\x76"])) {
            goto Yn;
        }
        update_option("\155\x6f\x5f\x73\x61\x6d\x6c\x5f\145\x6e\x63\x6f\x64\151\x6e\147\x5f\x65\156\141\x62\154\x65\144", '');
        goto hj;
        Yn:
        update_option("\155\x6f\137\163\x61\155\x6c\137\145\156\x63\157\144\151\156\147\137\145\156\141\142\x6c\x65\144", "\143\150\145\x63\153\145\x64");
        hj:
        update_option("\x6d\157\x5f\163\x61\x6d\x6c\x5f\155\x65\163\x73\141\147\145", "\111\x64\145\156\x74\151\x74\171\x20\120\x72\x6f\166\151\144\x65\162\40\x64\x65\164\141\x69\x6c\x73\40\163\x61\x76\145\144\x20\163\x75\x63\x63\145\163\163\146\165\x6c\154\x79\x2e");
        SAMLSPUtilities::mo_saml_show_success_message();
        Rl:
        if (!(self::mo_check_option_admin_referer("\x6d\157\x5f\163\141\155\x6c\x5f\x61\144\144\137\x73\163\x6f\x5f\x62\165\x74\x74\157\156\x5f\x77\160\x5f\157\160\164\x69\157\156") && Mo_License_Service::is_customer_license_valid())) {
            goto Yq;
        }
        if (mo_saml_is_sp_configured()) {
            goto Sz;
        }
        update_option("\155\x6f\x5f\x73\x61\155\154\x5f\155\x65\163\163\x61\x67\145", "\x50\x6c\x65\x61\x73\x65\40\x63\157\x6d\160\154\x65\164\x65\40" . addLink("\123\x65\162\166\151\143\145\x20\x50\x72\157\166\x69\144\x65\x72", SAMLSPUtilities::mo_saml_add_query_arg(array("\164\x61\142" => "\163\x61\166\145"), $_SERVER["\122\x45\x51\x55\x45\123\x54\137\x55\122\x49"])) . "\40\143\157\x6e\x66\151\x67\x75\162\141\164\x69\x6f\156\x20\x66\151\162\x73\x74\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto UP;
        Sz:
        if (isset($_POST["\155\x6f\x5f\163\141\x6d\154\x5f\x61\x64\x64\x5f\x73\163\x6f\137\x62\x75\x74\x74\157\x6e\x5f\167\x70"])) {
            goto Tq;
        }
        $sT = "\146\x61\154\163\x65";
        goto Cr;
        Tq:
        $sT = sanitize_text_field($_POST["\x6d\x6f\137\163\x61\155\154\137\x61\x64\x64\137\163\x73\157\137\x62\x75\x74\164\x6f\156\137\167\160"]);
        Cr:
        update_option("\x6d\157\137\x73\x61\x6d\154\x5f\x61\144\144\x5f\x73\163\x6f\137\x62\165\164\164\157\156\x5f\167\160", $sT);
        update_option("\155\x6f\137\163\x61\x6d\154\137\155\x65\163\x73\141\147\145", "\123\151\147\x6e\40\x69\x6e\x20\157\160\x74\x69\157\156\40\x75\160\x64\141\164\145\144\x2e");
        SAMLSPUtilities::mo_saml_show_success_message();
        UP:
        Yq:
        if (!(self::mo_check_option_admin_referer("\154\157\x67\x69\x6e\137\x77\151\x64\x67\x65\164\137\x73\x61\155\154\137\141\164\x74\162\151\142\165\x74\x65\x5f\155\141\x70\x70\151\x6e\x67") && Mo_License_Service::is_customer_license_valid())) {
            goto jF;
        }
        if (mo_saml_is_extension_installed("\x63\165\162\154")) {
            goto u0;
        }
        update_option("\155\157\x5f\163\x61\x6d\154\137\155\x65\x73\163\141\147\145", "\x45\x52\x52\117\x52\72\x50\x48\x50\40\x63\125\x52\114\x20\145\x78\164\x65\x6e\x73\151\x6f\156\x20\151\x73\40\x6e\157\164\40\x69\x6e\x73\x74\141\x6c\154\145\x64\x20\157\x72\x20\144\x69\x73\x61\x62\x6c\145\x64\x2e\40\123\141\166\x65\x20\x41\x74\x74\x72\x69\x62\x75\164\145\x20\x4d\x61\x70\160\x69\156\x67\40\146\141\x69\x6c\x65\144\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        u0:
        update_option("\x73\141\x6d\x6c\137\141\155\x5f\165\163\x65\x72\x6e\141\x6d\145", sanitize_text_field($_POST["\163\141\x6d\154\x5f\x61\155\x5f\x75\x73\x65\x72\156\141\x6d\x65"]));
        update_option("\163\x61\x6d\154\x5f\141\x6d\x5f\x65\155\x61\151\154", sanitize_text_field($_POST["\x73\141\155\x6c\137\141\155\137\145\155\141\x69\x6c"]));
        update_option("\x73\x61\155\154\137\x61\x6d\137\x66\x69\x72\x73\164\137\x6e\141\155\x65", sanitize_text_field($_POST["\163\x61\155\x6c\137\x61\155\137\x66\x69\x72\x73\164\x5f\x6e\x61\x6d\145"]));
        update_option("\163\141\x6d\x6c\137\141\155\x5f\154\141\x73\x74\137\x6e\141\155\145", sanitize_text_field($_POST["\x73\x61\155\x6c\137\141\x6d\x5f\x6c\141\x73\x74\137\156\x61\x6d\145"]));
        update_option("\163\141\155\154\137\x61\155\137\x64\x69\x73\x70\x6c\141\171\x5f\156\141\155\145", sanitize_text_field($_POST["\163\141\155\x6c\x5f\141\155\137\144\151\x73\x70\154\x61\171\x5f\x6e\141\155\x65"]));
        update_option("\x6d\157\x5f\163\141\155\x6c\137\x6d\145\163\x73\x61\x67\145", "\101\x74\164\x72\151\x62\x75\x74\145\x20\x4d\141\160\160\151\156\x67\40\x64\145\x74\141\x69\154\x73\x20\x73\x61\x76\x65\x64\40\x73\x75\x63\x63\x65\163\163\x66\x75\154\x6c\171");
        SAMLSPUtilities::mo_saml_show_success_message();
        jF:
        if (!self::mo_check_option_admin_referer("\143\x6c\x65\x61\x72\x5f\141\x74\x74\162\x73\x5f\x6c\151\x73\x74")) {
            goto D4;
        }
        delete_option("\x6d\157\137\163\141\x6d\x6c\137\x74\145\x73\164\x5f\143\x6f\156\146\151\x67\137\x61\164\164\162\163");
        update_option("\x6d\x6f\x5f\x73\x61\155\x6c\x5f\155\145\163\163\141\147\x65", "\x41\x74\x74\162\x69\x62\x75\164\x65\163\x20\154\151\163\x74\x20\162\x65\155\157\166\x65\x64\40\163\x75\x63\143\x65\163\x73\x66\165\x6c\154\171");
        SAMLSPUtilities::mo_saml_show_success_message();
        D4:
        if (!(self::mo_check_option_admin_referer("\154\x6f\x67\151\x6e\137\167\151\x64\x67\145\164\137\x73\x61\155\x6c\x5f\x72\157\154\145\x5f\x6d\141\160\160\151\x6e\x67") && Mo_License_Service::is_customer_license_valid())) {
            goto bZ;
        }
        if (mo_saml_is_extension_installed("\x63\165\x72\x6c")) {
            goto W0;
        }
        update_option("\155\x6f\x5f\x73\141\155\154\137\x6d\x65\x73\x73\141\147\x65", "\x45\x52\x52\x4f\x52\x3a\120\x48\120\40\x63\125\122\x4c\x20\145\x78\x74\145\156\163\151\x6f\x6e\40\151\x73\x20\156\157\164\40\x69\156\163\164\x61\x6c\x6c\145\x64\40\157\162\40\144\x69\163\x61\x62\x6c\x65\144\56\x20\123\141\166\x65\x20\122\157\x6c\x65\40\x4d\141\x70\160\x69\x6e\147\40\x66\141\151\x6c\x65\144\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        W0:
        if (isset($_POST["\155\x6f\x5f\163\141\155\154\x5f\144\157\156\x74\x5f\x75\160\144\141\164\x65\137\145\170\x69\163\x74\x69\156\147\x5f\x75\163\x65\162\x5f\162\x6f\154\145"])) {
            goto Ri;
        }
        update_option("\x73\x61\x6d\x6c\137\x61\155\x5f\144\x6f\156\164\137\165\x70\x64\x61\164\x65\x5f\x65\x78\151\163\164\151\x6e\147\137\165\x73\x65\x72\137\x72\x6f\x6c\x65", "\165\156\143\150\145\143\x6b\145\x64");
        goto jK;
        Ri:
        update_option("\163\141\x6d\154\x5f\141\155\137\x64\x6f\156\x74\137\165\160\x64\x61\164\x65\137\x65\x78\151\x73\164\151\x6e\147\x5f\x75\x73\x65\x72\x5f\x72\157\x6c\x65", "\x63\x68\x65\143\153\145\144");
        jK:
        if (!isset($_POST["\x73\141\x6d\x6c\137\x61\155\x5f\x64\145\146\x61\x75\154\164\x5f\165\163\145\x72\x5f\x72\157\154\145"])) {
            goto Az;
        }
        $Mi = sanitize_text_field($_POST["\163\141\x6d\154\x5f\x61\155\137\144\145\146\x61\165\x6c\164\x5f\x75\163\145\162\x5f\162\157\x6c\145"]);
        update_option("\163\x61\x6d\154\x5f\x61\x6d\x5f\x64\145\x66\141\165\154\164\137\165\x73\145\x72\x5f\x72\x6f\x6c\x65", $Mi);
        Az:
        update_option("\x6d\x6f\x5f\163\x61\x6d\154\x5f\155\145\163\x73\x61\147\145", "\122\x6f\154\145\40\115\x61\160\x70\151\x6e\x67\x20\x64\145\164\141\x69\x6c\x73\40\163\x61\x76\145\x64\40\163\x75\143\143\x65\x73\x73\146\165\154\154\171\x2e");
        SAMLSPUtilities::mo_saml_show_success_message();
        bZ:
        if (!(self::mo_check_option_admin_referer("\155\157\x5f\x73\x61\155\x6c\137\x75\160\144\141\164\145\x5f\x69\144\160\137\163\x65\x74\x74\151\156\147\163\137\x6f\x70\x74\x69\x6f\x6e") && Mo_License_Service::is_customer_license_valid())) {
            goto GO;
        }
        if (!(isset($_POST["\x6d\157\137\x73\141\155\x6c\x5f\x73\x70\137\142\141\x73\145\x5f\165\x72\154"]) && isset($_POST["\155\x6f\x5f\x73\141\155\x6c\x5f\163\160\x5f\145\156\164\x69\x74\x79\137\x69\x64"]))) {
            goto xE;
        }
        $lV = SAMLSPUtilities::mo_saml_sanitize_url($_POST["\155\x6f\137\x73\x61\x6d\154\137\163\x70\137\x62\141\x73\x65\137\x75\162\154"]);
        $W1 = sanitize_text_field($_POST["\155\x6f\137\x73\141\155\154\137\x73\160\137\145\x6e\164\x69\x74\x79\137\151\x64"]);
        if (!(substr($lV, -1) == "\57")) {
            goto cE;
        }
        $lV = substr($lV, 0, -1);
        cE:
        update_option("\155\157\x5f\163\x61\x6d\154\137\x73\x70\x5f\142\141\163\x65\x5f\x75\162\154", $lV);
        update_option("\x6d\x6f\137\163\x61\155\154\137\163\160\137\145\156\x74\151\x74\x79\137\151\x64", $W1);
        xE:
        update_option("\155\157\137\x73\141\155\x6c\x5f\x6d\145\163\163\141\x67\x65", "\123\x65\164\x74\x69\x6e\147\163\40\x75\160\x64\141\164\x65\x64\x20\x73\165\143\x63\145\x73\x73\146\165\154\x6c\171\x2e");
        SAMLSPUtilities::mo_saml_show_success_message();
        GO:
        if (!(self::mo_check_option_admin_referer("\163\x61\x6d\154\x5f\x75\x70\x6c\x6f\141\144\137\155\145\x74\141\x64\141\x74\x61") && Mo_License_Service::is_customer_license_valid())) {
            goto GJ;
        }
        if (!function_exists("\x77\160\137\x68\x61\156\144\x6c\145\137\165\160\154\157\141\x64")) {
            require_once Mo_Saml_WordPress_Files::MO_SAML_WP_ADMIN_FILE;
        }
        $this->_handle_upload_metadata();
        GJ:
        if (!self::mo_check_option_admin_referer("\x75\x70\x67\162\141\144\x65\137\x63\145\x72\x74")) {
            goto BH;
        }
        $Lg = file_get_contents(plugin_dir_path(__FILE__) . "\162\x65\x73\x6f\x75\162\143\x65\163" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Public_Certificate);
        $uH = file_get_contents(plugin_dir_path(__FILE__) . "\x72\145\163\x6f\165\162\x63\x65\163" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Private_Key);
        update_option("\155\x6f\x5f\x73\x61\155\x6c\137\x63\165\162\162\x65\x6e\164\137\x63\145\x72\164", $Lg);
        update_option("\155\x6f\137\163\x61\x6d\x6c\x5f\143\165\x72\162\x65\x6e\x74\x5f\x63\x65\162\164\x5f\160\x72\151\x76\141\x74\x65\137\x6b\145\x79", $uH);
        update_option("\155\x6f\137\163\x61\x6d\x6c\137\143\145\162\x74\151\x66\x69\x63\x61\164\x65\137\162\x6f\154\x6c\137\142\x61\x63\x6b\137\x61\166\x61\x69\x6c\141\x62\154\x65", true);
        update_option("\x6d\x6f\137\163\x61\155\x6c\x5f\x6d\145\x73\x73\x61\x67\x65", "\103\x65\162\164\x69\146\x69\143\141\164\145\x20\125\160\x67\x72\141\144\145\144\40\x73\165\x63\x63\145\x73\163\146\165\x6c\154\171");
        SAMLSPUtilities::mo_saml_show_success_message();
        BH:
        if (!self::mo_check_option_admin_referer("\162\x6f\154\x6c\142\141\x63\x6b\137\143\x65\162\164")) {
            goto RR;
        }
        $Lg = file_get_contents(plugin_dir_path(__FILE__) . "\x72\x65\x73\x6f\165\162\x63\x65\x73" . DIRECTORY_SEPARATOR . "\163\160\55\143\x65\x72\x74\x69\146\151\143\x61\x74\145\56\143\x72\x74");
        $uH = file_get_contents(plugin_dir_path(__FILE__) . "\162\x65\x73\157\x75\162\x63\145\163" . DIRECTORY_SEPARATOR . "\163\x70\x2d\153\x65\x79\x2e\153\x65\171");
        update_option("\155\157\137\163\141\x6d\x6c\x5f\143\x75\x72\162\145\x6e\x74\x5f\143\145\162\164", $Lg);
        update_option("\x6d\157\x5f\163\x61\x6d\154\x5f\143\x75\x72\x72\145\x6e\164\x5f\143\145\x72\164\x5f\x70\162\x69\x76\x61\x74\145\137\153\145\171", $uH);
        update_option("\155\x6f\137\163\141\155\154\137\155\145\x73\163\141\x67\145", "\x43\x65\x72\x74\x69\146\151\x63\141\164\x65\x20\122\x6f\x6c\154\x2d\142\x61\x63\153\x65\144\40\163\165\143\143\x65\x73\163\146\x75\154\154\x79");
        delete_option("\x6d\157\x5f\x73\x61\x6d\154\137\x63\x65\x72\164\151\146\151\x63\x61\x74\145\137\162\x6f\154\154\137\142\141\143\153\x5f\141\x76\141\151\154\141\142\x6c\x65");
        SAMLSPUtilities::mo_saml_show_success_message();
        RR:
        if (!(self::mo_check_option_admin_referer("\155\x6f\137\163\x61\x6d\x6c\137\x72\145\154\x61\x79\x5f\x73\x74\141\164\x65\137\157\160\x74\x69\157\x6e") && Mo_License_Service::is_customer_license_valid())) {
            goto EC;
        }
        $lD = SAMLSPUtilities::mo_saml_sanitize_url($_POST["\155\157\137\163\141\x6d\x6c\x5f\x72\x65\154\141\171\137\163\164\141\164\x65"]);
        update_option("\155\x6f\137\x73\141\x6d\154\x5f\162\x65\x6c\x61\171\x5f\163\164\141\164\145", $lD);
        update_option("\x6d\157\137\163\141\155\154\x5f\x6d\x65\x73\x73\x61\x67\145", "\122\145\x6c\141\x79\40\x53\164\x61\164\x65\x20\x68\x61\x73\x20\x62\145\x65\x6e\40\165\x70\x64\x61\164\145\x64\40\163\165\143\x63\145\163\163\146\x75\154\154\x79\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        EC:
        if (!(self::mo_check_option_admin_referer("\x6d\x6f\x5f\x73\141\155\154\x5f\167\151\x64\x67\x65\164\137\x6f\x70\x74\151\x6f\156") && Mo_License_Service::is_customer_license_valid())) {
            goto WO;
        }
        $dU = sanitize_text_field($_POST["\155\x6f\137\163\141\x6d\154\137\143\x75\x73\164\x6f\155\x5f\154\157\147\151\x6e\x5f\164\x65\x78\x74"]);
        update_option("\155\x6f\x5f\x73\x61\x6d\154\137\x63\x75\163\164\x6f\x6d\x5f\154\157\147\151\x6e\x5f\x74\x65\x78\164", stripcslashes($dU));
        $lI = sanitize_text_field($_POST["\x6d\x6f\x5f\x73\x61\155\154\x5f\143\165\163\164\x6f\x6d\x5f\147\162\145\145\x74\x69\156\147\137\164\x65\170\164"]);
        update_option("\x6d\x6f\137\163\x61\155\154\x5f\x63\165\x73\x74\x6f\x6d\x5f\x67\162\x65\145\x74\151\156\x67\x5f\164\145\x78\164", stripcslashes($lI));
        $IW = sanitize_text_field($_POST["\155\x6f\x5f\163\x61\155\x6c\137\x67\162\145\145\x74\x69\x6e\x67\137\156\141\x6d\145"]);
        update_option("\x6d\157\x5f\x73\x61\155\x6c\137\x67\162\145\x65\164\x69\156\x67\137\x6e\141\155\x65", stripcslashes($IW));
        $R0 = sanitize_text_field($_POST["\x6d\157\137\x73\x61\155\x6c\x5f\143\x75\163\164\157\155\x5f\x6c\x6f\x67\x6f\165\164\x5f\x74\145\170\164"]);
        update_option("\155\157\137\x73\x61\x6d\x6c\137\x63\165\163\164\x6f\x6d\x5f\x6c\x6f\x67\x6f\x75\164\x5f\164\145\x78\x74", stripcslashes($R0));
        update_option("\155\157\x5f\x73\141\155\x6c\x5f\x6d\x65\163\x73\x61\147\145", "\127\151\x64\147\145\164\x20\x53\x65\x74\164\x69\x6e\x67\x73\40\x75\160\x64\141\164\x65\x64\x20\163\165\143\x63\145\x73\163\146\x75\x6c\154\171\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        WO:
        if (!self::mo_check_option_admin_referer("\x6d\157\x5f\x73\141\155\x6c\x5f\162\x65\147\151\x73\164\145\162\137\x63\x75\x73\164\157\155\x65\162")) {
            goto AB;
        }
        if (mo_saml_is_extension_installed("\x63\165\162\x6c")) {
            goto Bh;
        }
        update_option("\x6d\157\x5f\x73\141\x6d\x6c\x5f\x6d\145\163\163\x61\x67\x65", "\105\122\122\x4f\122\x3a\40\120\x48\x50\40\143\125\122\114\40\x65\170\x74\x65\156\x73\x69\x6f\x6e\x20\151\163\x20\156\157\164\x20\151\156\x73\164\x61\154\154\145\144\x20\157\162\x20\144\151\163\141\142\154\145\144\56\x20\x52\145\147\x69\163\164\x72\x61\164\151\157\x6e\40\146\x61\151\x6c\x65\144\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        Bh:
        $Ja = '';
        $jj = '';
        $mP = '';
        $yy = '';
        if ($this->mo_saml_check_empty_or_null($_POST["\145\155\141\x69\154"]) || $this->mo_saml_check_empty_or_null($_POST["\160\x61\x73\163\167\157\162\x64"]) || $this->mo_saml_check_empty_or_null($_POST["\x63\x6f\x6e\x66\151\x72\x6d\x50\141\x73\163\167\157\x72\144"])) {
            goto eB;
        }
        if (strlen($_POST["\160\141\x73\x73\x77\x6f\x72\144"]) < 6 || strlen($_POST["\143\157\156\146\x69\x72\x6d\x50\141\x73\x73\167\157\162\x64"]) < 6) {
            goto P_;
        }
        if (!filter_var($_POST["\x65\155\x61\151\154"], FILTER_VALIDATE_EMAIL)) {
            goto oE;
        }
        if ($this->checkPasswordPattern(strip_tags($_POST["\160\x61\x73\163\167\157\162\x64"]))) {
            goto dP;
        }
        $Ja = sanitize_email($_POST["\x65\155\x61\x69\154"]);
        $jj = sanitize_text_field($_POST["\x70\150\x6f\x6e\x65"]);
        $mP = sanitize_text_field($_POST["\160\141\x73\163\x77\157\x72\144"]);
        $yy = sanitize_text_field($_POST["\x63\x6f\x6e\146\x69\x72\155\x50\x61\x73\x73\167\157\162\x64"]);
        goto kl;
        eB:
        update_option("\x6d\157\x5f\x73\141\x6d\x6c\137\x6d\x65\x73\163\141\x67\145", "\101\154\154\40\164\x68\145\40\146\151\x65\x6c\x64\163\40\x61\x72\x65\40\x72\145\161\x75\x69\x72\x65\144\56\40\120\154\x65\x61\x73\145\40\145\156\x74\x65\162\40\166\x61\154\151\x64\x20\145\156\164\162\x69\145\x73\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto kl;
        P_:
        update_option("\x6d\x6f\137\x73\141\x6d\154\x5f\155\x65\x73\x73\141\147\145", "\103\x68\157\157\163\145\40\141\x20\160\141\163\x73\167\157\162\x64\40\167\151\164\x68\x20\155\x69\x6e\151\155\165\155\x20\x6c\x65\x6e\x67\164\150\x20\66\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto kl;
        oE:
        update_option("\155\x6f\x5f\x73\x61\155\154\x5f\155\x65\163\163\x61\147\x65", "\x50\x6c\x65\x61\163\x65\x20\x65\156\164\145\x72\x20\x61\40\x76\141\x6c\x69\x64\x20\x65\x6d\x61\151\154\x20\141\144\x64\x72\145\163\x73\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto kl;
        dP:
        update_option("\x6d\x6f\137\x73\x61\155\x6c\x5f\x6d\145\163\x73\x61\147\145", "\115\x69\x6e\x69\x6d\165\x6d\40\66\x20\143\150\141\162\x61\x63\x74\145\162\x73\x20\163\150\157\x75\154\144\40\x62\145\x20\x70\x72\145\163\x65\156\x74\x2e\x20\x4d\x61\x78\x69\155\165\155\x20\61\65\x20\143\150\141\x72\x61\x63\x74\x65\162\x73\40\163\150\157\x75\154\x64\x20\142\x65\40\x70\162\145\163\x65\156\x74\x2e\40\x4f\156\x6c\171\x20\x66\157\x6c\154\x6f\167\151\156\147\40\163\171\155\142\157\x6c\x73\40\x28\x21\x40\43\x2e\44\x25\136\46\x2a\55\137\x29\40\163\x68\x6f\x75\x6c\144\40\142\145\x20\160\x72\x65\x73\x65\x6e\x74\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        kl:
        update_option("\x6d\157\x5f\x73\x61\155\154\137\x61\144\x6d\x69\156\137\145\x6d\141\151\x6c", $Ja);
        update_option("\x6d\157\x5f\163\x61\155\x6c\x5f\x61\144\155\x69\156\137\x70\x68\x6f\x6e\x65", $jj);
        if (strcmp($mP, $yy) == 0) {
            goto xy;
        }
        update_option("\155\x6f\x5f\x73\x61\x6d\154\137\x6d\x65\163\163\x61\147\145", "\120\x61\x73\x73\167\157\162\x64\163\40\x64\x6f\x20\156\157\x74\40\155\x61\x74\x63\x68\x2e");
        delete_option("\155\x6f\x5f\x73\x61\x6d\154\x5f\166\145\x72\151\146\x79\x5f\143\x75\x73\x74\x6f\155\x65\162");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto l8;
        xy:
        update_option("\155\x6f\137\163\x61\x6d\154\137\x61\x64\155\151\156\137\160\141\x73\163\167\157\162\144", $mP);
        $Ja = get_option("\x6d\x6f\137\x73\x61\155\154\x5f\141\144\x6d\151\156\137\x65\x6d\141\151\x6c");
        $J8 = new CustomerSaml();
        $qi = $J8->check_customer();
        if ($qi) {
            goto od;
        }
        return;
        od:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\163\164\x61\164\165\x73"], "\103\125\x53\124\x4f\115\x45\122\137\116\117\124\x5f\106\117\x55\116\x44") == 0) {
            goto QS;
        }
        $this->get_current_customer();
        goto Ch;
        QS:
        $qi = $J8->send_otp_token($Ja, '');
        if ($qi) {
            goto eE;
        }
        return;
        eE:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\x73\164\x61\x74\165\163"], "\x53\125\x43\x43\105\x53\x53") == 0) {
            goto go;
        }
        update_option("\155\157\x5f\163\141\x6d\154\137\x6d\x65\163\163\x61\x67\x65", "\x54\x68\x65\162\x65\x20\x77\x61\163\40\x61\x6e\40\x65\162\x72\x6f\162\x20\x69\156\40\163\145\156\x64\151\156\147\x20\145\x6d\x61\151\x6c\56\x20\x50\x6c\x65\x61\163\145\x20\166\x65\x72\151\x66\x79\40\171\157\165\162\40\x65\x6d\x61\151\x6c\40\x61\x6e\144\40\164\162\x79\x20\141\x67\141\151\156\56");
        update_option("\155\157\137\163\x61\x6d\x6c\137\162\x65\147\x69\x73\164\x72\x61\164\151\x6f\156\x5f\x73\164\141\x74\x75\163", "\x4d\x4f\x5f\x4f\124\120\x5f\104\x45\x4c\111\x56\105\x52\x45\x44\137\x46\101\111\114\125\x52\x45\x5f\105\115\x41\x49\114");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto Qz;
        go:
        update_option("\x6d\157\x5f\163\141\155\x6c\137\155\145\163\x73\x61\x67\145", "\x20\101\40\x6f\x6e\x65\x20\164\x69\x6d\x65\x20\x70\141\163\x73\x63\157\x64\145\x20\151\x73\40\x73\145\156\x74\x20\x74\157\x20" . get_option("\x6d\157\137\163\141\155\x6c\x5f\141\144\155\x69\x6e\137\x65\x6d\141\x69\x6c") . "\56\40\120\x6c\145\141\163\x65\40\145\x6e\x74\145\x72\40\x74\x68\x65\40\x6f\164\x70\x20\x68\x65\162\145\x20\x74\x6f\x20\166\145\x72\x69\146\171\40\x79\157\x75\x72\x20\x65\155\141\151\x6c\x2e");
        update_option("\155\157\x5f\163\x61\x6d\x6c\x5f\x74\162\141\x6e\x73\141\143\164\151\157\156\x49\x64", $qi["\x74\x78\111\x64"]);
        update_option("\155\157\x5f\163\x61\x6d\154\137\x72\145\147\151\x73\x74\x72\141\x74\x69\157\156\x5f\163\x74\141\164\x75\x73", "\115\117\x5f\117\124\x50\137\x44\105\x4c\111\126\x45\x52\x45\x44\137\x53\x55\x43\103\x45\x53\x53\137\x45\115\x41\x49\x4c");
        SAMLSPUtilities::mo_saml_show_success_message();
        Qz:
        Ch:
        l8:
        AB:
        if (self::mo_check_option_admin_referer("\155\157\137\163\x61\155\x6c\137\166\141\x6c\151\x64\141\x74\x65\x5f\157\x74\160")) {
            goto ZH;
        }
        if (self::mo_check_option_admin_referer("\x6d\x6f\x5f\163\141\x6d\x6c\137\x76\x65\162\x69\146\171\137\154\151\x63\145\x6e\x73\145")) {
            goto Ul;
        }
        if (self::mo_check_option_admin_referer("\155\x6f\137\163\141\x6d\x6c\137\x63\157\156\x74\x61\x63\164\137\165\x73\x5f\x71\165\145\162\171\x5f\157\x70\x74\x69\x6f\x6e")) {
            goto nX;
        }
        if (self::mo_check_option_admin_referer("\x6d\x6f\x5f\x73\141\x6d\x6c\137\162\145\163\x65\156\144\x5f\157\164\x70\137\145\155\141\x69\154")) {
            goto qn;
        }
        if (self::mo_check_option_admin_referer("\x6d\x6f\137\163\x61\x6d\x6c\x5f\162\145\x73\145\x6e\x64\x5f\157\x74\x70\x5f\x70\150\x6f\x6e\x65")) {
            goto NP;
        }
        if (self::mo_check_option_admin_referer("\155\x6f\x5f\x73\141\155\x6c\x5f\147\157\x5f\142\x61\x63\x6b")) {
            goto gH;
        }
        if (self::mo_check_option_admin_referer("\x6d\157\137\x73\141\x6d\154\x5f\x72\145\147\x69\163\x74\145\x72\x5f\167\151\164\x68\137\x70\x68\157\x6e\x65\x5f\x6f\x70\x74\151\157\x6e")) {
            goto jn;
        }
        if (self::mo_check_option_admin_referer("\155\x6f\x5f\x73\141\155\154\137\162\145\147\x69\x73\164\x65\162\x65\x64\x5f\x6f\156\154\171\137\141\x63\143\145\163\x73\137\157\160\x74\x69\157\156") && Mo_License_Service::is_customer_license_valid()) {
            goto aN;
        }
        if (self::mo_check_option_admin_referer("\x6d\157\137\163\141\x6d\x6c\137\x66\x6f\162\143\x65\137\x61\165\x74\x68\145\x6e\164\x69\143\141\164\x69\157\156\137\157\x70\x74\151\x6f\156") && Mo_License_Service::is_customer_license_valid()) {
            goto Sg;
        }
        if (self::mo_check_option_admin_referer("\155\157\137\163\x61\x6d\154\137\x65\x6e\x61\142\154\x65\137\162\x73\163\137\x61\x63\x63\x65\163\163\137\157\160\164\151\157\x6e") && Mo_License_Service::is_customer_license_valid()) {
            goto Kt;
        }
        if (self::mo_check_option_admin_referer("\x6d\x6f\137\x73\141\155\154\137\145\x6e\x61\142\x6c\x65\x5f\x6c\157\147\151\156\x5f\x72\x65\x64\x69\162\x65\143\x74\x5f\157\x70\164\x69\157\x6e") && Mo_License_Service::is_customer_license_valid()) {
            goto qz;
        }
        if (self::mo_check_option_admin_referer("\155\157\137\163\141\x6d\154\137\x61\x6c\154\157\167\137\x77\160\x5f\163\151\147\x6e\x69\156\x5f\x6f\x70\x74\151\x6f\156") && Mo_License_Service::is_customer_license_valid()) {
            goto EM;
        }
        if (isset($_POST["\157\160\x74\151\x6f\156"]) && $_POST["\x6f\160\164\x69\157\156"] == "\155\x6f\x5f\163\x61\x6d\154\137\x66\x6f\162\147\x6f\x74\137\x70\x61\x73\163\167\157\x72\x64\x5f\146\x6f\162\x6d\x5f\x6f\160\164\x69\x6f\156") {
            goto Dy;
        }
        if (self::mo_check_option_admin_referer("\155\157\137\163\141\x6d\154\x5f\x76\145\x72\151\146\x79\137\143\x75\x73\164\157\x6d\x65\162")) {
            goto Pn;
        }
        goto ij;
        ZH:
        if (mo_saml_is_extension_installed("\x63\165\162\x6c")) {
            goto EP;
        }
        update_option("\155\x6f\137\x73\x61\x6d\154\x5f\155\x65\163\163\141\x67\145", "\105\x52\x52\x4f\x52\x3a\120\110\x50\x20\x63\x55\122\114\40\145\x78\x74\x65\x6e\x73\x69\157\156\40\151\163\x20\x6e\x6f\164\40\x69\x6e\x73\164\x61\x6c\x6c\x65\x64\x20\157\162\40\x64\151\x73\141\x62\x6c\x65\x64\x2e\x20\126\141\x6c\151\x64\141\x74\x65\40\117\124\x50\x20\x66\x61\151\154\x65\x64\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        EP:
        $C6 = '';
        if ($this->mo_saml_check_empty_or_null($_POST["\157\164\x70\x5f\164\157\153\x65\x6e"])) {
            goto yN;
        }
        $C6 = sanitize_text_field($_POST["\157\x74\x70\137\x74\157\x6b\x65\156"]);
        goto KY;
        yN:
        update_option("\x6d\157\x5f\163\141\155\154\137\x6d\145\163\163\x61\147\x65", "\120\154\145\x61\x73\145\x20\x65\x6e\x74\x65\x72\40\x61\40\x76\141\154\x75\145\x20\151\156\40\157\x74\x70\x20\x66\151\x65\154\x64\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        KY:
        $J8 = new CustomerSaml();
        $qi = $J8->validate_otp_token(get_option("\x6d\x6f\x5f\x73\x61\155\154\x5f\164\162\141\x6e\x73\141\x63\164\151\x6f\156\111\x64"), $C6);
        if ($qi) {
            goto rb;
        }
        return;
        rb:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\x73\x74\141\164\x75\163"], "\123\125\103\103\105\x53\x53") == 0) {
            goto br;
        }
        update_option("\x6d\157\137\x73\141\155\154\137\x6d\x65\163\x73\x61\x67\145", "\x49\156\166\x61\154\x69\x64\40\157\x6e\x65\40\x74\151\155\x65\x20\x70\141\163\x73\x63\x6f\144\145\56\40\x50\x6c\x65\141\163\145\x20\x65\x6e\x74\145\x72\40\141\40\166\x61\x6c\151\x64\x20\157\x74\160\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto Yr;
        br:
        $this->create_customer();
        Yr:
        goto ij;
        Ul:
        if (!$this->mo_saml_check_empty_or_null($_POST["\x73\141\x6d\x6c\137\x6c\x69\143\x65\156\143\145\x5f\153\145\x79"])) {
            goto dN;
        }
        update_option("\x6d\157\137\163\141\155\154\137\155\x65\x73\163\141\147\x65", "\x41\x6c\154\x20\x74\150\x65\40\146\x69\x65\154\144\x73\x20\141\x72\x65\x20\162\145\x71\x75\x69\x72\145\144\56\x20\120\x6c\145\x61\163\x65\40\x65\156\x74\x65\x72\40\x76\x61\x6c\151\x64\40\154\x69\x63\x65\x6e\x73\145\40\153\145\171\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        dN:
        $AR = sanitize_text_field(trim($_POST["\x73\141\155\x6c\x5f\154\x69\143\145\156\x63\x65\137\x6b\145\x79"]));
        $J8 = new Customersaml();
        $Ek = json_decode($J8->mo_saml_vl($AR, false), true);
        if (!empty($Ek["\x73\164\x61\164\x75\163"])) {
            goto i7;
        }
        update_option("\x6d\x6f\137\x73\141\155\154\x5f\x6d\x65\163\163\x61\x67\x65", "\124\x68\x65\40\x6c\151\x63\145\x6e\163\145\x20\153\x65\x79\40\x79\x6f\x75\40\150\141\x76\145\x20\145\x6e\x74\145\162\145\x64\40\x69\163\x20\x69\x6e\x76\141\x6c\x69\x64\56\40\x50\x6c\145\141\x73\145\x20\145\156\x74\145\x72\40\141\x20\x76\141\154\x69\144\x20\154\151\143\145\x6e\x73\x65\x20\153\x65\171\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        i7:
        $qi = $J8->check_customer_ln();
        if ($qi) {
            goto DM;
        }
        return;
        DM:
        $qi = json_decode($qi, true);
        if (!(is_array($qi) && array_key_exists("\154\x69\x63\x65\x6e\x73\145\105\x78\x70\x69\162\171", $qi) && !empty($qi["\x6c\x69\x63\x65\x6e\163\x65\x45\x78\x70\x69\162\171"]))) {
            goto O4;
        }
        $l3 = $qi["\x6c\x69\x63\x65\156\163\145\105\x78\160\151\x72\171"];
        O4:
        if (strcasecmp($qi["\163\164\141\x74\x75\x73"], "\x53\125\103\103\x45\123\x53") == 0) {
            goto T0;
        }
        $CD = get_option("\155\x6f\x5f\163\x61\155\154\137\x63\x75\x73\164\157\155\x65\162\x5f\164\x6f\x6b\145\156");
        update_option("\163\151\164\x65\x5f\143\153\137\x6c", AESEncryption::encrypt_data("\146\141\x6c\x73\145", $CD));
        $IO = mo_options_plugin_constants::PRICING_URL;
        update_option("\x6d\157\137\163\x61\155\x6c\x5f\155\x65\x73\163\141\147\x65", "\x59\157\165\40\150\x61\x76\x65\40\156\157\x74\x20\165\160\147\x72\141\144\145\x64\x20\171\145\164\56\x20" . addLink("\x43\x6c\x69\x63\x6b\x20\150\x65\x72\x65", $IO) . "\x20\164\x6f\x20\x75\160\147\x72\x61\144\145\x20\164\157\x20\x70\162\145\x6d\x69\x75\155\40\166\x65\162\x73\151\157\156\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto HW;
        T0:
        $qi = json_decode($J8->mo_saml_vl($AR, false), true);
        update_option("\x76\154\x5f\x63\x68\145\143\x6b\x5f\164", time());
        if (is_array($qi) && strcasecmp($qi["\163\164\141\x74\165\163"], "\x53\125\103\103\x45\x53\123") == 0) {
            goto Jf;
        }
        if (is_array($qi) && strcasecmp($qi["\x73\x74\x61\x74\x75\x73"], "\106\x41\111\114\x45\x44") == 0) {
            goto W2;
        }
        update_option("\x6d\x6f\x5f\x73\141\x6d\154\x5f\x6d\145\x73\163\x61\x67\145", "\x41\156\x20\145\x72\x72\x6f\x72\x20\157\143\x63\x75\x72\x65\144\x20\x77\150\151\x6c\x65\x20\160\162\157\143\x65\163\x73\151\156\147\x20\171\157\x75\162\x20\162\x65\x71\165\145\163\x74\56\40\x50\154\145\141\163\x65\40\x54\162\x79\x20\x61\x67\141\151\156\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto zY;
        Jf:
        $CD = get_option("\x6d\157\x5f\163\141\x6d\x6c\x5f\x63\x75\x73\164\x6f\x6d\145\x72\x5f\164\157\153\x65\x6e");
        update_option("\x73\155\154\137\154\x6b", AESEncryption::encrypt_data($AR, $CD));
        $bt = "\x59\x6f\x75\162\x20\x6c\151\143\x65\156\163\x65\40\x69\163\x20\x76\x65\x72\151\x66\x69\x65\x64\x2e\x20\x59\x6f\165\40\x63\141\x6e\x20\x6e\157\x77\x20\x73\145\164\x75\160\40\164\150\x65\x20\160\154\x75\x67\x69\156\x2e";
        update_option("\155\157\137\x73\x61\x6d\154\137\x6d\x65\163\163\x61\x67\145", $bt);
        $CD = get_option("\x6d\x6f\137\x73\141\x6d\x6c\137\x63\x75\163\x74\x6f\155\145\x72\137\164\x6f\153\145\156");
        update_option("\163\x69\164\x65\137\x63\x6b\x5f\154", AESEncryption::encrypt_data("\164\162\x75\145", $CD));
        update_option("\164\x5f\163\151\x74\x65\x5f\163\x74\x61\x74\x75\163", AESEncryption::encrypt_data("\x66\141\x6c\x73\x65", $CD));
        $An = plugin_dir_path(__FILE__);
        $ba = home_url();
        $ba = trim($ba, "\57");
        if (preg_match("\43\136\150\164\164\x70\x28\x73\51\77\72\57\x2f\x23", $ba)) {
            goto Rm;
        }
        $ba = "\150\x74\164\x70\x3a\x2f\x2f" . $ba;
        Rm:
        $KQ = parse_url($ba);
        $Nz = preg_replace("\x2f\x5e\167\167\167\x5c\x2e\x2f", '', $KQ["\x68\x6f\163\164"]);
        $e2 = wp_upload_dir();
        $cM = $Nz . "\55" . $e2["\142\x61\163\145\144\151\162"];
        $n9 = hash_hmac("\x73\x68\x61\62\x35\66", $cM, "\64\x44\x48\146\152\x67\146\152\x61\163\156\x64\146\163\x61\x6a\x66\110\107\x4a");
        $o0 = $this->djkasjdksa();
        $Xo = round(strlen($o0) / rand(2, 20));
        $o0 = substr_replace($o0, $n9, $Xo, 0);
        $vE = base64_decode($o0);
        if (is_writable($An . "\154\x69\143\x65\x6e\x73\145")) {
            goto S2;
        }
        $o0 = str_rot13($o0);
        $vX = "\142\x47\116\x6b\141\x6d\164\150\x63\x32\x70\153\x61\x33\x4e\150\131\x32\167\x3d";
        $bv = base64_decode($vX);
        update_option($bv, $o0);
        goto Dt;
        S2:
        file_put_contents($An . "\x6c\151\143\x65\x6e\x73\x65", $vE);
        Dt:
        update_option("\x6c\x63\x77\162\164\154\146\163\x61\155\154", true);
        if (empty($l3)) {
            goto Lb;
        }
        Mo_License_Service::update_license_expiry($l3);
        Lb:
        $IO = SAMLSPUtilities::mo_saml_add_query_arg(array("\x74\x61\142" => "\x67\x65\x6e\145\162\x61\x6c"), $_SERVER["\122\105\121\125\105\x53\124\x5f\125\x52\x49"]);
        SAMLSPUtilities::mo_saml_show_success_message();
        goto zY;
        W2:
        if (strcasecmp($qi["\x6d\x65\x73\x73\x61\147\145"], "\103\157\144\145\40\x68\x61\x73\40\x45\170\160\151\x72\145\x64") == 0) {
            goto M1;
        }
        update_option("\155\x6f\x5f\x73\141\155\154\137\x6d\145\x73\163\141\147\145", "\x59\x6f\165\40\x68\x61\166\x65\40\x65\156\x74\x65\162\145\144\x20\141\156\40\x69\x6e\166\x61\x6c\x69\144\x20\x6c\151\x63\x65\x6e\163\x65\40\153\145\171\56\x20\x50\154\x65\x61\163\x65\x20\145\x6e\164\145\x72\40\141\x20\x76\141\x6c\x69\144\x20\x6c\151\143\x65\156\x73\x65\x20\153\145\x79\x2e");
        goto d1;
        M1:
        $IO = mo_options_plugin_constants::PRICING_URL;
        update_option("\x6d\x6f\x5f\x73\x61\x6d\154\137\x6d\145\x73\163\141\147\145", "\x4c\x69\143\x65\x6e\x73\x65\40\x6b\145\x79\40\x79\x6f\165\x20\150\x61\x76\x65\x20\145\x6e\x74\x65\x72\x65\x64\40\150\x61\x73\x20\141\154\162\145\x61\144\171\40\142\145\145\x6e\x20\165\163\x65\144\56\40\x50\154\145\141\x73\145\40\x65\x6e\x74\145\162\x20\x61\40\153\x65\171\x20\x77\150\x69\143\x68\x20\150\141\163\40\156\x6f\x74\x20\x62\x65\145\156\40\x75\163\145\144\40\x62\x65\x66\157\x72\145\x20\157\x6e\x20\x61\156\x79\x20\157\164\x68\x65\x72\x20\x69\x6e\x73\x74\141\156\x63\145\40\157\162\40\151\x66\x20\171\157\165\x20\150\141\x76\145\x20\x65\x78\141\x75\163\x74\145\144\40\141\154\154\40\x79\157\165\x72\x20\x6b\145\x79\x73\40\164\x68\145\156\x20" . addLink("\103\154\x69\x63\x6b\40\x68\145\162\145", $IO) . "\x20\164\157\x20\142\165\171\40\155\157\x72\145\x2e");
        d1:
        SAMLSPUtilities::mo_saml_show_error_message();
        zY:
        HW:
        goto ij;
        nX:
        if (mo_saml_is_extension_installed("\x63\x75\162\x6c")) {
            goto nD;
        }
        update_option("\155\x6f\137\x73\x61\155\154\x5f\x6d\145\163\163\141\x67\145", "\105\x52\x52\x4f\x52\72\x20\120\110\x50\40\x63\125\122\114\40\x65\170\x74\x65\156\163\x69\x6f\156\x20\x69\163\x20\x6e\x6f\164\x20\x69\x6e\x73\164\x61\x6c\154\x65\x64\x20\x6f\x72\x20\144\x69\x73\x61\142\x6c\145\x64\56\x20\121\x75\145\x72\171\x20\163\x75\x62\155\x69\x74\40\x66\141\x69\154\145\x64\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        nD:
        $Ja = sanitize_email($_POST["\x6d\157\137\x73\x61\155\x6c\137\143\x6f\x6e\x74\141\x63\x74\x5f\x75\x73\137\145\x6d\141\x69\154"]);
        $jj = sanitize_text_field($_POST["\x6d\x6f\x5f\x73\141\155\154\137\x63\157\x6e\x74\141\x63\x74\x5f\x75\x73\137\160\x68\x6f\156\x65"]);
        $eO = sanitize_text_field($_POST["\155\x6f\137\x73\141\x6d\x6c\x5f\x63\x6f\x6e\x74\141\143\164\137\165\163\137\161\x75\x65\162\x79"]);
        if (isset($_POST["\163\145\x6e\144\137\160\154\x75\147\x69\156\x5f\143\x6f\156\x66\151\x67"]) === true) {
            goto Li;
        }
        update_option("\163\x65\x6e\144\x5f\x70\154\165\147\x69\156\x5f\x63\x6f\156\x66\151\147", "\x6f\x66\146");
        goto EX;
        Li:
        $HP = miniorange_import_export(true, true);
        $eO .= $HP;
        delete_option("\163\x65\x6e\144\x5f\x70\x6c\x75\147\x69\156\x5f\143\157\156\146\x69\147");
        EX:
        $J8 = new CustomerSaml();
        if ($this->mo_saml_check_empty_or_null($Ja) || $this->mo_saml_check_empty_or_null($eO)) {
            goto VC;
        }
        if (!filter_var($Ja, FILTER_VALIDATE_EMAIL)) {
            goto vM;
        }
        $cv = $J8->submit_contact_us($Ja, $jj, $eO);
        if ($cv) {
            goto HB;
        }
        return;
        HB:
        update_option("\x6d\x6f\137\x73\141\x6d\154\137\x6d\x65\x73\163\141\147\145", "\124\x68\x61\x6e\153\x73\x20\x66\157\x72\x20\147\145\x74\x74\151\156\147\40\x69\x6e\x20\x74\x6f\165\x63\150\41\40\127\x65\x20\x73\150\141\154\x6c\40\147\x65\x74\x20\x62\141\143\153\40\x74\x6f\40\x79\157\165\40\163\x68\x6f\x72\164\x6c\x79\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        goto A2;
        VC:
        update_option("\155\x6f\137\163\x61\155\x6c\137\x6d\x65\x73\x73\141\147\145", "\x50\154\145\x61\163\145\40\146\x69\154\x6c\x20\165\x70\40\x45\155\141\x69\154\40\x61\156\x64\x20\121\165\x65\x72\171\40\146\x69\145\x6c\x64\163\40\164\157\x20\x73\165\142\x6d\151\x74\40\171\157\165\x72\40\x71\x75\x65\x72\171\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto A2;
        vM:
        update_option("\155\157\x5f\x73\x61\x6d\154\x5f\155\145\x73\x73\x61\x67\x65", "\120\154\145\x61\163\145\40\x65\x6e\164\x65\x72\40\141\x20\166\x61\154\151\x64\40\145\x6d\141\151\154\40\141\x64\x64\162\x65\163\163\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        A2:
        goto ij;
        qn:
        if (mo_saml_is_extension_installed("\143\x75\162\154")) {
            goto ey;
        }
        update_option("\x6d\x6f\x5f\163\141\155\x6c\x5f\155\145\x73\163\x61\x67\x65", "\105\x52\122\x4f\x52\72\x20\x50\x48\120\x20\x63\x55\122\114\x20\x65\170\164\x65\156\x73\151\x6f\x6e\x20\x69\163\40\156\x6f\164\x20\151\156\x73\164\x61\x6c\154\145\x64\x20\157\162\x20\x64\151\163\141\x62\154\x65\x64\x2e\40\122\x65\163\x65\156\144\40\117\124\x50\40\x66\141\151\x6c\x65\x64\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        ey:
        $Ja = get_option("\155\x6f\137\x73\141\x6d\x6c\x5f\x61\x64\155\x69\156\137\145\x6d\141\151\154");
        $J8 = new CustomerSaml();
        $qi = $J8->send_otp_token($Ja, '');
        if ($qi) {
            goto iA;
        }
        return;
        iA:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\x73\x74\141\164\165\x73"], "\123\x55\103\103\105\123\x53") == 0) {
            goto Hc;
        }
        update_option("\x6d\x6f\137\x73\x61\155\x6c\137\x6d\x65\x73\163\141\147\145", "\124\x68\145\162\x65\x20\167\x61\163\40\x61\156\x20\x65\162\x72\157\x72\x20\151\156\x20\x73\145\156\144\x69\156\x67\40\145\155\x61\151\154\x2e\x20\x50\154\x65\141\163\x65\x20\x63\154\151\x63\x6b\x20\157\x6e\x20\x52\x65\163\145\x6e\144\x20\117\x54\120\x20\x74\157\40\164\162\171\40\141\147\141\151\x6e\x2e");
        update_option("\155\157\137\163\141\155\154\137\162\145\x67\151\x73\x74\162\x61\164\x69\157\156\137\x73\164\x61\164\x75\163", "\x4d\x4f\x5f\117\x54\x50\137\x44\x45\114\x49\x56\105\x52\105\x44\x5f\x46\101\111\114\125\122\105\137\105\115\x41\x49\x4c");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto vW;
        Hc:
        update_option("\155\157\x5f\163\141\x6d\x6c\137\155\x65\x73\163\141\x67\x65", "\40\x41\40\157\156\145\x20\x74\x69\x6d\145\40\160\x61\163\163\x63\x6f\144\x65\x20\151\163\40\163\x65\156\x74\x20\x74\157\x20" . get_option("\155\x6f\x5f\x73\141\x6d\x6c\x5f\x61\144\x6d\151\156\137\145\155\x61\151\154") . "\40\x61\x67\x61\x69\x6e\56\x20\120\x6c\145\141\x73\145\40\x63\x68\145\143\x6b\40\151\x66\x20\171\157\165\40\x67\157\164\x20\x74\x68\145\40\157\164\x70\40\141\x6e\144\40\145\x6e\x74\145\x72\x20\151\164\40\150\x65\x72\145\x2e");
        update_option("\155\157\x5f\x73\x61\155\x6c\x5f\x74\x72\141\x6e\x73\141\x63\x74\x69\157\x6e\111\x64", $qi["\x74\x78\111\144"]);
        update_option("\x6d\x6f\137\163\141\155\154\x5f\162\x65\147\151\x73\x74\x72\x61\164\x69\157\x6e\x5f\163\x74\141\x74\x75\x73", "\x4d\x4f\137\x4f\124\120\x5f\x44\105\x4c\111\126\105\x52\x45\104\137\x53\x55\103\x43\x45\x53\123\x5f\105\x4d\x41\111\x4c");
        SAMLSPUtilities::mo_saml_show_success_message();
        vW:
        goto ij;
        NP:
        if (mo_saml_is_extension_installed("\143\x75\x72\x6c")) {
            goto tx;
        }
        update_option("\x6d\x6f\x5f\163\x61\x6d\154\x5f\155\x65\x73\x73\x61\x67\x65", "\x45\x52\x52\x4f\x52\72\x20\x50\110\x50\x20\x63\125\x52\x4c\x20\145\170\x74\145\156\x73\151\157\x6e\x20\x69\x73\40\156\x6f\x74\x20\x69\156\x73\164\x61\x6c\154\x65\x64\x20\x6f\162\40\144\151\x73\141\x62\x6c\145\144\x2e\40\122\145\163\x65\156\x64\x20\x4f\x54\120\x20\146\141\x69\154\x65\x64\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        tx:
        $jj = get_option("\x6d\x6f\x5f\x73\141\155\154\x5f\x61\x64\155\151\156\137\x70\150\157\156\145");
        $J8 = new CustomerSaml();
        $qi = $J8->send_otp_token('', $jj, false, true);
        if ($qi) {
            goto og;
        }
        return;
        og:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\163\x74\x61\164\165\x73"], "\123\125\103\103\x45\123\x53") == 0) {
            goto CD;
        }
        update_option("\155\157\x5f\163\141\x6d\154\x5f\155\x65\x73\163\141\x67\x65", "\124\150\145\162\x65\x20\167\x61\163\40\x61\156\x20\145\162\x72\157\162\40\x69\156\40\x73\145\x6e\x64\x69\156\147\x20\x65\155\x61\x69\154\56\x20\120\154\x65\x61\163\x65\x20\x63\154\x69\x63\x6b\x20\x6f\156\40\x52\145\x73\145\156\144\x20\x4f\124\120\x20\x74\x6f\40\x74\x72\171\x20\141\x67\x61\x69\x6e\x2e");
        update_option("\x6d\157\x5f\x73\141\155\x6c\137\162\x65\x67\x69\x73\164\x72\x61\164\x69\x6f\x6e\137\163\164\141\164\x75\x73", "\x4d\117\x5f\117\124\x50\137\x44\x45\x4c\x49\x56\x45\122\105\x44\x5f\106\101\111\x4c\x55\122\x45\x5f\x50\x48\117\116\x45");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto m3;
        CD:
        update_option("\x6d\x6f\137\x73\141\x6d\154\x5f\x6d\145\163\163\141\x67\x65", "\x20\101\40\157\156\145\40\164\x69\155\x65\x20\160\141\x73\163\x63\x6f\x64\145\x20\151\x73\40\163\x65\x6e\164\x20\164\x6f\x20" . $jj . "\40\x61\x67\x61\x69\x6e\56\40\120\154\145\141\x73\x65\40\143\x68\x65\143\153\40\151\146\x20\x79\x6f\x75\40\x67\157\164\40\164\x68\145\x20\157\x74\x70\x20\x61\x6e\x64\x20\x65\156\164\x65\x72\x20\151\164\40\150\145\x72\145\x2e");
        update_option("\155\x6f\x5f\163\141\155\x6c\137\164\162\141\x6e\163\141\x63\164\151\157\x6e\111\144", $qi["\164\x78\x49\144"]);
        update_option("\155\x6f\x5f\x73\141\155\154\x5f\162\145\147\151\163\x74\162\x61\164\x69\157\156\x5f\x73\x74\141\x74\165\163", "\115\117\137\x4f\x54\120\x5f\104\x45\114\111\126\x45\x52\105\104\137\123\x55\103\x43\105\x53\x53\137\x50\110\117\116\x45");
        SAMLSPUtilities::mo_saml_show_success_message();
        m3:
        goto ij;
        gH:
        update_option("\155\x6f\x5f\163\x61\x6d\154\x5f\x72\x65\147\151\x73\164\162\x61\x74\x69\x6f\156\137\x73\x74\141\164\165\x73", '');
        update_option("\x6d\x6f\x5f\163\141\x6d\154\137\166\145\x72\151\146\x79\137\143\165\163\164\x6f\x6d\x65\162", '');
        delete_option("\x6d\157\137\163\x61\x6d\x6c\137\156\145\x77\137\x72\145\x67\x69\163\x74\162\141\164\x69\157\156");
        delete_option("\155\157\x5f\x73\x61\x6d\154\x5f\141\144\x6d\151\x6e\137\145\x6d\141\x69\x6c");
        delete_option("\155\x6f\137\163\141\x6d\154\137\141\x64\155\x69\x6e\137\x70\x68\x6f\x6e\x65");
        delete_site_option("\163\155\154\x5f\154\x6b");
        delete_site_option("\164\x5f\x73\151\x74\145\137\163\x74\141\x74\x75\163");
        delete_site_option("\x73\151\x74\x65\137\143\153\x5f\154");
        goto ij;
        jn:
        if (mo_saml_is_extension_installed("\143\165\162\x6c")) {
            goto wC;
        }
        update_option("\155\157\x5f\163\x61\x6d\154\x5f\x6d\145\x73\163\x61\x67\x65", "\x45\x52\x52\x4f\122\72\40\120\110\120\40\x63\125\122\x4c\x20\145\170\x74\145\156\x73\x69\157\x6e\x20\151\163\40\156\x6f\164\x20\x69\x6e\163\x74\141\154\x6c\x65\144\40\x6f\162\40\144\x69\x73\x61\142\x6c\x65\144\x2e\x20\x52\x65\x73\145\x6e\x64\x20\x4f\x54\x50\x20\146\141\x69\x6c\x65\144\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        wC:
        $jj = sanitize_text_field($_POST["\160\150\157\156\145"]);
        $jj = str_replace("\x20", '', $jj);
        $jj = str_replace("\55", '', $jj);
        update_option("\155\x6f\x5f\x73\x61\155\x6c\x5f\x61\x64\155\x69\156\x5f\x70\x68\x6f\x6e\x65", $jj);
        $J8 = new CustomerSaml();
        $qi = $J8->send_otp_token('', $jj, false, true);
        if ($qi) {
            goto VO;
        }
        return;
        VO:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\x73\164\141\164\165\163"], "\123\125\x43\103\105\x53\123") == 0) {
            goto CM;
        }
        update_option("\155\157\137\x73\141\155\154\x5f\155\145\163\163\141\x67\x65", "\x54\x68\145\x72\x65\40\x77\141\163\x20\141\x6e\x20\145\x72\x72\157\x72\40\x69\x6e\x20\163\x65\x6e\x64\151\156\147\40\x53\115\123\56\40\x50\x6c\x65\141\x73\145\40\143\x6c\x69\143\153\x20\x6f\156\40\122\x65\x73\145\156\x64\x20\x4f\x54\x50\x20\164\157\x20\164\162\x79\x20\x61\x67\x61\151\x6e\56");
        update_option("\x6d\x6f\137\x73\x61\x6d\154\137\x72\x65\147\151\x73\164\162\x61\164\x69\157\156\x5f\163\164\x61\164\165\163", "\115\117\x5f\117\x54\120\137\x44\105\114\x49\126\105\122\x45\104\137\106\x41\x49\x4c\125\122\x45\137\120\x48\117\x4e\x45");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto f7;
        CM:
        update_option("\x6d\157\x5f\163\x61\x6d\x6c\137\x6d\145\x73\163\141\x67\145", "\x20\x41\40\x6f\156\145\40\164\151\155\x65\x20\x70\x61\163\163\143\x6f\x64\x65\40\151\x73\x20\x73\145\156\164\x20\x74\157\x20" . get_option("\x6d\x6f\x5f\x73\141\x6d\154\137\x61\144\155\x69\x6e\137\160\150\x6f\x6e\145") . "\x2e\x20\120\x6c\145\x61\x73\145\40\145\156\164\145\162\40\x74\150\145\40\x6f\x74\160\40\150\x65\x72\145\40\164\157\40\166\145\162\x69\x66\x79\40\x79\x6f\x75\162\40\x65\155\141\151\x6c\x2e");
        update_option("\155\157\137\x73\141\x6d\154\x5f\x74\x72\141\x6e\163\141\x63\164\151\157\156\x49\144", $qi["\164\x78\x49\x64"]);
        update_option("\x6d\157\137\x73\x61\155\154\137\x72\x65\147\151\x73\x74\162\x61\164\x69\x6f\x6e\x5f\x73\x74\141\x74\x75\x73", "\115\x4f\137\x4f\124\120\137\104\x45\x4c\111\x56\105\x52\105\104\137\x53\125\103\103\105\123\123\137\x50\x48\117\x4e\105");
        SAMLSPUtilities::mo_saml_show_success_message();
        f7:
        goto ij;
        aN:
        if (mo_saml_is_sp_configured()) {
            goto fl;
        }
        update_option("\x6d\157\x5f\163\141\x6d\154\137\x6d\x65\x73\163\x61\x67\145", "\x50\154\145\x61\163\145\x20\x63\x6f\x6d\x70\154\x65\164\145\x20" . addLink("\x53\145\x72\166\x69\143\x65\x20\120\162\157\x76\151\144\x65\162", SAMLSPUtilities::mo_saml_add_query_arg(array("\x74\141\x62" => "\163\141\x76\x65"), $_SERVER["\122\105\x51\125\105\123\124\x5f\x55\x52\x49"])) . "\40\143\x6f\x6e\x66\151\147\165\x72\x61\x74\151\x6f\x6e\40\x66\151\x72\x73\x74\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto F1;
        fl:
        if (isset($_POST["\155\x6f\137\x73\x61\x6d\154\137\162\145\x67\x69\163\164\x65\162\x65\x64\x5f\x6f\x6e\x6c\x79\x5f\141\143\143\x65\163\x73"])) {
            goto Sx;
        }
        $RA = "\x66\141\154\163\145";
        goto ir;
        Sx:
        $RA = sanitize_text_field($_POST["\155\x6f\137\x73\141\155\x6c\x5f\x72\x65\147\151\x73\164\145\162\145\144\x5f\157\x6e\x6c\171\x5f\141\143\x63\x65\x73\x73"]);
        ir:
        if ($RA == "\x74\162\x75\x65") {
            goto cb;
        }
        update_option("\x6d\157\137\x73\141\155\x6c\137\x72\145\147\x69\163\164\x65\162\x65\144\137\x6f\156\x6c\x79\137\x61\x63\x63\145\163\163", "\146\x61\154\163\x65");
        goto Nx;
        cb:
        update_option("\x6d\157\137\x73\141\155\x6c\x5f\x72\x65\x67\x69\163\164\x65\x72\145\x64\x5f\x6f\x6e\x6c\171\137\141\143\x63\145\163\163", "\x74\x72\x75\145");
        Nx:
        update_option("\155\157\137\x73\x61\x6d\154\x5f\x6d\x65\x73\163\x61\147\145", "\123\151\x67\156\x20\x69\156\x20\x6f\x70\x74\151\157\156\x73\40\x75\160\144\x61\164\x65\144\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        F1:
        goto ij;
        Sg:
        if (mo_saml_is_sp_configured()) {
            goto dX;
        }
        update_option("\x6d\x6f\137\x73\x61\x6d\x6c\137\x6d\145\163\x73\141\x67\145", "\120\154\x65\141\x73\145\x20\x63\157\155\x70\154\x65\164\x65\40" . addLink("\123\145\x72\166\151\143\x65\x20\120\162\157\166\151\x64\145\x72", SAMLSPUtilities::mo_saml_add_query_arg(array("\164\x61\x62" => "\163\141\166\145"), $_SERVER["\122\105\x51\125\x45\x53\x54\137\125\122\x49"])) . "\40\143\157\156\x66\x69\x67\x75\162\x61\x74\151\x6f\x6e\40\x66\151\162\x73\x74\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto vl;
        dX:
        if (isset($_POST["\x6d\x6f\x5f\163\x61\x6d\154\x5f\x66\x6f\162\x63\145\x5f\x61\x75\x74\150\145\156\x74\x69\x63\x61\x74\151\x6f\x6e"])) {
            goto jY;
        }
        $RA = "\x66\x61\x6c\163\145";
        goto SL;
        jY:
        $RA = sanitize_text_field($_POST["\x6d\x6f\x5f\163\x61\155\x6c\x5f\146\x6f\x72\143\x65\x5f\141\x75\x74\x68\145\x6e\164\151\x63\141\x74\x69\157\x6e"]);
        SL:
        if ($RA == "\164\162\x75\145") {
            goto Qo;
        }
        update_option("\155\157\137\x73\x61\x6d\x6c\x5f\146\x6f\x72\143\145\x5f\x61\x75\x74\150\145\156\x74\151\143\x61\x74\151\x6f\x6e", "\x66\x61\154\x73\x65");
        goto bu;
        Qo:
        update_option("\155\157\137\x73\x61\x6d\154\137\x66\x6f\x72\143\x65\x5f\x61\x75\164\x68\x65\156\x74\151\x63\141\x74\151\157\x6e", "\x74\162\165\145");
        bu:
        update_option("\155\x6f\x5f\x73\141\x6d\154\x5f\155\145\x73\x73\141\147\x65", "\123\151\147\156\x20\x69\x6e\40\157\160\164\x69\157\x6e\x73\40\x75\160\x64\141\x74\145\144\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        vl:
        goto ij;
        Kt:
        if (mo_saml_is_sp_configured()) {
            goto FA;
        }
        update_option("\155\157\137\163\x61\155\x6c\x5f\x6d\145\163\163\x61\147\145", "\x50\x6c\145\141\x73\x65\40\143\x6f\155\160\154\x65\164\145\x20" . addLink("\x53\x65\x72\x76\x69\143\x65\x20\x50\x72\x6f\166\x69\144\145\162", SAMLSPUtilities::mo_saml_add_query_arg(array("\x74\141\x62" => "\163\141\x76\145"), $_SERVER["\x52\105\x51\125\105\x53\124\x5f\x55\122\x49"])) . "\x20\x63\157\156\x66\151\147\x75\x72\141\164\151\157\x6e\40\146\x69\162\163\x74\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto mK;
        FA:
        if (isset($_POST["\x6d\x6f\x5f\x73\x61\x6d\x6c\x5f\x65\x6e\x61\x62\154\145\137\162\163\163\137\x61\143\143\145\163\163"])) {
            goto ya;
        }
        $Yu = false;
        goto C2;
        ya:
        $Yu = sanitize_text_field($_POST["\x6d\x6f\137\163\x61\155\154\x5f\145\156\x61\x62\154\145\137\162\x73\163\x5f\x61\143\143\145\163\163"]);
        C2:
        if ($Yu == "\164\162\165\145") {
            goto sb;
        }
        update_option("\x6d\x6f\x5f\x73\141\155\x6c\137\145\x6e\141\142\154\x65\x5f\x72\x73\x73\x5f\x61\x63\143\x65\x73\163", "\x66\141\154\163\145");
        goto nf;
        sb:
        update_option("\155\x6f\137\x73\x61\x6d\x6c\x5f\x65\x6e\141\x62\154\145\137\162\x73\x73\137\x61\143\x63\145\x73\x73", "\x74\162\165\145");
        nf:
        update_option("\155\x6f\x5f\x73\x61\x6d\154\137\x6d\145\x73\x73\141\147\x65", "\122\x53\123\40\106\145\x65\x64\40\x6f\160\x74\151\157\156\x20\165\x70\144\141\x74\x65\144\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        mK:
        goto ij;
        qz:
        if (mo_saml_is_sp_configured()) {
            goto NR;
        }
        update_option("\155\x6f\x5f\x73\141\155\154\x5f\x6d\145\x73\163\141\147\145", "\120\x6c\x65\x61\x73\145\40\x63\x6f\155\x70\154\x65\x74\145\40" . addLink("\x53\x65\162\x76\151\x63\x65\40\120\x72\x6f\166\151\x64\x65\x72", SAMLSPUtilities::mo_saml_add_query_arg(array("\x74\141\x62" => "\x73\x61\166\x65"), $_SERVER["\x52\105\121\125\x45\x53\x54\x5f\x55\x52\x49"])) . "\40\143\x6f\x6e\x66\x69\x67\x75\162\141\x74\151\x6f\156\x20\146\x69\x72\163\164\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto rW;
        NR:
        if (isset($_POST["\155\157\137\x73\x61\155\154\137\145\156\141\x62\x6c\x65\x5f\x6c\x6f\147\151\156\137\162\145\144\151\162\x65\143\x74"])) {
            goto kf;
        }
        $RA = "\146\x61\154\x73\145";
        goto W8;
        kf:
        $RA = sanitize_text_field($_POST["\155\x6f\137\163\141\x6d\154\137\x65\x6e\x61\142\x6c\x65\x5f\154\157\147\x69\156\x5f\162\145\x64\151\x72\145\143\164"]);
        W8:
        if ($RA == "\x74\x72\165\x65") {
            goto pf;
        }
        update_option("\x6d\x6f\137\163\x61\x6d\154\x5f\x65\156\x61\142\154\x65\x5f\154\x6f\147\151\x6e\137\x72\x65\x64\151\x72\x65\143\x74", "\x66\141\x6c\x73\x65");
        update_option("\x6d\x6f\x5f\x73\141\x6d\x6c\137\141\154\x6c\157\167\137\x77\x70\x5f\163\x69\x67\156\x69\156", "\106\141\x6c\163\x65");
        goto aY;
        pf:
        update_option("\155\x6f\137\x73\x61\155\x6c\137\x65\156\141\142\154\x65\x5f\x6c\x6f\147\151\x6e\x5f\162\145\x64\151\x72\x65\143\x74", "\164\162\x75\145");
        update_option("\155\157\137\163\x61\155\x6c\x5f\x61\154\x6c\x6f\167\137\x77\x70\137\x73\151\x67\156\151\156", "\164\x72\x75\x65");
        aY:
        update_option("\x6d\x6f\137\163\141\155\x6c\137\155\145\163\163\x61\147\x65", "\x53\151\x67\156\40\151\x6e\40\157\160\164\151\x6f\156\x73\x20\165\x70\144\x61\x74\x65\144\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        rW:
        goto ij;
        EM:
        $Ld = "\146\141\154\163\x65";
        if (isset($_POST["\x6d\157\x5f\x73\141\x6d\x6c\137\x61\154\154\157\167\x5f\167\x70\137\x73\151\147\156\151\x6e"])) {
            goto Mo;
        }
        $q9 = "\146\x61\x6c\163\x65";
        goto dr;
        Mo:
        $q9 = sanitize_text_field($_POST["\x6d\157\137\x73\141\x6d\x6c\x5f\141\x6c\x6c\x6f\x77\137\167\160\137\x73\x69\x67\156\x69\x6e"]);
        dr:
        if ($q9 == "\164\162\x75\145") {
            goto Gz;
        }
        update_option("\155\157\137\163\141\x6d\154\137\x61\x6c\x6c\157\167\137\167\x70\137\x73\x69\147\x6e\x69\156", "\106\x61\154\163\145");
        goto r4;
        Gz:
        update_option("\x6d\157\x5f\163\x61\155\154\x5f\x61\154\x6c\157\x77\x5f\x77\160\137\x73\151\x67\156\151\156", "\x74\162\x75\145");
        r4:
        if (!isset($_POST["\155\157\x5f\x73\141\155\x6c\x5f\142\141\x63\153\x64\x6f\x6f\162\137\x75\162\154"])) {
            goto S7;
        }
        $Ld = sanitize_text_field(trim($_POST["\x6d\x6f\137\163\141\x6d\154\137\x62\141\x63\153\144\x6f\157\162\137\x75\x72\x6c"]));
        S7:
        update_option("\155\157\x5f\163\x61\x6d\154\137\142\141\x63\x6b\x64\157\157\x72\137\x75\x72\x6c", $Ld);
        update_option("\x6d\x6f\137\x73\141\155\154\137\x6d\145\x73\x73\x61\147\x65", "\123\x69\147\156\40\111\156\40\x73\x65\x74\164\x69\x6e\147\163\x20\x75\x70\144\141\x74\145\x64\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        goto ij;
        Dy:
        if (mo_saml_is_extension_installed("\x63\165\162\x6c")) {
            goto oh;
        }
        update_option("\x6d\157\x5f\163\x61\x6d\x6c\137\155\x65\x73\163\141\147\x65", "\x45\x52\122\x4f\122\72\40\x50\x48\x50\40\143\x55\x52\x4c\40\145\170\164\145\x6e\163\151\157\x6e\x20\151\x73\40\x6e\157\164\x20\x69\156\163\164\x61\154\x6c\x65\x64\x20\157\x72\x20\x64\x69\x73\141\142\x6c\145\144\x2e\x20\x52\145\163\x65\x6e\x64\40\117\124\x50\40\x66\x61\x69\154\145\144\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        oh:
        $Ja = get_option("\x6d\157\137\163\x61\155\154\137\141\x64\155\x69\156\x5f\x65\155\x61\151\x6c");
        $J8 = new Customersaml();
        $qi = $J8->mo_saml_forgot_password($Ja);
        if ($qi) {
            goto vw;
        }
        return;
        vw:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\x73\164\x61\x74\x75\163"], "\123\125\103\x43\105\x53\x53") == 0) {
            goto cr;
        }
        update_option("\x6d\x6f\x5f\163\141\x6d\x6c\x5f\x6d\x65\163\x73\141\147\x65", "\x41\x6e\x20\145\162\x72\x6f\162\40\x6f\x63\x63\165\x72\145\144\40\167\150\151\154\x65\x20\160\162\x6f\x63\145\163\163\x69\x6e\x67\40\x79\x6f\165\162\40\x72\x65\161\x75\x65\x73\164\x2e\40\x50\x6c\x65\x61\163\145\x20\x54\162\x79\x20\141\x67\141\x69\156\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto o0;
        cr:
        update_option("\x6d\157\x5f\x73\141\155\x6c\x5f\155\145\163\x73\141\147\x65", "\131\157\165\x72\x20\160\x61\163\x73\167\157\x72\x64\x20\x68\x61\163\40\x62\x65\145\156\40\x72\x65\163\x65\164\x20\163\165\143\143\145\163\x73\146\x75\154\x6c\x79\56\40\x50\154\145\x61\163\x65\x20\x65\156\164\x65\x72\x20\164\x68\145\40\156\x65\x77\40\160\141\x73\163\167\x6f\x72\144\x20\163\x65\x6e\164\40\164\x6f\x20" . $Ja . "\x2e");
        SAMLSPUtilities::mo_saml_show_success_message();
        o0:
        goto ij;
        Pn:
        if (mo_saml_is_extension_installed("\x63\x75\x72\x6c")) {
            goto Zg;
        }
        update_option("\155\x6f\137\x73\x61\155\154\137\155\x65\x73\163\x61\x67\x65", "\x45\x52\x52\x4f\122\72\x20\x50\x48\x50\x20\143\x55\x52\114\40\x65\170\x74\x65\156\163\151\x6f\x6e\40\151\163\40\156\157\x74\40\x69\x6e\x73\x74\x61\154\x6c\145\144\x20\157\162\40\144\151\163\x61\142\x6c\145\144\x2e\40\114\157\x67\151\156\x20\x66\141\x69\x6c\x65\x64\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        Zg:
        $Ja = '';
        $mP = '';
        if ($this->mo_saml_check_empty_or_null($_POST["\145\155\141\x69\154"]) || $this->mo_saml_check_empty_or_null($_POST["\160\141\163\x73\167\157\162\144"])) {
            goto oO;
        }
        $Ja = sanitize_email($_POST["\145\x6d\x61\x69\154"]);
        $mP = stripslashes(strip_tags($_POST["\160\x61\x73\163\x77\x6f\162\144"]));
        goto uJ;
        oO:
        update_option("\x6d\x6f\x5f\163\x61\155\154\137\155\x65\163\163\x61\147\145", "\101\154\154\40\x74\x68\x65\x20\x66\x69\145\154\144\x73\x20\141\162\145\40\162\x65\x71\165\x69\162\145\144\x2e\40\x50\x6c\x65\141\x73\x65\x20\x65\x6e\164\x65\162\x20\166\141\x6c\x69\144\40\145\156\164\162\151\145\163\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        uJ:
        update_option("\155\x6f\x5f\x73\141\155\154\x5f\141\144\x6d\x69\156\137\x65\155\x61\151\154", $Ja);
        update_option("\x6d\x6f\137\163\141\x6d\154\137\141\144\155\151\156\x5f\160\x61\163\163\167\157\x72\144", $mP);
        $J8 = new Customersaml();
        $qi = $J8->get_customer_key();
        if ($qi) {
            goto ch;
        }
        return;
        ch:
        $ml = json_decode($qi, true);
        if (json_last_error() == JSON_ERROR_NONE) {
            goto zb;
        }
        update_option("\155\x6f\x5f\x73\x61\x6d\154\137\x6d\x65\163\163\141\x67\x65", "\x49\x6e\166\x61\x6c\151\144\x20\x75\163\x65\x72\156\x61\155\x65\x20\157\x72\x20\x70\141\x73\x73\167\x6f\162\144\x2e\40\120\154\x65\x61\x73\145\x20\x74\x72\x79\x20\141\147\x61\151\x6e\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto jO;
        zb:
        update_option("\155\157\137\x73\141\155\154\137\x61\x64\155\151\156\x5f\143\165\x73\164\157\155\x65\x72\x5f\153\x65\171", $ml["\151\x64"]);
        update_option("\155\157\x5f\x73\141\155\154\x5f\141\144\155\x69\x6e\137\141\x70\151\x5f\153\x65\x79", $ml["\x61\160\x69\x4b\145\171"]);
        update_option("\x6d\x6f\x5f\x73\x61\x6d\x6c\x5f\x63\165\163\x74\x6f\155\145\x72\137\x74\x6f\153\x65\156", $ml["\164\157\153\145\156"]);
        if (empty($ml["\x70\150\157\x6e\x65"])) {
            goto sx;
        }
        update_option("\155\x6f\137\163\x61\x6d\x6c\x5f\141\144\155\151\x6e\x5f\x70\x68\157\156\145", $ml["\x70\150\x6f\x6e\x65"]);
        sx:
        update_option("\155\157\x5f\x73\x61\155\154\137\141\144\x6d\151\x6e\137\x70\x61\x73\163\x77\x6f\162\144", '');
        update_option("\155\x6f\137\x73\141\155\x6c\137\155\145\x73\x73\x61\147\145", "\103\165\163\x74\157\x6d\145\x72\40\162\x65\164\x72\x69\145\x76\145\x64\x20\163\x75\x63\x63\145\163\x73\x66\x75\154\154\171");
        update_option("\x6d\x6f\137\x73\x61\x6d\x6c\137\x72\145\x67\x69\x73\x74\x72\141\164\x69\x6f\x6e\137\x73\x74\x61\164\165\163", "\x45\x78\x69\163\164\151\156\x67\40\125\163\145\x72");
        delete_option("\x6d\x6f\137\163\141\x6d\x6c\137\166\x65\x72\151\x66\x79\x5f\x63\x75\x73\x74\157\x6d\x65\162");
        if (get_option("\163\x6d\154\137\154\x6b")) {
            goto jd;
        }
        SAMLSPUtilities::mo_saml_show_success_message();
        goto Pa;
        jd:
        $CD = get_option("\155\157\x5f\x73\141\155\154\137\143\165\x73\164\157\x6d\x65\x72\137\164\x6f\153\145\156");
        $AR = AESEncryption::decrypt_data(get_option("\x73\155\154\137\x6c\x6b"), $CD);
        $qi = $J8->mo_saml_vl($AR, false);
        if ($qi) {
            goto SR;
        }
        return;
        SR:
        $qi = json_decode($qi, true);
        update_option("\x76\x6c\137\143\150\x65\143\153\x5f\x74", time());
        if (!empty($qi) && is_array($qi) && array_key_exists("\x73\x74\141\164\165\x73", $qi) && strcasecmp($qi["\163\164\x61\x74\x75\163"], "\x53\x55\103\x43\x45\123\123") == 0) {
            goto jJ;
        }
        update_option("\155\x6f\137\163\141\x6d\154\137\155\x65\x73\x73\141\147\145", "\x4c\151\143\145\x6e\x73\x65\40\153\x65\171\x20\146\157\x72\40\x74\x68\x69\x73\x20\x69\x6e\163\x74\x61\156\x63\145\40\x69\x73\40\151\156\143\x6f\162\x72\x65\x63\x74\x2e\40\115\141\x6b\145\40\163\x75\162\145\40\x79\x6f\x75\x20\x68\x61\166\x65\x20\x6e\157\x74\40\164\141\155\160\x65\162\x65\144\40\167\x69\x74\150\40\151\164\40\x61\164\x20\x61\154\x6c\56\40\x50\154\x65\141\x73\x65\x20\145\x6e\x74\x65\x72\40\141\x20\x76\141\x6c\x69\x64\x20\x6c\151\143\x65\x6e\163\x65\40\x6b\145\x79\x2e");
        delete_option("\163\155\x6c\x5f\x6c\x6b");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto cX;
        jJ:
        $An = plugin_dir_path(__FILE__);
        $ba = home_url();
        $ba = trim($ba, "\57");
        if (preg_match("\43\136\150\x74\x74\x70\x28\163\x29\77\x3a\x2f\x2f\x23", $ba)) {
            goto LZ;
        }
        $ba = "\x68\164\x74\160\72\x2f\x2f" . $ba;
        LZ:
        $KQ = parse_url($ba);
        $Nz = preg_replace("\57\x5e\x77\x77\x77\x5c\56\57", '', $KQ["\x68\157\x73\164"]);
        $e2 = wp_upload_dir();
        $cM = $Nz . "\x2d" . $e2["\142\x61\163\145\x64\x69\x72"];
        $n9 = hash_hmac("\163\150\x61\x32\65\66", $cM, "\x34\x44\x48\x66\x6a\x67\x66\x6a\141\x73\156\x64\x66\163\x61\152\x66\x48\x47\x4a");
        $o0 = $this->djkasjdksa();
        $Xo = round(strlen($o0) / rand(2, 20));
        $o0 = substr_replace($o0, $n9, $Xo, 0);
        $vE = base64_decode($o0);
        if (is_writable($An . "\154\x69\x63\145\x6e\163\145")) {
            goto dl;
        }
        $o0 = str_rot13($o0);
        $vX = "\142\107\116\x6b\x61\155\164\150\x63\x32\x70\153\x61\63\x4e\150\x59\62\167\75";
        $bv = base64_decode($vX);
        update_option($bv, $o0);
        goto Vt;
        dl:
        file_put_contents($An . "\154\151\143\145\156\x73\145", $vE);
        Vt:
        update_option("\154\x63\x77\x72\x74\154\x66\163\141\x6d\154", true);
        SAMLSPUtilities::mo_saml_show_success_message();
        cX:
        Pa:
        jO:
        update_option("\x6d\x6f\x5f\163\x61\155\154\x5f\x61\144\155\151\156\x5f\160\x61\163\163\167\x6f\162\x64", '');
        ij:
        if (!self::mo_check_option_admin_referer("\x6d\157\x5f\163\141\155\x6c\137\146\x72\x65\145\x5f\x74\162\151\141\x6c")) {
            goto Zf;
        }
        if (decryptSamlElement()) {
            goto JQ;
        }
        $AR = postResponse();
        $J8 = new Customersaml();
        $qi = $J8->mo_saml_vl($AR, false);
        if ($qi) {
            goto Uq;
        }
        return;
        Uq:
        $qi = json_decode($qi, true);
        if (strcasecmp($qi["\163\164\x61\x74\x75\x73"], "\x53\125\103\103\x45\123\123") == 0) {
            goto mR;
        }
        if (strcasecmp($qi["\163\164\141\x74\165\x73"], "\x46\x41\111\114\x45\x44") == 0) {
            goto fg;
        }
        update_option("\x6d\x6f\137\x73\x61\155\x6c\x5f\155\x65\163\163\x61\x67\145", "\x41\x6e\x20\x65\162\162\157\x72\x20\157\143\143\165\162\145\x64\40\167\150\151\x6c\x65\x20\x70\x72\x6f\x63\x65\163\x73\151\x6e\147\40\x79\157\x75\162\x20\x72\x65\161\165\x65\163\x74\56\x20\120\x6c\145\x61\163\145\40\124\x72\x79\x20\141\147\141\x69\156\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto ND;
        mR:
        $CD = get_option("\155\157\x5f\163\x61\155\x6c\137\x63\x75\163\x74\157\x6d\x65\162\137\x74\157\153\145\156");
        $CD = get_option("\x6d\157\x5f\163\141\x6d\154\137\x63\x75\x73\164\x6f\155\x65\162\137\x74\157\153\x65\156");
        update_option("\164\x5f\x73\151\164\x65\137\x73\x74\x61\164\x75\x73", AESEncryption::encrypt_data("\164\162\165\x65", $CD));
        update_option("\155\x6f\137\163\x61\155\154\137\x6d\145\x73\x73\x61\x67\145", "\x59\157\165\x72\x20\x35\x20\x64\x61\171\x73\40\124\x52\111\101\x4c\40\x69\163\40\141\x63\x74\151\x76\x61\x74\145\x64\56\40\x59\x6f\165\40\143\x61\x6e\x20\x6e\157\167\40\x73\145\164\165\x70\40\164\x68\145\x20\160\x6c\165\147\x69\x6e\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        goto ND;
        fg:
        update_option("\155\157\x5f\163\141\155\x6c\137\155\145\x73\x73\x61\x67\145", "\124\x68\145\162\145\40\x77\x61\x73\40\x61\x6e\40\145\x72\162\x6f\162\40\x61\143\x74\151\166\x61\x74\151\x6e\x67\40\171\157\x75\162\40\124\122\111\x41\x4c\x20\166\145\162\163\x69\157\156\56\40\x50\154\145\x61\x73\145\x20\x63\x6f\156\x74\141\143\164\40\163\x61\x6d\154\163\165\160\x70\x6f\162\x74\x40\x78\145\x63\165\x72\x69\x66\x79\x2e\x63\157\155\40\146\157\x72\x20\x67\x65\x74\x74\x69\x6e\147\x20\x6e\x65\167\x20\154\151\x63\145\x6e\x73\145\x20\x66\x6f\x72\x20\164\x72\151\x61\154\x20\x76\x65\x72\163\151\x6f\x6e\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        ND:
        goto Vx;
        JQ:
        update_option("\155\x6f\x5f\163\x61\x6d\x6c\137\155\x65\x73\163\x61\x67\x65", "\124\x68\x65\x72\145\40\x77\x61\163\x20\x61\156\40\145\162\162\157\162\x20\x61\143\164\151\x76\x61\x74\x69\156\x67\40\x79\157\x75\x72\40\124\122\111\x41\114\40\x76\x65\x72\163\151\x6f\156\x2e\40\x45\151\164\150\x65\162\40\x79\x6f\x75\x72\40\164\x72\151\141\154\x20\x70\x65\x72\x69\x6f\x64\x20\x69\163\x20\145\x78\160\151\x72\145\x64\40\x6f\x72\40\x79\157\165\x20\141\x72\145\40\165\163\151\156\x67\x20\167\162\x6f\x6e\147\x20\x74\x72\151\141\x6c\40\x76\145\x72\163\151\157\x6e\56\x20\120\154\x65\x61\x73\145\x20\143\157\156\x74\x61\143\164\x20\163\x61\155\154\x73\x75\x70\160\157\x72\x74\x40\170\145\143\165\162\x69\146\171\56\x63\x6f\155\x20\x66\x6f\162\40\147\x65\x74\164\151\x6e\147\40\x6e\x65\167\x20\x6c\x69\x63\145\x6e\163\x65\40\x66\157\162\x20\x74\x72\151\141\154\40\166\x65\x72\163\x69\x6f\156\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        Vx:
        Zf:
        if (!self::mo_check_option_admin_referer("\x6d\157\137\x73\x61\x6d\x6c\x5f\x63\x68\145\143\x6b\x5f\154\151\x63\x65\156\163\145")) {
            goto Ex;
        }
        $J8 = new Customersaml();
        $qi = $J8->check_customer_ln();
        if ($qi) {
            goto kc;
        }
        return;
        kc:
        $qi = json_decode($qi, true);
        update_option("\x76\154\x5f\x63\150\145\143\x6b\137\x74", time());
        if (strcasecmp($qi["\x73\x74\141\164\165\x73"], "\123\125\x43\x43\x45\x53\x53") == 0) {
            goto X2;
        }
        $CD = get_option("\x6d\157\137\x73\141\155\x6c\137\x63\165\163\164\157\155\x65\x72\137\x74\157\153\145\x6e");
        update_option("\163\151\x74\x65\x5f\x63\x6b\x5f\x6c", AESEncryption::encrypt_data("\x66\141\154\163\145", $CD));
        $IO = mo_options_plugin_constants::PRICING_URL;
        update_option("\155\157\137\163\x61\x6d\154\x5f\x6d\x65\163\x73\141\x67\x65", "\x59\157\165\x20\150\x61\166\x65\40\x6e\157\164\40\165\x70\147\x72\x61\x64\x65\x64\x20\171\x65\x74\x2e\40" . addLink("\103\x6c\151\x63\x6b\x20\x68\145\x72\145", $IO) . "\40\x74\157\x20\x75\160\x67\x72\141\x64\145\x20\x74\x6f\40\x70\162\x65\x6d\151\165\155\x20\166\145\x72\163\x69\x6f\156\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto TF;
        X2:
        if (!empty($qi["\154\x69\143\x65\156\163\x65\120\x6c\141\x6e"]) && !$this->mo_saml_check_empty_or_null($qi["\154\x69\143\145\156\163\145\120\x6c\x61\156"])) {
            goto lH;
        }
        $CD = get_option("\155\157\x5f\x73\141\155\154\x5f\x63\165\x73\164\x6f\155\x65\162\x5f\164\157\x6b\x65\x6e");
        update_option("\163\x69\164\x65\x5f\143\x6b\137\x6c", AESEncryption::encrypt_data("\x66\141\x6c\x73\145", $CD));
        $IO = mo_options_plugin_constants::PRICING_URL;
        update_option("\x6d\x6f\x5f\163\x61\155\x6c\x5f\155\145\163\163\141\147\x65", "\131\x6f\165\x20\x68\141\166\x65\40\156\157\164\40\165\x70\147\162\141\x64\x65\x64\40\x79\145\x74\x2e\x20" . addLink("\x43\x6c\151\x63\153\40\150\x65\162\x65", $IO) . "\40\x74\157\x20\165\160\x67\162\141\144\145\x20\164\x6f\40\160\x72\x65\155\151\x75\155\40\x76\145\162\x73\151\x6f\156\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto XS;
        lH:
        update_option("\155\x6f\137\163\x61\155\x6c\x5f\x6c\151\x63\x65\156\x73\x65\137\x6e\x61\155\x65", base64_encode($qi["\x6c\151\143\145\x6e\163\x65\120\x6c\141\156"]));
        $CD = get_option("\x6d\157\137\163\x61\155\154\x5f\143\x75\x73\164\157\x6d\x65\162\x5f\x74\157\153\x65\x6e");
        if (!(!empty($qi["\156\157\117\146\125\x73\145\162\163"]) && !$this->mo_saml_check_empty_or_null($qi["\156\157\117\x66\125\163\145\162\163"]))) {
            goto yz;
        }
        update_option("\155\x6f\137\x73\141\x6d\154\137\x75\163\162\x5f\154\155\164", AESEncryption::encrypt_data($qi["\156\157\117\x66\x55\x73\145\x72\x73"], $CD));
        yz:
        if (!(!empty($qi["\154\151\x63\145\156\x73\145\x45\170\x70\x69\x72\x79"]) && !$this->mo_saml_check_empty_or_null($qi["\154\x69\143\x65\x6e\163\x65\x45\170\160\151\162\171"]))) {
            goto AJ;
        }
        update_option("\155\x6f\x5f\163\141\x6d\x6c\x5f\x6c\x69\x63\145\x6e\x73\145\x5f\145\170\x70\x69\162\x79\x5f\144\141\x74\145", $this->mo_saml_parse_expiry_date($qi["\x6c\x69\x63\x65\156\163\x65\x45\170\160\x69\162\x79"]));
        AJ:
        update_option("\163\151\164\x65\137\143\x6b\137\154", AESEncryption::encrypt_data("\x74\x72\165\x65", $CD));
        $An = plugin_dir_path(__FILE__);
        $ba = home_url();
        $ba = trim($ba, "\57");
        if (preg_match("\43\x5e\x68\x74\x74\x70\50\x73\x29\77\x3a\x2f\57\43", $ba)) {
            goto E1;
        }
        $ba = "\150\164\164\x70\x3a\57\57" . $ba;
        E1:
        $KQ = parse_url($ba);
        $Nz = preg_replace("\57\x5e\x77\x77\167\134\x2e\x2f", '', $KQ["\x68\157\163\164"]);
        $e2 = wp_upload_dir();
        $cM = $Nz . "\55" . $e2["\x62\141\x73\145\144\151\162"];
        $n9 = hash_hmac("\163\x68\141\62\65\66", $cM, "\64\x44\x48\x66\x6a\x67\146\x6a\x61\x73\x6e\x64\146\163\141\152\x66\x48\x47\x4a");
        $o0 = $this->djkasjdksa();
        $Xo = round(strlen($o0) / rand(2, 20));
        $o0 = substr_replace($o0, $n9, $Xo, 0);
        $vE = base64_decode($o0);
        if (is_writable($An . "\154\x69\143\x65\x6e\163\x65")) {
            goto Ug;
        }
        $o0 = str_rot13($o0);
        $vX = "\x62\107\x4e\x6b\141\x6d\x74\x68\143\62\x70\153\x61\63\116\x68\x59\x32\167\x3d";
        $bv = base64_decode($vX);
        update_option($bv, $o0);
        goto ky;
        Ug:
        file_put_contents($An . "\154\151\143\x65\156\x73\x65", $vE);
        ky:
        update_option("\x6c\x63\x77\x72\x74\154\146\163\141\x6d\154", true);
        $IO = SAMLSPUtilities::mo_saml_add_query_arg(array("\164\141\x62" => "\147\145\x6e\x65\162\x61\x6c"), $_SERVER["\122\105\121\x55\x45\x53\x54\137\x55\122\x49"]);
        Mo_License_Service::refresh_license_expiry();
        update_option("\x6d\157\x5f\163\x61\155\154\137\x6d\145\163\x73\141\147\x65", "\x59\157\x75\40\x68\x61\166\145\x20\x73\x75\143\x63\145\163\163\146\x75\154\x6c\171\40\163\x79\x6e\x63\145\144\x20\x79\x6f\165\162\x20\x6c\151\143\145\x6e\163\x65\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        XS:
        TF:
        Ex:
        if (!self::mo_check_option_admin_referer("\155\x6f\x5f\x73\141\155\x6c\x5f\x72\x65\155\x6f\166\145\x5f\x61\x63\143\x6f\165\x6e\x74")) {
            goto yy;
        }
        $this->mo_sso_saml_deactivate();
        add_option("\155\x6f\137\x73\x61\x6d\x6c\137\x72\145\x67\151\163\x74\x72\x61\x74\151\x6f\156\137\163\164\141\164\165\163", "\162\145\155\157\166\145\x64\x5f\141\143\x63\x6f\x75\x6e\x74");
        $IO = SAMLSPUtilities::mo_saml_add_query_arg(array("\164\141\142" => "\154\x6f\147\x69\x6e"), $_SERVER["\122\105\121\125\105\123\124\x5f\x55\122\111"]);
        header("\114\157\143\x61\x74\x69\x6f\156\72\40" . $IO);
        yy:
        X4:
    }
    function create_customer()
    {
        $J8 = new CustomerSaml();
        $ml = $J8->create_customer();
        if ($ml) {
            goto Yb;
        }
        return;
        Yb:
        $ml = json_decode($ml, true);
        if (strcasecmp($ml["\163\x74\141\164\x75\x73"], "\103\125\123\x54\x4f\115\x45\x52\137\x55\123\x45\122\116\x41\x4d\x45\137\101\114\122\x45\x41\104\131\x5f\105\x58\111\x53\x54\123") == 0) {
            goto Fm;
        }
        if (strcasecmp($ml["\x73\x74\141\x74\x75\x73"], "\x53\x55\x43\x43\x45\123\x53") == 0) {
            goto Np;
        }
        goto BK;
        Fm:
        $this->get_current_customer();
        goto BK;
        Np:
        update_option("\155\157\137\163\x61\155\x6c\x5f\x61\x64\x6d\x69\156\x5f\143\x75\163\164\157\x6d\x65\162\137\x6b\x65\x79", $ml["\x69\x64"]);
        update_option("\x6d\157\137\163\x61\x6d\x6c\137\x61\144\x6d\151\156\x5f\x61\x70\151\137\153\x65\171", $ml["\141\160\x69\x4b\x65\x79"]);
        update_option("\x6d\x6f\x5f\x73\x61\x6d\154\x5f\143\x75\163\x74\x6f\155\145\162\137\164\x6f\153\145\156", $ml["\x74\x6f\153\145\156"]);
        update_option("\155\157\137\163\x61\155\154\x5f\x61\144\x6d\x69\x6e\x5f\160\x61\163\163\x77\157\162\x64", '');
        update_option("\x6d\157\137\163\x61\x6d\154\137\x6d\x65\x73\x73\141\x67\145", "\x54\x68\x61\x6e\x6b\x20\x79\157\x75\x20\146\157\162\x20\x72\x65\147\151\x73\164\x65\x72\x69\x6e\147\x20\x77\151\164\x68\x20\130\145\x63\x75\x72\151\146\x79\x2e");
        update_option("\155\x6f\x5f\163\x61\155\154\x5f\162\x65\147\151\163\x74\x72\141\x74\x69\x6f\x6e\x5f\x73\164\141\x74\x75\x73", '');
        delete_option("\155\157\x5f\163\x61\x6d\x6c\137\166\145\162\x69\x66\171\137\143\165\x73\164\x6f\155\x65\x72");
        delete_option("\x6d\157\x5f\x73\x61\155\154\x5f\x6e\x65\x77\137\x72\145\x67\x69\163\164\162\x61\164\x69\157\156");
        SAMLSPUtilities::mo_saml_show_success_message();
        BK:
        update_option("\155\x6f\137\x73\141\155\154\x5f\141\x64\155\x69\156\137\x70\141\x73\x73\167\x6f\162\x64", '');
    }
    function get_current_customer()
    {
        $J8 = new CustomerSaml();
        $qi = $J8->get_customer_key();
        if ($qi) {
            goto Wa;
        }
        return;
        Wa:
        $ml = json_decode($qi, true);
        if (json_last_error() == JSON_ERROR_NONE) {
            goto JC;
        }
        update_option("\155\x6f\137\163\141\x6d\154\137\155\145\x73\x73\141\147\x65", "\x59\x6f\165\x20\x61\154\162\x65\x61\x64\171\x20\x68\x61\x76\145\40\141\156\40\141\143\143\157\165\156\164\x20\x77\151\164\x68\40\155\x69\156\151\117\x72\x61\x6e\x67\x65\x2e\40\120\x6c\x65\141\x73\x65\x20\x65\x6e\x74\x65\162\x20\141\x20\166\x61\154\151\144\x20\160\x61\x73\163\x77\x6f\x72\x64\56");
        update_option("\x6d\157\x5f\163\x61\x6d\x6c\x5f\166\145\x72\151\x66\171\x5f\x63\165\163\164\157\155\145\x72", "\x74\x72\165\x65");
        delete_option("\x6d\x6f\137\163\x61\x6d\154\137\x6e\x65\167\x5f\162\x65\147\151\x73\164\x72\x61\164\x69\157\156");
        SAMLSPUtilities::mo_saml_show_error_message();
        goto Rx;
        JC:
        update_option("\x6d\x6f\137\x73\x61\x6d\x6c\137\141\x64\x6d\x69\x6e\x5f\143\x75\163\164\x6f\155\145\x72\x5f\153\x65\x79", $ml["\x69\x64"]);
        update_option("\x6d\x6f\x5f\163\141\155\154\137\141\x64\x6d\x69\156\x5f\141\x70\x69\x5f\x6b\145\171", $ml["\x61\x70\x69\113\x65\x79"]);
        update_option("\x6d\157\137\163\141\x6d\x6c\137\x63\x75\163\164\157\155\145\x72\x5f\x74\x6f\x6b\145\156", $ml["\x74\x6f\x6b\145\x6e"]);
        update_option("\x6d\x6f\x5f\x73\x61\x6d\154\137\x61\144\155\151\x6e\137\x70\x61\163\x73\x77\157\x72\144", '');
        update_option("\x6d\157\137\x73\x61\x6d\154\x5f\155\145\163\x73\141\x67\145", "\x59\157\x75\x72\x20\141\x63\x63\x6f\x75\x6e\164\40\x68\x61\x73\x20\x62\x65\x65\x6e\x20\162\145\164\x72\151\145\166\145\x64\x20\163\x75\143\143\x65\x73\163\146\x75\x6c\x6c\x79\x2e");
        delete_option("\155\157\137\x73\141\x6d\154\137\x76\145\x72\151\x66\171\137\x63\165\x73\x74\157\155\x65\162");
        delete_option("\x6d\157\137\x73\141\x6d\x6c\137\x6e\x65\167\x5f\x72\145\x67\x69\x73\164\x72\x61\x74\151\x6f\156");
        SAMLSPUtilities::mo_saml_show_success_message();
        Rx:
    }
    public function mo_saml_check_empty_or_null($OP)
    {
        if (!(!isset($OP) || empty($OP))) {
            goto bz;
        }
        return true;
        bz:
        return false;
    }
    function miniorange_sso_menu()
    {
        $Bx = add_menu_page("\115\x4f\x20\x53\x41\115\x4c\40\123\145\164\x74\x69\x6e\147\163\x20" . __("\x43\157\156\x66\151\x67\165\x72\145\x20\x53\101\x4d\x4c\40\x49\144\145\156\164\151\164\x79\40\120\162\x6f\166\151\144\x65\162\40\x66\157\162\x20\123\123\x4f", "\x6d\157\x5f\163\141\x6d\x6c\137\163\145\x74\164\151\156\x67\x73"), "\x6d\x69\x6e\151\117\162\141\156\147\x65\40\123\x41\115\114\x20\62\x2e\x30\x20\123\123\117", "\141\144\x6d\151\156\151\163\164\x72\141\x74\157\162", "\155\x6f\x5f\x73\141\x6d\x6c\137\163\x65\164\164\151\x6e\x67\x73", array($this, "\x6d\157\137\x6c\x6f\x67\x69\156\137\167\151\x64\147\145\x74\137\163\x61\x6d\x6c\137\x6f\x70\x74\x69\x6f\x6e\163"), plugin_dir_url(__FILE__) . "\151\x6d\141\x67\145\163\x2f\x6d\151\x6e\x69\157\x72\x61\156\147\x65\x2e\x70\156\x67");
        add_submenu_page("\155\x6f\x5f\x73\x61\x6d\x6c\x5f\x73\x65\164\x74\x69\156\x67\163", "\105\162\162\x6f\x72\x20\103\x6f\x64\x65\x73", "\105\x72\162\x6f\x72\x20\103\x6f\x64\145\163", "\141\144\x6d\x69\x6e\151\163\x74\x72\x61\164\x6f\x72", "\150\x74\x74\160\163\x3a\57\57\x64\145\166\145\154\157\x70\x65\x72\x73\56\x6d\x69\156\151\157\x72\141\156\147\145\56\143\157\155\57\x64\x6f\x63\x73\57\163\141\155\154\x2f\167\157\162\x64\x70\162\145\163\163\57\145\x72\162\157\x72\x2d\x63\157\x64\x65\x73");
        add_action("\141\144\x6d\151\x6e\137\146\x6f\157\x74\145\x72", function () {
            echo "\x9\11\74\x73\143\x72\151\x70\164\76\15\xa\11\x9\11\x65\x72\162\x6f\162\x43\157\x64\x65\163\x52\x65\144\151\162\145\x63\164\50\x29\73\xd\xa\x9\11\x3c\57\x73\x63\162\x69\x70\164\x3e\15\xa\x20\x20\40\x20\x20\40\x20\40";
        });
    }
    function mo_saml_redirect_for_authentication($lD)
    {
        if (!mo_saml_is_customer_license_key_verified()) {
            goto bb;
        }
        if (!(get_option("\155\157\x5f\163\x61\x6d\154\x5f\x72\x65\x67\151\163\164\145\162\145\144\137\157\x6e\154\x79\137\x61\x63\x63\145\163\163") == "\x74\x72\x75\x65")) {
            goto z4;
        }
        $Vm = esc_url(home_url()) . "\57\x3f\157\x70\164\151\157\156\x3d\163\141\155\x6c\x5f\165\163\x65\x72\137\154\157\x67\151\156\x26\x72\x65\x64\x69\162\145\143\x74\x5f\164\157\75" . urlencode($lD);
        if (is_feed()) {
            goto DC;
        }
        echo "\74\163\x63\162\151\160\x74\76\167\x69\156\x64\x6f\167\56\154\x6f\x63\x61\x74\x69\x6f\x6e\x2e\150\x72\x65\x66\75\x27" . $Vm . "\47\73\74\57\163\x63\162\151\x70\x74\x3e";
        exit;
        goto gX;
        DC:
        wp_redirect($Vm);
        gX:
        z4:
        if (!(mo_saml_is_sp_configured() && Mo_License_Service::is_customer_license_valid() && get_option("\155\157\137\163\141\x6d\x6c\x5f\x65\156\141\x62\x6c\x65\x5f\x6c\157\x67\x69\156\137\162\x65\x64\151\162\x65\143\x74") == "\x74\x72\x75\x65")) {
            goto Hf;
        }
        $lV = get_option("\155\x6f\137\163\x61\155\154\x5f\x73\x70\137\142\x61\x73\x65\137\165\x72\154");
        if (!empty($lV)) {
            goto nY;
        }
        $lV = home_url();
        nY:
        if (!(get_option("\x6d\157\x5f\163\141\155\x6c\137\x72\145\x6c\141\x79\x5f\163\x74\x61\x74\145") && get_option("\x6d\157\137\163\141\155\154\x5f\162\145\x6c\x61\x79\x5f\x73\164\x61\164\x65") != '')) {
            goto mE;
        }
        $lD = get_option("\155\157\x5f\163\141\x6d\154\x5f\162\145\154\x61\x79\137\x73\x74\141\x74\145");
        mE:
        $lD = mo_saml_get_relay_state($lD);
        $HK = empty($lD) ? "\57" : $lD;
        $Ds = htmlspecialchars_decode(get_option("\163\x61\x6d\x6c\x5f\x6c\157\147\x69\x6e\x5f\x75\162\x6c"));
        $AB = get_option("\163\141\155\154\137\154\x6f\147\x69\x6e\137\142\x69\x6e\x64\x69\x6e\x67\x5f\164\x79\x70\x65");
        $yT = get_option("\x6d\157\x5f\163\x61\155\x6c\137\146\x6f\162\x63\x65\x5f\141\x75\164\x68\145\156\x74\151\143\x61\164\x69\x6f\x6e");
        $Jy = $lV . "\x2f";
        $W1 = get_option("\155\157\x5f\163\141\155\x6c\137\163\x70\x5f\x65\x6e\x74\x69\164\x79\x5f\x69\x64");
        $L2 = get_option("\x73\x61\155\x6c\137\156\141\155\x65\151\x64\137\x66\x6f\x72\155\141\x74");
        if (!empty($L2)) {
            goto PP;
        }
        $L2 = "\61\56\x31\x3a\156\x61\x6d\x65\151\x64\x2d\146\157\162\155\141\164\72\x65\x6d\x61\x69\x6c\101\x64\144\162\145\163\163";
        PP:
        if (!empty($W1)) {
            goto MD;
        }
        $W1 = $lV . "\57\x77\160\x2d\143\157\x6e\164\145\x6e\x74\x2f\160\x6c\165\147\151\x6e\x73\x2f\155\151\x6e\151\157\162\x61\156\147\145\x2d\x73\141\155\154\x2d\x32\60\55\163\151\x6e\x67\154\x65\x2d\163\151\x67\x6e\55\x6f\156\x2f";
        MD:
        $XR = SAMLSPUtilities::createAuthnRequest($Jy, $W1, $Ds, $yT, $AB, $L2);
        if (empty($AB) || $AB == "\110\164\x74\160\x52\145\144\151\162\145\x63\164") {
            goto UH;
        }
        if (!(get_option("\163\141\x6d\x6c\137\x72\x65\161\165\x65\x73\x74\137\163\x69\x67\x6e\x65\144") == "\x75\156\x63\x68\145\143\153\x65\144")) {
            goto J4;
        }
        $x7 = base64_encode($XR);
        SAMLSPUtilities::postSAMLRequest($Ds, $x7, $HK);
        exit;
        J4:
        $TR = '';
        $Qh = '';
        $x7 = SAMLSPUtilities::signXML($XR, "\116\x61\155\145\111\x44\x50\157\154\151\143\171");
        SAMLSPUtilities::postSAMLRequest($Ds, $x7, $HK);
        goto Fc;
        UH:
        $me = $Ds;
        if (strpos($Ds, "\x3f") !== false) {
            goto EE;
        }
        $me .= "\x3f";
        goto p6;
        EE:
        $me .= "\46";
        p6:
        if (!(get_option("\163\141\x6d\154\137\x72\x65\161\165\145\163\x74\137\163\x69\x67\x6e\145\144") == "\165\x6e\x63\x68\145\143\x6b\145\x64")) {
            goto Yp;
        }
        $me .= "\123\101\115\114\x52\145\x71\x75\145\x73\164\x3d" . $XR . "\x26\122\x65\x6c\x61\x79\123\164\141\164\145\75" . urlencode($HK);
        header("\143\x61\143\x68\145\55\x63\157\156\x74\x72\157\154\x3a\x20\x6d\141\170\x2d\141\147\x65\75\60\54\x20\x70\162\x69\x76\x61\164\145\54\40\x6e\157\55\163\164\x6f\x72\x65\x2c\40\156\157\55\x63\141\x63\x68\145\x2c\x20\155\x75\x73\x74\x2d\162\145\166\x61\154\151\144\141\x74\145");
        header("\x4c\x6f\143\x61\164\151\x6f\156\x3a\x20" . $me);
        exit;
        Yp:
        $XR = "\123\x41\x4d\x4c\122\x65\x71\165\x65\163\x74\75" . $XR . "\46\122\x65\x6c\141\x79\123\164\x61\x74\x65\75" . urlencode($HK) . "\46\123\x69\147\x41\154\147\75" . urlencode(XMLSecurityKey::RSA_SHA256);
        $Su = array("\x74\x79\160\145" => "\160\x72\151\166\141\x74\145");
        $CD = new XMLSecurityKey(XMLSecurityKey::RSA_SHA256, $Su);
        $We = get_option("\155\157\137\163\x61\155\x6c\137\x63\165\x72\162\145\156\x74\x5f\143\145\x72\164\137\x70\162\151\x76\141\164\145\x5f\x6b\x65\x79");
        $CD->loadKey($We, false);
        $G8 = new XMLSecurityDSig();
        $KT = $CD->signData($XR);
        $KT = base64_encode($KT);
        $me .= $XR . "\x26\x53\x69\x67\x6e\x61\164\x75\162\x65\x3d" . urlencode($KT);
        header("\143\x61\x63\x68\x65\x2d\143\157\x6e\164\162\x6f\x6c\x3a\x20\155\141\x78\x2d\x61\147\x65\x3d\x30\54\x20\x70\x72\x69\x76\x61\x74\145\x2c\x20\x6e\x6f\x2d\163\x74\157\162\x65\54\x20\156\157\55\x63\141\143\150\x65\54\40\155\165\163\x74\55\162\145\166\141\154\x69\144\141\x74\145");
        header("\114\157\x63\141\x74\x69\157\156\72\40" . $me);
        exit;
        Fc:
        Hf:
        bb:
    }
    function mo_saml_authenticate()
    {
        $M8 = '';
        if (!isset($_REQUEST["\162\x65\144\x69\162\145\x63\164\x5f\164\x6f"])) {
            goto eF;
        }
        $M8 = SAMLSPUtilities::mo_saml_sanitize_url($_REQUEST["\x72\145\x64\x69\162\145\x63\x74\x5f\x74\157"]);
        eF:
        if (!is_user_logged_in()) {
            goto KN;
        }
        $this->mo_saml_login_redirect($M8);
        KN:
        if (!(get_option("\x6d\157\x5f\163\x61\x6d\154\x5f\145\x6e\x61\142\154\x65\137\x6c\157\147\x69\x6e\x5f\x72\x65\144\x69\x72\145\143\164") == "\x74\162\x75\x65" && Mo_License_Service::is_customer_license_valid())) {
            goto Mu;
        }
        $sw = get_option("\155\157\x5f\x73\141\x6d\x6c\137\142\x61\x63\153\x64\157\157\162\x5f\x75\x72\154") ? trim(get_option("\x6d\x6f\137\163\141\x6d\154\137\142\x61\x63\153\x64\x6f\x6f\162\137\x75\162\154")) : "\x66\x61\154\x73\145";
        if (isset($_GET["\x6c\157\x67\x67\145\144\157\x75\x74"]) && $_GET["\x6c\x6f\x67\147\145\144\x6f\x75\x74"] == "\x74\x72\x75\145") {
            goto BO;
        }
        if (get_option("\x6d\157\x5f\163\x61\155\x6c\137\x61\154\154\x6f\167\x5f\167\x70\x5f\163\x69\147\156\151\156") == "\x74\x72\x75\x65") {
            goto b6;
        }
        goto MB;
        BO:
        header("\114\x6f\143\x61\164\x69\157\x6e\72\x20" . home_url());
        exit;
        goto MB;
        b6:
        if (isset($_GET["\163\x61\x6d\154\137\x73\163\x6f"]) && $_GET["\x73\x61\155\x6c\x5f\163\163\x6f"] == $sw || isset($_POST["\x73\x61\x6d\x6c\137\x73\163\157"]) && $_POST["\163\141\155\154\137\163\163\157"] == $sw) {
            goto Ff;
        }
        if ($this->mo_saml_woocommerce_redirect_check()) {
            goto Wf;
        }
        if (isset($_REQUEST["\162\145\144\x69\162\x65\x63\164\137\164\157"])) {
            goto h8;
        }
        goto Mm;
        Ff:
        return;
        goto Mm;
        Wf:
        return;
        goto Mm;
        h8:
        $M8 = SAMLSPUtilities::mo_saml_sanitize_url($_REQUEST["\x72\x65\144\x69\x72\x65\143\164\x5f\x74\157"]);
        if (!(strpos($M8, "\167\160\55\141\144\155\151\x6e") !== false && strpos($M8, "\x73\x61\155\x6c\137\x73\x73\x6f\x3d" . $sw) !== false)) {
            goto gs;
        }
        return;
        gs:
        Mm:
        MB:
        $this->mo_saml_redirect_for_authentication($M8);
        Mu:
    }
    function mo_saml_login_redirect($M8)
    {
        $xO = false;
        if (!(strcmp(admin_url(), $M8) == 0 || strcmp(wp_login_url(), $M8) == 0)) {
            goto D3;
        }
        $xO = true;
        D3:
        if (!empty($M8) && !$xO) {
            goto PJ;
        }
        header("\114\x6f\x63\x61\x74\x69\x6f\156\x3a\x20" . site_url());
        goto il;
        PJ:
        header("\114\157\143\x61\x74\x69\x6f\x6e\72\40" . htmlspecialchars_decode($M8));
        il:
        exit;
    }
    function mo_saml_auto_redirect()
    {
        if (!(current_user_can("\x72\145\141\x64") || is_user_logged_in())) {
            goto Wc;
        }
        return;
        Wc:
        if (!(get_option("\155\157\137\163\x61\155\x6c\x5f\162\145\147\x69\x73\164\x65\162\x65\144\x5f\x6f\156\x6c\171\137\141\x63\143\x65\163\163") == "\x74\x72\x75\145")) {
            goto Xk;
        }
        if (!(get_option("\155\157\x5f\163\x61\x6d\x6c\137\x65\156\x61\x62\x6c\145\x5f\162\x73\163\x5f\141\143\143\145\x73\x73") == "\x74\x72\165\x65" && is_feed())) {
            goto ZQ;
        }
        return;
        ZQ:
        $lD = saml_get_current_page_url();
        $this->mo_saml_redirect_for_authentication($lD);
        Xk:
    }
    function mo_saml_modify_login_form()
    {
        if (!(get_option("\x6d\x6f\137\x73\141\155\154\x5f\141\144\x64\137\163\x73\x6f\x5f\x62\165\x74\164\157\x6e\137\167\x70") == "\x74\x72\165\145")) {
            goto CE;
        }
        $this->mo_saml_add_sso_button();
        CE:
        $sw = get_option("\x6d\157\x5f\x73\141\155\x6c\x5f\x62\x61\x63\x6b\144\157\x6f\x72\x5f\165\x72\154") ? trim(get_option("\155\x6f\137\163\141\155\154\x5f\x62\141\143\x6b\144\157\157\162\x5f\165\x72\154")) : "\x66\x61\x6c\x73\145";
        echo "\x3c\x69\156\x70\x75\x74\x20\x74\x79\160\x65\x3d\42\150\151\x64\x64\x65\x6e\42\40\156\x61\155\145\75\x22\x73\x61\155\x6c\137\x73\x73\x6f\x22\40\x76\x61\154\165\x65\75\42" . esc_attr($sw) . "\42\x3e" . "\12";
    }
    function mo_saml_add_sso_button()
    {
        if (!(!is_user_logged_in() && Mo_License_Service::is_customer_license_valid(false, false))) {
            goto pF;
        }
        $wi = get_option("\163\x61\155\154\137\x69\x64\145\156\164\x69\164\171\137\156\141\x6d\145");
        $ux = $wi ? "\114\157\147\x69\156\x20\167\x69\x74\150\40" . $wi : "\114\x6f\x67\151\156\40\167\x69\164\x68\x20\x53\123\117";
        wp_enqueue_script("\x6d\x6f\x5f\x73\x61\155\154\x5f\154\x6f\147\x69\x6e\137\142\x75\164\x74\157\x6e\x5f\163\143\162\x69\160\164", plugins_url("\x69\x6e\x63\x6c\x75\144\145\163\57\x6a\163\x2f\x6d\157\x5f\163\141\x6d\x6c\x5f\163\163\x6f\x5f\x62\165\164\164\157\156\x2e\155\x69\156\56\x6a\x73", __FILE__), array(), mo_options_plugin_constants::Version, false);
        echo "\15\12\x9\x9\40\x20\x20\x20\40\40\x20\40\74\151\x6e\x70\165\x74\x20\x69\x64\75\x22\163\x61\155\x6c\x5f\165\x73\x65\x72\x5f\x6c\157\x67\x69\x6e\137\x69\156\x70\165\x74\42\40\x74\x79\x70\x65\75\x22\150\151\144\x64\x65\x6e\x22\40\156\x61\x6d\x65\75\x22\157\x70\164\151\157\156\x22\40\x76\x61\x6c\x75\145\x3d\42\x22\x20\57\76\xd\12\x20\40\40\40\40\40\x20\40\40\40\40\x20\40\40\40\x20\74\144\151\166\x20\151\x64\x3d\42\x6d\157\x5f\163\141\155\154\137\x62\x75\x74\164\x6f\156\42\40\163\x74\x79\154\145\x3d\42\x68\145\x69\147\150\164\x3a\70\x38\160\x78\73\42\76\xd\12\40\x20\40\40\x20\x20\x20\40\x20\x20\x20\x20\40\x20\x20\x20\11\74\x64\151\x76\40\x69\144\x3d\x22\155\x6f\137\163\x61\155\154\137\x6c\x6f\x67\151\156\137\x73\x73\157\x5f\142\x75\164\164\x6f\x6e\42\40\x6f\x6e\143\x6c\x69\x63\153\x3d\x22\x4d\x6f\123\141\155\x6c\114\157\x67\x69\x6e\127\x69\x74\x68\x53\163\157\x42\165\164\x74\x6f\156\50\164\150\151\x73\56\151\x64\51\42\40\163\x74\x79\x6c\x65\75\x22\167\x69\144\164\150\x3a\61\x30\x30\x25\x3b\144\x69\163\160\154\x61\x79\72\146\x6c\x65\170\x3b\152\165\163\164\x69\146\171\x2d\143\x6f\156\x74\x65\x6e\164\72\143\145\x6e\164\x65\162\73\141\154\151\x67\x6e\55\151\164\x65\x6d\163\72\143\145\156\x74\x65\x72\x3b\x66\157\156\164\x2d\x73\x69\172\x65\72\x31\64\x70\x78\73\x6d\x61\x72\147\151\x6e\55\x62\x6f\164\164\157\155\72\61\x2e\63\162\145\155\42\40\x63\x6c\141\x73\x73\x3d\42\x62\165\x74\x74\157\156\40\x62\165\164\164\x6f\x6e\55\160\x72\x69\x6d\x61\x72\x79\42\x3e\xd\xa\11\11\11\x9\11\x3c\x69\x6d\x67\x20\x73\164\x79\x6c\145\x3d\42\167\151\x64\164\x68\72\62\x30\160\x78\73\x68\145\151\x67\x68\x74\x3a\61\65\160\x78\73\x70\141\144\x64\151\x6e\147\55\x72\x69\x67\x68\x74\72\61\x70\170\x22\x20\x73\x72\143\x3d\42" . esc_url(plugin_dir_url(__FILE__)) . "\151\x6d\141\x67\145\163\x2f\x6c\x6f\143\x6b\55\151\x63\157\x6e\x2e\160\x6e\147\42\76" . esc_html($ux) . "\74\57\x64\151\166\76\xd\xa\x20\x20\40\x20\40\40\40\x20\40\x20\40\40\x20\x20\x20\40\x20\40\40\x20\x3c\x64\x69\166\40\163\x74\x79\x6c\145\x3d\42\x70\141\144\x64\151\156\x67\x3a\65\160\x78\x3b\146\157\156\x74\x2d\163\x69\x7a\x65\72\x31\x34\160\170\x3b\x68\x65\x69\x67\150\x74\x3a\62\60\x70\170\73\164\x65\170\x74\x2d\x61\x6c\x69\x67\156\x3a\143\145\156\164\x65\x72\x22\x3e\74\142\x3e\117\x52\x3c\57\142\x3e\74\x2f\x64\151\x76\x3e\xd\12\40\40\40\x20\40\x20\40\x20\40\40\40\40\40\x20\40\40\x3c\57\144\x69\166\76";
        pF:
    }
    function djkasjdksa()
    {
        $e0 = "\41\x7e\x40\x23\x24\x25\136\46\52\x28\51\x5f\x2b\174\x7b\x7d\74\x3e\x3f\x30\61\x32\63\x34\x35\x36\x37\x38\x39\141\142\143\144\145\146\x67\150\151\x6a\x6b\x6c\155\156\157\x70\x71\x72\163\x74\x75\x76\167\x78\x79\172\x41\x42\103\x44\x45\x46\x47\110\111\112\113\x4c\x4d\116\x4f\x50\121\x52\123\x54\125\126\x57\130\131\132";
        $w5 = strlen($e0);
        $YH = '';
        $tC = 0;
        hp:
        if (!($tC < 10000)) {
            goto MP;
        }
        $YH .= $e0[rand(0, $w5 - 1)];
        mt:
        $tC++;
        goto hp;
        MP:
        return $YH;
    }
    function mo_get_saml_shortcode()
    {
        if (Mo_License_Service::is_customer_license_valid(false, false)) {
            goto j6;
        }
        $Lk = '';
        goto Mg;
        j6:
        if (!is_user_logged_in()) {
            goto rK;
        }
        $current_user = wp_get_current_user();
        $lI = "\x48\x65\x6c\154\157\54";
        if (!get_option("\x6d\x6f\x5f\163\x61\x6d\x6c\x5f\143\165\163\x74\x6f\155\x5f\x67\162\145\145\x74\x69\x6e\147\137\164\x65\170\x74")) {
            goto G2;
        }
        $lI = get_option("\x6d\157\x5f\x73\x61\x6d\x6c\137\x63\x75\163\164\157\x6d\137\x67\x72\145\x65\x74\x69\156\147\137\x74\145\170\164");
        G2:
        $IW = '';
        if (!get_option("\155\157\x5f\163\141\155\x6c\137\147\162\x65\x65\x74\x69\x6e\147\137\156\x61\x6d\145")) {
            goto L6;
        }
        switch (get_option("\x6d\x6f\137\163\141\155\x6c\x5f\x67\162\145\x65\x74\x69\156\147\137\156\x61\x6d\145")) {
            case "\125\x53\x45\122\x4e\101\115\105":
                $IW = $current_user->user_login;
                goto hK;
            case "\x45\x4d\101\111\x4c":
                $IW = $current_user->user_email;
                goto hK;
            case "\x46\116\x41\115\x45":
                $IW = $current_user->user_firstname;
                goto hK;
            case "\x4c\116\x41\115\105":
                $IW = $current_user->user_lastname;
                goto hK;
            case "\x46\116\x41\x4d\105\137\114\116\101\115\105":
                $IW = $current_user->user_firstname . "\40" . $current_user->user_lastname;
                goto hK;
            case "\x4c\116\101\x4d\x45\137\106\x4e\x41\115\105":
                $IW = $current_user->user_lastname . "\x20" . $current_user->user_firstname;
                goto hK;
            default:
                $IW = $current_user->user_login;
        }
        n6:
        hK:
        L6:
        if (!empty(trim($IW))) {
            goto kD;
        }
        $IW = $current_user->user_login;
        kD:
        $AO = $lI . "\40" . $IW;
        $lm = "\x4c\x6f\147\x6f\x75\x74";
        if (!get_option("\155\x6f\137\x73\x61\155\x6c\x5f\143\165\163\x74\x6f\x6d\137\x6c\157\147\157\x75\164\137\164\x65\x78\x74")) {
            goto UL;
        }
        $lm = get_option("\x6d\x6f\137\x73\x61\x6d\x6c\x5f\x63\165\x73\x74\157\x6d\137\x6c\x6f\x67\157\165\164\x5f\164\145\170\164");
        UL:
        $Lk = $AO . "\40\174\40\74\x61\40\150\x72\145\146\x3d\42" . wp_logout_url(home_url()) . "\x22\x20\164\151\x74\x6c\145\x3d\x22\154\157\x67\157\x75\x74\x22\x20\x3e" . $lm . "\x3c\x2f\141\x3e\x3c\57\154\151\x3e";
        $IO = saml_get_current_page_url();
        update_option("\x6c\157\x67\x6f\165\164\x5f\162\x65\x64\x69\162\x65\x63\164\x5f\x75\162\154", $IO);
        goto Jp;
        rK:
        $lV = get_option("\x6d\x6f\137\x73\x61\155\154\137\x73\160\x5f\x62\x61\x73\x65\x5f\x75\162\154");
        if (!empty($lV)) {
            goto ck;
        }
        $lV = home_url();
        ck:
        if (mo_saml_is_sp_configured() && mo_saml_is_customer_license_key_verified()) {
            goto eS;
        }
        $Lk = "\x53\120\x20\x69\163\x20\x6e\157\164\40\143\x6f\x6e\146\151\x67\x75\162\x65\x64\x2e";
        goto s1;
        eS:
        $eW = "\x4c\157\x67\151\156\x20\x77\x69\x74\x68\40" . get_option("\x73\x61\155\x6c\x5f\x69\x64\145\156\164\151\x74\171\137\x6e\x61\x6d\145");
        if (!get_option("\x6d\x6f\x5f\163\x61\155\154\137\143\165\163\x74\x6f\155\x5f\x6c\157\x67\151\156\137\x74\x65\x78\164")) {
            goto xZ;
        }
        $eW = get_option("\155\157\137\163\141\x6d\x6c\x5f\x63\x75\163\164\157\x6d\137\154\157\147\151\x6e\x5f\x74\145\x78\164");
        xZ:
        $je = get_option("\163\141\155\154\137\x69\144\x65\x6e\x74\x69\164\x79\137\x6e\141\155\x65");
        $eW = str_replace("\x23\43\111\x44\120\43\43", $je, $eW);
        $M8 = urlencode(saml_get_current_page_url());
        $Lk = "\x3c\141\40\x68\x72\145\146\75\42" . $lV . "\57\77\157\x70\x74\151\x6f\x6e\75\x73\141\155\x6c\x5f\x75\163\x65\162\137\154\x6f\147\151\156\46\162\x65\x64\x69\162\x65\x63\x74\137\x74\157\x3d" . $M8 . "\x22\76" . $eW . "\74\x2f\x61\76";
        s1:
        Jp:
        Mg:
        return $Lk;
    }
    function _handle_upload_metadata()
    {
        if (!(isset($_FILES["\x6d\145\164\141\x64\141\x74\141\137\146\151\154\145"]) || isset($_POST["\x6d\x65\164\x61\144\141\164\141\x5f\x75\162\154"]))) {
            goto PB;
        }
        if (!empty($_FILES["\155\145\164\141\144\x61\x74\x61\137\146\151\x6c\145"]["\164\155\x70\x5f\156\x61\155\x65"])) {
            goto SW;
        }
        if (mo_saml_is_extension_installed("\143\165\x72\x6c")) {
            goto PU;
        }
        update_option("\155\157\x5f\163\141\x6d\154\137\155\145\x73\163\141\147\145", "\x50\110\120\40\x63\125\x52\114\40\x65\x78\x74\x65\x6e\x73\151\157\156\x20\151\x73\40\156\157\164\x20\x69\156\x73\x74\141\154\154\145\x64\x20\157\162\40\x64\151\x73\141\142\154\x65\144\56\40\x43\141\x6e\156\x6f\164\x20\x66\x65\164\143\150\40\x6d\145\x74\141\x64\x61\164\x61\40\x66\162\157\155\40\125\122\x4c\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        PU:
        $IO = filter_var(htmlspecialchars($_POST["\155\145\x74\x61\x64\141\164\x61\x5f\165\162\x6c"]), FILTER_SANITIZE_URL);
        $Yv = SAMLSPUtilities::mo_saml_wp_remote_call($IO, array("\x73\x73\154\166\x65\162\x69\146\x79" => false), true);
        if (!is_null($Yv)) {
            goto Ot;
        }
        $ws = null;
        goto p2;
        Ot:
        $ws = $Yv;
        p2:
        goto h_;
        SW:
        $ws = @file_get_contents(sanitize_text_field($_FILES["\x6d\x65\164\141\x64\x61\x74\141\x5f\x66\x69\154\145"]["\x74\x6d\160\137\x6e\141\155\145"]));
        h_:
        if (!is_null($ws)) {
            goto qh;
        }
        update_option("\155\157\137\163\141\155\x6c\x5f\155\145\163\x73\141\x67\x65", "\x49\x6e\166\141\x6c\x69\x64\40\115\145\x74\x61\x64\x61\164\141\x20\106\x69\154\145\x20\x6f\x72\40\125\x52\x4c");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto wz;
        qh:
        $this->upload_metadata($ws);
        wz:
        PB:
    }
    function upload_metadata($ws)
    {
        if (!empty($ws)) {
            goto fo;
        }
        update_option("\x6d\x6f\x5f\x73\x61\155\154\137\x6d\145\163\x73\x61\x67\145", "\x45\162\x72\157\x72\x3a\40\x43\157\165\154\x64\x6e\x27\164\40\165\160\x6c\x6f\x61\x64\40\x6d\x65\x74\x61\x64\141\164\x61\x2e\x20\x4d\x65\164\141\144\141\x74\x61\40\106\x69\154\x65\40\151\163\x20\x65\155\160\x74\x79\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        fo:
        $ou = set_error_handler(array($this, "\x68\141\x6e\144\x6c\145\x58\155\x6c\x45\x72\162\157\x72"));
        $PP = new DOMDocument();
        $PP->loadXML($ws);
        restore_error_handler();
        $wm = $PP->firstChild;
        if (!empty($wm)) {
            goto a9;
        }
        if (!empty($_FILES["\155\x65\x74\x61\144\141\x74\141\137\x66\x69\x6c\145"]["\164\x6d\160\x5f\156\141\x6d\145"])) {
            goto SS;
        }
        if (!empty($_POST["\155\x65\164\x61\x64\x61\x74\141\x5f\x75\162\154"])) {
            goto KB;
        }
        update_option("\155\x6f\x5f\x73\141\155\x6c\137\x6d\x65\x73\163\141\147\145", "\x50\154\x65\141\x73\145\40\160\162\157\x76\x69\x64\145\40\141\40\x76\x61\x6c\151\144\x20\x6d\x65\x74\141\x64\141\164\141\40\x66\151\154\145\x20\157\x72\40\141\40\x76\141\154\151\x64\40\x55\x52\x4c\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto yo;
        a9:
        $MC = new IDPMetadataReader($PP);
        $Fn = $MC->getIdentityProviders();
        if (preg_match("\57\x5e\134\x77\52\x24\57", $_POST["\x73\x61\155\154\x5f\151\x64\145\x6e\x74\151\164\171\x5f\x6d\x65\164\141\144\x61\x74\x61\137\x70\162\157\166\151\x64\145\x72"])) {
            goto qg;
        }
        update_option("\155\157\137\163\141\x6d\x6c\137\155\x65\x73\x73\141\147\x65", __("\120\154\145\x61\163\x65\x20\155\x61\x74\x63\x68\x20\x74\x68\x65\x20\x72\145\x71\x75\x65\163\164\x65\144\x20\146\157\162\x6d\x61\x74\x20\x66\x6f\162\40\x49\144\x65\x6e\164\151\164\x79\x20\x50\x72\157\166\x69\144\x65\162\40\x4e\141\x6d\x65\x2e\40\x4f\x6e\154\171\40\x61\x6c\x70\150\141\142\145\x74\x73\54\x20\156\165\155\x62\145\162\163\x20\141\x6e\144\40\165\x6e\x64\x65\x72\163\x63\x6f\162\145\40\151\163\40\141\x6c\154\157\167\145\144\x2e", "\x6d\x69\x6e\151\157\x72\x61\x6e\x67\145\55\x73\x61\155\x6c\55\62\x30\55\x73\x69\x6e\x67\154\145\55\x73\151\147\x6e\55\x6f\156"));
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        qg:
        if (!(empty($Fn) && !empty($_FILES["\155\x65\x74\141\x64\x61\x74\141\x5f\x66\x69\154\145"]["\164\x6d\x70\x5f\156\141\x6d\x65"]))) {
            goto fv;
        }
        update_option("\x6d\157\x5f\x73\x61\155\x6c\x5f\155\x65\x73\163\141\147\x65", "\x50\154\145\x61\x73\x65\40\x70\x72\157\166\151\144\x65\40\141\40\166\x61\154\151\x64\40\x6d\145\x74\x61\x64\141\164\141\x20\x66\x69\x6c\145\56");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        fv:
        if (!(empty($Fn) && !empty($_POST["\155\x65\x74\141\144\141\x74\141\137\x75\x72\x6c"]))) {
            goto WT;
        }
        update_option("\155\x6f\137\x73\141\x6d\x6c\137\x6d\145\163\163\x61\x67\145", "\120\154\x65\x61\x73\145\x20\x70\162\157\x76\151\x64\145\40\141\40\166\141\x6c\151\144\x20\x6d\145\x74\x61\x64\141\x74\141\40\x55\x52\114\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        WT:
        foreach ($Fn as $CD => $qC) {
            $rL = sanitize_text_field($_POST["\163\x61\x6d\154\137\x69\144\x65\x6e\x74\151\x74\171\137\155\x65\x74\x61\x64\x61\164\x61\x5f\160\x72\x6f\x76\151\144\145\x72"]);
            $wf = "\110\164\164\x70\122\145\144\151\x72\145\x63\x74";
            $Ta = '';
            $ox = $qC->getLoginDetails();
            $su = $qC->getLogoutDetails();
            if (!empty($ox["\x48\124\124\x50\55\x52\145\144\x69\x72\x65\143\x74"])) {
                goto zB;
            }
            if (!empty($ox["\110\124\124\x50\55\120\117\123\x54"])) {
                goto x9;
            }
            goto Lk;
            zB:
            $Ta = $qC->getLoginURL("\x48\x54\124\x50\55\122\x65\x64\151\162\145\x63\164");
            goto Lk;
            x9:
            $wf = "\110\164\164\160\120\157\x73\x74";
            $Ta = $qC->getLoginURL("\x48\x54\x54\120\55\120\x4f\123\124");
            Lk:
            $tS = $qC->getEntityID();
            $MR = $qC->getSigningCertificate();
            update_option("\163\141\x6d\x6c\x5f\151\144\145\156\x74\151\x74\x79\x5f\156\x61\155\145", $rL);
            update_option("\x73\141\x6d\x6c\x5f\154\x6f\147\x69\156\x5f\x62\151\x6e\x64\x69\x6e\x67\137\164\x79\160\x65", $wf);
            update_option("\x73\141\155\x6c\137\154\157\147\x69\156\x5f\165\162\x6c", $Ta);
            update_option("\x73\x61\x6d\x6c\137\151\163\163\165\x65\x72", $tS);
            update_option("\163\x61\x6d\x6c\137\156\x61\x6d\x65\151\x64\137\146\157\162\x6d\x61\164", "\x31\56\x31\x3a\x6e\x61\x6d\145\151\x64\55\146\157\162\155\x61\164\72\x75\156\x73\160\x65\143\x69\146\x69\x65\x64");
            update_option("\163\141\x6d\x6c\x5f\170\x35\60\71\x5f\143\145\x72\x74\x69\146\151\143\141\164\145", maybe_serialize($MR));
            goto cu;
            ld:
        }
        cu:
        update_option("\155\157\137\x73\x61\155\x6c\x5f\155\x65\x73\163\141\x67\x65", "\111\x64\145\156\164\151\164\171\40\120\x72\157\x76\151\x64\145\162\40\x64\x65\164\141\151\154\x73\40\163\141\x76\x65\x64\40\163\x75\x63\143\145\x73\163\146\165\x6c\154\171\56");
        SAMLSPUtilities::mo_saml_show_success_message();
        goto yo;
        SS:
        update_option("\155\157\137\163\x61\155\x6c\x5f\x6d\x65\x73\163\x61\x67\145", "\x50\154\x65\x61\x73\145\40\160\162\x6f\x76\x69\x64\145\x20\141\40\x76\x61\154\151\x64\x20\155\145\164\x61\144\x61\x74\x61\x20\146\x69\154\145\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        goto yo;
        KB:
        update_option("\155\157\137\163\x61\155\154\137\155\x65\163\163\x61\x67\x65", "\120\x6c\x65\141\163\x65\40\160\x72\157\166\x69\144\x65\40\141\40\x76\141\154\151\x64\x20\x6d\x65\164\141\144\141\164\x61\x20\125\x52\x4c\x2e");
        SAMLSPUtilities::mo_saml_show_error_message();
        return;
        yo:
    }
    function handleXmlError($pV, $td, $pm, $yM)
    {
        if ($pV == E_WARNING && substr_count($td, "\x44\x4f\115\104\157\x63\165\x6d\x65\x6e\x74\72\72\154\157\141\144\x58\115\114\x28\x29") > 0) {
            goto lY;
        }
        return false;
        goto gG;
        lY:
        return;
        gG:
    }
    function mo_saml_plugin_action_links($Kw)
    {
        $Kw = array_merge(array("\x3c\x61\x20\150\162\x65\x66\75\42" . esc_url(admin_url("\141\x64\155\151\156\56\x70\150\x70\77\x70\x61\x67\145\x3d\x6d\157\x5f\163\141\155\154\x5f\x73\x65\164\164\151\x6e\147\x73")) . "\42\76" . __("\x53\x65\x74\x74\151\x6e\147\x73", "\164\145\170\164\144\157\155\141\151\x6e") . "\x3c\57\x61\76"), $Kw);
        return $Kw;
    }
    function mo_saml_woocommerce_redirect_check()
    {
        return function_exists("\x69\x73\137\x77\x6f\x6f\x63\x6f\155\155\x65\x72\x63\145") && strpos($_SERVER["\122\x45\x51\x55\105\x53\x54\137\125\122\111"], "\x2f\155\171\x2d\x61\x63\143\x6f\165\156\x74") !== false;
    }
    function checkPasswordPattern($mP)
    {
        $IX = "\x2f\x5e\x5b\50\x5c\x77\x29\52\x28\134\x21\134\100\x5c\43\134\44\x5c\45\134\136\x5c\46\134\52\x5c\56\134\x2d\134\137\51\52\x5d\x2b\44\57";
        return !preg_match($IX, $mP);
    }
    function mo_saml_parse_expiry_date($Oy)
    {
        $EE = new DateTime($Oy);
        $nd = $EE->getTimestamp();
        return date("\x46\40\152\x2c\x20\131", $nd);
    }
}
new saml_mo_login();
