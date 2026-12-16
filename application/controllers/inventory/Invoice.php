<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice extends PS_Controller
{
  public $menu_code = 'ICODIV';
	public $menu_group_code = 'IC';
  public $menu_sub_group_code = 'PICKPACK';
	public $title = 'รายการเปิดบิลแล้ว';
  public $segment = 4;
  
  public function __construct()
  {
    parent::__construct();
    $this->home = base_url().'inventory/invoice';
    $this->load->model('inventory/invoice_model');
    $this->load->model('orders/orders_model');
    $this->load->model('masters/customers_model');
    $this->load->model('inventory/delivery_order_model');
    $this->load->helper('order');
    $this->load->helper('channels');
    $this->load->helper('warehouse');
    $this->load->helper('discount');
    $this->load->helper('sender');
  }


  public function index()
  {    
    $filter = array(
      'code' => get_filter('code', 'ic_code', ''),
      'so_no' => get_filter('so_no', 'ic_so_no', ''),
      'reference' => get_filter('reference', 'ic_reference', ''),
      'customer' => get_filter('customer', 'ic_customer', ''),
      'is_online' => get_filter('is_online', 'ic_is_online', 'all'),
      'role' => get_filter('role', 'ic_role', 'all'),
      'channels' => get_filter('channels', 'ic_channels', 'all'),
      'shop_id' => get_filter('shop_id', 'ic_shop_id', 'all'),
      'from_date' => get_filter('from_date', 'ic_from_date', ''),
      'to_date' => get_filter('to_date', 'ic_to_date', ''),
      'ship_from_date' => get_filter('ship_from_date', 'ic_ship_from_date', ''),
      'ship_to_date' => get_filter('ship_to_date', 'ic_ship_to_date', ''),      
      'warehouse' => get_filter('warehouse', 'ic_warehouse', 'all')
    );

    if($this->input->post('search'))
    {
      redirect($this->home);
      exit;
    }
		
		$perpage = get_rows();
    $state = 8;
		$rows = $this->delivery_order_model->count_rows($filter, $state);		
		$filter['orders'] = $this->delivery_order_model->get_list($filter, $perpage, $this->uri->segment($this->segment), $state);
		$init = pagination_config($this->home.'/index/', $rows, $perpage, $this->segment);
		$this->pagination->initialize($init);
    $this->load->view('inventory/order_closed/closed_list', $filter);
  }


  public function view_detail(string $code)
  {
    $this->load->model('inventory/qc_model');    
    $order = $this->orders_model->get($code);
    $order->customer_name = $this->customers_model->get_name($order->customer_code);
    $order->warehouse_name = warehouse_name($order->warehouse_code);
    $order->to_warehouse_name = empty($order->to_warehouse) ? '' : warehouse_name($order->to_warehouse);
    $details = $this->invoice_model->get_billed_detail($code);
    $box_list = $this->qc_model->get_box_list($code);
    $ds = array(
      'order' => $order,
      'details' => $details,
      'box_list' => $box_list
    );

    $this->load->view('inventory/order_closed/closed_detail', $ds);
  }


  public function print_order($code, $barcode = '')
  {
    $this->load->model('masters/products_model');
    $this->load->library('printer');
    $order = $this->orders_model->get($code);
    $order->customer_name = $this->customers_model->get_name($order->customer_code);
    $details = $this->invoice_model->get_sum_details($code); //--- รายการที่มีการบันทึกขายไป

    if(!empty($details))
    {
      foreach($details as $rs)
      {
        $rs->barcode = $this->products_model->get_barcode($rs->product_code);
      }
    }

    $ds['order'] = $order;
    $ds['details'] = $details;
    $ds['is_barcode'] = $barcode != '' ? TRUE : FALSE;
    $this->load->view('print/print_invoice', $ds);
  }

  public function send_to_erp($code)
  {
    $sc = TRUE;

    if(is_true(getConfig('NS_API')) && is_true(getConfig('NS_OB_INTERFACE')))
    {
      $this->load->library('ns_ob_api');
      
      if( ! $this->ns_ob_api->update_status($code))
      {
        $sc = FALSE;
        $this->error = "ส่งข้อมูลไป ERP ไม่สำเร็จ : Error - ".$this->ns_ob_api->error;

        $arr = array(
          'is_exported' => 3
        );

        $this->orders_model->update($code, $arr);
      }
      else
      {
        $arr = array(
          'is_exported' => 1
        );

        $this->orders_model->update($code, $arr);
      }
    }

    $this->_response($sc);
  }

  public function clear_filter()
  {
    $filter = array(
      'ic_code',
      'ic_so_no',
      'ic_reference',
      'ic_customer',
      'ic_role',
      'ic_is_online',
      'ic_channels',
      'ic_shop_id',
      'ic_from_date',
      'ic_to_date',
      'ic_ship_from_date',
      'ic_ship_to_date',     
      'ic_warehouse'     
    );

    return clear_filter($filter);
  }
}
