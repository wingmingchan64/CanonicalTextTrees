<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\永明的杜甫集\生成MD.php
*/

require_once(
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	"php" . DIRECTORY_SEPARATOR .
	"lib" . DIRECTORY_SEPARATOR .
	"函式.php" );

$默文檔碼 = '0943';
$著述碼 = 'YMDDFJ';
$folder = 提取ctt文件夾( $著述碼 );
$資料樹 = json_decode(
	file_get_contents(
		dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
		基準正文樹文件夾 .
		$folder . DIRECTORY_SEPARATOR .
		'views' . DIRECTORY_SEPARATOR .
		$默文檔碼 . '.json' ), true
);
$是組詩 = 是組詩( $默文檔碼 );

$content = '';
$詩題 = '';
$題解 = '';
$詩文 = '';
 
foreach( $資料樹[ $默文檔碼 ] as $node => $children )
{
	if( $node == 詩題 )
	{
		$詩題 .= $children[ '題' ];
		
		if( array_key_exists( 樹錨名, $children ) &&
			array_key_exists( 題解, $children[ 樹錨名 ] ) )
		{
			foreach( $children[ 樹錨名 ][ 題解 ] as 
				$簡稱 => $內容 )
			{
				$題解 .= '【' . $簡稱 . '】';
				
				$內容 = str_replace( '〈', '',
					str_replace( '〉', '', $內容 ) );
				$內容parts = explode( '*', $內容 );
				$題解 .= $內容parts[ 2 ] . NL;
			}
		}
	}
	elseif( $node == 題注 )
	{
		$詩題 .= '<sub class="題注">' . $children . '</sub>';
	}
	
	// 組詩,change the root
	
	// 序言、副題
	// elseif()
	
	
	elseif( intval( $node ) > 0 ) // 行碼
	{
		$行內容 = "〚${node}〛";
		$釋文內容 = '';
		
		foreach( $children as $k => $v )
		{
			if( $k == '1' || $k == '2' )
			{
				$行內容 .= implode( $v );
			}
			elseif( $k == 樹錨名 && is_array( $v ) )
			{
				foreach( $v[ 注釋 ] as $簡稱 => $釋文 )
				{
					$釋文 = str_replace( '〈', '', $釋文 );
					$釋文條s = explode( '〉', $釋文 );
					
					foreach( $釋文條s as $釋文條 )
					{
						if( $釋文條 == '' )
							continue;
						$釋文parts = explode( '*', $釋文條 );
						$釋文內容 .=  NL . '【' . $簡稱 . '】' .
							$釋文parts[ 2 ] . '<br />';
					}
				}
			}
			
		}
		$詩文 .= '## ' . $行內容 . NL . $釋文內容;
		$詩文 .= NL . NL;
	}
}


$content .= '# ' . $詩題 . NL . NL;

 

if( $題解 != '' )
{
	$content .= $題解 . NL;
}
$content .= $詩文 . NL;
$content .= '---' . NL . NL;
$content .= '生成此文檔之程式：' . NL;
$content .= __FILE__;

file_put_contents(
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	基準正文樹文件夾 .
	$folder . DIRECTORY_SEPARATOR .
	'views' . DIRECTORY_SEPARATOR .
	$默文檔碼 . '.md',
	$content . PHP_EOL );
?>