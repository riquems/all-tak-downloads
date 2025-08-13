<?php
include_once 'common.php';
?>
<!DOCTYPE html><!-- HTML 5 -->

<head>
<meta name="description" content="All TA:K Downloads - The TA:K Downloads Central!">
<meta name="keywords" content="TAK, Total Annihilation Kingdoms, Downloads, TA:K Downloads, TA:Kingdoms, Total Annihilation Kingdoms Universe, TA:K Universe, ATKD, ATD, Cavedog, Cavedog Entertainment, The Iron Plague, Total Annihilation Kingdoms The Iron Plague, RTS, Real Time Strategy, Medieval, Iron Plague, All TA:K Downloads">
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<link href="Kingdoms.ico" rel="icon" type="image/vnd.microsoft.icon" />
<link href="Kingdoms.ico" rel="shortcut icon" type="image/vnd.microsoft.icon" />
<title><?php echo $lang['HOME_TITLE']; ?></title>
<link rel="stylesheet" type="text/css" href="Style.css" />
<link rel="stylesheet" type="text/css" href="Menus Style.css" />

<meta name="google-translate-customization" content="15c8766c0c2eb2d8-670a8851059f3e0c-g57a391b5473b54b4-1b" />

</head>

<body>
<div id="Conteudo">
	
	<!--begin-->

	<img src="http://i.imgur.com/CMifSNI.png" width = "1280" />

	<img src="http://i.imgur.com/dg51K9J.png" align="left" style="z-index: 5;"/>

	<img src="http://i.imgur.com/i4B5g2i.png" align="right" />

	<img src="pergaminho.jpg" height= "300" style="position: absolute; width: 1020px; top: 22px; z-index: -5;"/>

	<center><img src="http://i.imgur.com/PGJanE0.png" alt="All TA:K Downloads"/></center>

	<!--<?php
	$ip = $_SERVER['REMOTE_ADDR']; //Aqui pegamos o IP do visitante!
	$data = date("d/m/Y"); //Pegamos data e guardamos na variável
	$hora = date("H:i:s"); //Pegamos hora e guardamos na variável
	$string = "$data - $hora -> $ip\r\n"; //Montamos a string que iremos salvar, com \r\n no final pra quebrar linha
	$fp = fopen("arquivo.txt", "a"); //Abrimos o arquivo com o parâmetro a, que escreve no final do arquivo
	fwrite($fp, $string); //Escrevemos
	fclose($fp); //Fechamos o arquivo 
	?>-->

	<?php echo $lang['MENU']; ?>
	<br/>
	<br/>
	<div class="Text">

		<?php echo $lang['INTRO']; ?>

		<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('OlderUpdates') .style.display=='none') {document.getElementById('OlderUpdates') .style.display=''}else{document.getElementById('OlderUpdates') .style.display='none'}">Show/hide</button>
		<br/>
		
		<div id="OlderUpdates" style="display:none" class="tutop">
		<p>• 05/27/15</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/27/15') .style.display=='none') {document.getElementById('05/27/15') .style.display=''}else{document.getElementById('05/27/15') .style.display='none'}">Show/hide</button><br/><div id="05/27/15" style="display:none">
        	<p>Update note: I guess I should make things clearer for you guys, so here we go.</p>
            
        	<p>♦Site♦</p>
            <p>-Removed Packs Ready for Playing. //Idk, useless I think</p>
			<p>-Made shorter intros to my site and the setups. </p>
			<p>-Changed download links images, from "Download 1" and "Download 2" to "Download: Link 1 - Link 2" format.</p>
         </div>
         <hr/>

		<p>• 02/14/15</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/14/15') .style.display=='none') {document.getElementById('02/14/15') .style.display=''}else{document.getElementById('02/14/15') .style.display='none'}">Show/hide</button><br/><div id="02/14/15" style="display:none">
        	<p>♦All TA:K Downloads: Useful Tools♦</p>
    		<p>-Added an awesome program made by Wqaopl: TNT Maker. It'll let you make and read TNT files.</p>
         </div>
         <hr/>
         
		<p>• 08/29/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('08/29/14') .style.display=='none') {document.getElementById('08/29/14') .style.display=''}else{document.getElementById('08/29/14') .style.display='none'}">Show/hide</button><br/><div id="08/29/14" style="display:none">
        	<p>♦Site♦</p>
    		<p>-Moved FAQs Page to a section in Tutorials Page.</p>
			<p>-Added Chat as a new page, we can now talk there ;).</p>
			<p>-Changed the layout, a little bit.</p>
         </div>
         <hr/>

		<p>• 06/20/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/20/14') .style.display=='none') {document.getElementById('06/20/14') .style.display=''}else{document.getElementById('06/20/14') .style.display='none'}">Show/hide</button><br/><div id="06/20/14" style="display:none">
        	<p>♦Site♦</p>
    		<p>-Now instead of HTML the site has PHP files. (lol no difference for you, but it makes difference for me)</p>
         </div>
         <hr/>
         
		<p>• 06/19/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/19/14') .style.display=='none') {document.getElementById('06/19/14') .style.display=''}else{document.getElementById('06/19/14') .style.display='none'}">Show/hide</button><br/><div id="06/19/14" style="display:none">
        	<p>♦Site♦</p>
    		<p>-All images are now hosted on IMGur because Imageshack became paid.</p>
         </div>
         <hr/>
         
		<p>• 05/17/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/17/14') .style.display=='none') {document.getElementById('05/17/14') .style.display=''}else{document.getElementById('05/17/14') .style.display='none'}">Show/hide</button><br/><div id="05/17/14" style="display:none">
        	<p>♦Downloads: Useful Tools for TA:K♦</p>
    		<p>-Yeey, more one program that I'm bringing from Google's Depths to Surface. It's The TA:Kingdoms AI Profiler, it lets you build AIs much easier and faster. It's an awesome program and you should have it if you are a modder. \o/</p>
         </div>
         <hr/>
         
		<p>• 05/12/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/12/14') .style.display=='none') {document.getElementById('05/12/14') .style.display=''}else{document.getElementById('05/12/14') .style.display='none'}">Show/hide</button><br/><div id="05/12/14" style="display:none">
        	<p>♦Site♦</p>
    		<p>-Now scales properly with all resolutions (minimum recomended: 1280x*)</p>
            <p>♦Downloads♦</p>
			<p>-Btw, the Dropbox links are already back.</p>
         </div>
         <hr/>
         
		<p>• 04/05/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('04/05/14') .style.display=='none') {document.getElementById('04/05/14') .style.display=''}else{document.getElementById('04/05/14') .style.display='none'}">Show/hide</button><br/><div id="04/05/14" style="display:none">
        	<p>♦Downloads♦</p>
    		<p>-Dropbox links are off for a while. Use Copy links (Download 1) option instead.</p>
         </div>
         <hr/>


		<p>• 03/27/14</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('03/27/14') .style.display=='none') {document.getElementById('03/27/14') .style.display=''}else{document.getElementById('03/27/14') .style.display='none'}">Show/hide</button><br/><div id="03/27/14" style="display:none">
        	<p>♦All TA:K Downloads: Addons♦</p>
    		<p>-Added NoAck Addon to the list.</p>
         </div>
         <hr/>
         
		<p>• 11/07/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('11/07/13') .style.display=='none') {document.getElementById('11/07/13') .style.display=''}else{document.getElementById('11/07/13') .style.display='none'}">Show/hide</button><br/><div id="11/07/13" style="display:none">
        	<p>♦MY MOD♦</p>
    		<p>-Added my super mod called TA:K Reloaded Mod!!! It's in "My Projects part" or All TA:K Downloads, Mods Spoiler. ^^</p>
         </div>
         <hr/>
         
		<p>• 10/28/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('10/28/13') .style.display=='none') {document.getElementById('10/28/13') .style.display=''}else{document.getElementById('10/28/13') .style.display='none'}">Show/hide</button><br/><div id="10/28/13" style="display:none">
        	<p>♦Tutorials: Made by Me♦</p>
    		<p>-Added "How to Give and Share a % of your Mana with your Ally" Tutorial. =D</p>
         </div>
         <hr/>
         
		<p>• 10/27/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('10/27/13') .style.display=='none') {document.getElementById('10/27/13') .style.display=''}else{document.getElementById('10/27/13') .style.display='none'}">Show/hide</button><br/><div id="10/27/13" style="display:none">
        	<p>♦Downloads: All TA:K Downloads♦</p>
    		<p>-Updated New Era Mod to 5.0 version (before 4.2).</p>
         </div>
         <hr/>

		<p>• 09/27/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('09/27/13') .style.display=='none') {document.getElementById('09/27/13') .style.display=''}else{document.getElementById('09/27/13') .style.display='none'}">Show/hide</button><br/><div id="09/27/13" style="display:none">
        	<p>♦Site♦</p>
    		<p>-Moved Useful Sites to Tutorials Section, because the menu was so long.</p>
            <p>-Fixed some format issues.</p>
         </div>
         <hr/>
         
		<p>• 09/24/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('09/24/13') .style.display=='none') {document.getElementById('09/24/13') .style.display=''}else{document.getElementById('09/24/13') .style.display='none'}">Show/hide</button><br/><div id="09/24/13" style="display:none">
        	<p>♦Downloads: All TA:K Downloads♦</p>
    		<p>-Updated The New Era Mod version, its current now is 4.2. ;)</p>
         </div>
         <hr/>

		<p>• 07/20/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/20/13') .style.display=='none') {document.getElementById('07/20/13') .style.display=''}else{document.getElementById('07/20/13') .style.display='none'}">Show/hide</button><br/><div id="07/20/13" style="display:none">
        	<p>♦Downloads: All TA:K Downloads♦</p>
    		<p>-Updated The New Era Mod version, its current now is 3.8. ;)</p>
         </div>
         <hr/>
		<p>• 07/19/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/19/13') .style.display=='none') {document.getElementById('07/19/13') .style.display=''}else{document.getElementById('07/19/13') .style.display='none'}">Show/hide</button><br/><div id="07/19/13" style="display:none">
       	  <p>♦The Site</p>
		  <p>-Just, organized the site and there are a lot of things new. Let's goooooooo!!</p>
		  <p>-Dropbox links are back!!! yyeeeey!!!</p>
            <br />
            <p>♦My Projects♦</p>
		  <p>-The TA:K Setups 1.02 have been released. =D</p>
		  <p>Changes: Added a page with options, which you can choose a language for your TA:K. :D</p>
			<p>         Fixed A LOT OF BUGS! One of them was a bug that, when you choose a movie for download, then click next, and go back and select others, it gonna "stack" downloads (it is going to download the movies you selected (for example The Book of Darien), then sum more the ones you selected after going back (example Iron Plague and The Book of Darien AGAIN)) then it would be TBOD+TIP+TBOD (which is going to be a huge size). Well well, 	it's fixed and that's all that matters. ;D</p>
			<br/>
			<p>♦Downloads♦</p>
		  <p>-Removed Everything you need to play online, because it's not necessary anymore, my setups are in All TA:K Downloads section OR in My Projects. ;)</p>
         </div>
         <hr/>
	
		<p>• 07/08/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/08/13') .style.display=='none') {document.getElementById('07/08/13') .style.display=''}else{document.getElementById('07/08/13') .style.display='none'}">Show/hide</button><br/><div id="07/08/13" style="display:none">
        	<p>♦Downloads - All TA:K Downloads♦</p>
    		<p>-Removed All TA:K Downloads Pack because it makes so much traffic into DropBox and then Dropbox is disabling my public links.</p>
         </div>
         <hr/>
         
		<p>• 07/07/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/07/13') .style.display=='none') {document.getElementById('07/07/13') .style.display=''}else{document.getElementById('07/07/13') .style.display='none'}">Show/hide</button><br/><div id="07/07/13" style="display:none">
        	<p>♦Contact♦</p>
    		<p>-Changed my E-Mail from rique123twmsl_538@hotmail.com to Henrique-MS@Outlook.com</p>
         </div>
         <hr/>
    
		<p>• 07/06/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/06/13') .style.display=='none') {document.getElementById('07/06/13') .style.display=''}else{document.getElementById('07/06/13') .style.display='none'}">Show/hide</button><br/><div id="07/06/13" style="display:none">
        	<p>♦The Site♦</p>
			<p>-Improved design to be more sexy. :D</p>
			<br />
			<p>♦Downloads: All TA:K Downloads♦</p>
			<p>-Added All TA:K Downloads file, lol, it contains ALL the stuff of my site.</p>
			<br />
			<p>♦My Projects♦</p>
			<p>-Added My 2 Setups there.</p>
			<p>Updated my beautiful setups, fixed errors and bugs. It's now in 1.01 version. :D</p>
		</div>
		<hr/>
		<p>• 07/02/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('07/02/13') .style.display=='none') {document.getElementById('07/02/13') .style.display=''}else{document.getElementById('07/02/13') .style.display='none'}">Show/hide</button><br/><div id="07/02/13" style="display:none">
        	<p>♦Downloads - All TA:K Downloads♦</p>
			<p>-Updated New Era Mod from 3.31 to 3.6 version.</p>
         </div>
         <hr/>
         
		<p>• 06/29/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/29/13') .style.display=='none') {document.getElementById('06/29/13') .style.display=''}else{document.getElementById('06/29/13') .style.display='none'}">Show/hide</button><br/><div id="06/29/13" style="display:none">
        	<p>♦Downloads - All TA:K Downloads♦</p>
    		<p>-Added TA:K PathFinding in Total Annihilation: Kingdoms section.</p>
         </div>
         <hr/>
		<p>• 06/25/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/25/13') .style.display=='none') {document.getElementById('06/25/13') .style.display=''}else{document.getElementById('06/25/13') .style.display='none'}">Show/hide</button><br/><div id="06/25/13" style="display:none">
        	<p>♦The Site♦</p>
			<p>-Added a new Chat, you can access it here: <a href="http://alltakdownloads.6te.net/chat/" target="_blank">Chat</a>. To log as guest you need a username only, no password. If you want to register yourself in the chat talk with me.</p>
			<br />
			<p>♦Downloads♦</p>
			<p>-Changed the whole layout, added downloads in sections.</p>
         </div>
         <hr/>

		<p>• 06/13/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/13/13') .style.display=='none') {document.getElementById('06/13/13') .style.display=''}else{document.getElementById('06/13/13') .style.display='none'}">Show/hide</button><br/><div id="06/13/13" style="display:none">
        	<p>♦Downloads♦</p>
    		<p>--Added All TA:K Stuff. It is useful when you delete accidentally a necessary file to TA:K run fine and you don't want to reinstall it. ^^ // It's under construction yet, I will improve it with the time.</p>
         </div>
         <hr/>

		<p>• 06/12/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/12/13') .style.display=='none') {document.getElementById('06/12/13') .style.display=''}else{document.getElementById('06/12/13') .style.display='none'}">Show/hide</button><br/><div id="06/12/13" style="display:none">
        	<p>♦The Site♦</p>
			<p>-Changed all Download links to a Download button fucking epic with TA:K fonts.</p>
         </div>
         <hr/>

		<p>• 06/08/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/08/13') .style.display=='none') {document.getElementById('06/08/13') .style.display=''}else{document.getElementById('06/08/13') .style.display='none'}">Show/hide</button><br/><div id="06/08/13" style="display:none">
        	<p>♦Downloads: Total Annihilation: Kingdoms♦</p>
			<p>-Added the famous TF-Lord-Hawk-Claw setup. ;D</p>
         </div>
         <hr/>

		<p>• 06/03/13</p>
    	<button title="Click to show/hide content" type="button" onclick="if(document.getElementById('06/03/13') .style.display=='none') {document.getElementById('06/03/13') .style.display=''}else{document.getElementById('06/03/13') .style.display='none'}">Show/hide</button><br/><div id="06/03/13" style="display:none">
		<p>♦Downloads: Maps♦</p>
		<p>-Upgraded All Maps Pack. It's now 981 maps and even more organized!</p>
        </div>
         <hr/>

		<p>• 05/27/13</p>
		 <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/27/13') .style.display=='none') {document.getElementById('05/27/13') .style.display=''}else{document.getElementById('05/27/13') .style.display='none'}">Show/hide</button>
	<br/>
	<div id="05/27/13" style="display:none">
    <p>♦The Site♦</p>
    <p>-Improved the Site's layout.</p>
    <p>-Improved Index.</p>
    <p>-Fixed some broken links.</p>
  </div>
  <hr/>
  <p>• 05/07/13</p>
  <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/07/13') .style.display=='none') {document.getElementById('05/07/13') .style.display=''}else{document.getElementById('05/07/13') .style.display='none'}">Show/hide</button>
  <br/>
  <div id="05/07/13" style="display:none">
    <p>♦The Site♦</p>
    <p>-Added My Projects Page, there I will put all projects that I did for TA:K avaiable to download. =D</p>
    <p>-Improved Index.</p>
    <p>-Fixed some format issues.</p>
  </div>
  <hr/>
  <p>• 05/02/13</p>
  <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('05/02/13') .style.display=='none') {document.getElementById('05/02/13') .style.display=''}else{document.getElementById('05/02/13') .style.display='none'}">Show/hide</button>
  <br/>
  <div id="05/02/13" style="display:none">
    <p>♦Downloads♦</p>
    <p>-Fixed some broken links.</p>
  </div>
  <hr/>
  <p>• 04/06/13</p>
  <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('04/06/13') .style.display=='none') {document.getElementById('04/06/13') .style.display=''}else{document.getElementById('04/06/13') .style.display='none'}">Show/hide</button>
  <br/>
  <div id="04/06/13" style="display:none">
    <p>♦The Site♦</p>
    <p>-Fixed some format issues.</p>
    <p>-Organized the site.</p>
    <p>♦Downloads - Advanced Part - Addons♦</p>
    <p>-Added an Addon section.</p>
    <p>-Added Oskar's SinglePlayer Script Maps Addon, that makes people able to play scripted maps on singleplayer.</p>
  </div>
  <hr/>
  <p>• 04/04/13</p>
  <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('04/04/13') .style.display=='none') {document.getElementById('04/04/13') .style.display=''}else{document.getElementById('04/04/13') .style.display='none'}">Show/hide</button>
  <br/>
  <div id="04/04/13" style="display:none">
    <p>♦The Site♦</p>
    <p>-Yeahhh, finally, a site to put all my stuff \o. Hope you all like it, it isn't that COOL, YET! I'm gonna improve its interface yet...</p>
    <p>-Changed the most of the links from Google Drive to DropBox. Tell me if you find any wrong link. ^^'</p>
  </div>
  <hr/>
  <br />
  <p>Topic Updates (when it was just a topic, not a site):</p>
  <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('Topic Updates') .style.display=='none') {document.getElementById('Topic Updates') .style.display=''}else{document.getElementById('Topic Updates') .style.display='none'}">Show/hide</button>
  <br/>
  <div id="Topic Updates" style="display:none">
    <p>• 03/17/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('03/17/13') .style.display=='none') {document.getElementById('03/17/13') .style.display=''}else{document.getElementById('03/17/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="03/17/13" style="display:none">
      <p>=D</p>
      <p>♦This Topic♦</p>
      <p>-Changed the most of the links from Google Drive to DropBox. Tell me if you find any wrong link. ^^'</p>
    </div>
    <hr/>
    <p>• 03/12/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('03/12/13') .style.display=='none') {document.getElementById('03/12/13') .style.display=''}else{document.getElementById('03/12/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="03/12/13" style="display:none">
      <p>Here again, let's organize this!</p>
      <p>♦Topic♦</p>
      <p>-Fixed errors.</p>
      <p>♦All What You Need To Play TA:K Online♦</p>
      <p>-Changed Name to "Everything You Need to Play TA:K online". Because it's sexyer.</p>
      <p>♦Tutorials♦</p>
      <p>-Added "How to make my Movies work?" tutorial.</p>
    </div>
    <hr/>
    <p>• 03/11/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('03/11/13') .style.display=='none') {document.getElementById('03/11/13') .style.display=''}else{document.getElementById('03/11/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="03/11/13" style="display:none">
      <p>Woah! Finally, finished my new setup, hope you all liked it. =D And, gonna back to work... =))</p>
      <p>♦This Topic♦</p>
      <p>-Changed the banner, added a better one. (hope you all liked it too) =))</p>
      <p>♦All What You Need to Play TA:K Online♦</p>
      <p>-Moved the actually files to a "Manual installing setups".</p>
      <p>-Added MY SETUP there, hahaha awesome!</p>
      <p>♦Advanced Part: Campaigns' Movies♦</p>
      <p>-Added both campaigns' movies, TBOD (The Book of Darien) and TIP (The Iron Plague) ones. =D</p>
    </div>
    <hr/>
    <p>• 03/02/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('03/02/13') .style.display=='none') {document.getElementById('03/02/13') .style.display=''}else{document.getElementById('03/02/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="03/02/13" style="display:none">
      <p>♦Advanced Part: Servers♦</p>
      <p>-Added Servers section.</p>
      <p>-Moved Voobly, WarZone and GameRanger to this section.</p>
      <p>-Added KingReg for finding TA:K for WarZone.</p>
      <p>I will make more later, I'm sleepy now...</p>
    </div>
    <hr/>
    <p>• 02/28/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/28/13') .style.display=='none') {document.getElementById('02/28/13') .style.display=''}else{document.getElementById('02/28/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/28/13" style="display:none">
      <p>♦Mods♦</p>
      <p>-Updated T-Mod mod, added 3.3 (latest) and 2.0 (stable) versions.</p>
      <p>♦Useful Tools♦</p>
      <p>-Updated Spagg's TA:K Book to latest version.</p>
      <p>-Updated & Renamed from "Pack with all these tools below" to "All Tools Pack".</p>
      <p>-Put "Essentials Tools for Modding" to make it more readable.</p>
    </div>
    <hr/>
    <p>• 02/26/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/26/13') .style.display=='none') {document.getElementById('02/26/13') .style.display=''}else{document.getElementById('02/26/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/26/13" style="display:none">
      <p> Finally...</p>
      <p>♦This Topic: Source Codes♦</p>
      <p>-Added Source Codes section, to make tools more readable.</p>
      <p>-Added all Source Codes I've found.</p>
      <p>♦Races♦</p>
      <p>-Added the Original The Banished Race & Gundalf Version (with the bugfixes).</p>
      <p>♦Maps♦</p>
      <p>-Organized All Maps Pack, removed 46 doubled maps, .txt files and images files, I just put in another folder. Ok?</p>
      <p>-Updated Arthan Map Pack.</p>
    </div>
    <hr/>
    <p>• 02/20/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/20/13') .style.display=='none') {document.getElementById('02/20/13') .style.display=''}else{document.getElementById('02/20/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/20/13" style="display:none">
      <p>♦Advanced Part: AIs' Profiles♦</p>
      <p>-Added lots of AIs' Profiles for download, just to make Bot (AI) be harder. You must run it with TA:K Switcher.</p>
      <p>Just did it, later I will make more.</p>
    </div>
    <hr/>
    <p>• 02/19/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/19/13') .style.display=='none') {document.getElementById('02/19/13') .style.display=''}else{document.getElementById('02/19/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/19/13" style="display:none">
      <p>♦Advanced Part: Fonts' Images♦ (Sorry, forgot to add that before, but now it's avaiable)</p>
      <p>-Added Fonts' Images section to Advanced Part.</p>
      <p>-Added the fucking epic cool TA:K's fonts' images xD.</p>
    </div>
    <hr/>
    <p>• 02/18/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/18/13') .style.display=='none') {document.getElementById('02/18/13') .style.display=''}else{document.getElementById('02/18/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/18/13" style="display:none">
      <p>This is almost a beta-update. Not full, not empty. Gonna finish it tomorrow.</p>
      <p>♦This Topic♦</p>
      <p>-Just introduced some things better. (Gonna make a better introducing on more things, later).</p>
      <p>♦Advanced Part: Paches♦</p>
      <p>-Added Patches as a section in Advanced Part. (Moved 4.1bb patch to there.)</p>
      <p>-Added 3.0 patch.</p>
      <p>-Added 3.0 patch (with Darien Crusades).</p>
      <p>-Added 1.1 patch.</p>
      <p>-Added 2.0 patch.</p>
      <p>Obs.: Later I will make it clean/understandable, I didn't understand a lot of these patch things... Gonna add it today, and update it tomorrow. Ok? Some errors/mistakes can be in.</p>
    </div>
    <hr/>
    <p>• 02/16/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/16/13') .style.display=='none') {document.getElementById('02/16/13') .style.display=''}else{document.getElementById('02/16/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/16/13" style="display:none">
      <p>Let's go then:</p>
      <p>♦Maps♦</p>
      <p>-Updated Arthan TA:K Map Pack.</p>
      <p>♦Races♦</p>
      <p>-Updated The Banished Race, as gundalf wish. =D</p>
      <p>♦Mods♦</p>
      <p>-Added Arthan Mod.</p>
    </div>
    <hr/>
    <p>• 02/07/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/07/13') .style.display=='none') {document.getElementById('02/07/13') .style.display=''}else{document.getElementById('02/07/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/07/13" style="display:none">
      <p>♦This Topic♦</p>
      <p>-Upgraded Index.</p>
    </div>
    <hr/>
    <p>• 02/06/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/06/13') .style.display=='none') {document.getElementById('02/06/13') .style.display=''}else{document.getElementById('02/06/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/06/13" style="display:none">
      <p>♦Useful Tools♦</p>
      <p>-Added the RAD Video Tools to you be able to see the TA:K movies in .bik files.</p>
    </div>
    <hr/>
    <p>• 02/05/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/05/13') .style.display=='none') {document.getElementById('02/05/13') .style.display=''}else{document.getElementById('02/05/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/05/13" style="display:none">
      <p>FUCK YEAH! Finally! TAK TERRAIN SECTION EXPORTER & Minimap Viewer FOUND! And better, BY ME! LOLOLOL</p>
      <p>♦Useful Tools♦</p>
      <p>-Added TAK Terrain Section Exporter & Minimap Viewer to download! YAYAYYAY!</p>
      <p>-Added Fraps already registered for who wants to record videos.</p>
    </div>
    <hr/>
    <p>• 02/04/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('02/04/13') .style.display=='none') {document.getElementById('02/04/13') .style.display=''}else{document.getElementById('02/04/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="02/04/13" style="display:none">
      <p>Back to work. ;P</p>
      <p>I'm gonna change my update metod, now I'm going to update this topic every day, but just little updates per day, not big ones... Or I'm going to work on this topic every day, and the whole day. So, here we start: ^^</p>
      <p>♦This Topic♦</p>
      <p>-Added "All What You Need To Play TA:K Online". As the name says, it comes with what you need to play TA:K online: Total Annihilation: Kingdoms Setup, 4.1bb, and Gameranger. Only that. :)</p>
      <p>-Moved Change Log to the end of the topic. ;)</p>
      <p>-Fixed lots of my bad errors. Sorry! :D</p>
      <p>-Updated Index.</p>
      <p>♦Races♦</p>
      <p>-Added Ulterior Race.</p>
      <p>♦Useful Tools♦</p>
      <p>-Added the source code of Scriptor v1 (OMG, it was very hard to find in google :D).</p>
      <p>♦Tutorials♦</p>
      <p>-Added "How to make the graphics/effects look better in TA:K".</p>
    </div>
    <hr/>
    <p>• 01/07/13:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('01/07/13') .style.display=='none') {document.getElementById('01/07/13') .style.display=''}else{document.getElementById('01/07/13') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="01/07/13" style="display:none">
      <p>♦This Topic♦</p>
      <p>-Added Index.</p>
      <p>-Edited the topic's layout. It is so sexy now! LOL!</p>
      <p>♦Advanced Part: Total Annihilation: Kingdoms♦</p>
      <p>-Added some servers that supports Total Annihilation: Kingdoms for playing, such as WarZone and Voobly.</p>
      <p>♦This Topic: Fonts' Images♦</p>
      <p>-Added Fonts' Images to this topic. Next Update.</p>
      <p>-Added the fucking epic cool TA:K's fonts' images. Next Update.</p>
      <p>♦Useful Tools♦</p>
      <p>-Added TA:K Book java program made by Spagg. Very useful tool to see the units' stats.</p>
      <p>♦Tutorials♦</p>
      <p>-Added "Description/Explanations of some TA:K files formats" as I promised that it was going to be in my next update. =)</p>
    </div>
    <hr/>
    <p>• 12/21/12:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('12/21/12') .style.display=='none') {document.getElementById('12/21/12') .style.display=''}else{document.getElementById('12/21/12') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="12/21/12" style="display:none">
      <p>Oh well, my computer has picked up a virus and I needed to format it... But finally, the update:</p>
      <p>♦CD Covers♦</p>
      <p>-Added Total Annihilation: Kingdoms' Front and CD Cover, and Total Annihilation: Kingdoms: The Iron Plague Front and Back Covers.</p>
      <p>♦Maps♦</p>
      <p>-Added Capt, Etherlord, Sage and Wqaopl's Map Packs.</p>
      <p>-Tourney Map Pack in progress.</p>
      <p>♦Useful Tools♦</p>
      <p>-Added two new tools: 3DO Viewer and Quick GAF Viewer.</p>
      <p>-Added the Source Code of 3do Builder 1.1 and GAF Builder 1.0 (outdated, but there are only source codes for this version…).</p>
      <p>♦Advanced Part: Total Annihilation: Kingdoms♦</p>
      <p>-Added "Manual from CD English". This manual comes in CD, and it is diferent than the one that is in your default TA:K's directory.</p>
      <p>-Added "The Unofficial Guide to Total Annihilation: Kingdoms". Obs.: This guide is for v1.0 TA:K version, but some tips works in 4.1bb one. (format in .pdf)</p>
      <p>♦Tutorials♦</p>
      <p>-In progress. Added the explanation of the most TA:K Format Files.</p>
      <p>-Added “Things to know about TA:K” as tutorial, it explains some bugs that can occur in a modder's life!</p>
      <p>♦Changes♦</p>
      <p>-Changed the name "Changes" to Change Log.</p>
    </div>
    <hr/>
    <p>• 11/29/12:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('11/29/12') .style.display=='none') {document.getElementById('11/29/12') .style.display=''}else{document.getElementById('11/29/12') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="11/29/12" style="display:none">
      <p>Sorry, I know that I am late with this update... ^^'</p>
      <p>♦CD Covers♦</p>
      <p>-Added CD Covers for this topic.</p>
      <p>-In progress: Added CD Covers of Total Annihilation Kingdoms, and Total Annihilation: Kingdoms: The Iron Plague.</p>
      <p>♦Maps♦</p>
      <p>-Added CD & DC, Capt, Etherlord, Rock Scripts, Wqaopl, Sage and Tourney's Maps Packs.</p>
      <p>-In progress Capt, Etherlord, Wqaopl and Tourney's Maps Packs.</p>
      <p>-Added "1v1 Basic by Ether" Map to "All Maps" file.</p>
      <p>♦Packs Ready for Playing♦</p>
      <p>-Removed the "Original Total Annihilation Kingdoms" CD files. And, instead of CD files, only the archives (already installed). I made this change because CD files aren't "Ready for Playing", if you want CD files: check "Advanced Part".</p>
      <p>♦Advanced Part: Total Annihilation: Kingdoms♦</p>
      <p>-Added Total Annihilation: Kingdoms CD Files.</p>
      <p>-Added Total Annihilation: Kingdoms: The Iron Plague CD Files.</p>
      <p>♦Useful Tools♦</p>
      <p>-Added HPI Pack and HPI Viewer's Source Codes.</p>
      <p>♦Changes♦</p>
      <p>-Modified the structure of Changes part.</p>
    </div>
    <hr/>
    <p>• 11/23/12:</p>
    <button title="Click to show/hide content" type="button" onclick="if(document.getElementById('11/23/12') .style.display=='none') {document.getElementById('11/23/12') .style.display=''}else{document.getElementById('11/23/12') .style.display='none'}">Show/hide</button>
    <br/>
    <div id="11/23/12" style="display:none">
      <p> ♦Tutorials♦</p>
      <p>-Added "How to find TA:K for GameRanger?" Tutorial.</p>
      <p>♦Useful Sites♦</p>
      <p>-Added Total Annihilation Design Group as useful site.</p>
      <p>-Added Original TA/TA:K Reference Bible as useful site.</p>
      <p>-Added Description for all useful downloads.</p>
      <p>♦Useful Tools♦</p>
      <p>-Added FBI Functions as Tutorial for TDFEdit.</p>
      <p>-Added BOS Functions and BOS Components as Tutorials for Scriptor and ScriptEditor.</p>
      <p>-Changed the Tutorial for all useful tools, instead of TA:K Reference Bible, put Original TA:K/TA Reference Bible.</p>
      <p>♦This Topic♦</p>
      <p>-Added Changes for this topic.</p>
    </div>
  </div>
  <hr/>
</div>
</div>
</div>

<br/>
<br/>
<br/>
<br/>
<br/>

<img src="http://i.imgur.com/qrCLqHy.png" width = "1280" />
</body>
<script type="text/javascript">
	var _gaq = _gaq || [];
	_gaq.push(['_setAccount', 'UA-41028595-1']);
	_gaq.push(['_trackPageview']);

	(function () {
		var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
		ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
		var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
	})();
</script>
</html>