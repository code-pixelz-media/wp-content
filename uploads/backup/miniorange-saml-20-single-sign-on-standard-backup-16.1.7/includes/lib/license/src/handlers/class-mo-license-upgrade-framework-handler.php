<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



namespace MOSAML\LicenseLibrary\Handlers;

use MOSAML\LicenseLibrary\Classes\Mo_License_Upgrade_Framework;
use MOSAML\LicenseLibrary\Mo_License_Service;
use MOSAML\LicenseLibrary\Mo_License_Config;
use MOSAML\LicenseLibrary\Classes\Mo_License_Constants;
use MOSAML\LicenseLibrary\Classes\Mo_License_Dao;
class Mo_License_Upgrade_Framework_Handler
{
    private $framework;
    public function __construct(Mo_License_Upgrade_Framework $Ck)
    {
        $this->framework = $Ck;
    }
    public function check_update($ww)
    {
        if (!empty($ww->checked)) {
            goto n5;
        }
        return $ww;
        n5:
        $w3 = $this->framework->get_remote();
        if (isset($w3["\163\164\x61\164\x75\163"]) && "\x53\125\x43\103\x45\x53\123" === $w3["\163\x74\x61\x74\x75\x73"]) {
            goto dc;
        }
        if (isset($w3["\163\164\x61\x74\165\x73"]) && "\x44\x45\116\111\x45\x44" === $w3["\163\x74\x61\164\165\163"]) {
            goto Ap;
        }
        goto ax;
        dc:
        if (!version_compare($this->framework->get_current_version(), $w3["\156\x65\x77\126\x65\162\163\x69\x6f\156"], "\74")) {
            goto Xn;
        }
        $this->framework->mo_create_backup_dir();
        $wZ = $this->framework->get_auth_token();
        $L_ = number_format(round(microtime(true) * 1000), 0, '', '');
        $h6 = new \stdClass();
        $h6->slug = $this->framework->get_slug();
        $h6->new_version = $w3["\x6e\x65\x77\126\x65\162\x73\151\x6f\x6e"];
        $h6->url = "\150\x74\164\x70\163\x3a\57\57\x6d\151\156\151\157\x72\x61\156\147\145\x2e\x63\157\x6d";
        $h6->plugin = $this->framework->get_plugin_slug();
        $h6->package = Mo_License_Constants::HOSTNAME . "\57\155\x6f\141\x73\57\160\x6c\x75\147\x69\156\57\x64\x6f\167\156\154\x6f\x61\x64\55\165\160\144\141\x74\145\x3f\x70\154\165\147\x69\x6e\x53\x6c\165\x67\x3d" . $this->framework->get_plugin_slug() . "\46\154\x69\x63\145\156\x73\x65\x50\x6c\x61\x6e\x4e\141\155\x65\x3d" . $this->framework->get_license_plan_name() . "\x26\143\165\163\x74\x6f\155\x65\162\x49\144\75" . Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION) . "\x26\x6c\151\143\x65\156\163\145\124\x79\x70\145\75" . $this->framework->get_license_type() . "\46\141\165\164\150\124\157\153\x65\x6e\75" . $wZ . "\46\157\164\x70\124\157\x6b\x65\x6e\75" . $L_;
        $h6->tested = $w3["\143\x6d\x73\103\x6f\155\160\x61\164\x69\x62\x69\154\151\164\171\126\145\162\163\x69\x6f\156"];
        $h6->icons = array("\61\x78" => $w3["\x69\143\157\156"]);
        $h6->new_version_changelog = $w3["\x63\150\x61\156\147\x65\x6c\157\x67"];
        $h6->status_code = $w3["\163\164\141\x74\x75\x73"];
        Mo_License_Service::update_license_expiry($w3["\154\x69\x63\145\156\x65\105\170\160\151\162\171\x44\141\164\x65"]);
        $ww->response[$this->framework->get_plugin_slug()] = $h6;
        set_transient("\x75\x70\x64\x61\164\145\137\x70\x6c\x75\x67\151\156\163", $ww);
        return $ww;
        Xn:
        goto ax;
        Ap:
        if (!version_compare($this->framework->get_current_version(), $w3["\156\145\167\126\145\x72\163\x69\x6f\156"], "\74")) {
            goto Rc;
        }
        $h6 = new \stdClass();
        $h6->slug = $this->framework->get_slug();
        $h6->new_version = $w3["\x6e\x65\167\126\145\162\163\151\x6f\156"];
        $h6->url = "\150\164\x74\160\163\x3a\x2f\x2f\155\x69\x6e\x69\157\162\141\156\147\145\x2e\143\x6f\155";
        $h6->plugin = $this->framework->get_plugin_slug();
        $h6->tested = $w3["\143\x6d\x73\103\157\x6d\x70\x61\164\151\142\151\x6c\x69\164\171\x56\x65\162\x73\x69\x6f\x6e"];
        $h6->icons = array("\61\x78" => $w3["\151\143\x6f\156"]);
        $h6->status_code = $w3["\x73\x74\x61\164\165\x73"];
        $h6->license_information = $w3["\x6c\x69\x63\145\156\163\145\x49\156\x66\157\162\x6d\141\x74\151\157\156"];
        Mo_License_Service::update_license_expiry($w3["\x6c\x69\x63\x65\x6e\145\x45\170\160\x69\162\171\104\141\164\x65"]);
        $ww->response[$this->framework->get_plugin_slug()] = $h6;
        set_transient("\165\x70\144\141\x74\145\x5f\x70\154\x75\x67\151\x6e\163", $ww);
        return $ww;
        Rc:
        ax:
        return $ww;
    }
    public function check_info($h6, $Hf, $dz)
    {
        if (!(("\x71\165\x65\x72\x79\x5f\x70\x6c\x75\147\151\156\163" === $Hf || "\160\154\165\147\x69\156\137\x69\156\x66\157\x72\155\x61\x74\151\x6f\x6e" === $Hf) && !empty($dz->slug) && ($dz->slug === $this->framework->get_slug() || $dz->slug === $this->framework->get_plugin_file()))) {
            goto eG;
        }
        $Vc = $this->framework->get_remote();
        remove_filter("\160\154\x75\x67\x69\156\x73\x5f\141\160\x69", array($this, "\x6d\157\137\x63\x68\x65\x63\x6b\x5f\151\x6e\146\x6f"));
        $YP = plugins_api("\160\154\165\x67\x69\x6e\137\151\x6e\146\157\162\x6d\x61\164\151\157\156", array("\x73\x6c\165\147" => $this->framework->get_slug(), "\146\151\145\154\144\163" => array("\x61\143\164\151\166\x65\137\x69\x6e\x73\164\141\154\x6c\163" => true, "\156\x75\155\137\x72\x61\x74\151\x6e\x67\163" => true, "\162\141\x74\x69\x6e\147" => true, "\162\141\x74\151\x6e\x67\163" => true, "\x72\x65\166\x69\145\x77\163" => true)));
        $P0 = false;
        $hN = false;
        $PH = false;
        $Dl = false;
        $l4 = '';
        $aS = '';
        if (is_wp_error($YP)) {
            goto Gy;
        }
        $P0 = $YP->active_installs;
        $hN = $YP->rating;
        $PH = $YP->ratings;
        $Dl = $YP->num_ratings;
        $l4 = $YP->sections["\x64\145\x73\143\162\151\x70\164\x69\x6f\x6e"];
        $aS = $YP->sections["\x72\x65\x76\x69\x65\167\x73"];
        Gy:
        add_filter("\x70\x6c\x75\x67\151\156\163\x5f\x61\x70\151", array($this, "\x6d\x6f\137\x63\x68\145\143\x6b\x5f\151\x6e\146\x6f"), 10, 3);
        if (isset($Vc["\163\x74\x61\164\x75\163"]) && "\x53\x55\x43\103\x45\123\x53" === $Vc["\163\x74\141\x74\165\x73"]) {
            goto hA;
        }
        if (isset($Vc["\163\x74\141\164\x75\x73"]) && "\104\x45\116\x49\x45\104" === $Vc["\163\164\141\x74\x75\x73"]) {
            goto jt;
        }
        goto w6;
        hA:
        if (!version_compare($this->framework->get_current_version(), $Vc["\x6e\145\x77\x56\145\162\163\151\157\156"], "\x3c\x3d")) {
            goto gj;
        }
        $zp = new \stdClass();
        $zp->slug = $this->framework->get_slug();
        $zp->name = $Vc["\160\154\x75\x67\x69\156\x4e\141\x6d\x65"];
        $zp->plugin = $this->framework->get_plugin_slug();
        $zp->version = $Vc["\156\x65\x77\126\x65\162\163\x69\157\156"];
        $zp->new_version = $Vc["\156\x65\x77\x56\145\162\x73\x69\157\156"];
        $zp->tested = $Vc["\x63\x6d\163\x43\x6f\x6d\x70\x61\x74\151\142\x69\x6c\x69\164\171\126\x65\162\163\x69\157\x6e"];
        $zp->requires = $Vc["\x63\155\163\115\x69\156\x56\145\162\163\x69\157\156"];
        $zp->requires_php = $Vc["\160\150\x70\115\x69\x6e\x56\145\x72\163\x69\x6f\x6e"];
        $zp->compatibility = array($Vc["\x63\155\x73\103\157\155\160\x61\164\151\142\151\154\x69\164\x79\126\x65\162\x73\x69\157\x6e"]);
        $zp->url = $Vc["\x63\x6d\163\120\154\165\147\x69\156\x55\x72\154"];
        $zp->author = $Vc["\160\154\165\147\x69\x6e\101\165\164\150\x6f\162"];
        $zp->author_profile = $Vc["\160\154\165\147\151\156\101\165\x74\150\157\162\120\162\157\x66\151\x6c\145"];
        $zp->last_updated = $Vc["\x6c\141\x73\x74\125\160\x64\141\x74\145\144"];
        $zp->banners = array("\154\x6f\167" => $Vc["\142\x61\156\x6e\x65\162"]);
        $zp->icons = array("\x31\x78" => $Vc["\151\x63\x6f\x6e"]);
        $zp->sections = array("\x63\x68\141\x6e\x67\x65\x6c\157\x67" => $Vc["\x63\150\141\x6e\x67\145\154\x6f\x67"], "\154\151\143\x65\156\163\145\x5f\x69\x6e\146\157\x72\155\x61\x74\x69\157\x6e" => _x($Vc["\154\151\x63\x65\x6e\x73\x65\111\x6e\x66\x6f\x72\155\141\x74\151\x6f\156"], "\x50\x6c\x75\147\151\156\40\151\156\x73\x74\x61\x6c\x6c\x65\x72\40\x73\x65\143\164\x69\157\156\x20\x74\151\x74\x6c\x65"), "\x64\x65\x73\x63\x72\151\x70\164\x69\157\156" => $l4, "\x52\x65\x76\x69\x65\167\x73" => $aS);
        $wZ = $this->framework->get_auth_token();
        $L_ = round(microtime(true) * 1000);
        $L_ = number_format($L_, 0, '', '');
        $zp->download_link = Mo_License_Constants::HOSTNAME . "\x2f\x6d\x6f\141\x73\x2f\160\154\165\x67\151\156\x2f\x64\157\x77\x6e\x6c\x6f\x61\x64\55\165\x70\x64\x61\x74\x65\x3f\x70\x6c\165\x67\151\x6e\x53\154\x75\x67\75" . $this->framework->get_plugin_slug() . "\46\x6c\x69\143\145\x6e\x73\x65\120\154\141\156\x4e\141\155\145\x3d" . $this->framework->get_license_plan_name() . "\x26\x63\x75\163\x74\157\x6d\145\x72\111\x64\75" . Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION) . "\x26\154\x69\143\145\156\163\145\x54\171\160\145\75" . $this->framework->get_license_type() . "\x26\x61\165\164\150\124\157\153\145\156\x3d" . $wZ . "\46\x6f\164\x70\124\x6f\153\x65\156\x3d" . $L_;
        $zp->package = $zp->download_link;
        $zp->external = '';
        $zp->homepage = $Vc["\150\x6f\155\x65\160\141\147\145"];
        $zp->reviews = true;
        $zp->active_installs = $P0;
        $zp->rating = $hN;
        $zp->ratings = $PH;
        $zp->num_ratings = $Dl;
        Mo_License_Service::update_license_expiry($Vc["\x6c\x69\x63\145\x6e\145\x45\x78\160\x69\x72\171\104\141\164\x65"]);
        return $zp;
        gj:
        goto w6;
        jt:
        if (!version_compare($this->framework->get_current_version(), $Vc["\x6e\x65\167\x56\x65\x72\163\x69\x6f\x6e"], "\74")) {
            goto TC;
        }
        $zp = new \stdClass();
        $zp->slug = $this->framework->get_slug();
        $zp->plugin = $this->framework->get_plugin_slug();
        $zp->name = $Vc["\x70\154\165\147\x69\x6e\116\x61\155\145"];
        $zp->version = $Vc["\x6e\145\x77\126\145\x72\x73\151\x6f\156"];
        $zp->new_version = $Vc["\x6e\x65\x77\x56\145\162\x73\151\157\156"];
        $zp->tested = $Vc["\143\x6d\x73\x43\x6f\155\160\141\164\x69\x62\x69\154\151\x74\171\x56\x65\162\x73\x69\157\156"];
        $zp->requires = $Vc["\143\x6d\163\x4d\151\156\126\x65\x72\x73\x69\x6f\156"];
        $zp->requires_php = $Vc["\160\150\x70\115\x69\156\126\x65\x72\x73\151\157\x6e"];
        $zp->compatibility = array($Vc["\x63\x6d\x73\x43\x6f\155\x70\x61\x74\151\x62\151\x6c\x69\x74\171\x56\145\x72\163\151\157\x6e"]);
        $zp->url = $Vc["\x63\x6d\163\120\x6c\x75\x67\151\156\x55\162\154"];
        $zp->author = $Vc["\160\154\165\x67\151\x6e\101\165\164\x68\x6f\x72"];
        $zp->author_profile = $Vc["\x70\x6c\x75\147\x69\156\x41\165\x74\x68\x6f\x72\120\162\x6f\146\151\x6c\145"];
        $zp->last_updated = $Vc["\154\141\x73\x74\x55\x70\144\141\x74\x65\x64"];
        $zp->banners = array("\x6c\x6f\167" => $Vc["\142\141\x6e\x6e\x65\162"]);
        $zp->icons = array("\x31\x78" => $Vc["\x69\143\x6f\x6e"]);
        $zp->sections = array("\x63\150\x61\x6e\147\145\154\x6f\x67" => $Vc["\143\150\141\x6e\147\145\154\157\x67"], "\154\151\143\145\x6e\163\145\x5f\151\156\x66\x6f\162\155\141\x74\x69\x6f\156" => _x($Vc["\x6c\x69\143\x65\156\163\145\x49\156\146\x6f\x72\x6d\x61\164\x69\157\x6e"], "\120\154\x75\147\151\x6e\x20\x69\x6e\163\x74\141\x6c\x6c\145\162\40\x73\x65\x63\x74\151\157\156\x20\x74\x69\164\154\145"), "\x64\145\x73\x63\162\151\x70\x74\151\157\156" => $l4, "\122\x65\166\151\145\x77\x73" => $aS);
        $zp->external = '';
        $zp->homepage = $Vc["\x68\157\155\x65\x70\141\147\145"];
        $zp->reviews = true;
        $zp->active_installs = $P0;
        $zp->rating = $hN;
        $zp->ratings = $PH;
        $zp->num_ratings = $Dl;
        Mo_License_Service::update_license_expiry($Vc["\154\151\143\x65\x6e\x65\x45\170\x70\x69\x72\x79\104\x61\164\x65"]);
        return $zp;
        TC:
        w6:
        eG:
        return $h6;
    }
    public function plugin_update_message($z2, $Yv)
    {
        if (!empty($z2["\x73\x74\x61\x74\x75\x73\137\x63\x6f\x64\x65"])) {
            goto FE;
        }
        return;
        FE:
        if ("\123\125\x43\x43\x45\x53\123" === $z2["\x73\x74\x61\x74\x75\x73\x5f\x63\x6f\144\x65"]) {
            goto sp;
        }
        if ("\104\x45\116\111\x45\x44" === $z2["\163\164\x61\164\165\163\x5f\143\x6f\x64\145"]) {
            goto Xg;
        }
        goto aR;
        sp:
        $YT = wp_upload_dir();
        $Fd = $YT["\142\x61\163\x65\144\x69\x72"];
        $YT = rtrim($Fd, "\x2f");
        $An = $YT . DIRECTORY_SEPARATOR . "\x62\141\143\153\165\x70";
        $An = str_replace("\x2f", "\x5c", $An);
        $k4 = get_plugin_data($this->framework->get_file_path())["\x54\145\170\164\x44\x6f\155\x61\151\156"];
        $NL = $k4 . "\x2d" . $this->framework->get_plan_name() . "\x2d\142\141\143\153\165\160\55" . $this->framework->get_current_version();
        $r2 = explode("\74\57\x75\x6c\x3e", $z2["\156\x65\167\x5f\x76\145\x72\163\x69\x6f\x6e\137\143\150\141\156\x67\145\154\157\147"]);
        $hW = $r2[0];
        $Lk = $hW . "\74\57\165\x6c\76";
        echo "\74\x64\x69\166\x3e\x3c\142\76" . __("\74\142\x72\40\57\x3e\101\x6e\40\141\x75\164\x6f\155\141\x74\151\x63\x20\x62\141\x63\x6b\x75\160\x20\157\146\x20\x63\x75\162\x72\145\x6e\x74\40\166\145\x72\x73\151\x6f\x6e\x20" . $this->framework->get_current_version() . "\x20\150\141\x73\x20\x62\x65\145\x6e\x20\143\162\x65\141\x74\x65\144\x20\141\x74\40\164\150\x65\x20\154\x6f\x63\141\x74\151\157\x6e\40" . $An . "\40\x77\x69\x74\x68\40\164\x68\145\40\156\141\x6d\145\40\74\163\x70\141\156\x20\163\x74\171\x6c\145\x3d\x22\x63\157\x6c\x6f\162\72\x23\x30\x30\x37\x33\x61\x61\x3b\42\x3e" . $NL . "\74\x2f\x73\x70\x61\156\x3e\x2e\x20\x49\x6e\40\x63\141\x73\145\x2c\40\x73\157\x6d\x65\164\x68\151\x6e\x67\x20\x62\x72\x65\x61\x6b\x73\40\x64\x75\x72\x69\156\x67\x20\164\150\145\x20\x75\x70\x64\141\164\145\x2c\40\171\157\x75\40\x63\141\x6e\40\x72\x65\166\145\x72\x74\40\x74\157\40\x79\x6f\x75\162\40\143\x75\162\162\145\156\164\x20\166\x65\162\163\x69\x6f\x6e\40\142\x79\40\162\x65\160\154\x61\x63\151\x6e\147\x20\x74\150\x65\x20\x62\x61\x63\x6b\x75\160\x20\x75\163\x69\156\x67\x20\x46\124\120\x20\141\143\143\x65\x73\163\56", $k4) . "\74\x2f\x62\x3e\x3c\57\x64\151\166\x3e\x3c\144\x69\166\40\163\x74\x79\x6c\145\x3d\42\x63\157\154\157\162\72\40\x23\146\60\x30\73\42\x3e" . __("\74\x62\x72\x20\x2f\76\124\x61\153\145\x20\141\40\x6d\151\x6e\165\164\x65\40\164\157\x20\143\x68\x65\x63\153\40\164\150\x65\40\x63\x68\x61\156\147\145\154\157\x67\40\x6f\x66\x20\154\x61\164\145\163\164\x20\x76\x65\x72\x73\151\157\156\x20\157\x66\x20\x74\150\145\x20\x70\x6c\x75\147\x69\x6e\x2e\40\x48\145\x72\x65\47\163\40\167\150\171\40\x79\157\165\x20\156\145\145\x64\40\x74\x6f\x20\x75\x70\x64\x61\x74\x65\72", $k4) . "\x3c\57\144\151\166\x3e";
        echo "\74\x64\x69\166\x20\x73\164\171\154\x65\75\x22\146\157\156\x74\x2d\167\x65\x69\147\150\164\x3a\40\x6e\x6f\162\155\x61\x6c\73\42\76" . esc_html($Lk) . "\74\57\x64\151\x76\x3e\x3c\142\76\x4e\x6f\164\145\72\x3c\x2f\x62\76\40\x50\154\145\141\x73\x65\x20\x63\x6c\x69\x63\x6b\40\x6f\x6e\40\x3c\142\x3e\x56\x69\x65\x77\40\x56\145\162\163\151\157\x6e\x20\x64\145\164\x61\151\154\163\x3c\57\142\x3e\40\x6c\151\x6e\x6b\x20\x74\x6f\x20\x67\145\x74\x20\x63\x6f\155\160\x6c\x65\x74\145\40\x63\150\x61\156\147\145\154\x6f\x67\40\x61\156\x64\x20\x6c\x69\143\145\156\163\145\40\x69\x6e\x66\157\x72\x6d\141\164\x69\157\156\56\40\x43\x6c\151\x63\x6b\x20\x6f\x6e\x20\x3c\x62\x3e\125\x70\144\x61\x74\145\x20\x4e\x6f\167\x3c\x2f\142\76\x20\154\x69\x6e\x6b\40\164\157\x20\165\160\x64\x61\164\145\40\164\x68\145\40\160\154\165\147\151\x6e\x20\x74\x6f\40\x6c\141\x74\x65\163\164\x20\x76\145\162\x73\151\157\156\56";
        goto aR;
        Xg:
        echo esc_html(sprintf(__($z2["\154\x69\143\145\x6e\163\x65\137\x69\x6e\x66\157\162\x6d\141\x74\151\157\156"])));
        aR:
    }
    public function dismiss_notice()
    {
        if (!(isset($_GET["\x6d\x6f\137\x64\151\x73\155\151\163\x73\x5f\x75\x70\x64\141\x74\145\137\156\157\x74\x69\143\x65"]) && !empty($_GET["\155\x6f\x5f\144\151\163\x6d\151\163\163\x5f\165\x70\x64\141\x74\x65\x5f\156\x6f\x74\151\143\145"]))) {
            goto w1;
        }
        set_transient("\155\157\x5f\x64\x69\x73\155\151\163\x73\137\165\160\x64\x61\164\x65\137\x6e\x6f\x74\151\143\x65", sanitize_text_field($_GET["\155\157\x5f\144\x69\163\155\151\x73\x73\x5f\165\x70\144\141\164\x65\x5f\x6e\x6f\x74\x69\x63\x65"]), DAY_IN_SECONDS);
        wp_safe_redirect(admin_url("\x69\156\x64\145\x78\x2e\x70\150\160"));
        exit;
        w1:
    }
}
