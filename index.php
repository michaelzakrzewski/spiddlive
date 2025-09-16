<!DOCTYPE>
<html>
    <head>
        <title>ma page web</title>
        <meta charset="utf-8">
    </head>
     
    <body>
 <FONT size="5pt">
 <?php $mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd"); 
 $epreuve = $mysqli->query('SELECT epreuve.EPRV_LB FROM epreuve WHERE epreuve.EPRV_ID>0');
 while ($epreuve1 = $epreuve->fetch_assoc()){;
 echo ($epreuve1['EPRV_LB']);
 };?>
</FONT>
<br>
<br>
    
        <form method="get" action="pouletest.php">
<label for="choix-division">Choisissez la division :</label>
<select name="division" id="division-select">
<?php
	$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	//	$mysqli->set_charset("utf8");
		
$req1 = "SELECT division.DIV_LB,division.DIV_ID FROM division WHERE DIV_LB <> 'Inconnue'";
$res1 = $mysqli->execute_query($req1);
		while ($ligne = $res1->fetch_assoc())
		// $licence = $ligne['LIC_ID']	
			 echo '<option value='.$ligne['DIV_ID'].'>'.$ligne['DIV_LB'].'</option>'; // liste ok 
		 ?>	
</select>
            <br/>
            <input type="submit" value="Valider la division"/>
		 </input>
		        </form>
				
				
				        <form method="get" action="partiesjoueur.php">
<label for="choix-joueur">Choisissez le joueur :</label>
<select name="joueur" id="joueur-select">
<?php
	$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	//	$mysqli->set_charset("utf8");
		
$req3 = $mysqli->query('SELECT licencie.LIC_ID,PERS_LB_PRENOM,PERS_LB_NOM,LIC_NB_LICENCE FROM licencie INNER JOIN joueur ON licencie.LIC_ID = joueur.LIC_ID WHERE PERS_LB_NOM <> "absent" AND licencie.LIC_ID > 0  ORDER BY PERS_LB_NOM');
		while ($ligne3 = $req3->fetch_assoc())
		// $licence = $ligne['LIC_ID']	
			 echo '<option value='.$ligne3['LIC_ID'].'>'.$ligne3['PERS_LB_NOM']." ".$ligne3['PERS_LB_PRENOM'].'</option>'; // liste ok 
		 ?>	
</select>
            <br/>
            <input type="submit" value="Valider le joueur"/>
		 </input>
		        </form>
				
				
				
				
				
								        <form method="get" action="partiesclub.php">
<label for="choix-joueur">Choisissez le club :</label>
<select name="club" id="joueur-select">
<?php
	$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	//	$mysqli->set_charset("utf8");
		
$req5 = $mysqli->query('SELECT DISTINCT club.CLUB_ID,club.CLUB_LB_COURT FROM licencie
JOIN joueur ON licencie.LIC_ID = joueur.LIC_ID
JOIN club ON licencie.CLUB_ID=club.CLUB_ID
WHERE PERS_LB_NOM <> "absent" AND licencie.LIC_ID > 0  ORDER BY CLUB_LB_COURT');
		while ($ligne5 = $req5->fetch_assoc())
		// $licence = $ligne['LIC_ID']	
			 echo '<option value='.$ligne5['CLUB_ID'].'>'.$ligne5['CLUB_LB_COURT'].'</option>'; // liste ok 
		 ?>	
</select>
            <br/>
            <input type="submit" value="Valider le club"/>
		 </input>
		        </form>
				
				
				 <form method="get" action="partiescomite.php">
<label for="choix-comite">Choisissez le comité :</label>
<select name="comite" id="comite-select">
<?php
	$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	//	$mysqli->set_charset("utf8");
		
$req6 = $mysqli->query('SELECT ORGA_ID,ORG_ORGA_ID,ORGA_LB,SUBSTR(ORGA_CD,2,2) FROM organisme WHERE organisme.ORGA_FG="D" AND organisme.ORGA_ID<>"-101" AND organisme.ORG_ORGA_ID="15" ORDER BY organisme.ORGA_LB');
		while ($ligne6 = $req6->fetch_assoc())			
echo '<option value='.$ligne6['ORGA_ID'].'>'.$ligne6['ORGA_LB'].'</option>';
		
		 ?>	
</select>
            <br/>
            <input type="submit" value="Valider le comité"/>
		 </input>
		        </form>
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
				
    </body>  
 
 
 
</html>