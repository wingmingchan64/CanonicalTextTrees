<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜甫全集粵音注音\生成注音樹.php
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

check_argv( $argv, 2, "必須提供版本文檔碼" );
$默文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );
$著述碼 = 'DFQJYYZY';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
$平仄file = $folder . '平仄' . DIRECTORY_SEPARATOR .
	"${默文檔碼}.json";
$粵音注音file = $folder . 'canonical_text' . DIRECTORY_SEPARATOR .
	"${默文檔碼}.txt";

if( file_exists( $平仄file ) && file_exists( $粵音注音file ) )
{
	$平仄樹 = json_decode(
		file_get_contents( $平仄file ), true
	);
	
	$注音樹 = array();
	$注音樹[ $默文檔碼 ] = array();
	$注音內容 = explode( NL, file_get_contents( $粵音注音file ) );
	
	// 組詩？？
	foreach( $注音內容 as $行 => $音 )
	{
		if( $行 == 0 )
		{
			$path = "${默文檔碼},詩題";
		}
		elseif( $音 == '' )
		{
			continue;
		}
		else
		{
			$path = "${默文檔碼}," . ( $行 + 1 );
		}
		
		populateTree( $注音樹, $path, $音 );
	}
	$json = json_encode(
		$注音樹,
		JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
	);

	file_put_contents(
		$folder . '粵音注音' . DIRECTORY_SEPARATOR .
		"${默文檔碼}.json",
		$json . PHP_EOL 
	);
	
	compareTrees( $平仄樹, $注音樹 );
}


function populateTree( array &$tree, string $path, string $data )
{
	[ $doc_id, $line_id ] = explode( ',', $path );
	
	if( $line_id == '詩題' )
	{
		$tree[ $doc_id ][ $line_id ] = $data;
	}
	// 副題, etc
	else
	{
		$句s = explode( ',', $data );
		$行陣列 = array();

		foreach( $句s as $句碼 => $句 )
		{
			$句陣列 = array();
			//$行陣列[ $line_id ][ $碼 + 1 ] = array();
			$句 = trim( $句 );
			$句_字音 = explode( ' ', $句 );
			$句字數 = count( $句_字音 );
			
			for( $i = 0; $i < $句字數; $i++ )
			{
				$句陣列[ '' . ( $i + 1 ) ] = 
						$句_字音[ $i ];
			}
			$行陣列[ '' . ( $句碼 + 1 ) ] = $句陣列;
		}
		$tree[ $doc_id ][ $line_id ] = $行陣列;
	}
}

function compareTrees( array $平仄樹, array $注音樹 )
{
	foreach( $平仄樹 as $k => $v )
	{
		if( is_string( $v ) )
		{
			$注音 = $注音樹[ $k ];
			$聲調 = substr( $注音, strlen( $注音 ) - 1 );
			$韻尾 = substr( $注音, strlen( $注音 ) - 2, 1 );
			
			if( in_array( $k, array( '詩題' ) ) )
			{
				// do nothing
			}
			// 平聲
			elseif( $聲調 == '4' ||
				( 	$聲調 == '1' &&
					!in_array( $韻尾, array( 'p', 't', 'k' ) ) ) )
			{				
				if( $平仄樹[ $k ] !== '⚪' )
				{
					echo "Not matching:" . $注音樹[ $k ] .
						$平仄樹[ $k ] . NL;
				}
			}
			elseif( $平仄樹[ $k ] !== '⚫' )
			{
				echo "Not matching:" . $注音樹[ $k ] .
					$平仄樹[ $k ] . NL;
			}
		}
		else
		{
			compareTrees( $平仄樹[ $k ], $注音樹[ $k ] );
		}
	}
}
?>