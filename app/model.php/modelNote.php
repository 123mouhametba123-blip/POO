
<?php 
require_once dirname(__DIR__ ). "/app/core/Database.php";

class AnneeModel
{
    public function getAnneEnCours(): array
    {
        $pdo = connexionDB();
        $sql = "SELECT * FROM anneeScolaires WHERE actif = 1";
        $result = query($pdo, $sql);
        return $result ;
    }
}