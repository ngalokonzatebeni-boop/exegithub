?php
//syntaxe pour declarer une variable:
$nom;
//declarer et assigner la valeur
$nom="patient";
/*les valeurs a assigné peut etre de different type:
les entiers,les floats,les booleennes,et les chaines des caractères ,exemple:*/
//entier:
$nombre=1;
//float:
$nombre_reel=1.4;
//chaine des caractères:
$chaine='Marc';
//charactère:
$caractere='a';
$bool=true;
//mettre toujours un point virgule à la fin de chaque instruction
/*comment afficher une variable: utiliser l'instruction :
echo qui permet d'afficher la valeur d'une variable ou une information particulière*/
echo $nom;
echo"<br>";
echo $nombre;
echo"<br>";
echo $chaine;
echo"<br>";
//afficher le type et la valeur:
var_dump($nombre);
echo"<br>";
var_dump($nombre_reel);
echo"<br>";
var_dump($chaine);
echo"<br>";
var_dump($caractere);
echo"<br>";
var_dump($bool);
echo"<br>";

echo "Nom du fichier : " . $_SERVER['PHP_SELF'] . "<br>";
echo "Chemin absolu : " . $_SERVER['SCRIPT_FILENAME'] . "<br>";
echo "URI : " . $_SERVER['REQUEST_URI'] . "<br>";


//fin:les operateurs arithmetiques
//fin:06:01
//faire l'opération arithmetique:
$note=10;
$note2=15;
//afficher la moyenne
echo ($note+$note2)/2;
echo "<br>";
//les additions avec les chaines des caractères
$prenom="mark";
$nom="doe";
//ce calcul donne une erreur parceque les valeures de chaque variable ne sont pas des entiers
//echo $prenom+$nom;erruer
//php afficher zero parce qu'il ne voit ces chaines des caractères comme des valeurs 0
//la concatenation avec le signe points(.),php concatene ces deux variables qui sont des chaines des caractère
//concatenation avec espace

//echo $prenom.''.$nom;
//difference entre les guillemet simple et le guillemet double:
//le guillemet simple n'interprete pas la valeur d'une variable ni le retour à la ligne:
//le guillemet double interprete la valeur d'une variable et permet le saut de ligne 
// echo "$prenom $nom";
echo "$prenom \n $nom";
//nouvelle vidéo php 8
//les commentaires se fait avec double slash ou /* commentaire*/
//exemple avec echo pour afficher plusieur element,la virgule permet d'afficher plusieurs valeurs ou message à la fois en le separant par la virgule
//echo permet aussi d'afficher les elment du tableaux
echo 'a','b',1,'kamdjou';
//la methode print:qui permet d'afficher un seul element et on peut pas passer plus d'une variable
//exemple avec print:
print('kamdjou');

//print_r permet d'afficher les tableaux et ses elements et les nombres
print_r([1,8,3,14]);
//var_dump: permet d'afficher et d'ajouter les informations il nous donne le nom,type des donnée et la taille
var_dump("kamdjou");
//var_dump permet aussi d'afficher les elements du tableaux et plusieur detail.
var_dump([1,8,3,'a']);
//var_export: ajoute les cotes ou les guillements lors de l'affichage pour les variable de type string et affiche aussi les entiers ou nombres pour les variable de type, entier
var_export('salut les pros')
?>
<?php
//NOUVELLE TECHNOLOGIE
//fin:01:01:10
//nouvelle video le fichier index est connu comme le fichier d'entré lorsque on veut lancer un site sur internet.
//php est un langage serveur,il s'execute sur un serveur
//le resultat est contenu dans les pages htmls
//AMP:apach mysql et php
//on utilise php en local:
//on telecharge xamp un apach et visual studio code
//php est moin chers
//FIN:09:35
//continuer avec B.PROO
//fin 01:01:10
//debuter les variables en php8
//pour avoir une variable il faut connaitre son type des données
// pour declarer une vairable il faut le prefixer du symbole dollar ($)
//le nom des variables commence par un caractère ou un underscore
//le nom de variable ne peuvent pas commencer 
//le nom des variables peuvent contenir que des caractère alpha numerique de (A-Z,de 1-9)
//le nom des variables sont sensibles à la casse ($name et $NAME sont deux variable differentes)
// en codant sur vs code le php debute une page,le html et css vient apres rassurer vous que votre balise php est fermée avant de mettre du html et css
//afficher votre code php dans le html
$nom='kamdjou';
$prenom='Duplex';
$nick_name='tony';//en php on utilise le unique case cad mettre des enderscore pour separer une variable qui a plusieur nom.
//variable de type entier
$age=32;
$est_marie = true;
//variable de type float.
$account=1.2;
//avec la methode var_dump:
var_dump($est_marie);
//la constante type de variable qui ne change pas pendant l'execution du programme
//definir une constante avec la fonction define qui a deux arguments le premier argument est en magiscule(le nom de la constante) et le deuxieme est la valeur:
define('DATABASE','MYSQL');
define('DB_NAME','bproodev_db');
echo DATABASE;
echo DB_NAME;
echo $account;
echo "</br>";

