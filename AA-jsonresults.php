<?php
/***DEBUG***/
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('IN_CLUDE',1);
/*** begin our session ***/
include_once "new_DB.Class.php";
$m_adapter = 'mysql';
//$m_server = '10.95.55.240';//srvpolmun
//$m_adapter = 'mysql';
//$m_server = '10.95.1.9';//serverwebpm//'10.95.55.240';//srvpolmun
$m_dbname = '';
$m_limit = -1;
$m_order = -1;
$m_filter = -1;
$m_filtervalue = -1;
$m_filterfield = -1;
$m_showdeleted = false;
$m_fields = '*';
$m_tablename = '';
$m_jointable = '';
$m_joinfield1 = '';
$m_joinfield2 = '';
$type = 'json';//'xml';//
// values from get
if (isset($_GET['dbname'])) {
    $m_dbname = filter_input(INPUT_GET, 'dbname', FILTER_SANITIZE_STRING);
}
if (isset($_GET['tablename'])) {
    $m_tablename = filter_input(INPUT_GET, 'tablename', FILTER_SANITIZE_STRING);
}
if (isset($_GET['jointable'])) {
    $m_jointable = filter_input(INPUT_GET, 'jointable', FILTER_SANITIZE_STRING);
}
if (isset($_GET['joinfield1'])) {
    $m_joinfield1 = filter_input(INPUT_GET, 'joinfield1', FILTER_SANITIZE_STRING);
}
if (isset($_GET['joinfield2'])) {
    $m_joinfield2 = filter_input(INPUT_GET, 'joinfield2', FILTER_SANITIZE_STRING);
}
if (isset($_GET['tablefields'])) {
    $m_fields = filter_input(INPUT_GET, 'tablefields', FILTER_SANITIZE_STRING);
}
if (isset($_GET['limit'])) {
    $m_limit = filter_input(INPUT_GET, 'limit', FILTER_SANITIZE_STRING);
}
if (isset($_GET['order'])) {
    $m_order = filter_input(INPUT_GET, 'order', FILTER_SANITIZE_STRING);
}
if (isset($_GET['showdeleted'])) {
    $m_showdeleted = filter_input(INPUT_GET, 'showdeleted', FILTER_SANITIZE_STRING);
}
if (isset($_GET['type'])) {
    $type = filter_input(INPUT_GET, 'type', FILTER_SANITIZE_STRING);
}
if (isset($_GET['filter'])) {
    $m_filter = preg_replace("/[^\x20-\x7E]/", "",filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_STRING));//FILTER_SANITIZE_URL preserving spaces
}
if (isset($_GET['filterfield'])) {
    $m_filterfield = filter_input(INPUT_GET, 'filterfield', FILTER_SANITIZE_STRING);
}
if (isset($_GET['filtervalue'])) {
    $m_filtervalue = filter_input(INPUT_GET, 'filtervalue'/*, FILTER_SANITIZE_STRING*/);
}
//


function replaceAccenti(&$item) {
    $item = str_replace ("é", "e",str_replace ("ù", "u",str_replace ("ò", "o",str_replace ("ì", "i",str_replace ("è", "e",str_replace ("à", "a",  str_replace("À", "A", $item)))))));    
    $item=preg_replace( '/[^[:print:]]/',' - ',$item);//'/[^a-zA-Z0-9\']/', '_', $item);
    //$newstr = str_replace("'", '', $newstr);
    //$item = str_replace ("é", "e",str_replace ("ù", "u",str_replace ("ò", "o",str_replace ("ì", "i",str_replace ("è", "e",str_replace ("à", "a",  str_replace("À", "A", $item)))))));
}

