<?php

    var $cijena = null;
    var $brojSoba = 2;

    $sql = "SELECT * FROM apartmani WHERE " . if($cijena != null){$cijena} . "AND" . if($brojSoba != null){$brojSoba} . "";
?>