<?php

//print_r($_SERVER);die();

$sitepad['db_name'] = 'ajix10mx_sp335';
$sitepad['db_user'] = 'ajix10mx_sp335';
$sitepad['db_pass'] = 'D93Sp.7)Pe';
$sitepad['db_host'] = 'localhost';
$sitepad['db_table_prefix'] = 'spc3_';
$sitepad['charset'] = 'utf8mb4';
$sitepad['collate'] = 'utf8mb4_unicode_ci';
$sitepad['serving_url'] = 'awana.ajiporter.fr.to/sp';// URL without protocol but with directory as well
$sitepad['url'] = 'https://awana.ajiporter.fr.to/sp';
$sitepad['relativeurl'] = '/sp';
$sitepad['.sitepad'] = '/home/ajix10mx';
$sitepad['sitepad_plugin_path'] = '/var/softaculous/sitepad';
$sitepad['editor_path'] = '/var/softaculous/sitepad/editor';
$sitepad['path'] = dirname(__FILE__);
$sitepad['AUTH_KEY'] = '2myjfn8orpcvyilnjn0q1bapzibkgsguoe9loxmbydrkibqckfptd2xfis2mlefm';
$sitepad['SECURE_AUTH_KEY'] = 'rkqdwg2uobj1sieoddda6ni9ftgjmonhr6iew5ukdt0zx7yqta58k8zozd3yrbv6';
$sitepad['LOGGED_IN_KEY'] = 'wkmhzkwuqrggit6azojpr4lsl85gkteyiici2ntw1pj4ltckzgfdjyhqolshhqht';
$sitepad['NONCE_KEY'] = 'yw9f5eqdza0welyxiwcv4kqa51yg2dgzui77tqhrwrhsol1wseztubsymohrgxw9';
$sitepad['AUTH_SALT'] = 'cqdawnoerjn1r8e9gposmneqi1svm9rqnf0ktkffkxmytjqa6jh4m6mfczbrjtuu';
$sitepad['SECURE_AUTH_SALT'] = 'lqybd48utsvoi5qcfbom9i873z74gmr0twznlj9fgd9k4ccmjumkx3ao5lz81vj3';
$sitepad['LOGGED_IN_SALT'] = 'kci4gwpbowyrvaleiy6cjrisjwgjazhl8vg3dws4tfgp98i1r0xcaqw1rhgwytqv';
$sitepad['NONCE_SALT'] = 'mgwgu9yslnvb5b74gxitfhlpy6cmnw5ih0bk3slktd6sevch6cdaceflimi1bxqo';

if(!include_once($sitepad['editor_path'].'/site-inc/bootstrap.php')){
	die('Could not include the bootstrap.php. One of the reasons could be open_basedir restriction !');
}

