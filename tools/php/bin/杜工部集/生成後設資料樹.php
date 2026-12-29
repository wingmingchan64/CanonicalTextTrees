<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\生成後設資料樹.php 

When working with more than one 默文檔碼, do not use
chars; use paths instead.
*/
//use Dufu\Exceptions\ConfirmationFailureException;
//use Dufu\Exceptions\InvalidCoordinateException;
use Dufu\Exceptions\DocumentIDNotFoundException;

require_once( 
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	'php' . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR .
	 '函式.php' );

$multi = true;
//$卷次 = '一';
$start = 285;
//$end   = 305;
//$start = 279;
$end   = 348;

if( !$multi )
{
	check_argv( $argv, 2, "必須提供版本文檔碼" );
	$版文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );
}

$著述碼  = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
$map = json_decode(
	file_get_contents( $folder . '版文檔碼_默文檔碼.json' ),
	true );

if( $multi )
{
	//echo "multi", NL;
	
	$卷碼陣列 = json_decode(
		file_get_contents( $folder . '卷_文檔碼.json' ),
		true );
	//[ $start, $end ] = $卷碼陣列[ $卷次 ];
	
	for( $i = $start; $i <= $end; $i++ )
	{
		echo $i, NL;
		$版文檔碼 = fix_doc_id( "" . $i );
		$默文檔碼s = $map[ $版文檔碼 ];
		//print_r( $版文檔碼 );
		//print_r( $默文檔碼s );
		
		foreach( $默文檔碼s as $默文檔碼 )
		{
			if( !是合法文檔碼( $默文檔碼 ) )
			{
				throw new DocumentIDNotFoundException( '無此文檔碼。' );
			}
			//echo $默文檔碼, NL;
			//echo $版文檔碼, NL;
			生成後設資料樹( $默文檔碼, $著述碼, $版文檔碼 );
		}
	}
}
else
{
	echo "Single file", NL;
	
	if( array_key_exists( $版文檔碼, $map ) )
	{
		$默文檔碼s = $map[ $版文檔碼 ];
	}
	else
	{
		$默文檔碼s = array( 文賦默認文檔碼_洙文檔碼[ $版文檔碼 ] );
	}

	foreach( $默文檔碼s as $默文檔碼 )
	{
		if( !是合法文檔碼( $默文檔碼 ) &&
			!in_array( $默文檔碼, 文賦默認文檔碼 ) )
		{
			throw new DocumentIDNotFoundException( '無此文檔碼。' );
		}
		生成後設資料樹( $默文檔碼, $著述碼, $版文檔碼 );
	}
}
?>