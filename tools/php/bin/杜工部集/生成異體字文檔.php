<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\生成異體字文檔.php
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

for( $i = 104; $i < 1127; $i++ )
{
	$文件夾名 = $folder . fix_doc_id( $i );
	
	if( is_dir( $文件夾名 ) )
	{
		$file = $文件夾名 . DIRECTORY_SEPARATOR .
			"異體字.txt";
		file_put_contents( $file,
			"{\"from\":\"\",\"to\":\"\"}" );
	}
	else
	{
		echo "Not exists: ", $文件夾名, NL;
	}
}
?>