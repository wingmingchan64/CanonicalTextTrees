<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\目錄索引.php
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
const 杜工部集選項指令 = array(
	'顯示目錄'            => "",
	'默文檔碼→卷文檔碼'     => "請輸入默文檔碼：\n",
	'默文檔碼→默詩碼'      => "請輸入默文檔碼：\n",
	'默詩碼→卷詩碼'        => "請輸入默詩碼：\n",
	'卷文檔碼→默文檔碼'     => "請輸入卷文檔碼：\n",
	'卷詩碼→默詩碼'        => "請輸入卷詩碼：\n",
	'卷文檔碼→卷詩碼'      => "請輸入卷文檔碼：\n",
	'默詩碼→版本目錄'      => "請輸入默詩碼：\n",
	'卷詩碼→版本目錄'      => "請輸入卷詩碼：\n",
	'默文檔碼→著述內容'      => "請輸入默文檔碼、是否包含異體字：\n",
	'卷文檔碼→著述內容'      => "請輸入卷文檔碼、是否包含異體字：\n",
	
);
	 
$著述碼 = 'WANGZHU';
$folder = dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	get_ctt_folder( $著述碼 ) . DIRECTORY_SEPARATOR;


while( true )
{
	echo 選項指令;
	$程式名 = array_keys( 杜工部集選項指令 );
	print_r( $程式名 );
	
	$option = readline();
	
	if( $option == 'exit' )
	{
		exit;
	}
	else
	{
		$num = intval( $option );
		
		if( $num >= 0 && $num < sizeof( $程式名 ) )
		{			
			$程式 = $程式名[ $num ];
			
			if( 杜工部集選項指令[ $程式 ] != '' )
			{
				echo 杜工部集選項指令[ $程式 ];
				$參數 = readline();
			}
			else
			{
				$參數 = ''; // nothing needed
			}
			
			$executable = "php " . __DIR__ . DS . $程式 . 程式後綴 . ' ' . $參數;
			$output = null;
			$retval = null;
			echo NL;

			exec( $executable, $output, $retval );
			
			printOutput( $output );
		}
		else
		{
			echo "Not a valid option. Try again.\n";
		}
	}
}
?>