//1:20:29 suite les tableaux
// le talbeau est un type de variable qui contient plusieurs valeurs
//chaque valeur d'un tableau est appelée un "elements"
//avec un tableau on peut stoker des valeurs entière, un nombre ou chaine des caractère
//chaque e valeur de tableau est appelée un "element"
//syntaxe pour declarer un tableau:
//syntaxe pour declarer un tableau vide:
$nombre = [];
//l'afficher
print_r($nombre);
echo "</br>";
// tableau rempli des elements:
//ce tableau a cinq element
// le premier indexe du tableau commence toujours  par Zero

$nombres= [1,25,14,180,50];
print_r($nombres);
// afficher un element du tableau il faut preciser son index
echo"</br>";
print_r($nombres[3]);
echo "</br>";
//avec var_dump affiche l'indexe',le type et la valeur et le nombre d'eleme,t d'un tableau
var_dump($nombres);
echo "<br>";
//un tableau peut avoir plusieur type d'element:
//entier,caractère,boolean,float
$nombres= [1,25,14,180,50,'a',true,'kamdjou'];
var_dump($nombres);
echo "</br>";
//declarer le tableau des fruits et une nouvelle syntaxe pour declarer un tableau
//il est important qu'un tableau comporte le meme type d'element
$fruits=array('Ananas','banane','orange','papaye','avocat');
var_dump($fruits);
var_dump($fruits[2]);
echo "</br>";
//fin:01:32:10
//tableau associatif.
// créer les array associés et ces array utilise des clès et valeur,la valeur peut etre un entier,boolean,caractère ou chaine des caractère.
$utilisateur = ['nom'=>'kamdjou','prenom'=>'Duplex','email'=>'bproodev@gmail.com','age'=>50];
print_r($utilisateur);
echo "</br>";
//pour afficher un element de tableau aossicié ,nous devons preciser sa clès
print_r($utilisateur['email']);
echo "<br>";
$tab=['mois'=>'marse','jour'=>'lundi','date'=>'2026','fete'=>'noel'];
print_r($tab);
echo "<br>";
print_r($tab['date']);
echo "<br>";
print_r($tab['mois']);
echo "<br>";
// la nouvelle syntaxe s'utilise souvent quand les données sont issues d'une base des données prend la forme des tableaux sous plusieurs arret.
// c'est tableau comprend plusieurs type des tableaux:
$tabs=[['mois'=>'septembre','jour'=>'dimanche','date'=>'2020','fete'=>'paques'],
['mois'=>'decembre','jour'=>'octobre','date'=>'2027','fete'=>'nouvellean'],['mois'=>'aout','jour'=>'vendredi','date'=>'2024','fete'=>'autre']];
// ceci n'est pas seulement un tableau associe mais un tableau qui beaucoup d'index.
// affichage de ce tableau qui a beaucoup d'indexe:
print_r($tabs);
echo "<br>";
// afficher un element avec le key,voici la syntaxe:vrai ok
print_r($tabs[1]['jour']);
print_r($tabs[1]['mois']);
print_r($tabs[1]['date']);
// afficher avec un echo cad le stocker dans deux variable different:
$profil = $tabs[1]['date'];
$profils = $tabs[2]['date'];
print_r("je m'appele $profil $profils");
echo "<br>";
/* fin 01:47:19
debut structure des controles
la syntaxe basique des conditions:
 la syntaxe basique des structures des controles commence par le mot basique et dans la parenthèse on met une condition if(condition) et on ouvre les accolades pour ecrire la logique:
  il faut que la condition soit vrai pour executer la logique,dans la logique il peut avoir un ou pluisieurs lignes ou 100lignes
si la condition est fausse le programme saute les instructions entre accollade et pour if(false){};affiche directement les instructions qui vient apres la condition  
*/
 if(true)
{
    echo "supeur la condition est vrai...";
// s'il y a plusieur instruction tant que la condition verifiée est vrai ,toutes ces instructions seront affichées
// utiliser toujours la balise html <br> en php pour aller à la ligne
echo "<br>";
echo "supeur la condition est vrai...";
echo "<br>";
echo "supeur la condition est vrai...";
echo "<br>";
echo "supeur la condition est vrai...";
}

