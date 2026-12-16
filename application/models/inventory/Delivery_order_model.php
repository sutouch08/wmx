<?php
class Delivery_order_model extends CI_Model
{
  public function __construct()
  {
    parent::__construct();
  }


  public function get_sold_details($reference)
  {
    $rs = $this->db->where('reference', $reference)->get('order_sold');
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }


  public function count_rows(array $ds = array(), $state = 7)
  {
    $this->db->where('state', $state);

    if(! empty($ds['from_date']))
    {
      $this->db->where('date_add >=', from_date($ds['from_date']));      
    }

    if(! empty($ds['to_date']))
    {
      $this->db->where('date_add <=', to_date($ds['to_date']));
    }
    
    if( ! empty($ds['code']))
    {
      $this->db->like('code', $ds['code']);
    }

    if( ! empty($ds['so_no']))
    {
      $this->db->like('so_no', $ds['so_no']);
    }

    if( ! empty($ds['reference']))
    {
      $this->db->like('reference', $ds['reference']);
    }

    if(! empty($ds['customer']))
    {
      $this->db
      ->group_start()
			->like('customer_code', $ds['customer'])
      ->or_like('customer_name', $ds['customer'])
      ->or_like('customer_ref', $ds['customer'])
      ->group_end();
    }
    
    if(isset($ds['role']) && $ds['role'] != 'all')
    {
      $this->db->where('role', $ds['role']);
    }

    if(isset($ds['channels']) && $ds['channels'] != 'all')
    {
      $this->db->where('channels_code', $ds['channels']);
    }

    if (isset($ds['is_online']) && $ds['is_online'] != 'all')
    {
      if ($ds['is_online'] == 1)
      {
        $this->db->where_in('channels_code', online_channels_array());
      }
      else
      {
        $this->db
          ->group_start()
          ->where_in('channels_code', offline_channels_array())
          ->where('channels_code IS NULL', NULL, FALSE)
          ->group_end();
      }
    }

    if (isset($ds['shop_id']) && $ds['shop_id'] != 'all')
    {
      $this->db->where('shop_id', $ds['shop_id']);
    }

    if(!empty($ds['warehouse']) && $ds['warehouse'] != 'all')
    {
      $this->db->where('warehouse_code', $ds['warehouse']);
    }    

    if(isset($ds['ship_from_date']) && $ds['ship_from_date'] != '')
    {
      $this->db->where('shipped_date >=', from_date($ds['ship_from_date']));
    }

    if(isset($ds['ship_to_date']) && $ds['ship_to_date'] != '')
    {
      $this->db->where('shipped_date <=', to_date($ds['ship_to_date']));
    }

    if(isset($ds['is_hold']) && $ds['is_hold'] != 'all')
    {
      $this->db->where('is_hold', $ds['is_hold']);
    }

    if(isset($ds['is_cancled']) && $ds['is_cancled'] != 'all')
    {
      $this->db->where('is_cancled', $ds['is_cancled']);
    }

    if (isset($ds['dispatch']) && $ds['dispatch'] != 'all')
    {
      if ($ds['dispatch'] == 0)
      {
        $this->db->where('dispatch_id IS NULL', NULL, FALSE);
      }

      if ($ds['dispatch'] == 1)
      {
        $this->db->where('dispatch_id IS NOT NULL', NULL, FALSE);
      }
    }

    return $this->db->count_all_results('orders');
  }


