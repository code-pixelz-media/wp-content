<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



require_once Mo_Saml_Plugin_Files::MO_SAML_UTILITIES;
require_once Mo_Saml_Plugin_Files::MO_SAML_RESPONSE;
require_once Mo_Saml_Plugin_Files::MO_SAML_XML_SEC_LIBS;
use RobRichards\XMLSecLibs\XMLSecurityKey;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecEnc;
use MOSAML\LicenseLibrary\Mo_License_Service;
if (class_exists("\x41\x45\123\x45\x6e\x63\x72\x79\x70\164\x69\x6f\156")) {
    goto SQq;
}
require_once Mo_Saml_Plugin_Files::MO_SAML_ENCRYPTION;
SQq:
class mo_login_wid extends WP_Widget
{
    public function __construct()
    {
        $Au = get_option("\x73\x61\x6d\154\x5f\x69\x64\145\156\164\151\x74\171\137\x6e\141\155\x65");
        parent::__construct("\123\141\x6d\154\x5f\x4c\x6f\x67\151\156\137\127\x69\144\x67\x65\x74", "\114\x6f\147\x69\x6e\40\167\x69\x74\x68\40" . $Au, array("\144\145\x73\143\162\x69\160\164\151\157\x6e" => __("\124\x68\x69\163\40\x69\163\x20\x61\40\x6d\151\x6e\x69\x4f\162\x61\x6e\x67\145\40\x53\101\x4d\114\40\154\157\147\151\x6e\x20\x77\x69\144\147\x65\164\x2e", "\x6d\x6f\x73\x61\155\x6c")));
    }
    public function widget($Yh, $Qg)
    {
        extract($Yh);
        if (empty($Qg["\167\151\x64\x5f\164\x69\164\154\145"])) {
            goto jz1;
        }
        $zn = apply_filters("\x77\151\x64\x67\x65\164\137\x74\151\164\x6c\145", $Qg["\167\151\x64\137\164\151\164\x6c\145"]);
        jz1:
        echo wp_kses($Yh["\x62\145\x66\157\x72\145\137\167\151\144\x67\145\x74"], array("\163\x65\143\x74\151\x6f\x6e" => array("\143\x6c\x61\163\163" => array(), "\x69\x64" => array()), "\x64\151\x76" => array("\x63\154\141\x73\x73" => array())));
        if (empty($zn)) {
            goto a8l;
        }
        echo wp_kses($Yh["\x62\145\146\157\x72\x65\137\164\x69\164\x6c\x65"], array("\x68\62" => array("\143\x6c\x61\x73\x73" => array()))) . esc_attr($zn) . wp_kses($Yh["\x61\x66\164\145\162\137\164\x69\164\154\145"], array("\x68\x32" => array("\143\x6c\141\163\163" => array())));
        a8l:
        $this->loginForm();
        echo wp_kses($Yh["\x61\x66\164\145\x72\137\167\x69\144\x67\145\164"], array("\144\151\166" => array("\x63\154\x61\x73\163" => array()), "\163\145\143\164\x69\x6f\156" => array("\143\x6c\141\163\x73" => array())));
    }
    public function update($WA, $io)
    {
        $Qg = array();
        $Qg["\x77\x69\144\137\164\151\164\154\x65"] = strip_tags($WA["\x77\151\x64\x5f\x74\x69\x74\154\x65"]);
        return $Qg;
    }
    public function form($Qg)
    {
        $zn = '';
        if (empty($Qg["\x77\x69\144\x5f\164\151\164\x6c\145"])) {
            goto QeN;
        }
        $zn = $Qg["\167\x69\144\x5f\164\151\164\x6c\145"];
        QeN:
        echo "\xd\12\x9\x9\74\160\x3e\x3c\154\x61\x62\x65\154\x20\x66\157\x72\x3d\42" . esc_attr($this->get_field_id("\x77\151\x64\x5f\164\151\164\154\x65")) . "\40\x22\x3e" . esc_attr(_e("\x54\x69\x74\154\x65\x3a")) . "\x20\74\x2f\x6c\x61\x62\x65\x6c\x3e\xd\xa\11\x9\x3c\151\x6e\160\x75\x74\x20\143\x6c\x61\163\x73\75\x22\167\x69\x64\145\146\141\x74\x22\40\151\144\75\42" . esc_attr($this->get_field_id("\167\x69\144\137\164\x69\164\x6c\x65")) . "\x22\40\x6e\x61\155\x65\75\42" . esc_attr($this->get_field_name("\x77\151\x64\x5f\x74\x69\164\154\145")) . "\42\x20\164\171\x70\x65\75\42\164\x65\x78\x74\x22\x20\166\141\x6c\x75\145\75\42" . esc_attr($zn) . "\42\x20\x2f\76\xd\xa\11\11\x3c\57\160\x3e";
    }
    public function loginForm()
    {
        if (!is_user_logged_in()) {
            goto mYN;
        }
        $current_user = wp_get_current_user();
        $lI = "\x48\x65\x6c\154\157\54";
        if (!get_option("\155\157\137\x73\141\155\154\x5f\x63\x75\163\164\157\155\x5f\147\x72\x65\145\x74\x69\x6e\147\x5f\164\145\x78\x74")) {
            goto sO3;
        }
        $lI = get_option("\155\157\137\163\141\x6d\154\137\x63\x75\163\164\157\155\x5f\147\x72\x65\x65\164\151\156\x67\x5f\164\145\170\164");
        sO3:
        $IW = '';
        if (!get_option("\x6d\x6f\x5f\163\x61\x6d\x6c\x5f\x67\x72\145\145\164\151\156\x67\137\156\x61\x6d\145")) {
            goto Cey;
        }
        switch (get_option("\155\157\137\x73\x61\x6d\154\x5f\147\162\145\145\x74\151\x6e\x67\137\x6e\141\x6d\145")) {
            case "\125\x53\x45\122\x4e\101\x4d\105":
                $IW = $current_user->user_login;
                goto Qk7;
            case "\105\115\101\111\114":
                $IW = $current_user->user_email;
                goto Qk7;
            case "\x46\x4e\x41\115\105":
                $IW = $current_user->user_firstname;
                goto Qk7;
            case "\x4c\116\x41\115\105":
                $IW = $current_user->user_lastname;
                goto Qk7;
            case "\x46\x4e\101\115\x45\x5f\x4c\116\101\115\105":
                $IW = $current_user->user_firstname . "\40" . $current_user->user_lastname;
                goto Qk7;
            case "\x4c\x4e\101\x4d\105\x5f\106\x4e\101\x4d\x45":
                $IW = $current_user->user_lastname . "\40" . $current_user->user_firstname;
                goto Qk7;
            default:
                $IW = $current_user->user_login;
        }
        qZl:
        Qk7:
        Cey:
        if (!empty(trim($IW))) {
            goto N7k;
        }
        $IW = $current_user->user_login;
        N7k:
        $AO = $lI . "\x20" . $IW;
        $lm = "\x4c\157\x67\x6f\165\x74";
        if (!get_option("\155\157\137\x73\x61\x6d\154\x5f\x63\x75\x73\x74\157\155\x5f\154\x6f\147\x6f\x75\164\137\x74\145\x78\164")) {
            goto e22;
        }
        $lm = get_option("\x6d\157\137\x73\x61\155\154\137\x63\165\163\164\157\x6d\137\154\x6f\147\157\x75\x74\137\164\145\170\164");
        e22:
        echo esc_html($AO) . "\40\x7c\40\x3c\x61\x20\x68\162\145\146\x3d\x22" . esc_url(wp_logout_url(home_url())) . "\x22\x20\x74\151\x74\x6c\145\75\x22\154\157\147\157\x75\164\x22\x20\x3e" . esc_html($lm) . "\x3c\x2f\x61\x3e\74\x2f\154\151\x3e";
        $IO = saml_get_current_page_url();
        update_option("\x6c\x6f\x67\157\165\x74\137\x72\x65\x64\151\x72\145\x63\164\137\165\162\x6c", $IO);
        goto vHx;
        mYN:
        $M8 = saml_get_current_page_url();
        echo "\15\12\x9\11\x3c\x73\x63\162\x69\x70\x74\x3e\15\12\11\x9\x66\165\156\x63\x74\x69\x6f\156\40\163\x75\x62\155\x69\164\x53\141\x6d\154\x46\x6f\162\155\50\x29\x7b\40\144\157\143\165\x6d\145\156\164\56\x67\145\x74\105\x6c\x65\x6d\x65\156\164\x42\x79\111\144\x28\42\155\151\156\x69\157\x72\141\156\147\x65\x2d\163\141\x6d\x6c\55\x73\160\x2d\x73\163\x6f\x2d\x6c\x6f\147\151\x6e\55\146\157\x72\x6d\x22\51\56\x73\x75\x62\x6d\151\x74\50\x29\73\x20\x7d\15\12\11\x9\x3c\57\x73\x63\x72\x69\x70\x74\76\15\xa\x9\x9\74\x66\157\x72\155\40\156\x61\155\x65\x3d\42\155\151\x6e\151\x6f\162\x61\156\x67\x65\55\163\141\x6d\154\x2d\x73\160\55\163\163\x6f\55\154\157\x67\151\x6e\x2d\x66\157\162\x6d\42\40\151\144\x3d\x22\155\x69\x6e\151\157\162\141\156\x67\145\55\163\141\155\x6c\55\163\160\55\163\163\x6f\x2d\x6c\157\x67\151\156\x2d\146\x6f\162\155\x22\40\155\x65\x74\x68\x6f\144\x3d\42\160\157\163\x74\42\40\141\x63\x74\x69\x6f\156\75\42\42\76\15\12\11\x9\74\151\156\x70\x75\164\x20\x74\171\x70\x65\x3d\x22\x68\x69\x64\144\145\x6e\42\x20\156\141\155\145\75\42\x6f\160\164\151\x6f\x6e\42\40\166\141\154\x75\145\x3d\42\163\x61\x6d\x6c\x5f\165\x73\x65\x72\x5f\x6c\157\x67\151\x6e\x22\x20\57\x3e\15\12\11\x9\74\x69\156\x70\x75\x74\40\164\171\x70\145\x3d\42\x68\x69\144\144\145\x6e\x22\x20\x6e\141\155\145\x3d\x22\x72\145\x64\x69\x72\x65\x63\164\137\164\157\42\x20\166\141\x6c\x75\145\x3d\x22" . esc_url($M8) . "\42\x20\57\76\xd\xa\xd\xa\11\x9\74\146\x6f\x6e\164\x20\163\x69\x7a\x65\75\42\53\x31\42\x20\163\164\171\x6c\x65\75\x22\x76\x65\162\x74\151\x63\141\154\55\x61\x6c\151\147\x6e\x3a\x74\157\x70\73\42\76\x20\74\x2f\x66\x6f\156\x74\76";
        $je = get_option("\163\x61\x6d\154\137\x69\x64\145\x6e\x74\151\164\171\137\156\141\x6d\x65");
        if (!empty($je)) {
            goto dHt;
        }
        echo "\120\154\145\141\x73\145\40\x63\157\x6e\146\x69\x67\165\162\x65\40\x74\x68\x65\x20\x6d\151\156\x69\x4f\x72\x61\x6e\147\145\x20\123\x41\115\x4c\40\x50\154\165\147\x69\x6e\x20\146\x69\162\x73\164\56";
        goto XGo;
        dHt:
        $dU = "\114\157\147\151\x6e\x20\167\151\x74\150\x20\x23\x23\x49\104\120\x23\x23";
        if (!get_option("\155\157\x5f\x73\141\x6d\154\x5f\x63\165\x73\x74\157\155\137\x6c\x6f\147\151\x6e\137\164\145\170\164")) {
            goto APD;
        }
        $dU = get_option("\x6d\157\x5f\163\141\155\x6c\x5f\x63\x75\163\x74\157\155\x5f\154\x6f\147\x69\156\137\164\x65\170\x74");
        APD:
        $dU = str_replace("\x23\x23\111\x44\120\43\x23", $je, $dU);
        echo "\x3c\x61\x20\x68\x72\x65\x66\75\42\43\42\40\x6f\x6e\x43\154\x69\143\x6b\75\x22\163\165\x62\x6d\x69\x74\123\x61\155\x6c\106\157\x72\155\50\x29\x22\76" . esc_html($dU) . "\x3c\57\x61\x3e\74\57\x66\x6f\162\x6d\76";
        XGo:
        if ($this->mo_saml_check_empty_or_null_val(get_option("\155\x6f\x5f\x73\x61\155\154\x5f\162\145\144\151\162\x65\143\x74\137\x65\x72\x72\x6f\162\x5f\x63\157\144\x65"))) {
            goto mRc;
        }
        echo "\x3c\x64\151\x76\76\74\x2f\144\x69\166\76\x3c\x64\x69\x76\40\x74\x69\164\x6c\145\x3d\42\x4c\x6f\x67\151\x6e\40\105\162\162\x6f\x72\42\x3e\74\x66\x6f\x6e\x74\40\x63\x6f\154\157\x72\75\x22\162\145\x64\42\76\x57\145\40\143\x6f\x75\154\144\x20\x6e\157\x74\x20\163\151\147\x6e\x20\x79\157\165\x20\x69\156\x2e\40\120\x6c\x65\141\163\145\40\143\157\156\164\x61\x63\164\40\171\157\165\162\40\x41\x64\x6d\151\x6e\151\163\164\x72\x61\164\157\x72\56\74\57\x66\x6f\156\164\x3e\74\57\x64\151\166\76";
        delete_option("\x6d\x6f\137\x73\x61\x6d\x6c\137\162\145\144\151\x72\145\x63\x74\x5f\x65\x72\x72\x6f\x72\x5f\143\157\x64\x65");
        delete_option("\x6d\x6f\x5f\x73\141\155\154\137\162\x65\144\151\x72\x65\x63\x74\137\145\162\162\x6f\162\137\162\x65\x61\x73\157\x6e");
        mRc:
        echo "\x3c\x61\x20\150\162\145\x66\x3d\42\150\164\x74\160\x3a\x2f\x2f\x6d\x69\x6e\151\x6f\x72\x61\156\147\145\x2e\143\157\x6d\57\x77\x6f\162\144\160\162\145\x73\163\x2d\154\x64\141\x70\x2d\x6c\157\147\x69\156\x22\x20\163\x74\171\154\x65\x3d\42\144\151\x73\x70\154\x61\171\72\156\x6f\156\145\x22\76\x4c\x6f\147\151\156\40\164\157\40\x57\x6f\162\x64\x50\162\145\163\163\40\x75\x73\151\156\x67\x20\114\x44\101\120\74\57\141\x3e\xd\xa\x9\x9\74\x61\x20\x68\x72\145\x66\75\42\150\164\164\160\x3a\57\x2f\155\x69\x6e\151\157\162\141\156\x67\145\x2e\143\157\x6d\x2f\143\154\x6f\165\x64\55\x69\144\145\156\x74\x69\164\x79\x2d\x62\x72\x6f\153\x65\x72\x2d\163\x65\x72\x76\x69\x63\145\42\40\x73\x74\171\x6c\145\x3d\x22\x64\x69\163\160\x6c\x61\171\72\156\157\x6e\x65\42\x3e\x43\154\157\165\144\40\111\144\145\x6e\x74\x69\164\171\40\142\162\x6f\x6b\145\x72\40\x73\x65\x72\x76\x69\143\x65\x3c\x2f\x61\76\15\12\x9\11\x3c\x61\x20\x68\162\x65\x66\x3d\42\150\164\164\160\72\57\57\155\151\156\x69\157\162\x61\156\147\x65\56\x63\x6f\x6d\x2f\x73\x74\x72\x6f\x6e\147\x5f\141\x75\x74\150\42\x20\163\164\171\x6c\145\75\42\144\151\163\x70\154\x61\171\72\156\157\156\x65\x3b\42\76\74\57\x61\x3e\xd\xa\11\11\74\141\x20\150\162\145\x66\x3d\x22\x68\x74\x74\x70\x3a\57\57\x6d\x69\156\x69\x6f\x72\141\x6e\x67\145\x2e\143\x6f\x6d\x2f\163\x69\156\x67\x6c\145\55\x73\x69\x67\x6e\x2d\157\x6e\55\x73\x73\157\42\x20\x73\164\x79\x6c\145\x3d\42\144\x69\x73\x70\154\141\171\72\156\157\x6e\x65\x3b\42\x3e\x3c\57\x61\76\xd\xa\11\x9\74\x61\x20\x68\x72\145\x66\75\x22\x68\164\x74\x70\72\x2f\x2f\x6d\151\x6e\151\x6f\162\x61\156\147\145\56\143\157\155\57\x66\162\141\165\x64\42\40\163\164\x79\154\x65\x3d\42\144\x69\163\x70\x6c\x61\171\x3a\x6e\x6f\156\x65\73\42\76\x3c\57\x61\x3e\15\12\15\12\x9\x9\x9\x3c\x2f\165\154\76\xd\12\x9\x9\74\57\x66\x6f\162\x6d\76";
        vHx:
    }
    public function mo_saml_check_empty_or_null_val($OP)
    {
        if (!(!isset($OP) || empty($OP))) {
            goto R25;
        }
        return true;
        R25:
        return false;
    }
}
function mo_login_validate()
{
    if (!(Mo_License_Service::is_customer_license_valid() && isset($_REQUEST["\157\160\164\x69\157\x6e"]) && $_REQUEST["\x6f\160\x74\x69\x6f\x6e"] == "\x6d\157\163\x61\155\154\x5f\155\145\x74\x61\x64\x61\x74\141")) {
        goto rl0;
    }
    miniorange_generate_metadata();
    rl0:
    if (!(isset($_REQUEST["\x6f\160\164\151\x6f\156"]) && $_REQUEST["\x6f\x70\164\151\x6f\156"] == "\x65\x78\x70\x6f\162\164\137\x63\157\156\x66\151\x67\165\x72\x61\164\x69\x6f\156")) {
        goto BIE;
    }
    if (!(current_user_can("\x6d\x61\x6e\x61\x67\x65\137\x6f\160\164\151\157\x6e\x73") && Mo_License_Service::is_customer_license_valid())) {
        goto q_o;
    }
    miniorange_import_export(true);
    q_o:
    exit;
    BIE:
    if (!Mo_License_Service::is_customer_license_verified()) {
        goto tPe;
    }
    if (!(isset($_REQUEST["\x6f\x70\x74\x69\x6f\x6e"]) && $_REQUEST["\157\160\164\151\157\156"] == "\x73\141\x6d\x6c\x5f\x75\163\x65\x72\137\154\x6f\147\x69\156" || isset($_REQUEST["\x6f\160\x74\x69\157\x6e"]) && $_REQUEST["\x6f\x70\164\151\x6f\156"] == "\164\x65\163\164\x69\x64\160\143\157\x6e\x66\151\147" || isset($_REQUEST["\x6f\160\x74\151\157\156"]) && $_REQUEST["\157\160\164\151\157\x6e"] == "\x67\145\x74\x73\x61\x6d\154\x72\145\x71\165\x65\x73\x74" || isset($_REQUEST["\157\x70\x74\x69\x6f\x6e"]) && $_REQUEST["\157\160\x74\151\157\x6e"] == "\x67\145\x74\x73\x61\x6d\x6c\162\x65\x73\x70\157\x6e\163\145")) {
        goto q_X;
    }
    if (!mo_saml_is_sp_configured()) {
        goto rHT;
    }
    if (!(is_user_logged_in() && $_REQUEST["\x6f\160\164\x69\x6f\x6e"] == "\163\x61\x6d\154\x5f\x75\163\x65\x72\137\154\157\x67\x69\x6e")) {
        goto qEk;
    }
    if (!isset($_REQUEST["\162\x65\x64\151\x72\x65\x63\x74\137\x74\x6f"])) {
        goto NnI;
    }
    $O3 = SAMLSPUtilities::mo_saml_sanitize_url($_REQUEST["\162\x65\144\151\162\x65\143\x74\137\164\x6f"]);
    wp_safe_redirect($O3);
    exit;
    NnI:
    return;
    qEk:
    $lV = get_option("\x6d\x6f\x5f\163\141\x6d\x6c\137\163\160\137\x62\141\x73\x65\x5f\165\x72\x6c");
    if (!empty($lV)) {
        goto jzv;
    }
    $lV = home_url();
    jzv:
    if ($_REQUEST["\x6f\x70\x74\151\x6f\156"] == "\164\145\163\x74\x69\x64\x70\143\x6f\x6e\x66\x69\x67" and isset($_REQUEST["\x6e\x65\167\143\x65\162\x74"])) {
        goto uLp;
    }
    if ($_REQUEST["\157\x70\x74\x69\x6f\156"] == "\x74\x65\x73\164\151\x64\x70\x63\x6f\156\146\151\x67") {
        goto wU0;
    }
    if ($_REQUEST["\157\160\164\151\157\156"] == "\x67\145\164\x73\x61\x6d\x6c\x72\x65\161\x75\145\163\164") {
        goto Mpp;
    }
    if (get_option("\x6d\x6f\x5f\163\x61\x6d\x6c\137\162\x65\154\x61\171\137\x73\164\x61\x74\x65") && get_option("\155\157\137\163\141\155\x6c\137\x72\x65\154\141\171\137\x73\164\141\x74\145") != '') {
        goto EkG;
    }
    if (isset($_REQUEST["\162\145\x64\151\162\145\x63\164\x5f\164\x6f"])) {
        goto etZ;
    }
    $HK = wp_get_referer();
    goto tqz;
    uLp:
    $HK = "\164\145\x73\164\116\145\167\103\145\x72\164\151\x66\x69\x63\141\164\145";
    goto tqz;
    wU0:
    $HK = "\x74\145\x73\164\126\141\154\x69\144\x61\164\x65";
    goto tqz;
    Mpp:
    $HK = "\x64\x69\x73\160\154\141\x79\x53\101\115\114\x52\x65\x71\x75\x65\x73\x74";
    goto tqz;
    EkG:
    $HK = get_option("\155\157\137\x73\141\x6d\154\x5f\162\145\154\x61\x79\x5f\x73\x74\x61\164\x65");
    goto tqz;
    etZ:
    $HK = SAMLSPUtilities::mo_saml_sanitize_url($_REQUEST["\162\x65\x64\151\x72\145\x63\x74\137\164\157"]);
    tqz:
    if (!empty($HK)) {
        goto c_P;
    }
    $HK = $lV;
    c_P:
    $Ds = htmlspecialchars_decode(get_option("\163\141\x6d\154\137\154\157\x67\x69\x6e\137\165\x72\154"));
    $AB = get_option("\163\x61\x6d\154\x5f\x6c\157\147\x69\156\x5f\x62\x69\x6e\144\151\x6e\147\x5f\164\171\x70\145");
    $yT = get_option("\155\157\137\163\x61\155\154\x5f\x66\157\162\x63\x65\137\x61\165\164\x68\x65\156\x74\x69\143\x61\x74\151\157\x6e");
    $Jy = $lV . "\x2f";
    $W1 = get_option("\x6d\x6f\137\163\x61\x6d\x6c\x5f\x73\x70\x5f\145\x6e\164\151\x74\171\x5f\x69\144");
    if (!empty($W1)) {
        goto JzI;
    }
    $W1 = $lV . "\57\x77\160\55\143\x6f\x6e\164\145\156\x74\57\x70\154\x75\x67\x69\156\x73\x2f\x6d\x69\x6e\151\157\162\x61\x6e\x67\145\x2d\x73\141\155\x6c\x2d\62\60\x2d\163\151\x6e\x67\x6c\x65\55\163\x69\x67\x6e\x2d\157\156\x2f";
    JzI:
    $L2 = get_option("\x73\x61\x6d\x6c\x5f\156\x61\155\145\x69\x64\x5f\146\x6f\162\155\x61\x74");
    if (!empty($L2)) {
        goto fNG;
    }
    $L2 = "\x31\56\x31\x3a\156\x61\x6d\145\x69\144\x2d\x66\x6f\x72\155\141\x74\x3a\x65\155\x61\x69\x6c\101\x64\x64\162\145\163\163";
    fNG:
    $XR = SAMLSPUtilities::createAuthnRequest($Jy, $W1, $Ds, $yT, $AB, $L2);
    $me = $Ds;
    if (strpos($Ds, "\77") !== false) {
        goto oQ4;
    }
    $me .= "\x3f";
    goto Ub4;
    oQ4:
    $me .= "\46";
    Ub4:
    cldjkasjdksalc();
    $HK = mo_saml_get_relay_state($HK);
    $HK = empty($HK) ? "\57" : $HK;
    if (empty($AB) || $AB == "\x48\164\x74\x70\122\x65\144\x69\x72\x65\143\x74") {
        goto XAM;
    }
    if (!(empty(get_option("\x73\x61\x6d\x6c\x5f\162\145\x71\x75\x65\163\x74\137\163\x69\x67\x6e\x65\144")) || get_option("\x73\x61\155\154\137\162\x65\161\x75\145\x73\x74\137\x73\151\147\x6e\x65\144") == "\x75\156\143\150\145\143\x6b\145\x64")) {
        goto NFt;
    }
    $x7 = base64_encode($XR);
    SAMLSPUtilities::postSAMLRequest($Ds, $x7, $HK);
    exit;
    NFt:
    $TR = '';
    $Qh = '';
    if ($_REQUEST["\157\x70\x74\x69\x6f\x6e"] == "\164\145\163\x74\151\x64\160\x63\x6f\156\146\151\147" && isset($_REQUEST["\x6e\x65\x77\143\145\x72\164"])) {
        goto dH1;
    }
    $x7 = SAMLSPUtilities::signXML($XR, "\x4e\141\x6d\145\111\104\120\157\x6c\151\143\171");
    goto m7G;
    dH1:
    $x7 = SAMLSPUtilities::signXML($XR, "\116\x61\155\145\111\104\120\157\x6c\151\x63\x79", true);
    m7G:
    SAMLSPUtilities::postSAMLRequest($Ds, $x7, $HK);
    update_option("\155\x6f\137\163\x61\155\154\x5f\x6e\x65\x77\x5f\143\x65\162\164\137\x74\145\x73\x74", true);
    goto hfQ;
    XAM:
    if (!(empty(get_option("\x73\x61\155\154\x5f\162\x65\161\x75\145\x73\164\x5f\163\151\147\156\x65\x64")) || get_option("\x73\x61\155\x6c\x5f\x72\145\x71\x75\x65\x73\x74\137\163\x69\x67\x6e\145\x64") == "\x75\x6e\x63\150\145\x63\153\x65\144")) {
        goto q12;
    }
    $me .= "\x53\x41\115\x4c\x52\145\161\x75\145\x73\x74\x3d" . $XR . "\x26\x52\x65\154\141\x79\123\x74\141\x74\145\x3d" . urlencode($HK);
    header("\x63\x61\143\150\145\x2d\143\x6f\156\x74\x72\x6f\154\72\x20\x6d\x61\x78\x2d\141\147\x65\x3d\x30\54\x20\x70\162\x69\x76\141\164\145\54\40\156\x6f\55\x73\x74\157\x72\145\x2c\40\x6e\x6f\x2d\x63\x61\143\x68\145\x2c\40\x6d\165\163\164\x2d\162\x65\x76\x61\154\151\x64\x61\x74\145");
    header("\114\x6f\x63\x61\164\x69\157\156\72\40" . $me);
    exit;
    q12:
    $XR = "\x53\101\115\114\122\145\161\x75\145\x73\x74\75" . $XR . "\x26\x52\x65\x6c\141\171\x53\x74\141\164\x65\x3d" . urlencode($HK) . "\x26\123\151\147\x41\154\x67\75" . urlencode(XMLSecurityKey::RSA_SHA256);
    $Su = array("\164\x79\x70\145" => "\160\x72\151\x76\x61\164\145");
    $CD = new XMLSecurityKey(XMLSecurityKey::RSA_SHA256, $Su);
    if ($_REQUEST["\x6f\160\x74\x69\x6f\x6e"] == "\164\145\x73\164\151\x64\160\143\x6f\x6e\x66\151\x67" && isset($_REQUEST["\x6e\x65\167\x63\145\x72\x74"])) {
        goto wRZ;
    }
    $We = get_option("\x6d\157\137\x73\141\155\x6c\137\143\165\162\x72\145\x6e\164\x5f\143\x65\162\x74\x5f\x70\162\151\x76\x61\164\x65\x5f\153\x65\171");
    goto zzF;
    wRZ:
    $We = file_get_contents(plugin_dir_path(__FILE__) . "\x72\x65\163\157\x75\x72\143\x65\x73" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Private_Key);
    zzF:
    $CD->loadKey($We, false);
    $G8 = new XMLSecurityDSig();
    $KT = $CD->signData($XR);
    $KT = base64_encode($KT);
    $me .= $XR . "\46\x53\x69\x67\x6e\141\164\x75\162\x65\75" . urlencode($KT);
    header("\x63\141\x63\x68\x65\x2d\143\157\156\x74\162\157\154\72\x20\x6d\141\x78\x2d\x61\x67\145\x3d\x30\x2c\x20\x70\162\x69\x76\x61\x74\145\54\x20\156\157\55\x73\x74\157\162\145\54\x20\x6e\x6f\55\143\x61\x63\150\x65\54\x20\x6d\165\163\x74\x2d\162\145\166\141\154\x69\x64\x61\164\x65");
    header("\x4c\157\143\141\164\151\157\156\72\x20" . $me);
    exit;
    hfQ:
    rHT:
    q_X:
    if (!(isset($_REQUEST["\x53\101\115\x4c\122\x65\163\x70\157\156\x73\145"]) && !empty($_REQUEST["\x53\x41\x4d\x4c\122\145\x73\160\157\x6e\163\x65"]))) {
        goto Opy;
    }
    if (isset($_POST["\122\145\x6c\141\171\x53\164\141\164\x65"]) && !empty($_POST["\122\x65\154\x61\x79\x53\164\x61\164\145"]) && $_POST["\122\x65\154\x61\171\x53\164\141\164\145"] != "\57") {
        goto avS;
    }
    $yO = '';
    goto C06;
    avS:
    $yO = htmlspecialchars_decode($_POST["\122\145\154\x61\171\123\x74\141\164\145"]);
    C06:
    if (!(!mo_saml_is_customer_registered_saml() || !mo_saml_is_sp_configured())) {
        goto tbH;
    }
    return;
    tbH:
    $lV = get_option("\155\157\x5f\x73\141\x6d\154\x5f\x73\x70\x5f\142\x61\163\145\x5f\165\x72\x6c");
    if (!empty($lV)) {
        goto noQ;
    }
    $lV = home_url();
    noQ:
    $lU = htmlspecialchars($_REQUEST["\123\101\x4d\114\122\x65\x73\x70\157\156\163\145"]);
    $lU = SAMLSPUtilities::validate_compressed_xml($lU, "\123\101\x4d\114\x52\145\163\160\157\x6e\163\145");
    $PP = SAMLSPUtilities::mo_saml_safe_load_xml($lU);
    $Yl = $PP->firstChild;
    $eI = $PP->documentElement;
    $oo = new DOMXpath($PP);
    $oo->registerNamespace("\x73\141\155\x6c\160", "\165\x72\156\72\x6f\141\163\x69\163\72\x6e\x61\155\145\x73\72\x74\x63\72\123\101\115\x4c\x3a\x32\x2e\60\x3a\160\162\157\x74\x6f\143\157\x6c");
    $oo->registerNamespace("\x73\141\x6d\154", "\165\x72\x6e\72\x6f\x61\163\x69\163\72\156\141\155\145\x73\x3a\x74\x63\72\123\101\115\x4c\72\x32\56\60\72\141\x73\x73\x65\x72\x74\x69\157\156");
    if ($Yl->localName == "\x4c\x6f\147\x6f\x75\164\x52\145\x73\160\157\x6e\163\145") {
        goto Wjy;
    }
    $gB = $oo->query("\x2f\163\141\155\x6c\160\x3a\x52\145\163\160\x6f\156\x73\x65\57\163\141\x6d\154\x70\72\123\164\141\x74\x75\x73\x2f\x73\x61\155\x6c\160\x3a\x53\x74\141\164\165\163\x43\x6f\144\145", $eI);
    $oe = $gB->item(0)->getAttribute("\126\141\x6c\x75\x65");
    $l9 = $oo->query("\57\163\x61\x6d\x6c\x70\72\122\145\163\160\157\x6e\163\145\57\163\x61\x6d\x6c\160\x3a\x53\x74\141\164\x75\x73\57\x73\141\x6d\154\160\72\x53\x74\x61\164\x75\x73\115\145\x73\x73\141\147\x65", $eI)->item(0);
    if (empty($l9)) {
        goto zlE;
    }
    $l9 = $l9->nodeValue;
    zlE:
    $Ly = explode("\72", $oe);
    $gB = $Ly[7];
    if (!($gB != "\x53\x75\x63\143\145\x73\163")) {
        goto NUY;
    }
    show_status_error($gB, $yO, $l9);
    NUY:
    $Jy = $lV . "\57";
    update_option("\115\117\137\123\101\x4d\x4c\137\122\105\x53\x50\x4f\x4e\123\x45", base64_encode($lU));
    if (!($yO == "\x74\145\x73\x74\x56\141\154\151\x64\x61\164\x65" && !Mo_License_Service::is_customer_license_valid())) {
        goto iAq;
    }
    wp_die("\x3c\142\76\x5b\x57\120\123\x41\115\x4c\x45\x52\122\x30\62\71\135\x3c\x2f\x62\76\40\x57\x65\40\143\157\x75\x6c\144\x20\x6e\157\164\x20\163\151\x67\156\40\x79\x6f\165\40\151\156\56\x20\x50\154\145\141\x73\145\40\x63\157\x6e\x74\x61\x63\x74\x20\171\157\165\162\x20\141\x64\155\x69\156\151\x73\x74\162\x61\x74\x6f\x72\40\x77\x69\x74\150\40\x74\150\145\x20\155\145\156\x74\151\x6f\x6e\x65\x64\40\x63\157\x64\x65\x2e", "\x4c\151\143\145\x6e\163\145\40\x69\163\40\x65\x78\x70\151\x72\145\144");
    iAq:
    if ($yO == "\x74\145\x73\164\x4e\145\x77\x43\145\162\164\151\x66\151\143\141\x74\145") {
        goto exv;
    }
    $lU = new SAML2SPResponse($Yl, get_option("\x6d\157\x5f\x73\141\155\x6c\x5f\x63\x75\162\x72\145\156\164\137\143\145\x72\x74\x5f\160\162\151\x76\141\x74\x65\x5f\153\145\x79"));
    goto Rb3;
    exv:
    $mk = file_get_contents(plugin_dir_path(__FILE__) . "\x72\x65\163\157\x75\x72\x63\145\x73" . DIRECTORY_SEPARATOR . mo_options_enum_default_sp_certificate::SP_Private_Key);
    $lU = new SAML2SPResponse($Yl, $mk);
    Rb3:
    $Jq = $lU->getSignatureData();
    $Or = current($lU->getAssertions())->getSignatureData();
    $je = apply_filters("\155\x6f\137\x73\141\155\154\x5f\x66\x69\154\164\145\x72\137\151\x64\x65\x6e\164\x69\x74\x79\x5f\160\x72\157\x76\151\x64\145\x72\x73", array(), $lU);
    if (!empty($je) && is_array($je)) {
        goto jV0;
    }
    $X6 = get_option("\163\141\155\154\137\x69\x73\x73\x75\145\x72");
    $LX = maybe_unserialize(get_option("\163\141\x6d\x6c\137\x78\65\60\x39\x5f\x63\x65\x72\164\x69\146\151\x63\x61\164\145"));
    goto fVG;
    jV0:
    $X6 = $je["\x69\163\x73\x75\145\x72"];
    $LX = maybe_unserialize($je["\143\145\162\x74\106\x72\157\155\x50\x6c\x75\147\151\x6e"]);
    fVG:
    if (!(empty($Or) && empty($Jq))) {
        goto Wam;
    }
    if ($yO == "\164\x65\163\x74\126\x61\154\x69\144\141\164\x65" or $yO == "\x74\145\x73\x74\116\145\x77\x43\x65\162\164\151\146\151\x63\141\164\145") {
        goto w76;
    }
    wp_die("\127\x65\x20\x63\157\x75\x6c\x64\x20\x6e\x6f\164\x20\x73\151\147\x6e\40\171\157\x75\x20\151\x6e\56\x20\x50\x6c\x65\141\x73\145\x20\x63\x6f\x6e\x74\x61\x63\x74\x20\141\144\155\x69\x6e\x69\163\164\x72\x61\x74\x6f\162", "\x45\162\x72\157\x72\x3a\40\x49\156\x76\141\x6c\151\x64\40\123\x41\115\114\40\x52\145\163\x70\157\156\163\145");
    goto Vsf;
    w76:
    $et = mo_options_error_constants::Error_no_certificate;
    $lh = mo_options_error_constants::Cause_no_certificate;
    echo "\x3c\x64\151\x76\x20\x73\x74\171\x6c\145\75\42\x66\157\156\164\55\x66\141\x6d\151\154\x79\72\x43\141\154\x69\x62\x72\151\73\x70\x61\144\x64\x69\x6e\x67\72\60\40\63\x25\73\x22\x3e\15\xa\x9\11\x9\x9\11\x3c\144\x69\x76\40\163\x74\171\154\x65\x3d\x22\143\x6f\154\157\162\72\x20\43\141\x39\64\x34\x34\62\x3b\x62\x61\143\153\147\162\x6f\165\156\144\x2d\x63\157\154\x6f\x72\72\x20\43\146\x32\x64\x65\x64\x65\73\x70\x61\144\144\151\156\x67\x3a\40\61\65\x70\170\73\155\141\x72\147\x69\156\x2d\142\157\164\x74\157\155\x3a\40\x32\x30\x70\x78\73\164\145\170\x74\55\141\154\x69\147\x6e\x3a\143\145\x6e\x74\x65\162\73\142\x6f\x72\x64\x65\162\x3a\61\160\x78\x20\x73\157\x6c\151\x64\x20\x23\105\66\x42\63\102\62\x3b\x66\157\x6e\164\x2d\x73\151\172\145\x3a\x31\x38\160\x74\73\42\76\40\x45\x52\122\117\122\74\x2f\x64\151\166\76\15\xa\11\x9\x9\x9\11\74\x64\x69\166\40\163\x74\x79\154\145\75\x22\143\157\x6c\157\162\x3a\40\x23\141\x39\64\64\64\x32\x3b\146\x6f\156\x74\x2d\163\x69\172\145\72\x31\64\160\164\73\40\x6d\x61\x72\147\151\156\55\x62\x6f\x74\164\x6f\x6d\x3a\x32\60\160\x78\x3b\42\76\74\160\x3e\x3c\x73\164\162\x6f\x6e\147\x3e\105\x72\162\157\x72\40\x20\72" . esc_html($et) . "\40\x3c\57\163\x74\162\x6f\156\147\x3e\74\x2f\x70\x3e\xd\12\11\x9\x9\11\11\15\12\x9\x9\x9\11\11\x3c\x70\x3e\74\163\x74\162\157\156\x67\76\120\157\x73\x73\151\142\154\145\x20\103\141\165\163\145\72\x20" . esc_html($lh) . "\74\57\x73\x74\x72\x6f\156\x67\x3e\74\x2f\160\x3e\15\12\11\x9\x9\11\11\xd\12\11\11\x9\11\11\74\57\x64\x69\x76\x3e\74\x2f\144\x69\166\x3e";
    mo_saml_download_logs($et, $lh);
    exit;
    Vsf:
    Wam:
    $vF = '';
    if (is_array($LX)) {
        goto xUu;
    }
    $LL = XMLSecurityKey::getRawThumbprint($LX);
    $LL = mo_saml_convert_to_windows_iconv($LL);
    $LL = preg_replace("\57\134\163\x2b\x2f", '', $LL);
    if (empty($Jq)) {
        goto gcC;
    }
    $vF = SAMLSPUtilities::processResponse($Jy, $LL, $Jq, $lU, 0, $yO);
    gcC:
    if (empty($Or)) {
        goto g2G;
    }
    $vF = SAMLSPUtilities::processResponse($Jy, $LL, $Or, $lU, 0, $yO);
    g2G:
    goto b5B;
    xUu:
    foreach ($LX as $CD => $OP) {
        $LL = XMLSecurityKey::getRawThumbprint($OP);
        $LL = mo_saml_convert_to_windows_iconv($LL);
        $LL = preg_replace("\x2f\x5c\x73\x2b\57", '', $LL);
        if (empty($Jq)) {
            goto jpK;
        }
        $vF = SAMLSPUtilities::processResponse($Jy, $LL, $Jq, $lU, $CD, $yO);
        jpK:
        if (empty($Or)) {
            goto RPm;
        }
        $vF = SAMLSPUtilities::processResponse($Jy, $LL, $Or, $lU, $CD, $yO);
        RPm:
        if (!$vF) {
            goto k47;
        }
        goto tx_;
        k47:
        mjH:
    }
    tx_:
    b5B:
    if ($Jq) {
        goto C_J;
    }
    if ($Or) {
        goto p6W;
    }
    goto AxJ;
    C_J:
    $Pu = $Jq["\103\x65\162\x74\x69\146\151\x63\x61\164\x65\163"][0];
    goto AxJ;
    p6W:
    $Pu = $Or["\103\x65\x72\x74\x69\146\151\x63\x61\164\145\x73"][0];
    AxJ:
    if ($vF) {
        goto pQf;
    }
    if ($yO == "\x74\x65\163\x74\x56\141\x6c\x69\x64\x61\x74\145" or $yO == "\164\145\163\x74\x4e\145\x77\103\145\x72\x74\x69\146\x69\143\x61\x74\145") {
        goto TuB;
    }
    wp_die("\127\x65\x20\x63\157\x75\154\144\40\156\x6f\164\40\x73\151\x67\x6e\40\x79\x6f\165\x20\x69\156\x2e\40\x50\x6c\145\x61\x73\x65\40\x63\157\x6e\x74\141\143\164\40\141\x64\155\151\156\151\163\x74\162\x61\x74\157\162", "\x45\162\162\x6f\162\x3a\40\111\156\x76\x61\x6c\x69\144\x20\x53\101\x4d\114\40\122\145\163\160\157\x6e\x73\x65");
    goto ATR;
    TuB:
    $et = mo_options_error_constants::Error_wrong_certificate;
    $lh = mo_options_error_constants::Cause_wrong_certificate;
    $jA = "\55\55\x2d\55\55\x42\x45\x47\111\116\40\x43\105\x52\124\x49\x46\111\103\101\124\105\55\55\x2d\x2d\x2d\74\x62\x72\x3e" . chunk_split($Pu, 64) . "\74\142\162\76\55\55\x2d\55\x2d\x45\x4e\104\40\103\105\x52\124\111\x46\111\103\x41\124\x45\x2d\55\55\x2d\55";
    echo "\74\144\x69\166\x20\x73\x74\171\154\145\75\42\146\x6f\156\164\x2d\146\141\x6d\x69\x6c\171\72\x43\141\154\151\x62\x72\x69\x3b\160\x61\x64\144\151\156\147\72\x30\40\63\45\x3b\42\x3e";
    echo "\x3c\x64\151\x76\40\163\x74\x79\154\145\x3d\x22\x63\157\154\157\x72\x3a\40\43\x61\71\64\x34\x34\62\73\x62\141\143\153\x67\162\157\165\156\144\55\143\157\x6c\x6f\x72\x3a\x20\x23\x66\x32\144\145\144\145\x3b\160\141\x64\144\151\x6e\x67\72\40\61\65\160\x78\73\x6d\141\162\147\x69\x6e\55\x62\157\x74\x74\x6f\x6d\x3a\x20\62\x30\x70\x78\73\164\x65\x78\x74\x2d\x61\x6c\151\147\x6e\72\x63\x65\156\x74\145\162\x3b\142\157\162\x64\145\162\x3a\61\160\170\x20\163\157\154\151\144\40\43\x45\66\x42\63\102\62\73\x66\x6f\156\164\55\x73\151\172\145\72\x31\x38\x70\164\73\x22\76\x20\x45\122\x52\x4f\x52\x3c\57\x64\151\166\x3e\15\xa\x9\11\x9\11\11\x9\x3c\x64\151\x76\x20\163\x74\x79\x6c\145\x3d\x22\x63\x6f\154\x6f\162\72\x20\x23\141\x39\x34\x34\x34\62\73\x66\157\x6e\x74\x2d\163\151\x7a\x65\x3a\x31\64\x70\x74\73\x20\x6d\x61\x72\x67\x69\156\x2d\142\x6f\x74\164\x6f\155\72\x32\x30\160\170\73\42\x3e\74\x70\76\x3c\163\164\x72\157\x6e\x67\76\105\x72\162\x6f\162\72" . esc_html($et) . "\40\74\57\x73\x74\162\157\x6e\147\x3e\74\x2f\160\76\15\12\11\x9\11\x9\x9\11\xd\12\11\11\11\x9\x9\x9\74\160\x3e\x3c\163\164\x72\157\x6e\147\x3e\120\157\x73\x73\x69\x62\x6c\x65\40\103\x61\x75\163\x65\72\x20" . esc_html($lh) . "\74\x2f\x73\164\x72\x6f\156\x67\76\x3c\57\x70\76\xd\12\x9\11\11\11\x9\x9\74\x70\x3e\74\163\x74\x72\x6f\156\x67\x3e\x43\x65\x72\164\151\146\x69\x63\141\164\145\x20\x66\157\x75\x6e\144\40\x69\156\x20\x53\x41\115\114\x20\x52\145\163\x70\x6f\x6e\x73\x65\72\x20\x3c\57\163\x74\162\x6f\156\x67\76\74\146\157\156\164\40\x66\x61\143\x65\75\x22\103\x6f\x75\162\x69\x65\x72\40\116\x65\x77\42\x3b\x66\x6f\x6e\164\55\x73\x69\172\145\72\61\60\160\x74\x3e\x3c\142\x72\76\x3c\x62\162\x3e" . wp_kses($jA, array("\x62\x72" => array())) . "\x3c\x2f\x70\76\74\x2f\146\x6f\156\x74\x3e\xd\12\x9\11\x9\11\11\x9\74\x70\x3e\74\x73\164\x72\x6f\156\x67\76\x53\157\154\x75\164\x69\x6f\x6e\72\x20\74\57\x73\164\162\x6f\156\x67\76\x3c\x2f\160\76\15\12\11\11\x9\11\x9\11\74\x6f\154\76\15\12\x9\x9\x9\11\x9\11\x9\x3c\154\x69\76\x43\157\160\171\40\x70\141\163\164\145\x20\x74\x68\x65\x20\143\x65\x72\x74\151\x66\151\143\141\x74\x65\x20\x70\x72\x6f\166\x69\144\145\x64\x20\x61\x62\x6f\x76\145\40\151\156\40\x58\65\60\x39\40\103\x65\x72\x74\x69\x66\x69\x63\141\164\145\x20\165\156\x64\x65\x72\x20\123\145\162\166\x69\x63\x65\40\120\162\157\x76\151\144\x65\x72\x20\123\145\x74\165\x70\x20\x74\x61\142\x2e\x3c\x2f\154\151\76\15\xa\11\11\11\x9\x9\11\11\x3c\154\151\x3e\x49\x66\40\151\163\x73\x75\x65\x20\x70\145\162\x73\x69\163\164\163\x20\144\x69\x73\x61\x62\x6c\145\40\x3c\x62\76\103\x68\x61\162\141\x63\164\145\x72\x20\145\x6e\x63\x6f\x64\x69\156\147\x3c\57\142\x3e\x20\x75\x6e\144\145\x72\x20\123\145\x72\x76\151\143\145\40\120\162\157\x76\144\145\x72\x20\x53\145\x74\x75\x70\40\164\x61\142\56\74\57\x6c\151\x3e\xd\xa\x9\11\x9\11\x9\x9\x3c\x2f\x6f\x6c\76\40\11\11\15\xa\11\11\x9\11\x9\x9\x3c\57\x64\151\166\x3e\15\12\x9\11\11\x9\x9\x9\x9\74\x2f\x64\x69\x76\x3e";
    mo_saml_download_logs($et, $lh);
    exit;
    ATR:
    pQf:
    $W1 = get_option("\x6d\x6f\x5f\163\141\x6d\154\x5f\163\160\x5f\x65\156\164\x69\164\x79\137\x69\144");
    if (!empty($W1)) {
        goto iHw;
    }
    $W1 = $lV . "\57\167\x70\55\143\157\x6e\x74\x65\156\x74\x2f\x70\x6c\x75\x67\x69\x6e\163\57\x6d\x69\x6e\151\x6f\162\x61\x6e\x67\x65\x2d\x73\141\x6d\154\55\x32\x30\x2d\x73\151\x6e\147\x6c\145\x2d\163\151\147\x6e\55\157\156\x2f";
    iHw:
    SAMLSPUtilities::validateIssuerAndAudience($lU, $W1, $X6, $yO);
    $kZ = current($lU->getAssertions())->getNotOnOrAfter();
    $iD = current($lU->getAssertions())->getId();
    if ($kZ !== null) {
        goto CaD;
    }
    $pK = 15 * MINUTE_IN_SECONDS;
    goto ePx;
    CaD:
    $pK = $kZ - time() + 300;
    ePx:
    $MA = get_transient($iD);
    if (false === $MA) {
        goto CzZ;
    }
    wp_die("\x57\x65\40\x63\157\165\x6c\x64\x20\156\x6f\x74\x20\x73\151\147\x6e\x20\171\157\x75\x20\x69\x6e\56\x20\x50\x6c\145\x61\x73\x65\40\x63\x6f\x6e\x74\x61\x63\x74\x20\x79\157\x75\162\x20\163\151\x74\x65\x20\x61\x64\x6d\x69\156\151\163\164\x72\141\x74\157\162\56", "\105\x72\162\x6f\162\72\x20\104\x75\x70\x6c\x69\x63\x61\164\x65\x20\123\101\x4d\114\x20\x52\x65\163\x70\157\156\x73\145");
    goto hpz;
    CzZ:
    set_transient($iD, "\145\x78\151\x73\164\x65\144", $pK);
    hpz:
    $o2 = current(current($lU->getAssertions())->getNameId());
    $gD = current($lU->getAssertions())->getAttributes();
    $gD["\116\141\155\x65\x49\104"] = array("\60" => $o2);
    $UK = current($lU->getAssertions())->getSessionIndex();
    mo_saml_checkMapping($gD, $yO, $UK);
    goto RqV;
    Wjy:
    header("\114\157\143\x61\164\x69\157\x6e\72\40" . home_url());
    exit;
    RqV:
    Opy:
    tPe:
}
function cldjkasjdksalc()
{
    $An = plugin_dir_path(__FILE__);
    $e2 = wp_upload_dir();
    $ba = home_url();
    $ba = trim($ba, "\57");
    if (preg_match("\x23\x5e\150\x74\164\x70\50\x73\x29\77\x3a\x2f\x2f\x23", $ba)) {
        goto CH7;
    }
    $ba = "\x68\164\164\160\x3a\x2f\57" . $ba;
    CH7:
    $KQ = parse_url($ba);
    $Nz = preg_replace("\57\x5e\x77\x77\167\x5c\56\57", '', $KQ["\x68\157\x73\164"]);
    $cM = $Nz . "\55" . $e2["\142\x61\x73\145\x64\x69\162"];
    $n9 = hash_hmac("\x73\150\x61\62\x35\x36", $cM, "\x34\104\x48\146\152\147\146\x6a\141\x73\x6e\144\x66\x73\141\x6a\146\x48\x47\x4a");
    if (is_writable($An . "\154\x69\143\145\156\x73\x65")) {
        goto kiV;
    }
    $vX = "\142\107\x4e\x6b\141\x6d\164\150\x63\x32\160\x6b\x61\x33\x4e\x68\x59\62\167\x3d";
    $bv = base64_decode($vX);
    $ws = get_option($bv);
    if (empty($ws)) {
        goto AHi;
    }
    $fB = str_rot13($ws);
    AHi:
    goto HJv;
    kiV:
    $ws = file_get_contents($An . "\x6c\x69\143\x65\x6e\x73\x65");
    if (!$ws) {
        goto Y32;
    }
    $fB = base64_encode($ws);
    Y32:
    HJv:
    if (!empty($ws)) {
        goto mQ0;
    }
    $kK = "\124\107\x6c\152\132\127\x35\172\x5a\x53\102\x47\x61\x57\x78\x6c\111\x47\x31\x70\x63\x33\x4e\160\142\155\143\147\x5a\x6e\112\x76\142\x53\x42\x30\141\x47\x55\147\143\x47\170\x31\x5a\62\154\x75\x4c\147\75\x3d";
    $dy = base64_decode($kK);
    wp_die(esc_html($dy));
    mQ0:
    if (strpos($fB, $n9) !== false) {
        goto DqT;
    }
    $J8 = new Customersaml();
    $CD = get_option("\155\x6f\137\163\x61\x6d\x6c\137\x63\165\163\164\x6f\155\x65\x72\137\164\x6f\x6b\x65\156");
    $AR = AESEncryption::decrypt_data(get_option("\163\x6d\154\137\154\x6b"), $CD);
    $qi = $J8->mo_saml_vl($AR, false);
    if ($qi) {
        goto Xii;
    }
    return;
    Xii:
    $qi = json_decode($qi, true);
    if (strcasecmp($qi["\x73\x74\x61\x74\x75\x73"], "\123\x55\103\x43\x45\123\123") == 0) {
        goto NXj;
    }
    $FN = "\x53\x57\65\x32\x59\x57\x78\x70\132\103\x42\115\141\x57\116\x6c\x62\156\116\x6c\111\105\132\x76\144\127\65\153\114\x69\x42\121\142\107\126\x68\143\62\x55\147\x59\62\71\165\144\x47\106\x6a\144\103\x42\65\142\x33\x56\171\111\107\106\x6b\142\127\x6c\x75\141\x58\x4e\60\x63\155\x46\60\142\63\111\147\144\107\70\x67\144\130\x4e\154\x49\110\x52\157\132\x53\102\x6a\x62\63\112\x79\132\x57\x4e\x30\111\x47\170\160\x59\62\126\x75\x63\x32\125\165\111\x45\132\x76\x63\x69\102\164\x62\x33\x4a\154\111\107\122\154\144\x47\106\160\142\x48\x4d\x73\111\110\x42\x79\x62\x33\132\x70\132\107\125\x67\144\107\150\154\111\106\x4a\154\132\x6d\126\171\x5a\x57\65\x6a\132\x53\102\112\122\104\157\147\124\125\70\171\116\104\x49\x34\115\124\x41\x79\115\124\x63\167\116\x53\102\x30\x62\171\102\x35\x62\63\x56\171\111\107\x46\x6b\x62\x57\x6c\165\x61\x58\116\x30\143\x6d\106\60\142\x33\x49\147\144\107\x38\147\x59\x32\150\154\x59\x32\163\147\141\x58\121\x67\x64\x57\x35\x6b\132\x58\x49\147\123\x47\x56\163\143\103\101\x6d\x49\105\x5a\102\x55\123\x42\60\x59\127\x49\147\x61\127\64\x67\x64\x47\150\154\x49\x48\102\x73\144\127\x64\160\x62\151\x34\75";
    $G9 = base64_decode($FN);
    $G9 = str_replace("\x48\145\x6c\x70\40\x26\x20\106\101\x51\x20\x74\141\x62\x20\151\156", "\106\x41\x51\163\40\163\145\143\x74\151\157\x6e\x20\x6f\146", $G9);
    $f8 = "\x52\130\x4a\171\142\x33\x49\66\111\x45\154\165\144\155\106\163\x61\x57\121\x67\x54\107\154\x6a\x5a\127\65\172\x5a\121\x3d\75";
    $j4 = base64_decode($f8);
    wp_die(esc_html($G9), esc_html($j4));
    goto RY1;
    NXj:
    $An = plugin_dir_path(__FILE__);
    $ba = home_url();
    $ba = trim($ba, "\x2f");
    if (preg_match("\43\x5e\x68\164\164\x70\x28\163\51\77\72\x2f\57\43", $ba)) {
        goto tin;
    }
    $ba = "\150\x74\x74\x70\x3a\57\x2f" . $ba;
    tin:
    $KQ = parse_url($ba);
    $Nz = preg_replace("\x2f\136\167\x77\x77\134\x2e\57", '', $KQ["\150\157\163\x74"]);
    $e2 = wp_upload_dir();
    $cM = $Nz . "\x2d" . $e2["\142\x61\x73\x65\x64\x69\162"];
    $n9 = hash_hmac("\163\150\x61\62\65\66", $cM, "\x34\x44\x48\x66\152\147\x66\152\x61\163\156\144\x66\163\x61\152\146\110\x47\112");
    $o0 = djkasjdksa();
    $Xo = round(strlen($o0) / rand(2, 20));
    $o0 = substr_replace($o0, $n9, $Xo, 0);
    $vE = base64_decode($o0);
    if (is_writable($An . "\154\x69\x63\145\156\x73\x65")) {
        goto ftK;
    }
    $o0 = str_rot13($o0);
    $vX = "\142\x47\x4e\153\x61\155\x74\x68\143\x32\160\x6b\x61\63\x4e\x68\x59\x32\x77\75";
    $bv = base64_decode($vX);
    update_option($bv, $o0);
    goto KJV;
    ftK:
    file_put_contents($An . "\x6c\151\143\145\156\163\145", $vE);
    KJV:
    return true;
    RY1:
    goto ybN;
    DqT:
    return true;
    ybN:
}
function djkasjdksa()
{
    $e0 = "\41\x7e\x40\43\44\45\136\46\x2a\x28\x29\137\53\x7c\x7b\x7d\74\x3e\77\60\x31\x32\x33\64\x35\66\x37\x38\71\x61\142\x63\x64\x65\x66\x67\150\x69\152\153\154\155\x6e\157\x70\x71\162\163\x74\x75\x76\x77\170\x79\x7a\x41\x42\103\104\x45\106\x47\x48\x49\x4a\x4b\114\x4d\116\117\120\x51\x52\123\124\125\x56\x57\130\x59\132";
    $w5 = strlen($e0);
    $YH = '';
    $tC = 0;
    OKc:
    if (!($tC < 10000)) {
        goto Csl;
    }
    $YH .= $e0[rand(0, $w5 - 1)];
    zbw:
    $tC++;
    goto OKc;
    Csl:
    return $YH;
}
function mo_saml_checkMapping($gD, $yO, $UK)
{
    try {
        $wW = get_option("\x73\141\x6d\154\137\141\155\x5f\x65\155\141\x69\154");
        $a2 = get_option("\163\141\155\154\x5f\x61\155\x5f\165\163\145\162\x6e\x61\x6d\145");
        $NV = get_option("\x73\x61\155\x6c\137\x61\x6d\137\146\x69\162\163\x74\x5f\156\141\x6d\145");
        $IR = get_option("\x73\141\155\154\137\141\x6d\137\154\141\163\x74\137\156\141\155\145");
        $po = get_option("\x73\x61\x6d\x6c\137\141\x6d\137\147\x72\157\x75\160\137\156\141\x6d\x65");
        $aV = get_option("\x73\141\x6d\x6c\x5f\141\155\x5f\x64\145\146\x61\x75\154\x74\137\165\163\145\x72\x5f\x72\157\154\145");
        $D_ = get_option("\163\141\x6d\154\x5f\x61\155\x5f\x64\157\x6e\x74\137\141\154\x6c\x6f\167\137\x75\x6e\154\x69\x73\x74\145\x64\x5f\x75\163\145\162\x5f\162\x6f\x6c\145");
        $Nf = get_option("\x73\x61\x6d\x6c\x5f\x61\155\x5f\x61\143\x63\x6f\x75\x6e\x74\x5f\155\141\164\143\150\x65\x72");
        $kW = '';
        $GA = '';
        if (empty($gD)) {
            goto fUb;
        }
        if (!empty($gD[$NV])) {
            goto QI_;
        }
        $NV = '';
        goto E27;
        QI_:
        $NV = $gD[$NV][0];
        E27:
        if (!empty($gD[$IR])) {
            goto WzK;
        }
        $IR = '';
        goto y_Z;
        WzK:
        $IR = $gD[$IR][0];
        y_Z:
        if (!empty($gD[$a2])) {
            goto xFS;
        }
        $GA = $gD["\x4e\141\155\x65\x49\x44"][0];
        goto uvE;
        xFS:
        $GA = $gD[$a2][0];
        uvE:
        if (!empty($gD[$wW])) {
            goto dpI;
        }
        $kW = $gD["\x4e\x61\x6d\145\x49\104"][0];
        goto x_g;
        dpI:
        $kW = $gD[$wW][0];
        x_g:
        if (!empty($gD[$po])) {
            goto Wwx;
        }
        $po = array();
        goto qNs;
        Wwx:
        $po = $gD[$po];
        qNs:
        if (!empty($Nf)) {
            goto T2w;
        }
        $Nf = "\x65\155\141\151\154";
        T2w:
        fUb:
        if ($yO == "\164\x65\x73\164\x56\141\x6c\x69\x64\141\x74\145") {
            goto yqe;
        }
        if ($yO == "\164\145\163\x74\x4e\x65\167\103\x65\162\164\x69\146\x69\x63\141\x74\x65") {
            goto J38;
        }
        mo_saml_login_user($kW, $NV, $IR, $GA, $po, $D_, $aV, $yO, $Nf, $UK, $gD["\116\141\x6d\145\111\x44"][0], $gD);
        goto u5F;
        yqe:
        update_option("\x6d\157\x5f\163\141\x6d\154\137\x74\x65\163\164", "\124\145\x73\x74\x20\x73\165\x63\143\x65\163\163\x66\x75\154");
        mo_saml_show_test_result($NV, $IR, $kW, $po, $gD, $yO);
        goto u5F;
        J38:
        update_option("\x6d\157\x5f\163\141\155\x6c\x5f\x74\x65\x73\x74\x5f\x6e\145\167\137\143\145\162\164", "\124\x65\163\x74\40\x73\x75\143\143\x65\x73\x73\146\x75\x6c");
        mo_saml_show_test_result($NV, $IR, $kW, $po, $gD, $yO);
        u5F:
    } catch (Exception $Nq) {
        printf("\101\x6e\x20\145\x72\x72\x6f\x72\40\x6f\143\x63\165\162\162\x65\144\40\167\x68\151\x6c\x65\x20\x70\x72\157\x63\145\x73\163\151\156\147\x20\164\x68\145\x20\123\x41\x4d\x4c\x20\x52\145\163\x70\157\x6e\x73\145\x2e");
        exit;
    }
}
function mo_saml_show_test_result($NV, $IR, $kW, $po, $gD, $yO)
{
    echo "\x3c\x64\x69\x76\40\163\164\x79\154\145\x3d\x22\146\157\x6e\x74\55\146\x61\x6d\151\x6c\171\72\x43\x61\x6c\x69\142\162\151\x3b\160\x61\x64\144\x69\156\147\72\x30\40\63\45\x3b\42\76";
    if (!empty($kW)) {
        goto iKo;
    }
    echo "\74\144\151\166\x20\x73\164\171\154\145\x3d\x22\143\x6f\x6c\157\x72\72\40\x23\141\71\64\64\x34\62\73\142\x61\143\x6b\x67\x72\157\x75\x6e\144\x2d\143\157\x6c\157\x72\x3a\40\x23\146\x32\144\145\x64\x65\73\x70\x61\x64\144\151\x6e\x67\x3a\40\x31\65\160\170\x3b\x6d\x61\x72\147\x69\x6e\55\142\157\x74\x74\x6f\155\72\x20\x32\60\160\x78\x3b\164\145\x78\x74\x2d\141\x6c\x69\x67\156\x3a\x63\x65\x6e\164\145\x72\73\x62\157\x72\144\x65\x72\x3a\x31\x70\170\x20\x73\157\154\x69\x64\40\43\x45\66\102\63\102\x32\x3b\146\157\156\164\55\163\x69\172\145\72\61\x38\160\164\73\x22\x3e\124\105\x53\124\x20\106\x41\111\x4c\x45\x44\74\57\x64\x69\166\76\xd\xa\11\x9\11\x9\74\x64\x69\x76\40\163\164\x79\x6c\145\75\x22\143\x6f\x6c\x6f\x72\x3a\x20\43\x61\71\x34\64\64\x32\73\x66\157\x6e\164\55\163\151\x7a\x65\72\61\64\160\164\x3b\40\x6d\x61\162\147\x69\x6e\55\x62\157\164\x74\157\155\x3a\x32\60\x70\170\73\42\x3e\127\101\122\x4e\x49\116\x47\72\40\x53\157\155\145\40\x41\x74\164\x72\151\142\x75\x74\145\163\x20\104\x69\x64\40\x4e\x6f\x74\x20\115\141\164\x63\x68\x2e\x3c\57\144\x69\166\x3e\xd\xa\11\x9\x9\x9\x3c\144\151\x76\40\163\164\x79\154\145\75\x22\144\x69\163\x70\154\141\x79\72\x62\154\x6f\143\x6b\x3b\164\x65\170\x74\55\x61\x6c\x69\x67\x6e\72\x63\145\x6e\164\x65\x72\73\x6d\x61\x72\147\x69\156\x2d\x62\x6f\x74\164\x6f\155\72\x34\45\73\42\76\x3c\x69\x6d\x67\x20\x73\x74\x79\154\x65\x3d\42\x77\151\x64\x74\x68\x3a\61\x35\45\73\42\163\162\143\75\42" . esc_attr(plugin_dir_url(__FILE__)) . "\x69\x6d\141\x67\x65\x73\57\167\x72\x6f\x6e\147\x2e\160\x6e\x67\x22\76\x3c\x2f\x64\151\166\76";
    goto y0g;
    iKo:
    update_option("\155\x6f\137\x73\x61\155\x6c\137\164\145\x73\164\137\x63\x6f\x6e\146\x69\147\137\141\164\x74\162\x73", $gD);
    echo "\74\x64\151\x76\40\163\x74\x79\x6c\145\75\42\x63\x6f\154\157\162\x3a\40\x23\63\143\67\66\x33\144\x3b\15\12\11\x9\11\x9\x62\141\143\153\x67\x72\x6f\x75\156\144\55\143\157\x6c\157\162\72\x20\43\x64\x66\146\60\x64\70\x3b\40\160\x61\144\144\x69\x6e\147\x3a\62\x25\73\155\x61\162\147\151\x6e\x2d\142\157\x74\164\x6f\x6d\x3a\x32\60\160\170\x3b\164\x65\x78\164\x2d\141\154\x69\x67\156\72\143\145\x6e\x74\x65\162\73\x20\142\x6f\x72\144\x65\x72\x3a\61\x70\170\40\163\157\154\151\144\40\43\x41\x45\x44\x42\71\101\x3b\40\146\x6f\156\x74\x2d\x73\151\172\x65\72\x31\70\x70\x74\73\x22\x3e\124\x45\x53\124\40\123\125\x43\103\x45\x53\123\x46\x55\x4c\x3c\57\144\x69\166\76\15\12\11\x9\x9\x9\x3c\x64\x69\x76\40\x73\x74\171\x6c\145\x3d\x22\144\x69\x73\160\154\141\171\72\x62\154\157\x63\x6b\x3b\x74\x65\x78\164\x2d\x61\154\151\147\156\x3a\x63\x65\156\x74\x65\x72\x3b\x6d\141\x72\147\151\156\55\x62\157\164\164\157\x6d\x3a\64\x25\x3b\42\76\74\151\x6d\x67\x20\x73\x74\171\154\145\75\x22\167\x69\144\164\150\x3a\x31\x35\45\x3b\x22\163\x72\x63\x3d\42" . esc_attr(plugin_dir_url(__FILE__)) . "\x69\x6d\x61\x67\145\163\57\147\x72\x65\145\x6e\x5f\143\x68\145\x63\153\x2e\x70\x6e\147\42\x3e\x3c\x2f\144\x69\x76\76";
    y0g:
    $sr = get_option("\x73\141\155\154\137\141\x6d\137\x61\x63\143\x6f\x75\156\164\137\155\141\164\143\x68\x65\162") ? get_option("\163\x61\155\154\x5f\141\155\x5f\141\143\x63\157\x75\x6e\x74\x5f\x6d\x61\164\x63\x68\145\162") : "\x65\x6d\141\x69\x6c";
    $Rc = $yO == "\x74\145\x73\164\116\x65\167\x43\145\162\x74\151\146\151\x63\141\164\x65" ? "\x64\x69\163\x70\154\x61\x79\x3a\x6e\157\156\145" : '';
    if (!($sr == "\x65\155\x61\151\x6c" && !filter_var($kW, FILTER_VALIDATE_EMAIL))) {
        goto DC2;
    }
    echo "\x3c\160\x3e\74\x66\x6f\x6e\x74\40\143\x6f\x6c\x6f\x72\x3d\x22\43\106\x46\60\60\x30\x30\x22\40\163\x74\171\154\145\75\x22\x66\157\156\x74\55\163\151\x7a\x65\72\61\x34\160\x74\x22\76\x28\127\141\x72\156\x69\x6e\x67\72\x20\x54\x68\x65\40\x41\164\x74\x72\151\142\x75\164\x65\x20\42";
    echo esc_html(get_option("\x73\x61\x6d\x6c\x5f\x61\155\137\x65\155\x61\x69\154")) ? esc_html(get_option("\163\141\155\154\x5f\x61\155\x5f\145\x6d\141\151\154")) : "\x4e\x61\155\145\x49\x44";
    echo "\42\x20\x64\x6f\145\163\40\x6e\x6f\164\40\x63\x6f\x6e\164\x61\x69\x6e\x20\x76\x61\154\x69\144\x20\x45\x6d\x61\x69\x6c\40\x49\104\x29\x3c\57\146\x6f\156\164\x3e\x3c\x2f\160\76";
    DC2:
    echo "\x3c\x73\x70\141\x6e\x20\x73\x74\171\154\x65\x3d\x22\146\157\156\x74\x2d\x73\x69\x7a\145\72\61\64\160\164\x3b\x22\76\x3c\x62\x3e\x48\x65\154\154\157\x3c\x2f\x62\76\54\40" . esc_html($kW) . "\74\x2f\x73\x70\141\x6e\x3e\74\x62\x72\57\x3e\74\x70\x20\163\164\x79\x6c\x65\x3d\x22\x66\x6f\x6e\x74\55\x77\145\151\x67\x68\164\72\x62\157\154\144\73\x66\x6f\156\164\55\163\x69\172\x65\72\61\64\x70\164\x3b\155\141\x72\x67\151\156\55\154\x65\146\x74\72\61\45\x3b\42\76\101\124\x54\122\x49\x42\125\124\105\123\40\x52\105\103\105\x49\126\105\104\72\74\57\160\x3e\xd\12\11\11\x9\x9\x3c\x74\141\x62\154\145\x20\163\x74\x79\154\145\75\x22\142\x6f\x72\x64\x65\x72\55\143\157\x6c\154\141\x70\x73\x65\72\x63\x6f\x6c\x6c\x61\x70\163\x65\x3b\142\x6f\x72\144\x65\x72\55\163\160\141\x63\x69\x6e\x67\x3a\x30\73\x20\x64\151\x73\x70\x6c\141\x79\x3a\164\141\142\x6c\145\x3b\167\151\144\x74\150\72\x31\60\x30\45\73\40\146\x6f\156\x74\55\x73\151\172\x65\72\61\x34\160\164\x3b\142\141\x63\x6b\x67\162\x6f\165\156\144\x2d\x63\x6f\x6c\x6f\162\72\x23\x45\104\105\x44\x45\x44\x3b\42\76\15\xa\11\11\11\11\x3c\164\162\x20\x73\x74\171\x6c\145\x3d\42\164\x65\170\164\x2d\141\154\151\147\x6e\x3a\143\x65\156\164\145\162\x3b\x22\x3e\74\164\x64\x20\x73\164\x79\x6c\145\75\x22\x66\x6f\x6e\164\55\x77\x65\151\147\150\164\x3a\142\x6f\154\x64\73\142\157\162\x64\x65\162\x3a\x32\x70\x78\40\163\x6f\x6c\151\144\40\43\x39\64\x39\x30\x39\60\73\160\x61\x64\144\x69\x6e\x67\x3a\x32\45\73\42\x3e\x41\124\124\x52\x49\102\x55\x54\x45\40\116\x41\x4d\x45\74\x2f\x74\x64\76\x3c\x74\x64\40\x73\x74\x79\154\145\75\x22\146\x6f\x6e\x74\x2d\167\145\x69\147\x68\164\72\x62\x6f\154\144\x3b\160\x61\x64\144\151\156\147\x3a\x32\45\x3b\142\x6f\162\x64\145\162\72\62\x70\x78\40\x73\157\x6c\x69\144\x20\x23\71\x34\x39\60\71\x30\x3b\x20\x77\x6f\162\x64\55\x77\x72\141\x70\72\142\162\145\141\x6b\55\167\x6f\x72\144\x3b\x22\x3e\101\124\x54\x52\111\102\x55\124\105\40\x56\101\x4c\x55\105\74\x2f\x74\x64\76\74\57\164\162\x3e";
    if (!empty($gD)) {
        goto Ztb;
    }
    echo "\x4e\157\x20\x41\x74\x74\162\x69\142\x75\164\x65\163\40\122\145\x63\145\x69\166\x65\x64\x2e";
    goto mNK;
    Ztb:
    foreach ($gD as $CD => $OP) {
        echo "\74\x74\162\x3e\x3c\x74\x64\40\163\164\x79\x6c\145\x3d\x27\x66\157\x6e\164\55\x77\145\x69\147\150\164\72\142\x6f\x6c\x64\73\142\157\x72\144\x65\162\x3a\x32\x70\x78\x20\x73\157\154\x69\144\x20\43\71\x34\x39\x30\71\60\x3b\x70\141\x64\x64\x69\x6e\x67\x3a\62\x25\x3b\40\167\x6f\162\144\x2d\x77\162\141\x70\72\142\x72\145\x61\153\x2d\167\x6f\162\x64\73\x27\x3e" . esc_html($CD) . "\x3c\57\x74\x64\x3e\74\164\x64\x20\x73\164\x79\154\145\x3d\47\x70\x61\144\144\x69\x6e\x67\x3a\x32\x25\x3b\142\x6f\x72\x64\145\x72\72\x32\160\170\x20\163\157\x6c\x69\144\40\43\x39\x34\x39\x30\x39\60\x3b\40\x77\x6f\162\144\x2d\x77\162\x61\x70\x3a\142\162\x65\141\153\55\167\x6f\x72\144\73\x27\x3e" . wp_kses(implode("\74\150\x72\57\76", $OP), array("\150\162" => array())) . "\x3c\x2f\164\x64\76\74\57\164\162\x3e";
        HRP:
    }
    QAi:
    mNK:
    echo "\x3c\57\164\141\142\154\x65\76\74\x2f\144\x69\x76\76\x3c\144\151\166\40\x73\x74\x79\x6c\145\75\x22\155\141\x72\x67\151\x6e\72\x33\x25\x3b\x64\151\x73\x70\154\x61\171\72\142\x6c\157\143\x6b\x3b\164\145\x78\164\x2d\141\x6c\151\x67\156\x3a\x63\x65\x6e\x74\145\162\x3b\42\76\xd\xa\x9\x9\74\151\156\160\x75\164\40\x73\x74\171\x6c\145\75\42\160\x61\144\144\151\156\x67\72\61\x25\73\167\151\x64\164\150\72\x32\x35\60\160\170\x3b\x62\141\x63\x6b\147\162\x6f\165\156\144\72\40\43\60\60\71\x31\x43\x44\x20\156\157\156\145\40\162\145\x70\145\141\x74\40\163\143\162\x6f\x6c\x6c\40\60\45\40\x30\45\x3b\15\xa\x9\x9\x63\165\162\x73\x6f\x72\72\40\x70\x6f\151\x6e\164\145\162\x3b\146\x6f\156\164\x2d\163\x69\172\x65\x3a\61\x35\160\x78\x3b\x62\157\x72\144\x65\162\55\x77\x69\x64\x74\x68\72\x20\61\x70\x78\73\x62\157\162\x64\145\x72\55\x73\164\x79\154\x65\x3a\x20\163\157\154\151\144\73\x62\157\x72\x64\x65\162\x2d\x72\141\x64\151\x75\163\x3a\x20\63\x70\170\x3b\x77\x68\x69\164\x65\x2d\x73\160\x61\x63\145\x3a\15\12\x9\11\40\x6e\157\x77\x72\141\160\x3b\142\157\170\55\163\151\172\151\x6e\147\72\40\142\x6f\x72\144\145\x72\x2d\142\157\x78\x3b\142\157\162\x64\145\162\x2d\143\157\x6c\x6f\x72\x3a\x20\43\60\x30\x37\63\101\101\73\142\157\x78\55\163\150\141\144\157\x77\x3a\x20\60\160\170\x20\x31\x70\x78\40\60\160\170\40\162\x67\x62\x61\50\61\62\60\54\x20\62\x30\60\54\40\x32\63\60\54\x20\60\56\66\51\x20\151\x6e\163\145\164\73\x63\x6f\x6c\157\162\x3a\x20\43\x46\106\x46\x3b" . esc_attr($Rc) . "\x22\15\xa\x20\40\40\40\40\40\40\40\x20\40\40\40\164\171\x70\x65\75\x22\x62\165\164\x74\x6f\156\x22\x20\166\x61\154\165\145\75\x22\x43\157\156\x66\151\147\x75\x72\145\x20\x41\164\x74\x72\x69\x62\165\164\x65\x2f\122\x6f\154\145\x20\x4d\141\160\x70\x69\156\147\42\x20\157\x6e\103\154\x69\x63\153\75\42\143\x6c\157\163\x65\x5f\x61\156\144\137\162\x65\144\x69\162\145\x63\x74\50\51\73\x22\76\40\46\x6e\x62\163\x70\x3b\x20\40\x3c\151\x6e\160\165\x74\x20\163\x74\171\x6c\x65\x3d\x22\160\x61\x64\144\151\x6e\x67\x3a\61\x25\x3b\167\x69\144\164\x68\72\x31\x30\x30\160\170\x3b\142\x61\143\153\147\162\157\165\x6e\144\x3a\x20\43\60\60\x39\61\x43\x44\40\x6e\x6f\156\x65\40\162\145\x70\145\141\x74\40\163\x63\162\x6f\x6c\x6c\x20\x30\45\x20\x30\x25\x3b\143\x75\x72\x73\157\162\72\40\160\157\x69\156\x74\145\162\x3b\x66\157\x6e\164\x2d\163\151\x7a\x65\x3a\61\x35\160\x78\73\x62\x6f\x72\x64\145\162\x2d\x77\x69\144\x74\150\x3a\x20\61\160\170\73\x62\157\162\144\x65\162\55\x73\x74\x79\154\x65\x3a\40\x73\157\x6c\x69\x64\x3b\x62\157\x72\144\145\x72\x2d\x72\x61\x64\151\x75\x73\x3a\x20\x33\x70\170\x3b\x77\x68\151\164\145\x2d\x73\160\x61\143\x65\x3a\40\156\157\x77\162\x61\x70\x3b\142\x6f\170\55\163\x69\172\151\x6e\x67\x3a\x20\142\x6f\162\144\x65\x72\55\x62\x6f\170\73\x62\157\162\x64\145\162\55\x63\x6f\x6c\157\x72\x3a\x20\43\x30\x30\67\63\101\x41\73\142\157\170\x2d\x73\x68\141\x64\x6f\x77\72\x20\x30\160\x78\40\61\x70\x78\x20\x30\x70\170\x20\x72\x67\x62\141\50\x31\62\60\54\x20\x32\x30\x30\x2c\40\x32\x33\x30\54\x20\x30\x2e\x36\x29\40\151\156\163\145\x74\73\x63\x6f\x6c\157\162\x3a\x20\x23\x46\106\x46\73\42\164\x79\x70\145\x3d\42\142\165\164\164\x6f\156\x22\x20\166\141\x6c\x75\145\75\x22\x44\x6f\x6e\x65\42\x20\157\x6e\103\154\151\143\153\x3d\42\x63\x6c\157\x73\145\x5f\x61\156\x64\137\162\145\146\x72\x65\163\x68\50\51\x22\x3e\xd\xa\x20\x20\x20\40\40\x20\40\x20\15\xa\x20\x20\x20\x20\40\x20\x20\40\40\x20\40\x20\74\57\144\151\x76\76\15\xa\x20\x20\x20\x20\40\x20\40\40\40\x20\40\x20\15\xa\x20\40\40\x20\x20\x20\40\40\x20\x20\40\40\x3c\x73\143\x72\151\x70\x74\76\xd\xa\40\x20\40\40\40\x20\40\x20\x20\40\x20\40\xd\xa\40\x20\x20\x20\40\40\40\40\x20\x20\x20\x20\x20\146\x75\156\x63\164\x69\157\x6e\x20\x63\x6c\x6f\x73\x65\x5f\141\156\144\137\162\145\144\151\162\x65\x63\x74\50\51\173\xd\xa\x20\x20\x20\40\40\40\40\40\x20\40\x20\40\40\40\x20\x20\x20\167\x69\156\x64\x6f\x77\x2e\x6f\160\x65\156\145\x72\x2e\x72\x65\x64\151\x72\x65\143\x74\x5f\164\x6f\137\x61\x74\x74\162\x69\142\165\164\x65\x5f\x6d\141\x70\160\151\156\147\50\51\73\xd\12\x20\x20\40\40\40\x20\x20\40\x20\x20\x20\x20\40\40\40\40\40\x73\145\x6c\146\56\143\154\157\163\x65\x28\51\x3b\15\xa\11\11\11\x9\x7d\x20\xd\12\x9\x9\x9\x66\165\156\143\164\x69\x6f\156\40\143\154\157\163\145\137\x61\x6e\144\137\162\x65\146\162\x65\163\x68\50\51\x7b\xd\12\x9\11\x9\11\x77\151\x6e\x64\x6f\167\x2e\x6f\x70\145\x6e\145\x72\56\x6c\x6f\143\x61\x74\x69\x6f\x6e\x2e\x72\145\154\x6f\x61\x64\50\51\73\15\xa\11\x9\x9\x9\x73\145\x6c\146\56\143\154\157\x73\145\x28\51\73\15\xa\x9\x9\x9\175\15\12\x20\xd\12\x3c\x2f\x73\143\x72\x69\160\164\76";
    exit;
}
function mo_saml_convert_to_windows_iconv($LL)
{
    $qX = get_option("\155\157\137\163\x61\x6d\154\x5f\x65\156\143\x6f\144\x69\156\x67\137\x65\x6e\141\x62\x6c\x65\x64");
    if (!($qX === '' || !mo_saml_is_extension_installed("\x69\x63\157\x6e\166"))) {
        goto tFK;
    }
    return $LL;
    tFK:
    return iconv("\125\124\106\x2d\x38", "\103\x50\61\x32\65\x32\57\x2f\111\107\116\117\122\x45", $LL);
}
function mo_saml_map_basic_attributes($user, $NV, $IR, $gD)
{
    $Xa = $user->ID;
    if (empty($NV)) {
        goto LJS;
    }
    $qp = wp_update_user(array("\111\x44" => $Xa, "\x66\x69\x72\163\164\137\156\141\x6d\145" => $NV));
    LJS:
    if (empty($IR)) {
        goto zpj;
    }
    $qp = wp_update_user(array("\111\x44" => $Xa, "\154\141\163\x74\137\x6e\x61\x6d\x65" => $IR));
    zpj:
    if (is_null($gD)) {
        goto Lvm;
    }
    update_user_meta($Xa, "\x6d\157\137\163\141\x6d\154\x5f\165\163\145\x72\x5f\141\164\164\x72\x69\x62\165\164\x65\x73", $gD);
    $Bn = get_option("\163\x61\155\154\137\x61\x6d\137\x64\x69\163\x70\154\x61\171\137\x6e\x61\155\145");
    if (empty($Bn)) {
        goto x_r;
    }
    if (strcmp($Bn, "\125\x53\105\x52\116\101\x4d\x45") == 0) {
        goto JwZ;
    }
    if (strcmp($Bn, "\106\116\101\x4d\105") == 0 && !empty($NV)) {
        goto c16;
    }
    if (strcmp($Bn, "\x4c\116\x41\115\105") == 0 && !empty($IR)) {
        goto sU8;
    }
    if (strcmp($Bn, "\x46\x4e\x41\115\x45\137\114\116\x41\x4d\x45") == 0 && !empty($IR) && !empty($NV)) {
        goto Baq;
    }
    if (strcmp($Bn, "\x4c\116\101\115\x45\x5f\x46\116\101\115\x45") == 0 && !empty($IR) && !empty($NV)) {
        goto xch;
    }
    goto LHn;
    JwZ:
    $qp = wp_update_user(array("\111\x44" => $Xa, "\144\151\163\160\x6c\141\x79\x5f\156\141\155\145" => $user->user_login));
    goto LHn;
    c16:
    $qp = wp_update_user(array("\x49\x44" => $Xa, "\x64\151\x73\x70\x6c\141\171\137\156\x61\x6d\145" => $NV));
    goto LHn;
    sU8:
    $qp = wp_update_user(array("\111\104" => $Xa, "\x64\x69\163\x70\154\x61\x79\137\x6e\141\155\x65" => $IR));
    goto LHn;
    Baq:
    $qp = wp_update_user(array("\x49\104" => $Xa, "\144\151\x73\160\154\141\171\137\156\x61\155\x65" => $NV . "\40" . $IR));
    goto LHn;
    xch:
    $qp = wp_update_user(array("\x49\x44" => $Xa, "\x64\x69\163\x70\154\141\x79\137\156\x61\155\145" => $IR . "\40" . $NV));
    LHn:
    x_r:
    Lvm:
}
function mo_saml_set_auth_cookie($user, $UK, $WR, $EU = false)
{
    $Xa = $user->ID;
    wp_set_current_user($Xa);
    $v7 = false;
    $v7 = apply_filters("\x6d\x6f\137\162\145\x6d\145\x6d\x62\145\x72\x5f\x6d\145", $v7);
    wp_set_auth_cookie($Xa, $v7);
    if (!$EU) {
        goto Khb;
    }
    do_action("\165\x73\145\162\x5f\162\x65\x67\x69\163\164\145\x72", $Xa);
    Khb:
    do_action("\x77\160\137\x6c\157\147\151\x6e", $user->user_login, $user);
}
function mo_saml_login_user($kW, $NV, $IR, $GA, $po, $D_, $aV, $yO, $Nf, $UK = '', $WR = '', $gD = null)
{
    $lV = get_option("\155\157\137\163\x61\155\x6c\137\x73\x70\x5f\x62\141\163\x65\137\x75\x72\154");
    if (!empty($lV)) {
        goto j0R;
    }
    $lV = home_url();
    j0R:
    if (username_exists($GA) || email_exists($kW)) {
        goto wCU;
    }
    if (Mo_License_Service::is_customer_license_valid()) {
        goto B4p;
    }
    wp_die("\x3c\x62\76\x5b\x57\x50\123\x41\x4d\114\105\x52\x52\x30\x32\71\135\x3c\x2f\x62\76\x20\x57\145\40\143\x6f\x75\154\x64\x20\x6e\x6f\164\40\163\x69\x67\x6e\x20\171\x6f\x75\40\151\x6e\56\x20\x50\x6c\x65\x61\163\145\x20\x63\157\156\x74\141\143\164\40\x79\157\165\162\x20\x61\x64\155\151\x6e\151\x73\164\x72\x61\x74\157\162\40\x77\151\x74\x68\40\x74\x68\145\40\155\145\156\x74\151\157\x6e\x65\144\x20\143\157\x64\145\56", "\x4c\151\143\145\x6e\163\145\x20\151\163\x20\x65\x78\x70\x69\162\145\x64");
    B4p:
    $aY = true;
    $zy = get_option("\x6d\157\137\x73\141\x6d\154\137\x64\x6f\156\x74\137\x63\x72\145\141\x74\x65\x5f\165\163\x65\x72\x5f\151\146\137\162\x6f\x6c\x65\137\x6e\157\164\137\x6d\x61\160\x70\x65\x64");
    if (!(!empty($zy) && strcmp($zy, "\x63\x68\145\143\153\x65\x64") == 0)) {
        goto pjx;
    }
    $Fw = is_role_mapping_configured_for_user($H6, $po);
    $aY = $Fw;
    pjx:
    if ($aY === true) {
        goto JcB;
    }
    $oa = "\x57\x65\40\x63\157\165\154\144\x20\x6e\x6f\164\x20\x73\151\x67\x6e\40\171\157\165\x20\x69\156\56\x20\x50\154\x65\x61\x73\145\40\143\157\x6e\164\x61\x63\164\x20\x79\157\x75\162\40\101\x64\155\x69\156\x69\163\x74\x72\141\164\157\x72\56";
    wp_die(esc_html($oa), "\x45\x72\162\157\x72\72\40\x4e\x6f\164\x20\x61\40\x57\x6f\162\144\x50\162\x65\163\163\40\115\145\155\x62\x65\162");
    exit;
    goto bve;
    JcB:
    $uA = wp_generate_password(10, false);
    if (!empty($GA)) {
        goto u4s;
    }
    $Xa = wp_create_user($kW, $uA, $kW);
    goto WjH;
    u4s:
    $Xa = wp_create_user($GA, $uA, $kW);
    WjH:
    if (!is_wp_error($Xa)) {
        goto BhS;
    }
    wp_die(esc_html($Xa->get_error_message()) . "\x3c\x62\162\x3e\120\154\145\141\x73\145\40\x63\157\x6e\x74\141\143\164\x20\x79\157\165\162\40\101\x64\x6d\x69\156\151\x73\x74\x72\x61\x74\157\162\56\x3c\142\x72\76\x3c\142\x3e\125\163\x65\162\x6e\141\155\145\x3c\57\x62\76\72\40" . esc_html($kW), "\105\162\162\x6f\162\72\40\103\157\165\x6c\144\156\x27\164\40\x63\x72\x65\x61\x74\x65\40\165\163\x65\x72");
    BhS:
    $user = get_user_by("\151\x64", $Xa);
    if (!empty($D_) && $D_ == "\143\150\x65\143\x6b\145\x64") {
        goto cIl;
    }
    if (!empty($aV)) {
        goto gCo;
    }
    $aV = get_option("\144\x65\x66\x61\165\154\x74\x5f\162\x6f\154\x65");
    $qp = wp_update_user(array("\x49\x44" => $Xa, "\162\x6f\x6c\145" => $aV));
    goto LEe;
    cIl:
    $qp = wp_update_user(array("\111\x44" => $Xa, "\x72\x6f\x6c\145" => false));
    goto LEe;
    gCo:
    $qp = wp_update_user(array("\111\x44" => $Xa, "\x72\157\154\x65" => $aV));
    LEe:
    mo_saml_map_basic_attributes($user, $NV, $IR, $gD);
    mo_saml_set_auth_cookie($user, $UK, $WR, true);
    bve:
    goto O56;
    wCU:
    if (username_exists($GA)) {
        goto Ruj;
    }
    if (email_exists($kW)) {
        goto i_3;
    }
    goto BqG;
    Ruj:
    $user = get_user_by("\x6c\157\x67\x69\x6e", $GA);
    $Xa = $user->ID;
    if (empty($kW)) {
        goto n7m;
    }
    $qp = wp_update_user(array("\x49\104" => $Xa, "\165\163\x65\x72\137\145\155\141\151\x6c" => $kW));
    n7m:
    goto BqG;
    i_3:
    $user = get_user_by("\x65\155\x61\151\x6c", $kW);
    $Xa = $user->ID;
    BqG:
    if (!(!Mo_License_Service::is_customer_license_valid() && !is_administrator_user($user))) {
        goto X8l;
    }
    wp_die("\74\x62\x3e\133\127\x50\x53\x41\115\114\105\122\x52\x30\x32\71\135\74\57\142\x3e\x20\x57\x65\40\143\x6f\x75\x6c\144\40\156\157\164\x20\163\x69\x67\156\x20\171\157\x75\x20\x69\x6e\56\40\120\x6c\145\141\163\145\x20\x63\157\x6e\164\141\143\164\40\171\x6f\165\x72\x20\x61\144\x6d\151\156\x69\x73\x74\162\x61\x74\x6f\162\x20\167\151\164\150\x20\x74\x68\x65\x20\x6d\x65\x6e\164\151\157\156\145\x64\x20\x63\x6f\x64\145\56", "\x4c\151\143\145\x6e\x73\x65\x20\x69\163\40\145\170\160\151\x72\x65\144");
    X8l:
    mo_saml_map_basic_attributes($user, $NV, $IR, $gD);
    $Gg = get_option("\163\x61\155\x6c\137\141\x6d\x5f\x64\x6f\156\164\x5f\x75\160\144\141\164\145\x5f\x65\170\x69\x73\164\151\x6e\147\137\165\163\x65\x72\x5f\162\x6f\154\x65");
    if (!(empty($Gg) || $Gg != "\143\150\x65\x63\x6b\145\144")) {
        goto mvZ;
    }
    if (!is_administrator_user($user) && !empty($D_) && $D_ == "\143\x68\145\143\153\x65\144") {
        goto Tr3;
    }
    if (!is_administrator_user($user) && !empty($aV)) {
        goto IQZ;
    }
    goto nOi;
    Tr3:
    $qp = wp_update_user(array("\x49\104" => $Xa, "\162\x6f\x6c\145" => false));
    goto nOi;
    IQZ:
    $qp = wp_update_user(array("\111\x44" => $Xa, "\162\x6f\x6c\x65" => $aV));
    nOi:
    mvZ:
    mo_saml_set_auth_cookie($user, $UK, $WR);
    O56:
    mo_saml_post_login_redirection($yO, $lV);
}
function mo_saml_post_login_redirection($yO, $lV)
{
    $u2 = get_option("\155\x6f\137\x73\141\155\154\x5f\162\145\x6c\141\171\x5f\x73\164\141\x74\x65");
    if (!empty($u2)) {
        goto yoI;
    }
    if (!empty($yO)) {
        goto siD;
    }
    goto Bhp;
    yoI:
    $ir = htmlspecialchars_decode($u2);
    goto Bhp;
    siD:
    if (filter_var($yO, FILTER_VALIDATE_URL) === false) {
        goto NYj;
    }
    if (strpos($yO, home_url()) !== false) {
        goto CpQ;
    }
    $ir = $lV;
    goto qnF;
    NYj:
    $ir = htmlspecialchars_decode($yO);
    goto qnF;
    CpQ:
    $ir = htmlspecialchars_decode($yO);
    qnF:
    Bhp:
    if (!empty($ir)) {
        goto fG1;
    }
    $ir = htmlspecialchars_decode($lV);
    fG1:
    wp_safe_redirect($ir);
    exit;
}
function is_role_mapping_configured_for_user($H6, $po)
{
    if (!(!empty($po) && !empty($H6))) {
        goto iy2;
    }
    foreach ($H6 as $ja => $KE) {
        $DQ = explode("\73", $KE);
        foreach ($DQ as $jP) {
            foreach ($po as $S7) {
                $S7 = trim($S7);
                if (!(!empty($S7) && $S7 == $jP)) {
                    goto Bd5;
                }
                return true;
                Bd5:
                DSy:
            }
            L4N:
            FKd:
        }
        js9:
        q9f:
    }
    jZ1:
    iy2:
    return false;
}
function is_administrator_user($user)
{
    $oW = $user->roles;
    if (!is_null($oW) && mo_saml_in_array("\141\144\155\151\x6e\151\x73\164\162\x61\164\x6f\x72", $oW, true)) {
        goto GAm;
    }
    return false;
    goto s1p;
    GAm:
    return true;
    s1p:
}
function mo_saml_is_customer_license_verified()
{
    $CD = get_option("\155\157\x5f\163\x61\155\154\x5f\x63\165\x73\164\157\155\145\x72\x5f\x74\x6f\153\145\156");
    $e6 = AESEncryption::decrypt_data(get_option("\x74\137\163\151\x74\145\x5f\163\x74\141\164\x75\163"), $CD);
    $iR = get_option("\x73\155\154\137\x6c\x6b");
    $Ja = get_option("\155\157\137\x73\x61\155\x6c\x5f\x61\x64\155\x69\x6e\x5f\x65\x6d\141\x69\x6c");
    $ml = get_option("\155\x6f\x5f\163\x61\155\x6c\137\x61\144\155\151\156\x5f\143\x75\x73\164\x6f\x6d\x65\162\x5f\x6b\x65\171");
    if (!$e6 && !$iR || !$Ja || !$ml || !is_numeric(trim($ml))) {
        goto kpz;
    }
    return 1;
    goto scX;
    kpz:
    return 0;
    scX:
}
function saml_get_current_page_url()
{
    $Go = sanitize_text_field($_SERVER["\110\x54\124\x50\137\110\117\x53\x54"]);
    if (!(substr($Go, -1) == "\57")) {
        goto GwK;
    }
    $Go = substr($Go, 0, -1);
    GwK:
    $Yi = SAMLSPUtilities::mo_saml_sanitize_url($_SERVER["\x52\x45\x51\125\105\x53\124\x5f\125\122\x49"]);
    if (!(substr($Yi, 0, 1) == "\57")) {
        goto OAq;
    }
    $Yi = substr($Yi, 1);
    OAq:
    $RY = isset($_SERVER["\x48\124\124\x50\x53"]) && strcasecmp(sanitize_text_field($_SERVER["\x48\x54\x54\x50\x53"]), "\x6f\156") == 0;
    $lD = "\x68\x74\164\160" . ($RY ? "\x73" : '') . "\x3a\57\57" . $Go . "\x2f" . $Yi;
    return $lD;
}
function show_status_error($wX, $yO, $oM)
{
    $wX = strip_tags($wX);
    $oM = strip_tags($oM);
    if ($yO == "\164\x65\x73\164\x56\141\x6c\151\x64\141\x74\145" or $yO == "\x74\x65\x73\x74\116\x65\167\103\145\162\x74\151\146\151\x63\x61\164\145") {
        goto Vc7;
    }
    wp_die("\127\145\x20\x63\x6f\x75\154\144\40\156\157\164\x20\x73\x69\x67\x6e\40\171\157\165\x20\x69\x6e\56\x20\x50\x6c\145\141\x73\x65\x20\143\x6f\156\164\141\143\x74\40\171\157\165\x72\40\101\144\x6d\x69\156\151\163\x74\x72\x61\164\x6f\162\56", "\x45\x72\162\157\162\x3a\40\111\x6e\x76\141\154\x69\x64\40\123\x41\x4d\114\40\122\x65\x73\x70\x6f\x6e\x73\145\40\x53\x74\141\x74\165\163");
    goto owj;
    Vc7:
    echo "\x3c\144\x69\166\40\x73\x74\171\x6c\145\75\42\146\157\156\164\x2d\146\141\155\x69\154\171\x3a\x43\141\x6c\151\142\x72\x69\x3b\160\x61\144\144\x69\x6e\147\x3a\60\x20\63\x25\x3b\42\76";
    echo "\74\144\151\x76\x20\x73\x74\x79\x6c\145\75\42\x63\x6f\x6c\x6f\x72\72\x20\43\141\71\64\64\64\x32\x3b\142\141\143\153\147\162\x6f\x75\x6e\144\55\x63\x6f\154\157\x72\72\x20\43\x66\x32\144\x65\x64\x65\x3b\x70\141\x64\144\151\156\147\72\40\61\65\x70\170\73\x6d\x61\x72\x67\151\156\x2d\x62\x6f\164\x74\x6f\155\x3a\40\62\x30\160\x78\x3b\x74\145\170\x74\x2d\141\154\x69\x67\156\x3a\x63\145\156\164\145\162\x3b\x62\157\162\144\145\162\x3a\x31\x70\170\40\163\x6f\154\x69\x64\x20\43\x45\x36\102\x33\x42\62\73\x66\157\156\164\x2d\x73\x69\x7a\x65\72\x31\x38\x70\x74\73\x22\76\40\105\122\x52\117\122\74\x2f\144\x69\x76\76\xd\12\x20\x20\40\x20\x20\40\x20\x20\40\x20\x20\x20\40\x20\x20\x20\x3c\144\151\166\x20\163\x74\x79\154\x65\x3d\42\143\x6f\154\157\162\72\40\x23\x61\71\64\64\64\62\73\146\x6f\156\x74\x2d\x73\x69\172\145\x3a\x31\x34\x70\164\x3b\x20\155\x61\x72\147\151\x6e\x2d\142\157\164\x74\157\x6d\72\62\60\160\170\73\42\x3e\74\160\76\x3c\x73\x74\x72\157\156\147\x3e\x45\x72\x72\157\x72\72\40\74\x2f\x73\164\162\x6f\x6e\x67\x3e\x20\111\156\x76\x61\x6c\x69\x64\x20\x53\x41\x4d\114\40\x52\145\163\160\x6f\156\x73\145\x20\x53\164\x61\x74\x75\163\x2e\74\57\x70\x3e\xd\xa\x20\x20\x20\x20\x20\x20\40\x20\40\x20\x20\x20\x20\40\x20\40\x3c\160\76\74\x73\x74\162\157\x6e\x67\76\103\x61\165\x73\x65\163\x3c\57\163\x74\x72\x6f\x6e\147\76\x3a\40\111\144\145\156\x74\x69\x74\171\40\x50\x72\157\166\151\144\145\x72\x20\150\x61\163\x20\163\145\156\164\x20\47" . esc_html($wX) . "\47\40\x73\164\141\164\x75\163\40\143\157\x64\x65\x20\151\x6e\40\x53\x41\x4d\x4c\x20\122\145\x73\160\157\x6e\163\x65\x2e\x20\x3c\x2f\x70\76\15\12\11\x9\x9\11\11\11\x9\11\74\160\x3e\74\163\x74\162\157\x6e\x67\76\x52\x65\141\x73\157\x6e\x3c\x2f\163\x74\162\157\x6e\x67\x3e\x3a\x20" . esc_html(get_status_message($wX)) . "\74\57\160\76\40";
    if (empty($oM)) {
        goto mIz;
    }
    echo "\x3c\160\76\x3c\163\164\162\157\x6e\147\76\x53\164\141\164\x75\x73\x20\115\145\163\163\x61\147\x65\x20\x69\156\x20\164\150\x65\x20\x53\101\115\x4c\x20\122\x65\163\160\157\x6e\x73\145\72\x3c\x2f\x73\164\162\x6f\156\147\76\40\x3c\x62\x72\57\x3e" . esc_html($oM) . "\74\x2f\x70\76";
    mIz:
    echo "\x3c\142\x72\x3e\xd\12\x9\11\11\11\74\57\x64\x69\x76\76\xd\12\xd\12\x20\x20\x20\40\x20\40\40\40\40\40\x20\x20\40\40\x20\40\74\x64\x69\x76\x20\x73\164\171\x6c\145\75\x22\155\141\x72\147\x69\x6e\72\x33\45\x3b\144\151\163\x70\x6c\x61\x79\72\142\154\x6f\x63\153\73\x74\x65\170\164\x2d\141\x6c\x69\147\156\72\143\145\156\x74\145\x72\73\42\76\15\12\40\40\40\x20\40\x20\x20\40\x20\40\x20\x20\40\x20\40\40\74\x64\x69\166\40\163\164\171\x6c\145\x3d\x22\155\x61\x72\147\151\x6e\72\63\x25\x3b\144\x69\x73\x70\x6c\141\171\x3a\142\x6c\157\143\153\73\x74\145\170\164\x2d\x61\x6c\151\147\x6e\72\143\x65\156\164\x65\x72\73\x22\x3e\74\x69\x6e\160\165\164\x20\163\164\171\154\145\75\x22\160\141\x64\144\x69\156\x67\x3a\61\45\x3b\167\x69\144\164\x68\x3a\61\60\60\x70\x78\x3b\x62\141\143\153\x67\x72\157\x75\156\144\72\x20\43\60\60\71\61\x43\x44\x20\x6e\157\x6e\145\x20\162\x65\160\x65\141\164\40\x73\x63\x72\x6f\x6c\x6c\40\x30\x25\40\60\45\x3b\143\165\162\163\x6f\162\72\40\x70\x6f\x69\156\x74\x65\x72\x3b\146\x6f\x6e\164\x2d\x73\x69\172\x65\x3a\61\x35\160\x78\x3b\x62\157\162\x64\145\x72\x2d\167\x69\x64\164\150\72\x20\61\x70\x78\x3b\142\x6f\x72\x64\x65\162\55\163\x74\x79\x6c\x65\72\x20\163\157\154\x69\144\x3b\x62\157\162\x64\145\162\55\162\x61\x64\151\165\x73\x3a\40\x33\x70\170\x3b\167\150\x69\x74\x65\x2d\163\160\x61\143\x65\x3a\40\x6e\x6f\x77\162\141\160\x3b\142\157\x78\x2d\x73\x69\x7a\151\156\147\x3a\x20\142\x6f\x72\x64\145\162\55\142\x6f\x78\x3b\x62\157\x72\144\x65\162\x2d\143\157\154\157\162\x3a\x20\43\60\x30\67\63\x41\101\73\142\157\x78\x2d\x73\x68\141\144\x6f\x77\x3a\x20\x30\x70\170\40\x31\160\170\x20\x30\x70\170\x20\162\147\142\x61\50\x31\x32\60\x2c\x20\x32\x30\60\54\40\62\63\x30\x2c\x20\60\x2e\x36\x29\x20\x69\156\163\x65\164\x3b\143\x6f\x6c\x6f\x72\x3a\x20\43\106\106\x46\x3b\x22\x74\x79\160\145\x3d\42\x62\165\164\164\x6f\x6e\42\x20\166\141\154\165\x65\75\42\x44\x6f\x6e\145\x22\40\x6f\x6e\103\x6c\151\143\153\x3d\x22\x73\x65\154\x66\56\x63\x6c\x6f\163\x65\x28\x29\x3b\x22\x3e\x3c\57\x64\x69\x76\76";
    exit;
    owj:
}
function get_status_message($wX)
{
    switch ($wX) {
        case "\122\x65\x71\x75\145\163\x74\x65\x72":
            return "\124\x68\x65\x20\x72\145\161\165\145\163\164\x20\x63\x6f\x75\x6c\144\x20\156\157\x74\40\x62\145\x20\160\x65\162\x66\157\162\155\145\144\40\x64\x75\145\40\x74\157\40\x61\x6e\40\145\x72\162\157\x72\x20\x6f\156\40\164\150\x65\x20\160\141\162\164\40\x6f\146\40\x74\150\145\x20\x72\x65\161\x75\145\x73\x74\x65\x72\56";
            goto S30;
        case "\x52\x65\x73\160\157\156\x64\145\x72":
            return "\124\x68\145\40\x72\x65\x71\x75\x65\x73\164\x20\x63\x6f\165\154\144\x20\x6e\x6f\x74\x20\x62\145\40\x70\x65\x72\146\x6f\x72\x6d\145\x64\40\144\x75\145\x20\x74\x6f\x20\141\156\x20\145\x72\162\x6f\x72\x20\157\x6e\40\x74\150\145\x20\x70\141\x72\x74\40\x6f\x66\40\x74\150\x65\x20\x53\x41\x4d\x4c\40\162\x65\x73\160\157\156\144\145\x72\40\x6f\x72\40\123\101\115\114\40\x61\x75\164\x68\x6f\162\151\164\171\x2e";
            goto S30;
        case "\x56\x65\x72\163\x69\157\x6e\x4d\x69\163\155\x61\164\x63\x68":
            return "\124\150\145\40\123\101\x4d\x4c\x20\x72\x65\x73\160\x6f\156\144\x65\162\40\143\157\x75\x6c\x64\x20\156\157\164\40\160\162\x6f\143\145\163\x73\x20\164\150\145\x20\x72\145\161\x75\145\163\x74\40\x62\145\x63\141\165\163\145\x20\164\x68\145\x20\x76\x65\162\x73\151\x6f\156\x20\157\146\x20\x74\x68\145\x20\x72\x65\x71\165\x65\163\x74\40\x6d\x65\163\x73\x61\x67\145\40\x77\141\x73\40\x69\x6e\143\x6f\162\162\x65\x63\x74\x2e";
            goto S30;
        default:
            return "\125\x6e\153\x6e\157\167\x6e";
    }
    p2o:
    S30:
}
function mo_saml_register_widget()
{
    register_widget("\x6d\157\x5f\154\157\x67\x69\x6e\x5f\167\151\x64");
}
function mo_saml_get_relay_state($lD)
{
    if (!($lD == "\164\145\163\x74\x56\x61\154\151\x64\x61\164\145" || $lD == "\x74\x65\163\164\116\145\167\103\145\162\164\x69\x66\151\143\141\x74\145")) {
        goto v6v;
    }
    return $lD;
    v6v:
    $Qn = parse_url($lD, PHP_URL_PATH);
    if (!parse_url($lD, PHP_URL_QUERY)) {
        goto fkc;
    }
    $KC = parse_url($lD, PHP_URL_QUERY);
    $Qn = $Qn . "\77" . $KC;
    fkc:
    if (!parse_url($lD, PHP_URL_FRAGMENT)) {
        goto kC_;
    }
    $qE = parse_url($lD, PHP_URL_FRAGMENT);
    $Qn = $Qn . "\x23" . $qE;
    kC_:
    return $Qn;
}
function addLink($vp, $ni)
{
    $Lk = "\74\141\x20\150\162\x65\146\75\x22" . $ni . "\42\x3e" . $vp . "\74\x2f\141\76";
    return $Lk;
}
add_action("\151\156\x69\164", "\155\x6f\x5f\x6c\157\147\x69\x6e\x5f\166\141\x6c\151\x64\x61\164\x65");
