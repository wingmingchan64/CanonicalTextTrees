<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\卷文檔碼→默文檔碼.php 15.04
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
check_argv( $argv, 2, "請輸入卷文檔碼：" );
$卷文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );

if( $卷文檔碼 == '' )
{
	echo "無卷文檔碼", NL;
	return;
}
	 
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;

$卷文檔碼_默文檔碼 = json_decode(
	file_get_contents( $folder .
		'卷文檔碼_默文檔碼.json' ), true
);

if( !array_key_exists( $卷文檔碼, $卷文檔碼_默文檔碼 ) )
{
	echo "卷文檔碼「${卷文檔碼}」不存在", NL;
	return;
}
print_r( $卷文檔碼_默文檔碼[ $卷文檔碼 ] );

?>