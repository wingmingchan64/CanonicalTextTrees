<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\版文檔碼→異文報告.php
因本程式爲求簡便，不用正文樹，因此在處理組詩時，會有問題，當組詩來自不同文檔時尤甚。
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
$版文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );

/*
for( $i = 2; $i < 674; $i++ )
{
$版文檔碼 = fix_doc_id( $i );
*/
$著述碼 = 'WANGZHU';
//$版文檔碼 = '0047';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
	
$版文檔碼_默文檔碼 =
	json_decode(
		file_get_contents( 
			$folder . '版文檔碼_默文檔碼.json' ), true );
$版文檔碼_版詩碼 =
	json_decode(
		file_get_contents( 
			$folder . '版文檔碼_版詩碼.json' ), true );
$版詩碼_默詩碼 =
	json_decode(
		file_get_contents( 
			$folder . '版詩碼_默詩碼.json' ), true );

// get default doc_ids, array!!!
$默文檔碼s = $版文檔碼_默文檔碼[ $版文檔碼 ];
$版詩碼s = $版文檔碼_版詩碼[ $版文檔碼 ];
$默詩碼s = array();
$mm樹 = 	json_decode(
		file_get_contents( 
			$folder . 'metadata' . DIRECTORY_SEPARATOR .
			'trees' . DIRECTORY_SEPARATOR .
			$版文檔碼 . '.json'
		), true )[ $著述碼 ][ $版文檔碼 ][ '異文' ];
//		), true )[ $著述碼 ][ $版文檔碼 ][ '異體字' ];

// get default poem_ids
foreach( $版詩碼s as $版詩碼 )
{
	$默詩碼s[] = $版詩碼_默詩碼[ $版詩碼 ];
}

$正文樹文件夾 = dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	SCHEMAS_JSON_BASE_TEXT_DIR;
$是版組詩 = count( $版詩碼s ) > 1;
$mmdata = array();

$content = '';

foreach( $默詩碼s as $默詩碼 )
{
	$默文檔碼 = substr( $默詩碼, 0, 4 );
	
	if( 是組詩( $默文檔碼 ) )
	{
		$正文樹 =
			json_decode(
				file_get_contents( 
				$正文樹文件夾 . $默文檔碼 . '.json' ), true );
	}
	else
	{
		$正文樹 =
			json_decode(
				file_get_contents( 
				$正文樹文件夾 . $默詩碼 . '.json' ), true );
	}
	添加標點符號( $正文樹 );
	// 首碼
	if( $是版組詩 )
	{
		$首碼 = explode( '-', $默詩碼 )[ 1 ];
		//echo $默文檔碼, NL;
		//echo $首碼, NL;
		
		//$正文樹 = $正文樹[ $默文檔碼 ][ $首碼 ];
		$行s = array_keys( $正文樹[ $默文檔碼 ][ $首碼 ] );
		//$正文樹 = $正文樹[ $首碼 ];
		//print_r( $行s );
	}
	else
	{
		$行s = array_keys( $正文樹[ $默文檔碼 ] );
		//print_r( $行s );
		//$正文樹 = $正文樹[ $默文檔碼 ];
	}
		
	foreach( $行s as $行 )
	{
		if( $是版組詩 && intval( $行 ) > 0 )
		{
			//print_r( $正文樹[ $默文檔碼 ][ $首碼 ][ "$行" ] );
			$mmdata[ "$行" ] = 
				攤平樹文字_略過鍵( $正文樹[ $默文檔碼 ][ $首碼 ][ "$行" ] ) . NL;
		}
		elseif( intval( $行 ) > 0 )
		{
			//echo $行, NL;
			$mmdata[ "$行" ] = 
				攤平樹文字_略過鍵( $正文樹[ $默文檔碼 ][ "$行" ] ) . NL;
		}
	}
	
	// this part does not work properly for 組詩
	// $data is repeated
	// 行s need sorting
	$previous = '';
	
	foreach( $mm樹 as $scope => $src_ops )
	{
		//print_r( $src_op );
		$parts = explode( ',', $scope );
		//print_r( $parts );
		
		if( $是版組詩 )
		{
			$行 = $parts[ 2 ];
			//echo $行, NL;
		}
		else
		{
			$行 = $parts[ 1 ];
		}
		
		//print_r( $src_ops );
		
		foreach( $src_ops as $src => $op )
		{
			//echo $src, NL;
			try
			{
				$from = 提取路徑字( $正文樹, $parts );
				$data = "\t" . $from;
			}
			catch( Exception $e )
			{
				print_r( $parts );
				throw $e;
			}
			//echo $data, NL;
			//$src = array_keys( $src_op )[ 0 ];
			//$op = $src_op[ $src ];
			
			if( $op == 'replace' )
			{
				$data .= '=>';
			}
			elseif( $op == 'insert' )
			{
				$data .= '+';
			}
			
			$to = 提取ctt正文( $src );
			$data .= $to . NL;
			$content .= "{\"from\":\"${scope}\",\"to\":\"${to}\"}" . NL;
			$data .= "{\"from\":\"${from}\",\"to\":\"${to}\"}" . NL;
			
			//echo "data: ", $data, NL;
			//echo "行:", $行, NL;
			// both replace and insert
			//if( $mmdata[ $行 ]
			/*
			if( $data == $previous  )
			{
				continue;
			}
			*/
			
			$mmdata[ $行 ] = $mmdata[ $行 ] . $data;
			$previous = $data;
		}
	}
}

foreach( $mmdata as $行 => $data )
{
		echo '〚' . $行 . '〛' . $data;
}
// get poem text, with line number
// get mm data, grouped under line number
// display



file_put_contents(
	$folder . 'metadata' . DIRECTORY_SEPARATOR .
	$版文檔碼 . DIRECTORY_SEPARATOR .
	'異體字.txt', $content 
);
/*
}
*/
?>