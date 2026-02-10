<?php

class azienda{
    public $nome;
    public $citta;
    public $numeroDipendenti;

    public static $stipendioBase = 1500;
    public static $totaleAziende = 0;

    public function __construct($_nome, $_citta, $_numeroDipendenti = 0){
        $this->nome = $_nome;
        $this->citta = $_citta;
        $this->numeroDipendenti = $_numeroDipendenti;
    }

    public function verificaDipendenti(){
        if($this->numeroDipendenti >= 50){
            echo "L'ufficio $this->nome con sede a $this->citta ha ben 50 o più dipendenti. \n";
        } elseif($this->numeroDipendenti == 0){
            echo "L'ufficio $this->nome con sede a $this->citta non ha dipendenti. \n";
        }
    }

    public function spesaAnnuale(){
        $spesaAnnuale = self::$stipendioBase * 12 * $this->numeroDipendenti;
        echo "La spesa annuale dell'azienda $this->nome è di $spesaAnnuale euro. \n";
        return $spesaAnnuale;
    }

    public function spesaAnnualeTotale(){
        self::$totaleAziende += $this->spesaAnnuale();
    }

    public static function spesaTotaleAziende(){
        echo "La spesa totale di tutte le aziende è di " . self::$totaleAziende . " euro. \n";
    }

}

$azienda1 = new azienda("Aulab", "Bari", 50);
$azienda2 = new azienda("Google", "Mountain View", 100);
$azienda3 = new azienda("Microsoft", "Redmond", 200);
$azienda4 = new azienda("Apple", "Cupertino", 120);
$azienda5 = new azienda("Amazon", "Seattle", 180);

$azienda1->verificaDipendenti();
$azienda1->spesaAnnuale();

$azienda1->spesaAnnualeTotale();
$azienda2->spesaAnnualeTotale();

azienda::spesaTotaleAziende();




