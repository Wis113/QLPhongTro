<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if (!empty($_SESSION['BAT_BUOC_NHAP_HO_SO'])) {
    if (!($controller === 'auth' || ($controller === 'tenant' && $action === 'store_initial'))) {
        header("Location: admin.php?controller=auth&action=index&yeu_cau_khai_bao=1");
        exit();
    }
}

if (empty($_SESSION['user_id'])) {
    $isPublicInvoice = ($controller === 'invoice' && $action === 'viewPublic');
    
    if ($controller !== 'auth' && !$isPublicInvoice) {
        header("Location: admin.php?controller=auth&action=index");
        exit();
    }
}



require_once 'controllers/DashboardController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/TenantController.php';
require_once 'controllers/ContractController.php';
require_once 'config/database.php';
require_once 'controllers/RoomController.php';
require_once 'controllers/EquipmentController.php';
require_once 'controllers/InvoiceController.php';
require_once 'controllers/ElectricController.php';
require_once 'controllers/WaterController.php';
require_once 'controllers/IncidentController.php';
require_once 'controllers/AuthController.php';
 require_once 'controllers/PaymentController.php';

require_once 'client/controllers/HomeController.php'; 
require_once 'client/controllers/ReportController.php';


$database = new Database();
$db = $database->getConnection();
$obj = null; 

switch ($controller) {
    case 'auth':
        $obj = new AuthController($db);
        break;
    case 'room':
        $obj = new RoomController($db);
        break;
    case 'user':
        $obj = new UserController($db);
        break;
    case 'tenant':
        $obj = new TenantController($db);
        break;
    case 'equipment':
        $obj = new EquipmentController($db);
        break;
    case 'electric':
        $obj = new ElectricController($db);
        break;
    case 'invoice':
        $obj = new InvoiceController($db);
        if ($action === 'delete') {
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            $obj->delete($id);
            exit(); 
        }
        break;
    case 'water':
        $obj = new WaterController($db);
        break;
    case 'contract':
        $obj = new ContractController($db);
        break;
    case 'payment':
       
        $obj = new PaymentController($db);
        break;
    case 'incident':
        $obj = new IncidentController($db);
        break;
    case 'dashboard':
        $obj = new DashboardController($db);
        break;
    case 'home':
        $obj = new HomeController($db);
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        if ($action === 'viewContract') {
            $obj->viewContract();
            exit();
        }
        break;
    case 'report':
        $obj = new ReportController($db);
        break;
        
    default:
        die("Controller '$controller' không tồn tại!");
}

if ($obj !== null && method_exists($obj, $action)) {
    $obj->$action();
} else {
    die("Action '$action' không tồn tại trong controller này!");
}



?>