<?php
namespace HackatInnov;

class Initiation extends Evenement {
    private $nbPlaces;
    private $lesMateriels;  
    private $lesMembresParticipants;

    public function __construct($libelle, $dateHeure, $duree, $salle, $lAnimateur, $leTypePublic, $nb) {
        parent::__construct($libelle, $dateHeure, $duree, $salle, $lAnimateur, $leTypePublic);
        $this->nbPlaces = $nb;
        $this->lesMateriels = array();
        $this->lesMembresParticipants = array();
    }
    public function setNbPlaces($nb){
        if ($nb >= 0) {
            $this->nbPlaces = $nb;
        }
    }
    public function getNbPlaces(){ return $this->nbPlaces; }
    public function getLesMateriels(){ return $this->lesMateriels; }
    public function getLesMembresParticipants(){
        return $this->lesMembresParticipants;
    }
    
    // Correction Question B.1 a)
    public function ajouterMateriel($unLibelleMateriel, $uneQuantite) {
        if ($unLibelleMateriel != null && $unLibelleMateriel != "" && $uneQuantite > 0) {
            if (array_key_exists($unLibelleMateriel, $this->lesMateriels) == false) {
                $this->lesMateriels[$unLibelleMateriel] = $uneQuantite;
            }
        }
    }
    
    // Ajout Question B.1 c)
    public function ajouterParticipant($unParticipant) {
        if (count($this->lesMembresParticipants) < $this->nbPlaces) {
            array_push($this->lesMembresParticipants, $unParticipant);
            return true;
        }
        return false;
    }

    private function lesMaterielsToJson(){
        $chaineJson = "\"materiels\" : [  \n";
        $debutChaine = true;
        foreach ($this->lesMateriels as $lib => $qte) {
            if ($debutChaine == false) {
                $chaineJson = $chaineJson . ",\n"; 
            } else {
                $debutChaine = false;
            }
            $chaineJson = $chaineJson . "{ \n \"libelle\" : \"".$lib . "\",\n \"quantite\" : \"" . $qte . "\" }";
        }
        $chaineJson = $chaineJson . "]  \n"; 
        return $chaineJson;
    }
    
    // Ajout Question B.1 d)
    private function lesParticipantsToJson() {
        $chaineJson = "\"participants\" : [\n";
        $debutChaine = true;
        foreach ($this->lesMembresParticipants as $unParticipant) {
            if ($debutChaine == false) {
                $chaineJson = $chaineJson . ",\n";
            } else {
                $debutChaine = false;
            }
            $chaineJson = $chaineJson . $unParticipant->toJson();
        }
        $chaineJson = $chaineJson . "\n]";
        return $chaineJson;
    }
    
    // Ajout Question B.1 e)
    public function toJson() {
        $chaineJson = parent::toJson() . ",\n";
        $chaineJson = $chaineJson . "\"nbPlaces\" : \"" . $this->nbPlaces . "\",\n";
        $chaineJson = $chaineJson . $this->lesMaterielsToJson();
        if (count($this->lesMembresParticipants) > 0) {
            $chaineJson = $chaineJson . ",\n" . $this->lesParticipantsToJson();
        }
        $chaineJson = $chaineJson . "\n}\n";
        return $chaineJson;
    }
}
?>
