<?php
session_start();
define('MAINDIR', __DIR__);
class DB {
   
    private static $objInstance;  
    private static $pers_objInstance;
    private static $db_objInstance;
    private $settings;
    private $pers_settings;
    /*
     * Class Constructor - Create a new database connection if one doesn't exist
     * Set to private so no-one can create a new instance via ' = new DB();'
     */
    private function __construct() {}
   
    /*
     * Like the constructor, we make __clone private so nobody can clone the instance
     */
    private function __clone() {}
   
    /*
     * Returns DB instance or create initial connection
     * @param
     * @return $objInstance;
     */
    public static function getInstance() {      
        if(!self::$objInstance)
        {
           if (isset($_SESSION['instanceDef']))
              {
                self::$objInstance = $_SESSION['instanceDef']; 
              }
           else
              {
                $settings = parse_ini_file("config/default_settings.ini.php"); //,true per fare parsing includendo le sezioni[]
                $m_string = $settings['adapter'].":host=".$settings['host'].";dbname=".$settings['db'];
                self::$objInstance = new PDO($m_string, $settings['username'], $settings['password']);//"odbc:Driver={Microsoft Access Driver (*.mdb)};Dbq=C:\animals.mdb;Uid=Admin"
                self::$objInstance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //$_SESSION['instanceDef'] = self::$objInstance; 
              }
        }
       
        return self::$objInstance;
   
    } # end method

    /*
     * Returns DB instance or create initial connection
     * @param
     * @return $objInstance;
     */
    public static function getParameterInstance($adapter, $server, $catalog) {      
        /*
        if(!self::$pers_objInstance)
        {
           if (isset($_SESSION[$catalog]))
              {
                self::$pers_objInstance = $_SESSION[$catalog]; 
              }
           else
              {*/
                self::$pers_objInstance = null;
                $pers_settings = parse_ini_file("config/master_settings.ini.php"); //,true per fare parsing includendo le sezioni[]
                $m_string = $adapter.":host=".$server.";dbname=".$catalog;
                self::$pers_objInstance = new PDO($m_string, $pers_settings['username'], $pers_settings['password']);//"odbc:Driver={Microsoft Access Driver (*.mdb)};Dbq=C:\animals.mdb;Uid=Admin"
                self::$pers_objInstance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //$_SESSION[$catalog] = $objInstance; 
              /*}
        }*/       
        return self::$pers_objInstance;
   
    } # end method    
    
    public static function getReadOnlyInstance($catalog) {      
        /*
        if(!self::$pers_objInstance)
        {
           if (isset($_SESSION[$catalog]))
              {
                self::$pers_objInstance = $_SESSION[$catalog]; 
              }
           else
              {*/
                self::$pers_objInstance = null;
                $pers_settings = parse_ini_file("config/readonly_settings.ini.php"); //,true per fare parsing includendo le sezioni[]
                $m_string = $pers_settings['adapter'].":host=".$pers_settings['host'].";dbname=".$catalog;
                self::$pers_objInstance = new PDO($m_string, $pers_settings['username'], $pers_settings['password']);//"odbc:Driver={Microsoft Access Driver (*.mdb)};Dbq=C:\animals.mdb;Uid=Admin"
                self::$pers_objInstance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //$_SESSION[$catalog] = $objInstance; 
              /*}
        }*/       
        return self::$pers_objInstance;
   
    } # end method     
    
    public static function getdbInstance(  ) {      
        if(!self::$db_objInstance)
        {
           if (isset($_SESSION['instanceDB']))
              {
                self::$db_objInstance = $_SESSION['instanceDB']; 
              }
           else
              {
                $settings = parse_ini_file("config/settings.ini.php"); //,true per fare parsing includendo le sezioni[]
                $m_string = $settings['adapter'].":host=".$settings['host'].";dbname=".$settings['db'];
                self::$db_objInstance = new PDO($m_string, $settings['username'], $settings['password']);//"odbc:Driver={Microsoft Access Driver (*.mdb)};Dbq=C:\animals.mdb;Uid=Admin"
                self::$db_objInstance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                //$_SESSION['instanceDB'] = $db_objInstance; 
              }
        }
       
        return self::$db_objInstance;
   
    }    
    /*
     * Passes on any static calls to this class onto the singleton PDO instance
     * @param $chrMethod, $arrArguments
     * @return $mix
     */
    //__callStatic aggiunta da PHP 5.3 in poi....
	final public static function __callStatic( $chrMethod, $arrArguments ) {
           
        $objInstance = self::getInstance();
       
        return call_user_func_array(array($objInstance, $chrMethod), $arrArguments);
       
    } # end method
   
}
if (!defined('IN_CLUDE')) {die('Accesso Non Consentito!');}

