<?php
/**
 * This file is a part of the miniorange-saml-20-single-sign-on plugin.
 *
 * @link https://plugins.miniorange.com/
 * @author miniOrange
 * @package miniorange-saml-20-single-sign-on
 */



define("\115\117\137\123\101\115\x4c\137\x50\x4c\125\x47\111\116\x5f\x44\111\122", __DIR__);
const OPTIONS_ENUM = MO_SAML_PLUGIN_DIR . "\57\151\156\x63\154\165\144\x65\163\57\x6c\x69\x62\57\x6d\x6f\55\157\160\164\151\x6f\156\163\x2d\x65\156\x75\155\56\160\150\x70";
require_once OPTIONS_ENUM;
if (defined("\127\x50\137\x55\x4e\x49\116\x53\124\x41\x4c\x4c\x5f\120\114\x55\x47\x49\x4e")) {
    goto krE;
}
exit;
krE:
if (get_option("\x6d\x6f\137\x73\141\155\154\x5f\153\x65\x65\160\x5f\x73\x65\x74\x74\151\156\x67\163\137\157\x6e\x5f\x64\x65\154\x65\x74\x69\157\x6e") === "\x74\162\165\145") {
    goto oNK;
}
if (!is_multisite()) {
    goto CGZ;
}
$U8 = get_current_blog_id();
switch_to_blog($U8);
CGZ:
mo_saml_delete_configuration_array();
mo_saml_delete_user_meta();
oNK:
function mo_saml_delete_configuration_array()
{
    $sH = array("\155\157\x5f\x6f\x70\164\151\157\x6e\x73\x5f\145\156\165\x6d\x5f\x73\163\x6f\x5f\x6c\157\x67\x69\x6e", "\155\157\137\x6f\x70\x74\x69\157\156\163\137\x65\156\165\x6d\x5f\151\x64\145\156\x74\x69\x74\x79\137\160\x72\157\x76\x69\144\x65\x72", "\155\157\x5f\x6f\160\x74\x69\x6f\x6e\x73\137\145\156\165\x6d\137\163\145\162\x76\151\143\x65\x5f\x70\x72\157\166\x69\144\145\x72", "\x6d\x6f\x5f\x6f\160\x74\151\x6f\x6e\x73\x5f\145\156\165\155\137\x61\x74\x74\162\x69\x62\165\164\x65\137\155\141\160\x70\151\156\147", "\x6d\157\137\157\160\x74\151\157\x6e\x73\137\x65\x6e\x75\155\x5f\162\157\x6c\x65\137\155\141\160\x70\x69\156\x67", "\x6d\157\x5f\157\x70\x74\x69\157\x6e\163\x5f\x74\145\163\x74\137\143\157\156\x66\x69\147\165\162\x61\164\151\x6f\x6e", "\155\157\x5f\157\x70\164\151\157\x6e\163\x5f\x65\156\x75\x6d\x5f\143\x75\163\164\x6f\155\137\x63\145\x72\164\151\x66\x69\x63\x61\x74\145");
    foreach ($sH as $Bj) {
        $hz = call_user_func($Bj . "\72\72\x67\x65\x74\x43\157\156\163\164\x61\x6e\x74\x73");
        foreach ($hz as $CD => $OP) {
            delete_option($OP);
            idw:
        }
        PAU:
        WLR:
    }
    Lve:
}
function mo_saml_delete_user_meta()
{
    $TA = get_users(array());
    foreach ($TA as $user) {
        delete_user_meta($user->ID, "\155\157\137\163\141\x6d\x6c\137\x75\163\x65\x72\137\x61\164\x74\x72\x69\x62\165\x74\145\163");
        bPU:
    }
    bAh:
}