  public function get_list(array $ds = array(), $perpage = 20, $offset = 0, $state = 7)
  {
    $this->db
    ->select('id, code, role, so_no, reference, customer_code, customer_name, customer_ref')
    ->select('channels_code, payment_code, shipping_code AS tracking, date_add, shipped_date, user, doc_total, is_cancled, is_hold, shop_id')
    ->where('state', $state);

    if (! empty($ds['from_date']))
    {
      $this->db->where('date_add >=', from_date($ds['from_date']));
    }

    if (! empty($ds['to_date']))
    {
      $this->db->where('date_add <=', to_date($ds['to_date']));
    }

    if( ! empty($ds['code']))
    {
      $this->db->like('code', $ds['code']);
    }

    if( ! empty($ds['so_no']))
    {
      $this->db->like('so_no', $ds['so_no']);
    }

    if( ! empty($ds['reference']))
    {
      $this->db->like('reference', $ds['reference']);
    }

    if(! empty($ds['customer']))
    {
      $this->db
      ->group_start()
			->like('customer_code', $ds['customer'])
      ->or_like('customer_name', $ds['customer'])
      ->or_like('customer_ref', $ds['customer'])
      ->group_end();
    }
    
    if(isset($ds['role']) && $ds['role'] != 'all')
    {
      $this->db->where('role', $ds['role']);
    }

    if(isset($ds['channels']) && $ds['channels'] != 'all')
    {
      $this->db->where('channels_code', $ds['channels']);
    }

    if (isset($ds['is_online']) && $ds['is_online'] != 'all')
    {
      if ($ds['is_online'] == 1)
      {
        $this->db->where_in('channels_code', online_channels_array());
      }
      else
      {
        $this->db
          ->group_start()
          ->where_in('channels_code', offline_channels_array())
          ->where('channels_code IS NULL', NULL, FALSE)
          ->group_end();
      }
    }

    if (isset($ds['shop_id']) && $ds['shop_id'] != 'all')
    {
      $this->db->where('shop_id', $ds['shop_id']);
    }

    if(!empty($ds['warehouse']) && $ds['warehouse'] != 'all')
    {
      $this->db->where('warehouse_code', $ds['warehouse']);
    }
    
    if(isset($ds['ship_from_date']) && $ds['ship_from_date'] != '')
    {
      $this->db->where('shipped_date >=', from_date($ds['ship_from_date']));
    }

    if(isset($ds['ship_to_date']) && $ds['ship_to_date'] != '')
    {
      $this->db->where('shipped_date <=', to_date($ds['ship_to_date']));
    }

    if(isset($ds['is_hold']) && $ds['is_hold'] != 'all')
    {
      $this->db->where('is_hold', $ds['is_hold']);
    }

    if (isset($ds['is_cancled']) && $ds['is_cancled'] != 'all')
    {
      $this->db->where('is_cancled', $ds['is_cancled']);
    }

    if (isset($ds['dispatch']) && $ds['dispatch'] != 'all')
    {
      if ($ds['dispatch'] == 0)
      {
        $this->db->where('dispatch_id IS NULL', NULL, FALSE);
      }

      if ($ds['dispatch'] == 1)
      {
        $this->db->where('dispatch_id IS NOT NULL', NULL, FALSE);
      }
    }

    $order_by = $state == '7' ? 'ASC' : 'DESC';    
    $rs = $this->db->order_by('date_add', $order_by)->order_by('id', $order_by)->limit($perpage, $offset)->get('orders');
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }


  public function get_sum_prepared($order_code, $product_code, $order_detail_id)
  {
    $rs = $this->db
    ->select_sum('qty')
    ->where('order_code', $order_code)
    ->where('product_code', $product_code)
    ->group_start()
    ->where('order_detail_id', $order_detail_id)
    ->or_where('order_detail_id IS NULL', NULL, FALSE)
    ->group_end()
    ->get('prepare');

    if($rs->num_rows() > 0)
    {
      return $rs->row()->qty;
    }

    return 0;
  }


  public function get_sum_qc($order_code, $product_code, $order_detail_id)
  {
    $rs = $this->db
    ->select_sum('qty')
    ->where('order_code', $order_code)
    ->where('product_code', $product_code)
    ->group_start()
    ->where('order_detail_id', $order_detail_id)
    ->or_where('order_detail_id IS NULL', NULL, FALSE)
    ->group_end()
    ->get('qc');

    if($rs->num_rows() > 0)
    {
      return $rs->row()->qty;
    }

    return 0;
  }


  public function get_billed_amount($code)
  {
    $rs = $this->db
    ->select_sum('total_amount')
    ->where('reference', $code)
    ->get('order_sold');

    return $rs->row()->total_amount;
  }


