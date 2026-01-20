<?php

namespace Cruda;

setlocale(LC_TIME, 'es_AR.utf8');

/**
 * 
 * Clase para mantener las directivas de sistema.
 * Deben coincidir con las configuraciones del proyecto.
 * 
 */
class Constantes
{

    const NOMBRE_SISTEMA = "C.R.U.D.A. Flow";
    const ID_SISTEMA = "flow";

    const WEBROOT = "/var/www/html/flow";
    const APPDIR = "flow";
    const REMOTESERVERIP = "192.168.0.23";
    const LOCALSERVERIP = "localhost";
    const IP = Constantes::REMOTESERVERIP;  
    const SERVER = "http://".Constantes::IP;
    const APPURL = "http://".Constantes::IP."/flow";
    const URL_LOGIN = "http://".Constantes::IP."/flow/Vista/index.php";
    const URL_USUARIO = "http://".Constantes::IP."/flow/Vista/menu.php";
}
