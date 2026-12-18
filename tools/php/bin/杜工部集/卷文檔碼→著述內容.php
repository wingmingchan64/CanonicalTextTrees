<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\卷文檔碼→著述內容.php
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
/*
//check_argv( $argv, 3, "請提供卷文檔碼、是否包含異體字：" . NL );
$卷文檔碼 = trim( $argv[ 1 ] );
$含異體字 = ( trim( $argv[ 2 ] ) === 'true' ? true : false );

if( $卷文檔碼 == '' )
{
	echo "無卷文檔碼", NL;
	return;
}
*/
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
$版文檔碼_卷文檔碼 = json_decode(
	file_get_contents( $folder . '版文檔碼_卷文檔碼.json' ),
	true );
$版文檔碼_版詩碼 = json_decode(
	file_get_contents( $folder . '版文檔碼_版詩碼.json' ),
	true );
$版詩碼_默詩碼 = json_decode(
	file_get_contents( $folder . '版詩碼_默詩碼.json' ), true );
$paths = array();
$contents = array();

/*
$卷文檔碼_版文檔碼 = json_decode(
	file_get_contents( $folder . '卷文檔碼_版文檔碼.json' ),
	true );
*/
/*
if( !array_key_exists( $卷文檔碼, $卷文檔碼_版文檔碼 ) )
{
	echo "卷文檔碼「${卷文檔碼}」不存在。" . NL;
	return;
}
//$版文檔碼 = $卷文檔碼_版文檔碼[ $卷文檔碼 ];
*/
$start = 1;
$end = 10;
$包括異體字 = false;

