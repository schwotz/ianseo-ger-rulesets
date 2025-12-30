<?php
/*
6 	Type_Indoor 18

$TourId is the ID of the tournament!
$SubRule is the eventual subrule (see sets.php for the order)
$TourType is the Tour Type (6)

*/

//
// Bibliothek "../lib.php" laden
//
// In dieser Bibliothek sind alle Funktionen definiert, die für das Anlegen der Wettkampfregeln notwendig sind.
//
// - UpdateTourDetails() // Anlegen der Wettkampf-Details
// - CreateDistanceInformation() // 
// - CreateDivision() // Anlegen der Bogenklassen
// - CreateClass() // Anlegen der Altersklassen
// - CreateSubClass() // Anlegen von Unterklassen (z.B. "z.Q.")
// - CreateTargetFace() // Anlegen von Auflagengrößen mit Filter für Disziplinen
// - CreateDistanceNew() // Anlegen von Entfernungen mit Filter für Disziplinen
// - CreateEvent() // Anlegen der Final-Disziplinen
// - InsertClassEvent() // Hinzufügen von Bogenklassen+Altersklassen zu Final-Disziplinen
//
require_once(dirname(dirname(__FILE__)) . '/lib.php');

// (Unklar wozu das dient)
$tourCollation = '';

// Globale Variabelen belegen
$tourDetTypeName		= 'Type_Indoor 18'; // Bezeichnung des Wettkampfes (aus Datei "Common/Languages/.../Tournament.php")
$tourDetNumDist			= '2';   // Entfernungen/Runden
$tourDetNumEnds			= '10';  // Passen pro Entfernung/Runde
$tourDetMaxDistScore	= '300'; // Maximale Ringe pro Qualifikationsrunde (Individual)
$tourDetMaxFinIndScore	= '150'; // Maximale Ringe pro Ausscheidungsrunde (Individual)
$tourDetMaxFinTeamScore	= '240'; // Maximale Ringe pro Ausscheidungsrunde (Team)
$tourDetCategory		= '2';   // 0: Other, 1: Outdoor, 2: Indoor, 4:Field, 8:3D
$tourDetElabTeam		= '0';   // 0:Standard, 1:Field, 2:3DI
$tourDetElimination		= '0';   // 0: No Eliminations, 1: Elimination Allowed
$tourDetDouble			= '0';
$tourDetGolds = '10';
$tourDetXNine ='9';
$tourDetGoldsChars = 'L';
$tourDetXNineChars = 'J';

// Wettkampf-Details definieren
$tourDetails = array(
    'ToCollation' => '',
    'ToTypeName' => $tourDetTypeName, 
    'ToNumDist' => $tourDetNumDist, 
    'ToNumEnds' => $tourDetNumEnds, 
    'ToMaxDistScore' => $tourDetMaxDistScore, 
    'ToMaxFinIndScore' => $tourDetMaxFinIndScore, 
    'ToMaxFinTeamScore' => $tourDetMaxFinTeamScore, 
    'ToCategory' => $tourDetCategory,
    'ToElabTeam' => $tourDetElabTeam,
    'ToElimination' => $tourDetElimination,
    'ToGolds' => $tourDetGoldsChars,
    'ToXNine' => $tourDetXNineChars,
    'ToGoldsChars' => $tourDetGoldsChars,
    'ToXNineChars' => $tourDetXNineChars,
    'ToDouble' => $tourDetDouble,
);

// Wettkampf-Details in die Datenbank übertragen
UpdateTourDetails($TourId, $tourDetails);

// 
// create a first distance prototype
//
$DistanceInfo = array($tourDetails['ToNumEnds'], 3);
$DistanceInfoArray = array();
array_push($DistanceInfoArray, $DistanceInfo);
array_push($DistanceInfoArray, $DistanceInfo);
//
CreateDistanceInformation($TourId, $DistanceInfoArray, 24, 4);

/*
Create Standard Division
*/
$i = 1;
CreateDivision($TourId, $i++, 'RC', 'Recurve');
CreateDivision($TourId, $i++, 'CU', 'Compound unlimited');
CreateDivision($TourId, $i++, 'CB', 'Compound blank');
CreateDivision($TourId, $i++, 'BB', 'Blankbogen');
CreateDivision($TourId, $i++, 'JB', 'Jagbdbogen');
CreateDivision($TourId, $i++, 'LB', 'Langbogen');
CreateDivision($TourId, $i++, 'PB', 'Primitivbogen');
CreateDivision($TourId, $i++, 'KB', 'Kompositbogen');


/*
CreateStandardClasses
*/
$i = 1;
CreateClass($TourId, $i++, 11, 12, 0, 'U12m', 'U12m', 'U12 männlich');
CreateClass($TourId, $i++, 11, 12, 1, 'U12w', 'U12w', 'U12 weiblich');

CreateClass($TourId, $i++, 13, 15, 0, 'U15m', 'U15m', 'U15 männlich');
CreateClass($TourId, $i++, 13, 15, 1, 'U15w', 'U15w', 'U15 weiblich');

CreateClass($TourId, $i++, 16, 18, 0, 'U18m', 'U18m', 'U18 männlich');
CreateClass($TourId, $i++, 16, 18, 1, 'U18w', 'U18w', 'U18 weiblich');

CreateClass($TourId, $i++, 19, 50, 0, 'H', 'H', 'Herren');
CreateClass($TourId, $i++, 19, 50, 1, 'D', 'D', 'Damen');

