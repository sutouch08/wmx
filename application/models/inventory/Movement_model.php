<?php
class Movement_model extends CI_Model
{
  private $tb = 'stock_movement';

  public function __construct()
  {
    parent::__construct();
  }

  public function add(array $ds = array())
  {
    return !empty($ds) ? $this->db->insert($this->tb, $ds) : FALSE;
  }


  public function drop_movement($code)
  {
    return $this->db->where('reference', $code)->delete($this->tb);
  }


  public function get_max_id()
  {
    $rs = $this->db->query("SELECT max(id) AS id FROM ".$this->tb);
    return $rs->num_rows() === 1 ? $rs->row()->id : 0;
  }


  public function get_list(array $ds = array(), $perpage = 20, $offset = 0)
  {
    if(empty($ds['form']))
    {
      return NULL;
    }

    if( ! empty($ds['from_date']) && ! empty($ds['to_date']))
    {
      $this->db
      ->where('date_upd >=', from_date($ds['from_date']))
      ->where('date_upd <=', to_date($ds['to_date']));
    }
    else
    {
      $max_id = $this->get_max_id();
      $max_id = $max_id < 100000 ? 0 : $max_id * 0.8;

      $this->db->where('id >', $max_id);
    }

    if( ! empty($ds['reference']))
    {
      $this->db->like('reference', $ds['reference']);
    }

    if( ! empty($ds['product_code']))
    {
      $this->db->like('product_code', $ds['product_code']);
    }

    if(isset($ds['warehouse_code']) && $ds['warehouse_code'] !== 'all')
    {
      $this->db->like('warehouse_code', $ds['warehouse_code']);
    }

    if( ! empty($ds['zone_code']))
    {
      $this->db->like('zone_code', $ds['zone_code']);
    }

    $rs = $this->db->order_by('date_upd', 'DESC')->limit($perpage, $offset)->get($this->tb);
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }


  public function count_rows(array $ds = array())
  {
    if(empty($ds['form']))
    {
      return 0;
    }

    if( ! empty($ds['from_date']) && ! empty($ds['to_date']))
    {
      $this->db
      ->where('date_upd >=', from_date($ds['from_date']))
      ->where('date_upd <=', to_date($ds['to_date']));
    }
    else
    {
      $max_id = $this->get_max_id();
      $max_id = $max_id < 100000 ? 0 : $max_id * 0.8;

      $this->db->where('id >', $max_id);
    }

    if( ! empty($ds['reference']))
    {
      $this->db->like('reference', $ds['reference']);
    }

    if( ! empty($ds['product_code']))
    {
      $this->db->like('product_code', $ds['product_code']);
    }

    if(isset($ds['warehouse_code']) && $ds['warehouse_code'] !== 'all')
    {
      $this->db->like('warehouse_code', $ds['warehouse_code']);
    }

    if( ! empty($ds['zone_code']))
    {
      $this->db->like('zone_code', $ds['zone_code']);
    }

    return $this->db->count_all_results($this->tb);
  }

  public function get_export_data(array $ds = array())
  {    
    if (! empty($ds['from_date']))
    {
      $this->db->where('date_upd >=', from_date($ds['from_date']));
    }

    if (! empty($ds['to_date']))
    {
      $this->db->where('date_upd <=', to_date($ds['to_date']));
    }

    if (isset($ds['warehouse_code']) && $ds['warehouse_code'] != 'all')
    {
      $this->db->where('warehouse_code', $ds['warehouse_code']);
    }

    if (! empty($ds['reference']))
    {
      $this->db->like('reference', $ds['reference'], 'after');
    }

    if (! empty($ds['product_code']))
    {
      $this->db->like('product_code', $ds['product_code'], 'after');
    }

    if (! empty($ds['zone_code']))
    {
      $this->db->like('zone_code', $ds['zone_code']);
    }

    $rs = $this->db->order_by('date_upd', 'DESC')->get('stock_movement');
    return $rs->num_rows() > 0 ? $rs->result() : NULL;
  }
}
