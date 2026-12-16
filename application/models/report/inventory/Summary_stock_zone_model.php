<?php
class Summary_stock_zone_model extends CI_Model
{
  public function __construct()
  {
    parent::__construct();
  }


  public function getBinList($whsCode, $rowCode)
  {    
    $rs = $this->db
    ->select('code AS BinCode, name AS BinName')
    ->where('warehouse_code', $whsCode)
    ->like('code', $rowCode, 'after')
    ->order_by('name', 'ASC')
    ->get('zone');
    
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }

  
  public function parseBinAbs(array $ds = array())
  {
    $ids = "";

    if( ! empty($ds))
    {
      $i = 1;

      foreach($ds as $id)
      {
        $ids .= $i == 1 ? $id : ", {$id}";
        $i++;
      }
    }

    return $ids;
  }


  public function getItemStockZone($binCode)
  {
    $rs = $this->db
    ->select('product_code AS ItemCode, zone_code AS BinCode, qty AS Qty')
    ->where('zone_code', $binCode)
    ->where('qty >', 0)
    ->get('stock');

    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }


  public function getBinName($binCode)
  {
    $rs = $this->db->select('name')->where('code', $binCode)->get('zone');
    return $rs->num_rows() === 1 ? $rs->row()->name : '';
  }

  public function getStockZone($whsCode, $rowCode, $option = 'A')
  {
    $qr  = "SELECT SUM(Qty) AS Qty, BinCode, BinName ";
    $qr .= "FROM (SELECT SUM(Q.qty) AS Qty, Q.zone_code AS BinCode, B.name AS BinName FROM stock AS Q LEFT JOIN zone AS B ON Q.zone_code = B.code ";
    $qr .= "WHERE B.warehouse_code = '" . $whsCode . "' AND Q.zone_code LIKE '" . $rowCode . "%' GROUP BY Q.zone_code, B.name) AS S ";
    $qr .= "GROUP BY BinCode, BinName ";

    if ($option == 'E') $qr .= "HAVING SUM(Qty) = 0 ";
    if ($option == 'S') $qr .= "HAVING SUM(Qty) < 1000 AND SUM(Qty) > 0 ";

    $qr .= "ORDER BY BinName ASC";

    $rs = $this->db->query($qr);
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }


  public function getStockZoneByItem($whsCode, $rowCode, $itemCode, $option = 'A')
  {
    $qr  = "SELECT SUM(Qty) AS Qty, BinCode, BinName ";
    $qr .= "FROM (SELECT SUM(Q.qty) AS Qty, Q.zone_code AS BinCode, B.name AS BinName FROM stock AS Q LEFT JOIN zone AS B ON Q.zone_code = B.code ";
    $qr .= "WHERE B.warehouse_code = '".$whsCode."' AND Q.product_code = '".$itemCode."' AND Q.zone_code LIKE '".$rowCode."%' GROUP BY Q.zone_code, B.name) AS S ";
    $qr .= "GROUP BY BinCode, BinName ";

    if($option == 'E') $qr .= "HAVING SUM(Qty) = 0 ";
    if($option == 'S') $qr .= "HAVING SUM(Qty) < 1000 AND SUM(Qty) > 0 ";

    $qr .= "ORDER BY BinName ASC";

    $rs = $this->db->query($qr);

    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }
}


