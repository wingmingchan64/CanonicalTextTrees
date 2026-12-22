<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\生成異體字文檔內容.php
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
	 
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR .
	'metadata' . DIRECTORY_SEPARATOR;

for( $i = 574; $i < 1127; $i++ )
{
	$文件夾名 = $folder . fix_doc_id( $i );
	$異文文檔 = $文件夾名 . DIRECTORY_SEPARATOR .
		異文 . '.txt';
	$異體字文檔 = $文件夾名 . DIRECTORY_SEPARATOR .
		'異體字.txt';
		
	if( !file_exists( $異文文檔 ) )
	{
		echo $異文文檔 . " does not exist", NL;
		continue;
	}
	
	$異文文檔內容 = file_get_contents( $異文文檔 );
	$異文條s = explode( NL, $異文文檔內容 );
	$異體字文檔內容 = '';
	
	foreach( $異文條s as $異文條 )
	{
		echo $異文條, NL;
		if( $異文條 == '' )
		{
			continue;
		}
		
		$異文陣列 = json_decode( $異文條, true );
		$to_value = 提取ctt正文( $異文陣列[ 'src_path' ] );
		unset( $異文陣列[ 'src_path' ] );
		$異文陣列[ 'to' ] = $to_value;
		$異體字文檔內容 .= str_replace( 'scope', 'from', 
			json_encode( $異文陣列, JSON_UNESCAPED_UNICODE ) ) . NL;
	}
	file_put_contents( $異體字文檔, $異體字文檔內容 );
}
?>