CreateClass($TourId, $i++, 51, 65, 0, 'Ü50m', 'Ü50m', 'Ü50 männlich');
CreateClass($TourId, $i++, 51, 65, 1, 'Ü50w', 'Ü50w', 'Ü50 weiblich');

CreateClass($TourId, $i++, 66, 200, 0, 'Ü65m', 'Ü65m', 'Ü65 männlich');
CreateClass($TourId, $i++, 66, 200, 1, 'Ü65w', 'Ü65w', 'Ü65 weiblich');

if ($SubRule == '2') {
    // Auch die Landesklassen einbinden
    CreateClass($TourId, $i++, 0, 10, 0, 'U10m', 'U10m', 'U10 männlich');
    CreateClass($TourId, $i++, 0, 10, 1, 'U10w', 'U10w', 'U10 weiblich');
}


/*
CreateStandardSubClasses
*/
$i = 1;
CreateSubClass($TourId, $i++, 'zQ', 'zur Qualifikation');

/*
Auflagengröße festlegen
*/
$i = 1;
// 80
// CU, RC 
// U10m, U10w, U12m, U12w
CreateTargetFace($TourId, $i++, '80\'er', 'REG-^(CU)|(RC)U1[02]', '0', TGT_OUT_FULL, 80, TGT_OUT_FULL, 80);
// 60
// CU, RC 
// U15m, U15w
CreateTargetFace($TourId, $i++, '60\'er', 'REG-^(CU)|(RC)U15', '0', TGT_OUT_FULL, 60, TGT_OUT_FULL, 60);
// 40
// CU
// U18m, U18w
CreateTargetFace($TourId, $i++, '40\'er', 'REG-^CUU18', '0', TGT_OUT_FULL, 40, TGT_OUT_FULL, 40);
// 40
// RC
// U18m, U18w, Ü50m, Ü50w, Ü65m, Ü65w
CreateTargetFace($TourId, $i++, '40\'er', 'REG-^RC(U18)|(Ü)', '0', TGT_OUT_FULL, 40, TGT_OUT_FULL, 40);
// 40 Spot
// RC
// D, H
CreateTargetFace($TourId, $i++, '40\'er Spot', 'REG-^RC[HD]', '0', TGT_IND_6_big10, 40, TGT_IND_6_big10, 40);
// 40 Spot
// CU
// D, H, Ü50m, Ü50w, Ü65m, Ü65w
CreateTargetFace($TourId, $i++, '40\'er Spot', 'REG-^CU[DHÜ]', '0', TGT_IND_6_small10, 40, TGT_IND_6_small10, 40);
// 80
// CB, BB, JB, LB, PB, KB
// U10m, U10w, U12m, U12w
CreateTargetFace($TourId, $i++, '80\'er', 'REG-^[CBJLPK]BU1[02]', '0', TGT_OUT_FULL, 80, TGT_OUT_FULL, 80);
// 80
// JB, LB, PB, KB
// U15m, U15w
CreateTargetFace($TourId, $i++, '80\'er', 'REG-^[JLPK]BU15', '0', TGT_OUT_FULL, 80, TGT_OUT_FULL, 80);
// 60
// CB, BB
// U15m, U15w
CreateTargetFace($TourId, $i++, '60\'er', 'REG-^[CB]BU15', '0', TGT_OUT_FULL, 60, TGT_OUT_FULL, 60);
// 60
// JB, LB, PB, KB
// U18m, U18w, H, D, Ü50m, Ü50w, Ü65m, Ü65w
CreateTargetFace($TourId, $i++, '60\'er', 'REG-^[JLPK]B(U18)|([DHÜ])', '0', TGT_OUT_FULL, 60, TGT_OUT_FULL, 60);
// 40
// CB, BB
// U18m, U18w, H, D, Ü50m, Ü50w, Ü65m, Ü65w
CreateTargetFace($TourId, $i++, '40\'er', 'REG-^[CB]B(U18)|([DHÜ])', '0', TGT_OUT_FULL, 40, TGT_OUT_FULL, 40);


/*
Entfernungen festlegen
*/

// Wettkampftyp ()
$TourType = 6;

// Entfernungen vordefinieren
//$dist_2x_10 = array(array('10m-1', 10), array('10m-2', 10));
$dist_2x_18 = array(array('18m-1', 10), array('18m-2', 10));

// Entfernungen anlegen
CreateDistanceNew($TourId, $TourType, '%', $dist_2x_18);

/*
Finale
*/
$i = 1;
// Disziplinen für die Final-Wettkämpfe festlegen
CreateEvent($TourId, $i++, 0, 0, 8, 2, 5, 3, 1, 5, 3, 1, 'RCH', 'Recurve Herren', 1, 240, 240, 0, 0, '', '', 40, 18);
CreateEvent($TourId, $i++, 0, 0, 8, 2, 5, 3, 1, 5, 3, 1, 'RCD', 'Recurve Damen', 1, 240, 240, 0, 0, '', '', 40, 18);

// Individual-Gruppen den Final-Wettkämpfen zuordnen
InsertClassEvent($TourId, 0, 1, 'RCH', 'RC', 'H');
InsertClassEvent($TourId, 0, 1, 'RCD', 'RC', 'D');


//
// if (empty($SubRule)) {
// print_r(empty("leer"));
// }
// print_r("\n");
// print_r($SubRule);

// die();