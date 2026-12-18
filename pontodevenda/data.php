<?php
// Modifica o fuso horário a ser utilizado.
date_default_timezone_set('America/Sao_Paulo');


// Exibe algo coisa como: Monday
echo date("l") . "\n";

// Exibe algo como: Monday 8th of August 2005 03:12:46 PM
echo date('l jS \of F Y h:i:s A') . "\n";

?>