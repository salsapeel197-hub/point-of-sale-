<?php
require_once(realpath(dirname(__FILE__)) . '/../../pos_package/Service_Layer/report_service.php');

/**
 * @access public
 * @author salsa
 * @package pos_package.Controller Layer
 */
class Report_Controller {
	private $_reportService;
	private $_reportData;
	/**
	 * @AssociationType pos package.Service Layer.report service
	 */
	public $_request_;

	/**
	 * @access public
	 */
	public function generateSalesReport() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function generateStockReport() {
		// Not yet implemented
	}

	/**
	 * @access public
	 */
	public function exportReport() {
		// Not yet implemented
	}
}
?>