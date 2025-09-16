<?php
 
 
 		 function prenomnom($numerojoueur)
{
	$ouvert = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	$req3 = "SELECT licencie.LIC_NB_POINT,licencie.PERS_LB_PRENOM,licencie.PERS_LB_NOM FROM licencie WHERE LIC_ID=$numerojoueur";
    $res3 = $ouvert->execute_query($req3);
		while ($ligne4 = $res3->fetch_assoc())
   echo $ligne4['PERS_LB_PRENOM']." ".$ligne4['PERS_LB_NOM']; 
}
		 function points($numerojoueur)
{
	$ouvert = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	$req60 = "SELECT licencie.LIC_NB_POINT,licencie.PERS_LB_PRENOM,licencie.PERS_LB_NOM FROM licencie WHERE LIC_ID=$numerojoueur";
    $res60 = $ouvert->execute_query($req60);
		while ($ligne15 = $res60->fetch_assoc())
   echo substr(($ligne15['LIC_NB_POINT']),0,-4)."pts"    ; 
}
 		 function prenomnomg($numerojoueur)
		 {
	$ouvert2 = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	$req4 = "SELECT licencie.LIC_NB_POINT,licencie.PERS_LB_PRENOM,licencie.PERS_LB_NOM FROM licencie WHERE LIC_ID=$numerojoueur";
$res4 = $ouvert2->execute_query($req4);
		while ($ligne5 = $res4->fetch_assoc())
    echo '<strong>'.$ligne5['PERS_LB_PRENOM']." ".$ligne5['PERS_LB_NOM'].'<strong>';
 }
 
 
 
//$chimie = $_GET['club'];
	$ouvert = new mysqli("127.0.0.1:3307", "root", "", "spidd");
