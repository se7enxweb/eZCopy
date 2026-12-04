<?php

require_once "ezc/Base/base.php";

spl_autoload_register( function( $className )
{
    ezcBase::autoload( $className );
} );


?>
