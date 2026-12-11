<?php
/*
php H:\github\CanonicalTextTrees\tools\php\bin\registry\生成宋刻本異體字.php
*/
require_once(
	dirname( __DIR__, 5 ) . DIRECTORY_SEPARATOR .
	'Dufu-Analysis' . DIRECTORY_SEPARATOR .
	'tools' . DIRECTORY_SEPARATOR .
	"php" . DIRECTORY_SEPARATOR .
	"lib" . DIRECTORY_SEPARATOR .
	"函式.php" );
$異體字表 = 提取數據結構( 異體字 );
$異體字表keys = array_keys( $異體字表 );

$異體字s = "乆𠋣侣併俛僊𭀀兖兠卧别剥刼衂劒㓜㓛𠛳効勅勑夘却𨚫兎皃况决氷减凄飡𠅘龎竒并冝冨冦冩冢㓂𭁵𭁵𡨥𠖥𭂅厠厮厨厩𪠔𪠘厦龎㕔舘叙凖羗𠬧羗亘爼𠀋竒嘆呉吴啅㘅舎圎堦𡸁坈埸壷壻墻埽堞墯壠埿𱗐𫮛夲𠁊𡚁娱姧㛐媿嫰𡣕嬾属嵒﨑崑崙崷崪𡼲嶱𡺼嶽巗宫𭔃寃寔徃壷弃弈㢡𱝘𡰱屓弊吕舎乗丗廵𢌜廻迴歳𡖖𡖥庬啓彫庂徤湏彦叅彫徃𭠂怜恤惬恒悞𢡖慙憇𢠾𭞐慎愽懽㦸户扎𫼡採拂㨗摇搃揔摽撿撑掛捿揺擕𭣣敝敘歧殁𣩵斾昬㫝𠃵曅朶柸栢桉𬃪柂桞椀棲様𣗥𣗳棊㮣槃檝欹歘𣗥帀歧𭣣𠬧氊氲殁汎沾没洒汚𣲖泒洙𭰖洩沲𭰹𱦡温渌𭲞𣼛𫉗澁潊溆漵潜濳澹濵湧𤄷灧烜倐烟煖𤎆熖煑煇𤍠𭸟猨𫞤猪猨叚𫨻猒𤣥瑶𤨏𤨔𤓰甕甖甞産畒畆𤰞𭺾畨窶竪皐盃盌盗𥁞着甞盻𫀆禄竪眘歩秘䆫𥨊𥘉舋秖竝𥬇笋筞筯筭簮簷粮糚䊸絜絶緑𦂶緼綫縁纎𦁕缾罏罇羡觧翺耻𦕈聮𦖟舡舩覊𮌇𦙄𦛄脉脩脚𦝫胏臈兹荅葱𢚱𦭘荆𫟒蔟蒭葪蕭蘓藴孽𰲓蘂䝉虚䖍䖏艷虬虵虱门窶䮍𮕹覊𮮴覔覩謌謡讃謩𧺫趂𧿶跡踈𨂍蹰蹔輙迃迸逈迤逕逹遥遟逺𮟃郍鄉郷𭅼貟賖賛賔䝱寳蹔躭趂䤈醖䡄軰鈆鈎録𨦟鎻鏁鎮鑪閇閒閴閲𨵿𨶕陁䧟隂隣鞲㒹鬭飜颷飈飇䰟顔頼飡飱䭾駢𮪍駞騘𩥵𲌂驩𩦸髙𩯭飡鳬鴈裊䙚鵰鷄𪃩𬷮鷰鶵鸎𪃠䳵麤麵";

$宋刻本異體字s = array();
$字數 = mb_strlen( $異體字s );

for( $i = 0; $i < $字數; $i++ )
{
	$字 = mb_substr( $異體字s, $i, 1 );
	
	if( !in_array( $字, $異體字表keys ) && 
		!in_array( $字, $宋刻本異體字s )
	)
	{
		$宋刻本異體字s[] = $字;
	}
}

$ctt異體字表 =
	json_decode(
		file_get_contents(
			'H:\github\CanonicalTextTrees\schemas\json\registry\異體字.json'
	), true );
$ctt異體字s = array_keys( $ctt異體字表 );

foreach( $ctt異體字s as $ctt異體字 )
{
	if( !in_array( $ctt異體字, $宋刻本異體字s ) &&
		!in_array( $ctt異體字, $異體字表keys )
	)
	{
		$宋刻本異體字s[] = $ctt異體字;
	}
}

print_r( $宋刻本異體字s ); // 203

foreach( $宋刻本異體字s as $宋刻本異體字 )
{
	echo '"' . $宋刻本異體字 . '":"",' . NL;
}

?>