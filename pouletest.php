
 <?php
  $iddivision = $_GET['division'];
		 function prenomnom($numerojoueur)
		 {
	$ouvert = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	$req3 = "SELECT licencie.PERS_LB_PRENOM,licencie.PERS_LB_NOM FROM licencie WHERE LIC_ID=$numerojoueur";
$res3 = $ouvert->execute_query($req3);
		while ($ligne4 = $res3->fetch_assoc())
    echo $ligne4['PERS_LB_PRENOM']." ".$ligne4['PERS_LB_NOM']. '';
 }
 
 		 function prenomnomg($numerojoueur)
		 {
	$ouvert2 = new mysqli("127.0.0.1:3307", "root", "", "spidd");
	$req4 = "SELECT licencie.PERS_LB_PRENOM,licencie.PERS_LB_NOM FROM licencie WHERE LIC_ID=$numerojoueur";
$res4 = $ouvert2->execute_query($req4);
		while ($ligne5 = $res4->fetch_assoc())
    echo '<strong>'.$ligne5['PERS_LB_PRENOM']." ".$ligne5['PERS_LB_NOM'].'<strong>';
 }
 
 
 
 
 
 
 
$mysqli = new mysqli("127.0.0.1:3307", "root", "", "spidd");
$poules= $mysqli->query('SELECT POUL_ID FROM poule LIMIT 3'); 
while ($poules2 = $poules->fetch_assoc());
?>
 <?php
$arraypoules= $mysqli->query('SELECT POUL_ID FROM poule WHERE DIV_ID ='.$iddivision.' ORDER BY POUL_NM_GROUPE'); 
$arraypoules3 = [865726,865725,865724,865723,865722,865721,865720,865719,65718,865717,865716,865715,865701];
?>
 <?php