echo "<br>";
echo "<br>";
echo "apres la condition";
echo "<br>";
// fin: 01:53:07
// les operateurs en php
//< inferieur à
// superieur à
// <= inferieur ou egal
//>=superieur ou egal à
// == egal à
// === identique à
//!= non égal à
//!== pas identique
if(10 < 20 )
{
    echo "oui effectivement 10 est inferieur à  20";
}
// si la condition est fausse il y a une autre possibilité de repondre en ajoutant le mot else
else
//on met else pour que si la condition est fausse else qui sera executé
{

echo "voilà c'est bien faux";

}
echo "<br>";
//on peut declarer une variable pour la mettre dans la condition syntaxe:
//if($age){}
//if et else sont des condtions if et sinon,cas des deux options si c'est vrai ou si c'est faux
$age = 30;
if($age > 21)
{
echo "oui vous etes eligible pour voter";
}
else
{
   echo "Desoler, vous etes encore mineur et pas le droit de voter"; 
}
//deuxième cas if,else, else if ,else if else if et else
// fin:02:00:28
// la methode date retoourne plusieurs element
// et attend que vous passiez quelque element en parametre:
// $dt = date('H:i:s');affiche 07:19:52 seconde
// $dte=date('H');
/*bien lire la methode date, si on passe d en minuscule retourne le jour (du premier au trente et un)01 to 31
D: en majuscule  retourne monday,thusday et...
h:retourne l'heure
i:retourne le microseconde

*/
//echo $dte;
$dte = 15;
//nouvelle syndaxe
if($dte < 4)
{
    echo"c'est premières heures de la journée";

}
elseif($dte < 6)
{
    echo"c'est le petit matin";
    
}
elseif($dte < 12)
{
    echo "c'est la matinée";

}
elseif($dte < 17)
    {
        echo "c'est l'après midi";
    }
elseif($dte < 23 )
    {
        echo "c'est le soir";
    }
else
    {
        echo "c'est premiers heures de la journée";
    }
    //fin:2h:08:34







?>

<?php
echo "</br>";
    $jour=date('w');
        //$jour=''.date('l').'';
        echo''.date('l').'';
        echo''.date('w').'';
        if($jour==0){
            echo "Nous sommes le:  Dimanche ".date('d-m-Y')."" ; 
        }elseif($jour==1){
            echo "Nous sommes le:   Lundi ".date('d-m-Y')."" ; 
        }elseif($jour==2){
            echo "Nous sommes le:  Mardi ".date('d-m-Y')."" ;
        }elseif($jour==3){
            echo "Nous sommes le:  Mercredi ".date('d-m-Y')."" ;
        }elseif($jour==4){
            echo "Nous sommes le:  Jeudi ".date('d-m-Y')."" ;
        }elseif($jour==5){
            echo "Nous sommes le:  Vendredi ".date('d-m-Y')."" ; 
        } else{
            echo "Nous sommes le:  Samedi".date('d-m-Y')."" ;  
         } 
?>
<?php
echo "</br>";
$prixnet=1890;
$prixApresRemise=0;
if ($prixnet>2000){
echo "la remise est 15%" ;
$prixApresRemise=$prixnet-($prixnet*0.15);
echo "<br/>le prix après remise est: <b> $prixApresRemise";
}elseif ($prixnet>1000){
echo "la remise est 10%" ;
$prixApresRemise=$prixnet-($prixnet*0.10);
echo "<br/>le prix après remise est: <b> $prixApresRemise";
} 
else{
echo "la remise est 5%" ;
$prixApresRemise=$prixnet-($prixnet*0.05);
echo "<br/>le prix après remise est: <b> $prixApresRemise";
}
?>
<?php

/*le switch
syntaxe: switch(valeur)
la valeur entre parenthese provient d'une variable et avec switch on ne pause pas des conditions
{ plusieurs case valeur:
    //code... on peut avoir plusieur case
     code...
     code...
     break; pour sortir de la condition si c'est vrai
     case valeur:
        code...
        code...
        code...
        code...
        break;
        code...
        code...
        code...
        code...
        break;
        code...
        code...
        code...
        code...
        break;
au cas ou aucune case est vrai on sort de la condition avec default
default:code...
si c'est un entier on ne met que case 1: 
    echo "entier";
}
*/
$vcouleur_preferer='bleu';
switch($vcouleur_preferer)
{
    case 'rouge':
echo "votre couleur preferer est le $vcouleur_preferer";
        break;
    case 'bleu':
        echo "votre couleur preferer est le $vcouleur_preferer";
        break;
    case 'verte':
        echo "votre couleur preferer est le $vcouleur_preferer";
        break;
    default:
    echo "la vous n'avez pas passé votre couleur preferer;



}
 //les boucles

?>






