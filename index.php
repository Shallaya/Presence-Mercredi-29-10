<?php
echo "Exrecice J1 - 1<br><br>";
class JeuVideo {
        public $nom;
        public $prix;
        public $plateforme;

        public function __construct($nom, $prix, $plateforme) {
            $this->nom = $nom;
            $this->prix = $prix;
            $this->plateforme = $plateforme;
        }};

$monJeuVideo = new JeuVideo("Call of Duty", 60, "PS5");

// $monJeuVideo->nom = "Call of Duty";
// $monJeuVideo->prix = 60;
// $monJeuVideo->plateforme = "PS5";

print_r($monJeuVideo);
echo "<br><br>Jeu: " . $monJeuVideo->nom . "<br>";
echo "Prix: " . $monJeuVideo->prix . " euros<br>";
echo "Plateforme: " . $monJeuVideo->plateforme . "<br>";


echo "<br><br>Exrecice J1 - 2<br><br>";
class JeuVideo2 {
        public $nom;
        public $prix;
        public $plateforme;
        public $stock;
        
        public function __construct($nom, $prix, $plateforme, $stock) {
            $this->nom = $nom;
            $this->prix = $prix;
            $this->plateforme = $plateforme;
            $this->stock = $stock;
        }
            
        public function verifStock() {
            if ($this->stock < 1) {
                echo "Rupture";
            } else {
                echo "En stock";
            }
        }}

$monJeuVideo = new JeuVideo2("Call of Duty", 60, "PS5", 0);

print_r($monJeuVideo);
echo "<br><br>";
$monJeuVideo->verifStock();


echo "<br><br>Exrecice J1 - 3<br><br>";
class JeuVideo3 {
        public $nom;
        public $prix;
        public $plateforme;
        public $stock;
        
        public function __construct($nom, $prix, $plateforme, $stock) {
            $this->nom = $nom;
            $this->prix = $prix;
            $this->plateforme = $plateforme;
            $this->stock = $stock;
        }
            
        public function verifStock() {
            if ($this->stock < 1) {
                echo "Rupture";
            } else {
                echo "En stock";
            }
        }

        public function afficherInfos() {
            echo "Jeu: " . $this->nom . "<br>";
            echo "Prix: " . $this->prix . " euros<br>";
            echo "Plateforme: " . $this->plateforme . "<br>";
            echo "Stock: " . $this->stock . "<br>";
        }}

$jeuxVideos = [
    new JeuVideo3("Subnautica", 45, "Nintendo Switch", 5),
    new JeuVideo3("Morrowind", 20, "Xbox One", 2),
    new JeuVideo3("Half Life", 25, "Xbox serie", 3),
    new JeuVideo3("Legend of Grimrock", 20, "PC", 2),
    new JeuVideo3("Minecraft", 25, "PS5", 0),
];

foreach ($jeuxVideos as $jeu) {
    $jeu->afficherInfos();
    $jeu->verifStock();
    echo "<br><br>";
}

?>