# 杜工部集

---

Status: Draft

---

## 系統資訊

- 簡稱：洙
- 著述碼：WANGZHU

---

## 參考書籍

- 臺北國家圖書館藏《杜工部集》 〔國〕
https://commons.wikimedia.org/wiki/File:NCL-09514_%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86.pdf
- 臺北國立中央圖書館藏、影抄宋紹興間刊本《杜工部集》（實與國家圖書館藏本同）
- 上海圖書館藏宋本《杜工部集》（毛扆抄配本），見<a href="https://www.shuge.org/meet/topic/190010/">宋本《杜工部集》</a> 〔上〕 （因無法下載，只能看到一千頁）
- 王洙編《杜工部集》，張元濟輯《續古逸叢書·集》，江蘇古籍出版社2001年9月，頁121-350 〔續〕；此書卽上海圖書館藏宋本《杜工部集》影印、以北京圖書館本（錢鈔本）補足之版本
- 上海圖書館藏宋本、《續古逸叢書》本錯漏較多，故以臺北國家圖書館藏本爲底本，亦酌參蕭滌非主編《杜甫全集校注》之校記
- 《杜甫全集校注》以商務印書館1957年《宋本杜工部集》，卽《續古逸叢書》本，作底本，但多引錢鈔本補足、校正

---

## 目錄

- <a href="https://github.com/wingmingchan64/CanonicalTextTrees/blob/main/corpus/dufu/%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86/%E7%9B%AE%E9%8C%84.txt">目錄.txt</a>
- <a href="https://github.com/wingmingchan64/CanonicalTextTrees/blob/main/corpus/dufu/%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86/%E7%89%88%E6%9C%AC%E7%9B%AE%E9%8C%84.json">版本目錄.json</a>

---

## 目錄說明

例：

<pre>
奉贈韋左丞丈二十二韻 0276,01.01,0001,123,10,15
</pre>

- 詩題：奉贈韋左丞丈二十二韻
- 默詩碼：0276
- 卷詩碼：01.01
- 版詩碼：0001
- 〔續〕頁碼：123（實體書）
- 〔國〕頁碼：10（電子書）
- 〔上〕頁碼：15（電子書）

---

## 後設資料類別

- 題注
- 原注
- 異文
- 異體字
- 注釋
- 夾注
- 附錄

---

## PHP 指令

<pre>
php H:\github\Dufu-Analysis\tools\php\bin\生成數據結構.php

php H:\github\CanonicalTextTrees\tools\php\bin\執行路徑程式.php WANGZHU

php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\生成後設資料樹.php 4

php H:\github\CanonicalTextTrees\tools\php\bin\views\版本文檔碼→詩文.php 4
php H:\github\Dufu-Analysis\tools\php\bin\views\默認版本定位\默文檔碼→文賦.php 6165
php H:\github\CanonicalTextTrees\tools\php\bin\views\版本文檔碼→文賦.php 1102
</pre>

結果顯示：

<pre>
0004 遊龍門奉先寺

已從招提遊。更宿招提境。隂壑生虚籟。月林散清影。天闕象緯逼。雲卧衣裳冷。欲覺聞晨鐘。令人發深省。
</pre>

---

## 索引界面

<pre>
H:\php809>php H:\github\CanonicalTextTrees\tools\php\bin\杜工部集\目錄索引.php
要搜索甚麼？請輸入選項數字；用 exit 來結束。
Array
(
    [0] => 顯示目錄
    [1] => 默文檔碼→卷文檔碼
    [2] => 默文檔碼→默詩碼
    [3] => 默詩碼→卷詩碼
    [4] => 卷文檔碼→默文檔碼
    [5] => 卷詩碼→默詩碼
    [6] => 卷文檔碼→卷詩碼
    [7] => 默詩碼→版本目錄
    [8] => 卷詩碼→版本目錄
    [9] => 默文檔碼→著述內容
    [10] => 卷文檔碼→著述內容
)
</pre>

---

## 生成整部《杜工部集》

- 現階段只能顯示書的一部分
- 等到所有的文檔都整理好了，就可以用同一個程式，以文檔碼 1 至最後一個文檔碼作數字循環，生成整部《杜工部集》
- 或以 <a href="https://github.com/wingmingchan64/CanonicalTextTrees/blob/main/corpus/dufu/%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86/%E5%8D%B7_%E6%96%87%E6%AA%94%E7%A2%BC.json">卷_文檔碼.json</a> 作控制器，逐卷生成
- 以 PHP 程式生成的 .md 文檔，見 <a href="https://github.com/wingmingchan64/CanonicalTextTrees/tree/main/corpus/dufu/%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86/views">views</a>

---

## 校對

- 校記：<a href="https://github.com/wingmingchan64/CanonicalTextTrees/blob/main/corpus/dufu/%E6%9D%9C%E8%91%97%E8%BF%B0%E6%A0%A1%E8%A8%98/canonical_text/WANGZHU.txt">WANGZHU.txt</a>
- 一校：王洙序記、卷四至卷六
- 二校：卷一至卷三（以臺北國家圖書館藏本、上海圖書館藏宋本對校，差異見校記；異體字、異文分開處理）

---

## 備注

- 張諾丕、隗茂杰《四種〈杜工部集〉抄本考論》提到的四種抄本，未能看到靜嘉堂藏本、錢曾本，微覺遺憾
- 臺灣國家圖書館藏本優於上海圖書館藏宋本、《續古逸叢書》本，因後者錯漏較多（見校記）
- 《續古逸叢書》本包含錢曾本中，上海圖書館藏宋本所缺的資料，惜未能以錢曾本校正上海圖書館藏宋本的錯漏
- 蕭滌非主編《杜甫全集校注》之校記多用錢曾本校正《續古逸叢書》本，故極具參考價値
- 我采用的底本是臺灣國家圖書館藏本，而非《續古逸叢書》本；如有需要，則據其他版本文字補足
- 臺灣國家圖書館藏本爲抄本，異體字極多，我也盡量保留；但可以用程式把不必要的異體字過濾掉
- 校記記錄的是諸版本異同之處，但異體字則適度列出
- 校記中詩題前的文檔碼是默認版本文檔碼
- 坐標中的文檔碼是版本文檔碼（見目錄）
- <a href="https://github.com/wingmingchan64/CanonicalTextTrees/tree/main/corpus/dufu/%E6%9D%9C%E5%B7%A5%E9%83%A8%E9%9B%86/views">views</a> 文件夾裏儲存的是《杜工部集》的一些樣本 .md 文檔，主要用於校對、核實結果
- 葉嘉瑩說此書無注，然而，簡短的題注、注釋還是有的，如〚洙0033:〛《奉同郭給事湯東靈湫作》有「原。崑崙東北脚名也」的注釋。

---

## 葉嘉瑩評語

杜工部集二十卷、補遺一卷十六冊 宋王洙編 〔王本〕
續古逸叢書影印宋紹興刊本，卷首有宋仁宗寶元二年（公元一〇三九年）王洙序。
（按此書無注，然據以影印之原書，版本極佳，爲今日所見杜詩最早刊本。）