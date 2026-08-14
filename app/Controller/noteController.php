<?php

require_once dirname(__DIR__)."/core/router.php";

class NoteController
{

    function note(): void
    {
      

     require_once dirname(__DIR__)."/view/note.html.php";
        
    }


    function aceuil()
    {
      require_once dirname(__DIR__)."/view/acceuiil.php";
   
    }
}