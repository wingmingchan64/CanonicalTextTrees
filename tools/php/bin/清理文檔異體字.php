<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\清理文檔異體字.php
*/
require_once(
	dirname( __DIR__, 4 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	"php" . DIRECTORY_SEPARATOR .
	"lib" . DIRECTORY_SEPARATOR .
	"函式.php" );
require_once( 
	dirname( __DIR__, 2 ) . DIRECTORY_SEPARATOR .
	'php' . DIRECTORY_SEPARATOR .
	'lib' . DIRECTORY_SEPARATOR .
	 'functions.php' );

	//$path = $target_folder . $file;
$path = "H:\github\CanonicalTextTrees\corpus\dufu\王狀元集百家注編年杜陵詩史\canonical_text" . '\08.txt';

if(
	is_file( $path )
	//&& preg_match( '/\.txt$/i', $file )
)
{
	//echo "File", NL;
	$txt = file_get_contents( $path );
	//$txt = normalize( 修復文字( $txt ) );
	$txt = 修復文字( $txt );
	//echo $txt, NL;
	file_put_contents( $path, $txt );
}
else
{
	echo "not found";
}
//}
?>