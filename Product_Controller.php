<?php
require_once(realpath(dirname(__FILE__)) . '/../../pos_package/Service_Layer/Product_Service.php');
require_once(realpath(dirname(__FILE__)) . '/../../pos_package/Service_Layer/Inventory_Service.php');

/**
 * @access public
 * @author salsa
 * @package pos_package.Controller Layer
 */
class Product_Controller {
	private $_productService;
	private $_currentProduct;
	/**
	 * @AssociationType pos package.Service Layer.Product Service
	 */
	public $_accesses_;
	/**
	 * @AssociationType pos package.Service Layer.Inventory Service
	 * @AssociationKind Aggregation
	 */
	public $_queries;

	/**
	 * @access public
	 */
	public function addNewProduct() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function updateProduct() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function deleteProduct() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function searchProduct() {
		// Not yet implemented
	}
	
}
?>
<?php
namespace App\Services;

use App\Models\Product;

class ProductService
{
    // البحث عن منتج بالباركود
    public function findByBarcode($barcode)
    {
        return Product::where('barcode', $barcode)->first();
    }
    
    // التحقق من توفر الكمية
    public function checkStock($productId, $quantity)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            throw new \Exception('المنتج غير موجود');
        }
        
        return $product->quantity >= $quantity;
    }
    
    // تحديث المخزون
    public function updateStock($productId, $quantityChange)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            throw new \Exception('المنتج غير موجود');
        }
        
        $newQuantity = $product->quantity + $quantityChange;
        
        if ($newQuantity < 0) {
            throw new \Exception('الكمية غير صالحة');
        }
        
        $product->quantity = $newQuantity;
        $product->save();
        
        return $product;
    }
    
    // الحصول على المنتجات المنخفضة المخزون
    public function getLowStockProducts($threshold = 10)
    {
        return Product::where('quantity', '<=', $threshold)->get();
    }
}
?>