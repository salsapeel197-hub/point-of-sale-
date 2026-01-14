<?php
require_once(realpath(dirname(__FILE__)) . '/../../pos_package/Service_Layer/Product_Service.php');
require_once(realpath(dirname(__FILE__)) . '/../../pos_package/Service_Layer/Payment_Service.php');

/**
 * @access public
 * @author salsa
 * @package pos_package.Controller Layer
 */
class Sale_Controller {
	private $_saleService;
	private $_cartItems;
	/**
	 * @AssociationType pos package.Service Layer.Product Service
	 */
	public $_use;
	/**
	 * @AssociationType pos package.Service Layer.Payment Service
	 * @AssociationKind Aggregation
	 */
	public $_saved;

	/**
	 * @access public
	 */
	public function createNewSale() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function addItemToCart() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function processPayment() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function cancelSale() {
		// Not yet implemented
	}
	<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected $saleService;
    
    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }
    
    // إنشاء عملية بيع جديدة
    public function create(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'payment_method' => 'required|string|in:cash,card'
        ]);
        
        try {
            $sale = $this->saleService->createSale(
                $request->items,
                $request->payment_method,
                auth()->id()
            );
            
            return response()->json([
                'success' => true,
                'sale' => $sale,
                'message' => 'تمت عملية البيع بنجاح'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
    
    // البحث عن فاتورة
    public function findInvoice($invoiceNumber)
    {
        $sale = Sale::where('sale_number', $invoiceNumber)->first();
        
        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'الفاتورة غير موجودة'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'sale' => $sale->load('items.product')
        ]);
    }
}
}
?>