    //------------------ สำหรับแสดงยอดที่มีการบันทึกขายไปแล้ว -----------//
    //--- รายการสั้งซื้อ รายการจัดสินค้า รายการตรวจสินค้า
    //--- เปรียบเทียบยอดที่มีการสั่งซื้อ และมีการตรวจสอนค้า
    //--- เพื่อให้ได้ยอดที่ต้องเปิดบิล บันทึกขายจริงๆ
    //--- ผลลัพธ์จะได้ยอดสั่งซื้อเป็นหลัก หากไม่มียอดตรวจ จะได้ยอดตรวจ เป็น NULL
    //--- กรณีสินค้าเป็นสินค้าที่ไม่นับสต็อกจะบันทึกตามยอดที่สั่งมา
    public function get_billed_detail($code)
    {
      $qr = "SELECT o.id, o.line_id, o.product_code, o.product_name, o.unit_code, o.qty AS order_qty, o.is_count, ";
      $qr .= "o.price, o.discount1, o.discount2, o.discount3, ";
      $qr .= "(o.discount_amount / o.qty) AS discount_amount, ";
      $qr .= "(o.total_amount/o.qty) AS final_price ";
      $qr .= "FROM order_details AS o ";
      $qr .= "WHERE o.order_code = '{$code}'";

      $qs = $this->db->query($qr);

      if($qs->num_rows() > 0)
      {
        $details = $qs->result();

        foreach($details as $rs)
        {
          $rs->prepared = $this->get_sum_prepared($code, $rs->product_code, $rs->id);
          $rs->qc = $this->get_sum_qc($code, $rs->product_code, $rs->id);
        }

        return $details;
      }

      return NULL;
    }


    //------------- สำหรับใช้ในการบันทึกขาย ---------//
    //--- รายการสั้งซื้อ รายการจัดสินค้า รายการตรวจสินค้า
    //--- เปรียบเทียบยอดที่มีการสั่งซื้อ และมีการตรวจสอนค้า
    //--- เพื่อให้ได้ยอดที่ต้องเปิดบิล บันทึกขายจริงๆ
    //--- ผลลัพธ์จะไม่ได้ยอดที่มีการสั่งซื้อแต่ไม่มียอดตรวจ หรือ มียอดตรวจแต่ไม่มียอดสั่งซื้อ (กรณีมีการแก้ไขออเดอร์)
    public function get_bill_detail($code)
    {
      $qr = "SELECT o.id, o.line_id, o.model_code, o.product_code, o.product_name, o.unit_code, o.qty AS order_qty, ";
      $qr .= "o.cost, o.price, o.discount1, o.is_count, ";
      $qr .= "(o.discount_amount / o.qty) AS discount_amount, ";
      $qr .= "(o.total_amount/o.qty) AS final_price ";
      $qr .= "FROM order_details AS o ";
      $qr .= "WHERE o.order_code = '{$code}' ";
      $qr .= "AND o.is_count = 1 ";

      $rs = $this->db->query($qr);

      if($rs->num_rows() > 0)
      {
        return $rs->result();
      }

      return FALSE;
    }


    public function get_non_count_bill_detail($code)
    {
      $qr  = "SELECT o.id, o.line_id, o.product_code, o.product_name, o.unit_code, o.model_code, o.qty, ";
      $qr .= "o.cost, o.price, o.discount1, o.is_count, ";
      $qr .= "(o.discount_amount / o.qty) AS discount_amount, ";
      $qr .= "(o.total_amount/o.qty) AS final_price ";
      $qr .= "FROM order_details AS o ";
      $qr .= "WHERE o.order_code = '{$code}' ";
      $qr .= "AND o.is_count = 0 ";

      $rs = $this->db->query($qr);
      if($rs->num_rows() > 0)
      {
        return $rs->result();
      }

      return FALSE;
    }


    public function sold(array $ds = array())
    {
      if(!empty($ds))
      {
        return $this->db->insert('order_sold', $ds);
      }

      return FALSE;
    }


    private function get_max_id()
    {
      $rs = $this->db->query("SELECT MAX(id) AS id FROM orders");

      if($rs->num_rows() === 1)
      {
        return $rs->row()->id - 200000;
      }

      return 200000;
    }
}

 ?>
