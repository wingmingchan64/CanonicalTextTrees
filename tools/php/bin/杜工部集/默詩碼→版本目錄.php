<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\默詩碼→版本目錄.php 0943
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
	 
check_argv( $argv, 2, 提供默文檔碼 );
$默詩碼 = trim( $argv[ 1 ] );
$默認版本詩碼 = 提取數據結構( 默認版本詩碼 );

if( !in_array( $默詩碼, $默認版本詩碼 ) )
{
	echo "默詩碼「${默詩碼}」不存在", NL;
	return;
}
	 
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;

$版本目錄s = json_decode(
	file_get_contents( $folder .
		'版本目錄.json' ), true
);

foreach( $版本目錄s as $版本目錄 )
{
	if( $版本目錄[ "默詩碼" ] == $默詩碼 )
	{
		print_r( $版本目錄 );
		return;
	}
}
?>