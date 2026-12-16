<?php
class Summary_stock_zone extends PS_Controller
{
  public $menu_code = 'RISMST';
	public $menu_group_code = 'RE';
  public $menu_sub_group_code = 'REINVT';
	public $title = 'รายงานยอดรวมสินค้าในโซน';
  
  public function __construct()
  {
    parent::__construct();
    $this->home = base_url().'report/inventory/summary_stock_zone';
    $this->load->model('report/inventory/summary_stock_zone_model');
    $this->load->helper('warehouse');
  }


  public function index()
  {
    $whsCode = getConfig('DEFAULT_WAREHOUSE');
    $whsName = warehouse_name($whsCode);
    $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R'];
    $ds = [
      'whsCode' => $whsCode,
      'whsName' => $whsName,
      'rows' => $rows
    ];

    $this->load->view('report/inventory/summary_stock_zone/report_summary_stock_zone', $ds);
  }


  public function get_report()
  {
    ini_set('memory_limit','2048M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
    
    $sc = TRUE;
    $ds = json_decode($this->input->post('data') ?? '{}');
    $data = [];

    if( ! empty($ds))
    {
      $whsCode = getConfig('DEFAULT_WAREHOUSE');
      $option = $ds->option; // E = Only zero sum, S = Only lessthan 1000, A = All
      $itemOption = $ds->itemOption == 1 ? TRUE : FAlSE;
      $itemCode = empty($ds->itemCode) ? NULL : $ds->itemCode;
     
      if( ! empty($ds->rows))
      {
        foreach($ds->rows as $row)
        {
          $rowCode = $whsCode . '-' . $row;

          if($itemOption && ! empty($itemCode))
          {            
            $stockZone = $this->summary_stock_zone_model->getStockZoneByItem($whsCode, $rowCode, $itemCode, $option);

            if( ! empty($stockZone))
            {
              foreach($stockZone as $rs)
              {
                $data[] = [
                  'name' => $rs->BinName,
                  'qty' => ac_format($rs->Qty),
                  'color' => $rs->Qty > 1000 ? 'box-1000' : ($rs->Qty > 0 ? 'box-100' : 'box-0'),
                  'link' => $rs->Qty > 0 ? 'onclick="getItemStockZone(\''.$rs->BinCode.'\')"' : ''
                ];
              }
            }
          }
          else
          {
            $binList = $this->summary_stock_zone_model->getBinList($whsCode, $rowCode);
            $stockZone = $this->summary_stock_zone_model->getStockZone($whsCode, $rowCode, $option);
            $stock = [];

            if(! empty($stockZone))
            {
              foreach($stockZone as $rs)
              {
                $stock[$rs->BinCode] = empty($rs->Qty) ? 0 : intval($rs->Qty);
              }
            }

            if( ! empty($binList))
            {
              foreach($binList as $rs)
              {
                $Qty = empty($stock[$rs->BinCode]) ? 0 : intval($stock[$rs->BinCode]);

                if($option == 'E' && $Qty == 0)
                {
                  $data[] = [
                    'name' => $rs->BinName,
                    'qty' => "-",
                    'color' => 'box-0',
                    'link' => ''
                  ];
                }

                if($option == 'S' && $Qty > 0 && $Qty < 1000)
                {
                  $data[] = [
                    'name' => $rs->BinName,
                    'qty' => ac_format($Qty),
                    'color' => $Qty > 0 ? 'box-100' : 'box-0',
                    'link' => 'onclick="getItemStockZone(\''.$rs->BinCode.'\')"'
                  ];
                }
                
                if($option == 'A')
                {
                  $data[] = [
                    'name' => $rs->BinName,
                    'qty' => ac_format($Qty),
                    'color' => $Qty > 1000 ? 'box-1000' : ($Qty > 0 ? 'box-100' : 'box-0'),
                    'link' => $Qty > 0 ? 'onclick="getItemStockZone(\''.$rs->BinCode.'\')"' : ''
                  ];
                }
              }
            }            
          }
        }
      }
    }
    else
    {
      $sc = FALSE;
      set_error('required');
    }

    $arr = array(
      'status' => $sc === TRUE ? 'success' : 'failed',
      'message' => $sc === TRUE ? 'success' : $this->error,
      'data' => $data
    );

    echo json_encode($arr);
  }


  public function getItemStockZone($BinCode)
  {
    $ds = [
      'binName' => $this->summary_stock_zone_model->getBinName($BinCode),
      'items' => []
    ];

    $stock = $this->summary_stock_zone_model->getItemStockZone($BinCode);

    if( ! empty($stock))
    {
      foreach($stock as $rs)
      {
        $ds['items'][] = (object)['ItemCode' => $rs->ItemCode, 'Qty' => intval($rs->Qty)];
      }
    }

    $this->load->view('report/inventory/summary_stock_zone/item_stock_zone', $ds);
  }
} //--- end class

?>
