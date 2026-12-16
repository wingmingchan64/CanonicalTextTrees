<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\卷詩碼→默詩碼.php 01.01
 */

require_once( 
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	'php' . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR .
	 '函式.php' );
require_once( 
	dirname( __DIR__, 2 ) . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR .
	 'functions.php' );
	 
check_argv( $argv, 2, 提供默詩碼 );
$卷詩碼 = trim( $argv[ 1 ] );

if( $卷詩碼 == '' )
{
	echo "無卷詩碼", NL;
	return;
}
	 
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;

$卷詩碼_默詩碼 = json_decode(
	file_get_contents( $folder .
		'卷詩碼_默詩碼.json' ), true
);

print_r( $卷詩碼_默詩碼[ $卷詩碼 ] );

?>