$listeclubs2 = "SELECT DISTINCT substr(club.CLUB_NM,3,2),club.CLUB_ID,club.CLUB_LB_COURT FROM licencie
JOIN joueur ON licencie.LIC_ID = joueur.LIC_ID
JOIN club ON licencie.CLUB_ID=club.CLUB_ID
WHERE PERS_LB_NOM <> 'absent' AND licencie.LIC_ID > 0 AND substr(club.CLUB_NM,3,2)=62 ORDER BY CLUB_LB_COURT";
    $listeclubs3 = $ouvert->execute_query($listeclubs2);?>
	
	 <?php while ($listeclubs4 = $listeclubs3->fetch_assoc()){;?>


		 <?php	$chimie = $listeclubs4['CLUB_ID'];
   		
$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
		
$listejoueurs = $mysqli->query( ' SELECT licencie.LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM,licencie.CLUB_ID,club.CLUB_LB_COURT FROM club
JOIN licencie ON club.CLUB_ID=licencie.CLUB_ID OR club.CLUB_ID=licencie.DOUBLE_CLUB_ID
JOIN joueur ON licencie.LIC_ID=joueur.LIC_ID
WHERE club.CLUB_ID='.$chimie.'  ORDER BY licencie.PERS_LB_NOM  ');

?>

 <?php while ($listejoueurs1 = $listejoueurs->fetch_assoc()){;?>
 
 
 
 

<?php
$req1 = $mysqli->query( 'SELECT
tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau.TOUR_ID,tableau_partie.TABPART_LB_PARTIE,niveau_ref.NIVREF_NB,niveau_ref.NIVREF_LB,niveau.TAB_ID,niveau.NIVREF_ID,division.DIV_LB,poule.POUL_ID,poule.POUL_LB,tableau_partie.POUL_ID,tableau_partie.NIV_ID,tableau_partie.PARTI_ID,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,partie.LIC_ID,partie.LIC_LIC_ID
FROM tableau_partie
JOIN partie ON partie.PARTI_ID = tableau_partie.PARTI_ID
LEFT JOIN poule ON tableau_partie.POUL_ID=poule.POUL_ID
LEFT JOIN niveau ON tableau_partie.NIV_ID=niveau.NIV_ID
LEFT JOIN niveau_ref ON niveau.NIVREF_ID=niveau_ref.NIVREF_ID
LEFT JOIN tableau ON niveau.TAB_ID=tableau.TAB_ID
LEFT JOIN tour ON tour.TOUR_ID=tableau.TOUR_ID
LEFT JOIN division ON poule.DIV_ID=division.DIV_ID OR tour.DIV_ID=division.DIV_ID 
WHERE LIC_ID='.$listejoueurs1['LIC_ID'].' OR LIC_LIC_ID='.$listejoueurs1['LIC_ID'].' ORDER BY division.DIV_LB,niveau_ref.NIVREF_NB,tableau_partie.TABPART_NM_TABLEAU');?>


	

<table width="100%" border="3">
 <FONT size="6pt"> <?php echo  (prenomnom($listejoueurs1['LIC_ID']));?></FONT>
  <tr>
	<th width=20><CENTER>Division</CENTER</th>
	<th width=20><CENTER>Poule / Rang tableau</CENTER</th>
	<th width=20><CENTER>Table</CENTER</th>
	<th width=20><CENTER>Heure</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=200><CENTER>Joueur 1</CENTER</th>
	<th width=10><CENTER>pts J1</CENTER</th>
    <th width=200><CENTER>Joueur 2</CENTER</th>
	<th width=10><CENTER>pts J2</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=50><CENTER>1</CENTER></th>
	<th width=50><CENTER>2</CENTER></th>
	<th width=50><CENTER>3</CENTER></th>
	<th width=50><CENTER>4</CENTER></th>
	<th width=50><CENTER>5</CENTER></th>
	<th width=75><CENTER>6</CENTER></th>
	<th width=75><CENTER>7</CENTER></th>
  </tr>
  
  
 <?php while ($ligne = $req1->fetch_assoc()){;?>
 
 <?php  $manche1 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=1');?>
<?php  $manche2 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=2');?>
<?php  $manche3 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=3');?>
<?php  $manche4 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=4');?>
<?php  $manche5 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=5');?>
<?php  $manche6 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=6');?>
<?php  $manche7 = $mysqli->query( 'SELECT manche.MANCH_NB_RANG,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM manche WHERE manche.TABPART_ID_TABLEAU='.$ligne['TABPART_ID_TABLEAU'].' AND manche.MANCH_NB_RANG=7');?>
 
 
 
 <tr> 
<td width=20><CENTER><?php echo ($ligne['DIV_LB']);?></CENTER></td>
<td width=20><CENTER>
<?php if ($ligne['TAB_ID']='NULL'){
	echo ($ligne['POUL_LB']);
}
echo $ligne['NIVREF_LB'];?>

</CENTER></td>
<td width=20><CENTER> <?php echo ($ligne['TABPART_NB_TABLE']);?> </CENTER></td>
<td width=20><CENTER><?php if ($ligne['TABPART_NB_TABLE']>0) echo substr($ligne['TABPART_DT_HEURE'],-9 ,-3) ;?>  </CENTER></CENTER></td>
<td><CENTER> <?php
 if ($ligne['PARTI_BL_FORFAIT_J1']>0)
	 echo "F" 
   ;?> </CENTER></td>








   
<td> 
 <?php if ($ligne['PARTI_BL_GAGNE1']>0) {
	 echo (prenomnomg($ligne['LIC_ID']));
 }
 else echo (prenomnom($ligne['LIC_ID'])) ;?>

 </td>
 
 <td width=20><CENTER> <?php  echo (points($ligne['LIC_ID']));?></CENTER></td>
 <td> 
 
 <?php if ($ligne['PARTI_BL_GAGNE2']>0) {
	 echo (prenomnomg($ligne['LIC_LIC_ID']));
 }
 else echo (prenomnom($ligne['LIC_LIC_ID'])) ;?>

 </td>
 
 
<td width=20><CENTER> <?php  echo (points($ligne['LIC_LIC_ID']));?></CENTER></td>
 
 
<td><CENTER> <?php
 if ($ligne['PARTI_BL_FORFAIT_J2']>0)
	 echo "F" 
   ;?> </CENTER></td> 
 <td><CENTER> <?php $mmanche1 = $manche1->fetch_assoc() ;?>
 <?php if (is_null($mmanche1['MANCH_NB_SCORE1'])) {} 
 else  echo ($mmanche1['MANCH_NB_SCORE1']."/".$mmanche1['MANCH_NB_SCORE2']);?> </CENTER></td>
  <td><CENTER> <?php $mmanche2 = $manche2->fetch_assoc() ;?>
 <?php if (is_null($mmanche2['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche2['MANCH_NB_SCORE1']."/".$mmanche2['MANCH_NB_SCORE2']);?></CENTER> </td>
  <td><CENTER> <?php $mmanche3 = $manche3->fetch_assoc() ;?>
 <?php if (is_null($mmanche3['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche3['MANCH_NB_SCORE1']."/".$mmanche3['MANCH_NB_SCORE2']);?></CENTER> </td>
   <td> <CENTER><?php $mmanche4 = $manche4->fetch_assoc() ;?>
 <?php if (is_null($mmanche4['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche4['MANCH_NB_SCORE1']."/".$mmanche4['MANCH_NB_SCORE2']);?></CENTER> </td>
    <td> <CENTER><?php $mmanche5 = $manche5->fetch_assoc() ;?>
 <?php if (is_null($mmanche5['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche5['MANCH_NB_SCORE1']."/".$mmanche5['MANCH_NB_SCORE2']);?></CENTER> </td>
	<td> <CENTER><?php $mmanche6 = $manche6->fetch_assoc() ;?>
 <?php if (is_null($mmanche6['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche6['MANCH_NB_SCORE1']."/".$mmanche6['MANCH_NB_SCORE2']);?></CENTER> </td>
	<td> <CENTER><?php $mmanche7 = $manche7->fetch_assoc() ;?>
 <?php if (is_null($mmanche7['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanche7['MANCH_NB_SCORE1']."/".$mmanche7['MANCH_NB_SCORE2']);?></CENTER> </td>

</tr>
 <?php  } ;?>
 <?php } } ;?>