$arrayniveauxtableau= $mysqli->query('SELECT niveau_ref.NIVREF_LB,niveau_ref.NIVREF_ID,tableau.TAB_ID,niveau_ref.TABREF_ID,niveau.NIV_ID FROM niveau_ref 
JOIN tableau ON tableau.TABREF_ID=niveau_ref.TABREF_ID
JOIN tour ON tableau.TOUR_ID=tour.TOUR_ID
JOIN niveau ON niveau.TAB_ID=tableau.TAB_ID AND niveau.NIVREF_ID=niveau_ref.NIVREF_ID
WHERE tour.DIV_ID='.$iddivision.'
ORDER BY niveau_ref.NIVREF_NB'); 
?>






<?php 
while ($arraypoules2 = $arraypoules->fetch_assoc())
{$idpoule = $arraypoules2['POUL_ID']
?>



<?php

$pouleinitiale=$mysqli->query( 'SELECT inscription.INSC_NB_DOSSARD,licencie.CLUB_ID,licencie.LIC_NB_POINT,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM,licencie.LIC_ID,club.CLUB_LB_COURT,cat_sport.CAT_CD,inscription.INSC_NB_RANG_POULE FROM inscription 
JOIN joueur ON joueur.JOUE_ID=inscription.JOUE_ID
JOIN licencie ON joueur.LIC_ID=licencie.LIC_ID
JOIN club ON licencie.CLUB_ID=club.CLUB_ID
JOIN cat_sport ON cat_sport.CAT_SPORT_ID=licencie.CAT_SPORT_ID
WHERE inscription.POUL_ID='.$idpoule.' ORDER BY inscription.INSC_NB_RANG_POULE' );

$requete= $mysqli->query( 'SELECT tableau_partie.TABPART_LB_PARTIE,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_ID,partie.LIC_ID,partie.LIC_LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID where POUL_ID='.$idpoule.' ORDER BY tableau_partie.TABPART_NM_TABLEAU' ); 

$ordrepoule= $mysqli->query( 'SELECT tableau_partie.TABPART_LB_PARTIE,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_ID,partie.LIC_ID,partie.LIC_LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID where POUL_ID='.$idpoule.' ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$table= $mysqli->query( 'SELECT tableau_partie.TABPART_LB_PARTIE,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_ID,partie.LIC_ID,partie.LIC_LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID where POUL_ID='.$idpoule.' ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$heure= $mysqli->query( 'SELECT tableau_partie.TABPART_LB_PARTIE,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_ID,partie.LIC_ID,partie.LIC_LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID where POUL_ID='.$idpoule.' ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$forfaitJ1= $mysqli->query( 'SELECT partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$forfaitJ2= $mysqli->query( 'SELECT partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$partiegagneJ1= $mysqli->query( 'SELECT partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie
JOIN licencie ON licencie.LIC_ID=partie.LIC_ID
JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID
JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU
where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$partiegagneJ2= $mysqli->query( 'SELECT partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie
JOIN licencie ON licencie.LIC_ID=partie.LIC_ID
JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID
JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU
where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );



$manche1= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manche2= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=2 ORDER BY tableau_partie.TABPART_NM_TABLEAU' ); 
$manche3= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=3 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manche4= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=4 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manche5= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=5 ORDER BY tableau_partie.TABPART_NM_TABLEAU' ); 
$manche6= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=6 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manche7= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU where POUL_ID='.$idpoule.' AND manche.MANCH_NB_RANG=7 ORDER BY tableau_partie.TABPART_NM_TABLEAU' ); 
$nomdivision= $mysqli->query( 'SELECT division.DIV_LB FROM poule JOIN division  ON division.DIV_ID=poule.DIV_ID WHERE poule.POUL_ID ='.$idpoule.'');
$numeropoule= $mysqli->query( 'SELECT POUL_NM_GROUPE FROM poule WHERE POUL_ID ='.$idpoule.'');

$classpoule= $mysqli->query( 'SELECT CLST_NB_RANG FROM classement WHERE POUL_ID ='.$idpoule.' ORDER BY CLST_NB_RANG');
$classrang= $mysqli->query( 'SELECT CLST_NB_RANG FROM classement WHERE POUL_ID ='.$idpoule.' ORDER BY CLST_NB_RANG');
$classjoueur= $mysqli->query( 'SELECT LIC_ID from classement WHERE POUL_ID ='.$idpoule.' ORDER BY CLST_NB_RANG');
$classforfait= $mysqli->query( 'SELECT CLST_RANG_FORFAIT FROM classement WHERE POUL_ID ='.$idpoule.' ORDER BY CLST_NB_RANG');








?>


<?php while ($numeropoule2 = $numeropoule->fetch_assoc()){;?>
<?php $nomdivision2 = $nomdivision->fetch_assoc();?>
  <FONT size="5pt"><?php echo ($nomdivision2['DIV_LB']." / "."Poule ".$numeropoule2['POUL_NM_GROUPE'] );?> </FONT>
 
 
 
 
 <table width="50%" border="3">
  <tr>
	<th width=100><CENTER>Rang initial</CENTER</th>
	<th width=100><CENTER>Joueur</CENTER</th>
	<th width=100><CENTER>Dossard</CENTER</th>
	<th width=100><CENTER>Points</CENTER</th>
	<th width=100><CENTER>Club</CENTER</th>
	<th width=100><CENTER>Catgéorie d'âge</CENTER</th>
	<?php  while ($pouleinitiale1 = $pouleinitiale->fetch_assoc()){;?> 
</tr>
 <td width=20><CENTER><?php echo ($pouleinitiale1['INSC_NB_RANG_POULE']);?> </CENTER></td>
 <td width=500><CENTER><?php echo ($pouleinitiale1['PERS_LB_NOM']." ".$pouleinitiale1['PERS_LB_PRENOM']);?> </CENTER></td>
 <td><CENTER><?php echo ($pouleinitiale1['INSC_NB_DOSSARD']);?> </CENTER></td>
 <td><CENTER><?php echo substr(($pouleinitiale1['LIC_NB_POINT']),0,-4);?> </CENTER></td>
 <td width=400><CENTER><?php echo ($pouleinitiale1['CLUB_LB_COURT']);?> </CENTER></td>
 <td><CENTER><?php echo ($pouleinitiale1['CAT_CD']);?> </CENTER></td>
</tr>
<?php } ?>
</table> 
 

 
<table width="100%" border="3">
  <tr>
	<th width=20><CENTER></CENTER</th>
	<th width=20><CENTER>Table</CENTER</th>
	<th width=20><CENTER>Heure</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=200><CENTER>Joueur 1</CENTER</th>
    <th width=200><CENTER>Joueur 2</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=50><CENTER>1</CENTER></th>
	<th width=50><CENTER>2</CENTER></th>
	<th width=50><CENTER>3</CENTER></th>
	<th width=50><CENTER>4</CENTER></th>
	<th width=50><CENTER>5</CENTER></th>
	<th width=75><CENTER>6</CENTER></th>
	<th width=75><CENTER>7</CENTER></th>
  </tr>
<?php  while ($donnees = $requete->fetch_assoc()){;?> 



<tr> 
<td width=20><CENTER> <?php $ordrepoule1 = $ordrepoule->fetch_assoc() ;?>
 <?php echo ($ordrepoule1['TABPART_LB_PARTIE']);?> </CENTER></td>
 <td><CENTER> <?php $table1 = $table->fetch_assoc() ;?>
 <?php echo ($table1['TABPART_NB_TABLE']);?> </CENTER></td>
 <td><CENTER> <?php $heure1 = $heure->fetch_assoc() ;?>
 <?php echo substr(($heure1['TABPART_DT_HEURE']),-9 ,-3) ;?> </CENTER></td>

   <td><CENTER> <?php $forfaitJ11 = $forfaitJ1->fetch_assoc();?>
 <?php
 if ($forfaitJ11['PARTI_BL_FORFAIT_J1']>0)
	 echo "F" 
   ;?> </CENTER></td> 
  
 <td> 
 <?php $partiegagneJ11 = $partiegagneJ1->fetch_assoc() ;?>
 <?php if ($partiegagneJ11['PARTI_BL_GAGNE1']>0) {
	 echo (prenomnomg($donnees['LIC_ID']));
 }
 else echo (prenomnom($donnees['LIC_ID'])) ;?>

 </td>



 <td> 
 <?php $partiegagneJ21 = $partiegagneJ2->fetch_assoc() ;?>
 <?php if ($partiegagneJ21['PARTI_BL_GAGNE2']>0) {
	 echo (prenomnomg($donnees['LIC_LIC_ID']));
 }
 else echo (prenomnom($donnees['LIC_LIC_ID'])) ;?>

 </td>
 
 
   <td><CENTER> <?php $forfaitJ21 = $forfaitJ2->fetch_assoc();?>
 <?php
 if ($forfaitJ21['PARTI_BL_FORFAIT_J2']>0)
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
<?php } ?>
</tr> 
</table>



<table width="50%" border="3">
  <tr>
  	<th width=20><CENTER>Classement</CENTER</th>
	<th width=100><CENTER>Joueur</CENTER</th>
	<th width=100><CENTER>Nb Points parties</CENTER</th>
	<th width=20><CENTER>Forfait</CENTER</th>
</tr>
<?php  while ($classpoule1 = $classpoule->fetch_assoc()){;?>
  <tr>
    <td><CENTER> <?php $classrang1 = $classrang->fetch_assoc() ;?>
 <?php echo ($classrang1['CLST_NB_RANG']);?> </CENTER></td>
 <td><CENTER> <?php $classjoueur1 = $classjoueur->fetch_assoc() ;?>
 <?php echo(prenomnom($classjoueur1['LIC_ID']));?></CENTER></td>
 
<?php 
$ptsparties= $mysqli->query( 'SELECT partie.LIC_ID,partie.LIC_LIC_ID,partie.PARTI_ID,partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2
FROM tableau_partie
JOIN poule ON poule.POUL_ID=tableau_partie.POUL_ID
JOIN partie ON partie.PARTI_ID=tableau_partie.PARTI_ID
WHERE tableau_partie.POUL_ID='.$idpoule.' AND partie.LIC_ID<>-101 AND partie.LIC_LIC_ID<>-101');
;?>
<?php $points=0 ;?>
<?php  while ($ptsparties1 = $ptsparties->fetch_assoc()){;?>

<?php  if ($ptsparties1['LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE1']==='1')
	{$points=$points+2;}
elseif ($ptsparties1['LIC_LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE2']==='1')
{$points=$points+2;}

elseif ($ptsparties1['LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE2']==='1' AND $ptsparties1['PARTI_BL_FORFAIT_J1']==='0')
{$points=$points+1;}

elseif ($ptsparties1['LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE2']==='1' AND $ptsparties1['PARTI_BL_FORFAIT_J1']==='1')
{$points=$points+0;}

elseif ($ptsparties1['LIC_LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE1']==='1' AND $ptsparties1['PARTI_BL_FORFAIT_J2']==='0')
{$points=$points+1;}

elseif ($ptsparties1['LIC_LIC_ID']===$classjoueur1['LIC_ID'] AND $ptsparties1['PARTI_BL_GAGNE1']==='1' AND $ptsparties1['PARTI_BL_FORFAIT_J1']==='1')
{$points=$points+0;}

;?>
<?php } ?>

 <td><CENTER> <?php echo ($points) ;?> </CENTER></td> 
  
 <td><CENTER> <?php $classforfait1 = $classforfait->fetch_assoc() ;?>
 <?php echo ($classforfait1['CLST_RANG_FORFAIT']);?> </CENTER></td>
 </tr>

<?php } ?>
</table>
<br>
<br>
<?php } ?>
<?php } ?>








<?php 
while ($arrayniveauxtableau1 = $arrayniveauxtableau->fetch_assoc())
{$idniveau = $arrayniveauxtableau1['NIV_ID']
 ?>
<?php 
$libellestableau= $mysqli->query( 'SELECT niveau_ref.NIVREF_LB,niveau_ref.NIVREF_ID,tableau.TAB_ID,niveau_ref.TABREF_ID,niveau.NIV_ID FROM niveau_ref 
JOIN tableau ON tableau.TABREF_ID=niveau_ref.TABREF_ID
JOIN tour ON tableau.TOUR_ID=tour.TOUR_ID
JOIN niveau ON niveau.TAB_ID=tableau.TAB_ID AND niveau.NIVREF_ID=niveau_ref.NIVREF_ID
WHERE tour.DIV_ID='.$iddivision.'
ORDER BY niveau_ref.NIVREF_NB');
?>
<?php 
$partiestableau= $mysqli->query('SELECT tableau_partie.TABPART_LB_PARTIE,tableau_partie.TABPART_NB_TABLE,tableau_partie.TABPART_DT_HEURE,tableau_partie.TABPART_ID_TABLEAU,partie.PARTI_ID,partie.LIC_ID,partie.LIC_LIC_ID,licencie.PERS_LB_NOM,licencie.PERS_LB_PRENOM
FROM partie
JOIN licencie ON licencie.LIC_ID=partie.LIC_ID
JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID
WHERE tableau_partie.NIV_ID='.$idniveau.'
ORDER BY tableau_partie.TABPART_NM_TABLEAU');

$partiegagnetabJ1= $mysqli->query( 'SELECT partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie
JOIN licencie ON licencie.LIC_ID=partie.LIC_ID
JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID
JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU
WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$partiegagnetabJ2= $mysqli->query( 'SELECT partie.PARTI_BL_GAGNE1,partie.PARTI_BL_GAGNE2,partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie
JOIN licencie ON licencie.LIC_ID=partie.LIC_ID
JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID
JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU
WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );




$manchetab1= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab2= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=2 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab3= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=3 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab4= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=4 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab5= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=5 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab6= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=6 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$manchetab7= $mysqli->query( 'SELECT manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=7 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );

$forfaittabJ1= $mysqli->query( 'SELECT partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );
$forfaittabJ2= $mysqli->query( 'SELECT partie.PARTI_BL_FORFAIT_J1,partie.PARTI_BL_FORFAIT_J2,tableau_partie.POUL_ID,tableau_partie.PARTI_ID,manche.MANCH_NB_SCORE1,manche.MANCH_NB_SCORE2 FROM partie JOIN licencie ON licencie.LIC_ID=partie.LIC_ID JOIN tableau_partie ON tableau_partie.PARTI_ID=partie.PARTI_ID JOIN manche ON manche.TABPART_ID_TABLEAU=tableau_partie.TABPART_ID_TABLEAU WHERE tableau_partie.NIV_ID='.$idniveau.' AND manche.MANCH_NB_RANG=1 ORDER BY tableau_partie.TABPART_NM_TABLEAU' );


?>

<table width="50%" border="3">
	<tr>
		<td><?php echo ($arrayniveauxtableau1['NIVREF_LB']);?></td>
	</tr>
	  <tr>
	<th width=20><CENTER></CENTER</th>
	<th width=20><CENTER>Table</CENTER</th>
	<th width=20><CENTER>Heure</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=200><CENTER>Joueur 1</CENTER</th>
    <th width=200><CENTER>Joueur 2</CENTER</th>
	<th width=10><CENTER>F</CENTER</th>
    <th width=50><CENTER>1</CENTER></th>
	<th width=50><CENTER>2</CENTER></th>
	<th width=50><CENTER>3</CENTER></th>
	<th width=50><CENTER>4</CENTER></th>
	<th width=50><CENTER>5</CENTER></th>
	<th width=50><CENTER>6</CENTER></th>
	<th width=50><CENTER>7</CENTER></th>
  </tr>
  
  <?php  while ($partiestableau1 = $partiestableau->fetch_assoc()){;?> 
  
  <tr> 
<td width=20><CENTER>  <?php echo ($partiestableau1['TABPART_LB_PARTIE']);?> </CENTER></td>
<td width=20><CENTER>  <?php echo ($partiestableau1['TABPART_NB_TABLE']);?> </CENTER></td>
<td width=20><CENTER>  <?php if ($partiestableau1['TABPART_NB_TABLE']>0) echo substr($partiestableau1['TABPART_DT_HEURE'],-9 ,-3) ;?> </CENTER></td>



<td><CENTER> <?php $forfaittabJ11 = $forfaittabJ1->fetch_assoc();?>
 <?php
 if ($forfaittabJ11['PARTI_BL_FORFAIT_J1']>0)
	 echo "F" 
   ;?> </CENTER></td> 

 <td> 
 <?php $partiegagnetabJ11 = $partiegagnetabJ1->fetch_assoc() ;?>
 <?php if ($partiegagnetabJ11['PARTI_BL_GAGNE1']>0) {
	 echo (prenomnomg($partiestableau1['LIC_ID']));
 }
 else echo (prenomnom($partiestableau1['LIC_ID'])) ;?>

 </td>



 <td> 
 <?php $partiegagnetabJ21 = $partiegagnetabJ2->fetch_assoc() ;?>
 <?php if ($partiegagnetabJ21['PARTI_BL_GAGNE2']>0) {
	 echo (prenomnomg($partiestableau1['LIC_LIC_ID']));
 }
 else echo (prenomnom($partiestableau1['LIC_LIC_ID'])) ;?>

 </td>
 
 
 
 







<td><CENTER> <?php $forfaittabJ21 = $forfaittabJ2->fetch_assoc();?>
 <?php
 if ($forfaittabJ21['PARTI_BL_FORFAIT_J2']>0)
	 echo "F" 
   ;?> </CENTER></td> 


 <td><CENTER> <?php $mmanchetab1 = $manchetab1->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab1['MANCH_NB_SCORE1'])) {} 
 else  echo ($mmanchetab1['MANCH_NB_SCORE1']."/".$mmanchetab1['MANCH_NB_SCORE2']);?> </CENTER></td>
  <td><CENTER> <?php $mmanchetab2 = $manchetab2->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab2['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab2['MANCH_NB_SCORE1']."/".$mmanchetab2['MANCH_NB_SCORE2']);?></CENTER> </td>
  <td><CENTER> <?php $mmanchetab3 = $manchetab3->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab3['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab3['MANCH_NB_SCORE1']."/".$mmanchetab3['MANCH_NB_SCORE2']);?></CENTER> </td>
   <td> <CENTER><?php $mmanchetab4 = $manchetab4->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab4['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab4['MANCH_NB_SCORE1']."/".$mmanchetab4['MANCH_NB_SCORE2']);?></CENTER> </td>
    <td> <CENTER><?php $mmanchetab5 = $manchetab5->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab5['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab5['MANCH_NB_SCORE1']."/".$mmanchetab5['MANCH_NB_SCORE2']);?></CENTER> </td>
	<td> <CENTER><?php $mmanchetab6 = $manchetab6->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab6['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab6['MANCH_NB_SCORE1']."/".$mmanchetab6['MANCH_NB_SCORE2']);?></CENTER> </td>
	<td> <CENTER><?php $mmanchetab7 = $manchetab7->fetch_assoc() ;?>
 <?php if (is_null($mmanchetab7['MANCH_NB_SCORE1'])) {} 
 else   echo ($mmanchetab7['MANCH_NB_SCORE1']."/".$mmanchetab7['MANCH_NB_SCORE2']);?></CENTER> </td>
</tr> 
<?php } ?>
</table>
<?php } ?>