$where =" 1=1 ";
$order_by="";
$rows=10;
$current=1;
$limit_l=($current * $rows) - ($rows);
$limit_h=$limit_l + $rows ;
try{
//Handles Sort querystring sent from Bootgrid
/**/ 
if (isset($_REQUEST['sort']) && is_array($_REQUEST['sort']) )
{
$order_by="";
foreach($_REQUEST['sort'] as $key=> $value)
$order_by.=" $key $value";
$m_order = $order_by;
}
//DEBUG
//$jsonpostdata = json_encode($_POST);
//    echo $jsonpostdata;die();
/* 
//Handles search querystring sent from Bootgrid --->NOT WORKS on UBUNTU 18.04
if (isset($_REQUEST['searchPhrase']))
{
    $search=trim($_REQUEST['searchPhrase']);
    $values_ff = split(",",$m_fields);
    $where .= " AND (";
    for($k=0;$k<count($values_ff);$k++){
        if($k==0){
         //echo $fields[$i]. " = '". $values[$i]."'<br/>";
           $where .= $values_ff[$k]. " LIKE '". $search."%'";
        }else{
         //echo " AND ".$fields[$i]. " = '". $values[$i]."'<br/>";
         $where .= " OR ".$values_ff[$k]. " LIKE '". $search."%'";            
        }
    }
    $where.= ") ";
}
*/
//Handles determines where in the paging count this result set falls in
if (isset($_REQUEST['rowCount']) )
    $rows=$_REQUEST['rowCount'];

//calculate the low and high limits for the SQL LIMIT x,y clause
if (isset($_REQUEST['current']) )
{
    $current=$_REQUEST['current'];
    $limit_l=($current * $rows) - ($rows);
    $limit_h=$rows ;
}

if ($rows==-1)
$limit=""; //no limit
else
$limit=" LIMIT $limit_l,$limit_h ";
//DB instance
//$dbhp = DB::getInstance();
//$dbh = DB::getParameterInstance($m_adapter, $m_server, $m_dbname);
//echo "<br/>".$sqlstr."<br/>";
$dbh = DB::getReadOnlyInstance($m_dbname);
$sqlstr = "SELECT DISTINCT ".$m_fields." FROM $m_dbname.".$m_tablename;
if (strlen($m_jointable)>0){
    $sqlstr .= " LEFT JOIN ".$m_jointable." ON(".$m_tablename.".".$m_joinfield1." = ".$m_jointable.".".$m_joinfield2.")";
}
$sqlstr .= " WHERE ".$where;
if($m_filter != -1)
{    
    $sqlstr .= " AND $m_filter";
}elseif(($m_filterfield != -1) && ($m_filtervalue != -1))
{       
    $fields = explode(",",$m_filterfield);
    $values = explode(",",$m_filtervalue);
    //echo $m_filterfield."=".$m_filtervalue.count($values);die();
    //$sqlstr .= " WHERE ";
    //echo $sqlstr;
    //print_r($values);
    for($i=0;$i<count($values);$i++){
        //if($i==0){
         //echo $fields[$i]. " = '". $values[$i]."'<br/>";
        // $sqlstr .= $fields[$i]. " = '". $values[$i]."'";
        //}else{
         //echo " AND ".$fields[$i]. " = '". str_replace($values[$i],"'","\'")."'<br/>";
        if (strpos($fields[$i],'-OR-')>0){
            $sqlstr .= " AND (";
            $close_str = ' OR ';            
            $orfields = explode("-OR-",$fields[$i]);
            $orlimit = count($orfields);
            for($k=0;$k<$orlimit;$k++){
                if($k==($orlimit-1)){$close_str = '';}
                //$a=strpos($fields[$i],'-OR-');
                $f1 = $orfields[$k];//substr($fields[$i], 0, $a);
                //$f2 = substr($fields[$i], $a+4);            
                $sqlstr .= "LOWER($f1) like '%". str_replace("'","\'",strtolower($values[$i]))."%'".$close_str;// LOWER($f2) like '%". str_replace("'","\'",strtolower($values[$i]))."%' 
            }
            $sqlstr .= ")";
        }else{ 
            $sqlstr .= " AND LOWER(".$fields[$i]. ") like '%". str_replace("'","\'",  strtolower($values[$i]))."%'";  
        }
        //echo $sqlstr;die();
        //}
    }
}

if((!$m_showdeleted) && (($m_filter != -1) || (($m_filterfield != -1) && ($m_filtervalue != -1))))
{
    $sqlstr .= " AND eliminato = 'F'";
}
elseif(!$m_showdeleted){
     $sqlstr .= " AND eliminato = 'F'";
}
if($m_order != -1)
{
    $sqlstr .= " ORDER BY ".$m_order;
}
$stmt_all = $dbh->prepare($sqlstr, array(PDO::ATTR_CURSOR => PDO::CURSOR_SCROLL)); 
if($m_limit != -1)
{
    $sqlstr .= " LIMIT ".$m_limit;
}
elseif (isset($_REQUEST['rowCount']) ) //Means we're using bootgrid library
    {
        $sqlstr .= $limit;//    
}
$sqlstr .= ";";

/*
echo $sqlstr;
die();
*/

$return = "";
$stmt = $dbh->prepare($sqlstr, array(PDO::ATTR_CURSOR => PDO::CURSOR_SCROLL)); 
if ($stmt->execute()) {
    $rss = '<?xml version="1.0" encoding="utf-8"?>';
    $rss .= '<init>';
    $rss .= '<rows>';              
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC, PDO::FETCH_ORI_NEXT)) 
    {	
        $return .= "<row>";       
        foreach ($row as $key => $val){
            $return .= "<".$key.">".urlencode($val)."</".$key.">";
        } 
        $return .= "</row>";  
        array_walk_recursive($row, 'replaceAccenti');     
        $jsonreturn[] =  $row;//trim(preg_replace( '/[^[:print:]]/',' - ', $row)); //
    }
    $return .= '</rows>';
    $rss .= $return;
    $rss.='</init>';
    unset($stmt);
}    
if($type == 'xml')
{
    echo $rss;
}
elseif($type == 'json'){
	header('Content-Type: application/json'); //tell the broswer JSON is coming
	if (isset($_REQUEST['rowCount']) ) //Means we're using bootgrid library
	{
		if ($stmt_all->execute()) {             	    
		    $row_all = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
		    unset($stmt_all);
		} 
		$nRows = count($row_all);
		echo "{ \"current\": $current, \"rowCount\":$rows, \"rows\": ".json_encode($jsonreturn).", \"total\": $nRows }";
	}	
	else
            {echo json_encode($jsonreturn);} //Just plain vanillat JSON output
	exit;
}else{
    echo 'null';
}
flush();
}
catch(Exception $e){
/*** if we are here, something has gone wrong with the database ***/
    $message = 'We are unable to process your request. Please try again later"';
    echo $e->getMessage();
}