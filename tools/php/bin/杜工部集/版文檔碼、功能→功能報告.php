<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\版文檔碼、功能→功能報告.php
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

check_argv( $argv, 3, "請輸入版文檔碼、功能名稱：" );
$版文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );
$功能名稱 = fix_text( trim( $argv[ 2 ] ) );

$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
$版文檔碼_默文檔碼 = json_decode(
	file_get_contents( $folder . '版文檔碼_默文檔碼.json' ),
	true );
$版文檔碼_版詩碼 = json_decode(
	file_get_contents( $folder . '版文檔碼_版詩碼.json' ),
	true );
$版詩碼_默詩碼 = json_decode(
	file_get_contents( $folder . '版詩碼_默詩碼.json' ), true );
// 組詩《遣興五首》兩組
$特別整列 = array( '0099', '0101' );

$paths = array();
$contents = array();

if( !array_key_exists( $版文檔碼, $版文檔碼_默文檔碼 ) )
{
	echo "版文檔碼「${版文檔碼}」不存在。", NL;
	return;
}

$processing_order = 提取數據結構( PROCESSING_ORDER )[ $著述碼 ];

if( !in_array( $功能名稱, $processing_order ) )
{
	echo "功能類別「${功能名稱}」不存在。", NL;
	return;
}

$異體字 = ( $功能名稱 == '異體字' ) ? true : false;
$默文檔碼 = $版文檔碼_默文檔碼[ $版文檔碼 ][ 0 ];
$正文樹 = 提取基準正文樹( $默文檔碼 );
添加標點符號( $正文樹 );

$mm_tree_path = $folder . 
	'metadata' . DIRECTORY_SEPARATOR . 
	'trees' . DIRECTORY_SEPARATOR . 
	$版文檔碼 . '.json';
	
$子樹 = 截取子樹( $著述碼, $版文檔碼, array( $功能名稱 ) );
記錄後設資料樹路徑( $子樹 );

if( count( $paths ) == 0 )
{
	echo "「${版文檔碼}」中沒有${功能名稱}。", NL;
	return;
}

$行碼_內容 = array();

foreach( $paths as $path )
{
	if( $異體字 )
	{
		$path .= '_replace';
	}
	[ $d1, $d2, $d3, $scope, $src_path, $op ] = 
		explode( '_', $path );

	$默文 = 提取路徑字( $正文樹, explode( ',', $scope ) );
	$steps = explode( ',', $scope );
	
	if( $異體字 )
	{
		$版文 = $src_path;
	}
	else
	{
		$版文 = 提取ctt正文( $src_path );
	}
	
	$content = $默文 . 
		( ( $op == 'replace' ) ? '=>' : '+' ) .
		$版文;

	$行碼 = $steps[ 1 ];
	
	if( 是組詩( $默文檔碼 ) )
	{
		$行碼 = $steps[ 2 ];
	}
	
	if( !array_key_exists( $行碼, $行碼_內容 ) )
	{
		$行碼_內容[ $行碼 ] = '';
	}
	
	$行碼_內容[ $行碼 ] .= ',' . $content;
}

if( 是組詩( $默文檔碼 ) )
{
	$首s = $正文樹[ $默文檔碼 ];
}
else
{
	$首s = $正文樹;
}

foreach( $首s as $首 => $行s )
{
	if( is_string( $行s ) )
	{
		echo $行s, NL;
	}
	else
	{
		foreach( $行s as $行 => $句s )
		{
			echo '〚' . $行 . '〛';
			echo 攤平樹文字_略過鍵( $句s ), NL;
			if( array_key_exists( $行, $行碼_內容 ) )
			{
				echo "\t" . trim( $行碼_內容[ $行 ], ',' ), NL;
			}
		}
	}
}
?>