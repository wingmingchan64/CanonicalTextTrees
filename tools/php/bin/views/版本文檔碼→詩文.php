<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\views\版本文檔碼→詩文.php 1
*/
use Dufu\Exceptions\DocumentIDNotFoundException;

require_once(
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	"php" . DIRECTORY_SEPARATOR .
	"lib" . DIRECTORY_SEPARATOR .
	"函式.php" );

$生成md  = false;
$卷次 = '四';

$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;
$map = json_decode(
	file_get_contents( $folder . '版文檔碼_版詩碼.json' ),
	true );
/**/
$卷碼陣列 = json_decode(
	file_get_contents( $folder . '卷_文檔碼.json' ),
	true );
[ $start, $end ] = $卷碼陣列[ $卷次 ];
$multiple_contents = "# 卷${卷次}" . NL . NL;
/**/
// a single 版文檔碼

check_argv( $argv, 2, "必須提供版本文檔碼" );
$版文檔碼 = fix_doc_id( trim( $argv[ 1 ] ) );


// loop 版文檔碼
/*
for( $i = $start; $i <= $end; $i++ )
{
	$版文檔碼 = fix_doc_id( "$i" );
*/	
// common code
$版詩碼s = $map[ $版文檔碼 ];
$是組詩 = count( $版詩碼s ) > 1;
$題注set = false;
$版詩碼_默詩碼 = json_decode(
	file_get_contents( $folder . '版詩碼_默詩碼.json' ), true );

// 版本詩題
$篇名path = $著述碼 . ',' . $版文檔碼 . ',' . '篇名';
// 詩題異文
$詩題 = str_replace( '【', '[',
		str_replace( '】', ']', 提取ctt正文( $篇名path ) ) );
//echo $篇名path, NL;
//echo $詩題, NL;
$詩題contents = $版文檔碼 . ' ' . $詩題;
$序言 = '';
$詩文contents = '';
$mm_tree_path = $folder . 
	'metadata' . DIRECTORY_SEPARATOR . 
	'trees' . DIRECTORY_SEPARATOR . 
	$版文檔碼 . '.json';

if( file_exists( $mm_tree_path ) )
{
	$mm_tree = 提取後設資料樹( $著述碼, $版文檔碼 );
	$paths = array();
	記錄後設資料樹路徑( $mm_tree );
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
	
	if( is_null( $mm_tree ) )
	{} // do nothing
	else
	{
		foreach( $paths as $path )
		{
			
			$parts = explode( '_', $path );
			$類別 = $parts[ 2 ];
			$默路徑 = explode( ',', $parts[ 3 ] );
			
			if( $類別 == '異體字' )
			{
				$異體字 = $parts[ 4 ];
				$op = '';
			}
			elseif( $類別 == '異文' )
			{
				$異文 = 提取ctt正文( $parts[ 4 ] );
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

// single
if( !$生成md )
{
	echo $詩題contents, NL, NL, $詩文contents;
}
else
{
	// multiple
	$multiple_contents .= 
		'## ' . $詩題contents . NL . NL .
		$詩文contents . NL . NL;
}
/*
} // end for loop
*/

if( $生成md )
{
	echo "生成md", NL;
	/*
	// a single 版文檔碼
	file_put_contents(
		$folder . 'views' . DIRECTORY_SEPARATOR .
		$版文檔碼 . '.md', 
		'# ' . $詩題contents . NL . NL . $詩文contents );
	*/
	/**/
	$multiple_contents = str_replace( '【', '[',
		str_replace( '】', ']', $multiple_contents ) );
		
	// multiple poems in a single file
	file_put_contents(
		$folder . 'views' . DIRECTORY_SEPARATOR .
		'詩' . DIRECTORY_SEPARATOR .
		'卷' . $卷次 . '.md',
		str_replace( '[', '<sub>[',
			str_replace( ']', ']</sub>',
				str_replace( 
					NL.NL.NL, NL, 
					$multiple_contents ) ) ) 
		);
	/**/
}

?>