for( $i = $start; $i < $end; $i++ )
{
	$版文檔碼 = 修復文檔碼( $i );
	$正文樹 = 生成杜工部集正文樹( $版文檔碼, $包括異體字 );
	file_put_contents(
		$folder . 'base_text' . DIRECTORY_SEPARATOR .
		$版文檔碼 . '.json',
		json_encode(
			$正文樹,
			JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );
}

$md_contents = '';

foreach( $contents as $卷文檔碼 => $詩題_詩文 )
{
	$詩題 = str_replace( ']', ']</sub>',
		str_replace( '[', '<sub>[',
			str_replace( '】', ']',
				str_replace( '【', '[', $詩題_詩文[ 詩題 ] ) 
		) ) );
	$詩文 = 	str_replace( ']', ']</sub>',
		str_replace( '[', '<sub>[',
			str_replace( '】', ']',
				str_replace( '【', '[', $詩題_詩文[ 詩文 ] ) 
		) ) );
		
	$md_contents .=
		'<h2>' . $卷文檔碼 . ' ' . $詩題 . '</h2>' . NL . NL . 
		$詩文 . NL . NL . '---' . NL . NL;
}
//echo $md_contents;
file_put_contents(
	$folder . 'views' . DIRECTORY_SEPARATOR .
	'王洙《杜工部集》（不含異體字）.md', $md_contents );

//print_r( $正文樹 );




function 生成杜工部集正文樹( string $版文檔碼, bool $含異體字 = false ) :
	array
{
	global $著述碼;
	global $folder;
	global $版文檔碼_卷文檔碼;
	global $版文檔碼_版詩碼;
	global $版詩碼_默詩碼;
	global $paths;
	global $contents;
	
	$卷文檔碼 = $版文檔碼_卷文檔碼[ $版文檔碼 ];
	
	// common code
	$版詩碼s = $版文檔碼_版詩碼[ $版文檔碼 ];
	$是組詩 = count( $版詩碼s ) > 1;
	$題注set = false;

// 版本詩題
$篇名path = $著述碼 . ',' . $版文檔碼 . ',' . '篇名';
// 詩題異文
$詩題 = str_replace( '【', '[',
		str_replace( '】', ']', 提取ctt正文( $篇名path ) ) );

if( !$含異體字 )
{
	$詩題 = 修復文字( $詩題 );
}
// echo $篇名path, NL;
// echo $詩題, NL;


$詩題contents = $詩題;
$序言 = '';
$詩文contents = '';
$mm_tree_path = $folder . 
	'metadata' . DIRECTORY_SEPARATOR . 
	'trees' . DIRECTORY_SEPARATOR . 
	$版文檔碼 . '.json';

if( file_exists( $mm_tree_path ) )
{
	$mm_tree = 提取後設資料樹( $著述碼, $版文檔碼 );
	
	$類別 = array( '題注','原注','異文','注釋','夾注','附錄' );
	
	if( !$含異體字 )
	{
		$子樹 = 截取子樹( $著述碼, $版文檔碼, $類別 );
		記錄後設資料樹路徑( $子樹 );
	}
	else
	{
		記錄後設資料樹路徑( $mm_tree );
	}
}
else
{
	$mm_tree = null;
}

foreach( $版詩碼s as $版詩碼 )
{
	//echo $版詩碼, NL;
	$默詩碼  = $版詩碼_默詩碼[ $版詩碼 ];
	$默文檔碼 = substr( $默詩碼, 0 , 4 );
		
	if( !是合法文檔碼( $默文檔碼 ) )
	{
		throw new DocumentIDNotFoundException( '無此文檔碼。' );
	}
	
	if( $是組詩 )
	{
		$正文樹 = 提取基準正文樹( $默詩碼 );
		添加標點符號( $正文樹 );
	}
	else
	{
		// 版本不是組詩，但默認版本是
		if( 是組詩( $默文檔碼 ) )
		{
			$正文樹 = 提取基準正文樹( $默詩碼 );
		}
		else
		{
			$正文樹 = 提取基準正文樹( $默文檔碼 );
		}
		添加標點符號( $正文樹 );
	}
	//print_r( $正文樹 );
	
	if( is_null( $mm_tree ) )
	{} // do nothing
	else
	{
		foreach( $paths as $path )
		{
			//echo $path, NL;
			$op = '';

			$parts = explode( '_', $path );
			$類別 = $parts[ 2 ];
			$默路徑 = explode( ',', $parts[ 3 ] );
			
			if( $類別 == '異體字' )
			{
				$異體字 = $parts[ 4 ];
				$op = '';
			}
			else//if( $類別 == '異文' )
			{
				$異文 = 提取ctt正文( $parts[ 4 ] );
				
				if( !$含異體字 )
				{
					$異文 = 修復文字( $異文 );
				}

				$op = $parts[ 5 ];
			}
			
			$pointer = &$正文樹;
			$path_exist = true;
			
			foreach( $默路徑 as $step )
			{
				// 詩題異文
				if( count( $默路徑 ) == 2 && $step == '1' )
				{
					if( $op == 'insert' )
					{
						// no 題注 node
						$詩題contents .= '[' . $異文 . ']';
					}
					elseif( $op == 'replace' )
					{
						$pointer[ 題注 ] = '[' . $異文 . ']';
					}
					// break out of path
					$path_exist = false;
					// break out of step
					break;
				}
				// 序言異文: replace
				elseif( count( $默路徑 ) == 2 && $step == '3' )
				{
					if( 有序言( $默文檔碼 ) )
					{
						$序言 = $異文;
					}
					$path_exist = false;
					break;
				}
				
				elseif( is_array( $pointer ) &&	
					array_key_exists( $step, $pointer ) )
				{
					$pointer = &$pointer[ $step ];
				}
				// no 題注 in 正文樹
				elseif( $step == 題注 )
				{
					$pointer = &$pointer[ $step ];
				}
				else
				{
					$path_exist = false;
					break;
				}
			}
			
			if( !$path_exist )
			{
				continue;
			}

			if( $op == '' )
			{
				$pointer = $異體字;
			}
			elseif( $op == 'replace' )
			{
				//echo "Replacing", NL;
				$pointer = $異文;
			}
			elseif( $op == 'insert' )
			{
				//echo "Inserting", NL;
				//echo "異文:" . $異文, NL;
				$pointer .= "[${異文}]";
			}
			elseif( $op == 'graft' )
			{
				if( !array_key_exists( 樹錨名, $pointer ) )
				{
					$pointer[ 樹錨名 ] = array();
				}
				$pointer[ 樹錨名 ][] = $異文;
			}
		} // mm marker
	}
	
	
	if( array_key_exists( 題注, $正文樹[ $默文檔碼 ] ) )
	{
		if( !$題注set )
		{
			$題注 = $正文樹[ $默文檔碼 ][ 題注 ];
			//print_r( $正文樹 );
			$詩題contents .= "[${題注}]";
		}
		$題注set = true;
	}
	
	if( array_key_exists( 序言, $正文樹[ $默文檔碼 ] ) )
	{
		if( $序言 !== '' )
		{
			// replace
			$詩題contents .= NL . $序言;
		}
		else
		{
			$詩題contents .= NL . $正文樹[ $默文檔碼 ][ 序言 ];
		}
	}
	
	if( $是組詩 )
	{
		$首碼 = mb_substr( $默詩碼, 5 );
		
		// skip 其一
		if( mb_strpos( $正文樹[ $默文檔碼 ][ $首碼 ][ 副題 ], '其' ) === false )
		{
			$詩文contents .= $正文樹[ $默文檔碼 ][ $首碼 ][ 副題 ] . NL;
		}
	}
	
	$詩文 = 攤平樹文字_略過鍵( $正文樹, 
		array( 詩題, 題注, 序言, 副題, 樹錨名 ) );
	$詩文 = str_replace( '。]。', ']。', $詩文 );
	
	if( $是組詩 )
	{
		$詩文 .= NL . NL;
	}

	if( array_key_exists( 樹錨名, $正文樹[ $默文檔碼 ] ) )
	{
		$詩文 .= NL . NL;
		
		foreach( $正文樹[ $默文檔碼 ][ 樹錨名 ] as $line )
		{
			$詩文 .= $line . NL . NL;
		}
	}

	$詩文contents .= $詩文;
}
	$詩題contents = str_replace( '[[', '[',
		str_replace( ']]', ']', $詩題contents ) );
	$詩題contents = str_replace( '【', '[',
		str_replace( '】', ']', $詩題contents ) );

	$contents[ $卷文檔碼 ] = array();
	$contents[ $卷文檔碼 ][ 詩題 ] = $詩題contents;
	$contents[ $卷文檔碼 ][ 詩文 ] = trim( $詩文contents );
	
	return $正文樹;
}
?>